/* Tour & Travel theme scripts (jQuery 4 + Bootstrap 5 + Swiper + GLightbox) */
(function ($) {
    'use strict';

    var csrf = $('meta[name="csrf-token"]').attr('content');

    // header shadow / solid background after scroll + back to top
    var $header = $('.site-header'), $toTop = $('.back-to-top');
    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        $header.toggleClass('scrolled', y > 40);
        $toTop.toggleClass('show', y > 500);
    }
    $(window).on('scroll', onScroll);
    onScroll();

    $toTop.on('click', function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // reveal on scroll
    if ('IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(function (el) { revealObserver.observe(el); });

        // count up numbers: <span data-count="1500">0</span>
        var countObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target, target = parseFloat(el.dataset.count) || 0, start = null, duration = 1600;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / duration, 1);
                    el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
                    if (p < 1) requestAnimationFrame(step); else el.textContent = target.toLocaleString();
                }
                requestAnimationFrame(step);
                countObserver.unobserve(el);
            });
        }, { threshold: 0.5 });
        document.querySelectorAll('[data-count]').forEach(function (el) { countObserver.observe(el); });
    } else {
        $('.reveal').addClass('in');
        $('[data-count]').each(function () { this.textContent = this.dataset.count; });
    }

    // sliders
    if (typeof Swiper !== 'undefined') {
        if (document.querySelector('.hero .swiper')) {
            var slides = document.querySelectorAll('.hero .swiper-slide').length;
            new Swiper('.hero .swiper', {
                effect: 'fade',
                fadeEffect: { crossFade: true },
                speed: 1000,
                loop: slides > 1,
                autoplay: slides > 1 ? { delay: 6000, disableOnInteraction: false } : false,
                pagination: { el: '.hero .swiper-pagination', clickable: true },
                navigation: { nextEl: '.hero-next', prevEl: '.hero-prev' }
            });
        }

        if (document.querySelector('.swiper-testimonials')) {
            new Swiper('.swiper-testimonials', {
                spaceBetween: 24,
                slidesPerView: 1,
                loop: document.querySelectorAll('.swiper-testimonials .swiper-slide').length > 3,
                autoplay: { delay: 5000, disableOnInteraction: false },
                pagination: { el: '.swiper-testimonials .swiper-pagination', clickable: true },
                breakpoints: { 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } }
            });
        }

        if (document.querySelector('.swiper-partners')) {
            new Swiper('.swiper-partners', {
                slidesPerView: 2,
                spaceBetween: 20,
                loop: document.querySelectorAll('.swiper-partners .swiper-slide').length > 6,
                autoplay: { delay: 2500, disableOnInteraction: false },
                breakpoints: { 576: { slidesPerView: 3 }, 992: { slidesPerView: 5 }, 1200: { slidesPerView: 6 } }
            });
        }

        if (document.querySelector('.tour-gallery')) {
            var thumbs = document.querySelector('.tour-thumbs') ? new Swiper('.tour-thumbs', {
                spaceBetween: 10,
                slidesPerView: 3,
                watchSlidesProgress: true,
                breakpoints: { 576: { slidesPerView: 5 } }
            }) : null;
            new Swiper('.tour-gallery', {
                spaceBetween: 10,
                navigation: { nextEl: '.tour-gallery .swiper-button-next', prevEl: '.tour-gallery .swiper-button-prev' },
                thumbs: thumbs ? { swiper: thumbs } : undefined
            });
        }
    }

    // lightbox for any [data-gallery] link
    if (typeof GLightbox !== 'undefined' && document.querySelector('.glightbox')) {
        GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });
    }

    // listing sort select => submit its form
    $(document).on('change', '.js-auto-submit', function () {
        $(this).closest('form').trigger('submit');
    });

    // newsletter (footer) ajax subscribe
    $(document).on('submit', '.newsletter-form', function (e) {
        e.preventDefault();
        var $form = $(this), $msg = $form.siblings('.newsletter-msg'), $btn = $form.find('button');
        $btn.prop('disabled', true);
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            dataType: 'json',
            headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            data: $form.serialize()
        }).done(function (res) {
            $msg.css('color', '#7ee2b8').text(res.message);
            $form[0].reset();
        }).fail(function (xhr) {
            var res = xhr.responseJSON || {};
            $msg.css('color', '#ffb199').text(res.message || 'Something went wrong. Please try again.');
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    // close mobile menu after clicking a same-page link
    $(document).on('click', '.offcanvas-menu a[href*="#"]', function () {
        var el = document.getElementById('mobileMenu');
        if (el && window.bootstrap) bootstrap.Offcanvas.getOrCreateInstance(el).hide();
    });

})(jQuery);
