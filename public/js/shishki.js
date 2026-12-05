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
    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        const feedback = form.querySelector('.form-feedback');
        const data = new FormData(form);
        if (data.get('departure') <= data.get('arrival')) {
            feedback.textContent = 'Дата выезда должна быть позже даты заезда.';
            feedback.style.color = '#a34d3d';
            return;
        }
        feedback.textContent = 'Демонстрационная форма: заявка пока не отправляется. После подключения базы данных она будет поступать администратору.';
        feedback.style.color = '#486b4e';
    });
});