<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#26382c">
    <meta name="description" content="Шишки — загородный отдых среди сосен. Выберите коттедж и отправьте заявку на бронирование.">
    <title>Шишки — отдых, который возвращает к себе</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shishki.css') }}">
</head>
<body>
    <div class="announcement"><span class="announcement-dot"></span> Место, где можно замедлиться и выдохнуть</div>
    <header class="site-header" id="top">
        <a class="brand" href="#top" aria-label="Шишки — на главную">
            <span class="brand-mark"><svg viewBox="0 0 42 42" aria-hidden="true"><path d="M21 3 8 21h7L6 32h12v7h6v-7h12l-9-11h7L21 3Z" fill="currentColor"/><path d="M21 14v25" stroke="#f4f1e8" stroke-width="1.5"/></svg></span>
            <span class="brand-name">шишки<span>.</span><small>загородный отдых</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false"><span></span><span></span></button>
        <nav class="main-nav" aria-label="Главная навигация">
            <a href="#cottages">Коттеджи</a><a href="#about">О комплексе</a><a href="#stay">Проживание</a><a href="#contacts">Контакты</a>
        </nav>
        <a class="header-action" href="#booking">Забронировать <span>↗</span></a>
    </header>

    <main>
        <section class="hero">
            <div class="hero-image" role="img" aria-label="Лесной пейзаж и уютный загородный дом"></div>
            <div class="hero-shade"></div>
            <div class="hero-content">
                <p class="eyebrow light"><span></span> ВАШЕ МЕСТО СИЛЫ</p>
                <h1>Поближе<br>к природе.<br><em>Подальше</em> от суеты.</h1>
                <p class="hero-copy">Тишина соснового леса, уютные коттеджи и время, которое наконец принадлежит вам.</p>
                <div class="hero-buttons"><a class="button button-light" href="#cottages">Выбрать коттедж <span>↘</span></a><a class="text-link light-link" href="#about">О комплексе <span>→</span></a></div>
            </div>
            <div class="hero-bottom"><span>01 / 04</span><span class="hero-bottom-line"></span><span>ОТДЫХ В РИТМЕ ПРИРОДЫ</span></div>
            <div class="hero-stamp"><span>slow</span><span>down</span><b>✳</b></div>
        </section>

        <section class="intro section-wrap" id="about">
            <div class="intro-label"><span class="section-index">01</span><span>МЕСТО ДЛЯ ПЕРЕЗАГРУЗКИ</span></div>
            <div class="intro-main">
                <h2>Иногда лучшее,<br>что можно сделать —<br><em>это остановиться.</em></h2>
                <div class="intro-text"><p>«Шишки» — пространство для спокойного отдыха за городом. Здесь утро начинается не с будильника, а с пения птиц, а вечер хочется провести в хорошей компании.</p><a class="text-link" href="#cottages">Найти свой коттедж <span>→</span></a></div>
            </div>
            <div class="intro-note"><span>ЛЕС · ВОЗДУХ · ТИШИНА</span><span>ВАШ ЗАГОРОДНЫЙ РИТМ</span></div>
        </section>

        <section class="cottages section-wrap" id="cottages">
            <div class="section-heading">
                <div><p class="eyebrow"><span></span> ПРОСТРАНСТВО ДЛЯ ВАШЕГО ОТДЫХА</p><h2>Выберите свой<br><em>домик в лесу</em></h2></div>
                <p class="heading-aside">Каждый день за городом<br>может стать маленьким<br>путешествием.</p>
            </div>
            <div class="cottage-grid">
                <article class="cottage-card cottage-large">
                    <a class="cottage-photo photo-one" href="#booking" data-cottage="Коттедж для двоих"><span class="photo-tag">Для двоих</span><span class="photo-arrow">↗</span></a>
                    <div class="cottage-info"><div><h3>Время вдвоём</h3><p>Камерный отдых для двоих</p></div><button class="round-arrow choose-cottage" data-cottage="Коттедж для двоих" aria-label="Выбрать коттедж для двоих">↗</button></div>
                </article>
                <article class="cottage-card">
                    <a class="cottage-photo photo-two" href="#booking" data-cottage="Семейный коттедж"><span class="photo-tag">Для семьи</span><span class="photo-arrow">↗</span></a>
                    <div class="cottage-info"><div><h3>В кругу своих</h3><p>Пространство для близких</p></div><button class="round-arrow choose-cottage" data-cottage="Семейный коттедж" aria-label="Выбрать семейный коттедж">↗</button></div>
                </article>
                <article class="cottage-card">
                    <a class="cottage-photo photo-three" href="#booking" data-cottage="Коттедж для компании"><span class="photo-tag">Для компании</span><span class="photo-arrow">↗</span></a>
                    <div class="cottage-info"><div><h3>Большая компания</h3><p>Встречи, которые запомнятся</p></div><button class="round-arrow choose-cottage" data-cottage="Коттедж для компании" aria-label="Выбрать коттедж для компании">↗</button></div>
                </article>
            </div>
            <p class="demo-note">Категории и изображения в этой версии демонстрационные — заменим их на реальные коттеджи и фотографии комплекса.</p>
        </section>

        <section class="quote-band">
            <div class="quote-image"></div><div class="quote-overlay"></div>
            <div class="quote-content"><span class="quote-mark">“</span><p>Не обязательно уезжать далеко,<br>чтобы почувствовать себя <em>по-настоящему далеко.</em></p><span class="quote-caption">ШИШКИ · МЕСТО ДЛЯ ВАШЕГО ВРЕМЕНИ</span></div>
        </section>

        <section class="features section-wrap" id="stay">
            <div class="features-heading"><p class="eyebrow"><span></span> МАЛЕНЬКИЕ РАДОСТИ</p><h2>Всё для простого<br><em>и хорошего отдыха</em></h2></div>
            <div class="feature-list">
                <div class="feature-item"><span class="feature-number">01</span><span class="feature-icon">⌂</span><div><h3>Уютное пространство</h3><p>Отдельный коттедж, в котором можно выдохнуть и почувствовать себя как дома.</p></div><span class="feature-plus">↗</span></div>
                <div class="feature-item"><span class="feature-number">02</span><span class="feature-icon">✳</span><div><h3>Природа вокруг</h3><p>Больше свежего воздуха, неспешных прогулок и красивых видов.</p></div><span class="feature-plus">↗</span></div>
                <div class="feature-item"><span class="feature-number">03</span><span class="feature-icon">♡</span><div><h3>Время с близкими</h3><p>Повод собраться вместе, отложить дела и провести время друг с другом.</p></div><span class="feature-plus">↗</span></div>
            </div>
            <p class="demo-note">Состав удобств, правила и дополнительные услуги будут уточнены по информации владельца комплекса.</p>
        </section>

        <section class="booking-section" id="booking">
            <div class="booking-image"></div><div class="booking-overlay"></div>
            <div class="booking-inner">
                <div class="booking-copy"><p class="eyebrow light"><span></span> ВАШ ОТДЫХ НАЧИНАЕТСЯ ЗДЕСЬ</p><h2>Пора сменить<br>городской шум<br>на <em>тишину леса.</em></h2><p>Оставьте заявку — администратор свяжется с вами, уточнит свободные даты и поможет с бронированием.</p><div class="booking-small">ЗАЯВКА НЕ ЯВЛЯЕТСЯ ПОДТВЕРЖДЕНИЕМ БРОНИ</div></div>
                <form class="booking-form" id="booking-form" method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    <h3>Оставить заявку</h3><p>Расскажите немного о поездке</p>
                    <label>Ваше имя<input name="name" type="text" placeholder="Как к вам обращаться?" required minlength="2"></label>
                    <label>Телефон<input name="phone" type="tel" placeholder="+7 (___) ___-__-__" required></label>
                    <label>Коттедж<select name="cottage" id="cottage-select"><option value="">Пока не выбрал(а)</option><option>Коттедж для двоих</option><option>Семейный коттедж</option><option>Коттедж для компании</option></select></label>
                    <div class="form-row"><label>Заезд<input name="arrival" type="date" required></label><label>Выезд<input name="departure" type="date" required></label></div>
                    <label>Комментарий<textarea name="comment" rows="2" placeholder="Количество гостей и пожелания"></textarea></label>
                    <button class="button button-dark" type="submit">Отправить заявку <span>↗</span></button>
                    <small>Нажимая кнопку, вы соглашаетесь на обработку персональных данных.</small>
                    <div class="form-feedback" role="status" aria-live="polite"></div>
                </form>
            </div>
        </section>

        <section class="contacts section-wrap" id="contacts">
            <div class="contacts-top"><div><p class="eyebrow"><span></span> БУДЕМ НА СВЯЗИ</p><h2>До встречи<br><em>среди сосен.</em></h2></div><p>Остались вопросы или хотите уточнить детали поездки? Напишите нам в сообщество — поможем разобраться.</p></div>
            <div class="contacts-bottom"><div><span class="contact-label">СООБЩЕСТВО ВКОНТАКТЕ</span><a class="contact-link" href="https://vk.ru/shishki_chel" target="_blank" rel="noopener">Написать нам <span>↗</span></a></div><div><span class="contact-label">ЛОКАЦИЯ</span><p class="contact-detail">Точный адрес и маршрут уточняются у администратора.</p></div><a class="social-link" href="https://vk.ru/shishki_chel" target="_blank" rel="noopener" aria-label="Сообщество ВКонтакте">vk ↗</a></div>
        </section>
    </main>
    <footer class="site-footer"><a class="brand footer-brand" href="#top"><span class="brand-mark"><svg viewBox="0 0 42 42" aria-hidden="true"><path d="M21 3 8 21h7L6 32h12v7h6v-7h12l-9-11h7L21 3Z" fill="currentColor"/></svg></span><span class="brand-name">шишки<span>.</span><small>загородный отдых</small></span></a><span>Место, где природа ближе.</span><a href="#top">Наверх ↑</a><small>© {{ date('Y') }} Шишки</small></footer>
    <script src="{{ asset('js/shishki.js') }}" defer></script>
</body>
</html>
