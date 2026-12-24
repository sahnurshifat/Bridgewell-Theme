/* Bridgewell panel: mobile menu and delete confirmation. */
(function () {
	var btn = document.querySelector('[data-panel-menu]'), side = document.getElementById('side');
	if (btn && side) {
		btn.addEventListener('click', function () {
			var open = side.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
	document.querySelectorAll('form[data-confirm]').forEach(function (f) {
		f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); } });
	});
	var n = document.querySelector('.notice[role="status"]');
	if (n) { setTimeout(function () { n.style.display = 'none'; }, 4000); }
})();
