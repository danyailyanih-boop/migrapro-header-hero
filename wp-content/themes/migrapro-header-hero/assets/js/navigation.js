(() => {
	'use strict';

	const header = document.querySelector('[data-site-header]');
	if (!header) return;

	const toggle = header.querySelector('[data-menu-toggle]');
	const nav = header.querySelector('[data-primary-nav]');
	if (!toggle || !nav) return;

	const desktop = window.matchMedia('(min-width: 1200px)');

	const setOpen = (open, returnFocus = false) => {
		header.classList.toggle('is-menu-open', open);
		document.body.classList.toggle('menu-open', open);
		toggle.setAttribute('aria-expanded', String(open));
		toggle.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');

		if (!open && returnFocus) toggle.focus();
	};

	toggle.addEventListener('click', () => {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	nav.addEventListener('click', (event) => {
		if (event.target.closest('a')) setOpen(false, true);
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && header.classList.contains('is-menu-open')) {
			setOpen(false, true);
		}
	});

	document.addEventListener('click', (event) => {
		if (!header.contains(event.target) && header.classList.contains('is-menu-open')) {
			setOpen(false);
		}
	});

	const closeAtDesktop = (event) => {
		if (event.matches) setOpen(false);
	};

	if (desktop.addEventListener) desktop.addEventListener('change', closeAtDesktop);
	else desktop.addListener(closeAtDesktop);
})();
