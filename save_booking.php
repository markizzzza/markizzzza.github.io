<?php
$host = 'localhost';
$db   = 'grace_fitness';
$user = 'root'; // Ваш логин
$pass = '';     // Ваш пароль

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // В реальном проекте здесь должна быть проверка данных на сервере!
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $service = $_POST['service'];

    $stmt = $conn->prepare("INSERT INTO clients (fio, phone, email, service) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fio, $phone, $email, $service);

    if ($stmt->execute()) {
        echo "Успешно сохранено в БД!";
    } else {
        echo "Ошибка: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>