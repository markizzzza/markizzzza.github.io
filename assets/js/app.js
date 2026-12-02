(() => {
    'use strict';

    // Мобильная навигация.
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const opened = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(opened));
        });
    }

    // Плавное появление блоков при прокрутке.
    const revealItems = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealItems.forEach(item => observer.observe(item));
    } else {
        revealItems.forEach(item => item.classList.add('is-visible'));
    }

    // Слайдер отзывов.
    const slides = Array.from(document.querySelectorAll('.review-slide'));
    const dots = Array.from(document.querySelectorAll('#review-dots button'));
    if (slides.length) {
        let current = 0;
        const showSlide = index => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === current);
                dot.setAttribute('aria-pressed', String(i === current));
            });
        };
        document.getElementById('review-prev')?.addEventListener('click', () => showSlide(current - 1));
        document.getElementById('review-next')?.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
    }

    // Данные калькулятора курса. Стоимость за занятие берётся из приложения.
    const priceNode = document.getElementById('course-price-data');
    let prices = {};
    if (priceNode) {
        try { prices = JSON.parse(priceNode.textContent); } catch (error) { console.error('Ошибка тарифных данных', error); }
    }

    const courseSelect = document.getElementById('calc-course') || document.getElementById('course_slug');
    const tariffSelect = document.getElementById('calc-tariff') || document.getElementById('tariff_code');
    const lessonsSelect = document.getElementById('calc-lessons') || document.getElementById('lessons_per_month');
    const totalNode = document.getElementById('calc-total') || document.getElementById('signup-estimate');
    const breakdownNode = document.getElementById('calc-breakdown');
    const durationSelect = document.getElementById('calc-duration') || document.getElementById('duration_minutes');

    const formatRub = value => new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
    const updateCalculator = () => {
        if (!courseSelect || !tariffSelect || !lessonsSelect || !totalNode) return;
        const course = courseSelect.value;
        const tariff = tariffSelect.value;
        const count = Number(lessonsSelect.value);
        const unit = Number(prices?.[course]?.[tariff]);
        if (!Number.isFinite(unit) || !Number.isFinite(count)) {
            totalNode.textContent = '—';
            return;
        }
        const total = unit * count;
        totalNode.textContent = formatRub(total);
        if (breakdownNode) {
            const duration = durationSelect?.value ? ` · ${durationSelect.value} минут` : '';
            breakdownNode.textContent = `${formatRub(unit)} × ${count} занятий${duration}`;
        }
        const signupLink = document.getElementById('calc-signup');
        if (signupLink) signupLink.href = `signup.php?course=${encodeURIComponent(course)}`;
    };

    [courseSelect, tariffSelect, lessonsSelect, durationSelect].forEach(element => {
        element?.addEventListener('change', updateCalculator);
    });
    updateCalculator();

    // Проверка формы в браузере. Сервер повторно проверяет каждый параметр.
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        signupForm.addEventListener('submit', event => {
            if (!signupForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                signupForm.classList.add('was-validated');
                signupForm.querySelector(':invalid')?.focus();
            }
        });

        const phone = document.getElementById('phone');
        phone?.addEventListener('input', () => {
            // Не подменяем данные автоматически: только удаляем пробелы по краям.
            phone.value = phone.value.trimStart();
        });
    }
})();
