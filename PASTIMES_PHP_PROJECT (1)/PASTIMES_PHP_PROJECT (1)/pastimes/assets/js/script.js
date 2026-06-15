/*
 * Pastimes - front-end interactions
 * Vanilla JavaScript - no frameworks required.
 */

(function () {
    'use strict';

    /* ---------- Mobile nav toggle ---------- */
    const navToggle = document.getElementById('navToggle');
    const siteNav = document.getElementById('siteNav');
    if (navToggle && siteNav) {
        navToggle.addEventListener('click', function () {
            siteNav.classList.toggle('is-open');
        });
    }

    /* ---------- Shrink header on scroll ---------- */
    const header = document.getElementById('siteHeader');
    if (header) {
        let lastY = 0;
        window.addEventListener('scroll', function () {
            const y = window.scrollY;
            if (y > 20) {
                header.style.boxShadow = '0 1px 0 rgba(217, 204, 180, 0.6)';
            } else {
                header.style.boxShadow = 'none';
            }
            lastY = y;
        }, { passive: true });
    }

    /* ---------- Auto-hide flash messages ---------- */
    document.querySelectorAll('.flash').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 5000);
    });

    /* ---------- Role picker visual state ---------- */
    document.querySelectorAll('.role-option input').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.role-option').forEach(function (opt) {
                opt.classList.remove('is-active');
            });
            radio.closest('.role-option').classList.add('is-active');
        });
    });

    /* ---------- Light form validation feedback ---------- */
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let firstInvalid = null;
            form.querySelectorAll('input, select, textarea').forEach(function (field) {
                if (field.willValidate && !field.checkValidity()) {
                    field.style.borderColor = '#b1431f';
                    if (!firstInvalid) firstInvalid = field;
                } else {
                    field.style.borderColor = '';
                }
            });
            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    });

    /* ---------- Clear field highlight on input ---------- */
    document.querySelectorAll('input, select, textarea').forEach(function (field) {
        field.addEventListener('input', function () { field.style.borderColor = ''; });
    });

    /* ---------- Confirm before clearing cart ---------- */
    document.querySelectorAll('form').forEach(function (form) {
        const action = form.querySelector('input[name="action"]');
        if (action && action.value === 'clear') {
            form.addEventListener('submit', function (e) {
                if (!confirm('Clear everything from your cart?')) {
                    e.preventDefault();
                }
            });
        }
    });

    /* ---------- Smooth hover for product cards ---------- */
    document.querySelectorAll('.product-card').forEach(function (card) {
        card.addEventListener('mouseenter', function () {
            card.style.cursor = 'pointer';
        });
    });

    /* ---------- Simple keyboard escape for mobile nav ---------- */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && siteNav && siteNav.classList.contains('is-open')) {
            siteNav.classList.remove('is-open');
        }
    });
})();
