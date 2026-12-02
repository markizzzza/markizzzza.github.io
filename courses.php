<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Курсы';
$courses = course_catalog();
$tariffs = tariff_catalog();
$priceData = [];
foreach ($courses as $slug => $course) {
    $priceData[$slug] = $course['prices'];
}
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="page-hero page-hero-compact">
        <div class="container reveal">
            <span class="eyebrow">ВЫБЕРИТЕ СВОЙ МАРШРУТ</span>
            <h1>Курсы <span>иностранных языков</span></h1>
            <p>Актуальные направления, описание программ и примерная стоимость обучения.</p>
        </div>
    </section>

    <section class="section courses-section">
        <div class="container">
            <div class="course-grid">
                <?php foreach ($courses as $slug => $course): ?>
                    <article class="course-card reveal" id="<?= e($slug) ?>">
                        <div class="course-image"><img src="assets/images/<?= e($course['image']) ?>" alt="Курс: <?= e($course['name']) ?>"></div>
                        <div class="course-content">
                            <div class="course-card-top"><span class="course-tag">ОНЛАЙН-КУРС</span><span class="course-price">от <?= e(format_rub(min($course['prices']))) ?> / занятие</span></div>
                            <h2><?= e($course['name']) ?></h2>
                            <p><?= e($course['description']) ?></p>
                            <a class="text-link" href="signup.php?course=<?= e($slug) ?>">Выбрать курс <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section calculator-section" id="calculator">
        <div class="container calculator-layout">
            <div class="calculator-copy reveal">
                <span class="eyebrow">ПЛАНИРУЙТЕ ОБУЧЕНИЕ</span>
                <h2>Калькулятор <span>стоимости</span></h2>
                <p>Выберите язык, тариф, продолжительность одного занятия и количество занятий в месяц. Стоимость рассчитывается по тарифным ценам из приложения к заданию.</p>
                <div class="tariff-notes">
                    <?php foreach ($tariffs as $tariff): ?>
                        <div><strong><?= e($tariff['name']) ?>:</strong> <?= e($tariff['description']) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="calculator-card reveal">
                <div class="calc-field"><label for="calc-course">Язык</label><select id="calc-course" class="form-select">
                    <?php foreach ($courses as $slug => $course): ?><option value="<?= e($slug) ?>"><?= e($course['name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="calc-field"><label for="calc-tariff">Тариф</label><select id="calc-tariff" class="form-select">
                    <?php foreach ($tariffs as $code => $tariff): ?><option value="<?= e($code) ?>"><?= e($tariff['name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="calc-two-cols">
                    <div class="calc-field"><label for="calc-duration">Длительность занятия</label><select id="calc-duration" class="form-select"><option value="45">45 минут</option><option value="60" selected>60 минут</option><option value="90">90 минут</option></select></div>
                    <div class="calc-field"><label for="calc-lessons">Занятий в месяц</label><select id="calc-lessons" class="form-select"><?php for ($n=8; $n<=15; $n++): ?><option value="<?= $n ?>" <?= $n===10?'selected':'' ?>><?= $n ?></option><?php endfor; ?></select></div>
                </div>
                <div class="calc-result"><span>Примерная стоимость за месяц</span><strong id="calc-total">—</strong><small id="calc-breakdown">Выберите параметры курса</small></div>
                <a href="signup.php" id="calc-signup" class="btn btn-primary-custom w-100">Записаться на бесплатный урок</a>
                <p class="calc-note">В приложении к заданию цена указана за одно занятие. Отдельные цены для разной длительности занятия не приведены, поэтому длительность сохраняется как выбранный параметр, а расчёт выполняется по цене тарифа за занятие.</p>
            </div>
        </div>
        <script type="application/json" id="course-price-data"><?= json_encode($priceData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
