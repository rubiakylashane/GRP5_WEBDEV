/* Additive UI behaviour for index.php + discoverypage.php (pairs with css/site-polish.css):
   - back-to-top button
   - hero slide dots (kept in sync with the existing carousel, which is left untouched)
   - keyboard access for the category cards
   - fade-in on scroll for the homepage sections                                              */
(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    ready(function () {
        /* ---------- Back to top ---------- */
        var top = document.createElement('button');
        top.type = 'button';
        top.className = 'back-to-top';
        top.setAttribute('aria-label', 'Back to top');
        top.innerHTML = '<i class="fa-solid fa-arrow-up" aria-hidden="true"></i>';
        top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        document.body.appendChild(top);
        function toggleTop() { top.classList.toggle('show', window.scrollY > 600); }
        window.addEventListener('scroll', toggleTop, { passive: true });
        toggleTop();

        /* ---------- Hero dots + scroll cue ---------- */
        var hero = document.querySelector('.hero-carousel');
        var slides = hero ? hero.querySelectorAll('.slide') : [];
        if (hero && slides.length > 1) {
            var dots = document.createElement('div');
            dots.className = 'hero-dots';
            dots.setAttribute('role', 'tablist');
            var dotEls = [];
            slides.forEach(function (_, i) {
                var d = document.createElement('button');
                d.type = 'button';
                d.className = 'hero-dot';
                d.setAttribute('aria-label', 'Show slide ' + (i + 1));
                d.addEventListener('click', function () {
                    var next = document.getElementById('nextSlide');
                    var cur = activeIndex();
                    if (!next || cur === i) return;
                    // drive the existing controller so its autoplay timer resets too
                    var guard = slides.length;
                    while (activeIndex() !== i && guard-- > 0) next.click();
                });
                dots.appendChild(d);
                dotEls.push(d);
            });
            hero.appendChild(dots);

            function activeIndex() {
                for (var i = 0; i < slides.length; i++) if (slides[i].classList.contains('active')) return i;
                return 0;
            }
            function sync() {
                var a = activeIndex();
                dotEls.forEach(function (d, i) {
                    d.classList.toggle('active', i === a);
                    d.setAttribute('aria-current', i === a ? 'true' : 'false');
                });
            }
            new MutationObserver(sync).observe(hero.querySelector('.carousel-container'), { attributes: true, subtree: true, attributeFilter: ['class'] });
            sync();
        }
        if (hero && !hero.querySelector('.hero-scroll-cue') && document.querySelector('.features-bar')) {
            var cue = document.createElement('a');
            cue.className = 'hero-scroll-cue';
            cue.href = '#featuresBar';
            cue.innerHTML = 'Scroll<i class="fa-solid fa-chevron-down" aria-hidden="true"></i>';
            // scroll without putting #featuresBar in the address bar
            cue.addEventListener('click', function (e) {
                e.preventDefault();
                var t = document.getElementById('featuresBar');
                if (t) t.scrollIntoView({ behavior: 'smooth' });
            });
            hero.appendChild(cue);
        }

        /* ---------- Category cards: keyboard access ---------- */
        document.querySelectorAll('.category-card').forEach(function (c) {
            var label = (c.querySelector('span') || {}).textContent || 'category';
            c.setAttribute('role', 'link');
            c.setAttribute('tabindex', '0');
            c.setAttribute('aria-label', 'Shop ' + label.toLowerCase());
            c.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); c.click(); }
            });
        });

        /* ---------- Fade in homepage sections as they scroll into view ---------- */
        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            var targets = document.querySelectorAll('.features-bar ~ .section-container, .our-story-section');
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('uk-in'); io.unobserve(en.target); }
                });
            }, { threshold: 0.08 });
            targets.forEach(function (t) {
                var r = t.getBoundingClientRect();
                if (r.top < window.innerHeight) return;        // already on screen: leave it alone
                t.classList.add('uk-reveal');
                io.observe(t);
            });
        }
    });
})();
