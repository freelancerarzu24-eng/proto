/**
 * Main JavaScript File for Organic Grocery Theme
 */

document.addEventListener('DOMContentLoaded', function () {

	// 1. Mobile Menu Toggle
	const menuToggle = document.querySelector('.mobile-menu-toggle');
	const navWrapper = document.getElementById('primary-nav-wrapper');

	if (menuToggle && navWrapper) {
		menuToggle.addEventListener('click', function () {
			const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', !isExpanded);
			navWrapper.classList.toggle('is-open');
		});
	}

	// 2. Hero Slider Carousel (Vanilla JS)
	const heroCarousel = document.getElementById('hero-carousel');
	if (heroCarousel) {
		const slides = heroCarousel.querySelectorAll('.carousel-slide');
		const dots = heroCarousel.querySelectorAll('.carousel-dot');
		const prevBtn = heroCarousel.querySelector('.prev-btn');
		const nextBtn = heroCarousel.querySelector('.next-btn');
		let currentSlide = 0;
		let slideInterval;

		function showSlide(index) {
			if (index >= slides.length) currentSlide = 0;
			else if (index < 0) currentSlide = slides.length - 1;
			else currentSlide = index;

			slides.forEach((slide, i) => {
				slide.classList.toggle('active', i === currentSlide);
			});

			dots.forEach((dot, i) => {
				dot.classList.toggle('active', i === currentSlide);
			});
		}

		function startAutoSlide() {
			slideInterval = setInterval(function () {
				showSlide(currentSlide + 1);
			}, 5000);
		}

		function stopAutoSlide() {
			clearInterval(slideInterval);
		}

		if (prevBtn && nextBtn) {
			prevBtn.addEventListener('click', function () {
				stopAutoSlide();
				showSlide(currentSlide - 1);
				startAutoSlide();
			});

			nextBtn.addEventListener('click', function () {
				stopAutoSlide();
				showSlide(currentSlide + 1);
				startAutoSlide();
			});
		}

		dots.forEach((dot, index) => {
			dot.addEventListener('click', function () {
				stopAutoSlide();
				showSlide(index);
				startAutoSlide();
			});
		});

		heroCarousel.addEventListener('mouseenter', stopAutoSlide);
		heroCarousel.addEventListener('mouseleave', startAutoSlide);

		startAutoSlide();
	}

	// 3. Homepage AJAX Product Category Tabs
	const tabButtons = document.querySelectorAll('.product-tab-buttons .tab-btn');
	const tabResultsGrid = document.getElementById('product-tab-results');

	if (tabButtons.length > 0 && tabResultsGrid && typeof og_params !== 'undefined') {
		tabButtons.forEach(button => {
			button.addEventListener('click', function () {
				tabButtons.forEach(btn => btn.classList.remove('active'));
				this.classList.add('active');

				const category = this.getAttribute('data-category');

				tabResultsGrid.style.opacity = '0.5';

				const formData = new FormData();
				formData.append('action', 'og_filter_products');
				formData.append('nonce', og_params.nonce);
				formData.append('category', category);

				fetch(og_params.ajax_url, {
					method: 'POST',
					body: formData
				})
				.then(response => response.text())
				.then(html => {
					tabResultsGrid.innerHTML = html;
					tabResultsGrid.style.opacity = '1';
				})
				.catch(err => {
					console.error('Error fetching tab products:', err);
					tabResultsGrid.style.opacity = '1';
				});
			});
		});
	}

});
