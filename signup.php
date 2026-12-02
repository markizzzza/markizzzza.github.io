<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Запись на бесплатный урок';
$courses = course_catalog();
$tariffs = tariff_catalog();
$errors = [];
$success = $_SESSION['signup_success'] ?? null;
unset($_SESSION['signup_success']);

$requestedCourse = $_GET['course'] ?? 'english';
if (!is_string($requestedCourse) || !isset($courses[$requestedCourse])) {
    $requestedCourse = 'english';
}

$values = [
    'full_name' => '',
    'phone' => '',
    'email' => '',
    'course_slug' => $requestedCourse,
    'tariff_code' => 'economy',
    'duration_minutes' => '60',
    'lessons_per_month' => '10',
    'consent' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) {
        if ($key === 'consent') {
            $values[$key] = isset($_POST[$key]) ? '1' : '';
        } else {
            $rawValue = $_POST[$key] ?? $default;
            $values[$key] = is_string($rawValue) ? trim($rawValue) : '';
        }
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Не удалось проверить форму. Обновите страницу и попробуйте ещё раз.';
    }
    if (!preg_match('/^[А-Яа-яЁё ]{3,100}$/u', $values['full_name'])) {
        $errors[] = 'ФИО должно содержать только кириллические буквы и пробелы (от 3 до 100 символов).';
    }
    if (!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $values['phone'])) {
        $errors[] = 'Телефон должен быть указан в формате +7(XXX)-XXX-XX-XX.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный адрес электронной почты.';
    }
    if (!isset($courses[$values['course_slug']])) {
        $errors[] = 'Выберите курс из списка.';
    }
    if (!isset($tariffs[$values['tariff_code']])) {
        $errors[] = 'Выберите тариф из списка.';
    }
    if (!in_array((int)$values['duration_minutes'], [45, 60, 90], true)) {
        $errors[] = 'Выберите допустимую длительность занятия.';
    }
    if ((string)(int)$values['lessons_per_month'] !== $values['lessons_per_month'] || (int)$values['lessons_per_month'] < 8 || (int)$values['lessons_per_month'] > 15) {
        $errors[] = 'Количество занятий в месяц должно быть от 8 до 15.';
    }
    if ($values['consent'] !== '1') {
        $errors[] = 'Необходимо согласие на обработку персональных данных.';
    }

    if (!$errors) {
        try {
            require_once __DIR__ . '/includes/db.php';
            $pdo = db();
            $stmt = $pdo->prepare(
                'SELECT c.course_id, c.name, tp.price_per_lesson
                 FROM courses c
                 INNER JOIN course_tariff_prices tp ON tp.course_id = c.course_id
                 WHERE c.slug = :slug AND tp.tariff_code = :tariff AND c.is_active = 1'
            );
            $stmt->execute([
                ':slug' => $values['course_slug'],
                ':tariff' => $values['tariff_code'],
            ]);
            $coursePrice = $stmt->fetch();
            if (!$coursePrice) {
                throw new RuntimeException('Выбранный курс или тариф отсутствует в базе. Импортируйте database/schema.sql.');
            }

            $lessonCount = (int)$values['lessons_per_month'];
            $pricePerLesson = (int)$coursePrice['price_per_lesson'];
            $totalPrice = $lessonCount * $pricePerLesson;

            $insert = $pdo->prepare(
                'INSERT INTO course_requests
                (full_name, phone, email, course_id, tariff_code, duration_minutes, lessons_per_month, price_per_lesson, total_price, personal_data_consent)
                VALUES (:full_name, :phone, :email, :course_id, :tariff_code, :duration_minutes, :lessons_per_month, :price_per_lesson, :total_price, 1)'
            );
            $insert->execute([
                ':full_name' => $values['full_name'],
                ':phone' => $values['phone'],
                ':email' => $values['email'],
                ':course_id' => $coursePrice['course_id'],
                ':tariff_code' => $values['tariff_code'],
                ':duration_minutes' => (int)$values['duration_minutes'],
                ':lessons_per_month' => $lessonCount,
                ':price_per_lesson' => $pricePerLesson,
                ':total_price' => $totalPrice,
            ]);

            $_SESSION['signup_success'] = 'Заявка №' . $pdo->lastInsertId() . ' успешно сохранена. Примерная стоимость выбранного пакета: ' . format_rub($totalPrice) . '.';
            header('Location: signup.php?success=1');
            exit;
        } catch (Throwable $exception) {
            error_log('Signup error: ' . $exception->getMessage());
            $errors[] = 'Не удалось сохранить заявку. Проверьте подключение к MariaDB и импорт таблиц из database/schema.sql.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="page-hero page-hero-compact">
        <div class="container reveal"><span class="eyebrow">ВАШ ПЕРВЫЙ ШАГ</span><h1>Запись на <span>бесплатный урок</span></h1><p>Оставьте контактные данные и выберите направление обучения.</p></div>
    </section>
    <section class="section signup-section">
        <div class="container signup-layout">
            <div class="signup-aside reveal">
                <img src="assets/images/language-school-logo.png" alt="Логотип языковой школы">
                <h2>Познакомимся?</h2>
                <p>Укажите удобные для вас параметры. Менеджер сможет уточнить детали и помочь подобрать формат занятий.</p>
                <ul><li>Английский, китайский, итальянский и испанский</li><li>Группы 6–8 человек или индивидуально</li><li>Три тарифа на выбор</li></ul>
            </div>
            <div class="signup-form-card reveal">
                <?php if ($success): ?>
                    <div class="alert alert-success" role="status"><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger" role="alert"><strong>Проверьте форму:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form method="post" action="signup.php" id="signup-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="form-section-title"><span>01</span><h2>Контактные данные</h2></div>
                    <div class="mb-3"><label class="form-label" for="full_name">ФИО *</label><input class="form-control" id="full_name" name="full_name" type="text" value="<?= e($values['full_name']) ?>" pattern="[А-Яа-яЁё ]{3,100}" minlength="3" maxlength="100" autocomplete="name" required><div class="invalid-feedback">Введите ФИО кириллицей, используя буквы и пробелы.</div></div>
                    <div class="form-two-cols">
                        <div class="mb-3"><label class="form-label" for="phone">Телефон *</label><input class="form-control" id="phone" name="phone" type="tel" value="<?= e($values['phone']) ?>" placeholder="+7(900)-123-45-67" pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" maxlength="17" autocomplete="tel" required><div class="invalid-feedback">Формат: +7(XXX)-XXX-XX-XX.</div></div>
                        <div class="mb-3"><label class="form-label" for="email">Электронная почта *</label><input class="form-control" id="email" name="email" type="email" value="<?= e($values['email']) ?>" maxlength="254" autocomplete="email" required><div class="invalid-feedback">Введите корректную электронную почту.</div></div>
                    </div>
                    <div class="form-section-title mt-3"><span>02</span><h2>Параметры обучения</h2></div>
                    <div class="form-two-cols">
                        <div class="mb-3"><label class="form-label" for="course_slug">Выбор курса *</label><select class="form-select" id="course_slug" name="course_slug" required><?php foreach ($courses as $slug => $course): ?><option value="<?= e($slug) ?>" <?= $values['course_slug'] === $slug ? 'selected' : '' ?>><?= e($course['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="mb-3"><label class="form-label" for="tariff_code">Тариф *</label><select class="form-select" id="tariff_code" name="tariff_code" required><?php foreach ($tariffs as $code => $tariff): ?><option value="<?= e($code) ?>" <?= $values['tariff_code'] === $code ? 'selected' : '' ?>><?= e($tariff['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="mb-3"><label class="form-label" for="duration_minutes">Длительность занятия *</label><select class="form-select" id="duration_minutes" name="duration_minutes" required><option value="45" <?= $values['duration_minutes']==='45'?'selected':'' ?>>45 минут</option><option value="60" <?= $values['duration_minutes']==='60'?'selected':'' ?>>60 минут</option><option value="90" <?= $values['duration_minutes']==='90'?'selected':'' ?>>90 минут</option></select></div>
                        <div class="mb-3"><label class="form-label" for="lessons_per_month">Занятий в месяц *</label><select class="form-select" id="lessons_per_month" name="lessons_per_month" required><?php for ($n=8; $n<=15; $n++): ?><option value="<?= $n ?>" <?= $values['lessons_per_month']===(string)$n?'selected':'' ?>><?= $n ?></option><?php endfor; ?></select></div>
                    </div>
                    <div class="form-total"><span>Ориентировочная стоимость в месяц</span><strong id="signup-estimate">—</strong><small>Итог рассчитывается на сервере по тарифной таблице.</small></div>
                    <div class="form-check consent-check mb-4"><input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" <?= $values['consent']==='1'?'checked':'' ?> required><label class="form-check-label" for="consent">Я согласен(на) на обработку персональных данных *</label><div class="invalid-feedback">Необходимо дать согласие для отправки заявки.</div></div>
                    <button class="btn btn-primary-custom w-100" type="submit">Записаться на бесплатный урок <span aria-hidden="true">→</span></button>
                    <p class="form-required-note">* Поля обязательны для заполнения.</p>
                </form>
            </div>
        </div>
        <script type="application/json" id="course-price-data"><?= json_encode(array_map(fn($c) => $c['prices'], $courses), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
