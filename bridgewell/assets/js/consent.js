/* Cookie choice. GA4 loads only after "Accept". The choice is kept in this browser. */
(function () {
	var cfg = window.bwConsent;
	var box = document.getElementById('bw-cookie');
	if (!cfg || !cfg.ga || !box) { return; }
	var KEY = 'bwConsent', loaded = false;

	function get() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
	function set(v) { try { localStorage.setItem(KEY, v); } catch (e) {} }

	function load() {
		if (loaded) { return; }
		loaded = true;
		window.dataLayer = window.dataLayer || [];
		window.gtag = function () { window.dataLayer.push(arguments); };
		window.gtag('js', new Date());
		window.gtag('config', cfg.ga, { anonymize_ip: true });
		var s = document.createElement('script');
		s.async = true;
		s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.ga);
		document.head.appendChild(s);
	}

	function clearGA() {
		var names = document.cookie.split(';');
		var host = location.hostname.split('.');
		var roots = [location.hostname, '.' + location.hostname, '.' + host.slice(-2).join('.')];
		names.forEach(function (c) {
			var n = c.split('=')[0].trim();
			if (n.indexOf('_ga') === 0) {
				roots.forEach(function (d) { document.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + d; });
				document.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
			}
		});
	}

	function show() { box.hidden = false; }
	function hide() { box.hidden = true; }

	var saved = get();
	if (saved === 'yes') { load(); } else if (saved !== 'no') { show(); }

	document.addEventListener('click', function (e) {
		var t = e.target.closest ? e.target.closest('[data-consent], [data-consent-open]') : null;
		if (!t) { return; }
		if (t.hasAttribute('data-consent-open')) { show(); var b = box.querySelector('[data-consent="yes"]'); if (b) { b.focus(); } return; }
		var v = t.getAttribute('data-consent');
		set(v);
		hide();
		if (v === 'yes') { load(); } else { clearGA(); }
	});
})();
