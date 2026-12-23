(function () {
	'use strict';

	var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function initHeaderScroll() {
		var header = document.querySelector('[data-site-header]');
		if (!header) {
			return;
		}
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 18);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	function initMobileNav() {
		var toggle = document.querySelector('.nav-toggle');
		var nav = document.getElementById('primary-navigation');
		if (!toggle || !nav) {
			return;
		}
		toggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});
	}

	function initHeroSlideshow() {
		var root = document.querySelector('[data-hero-slideshow]');
		if (!root) {
			return;
		}
		var slides = Array.prototype.slice.call(root.querySelectorAll('[data-hero-slide]'));
		if (slides.length === 0) {
			return;
		}
		var dots = Array.prototype.slice.call(root.querySelectorAll('[data-hero-dot]'));
		var prevBtn = root.querySelector('[data-hero-prev]');
		var nextBtn = root.querySelector('[data-hero-next]');
		var current = 0;
		var timer = null;

		function animateSlideText(slide) {
			if (prefersReducedMotion || typeof window.gsap === 'undefined') {
				return;
			}
			var targets = slide.querySelectorAll('.hero-slide__eyebrow, .hero-slide__headline, .hero-slide__subtext, .hero-slide__actions');
			window.gsap.fromTo(
				targets,
				{ y: 22, opacity: 0 },
				{ y: 0, opacity: 1, duration: 0.75, stagger: 0.09, ease: 'power3.out', clearProps: 'transform,opacity' }
			);
		}

		function goTo(nextIndex) {
			if (slides.length <= 1) {
				return;
			}
			var target = (nextIndex + slides.length) % slides.length;
			if (target === current) {
				return;
			}

			slides[current].classList.remove('is-active');
			slides[current].setAttribute('aria-hidden', 'true');
			if (dots[current]) {
				dots[current].classList.remove('is-active');
				dots[current].setAttribute('aria-selected', 'false');
			}

			current = target;
			slides[current].classList.add('is-active');
			slides[current].setAttribute('aria-hidden', 'false');
			if (dots[current]) {
				dots[current].classList.add('is-active');
				dots[current].setAttribute('aria-selected', 'true');
			}

			animateSlideText(slides[current]);
		}

		function startAutoplay() {
			if (prefersReducedMotion || slides.length <= 1) {
				return;
			}
			stopAutoplay();
			timer = window.setInterval(function () {
				goTo(current + 1);
			}, 6500);
		}

		function stopAutoplay() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(current - 1);
				startAutoplay();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(current + 1);
				startAutoplay();
			});
		}

		dots.forEach(function (dot, idx) {
			dot.addEventListener('click', function () {
				goTo(idx);
				startAutoplay();
			});
		});

		root.addEventListener('mouseenter', stopAutoplay);
		root.addEventListener('mouseleave', startAutoplay);

		animateSlideText(slides[0]);
		startAutoplay();
	}

	function initGsapAnimations() {
		if (prefersReducedMotion || typeof window.gsap === 'undefined') {
			return;
		}
		var gsap = window.gsap;
		if (typeof window.ScrollTrigger !== 'undefined') {
			gsap.registerPlugin(window.ScrollTrigger);
		}

		var bannerItems = document.querySelectorAll('.gs-banner-reveal');
		if (bannerItems.length) {
			gsap.fromTo(
				bannerItems,
				{ y: 20, opacity: 0 },
				{ y: 0, opacity: 1, duration: 0.8, stagger: 0.12, ease: 'power3.out', clearProps: 'transform,opacity' }
			);
		}

		var reveals = document.querySelectorAll('.gs-reveal');
		reveals.forEach(function (el) {
			gsap.fromTo(
				el,
				{ y: 22, opacity: 0 },
				{
					y: 0,
					opacity: 1,
					duration: 0.7,
					ease: 'power2.out',
					clearProps: 'transform,opacity',
					scrollTrigger: {
						trigger: el,
						start: 'top 95%',
						once: true
					}
				}
			);
		});

		if (typeof window.ScrollTrigger !== 'undefined') {
			window.addEventListener('load', function () {
				window.ScrollTrigger.refresh();
			});
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		initHeaderScroll();
		initMobileNav();
		initHeroSlideshow();
		initGsapAnimations();
	});
})();
