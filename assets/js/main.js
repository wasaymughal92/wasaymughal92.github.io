/* Abdul Wasay M. Portfolio v7.0.0 — vanilla JS, no jQuery. */
(function () {
	'use strict';

	var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Preloader ---------- */
	var preloader = document.getElementById('preloader');
	var preloaderStart = Date.now();
	function hidePreloader() {
		if (!preloader || preloader.classList.contains('done')) {
			document.body.classList.remove('awp-loading');
			return;
		}
		var wait = reducedMotion ? 0 : Math.max(0, 900 - (Date.now() - preloaderStart));
		window.setTimeout(function () {
			preloader.classList.add('done');
			document.body.classList.remove('awp-loading');
			window.setTimeout(function () {
				if (preloader.parentNode) { preloader.parentNode.removeChild(preloader); }
			}, 650);
		}, wait);
	}
	if (document.readyState === 'complete') {
		hidePreloader();
	} else {
		window.addEventListener('load', hidePreloader);
		window.setTimeout(hidePreloader, 2800); /* never trap the visitor */
	}

	/* ---------- Theme toggle (persisted) ---------- */
	var toggle = document.getElementById('theme-toggle');
	function syncToggleLabel() {
		if (!toggle) { return; }
		var isLight = document.documentElement.getAttribute('data-theme') === 'light';
		toggle.setAttribute('aria-label', isLight ? 'Switch to dark mode' : 'Switch to light mode');
	}
	syncToggleLabel();
	if (toggle) {
		toggle.addEventListener('click', function () {
			var next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
			document.documentElement.setAttribute('data-theme', next);
			try { window.localStorage.setItem('awp-theme', next); } catch (e) {}
			syncToggleLabel();
		});
	}

	/* ---------- Mobile menu ---------- */
	var header = document.getElementById('site-header');
	var menuToggle = document.getElementById('menu-toggle');
	if (header && menuToggle) {
		menuToggle.addEventListener('click', function () {
			var open = header.classList.toggle('nav-open');
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		});
		header.querySelectorAll('.nav-link').forEach(function (link) {
			link.addEventListener('click', function () {
				header.classList.remove('nav-open');
				menuToggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	/* ---------- Scrollspy ---------- */
	var spyLinks = {};
	document.querySelectorAll('[data-spy]').forEach(function (link) {
		spyLinks[link.getAttribute('data-spy')] = link;
	});
	var spySections = ['home', 'about', 'services', 'clients', 'works', 'contact']
		.map(function (id) { return document.getElementById(id); })
		.filter(Boolean);

	function updateSpy() {
		var probe = window.scrollY + window.innerHeight * 0.38;
		var current = 'home';
		spySections.forEach(function (section) {
			if (section.offsetTop <= probe) { current = section.id; }
		});
		Object.keys(spyLinks).forEach(function (id) {
			spyLinks[id].classList.toggle('is-active', id === current);
		});
	}

	/* ---------- Back to top ---------- */
	var backToTop = document.getElementById('back-to-top');
	if (backToTop) {
		backToTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
		});
	}

	/* ---------- Why-me active row ---------- */
	var whyRows = Array.prototype.slice.call(document.querySelectorAll('.why-row'));
	function updateWhy() {
		if (!whyRows.length) { return; }
		var center = window.innerHeight * 0.55;
		var best = null;
		var bestDistance = Infinity;
		whyRows.forEach(function (row) {
			var rect = row.getBoundingClientRect();
			var distance = Math.abs(rect.top + rect.height / 2 - center);
			if (distance < bestDistance) { bestDistance = distance; best = row; }
		});
		whyRows.forEach(function (row) {
			row.classList.toggle('is-active', row === best);
		});
	}

	var ticking = false;
	function onScroll() {
		if (ticking) { return; }
		ticking = true;
		window.requestAnimationFrame(function () {
			updateSpy();
			updateWhy();
			if (backToTop) {
				backToTop.classList.toggle('show', window.scrollY > window.innerHeight * 0.9);
			}
			ticking = false;
		});
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	onScroll();

	/* ---------- Scroll reveal ---------- */
	var revealItems = document.querySelectorAll('.reveal');
	if (reducedMotion || !('IntersectionObserver' in window)) {
		revealItems.forEach(function (item) { item.classList.add('in'); });
	} else {
		var revealObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('in');
					revealObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.15 });
		revealItems.forEach(function (item) { revealObserver.observe(item); });
	}

	/* ---------- Animated counters (re-trigger on re-entry) ---------- */
	function animateCount(el) {
		var target = parseInt(el.getAttribute('data-count'), 10) || 0;
		if (reducedMotion) { el.textContent = String(target); return; }
		var duration = 1700;
		var start = null;
		function step(timestamp) {
			if (!start) { start = timestamp; }
			var progress = Math.min((timestamp - start) / duration, 1);
			var eased = 1 - Math.pow(1 - progress, 3);
			el.textContent = String(Math.round(target * eased));
			if (progress < 1) { window.requestAnimationFrame(step); }
		}
		window.requestAnimationFrame(step);
	}
	var counters = document.querySelectorAll('.stat-number[data-count]');
	if ('IntersectionObserver' in window) {
		var countObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					animateCount(entry.target);
				} else {
					entry.target.textContent = '0';
				}
			});
		}, { threshold: 0.45 });
		counters.forEach(function (counter) { countObserver.observe(counter); });
	} else {
		counters.forEach(animateCount);
	}

	/* ---------- More Projects ---------- */
	var moreButton = document.getElementById('more-projects');
	var worksGrid = document.getElementById('works-grid');
	if (moreButton && worksGrid) {
		moreButton.addEventListener('click', function () {
			var expanded = worksGrid.classList.toggle('show-all');
			moreButton.textContent = expanded ? 'Show Less' : 'More Projects';
			moreButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
		});
	}

	/* ---------- Reviews carousel (manual only, no autoplay) ---------- */
	var slides = Array.prototype.slice.call(document.querySelectorAll('.review-slide'));
	if (slides.length > 1) {
		var currentSlide = 0;
		var showSlide = function (index) {
			currentSlide = (index + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				slide.classList.toggle('is-active', i === currentSlide);
			});
		};
		var prev = document.getElementById('review-prev');
		var next = document.getElementById('review-next');
		if (prev) { prev.addEventListener('click', function () { showSlide(currentSlide - 1); }); }
		if (next) { next.addEventListener('click', function () { showSlide(currentSlide + 1); }); }
	}
})();
