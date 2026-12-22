/* Bridgewell assistant. Answers only from assets/data/chatbot-kb.json. Nothing is sent anywhere unless the visitor submits the "leave your details" form. */
(function () {
	'use strict';
	var root = document.querySelector('[data-chat]');
	if (!root) { return; }

	var panel = root.querySelector('.chat__panel'), launch = root.querySelector('[data-chat-open]');
	var log = root.querySelector('[data-chat-log]'), chips = root.querySelector('[data-chat-chips]');
	var form = root.querySelector('[data-chat-form]'), input = root.querySelector('[data-chat-input]');
	var lead = root.querySelector('[data-chat-lead]'), leadMsg = root.querySelector('[data-chat-msg]');
	var D = root.dataset, KB = null, loading = null, history = [], ctxSvc = null, asked = [];
	var KEY = 'bwChat';

	/* ---------- helpers ---------- */
	function save() { try { sessionStorage.setItem(KEY, JSON.stringify(history.slice(-40))); } catch (e) {} }
	function restore() { try { var h = JSON.parse(sessionStorage.getItem(KEY) || '[]'); return Array.isArray(h) ? h : []; } catch (e) { return []; } }

	function linkify(parent, text) {
		var re = /([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})|(https?:\/\/[^\s)]+)/g, last = 0, m;
		while ((m = re.exec(text))) {
			parent.appendChild(document.createTextNode(text.slice(last, m.index)));
			var a = document.createElement('a');
			a.textContent = m[0];
			a.href = m[1] ? 'mailto:' + m[1] : m[2];
			if (!m[1]) { a.target = '_blank'; a.rel = 'noopener'; }
			parent.appendChild(a);
			last = m.index + m[0].length;
		}
		parent.appendChild(document.createTextNode(text.slice(last)));
	}

	var ACTS = {
		quote: function () { return ['Get a quote', D.quote]; },
		wa: function () { return ['Chat on WhatsApp', D.wa]; },
		email: function () { return ['Email the team', 'mailto:' + D.email]; },
		portfolio: function () { return ['See the portfolio', D.portfolio]; },
		pricing: function () { return ['See pricing', D.pricing]; }
	};

	function render(msg) {
		var row = document.createElement('div');
		row.className = 'chat__msg chat__msg--' + (msg.r === 'me' ? 'me' : 'bot');
		var bub = document.createElement('div');
		bub.className = 'chat__bubble';
		msg.t.split('\n').forEach(function (line, i) {
			if (i) { bub.appendChild(document.createElement('br')); }
			linkify(bub, line);
		});
		row.appendChild(bub);
		if (msg.acts && msg.acts.length) {
			var box = document.createElement('div');
			box.className = 'chat__acts';
			msg.acts.forEach(function (k) {
				if (k === 'lead') {
					var b = document.createElement('button');
					b.type = 'button'; b.textContent = 'Leave your details';
					b.addEventListener('click', openLead);
					box.appendChild(b);
				} else if (ACTS[k]) {
					var d = ACTS[k](), a = document.createElement('a');
					a.textContent = d[0]; a.href = d[1];
					if (k === 'wa') { a.target = '_blank'; a.rel = 'noopener'; }
					box.appendChild(a);
				}
			});
			row.appendChild(box);
		}
		log.appendChild(row);
		log.scrollTop = log.scrollHeight;
	}

	function say(r, t, acts) {
		var m = { r: r, t: t, acts: acts || [] };
		history.push(m); render(m); save();
	}

	function setChips(list) {
		chips.textContent = '';
		list.slice(0, 4).forEach(function (q) {
			var b = document.createElement('button');
			b.type = 'button'; b.textContent = q;
			b.addEventListener('click', function () { ask(q); });
			chips.appendChild(b);
		});
		log.scrollTop = log.scrollHeight;
	}

	/* ---------- language ---------- */
	var STOP = 'a an the is are am do does did you your we our i me my to of for in on at and or can could would will it this that be with about have has any there what which who please tell us if so how when where why get want need like just also'.split(' ');
	var SYN = { cost: 'price', pricing: 'price', prices: 'price', charge: 'price', fee: 'price', fees: 'price', rate: 'price', rates: 'price', much: 'price', afford: 'price', cheap: 'price', budget: 'price',
		long: 'time', duration: 'time', turnaround: 'time', deadline: 'time', days: 'time', weeks: 'time', fast: 'time', quick: 'time', soon: 'time',
		guarantee: 'guarantee', guaranteed: 'guarantee', promise: 'guarantee', ensure: 'guarantee',
		ranking: 'rank', rankings: 'rank', rank: 'rank', first: 'rank', page: 'page',
		mobile: 'mobile', phone: 'mobile', phones: 'mobile', responsive: 'mobile', tablet: 'mobile', tablets: 'mobile',
		revision: 'revision', revisions: 'revision', changes: 'revision', edits: 'revision',
		redesign: 'redesign', revamp: 'redesign', refresh: 'redesign',
		ecommerce: 'ecommerce', shop: 'ecommerce', store: 'ecommerce', woocommerce: 'ecommerce',
		host: 'hosting', hosting: 'hosting', domain: 'domain',
		pay: 'payment', paid: 'payment', payments: 'payment', payment: 'payment', paypal: 'payment', wise: 'payment', payoneer: 'payment',
		refund: 'refund', refunds: 'refund', deposit: 'deposit', advance: 'deposit', upfront: 'deposit',
		contract: 'contract', agreement: 'contract', agreements: 'contract',
		maintain: 'maintenance', maintenance: 'maintenance', support: 'maintenance',
		logo: 'logo', logos: 'logo', figma: 'figma', wireframe: 'wireframe', wireframes: 'wireframe', prototype: 'wireframe', prototypes: 'wireframe',
		backlink: 'backlink', backlinks: 'backlink', keyword: 'keyword', keywords: 'keyword',
		previous: 'portfolio', examples: 'portfolio', example: 'portfolio', samples: 'portfolio', portfolio: 'portfolio', work: 'portfolio', clients: 'client',
		country: 'country', countries: 'country', worldwide: 'country', international: 'country', abroad: 'country', uk: 'country', us: 'country', usa: 'country' };

	function toks(s) {
		var out = [];
		(s.toLowerCase().replace(/e-?commerce/g, 'ecommerce').replace(/[^a-z0-9\s\-\/]/g, ' ').replace(/[\/\-]/g, ' ').split(/\s+/)).forEach(function (w) {
			if (!w || STOP.indexOf(w) > -1) { return; }
			var t = SYN[w] || (w.length > 3 && /s$/.test(w) ? w.slice(0, -1) : w);
			if (out.indexOf(t) < 0) { out.push(t); }
		});
		return out;
	}

	var SVC_WORDS = [
		['custom_website_development', /\b(website|web ?site|wordpress|web development|develop|webshop)\b/],
		['ui_ux_and_web_design', /\b(ui|ux|ui\/ux|figma|wireframe|prototype|web design|interface)\b/],
		['business_portfolio_and_link_in_bio_pages', /\b(link.?in.?bio|linktree|bio page|portfolio page|business portfolio)\b/],
		['seo', /\b(seo|search engine|google rank|ranking|keywords?|backlinks?)\b/],
		['social_media_marketing', /\b(social|instagram|facebook|tiktok|linkedin|reels?|posts?)\b/],
		['branding_and_graphic_design', /\b(brand|branding|logo|graphic|identity|stationery|business card)\b/]
	];
	function detectSvc(q) {
		var s = q.toLowerCase();
		for (var i = 0; i < SVC_WORDS.length; i++) { if (SVC_WORDS[i][1].test(s)) { return SVC_WORDS[i][0]; } }
		return null;
	}
	function svcById(id) { return KB.services.filter(function (s) { return s.id === id; })[0]; }

	var entries = [], df = {};
	function build() {
		function add(q, a, svc) { var t = toks(q); entries.push({ q: q, a: a || '', svc: svc || null, t: t }); t.forEach(function (w) { df[w] = (df[w] || 0) + 1; }); }
		KB.services.forEach(function (s) { s.questions_and_answers.forEach(function (x) { add(x.question, x.answer, s.id); }); });
		KB.general_faq.forEach(function (x) { add(x.question, x.answer, null); });
	}
	function w(t) { return 1 / (1 + Math.log(1 + (df[t] || 0))) + 0.4; }

	function bestMatch(q, svc) {
		var qt = toks(q), best = null, bs = 0;
		if (!qt.length) { return null; }
		var qw = qt.reduce(function (n, t) { return n + w(t); }, 0);
		entries.forEach(function (e) {
			var shared = 0, ew = 0;
			e.t.forEach(function (t) { ew += w(t); if (qt.indexOf(t) > -1) { shared += w(t); } });
			if (!shared) { return; }
			var score = 2 * shared / (qw + ew);
			if (svc && e.svc === svc) { score += 0.18; }
			if (svc && e.svc && e.svc !== svc) { score -= 0.12; }
			if (score > bs) { bs = score; best = e; }
		});
		return bs >= 0.3 ? best : null;
	}

	/* ---------- replies ---------- */
	function handoff(extra) {
		var h = (KB.chatbot_instructions.human_handoff || {}).handoff_message || 'The Bridgewell Digital team can confirm the best next step.';
		say('bot', (extra ? extra + ' ' : '') + 'The team can confirm that for you. You can leave your details here, or message us directly.', ['lead', 'wa', 'email']);
		return h;
	}

	function servicesList() {
		var lines = KB.pricing_summary.map(function (p) { return p.service + ': from ' + p.starting_price + (p.billing === 'monthly' ? '' : ''); });
		say('bot', 'Here is what we offer, with starting prices. The final quote depends on your project.\n' + lines.join('\n'), ['quote', 'pricing']);
		setChips(['How do I get a quote?', 'Can I see your previous work?', 'What payment methods do you accept?']);
	}

	function serviceIntro(s) {
		var qs = s.questions_and_answers.filter(function (x) { return x.answer; }).map(function (x) { return x.question; });
		say('bot', s.name + ': ' + s.short_description + '\n' + s.starting_price.display + '. The final quote depends on your project.', ['quote']);
		setChips(qs.slice(0, 3));
	}

	function reply(q) {
		var s = q.toLowerCase().trim(), svc = detectSvc(q) || ctxSvc;
		if (/^(hi|hello|hey|hola|salam|assalamu.*|good (morning|afternoon|evening))\b/.test(s) && s.split(' ').length < 5) {
			say('bot', 'Hello. Ask me about our services, prices or how to start a project.');
			return;
		}
		if (/^(thanks|thank you|thx|ok thanks|great|cool|got it|bye)\b/.test(s)) {
			say('bot', 'You are welcome. If you want a price for your project, the quote form takes about two minutes.', ['quote']);
			return;
		}
		if (/\b(human|person|someone|team|agent|talk to|speak to|call me|representative)\b/.test(s)) {
			say('bot', 'Happy to connect you with the team. Leave your details and they will reply by email, or message them directly.', ['lead', 'wa', 'email']);
			return;
		}
		if (/\b(contact|email|e-mail|whatsapp|phone number|reach you|call)\b/.test(s) && !/\b(contact form)\b/.test(s)) {
			say('bot', 'You can email ' + D.email + ' or message us on WhatsApp ' + (KB.business.whatsapp || '') + '.', ['wa', 'email', 'lead']);
			return;
		}
		if (/\b(services?|offer|what do you (do|sell)|prices?|pricing|packages?|price list|how much)\b/.test(s) && !detectSvc(q)) {
			servicesList();
			return;
		}
		var named = detectSvc(q);
		if (named && toks(q).length <= 3 && !/\b(cost|price|much|long|time)\b/.test(s)) {
			ctxSvc = named; serviceIntro(svcById(named));
			return;
		}
		if (named) { ctxSvc = named; }
		var m = bestMatch(q, ctxSvc);
		if (!m) {
			say('bot', 'I am not sure I have that. You can try one of these questions, or leave your details and the team will answer.', ['lead']);
			setChips(['Services and prices', 'How do I get a quote?', 'Can you guarantee Google rankings?']);
			return;
		}
		if (!m.a) { handoff(); return; }
		var acts = [];
		if (/quote|\$|price|start/i.test(m.q + ' ' + m.a)) { acts.push('quote'); }
		if (/portfolio|previous work/i.test(m.q)) { acts.push('portfolio'); }
		say('bot', m.a, acts);
		if (m.svc) { var sv = svcById(m.svc), more = sv.questions_and_answers.filter(function (x) { return x.answer && x.question !== m.q; }).map(function (x) { return x.question; }); setChips(more.slice(0, 3)); }
		else { setChips(KB.quick_replies); }
	}

	function ask(q) {
		q = (q || '').trim();
		if (!q) { return; }
		say('me', q);
		asked.push(q);
		chips.textContent = '';
		if (!KB) { load().then(function () { reply(q); }, function () { say('bot', 'I cannot load my answers right now. Please email ' + D.email + ' or message us on WhatsApp.', ['wa', 'email']); }); return; }
		setTimeout(function () { reply(q); }, 250);
	}

	/* ---------- lead form ---------- */
	var errBox = root.querySelector('[data-chat-err]');
	function showErr(t) { errBox.textContent = t; errBox.hidden = !t; }
	function freshNonce() {
		return fetch(D.ajax + '?action=bw_chat_nonce', { credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (j) {
			if (j && j.nonce) { lead.elements.bw_nonce.value = j.nonce; lead.elements.bw_t.value = j.t; }
		}).catch(function () {});
	}
	function openLead() {
		lead.hidden = false; form.hidden = true; chips.hidden = true; showErr('');
		if (!leadMsg.value && asked.length) { leadMsg.value = 'About: ' + asked.slice(-3).join(' / '); }
		freshNonce();
		lead.querySelector('input[name="bw_name"]').focus();
	}
	function closeLead() { lead.hidden = true; form.hidden = false; chips.hidden = false; }
	root.querySelector('[data-chat-lead-cancel]').addEventListener('click', closeLead);

	function send(retry) {
		var btn = lead.querySelector('button[type="submit"]'), name = lead.elements.bw_name.value.trim();
		var fd = new FormData(lead);
		fd.append('bw_ajax', '1');
		btn.disabled = true; showErr('');
		fetch(lead.getAttribute('action'), { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
			btn.disabled = false;
			if (j && j.ok) {
				closeLead(); lead.reset();
				say('bot', 'Thanks, ' + name + '. The team has your message and will reply by email. Nothing is booked until they confirm.');
			} else if (j && j.flag === 'expired' && !retry) {
				freshNonce().then(function () { send(true); });
			} else if (j && j.flag === 'slow') {
				closeLead();
				say('bot', 'You have sent a few messages already. Please message us on WhatsApp or email ' + D.email + '.', ['wa', 'email']);
			} else if (j && j.flag === 'error') {
				showErr('Please check your name, a full email address (like name@example.com) and a message of a few words.');
			} else {
				showErr('Could not send. Please try again, or email ' + D.email + '.');
			}
		}).catch(function () {
			btn.disabled = false;
			showErr('Could not send. Please try again, or email ' + D.email + '.');
		});
	}
	lead.addEventListener('submit', function (e) { e.preventDefault(); send(false); });

	/* ---------- open / close ---------- */
	function load() {
		if (KB) { return Promise.resolve(); }
		if (!loading) {
			loading = fetch(D.kb).then(function (r) { if (!r.ok) { throw new Error('kb'); } return r.json(); }).then(function (j) { KB = j.knowledge_base; build(); }).catch(function (e) { loading = null; throw e; });
		}
		return loading;
	}

	function open() {
		panel.hidden = false; launch.setAttribute('aria-expanded', 'true'); root.classList.add('is-open');
		if (!log.childNodes.length) {
			var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
			var img = document.createElement('img');
			img.className = 'chat__wave'; img.alt = ''; img.width = 160; img.height = 90;
			img.src = still ? D.still : D.wave;
			log.appendChild(img);
			history = restore();
			if (history.length) { history.forEach(render); }
			else { say('bot', 'Hi, I am the Bridgewell assistant. Ask about our services, prices or how to start. Anything I cannot answer goes to the team.'); }
		}
		load().then(function () { if (history.length <= 1) { setChips(KB.quick_replies); } }, function () {});
		setTimeout(function () { input.focus(); }, 50);
	}
	function close() { panel.hidden = true; launch.setAttribute('aria-expanded', 'false'); root.classList.remove('is-open'); launch.focus(); }

	launch.addEventListener('click', function () { panel.hidden ? open() : close(); });
	root.querySelector('[data-chat-close]').addEventListener('click', close);
	root.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { close(); } });
	form.addEventListener('submit', function (e) { e.preventDefault(); var v = input.value; input.value = ''; ask(v); });
})();
