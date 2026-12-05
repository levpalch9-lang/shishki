document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');

    toggle?.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    nav?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            nav.classList.remove('open');
            toggle?.setAttribute('aria-expanded', 'false');
        });
    });


    // Align section content itself below the sticky header, not the padded section edge.
    const header = document.querySelector('.site-header');
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const hash = link.getAttribute('href');
            if (!hash || hash === '#') return;

            const target = document.querySelector(hash);
            if (!target) return;

            event.preventDefault();
            nav?.classList.remove('open');
            toggle?.setAttribute('aria-expanded', 'false');

            const headerHeight = header?.getBoundingClientRect().height || 0;
            const sectionPadding = Number.parseFloat(getComputedStyle(target).paddingTop) || 0;
            const targetTop = hash === '#top'
                ? 0
                : window.scrollY + target.getBoundingClientRect().top + sectionPadding - headerHeight - 22;

            history.pushState(null, '', hash);
            window.scrollTo({
                top: Math.max(0, targetTop),
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
            });
        });
    });

    const cottageSelect = document.querySelector('#cottage-select');
    document.querySelectorAll('.choose-cottage, .cottage-photo[data-cottage]').forEach((item) => {
        item.addEventListener('click', () => {
            const cottage = item.dataset.cottage;
            if (cottage && cottageSelect) cottageSelect.value = cottage;
        });
    });

    const arrival = document.querySelector('input[name="arrival"]');
    const departure = document.querySelector('input[name="departure"]');
    const today = new Date();
    const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    if (arrival) arrival.min = localDate;
    if (departure) departure.min = localDate;
    arrival?.addEventListener('change', () => {
        if (departure) {
            departure.min = arrival.value || localDate;
            if (departure.value && departure.value <= arrival.value) departure.value = '';
        }
    });

    const form = document.querySelector('#booking-form');
    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const feedback = form.querySelector('.form-feedback');
        const submit = form.querySelector('button[type="submit"]');
        const data = new FormData(form);

        if (data.get('departure') <= data.get('arrival')) {
            feedback.textContent = 'Дата выезда должна быть позже даты заезда.';
            feedback.style.color = '#a34d3d';
            return;
        }

        submit.disabled = true;
        submit.style.opacity = '.65';
        feedback.textContent = 'Отправляем заявку…';
        feedback.style.color = '#697365';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: data
            });
            const result = await response.json();

            if (!response.ok) {
                const messages = result.errors ? Object.values(result.errors).flat() : [result.message || 'Не удалось отправить заявку.'];
                throw new Error(messages.join(' '));
            }

            feedback.textContent = result.message;
            feedback.style.color = '#486b4e';
            form.reset();
            if (arrival) arrival.min = localDate;
            if (departure) departure.min = localDate;
        } catch (error) {
            feedback.textContent = error.message || 'Ошибка соединения. Попробуйте ещё раз.';
            feedback.style.color = '#a34d3d';
        } finally {
            submit.disabled = false;
            submit.style.opacity = '1';
        }
    });
});