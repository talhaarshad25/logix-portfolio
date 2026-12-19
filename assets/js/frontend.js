/* Logix Portfolio Showcase – by Talha Arshad · Logixsols.com */
(function () {
	'use strict';

	var T = window.LXP_I18N || { close: 'Close', prev: 'Previous project', next: 'Next project' };
	var VARS = ['--lxp-accent', '--lxp-text', '--lxp-muted', '--lxp-border', '--lxp-popup-bg', '--lxp-media-bg', '--lxp-font-heading', '--lxp-font-body', '--lxp-font-number'];
	var ICON = {
		close: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" fill="none"/></svg>',
		prev: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="1.8" fill="none"/></svg>',
		next: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="1.8" fill="none"/></svg>'
	};

	/* ---------------- Popup (one shared modal) ---------------- */
	var modal, dialog, content, current = null, lastFocus = null;

	function buildModal() {
		if (modal) { return; }
		modal = document.createElement('div');
		modal.className = 'lxp-modal';
		modal.setAttribute('aria-hidden', 'true');
		modal.innerHTML =
			'<div class="lxp-modal-backdrop" data-close></div>' +
			'<div class="lxp-modal-dialog" role="dialog" aria-modal="true" aria-label="Project">' +
				'<div class="lxp-m-controls">' +
					'<button type="button" class="lxp-m-ctrl" data-prev aria-label="' + T.prev + '">' + ICON.prev + '</button>' +
					'<button type="button" class="lxp-m-ctrl" data-next aria-label="' + T.next + '">' + ICON.next + '</button>' +
					'<button type="button" class="lxp-m-ctrl" data-close aria-label="' + T.close + '">' + ICON.close + '</button>' +
				'</div>' +
				'<div class="lxp-modal-content"></div>' +
			'</div>';
		document.body.appendChild(modal);
		dialog = modal.querySelector('.lxp-modal-dialog');
		content = modal.querySelector('.lxp-modal-content');

		modal.addEventListener('click', function (e) {
			if (e.target.closest('[data-close]')) { close(); }
			else if (e.target.closest('[data-prev]')) { step(-1); }
			else if (e.target.closest('[data-next]')) { step(1); }
		});
		document.addEventListener('keydown', function (e) {
			if (!modal.classList.contains('is-open')) { return; }
			if (e.key === 'Escape') { close(); }
			else if (e.key === 'ArrowLeft') { step(-1); }
			else if (e.key === 'ArrowRight') { step(1); }
			else if (e.key === 'Tab') { trapFocus(e); }
		});
	}

	function trapFocus(e) {
		var f = dialog.querySelectorAll('a[href], button, [tabindex]:not([tabindex="-1"])');
		if (!f.length) { return; }
		var first = f[0], last = f[f.length - 1];
		if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
		else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
	}

	function visibleItems(wrap) {
		return Array.prototype.filter.call(wrap.querySelectorAll('.lxp-item'), function (el) {
			return !el.classList.contains('is-hidden');
		});
	}

	function open(item) {
		buildModal();
		var wrap = item.closest('.lxp-wrap');
		var cs = getComputedStyle(wrap);
		VARS.forEach(function (v) {
			var val = cs.getPropertyValue(v);
			if (val) { modal.style.setProperty(v, val.trim()); }
		});

		var tpl = item.querySelector('template.lxp-detail');
		content.innerHTML = '';
		content.appendChild(tpl.content.cloneNode(true));
		// Keep the visible number in sync with the filtered order.
		var n = item.querySelector('.lxp-card .lxp-num');
		var mn = content.querySelector('.lxp-num');
		if (n && mn) { mn.textContent = n.textContent; }
		if (wrap.classList.contains('lxp-no-numbers') && mn) { mn.style.display = 'none'; }

		var title = content.querySelector('.lxp-m-title');
		if (title) { dialog.setAttribute('aria-label', title.textContent); }

		var list = visibleItems(wrap);
		var single = list.length < 2;
		modal.querySelector('[data-prev]').style.display = single ? 'none' : '';
		modal.querySelector('[data-next]').style.display = single ? 'none' : '';

		var media = content.querySelector('.lxp-m-media');
		if (media) { media.scrollTop = 0; }

		current = item;
		if (!modal.classList.contains('is-open')) {
			lastFocus = document.activeElement;
			document.body.classList.add('lxp-lock');
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			setTimeout(function () { modal.querySelector('[data-close]').focus(); }, 60);
		}
	}

	function step(dir) {
		if (!current) { return; }
		var list = visibleItems(current.closest('.lxp-wrap'));
		var i = list.indexOf(current);
		var next = list[(i + dir + list.length) % list.length];
		if (next) { open(next); }
	}

	function close() {
		if (!modal) { return; }
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('lxp-lock');
		current = null;
		if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
	}

	/* ---------------- Filter + search ---------------- */
	function applyFilter(wrap) {
		var active = wrap.querySelector('.lxp-tab.is-active');
		var cat = active ? active.getAttribute('data-filter') : '*';
		var input = wrap.querySelector('.lxp-search input');
		var q = input ? input.value.trim().toLowerCase() : '';
		var shown = 0;

		wrap.querySelectorAll('.lxp-item').forEach(function (el) {
			var cats = (el.getAttribute('data-cats') || '').split(' ');
			var okCat = cat === '*' || cats.indexOf(cat) !== -1;
			var okQ = !q || (el.getAttribute('data-search') || '').indexOf(q) !== -1;
			var show = okCat && okQ;
			var wasHidden = el.classList.contains('is-hidden');
			el.classList.toggle('is-hidden', !show);
			el.classList.remove('is-alt');
			if (show) {
				shown++;
				var num = el.querySelector('.lxp-card .lxp-num');
				if (num) { num.textContent = (shown < 10 ? '0' : '') + shown; }
				if (shown % 2 === 0) { el.classList.add('is-alt'); }
				if (wasHidden) {
					el.classList.remove('is-entering');
					void el.offsetWidth;
					el.classList.add('is-entering');
				}
			}
		});

		var empty = wrap.querySelector('.lxp-empty');
		if (empty) { empty.hidden = shown > 0; }
		layoutMasonry(wrap);
		updateCarousel(wrap);
	}

	/* ---------------- Hover scroll for long screenshots ---------------- */
	function setupHoverScroll(wrap) {
		if (wrap.getAttribute('data-hover-scroll') !== '1') { return; }
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

		wrap.querySelectorAll('.lxp-media img').forEach(function (img) {
			var box = img.parentNode;
			function check() {
				if (!img.naturalWidth) { return; }
				var ratio = img.naturalHeight / img.naturalWidth;
				var boxRatio = box.clientHeight / Math.max(box.clientWidth, 1);
				box.classList.toggle('is-tall', ratio > boxRatio * 1.25);
			}
			if (img.complete) { check(); } else { img.addEventListener('load', check); }

			var card = box.closest('.lxp-card');
			card.addEventListener('mouseenter', function () {
				if (!box.classList.contains('is-tall')) { return; }
				var dist = img.offsetHeight - box.clientHeight;
				if (dist <= 0) { return; }
				var secs = Math.min(9, Math.max(1.6, dist / 380));
				img.style.transitionDuration = secs + 's';
				img.style.transform = 'translateY(-' + dist + 'px)';
			});
			card.addEventListener('mouseleave', function () {
				if (!box.classList.contains('is-tall')) { return; }
				img.style.transitionDuration = '1s';
				img.style.transform = '';
			});
		});
	}

	/* ---------------- Masonry (row-ordered, so numbers read left → right) ---------------- */
	function layoutMasonry(wrap) {
		if (wrap.getAttribute('data-layout') !== 'masonry') { return; }
		var grid = wrap.querySelector('.lxp-items');
		var row = parseFloat(getComputedStyle(grid).gridAutoRows) || 4;
		wrap.querySelectorAll('.lxp-item').forEach(function (el) {
			if (el.classList.contains('is-hidden')) { return; }
			el.style.gridRowEnd = 'auto';
			el.style.gridRowEnd = 'span ' + Math.ceil(el.getBoundingClientRect().height / row);
		});
	}

	function setupMasonry(wrap) {
		if (wrap.getAttribute('data-layout') !== 'masonry') { return; }
		var t;
		function later() { clearTimeout(t); t = setTimeout(function () { layoutMasonry(wrap); }, 60); }
		wrap.querySelectorAll('img').forEach(function (img) { if (!img.complete) { img.addEventListener('load', later); } });
		window.addEventListener('resize', later);
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(later); }
	}

	/* ---------------- Carousel ---------------- */
	function updateCarousel(wrap) {
		if (wrap.getAttribute('data-layout') !== 'carousel') { return; }
		var track = wrap.querySelector('.lxp-items');
		var prev = wrap.querySelector('.lxp-cprev');
		var next = wrap.querySelector('.lxp-cnext');
		if (!track || !prev || !next) { return; }
		var max = track.scrollWidth - track.clientWidth - 2;
		prev.disabled = track.scrollLeft <= 2;
		next.disabled = track.scrollLeft >= max;
	}

	function setupCarousel(wrap) {
		if (wrap.getAttribute('data-layout') !== 'carousel') { return; }
		var track = wrap.querySelector('.lxp-items');
		function by(dir) {
			var item = track.querySelector('.lxp-item:not(.is-hidden)');
			var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
			var w = item ? item.getBoundingClientRect().width + gap : track.clientWidth;
			track.scrollBy({ left: dir * w, behavior: 'smooth' });
		}
		wrap.querySelector('.lxp-cprev').addEventListener('click', function () { by(-1); });
		wrap.querySelector('.lxp-cnext').addEventListener('click', function () { by(1); });
		track.addEventListener('scroll', function () { updateCarousel(wrap); }, { passive: true });
		window.addEventListener('resize', function () { updateCarousel(wrap); });
		updateCarousel(wrap);
	}

	/* ---------------- Init ---------------- */
	function init(wrap) {
		if (wrap.__lxp) { return; }
		wrap.__lxp = true;

		wrap.addEventListener('click', function (e) {
			var tab = e.target.closest('.lxp-tab');
			if (tab && wrap.contains(tab)) {
				wrap.querySelectorAll('.lxp-tab').forEach(function (t) {
					t.classList.toggle('is-active', t === tab);
					t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
				});
				applyFilter(wrap);
				return;
			}
			var card = e.target.closest('.lxp-card');
			if (card && wrap.contains(card)) {
				e.preventDefault();
				open(card.closest('.lxp-item'));
			}
		});

		var input = wrap.querySelector('.lxp-search input');
		if (input) {
			input.addEventListener('input', function () { applyFilter(wrap); });
		}

		setupHoverScroll(wrap);
		setupCarousel(wrap);
		setupMasonry(wrap);
		applyFilter(wrap);
	}

	function initAll(root) {
		(root || document).querySelectorAll('.lxp-wrap').forEach(init);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () { initAll(); });
	} else {
		initAll();
	}

	// Elementor editor / preview: re-init when the widget re-renders.
	window.addEventListener('elementor/frontend/init', function () {
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction('frontend/element_ready/logix_portfolio.default', function ($scope) {
				initAll($scope[0]);
			});
		}
	});

	// Open a project directly from a link like /page/#project-123
	window.addEventListener('load', function () {
		var m = /^#project-(\d+)$/.exec(window.location.hash);
		if (!m) { return; }
		var card = document.querySelector('.lxp-card[href="#project-' + m[1] + '"]');
		if (card) { open(card.closest('.lxp-item')); }
	});
})();
