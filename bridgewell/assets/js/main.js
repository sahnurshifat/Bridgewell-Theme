/* Bridgewell: mobile menu. No dependencies. */
(function () {
	'use strict';

	var header = document.querySelector('.site-header');
	var toggle = document.querySelector('.nav-toggle');
	if (!header || !toggle) {
		return;
	}

	function setOpen(open) {
		header.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}

	toggle.addEventListener('click', function () {
		setOpen(!header.classList.contains('is-open'));
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && header.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	var links = header.querySelectorAll('.site-nav a');
	for (var i = 0; i < links.length; i++) {
		links[i].addEventListener('click', function () {
			setOpen(false);
		});
	}

	var desktop = window.matchMedia('(min-width: 961px)');
	var onChange = function (event) {
		if (event.matches) {
			setOpen(false);
		}
	};
	if (desktop.addEventListener) {
		desktop.addEventListener('change', onChange);
	}
})();

/* Loading screen: hide once the page has loaded (shown for at least ~1.4s, never longer than 3.5s). */
(function () {
	var root = document.documentElement;
	if (!root.classList.contains('bw-loading')) { return; }
	var done = false;
	function finish() {
		if (done) { return; }
		done = true;
		root.classList.add('bw-loaded');
		try { sessionStorage.setItem('bwSeen', '1'); } catch (e) {}
		setTimeout(function () { root.classList.remove('bw-loading', 'bw-loaded'); }, 500);
	}
	var start = window.bwLoadStart || Date.now();
	function onLoad() { setTimeout(finish, Math.max(0, 1400 - (Date.now() - start))); }
	if (document.readyState === 'complete') { onLoad(); } else { window.addEventListener('load', onLoad); }
	setTimeout(finish, 3500);
})();

/* Hero video: respect "reduce motion" by showing the still poster instead. */
(function () {
	var v = document.querySelector('.hero__video');
	if (v && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		v.removeAttribute('autoplay');
		v.pause();
	}
})();

/* Services accordion: one panel open at a time. */
(function () {
	var acc = document.querySelector('[data-acc]');
	if (!acc) { return; }
	var items = acc.querySelectorAll('.acc__item');
	function open(item) {
		items.forEach(function (i) {
			var on = i === item;
			i.classList.toggle('is-open', on);
			i.querySelector('.acc__btn').setAttribute('aria-expanded', on ? 'true' : 'false');
		});
		var art = item.querySelector('.svc-art');
		if (art) { art.classList.remove('svc-art'); void art.offsetWidth; art.classList.add('svc-art'); }
	}
	items.forEach(function (item) {
		item.querySelector('.acc__btn').addEventListener('click', function () { open(item); });
	});
})();

/* Tools carousel: duplicate the list so the loop is seamless. */
(function () {
	var t = document.querySelector('.tools__track');
	if (t && t.children.length === 1) {
		var c = t.firstElementChild.cloneNode(true);
		c.setAttribute('aria-hidden', 'true');
		t.appendChild(c);
	}
})();

/* Portfolio: the active window comes to the front, the others stack behind it. */
(function () {
	var root = document.querySelector('[data-desk]');
	if (!root) { return; }
	var wins = root.querySelectorAll('.win'), notes = root.querySelectorAll('.note'), tabs = root.querySelectorAll('.pf__tab');
	var n = wins.length;
	function show(a) {
		wins.forEach(function (w, i) {
			var p = (i - a + n) % n;
			w.style.setProperty('--p', p);
			w.setAttribute('data-p', p);
		});
		notes.forEach(function (x, i) { x.classList.toggle('is-active', i === a); });
		tabs.forEach(function (t, i) { t.classList.toggle('is-active', i === a); t.setAttribute('aria-pressed', i === a ? 'true' : 'false'); });
	}
	tabs.forEach(function (t, i) { t.addEventListener('click', function () { show(i); }); });
	wins.forEach(function (w, i) { w.addEventListener('click', function () { show(i); }); });
	show(0);
})();

/* Quote form: one question at a time. Without JavaScript every question shows on one page. */
(function () {
	var form = document.querySelector('[data-qform]');
	if (!form) { return; }
	var steps = Array.prototype.slice.call(form.querySelectorAll('[data-step]'));
	var back = form.querySelector('[data-qback]'), next = form.querySelector('[data-qnext]'), send = form.querySelector('[data-qsend]');
	var bar = form.querySelector('[data-qbar]'), count = form.querySelector('[data-qcount]');
	var i = 0;
	form.classList.add('is-stepped');
	function valid(step) {
		var ok = true;
		step.querySelectorAll('input, textarea, select').forEach(function (f) {
			if (ok && !f.checkValidity()) { f.reportValidity(); ok = false; }
		});
		return ok;
	}
	function show(n, focus) {
		i = n;
		steps.forEach(function (s, k) { s.classList.toggle('is-current', k === n); });
		back.hidden = n === 0;
		next.hidden = n === steps.length - 1;
		send.hidden = n !== steps.length - 1;
		bar.style.width = ((n + 1) / steps.length * 100) + '%';
		count.textContent = 'Step ' + (n + 1) + ' of ' + steps.length;
		if (focus) { steps[n].querySelector('legend').focus(); }
	}
	next.addEventListener('click', function () { if (valid(steps[i])) { show(i + 1, true); } });
	back.addEventListener('click', function () { show(i - 1, true); });
	form.addEventListener('change', function (e) {
		// Picking an option moves on by itself (steps 1 and 2).
		if (e.target.type === 'radio' && i < 2) { setTimeout(function () { show(i + 1, true); }, 220); }
	});
	form.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && i < steps.length - 1) {
			e.preventDefault();
			if (valid(steps[i])) { show(i + 1, true); }
		}
	});
	form.addEventListener('submit', function (e) {
		for (var k = 0; k < steps.length; k++) {
			if (!valid(steps[k])) { e.preventDefault(); show(k, false); return; }
		}
	});
	var picked = form.querySelector('input[name="bw_service"]:checked');
	show(picked ? 1 : 0, false);
})();

/* Live Dhaka time in the footer. */
(function () {
	var el = document.querySelector('[data-dhaka-time]');
	if (!el || !window.Intl) { return; }
	function tick() {
		try {
			el.textContent = ' \u00b7 ' + new Intl.DateTimeFormat('en-GB', { hour: 'numeric', minute: '2-digit', hour12: true, timeZone: 'Asia/Dhaka' }).format(new Date()) + ' now';
		} catch (e) {}
	}
	tick();
	setInterval(tick, 30000);
})();

/* Portfolio: the front window tilts a little toward the pointer (mouse only). */
(function () {
	var desk = document.querySelector('.desk');
	if (!desk || !window.matchMedia) { return; }
	if (!matchMedia('(hover: hover) and (pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
	desk.addEventListener('pointermove', function (e) {
		var r = desk.getBoundingClientRect();
		var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
		desk.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
		desk.style.setProperty('--rx', (-y * 6).toFixed(2) + 'deg');
	});
	desk.addEventListener('pointerleave', function () {
		desk.style.setProperty('--ry', '0deg');
		desk.style.setProperty('--rx', '0deg');
	});
})();

/* One-time reveals: the process line, the closing "bridge" drawing. */
(function () {
	var els = document.querySelectorAll('[data-trk], [data-lets], [data-reveal]');
	if (!els.length) { return; }
	if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('is-in'); }); return; }
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
		});
	}, { threshold: 0.35 });
	els.forEach(function (e) { io.observe(e); });
})();

/* The ribbon drifts a little as the page scrolls. */
(function () {
	var el = document.querySelector('[data-parallax]');
	if (!el || !window.matchMedia || matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
	var ticking = false;
	function update() {
		ticking = false;
		var r = el.parentNode.getBoundingClientRect(), vh = window.innerHeight;
		if (r.bottom < 0 || r.top > vh) { return; }
		var p = (r.top + r.height / 2 - vh / 2) / vh;
		el.style.transform = 'translateY(' + (p * -60).toFixed(1) + 'px)';
	}
	window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
	update();
})();

/* Videos only run while you can see them: saves data, battery and CPU. */
(function () {
	var vids = document.querySelectorAll('video[data-vplay]');
	if (!vids.length) { return; }
	var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (still || !('IntersectionObserver' in window)) { vids.forEach(function (v) { v.removeAttribute('autoplay'); v.pause(); }); return; }
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			var v = en.target;
			if (en.isIntersecting) { var p = v.play(); if (p && p.catch) { p.catch(function () {}); } } else { v.pause(); }
		});
	}, { rootMargin: '120px' });
	vids.forEach(function (v) { io.observe(v); });
})();

/* Reach map: live city times, and how your clock compares to Dhaka. */
(function () {
	var chips = document.querySelectorAll('.chip__time[data-tz]');
	var you = document.querySelector('[data-you]');
	if (!chips.length || !window.Intl) { return; }
	var base = you ? you.textContent.trim() : '';
	function fmt(tz) {
		try { return new Intl.DateTimeFormat([], { hour: 'numeric', minute: '2-digit', timeZone: tz }).format(new Date()); } catch (e) { return ''; }
	}
	function tick() {
		chips.forEach(function (c) { c.textContent = fmt(c.getAttribute('data-tz')); });
		if (!you) { return; }
		var mine = -new Date().getTimezoneOffset();
		var diff = (360 - mine) / 60;
		var abs = Math.abs(diff);
		var rel = diff === 0 ? 'the same time as you' : (abs % 1 ? abs.toFixed(1) : abs) + ' hour' + (abs === 1 ? '' : 's') + (diff > 0 ? ' ahead of you' : ' behind you');
		var local = '';
		try { local = new Intl.DateTimeFormat([], { hour: 'numeric', minute: '2-digit' }).format(new Date()); } catch (e) {}
		you.innerHTML = '';
		var a = document.createElement('span');
		a.innerHTML = 'Where you are it is <strong></strong>. Dhaka is ' + rel + '. ';
		a.querySelector('strong').textContent = local;
		you.appendChild(a);
		if (base) { you.appendChild(document.createTextNode(base)); }
	}
	tick();
	setInterval(tick, 30000);
})();
