(function () {
    'use strict';

    document.documentElement.classList.add('js');

    var header = document.querySelector('[data-nv-header]');
    var nav = document.querySelector('[data-nv-nav]');
    var toggle = document.querySelector('[data-nv-nav-toggle]');
    var body = document.body;

    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if (toggle && nav) {
        var closeNav = function () {
            nav.classList.remove('is-open');
            toggle.classList.remove('is-active');
            body.classList.remove('is-nav-open');
        };

        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.classList.toggle('is-active', open);
            body.classList.toggle('is-nav-open', open);
        });

        nav.addEventListener('click', function (e) {
            if (e.target === nav) {
                closeNav();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeNav();
            }
        });
    }

    var slider = document.querySelector('[data-nv-slider]');
    var dotsWrap = document.querySelector('[data-nv-slider-dots]');
    var progressBar = document.querySelector('[data-nv-slider-progress]');
    var prevBtn = document.querySelector('[data-nv-slider-prev]');
    var nextBtn = document.querySelector('[data-nv-slider-next]');

    if (slider) {
        var slides = Array.from(slider.querySelectorAll('.nv-hero__slide'));
        var dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('button')) : [];
        var index = 0;
        var timer;
        var duration = 7000;
        var progressTimer;

        function show(next) {
            index = (next + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === index);
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === index);
            });
            restartProgress();
        }

        function next() {
            show(index + 1);
        }

        function prev() {
            show(index - 1);
        }

        function restartProgress() {
            clearInterval(timer);
            clearInterval(progressTimer);

            if (progressBar) {
                progressBar.style.width = '0%';
                var start = Date.now();
                progressTimer = setInterval(function () {
                    var pct = Math.min(((Date.now() - start) / duration) * 100, 100);
                    progressBar.style.width = pct + '%';
                }, 50);
            }

            if (slides.length > 1) {
                timer = setInterval(next, duration);
            }
        }

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                show(i);
                restartProgress();
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prev();
                restartProgress();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                next();
                restartProgress();
            });
        }

        restartProgress();
    }

    var revealEls = document.querySelectorAll('[data-nv-reveal]');

    if (revealEls.length && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });

        // Safety: never leave sections permanently hidden
        window.setTimeout(function () {
            revealEls.forEach(function (el) {
                el.classList.add('is-visible');
            });
        }, 2500);
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    var counters = document.querySelectorAll('[data-nv-count]');

    if (counters.length && 'IntersectionObserver' in window) {
        var countObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                var el = entry.target;
                var target = parseInt(el.getAttribute('data-nv-count'), 10) || 0;
                var suffix = el.getAttribute('data-nv-suffix') || '';
                var start = 0;
                var step = Math.max(1, Math.floor(target / 40));
                var interval = setInterval(function () {
                    start += step;
                    if (start >= target) {
                        start = target;
                        clearInterval(interval);
                    }
                    el.textContent = start + suffix;
                }, 30);

                countObserver.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach(function (el) {
            countObserver.observe(el);
        });
    }
})();
