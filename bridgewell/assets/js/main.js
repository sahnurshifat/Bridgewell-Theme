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
