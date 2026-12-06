/**
 * SODA & COOKIES — the only script on the site (~3 KB).
 * Nav toggle + scroll state, gallery lightbox, before/after slider.
 */
(() => {
	'use strict';

	/* Nav: open/close on small screens, turn solid after scrolling past the top */
	const nav = document.querySelector('[data-nav]');
	if (nav) {
		const toggle = nav.querySelector('[data-nav-toggle]');
		const setOpen = (open) => {
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', String(open));
		};

		toggle?.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				setOpen(false);
				toggle.focus();
			}
		});
		window.matchMedia('(min-width: 992px)').addEventListener('change', (e) => e.matches && setOpen(false));

		if (nav.dataset.variant === 'dark') {
			const onScroll = () => nav.classList.toggle('is-solid', window.scrollY > 10);
			onScroll();
			window.addEventListener('scroll', onScroll, { passive: true });
		}
	}

	/* Lightbox: native <dialog>, keyboard and swipe friendly */
	const dialog = document.querySelector('[data-lightbox-dialog]');
	const items = [...document.querySelectorAll('[data-lightbox]')];
	if (dialog && items.length && typeof dialog.showModal === 'function') {
		const img = dialog.querySelector('[data-lightbox-img]');
		const caption = dialog.querySelector('[data-lightbox-caption]');
		const prev = dialog.querySelector('[data-lightbox-prev]');
		const next = dialog.querySelector('[data-lightbox-next]');
		let index = 0;
		let group = items;

		const show = (i) => {
			index = (i + group.length) % group.length;
			const link = group[index];
			const thumb = link.querySelector('img');
			img.src = link.href;
			img.alt = thumb ? thumb.alt : '';
			caption.textContent = link.dataset.caption || '';
			prev.hidden = next.hidden = group.length < 2;
			// Warm up the next image.
			const ahead = group[(index + 1) % group.length];
			if (ahead) new Image().src = ahead.href;
		};

		items.forEach((link) => {
			link.addEventListener('click', (e) => {
				if (e.metaKey || e.ctrlKey || e.shiftKey) return;
				e.preventDefault();
				const scope = link.closest('[data-gallery]');
				group = scope ? [...scope.querySelectorAll('[data-lightbox]')] : items;
				show(group.indexOf(link));
				dialog.showModal();
			});
		});

		prev.addEventListener('click', () => show(index - 1));
		next.addEventListener('click', () => show(index + 1));
		dialog.querySelector('[data-lightbox-close]').addEventListener('click', () => dialog.close());
		dialog.addEventListener('click', (e) => {
			if (e.target === dialog || e.target.classList.contains('lightbox__figure')) dialog.close();
		});
		dialog.addEventListener('keydown', (e) => {
			if (e.key === 'ArrowLeft') show(index - 1);
			if (e.key === 'ArrowRight') show(index + 1);
		});
		dialog.addEventListener('close', () => {
			img.src = 'data:,';
			group[index]?.focus();
		});

		let startX = null;
		dialog.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
		dialog.addEventListener('touchend', (e) => {
			if (startX === null) return;
			const dx = e.changedTouches[0].clientX - startX;
			if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
			startX = null;
		});
	}

	/* Before / after: a range input drives a CSS variable */
	document.querySelectorAll('[data-compare]').forEach((el) => {
		const range = el.querySelector('input[type="range"]');
		const update = () => el.style.setProperty('--pos', `${range.value}%`);
		range?.addEventListener('input', update);
		update();
	});
})();
