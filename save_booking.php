
<?php
header('Content-Type: application/json; charset=utf-8');

function respond($success, $message, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Неверный метод запроса.', 405);
}

$fullName = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$tariff = trim($_POST['tariff'] ?? '');
$policy = $_POST['policy'] ?? '';

if ($fullName === '' || $phone === '' || $email === '' || $tariff === '') {
    respond(false, 'Заполните все поля формы.', 400);
}

if (!preg_match('/^[А-Яа-яЁё\s-]{5,150}$/u', $fullName)) {
    respond(false, 'Введите ФИО кириллицей.', 400);
}

if (!preg_match('/^[0-9+\s()\-]{6,30}$/', $phone)) {
    respond(false, 'Проверьте правильность телефона.', 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Введите корректный Email.', 400);
}

$allowedTariffs = ['vygodny', 'comfort', 'usil'];

if (!in_array($tariff, $allowedTariffs, true)) {
    respond(false, 'Выберите тариф из списка.', 400);
}

if ($policy !== 'yes') {
    respond(false, 'Необходимо согласиться на обработку персональных данных.', 400);
}

require_once __DIR__ . '/config.php';

try {
    $sql = "INSERT INTO applications
            (full_name, phone, email, tariff)
            VALUES (:full_name, :phone, :email, :tariff)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':full_name' => $fullName,
        ':phone' => $phone,
        ':email' => $email,
        ':tariff' => $tariff
    ]);

    respond(true, 'Заявка успешно отправлена! Мы свяжемся с вами.');

} catch (PDOException $e) {
    respond(false, 'Не удалось сохранить заявку. Попробуйте позже.', 500);
}
