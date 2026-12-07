// Canobs Global Travel and Tours - Main JavaScript

document.addEventListener('DOMContentLoaded', function () {
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px',
        });

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('revealed'));
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (event) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                event.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.pageYOffset > 50);
        });
    }

    document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
        const images = Array.from(carousel.querySelectorAll('[data-hero-image]'));
        const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
        const indicators = Array.from(carousel.querySelectorAll('[data-hero-indicator]'));
        const currentCounter = carousel.querySelector('[data-hero-current]');
        const previousButton = carousel.querySelector('[data-hero-previous]');
        const nextButton = carousel.querySelector('[data-hero-next]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        if (images.length < 3 || images.length !== slides.length || indicators.length !== slides.length) {
            return;
        }

        let activeIndex = 0;
        let timer = null;
        let isHovered = false;
        let isFocused = false;

        const renderSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;

            images.forEach((image, imageIndex) => {
                image.classList.toggle('is-active', imageIndex === activeIndex);
            });

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
                slide.inert = !isActive;
            });

            indicators.forEach((indicator, indicatorIndex) => {
                const isActive = indicatorIndex === activeIndex;
                indicator.classList.toggle('is-active', isActive);
                if (isActive) {
                    indicator.setAttribute('aria-current', 'true');
                } else {
                    indicator.removeAttribute('aria-current');
                }
            });

            if (currentCounter) {
                currentCounter.textContent = String(activeIndex + 1).padStart(2, '0');
            }
        };

        const updateAutoplay = () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }

            if (currentCounter) {
                currentCounter.setAttribute('aria-live', reducedMotion.matches || isFocused ? 'polite' : 'off');
            }

            if (!reducedMotion.matches && !document.hidden && !isHovered && !isFocused) {
                timer = window.setInterval(() => renderSlide(activeIndex + 1), 6500);
            }
        };

        previousButton?.addEventListener('click', () => renderSlide(activeIndex - 1));
        nextButton?.addEventListener('click', () => renderSlide(activeIndex + 1));
        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                renderSlide(Number(indicator.dataset.heroIndicator));
            });
        });
        carousel.addEventListener('mouseenter', () => {
            isHovered = true;
            updateAutoplay();
        });
        carousel.addEventListener('mouseleave', () => {
            isHovered = false;
            updateAutoplay();
        });
        carousel.addEventListener('focusin', () => {
            isFocused = true;
            updateAutoplay();
        });
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                isFocused = false;
                updateAutoplay();
            }
        });
        document.addEventListener('visibilitychange', updateAutoplay);
        reducedMotion.addEventListener('change', updateAutoplay);

        renderSlide(0);
        updateAutoplay();
    });
});
