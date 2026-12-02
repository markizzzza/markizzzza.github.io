<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Главная';
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <span class="eyebrow">ШКОЛА ИНОСТРАННЫХ ЯЗЫКОВ</span>
                <h1>Откройте мир <span>новых возможностей</span></h1>
                <p class="hero-lead">Изучайте иностранные языки с квалифицированными преподавателями. Выбирайте удобный формат и двигайтесь к своей цели в комфортном темпе.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary-custom" href="signup.php">Записаться на бесплатный урок</a>
                    <a class="btn btn-outline-custom" href="courses.php">Посмотреть курсы</a>
                </div>
                <div class="hero-proof"><span class="proof-dot"></span> Группы 6–8 человек или индивидуальные занятия</div>
            </div>
            <div class="hero-visual reveal">
                <div class="hero-photo-wrap">
                    <img src="assets/images/students-language-class.jpg" alt="Слушатели на занятии по иностранному языку">
                </div>
                <div class="hero-floating-card"><strong>4 языка</strong><span>для учёбы, работы и путешествий</span></div>
                <div class="hero-sticker">LEARN<br>MORE</div>
            </div>
        </div>
        <div class="hero-wave" aria-hidden="true"></div>
    </section>

    <section class="section benefits-section" id="advantages">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow">ПОЧЕМУ МЫ</span>
                <h2>Учиться может быть <span>удобно</span></h2>
                <p>Продуманная программа, понятные условия и внимание к каждому слушателю.</p>
            </div>
            <div class="benefit-grid">
                <article class="benefit-card reveal">
                    <div class="benefit-icon">✦</div>
                    <h3>Опытные педагоги</h3>
                    <p>Курсы ведут квалифицированные преподаватели. Многие имеют опыт работы за рубежом или являются носителями языка.</p>
                </article>
                <article class="benefit-card reveal">
                    <div class="benefit-icon">◷</div>
                    <h3>Удобный график</h3>
                    <p>Занимайтесь индивидуально или в небольших группах с комфортной наполняемостью 6–8 человек.</p>
                </article>
                <article class="benefit-card reveal">
                    <div class="benefit-icon">✓</div>
                    <h3>Понятная стоимость</h3>
                    <p>Отсутствие скрытых платежей, прозрачные тарифы и гибкая система скидок.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section course-preview-section">
        <div class="container">
            <div class="section-heading section-heading-row reveal">
                <div><span class="eyebrow">ВЫБЕРИТЕ НАПРАВЛЕНИЕ</span><h2>Наши <span>курсы</span></h2></div>
                <a class="text-link" href="courses.php">Все курсы <span aria-hidden="true">→</span></a>
            </div>
            <div class="mini-course-grid">
                <a class="mini-course reveal" href="courses.php#english"><img src="assets/images/english-course.jpg" alt="Английский язык"><span>Английский</span></a>
                <a class="mini-course reveal" href="courses.php#chinese"><img src="assets/images/chinese-course.jpg" alt="Китайский язык"><span>Китайский</span></a>
                <a class="mini-course reveal" href="courses.php#italian"><img src="assets/images/italian-course.jpg" alt="Итальянский язык"><span>Итальянский</span></a>
                <a class="mini-course reveal" href="courses.php#spanish"><img src="assets/images/spanish-course.jpg" alt="Испанский язык"><span>Испанский</span></a>
            </div>
        </div>
    </section>

    <section class="section reviews-section" aria-labelledby="reviews-title">
        <div class="container reviews-layout">
            <div class="reviews-intro reveal">
                <span class="eyebrow">ОТЗЫВЫ</span>
                <h2 id="reviews-title">Истории <span>обучения</span></h2>
                <p>Примеры отзывов для демонстрации слайдера. Перед публикацией замените их на реальные отзывы слушателей.</p>
                <div class="slider-controls">
                    <button type="button" class="slider-arrow" id="review-prev" aria-label="Предыдущий отзыв">←</button>
                    <button type="button" class="slider-arrow" id="review-next" aria-label="Следующий отзыв">→</button>
                </div>
            </div>
            <div class="review-slider reveal" aria-live="polite">
                <article class="review-slide is-active">
                    <div class="stars" aria-label="5 из 5">★★★★★</div>
                    <blockquote>«Понравилось, что занятия проходят в комфортном темпе, а преподаватель уделяет внимание разговорной практике».</blockquote>
                    <div class="review-author"><span class="avatar">А</span><span><strong>Слушатель курса</strong><small>Английский язык · пример отзыва</small></span></div>
                </article>
                <article class="review-slide">
                    <div class="stars" aria-label="5 из 5">★★★★★</div>
                    <blockquote>«Небольшая группа помогает не стесняться говорить. Уроки структурированы, а материалы понятные».</blockquote>
                    <div class="review-author"><span class="avatar">М</span><span><strong>Слушатель курса</strong><small>Китайский язык · пример отзыва</small></span></div>
                </article>
                <article class="review-slide">
                    <div class="stars" aria-label="5 из 5">★★★★★</div>
                    <blockquote>«Удобно подобрать расписание и тариф. Теперь могу использовать новые фразы во время поездок».</blockquote>
                    <div class="review-author"><span class="avatar">Е</span><span><strong>Слушатель курса</strong><small>Итальянский язык · пример отзыва</small></span></div>
                </article>
                <div class="slider-dots" id="review-dots" aria-label="Выбор отзыва">
                    <button class="is-active" type="button" aria-label="Отзыв 1"></button>
                    <button type="button" aria-label="Отзыв 2"></button>
                    <button type="button" aria-label="Отзыв 3"></button>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-inner reveal">
            <div><span class="eyebrow">ПЕРВЫЙ ШАГ</span><h2>Начните говорить увереннее</h2><p>Оставьте заявку, чтобы выбрать курс и обсудить удобное расписание.</p></div>
            <a href="signup.php" class="btn btn-light-custom">Записаться на бесплатный урок <span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
