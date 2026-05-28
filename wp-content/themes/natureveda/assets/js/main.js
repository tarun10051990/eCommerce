/**
 * NatureVeda - Main JavaScript
 *
 * @package NatureVeda
 */

(function ($) {
    'use strict';

    // ---------- Hero Slider ----------
    const HeroSlider = {
        currentSlide: 0,
        totalSlides: 0,
        autoPlayInterval: null,
        autoPlayDelay: 6000,

        init: function () {
            this.totalSlides = document.querySelectorAll('.hero-slide').length;
            if (this.totalSlides === 0) return;

            this.bindEvents();
            this.startAutoPlay();
        },

        bindEvents: function () {
            const prevBtn = document.querySelector('.hero-prev');
            const nextBtn = document.querySelector('.hero-next');
            const dots = document.querySelectorAll('.hero-dot');

            if (prevBtn) prevBtn.addEventListener('click', () => this.prevSlide());
            if (nextBtn) nextBtn.addEventListener('click', () => this.nextSlide());

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    this.goToSlide(parseInt(dot.dataset.slide));
                });
            });
        },

        goToSlide: function (index) {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-dot');

            slides.forEach((s) => s.classList.remove('active'));
            dots.forEach((d) => d.classList.remove('active'));

            this.currentSlide = index;
            slides[this.currentSlide].classList.add('active');
            dots[this.currentSlide].classList.add('active');

            this.resetAutoPlay();
        },

        nextSlide: function () {
            const next = (this.currentSlide + 1) % this.totalSlides;
            this.goToSlide(next);
        },

        prevSlide: function () {
            const prev = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            this.goToSlide(prev);
        },

        startAutoPlay: function () {
            this.autoPlayInterval = setInterval(() => this.nextSlide(), this.autoPlayDelay);
        },

        resetAutoPlay: function () {
            clearInterval(this.autoPlayInterval);
            this.startAutoPlay();
        },
    };

    // ---------- Sticky Header ----------
    const StickyHeader = {
        init: function () {
            const header = document.getElementById('site-header');
            if (!header) return;

            let lastScroll = 0;

            window.addEventListener('scroll', function () {
                const currentScroll = window.pageYOffset;
                if (currentScroll > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                lastScroll = currentScroll;
            });
        },
    };

    // ---------- Search Overlay ----------
    const SearchOverlay = {
        init: function () {
            const toggle = document.querySelector('.header-search-toggle');
            const overlay = document.getElementById('search-overlay');
            const close = document.getElementById('search-close');

            if (!toggle || !overlay) return;

            toggle.addEventListener('click', function () {
                overlay.classList.add('active');
                overlay.querySelector('.search-field').focus();
            });

            if (close) {
                close.addEventListener('click', function () {
                    overlay.classList.remove('active');
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    overlay.classList.remove('active');
                }
            });
        },
    };

    // ---------- Mobile Menu ----------
    const MobileMenu = {
        init: function () {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            const close = document.getElementById('mobile-menu-close');
            const overlay = document.getElementById('mobile-menu-overlay');

            if (!toggle || !menu) return;

            const openMenu = function () {
                menu.classList.add('active');
                if (overlay) overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            const closeMenu = function () {
                menu.classList.remove('active');
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
            };

            toggle.addEventListener('click', openMenu);
            if (close) close.addEventListener('click', closeMenu);
            if (overlay) overlay.addEventListener('click', closeMenu);
        },
    };

    // ---------- Back to Top ----------
    const BackToTop = {
        init: function () {
            const btn = document.getElementById('back-to-top');
            if (!btn) return;

            window.addEventListener('scroll', function () {
                if (window.pageYOffset > 400) {
                    btn.classList.add('visible');
                } else {
                    btn.classList.remove('visible');
                }
            });

            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        },
    };

    // ---------- Scroll Slider ----------
    function initScrollSlider(trackSelector, prevSelector, nextSelector, scrollAmount) {
        const track = document.querySelector(trackSelector);
        const prevBtn = document.querySelector(prevSelector);
        const nextBtn = document.querySelector(nextSelector);

        if (!track) return;

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                track.scrollBy({ left: -(scrollAmount || 300), behavior: 'smooth' });
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                track.scrollBy({ left: scrollAmount || 300, behavior: 'smooth' });
            });
        }
    }

    // ---------- Product Tabs ----------
    const ProductTabs = {
        init: function () {
            const tabs = document.querySelectorAll('.product-tab');
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (t) {
                        t.classList.remove('active');
                    });
                    tab.classList.add('active');
                });
            });
        },
    };

    // ---------- Smooth Scroll for Anchors ----------
    const SmoothScroll = {
        init: function () {
            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        },
    };

    // ---------- Animate on Scroll ----------
    const AnimateOnScroll = {
        init: function () {
            const observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('animate-in');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
            );

            document.querySelectorAll(
                '.value-card, .category-card, .testimonial-card, .product-card, .about-banner-card, .feature-item'
            ).forEach(function (el) {
                el.classList.add('animate-ready');
                observer.observe(el);
            });
        },
    };

    // ---------- Initialize Everything ----------
    document.addEventListener('DOMContentLoaded', function () {
        HeroSlider.init();
        StickyHeader.init();
        SearchOverlay.init();
        MobileMenu.init();
        BackToTop.init();
        ProductTabs.init();
        SmoothScroll.init();
        AnimateOnScroll.init();

        // Initialize sliders
        initScrollSlider('.concerns-track', '.concerns-prev', '.concerns-next', 320);
        initScrollSlider('.testimonials-track', '.testimonials-prev', '.testimonials-next', 380);
    });

})(jQuery);
