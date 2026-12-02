<?php
$pageTitle = $pageTitle ?? 'Языковой портал';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Языковой портал — онлайн-курсы английского, китайского, итальянского и испанского языков.">
    <title><?= e($pageTitle) ?> — Языковой портал</title>
    <link rel="icon" href="assets/images/language-school-logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="Языковой портал — главная">
            <img src="assets/images/language-school-logo.png" alt="Логотип языковой школы">
            <span>Языковой<span class="brand-accent"> портал</span></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Главная навигация">
            <a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Главная</a>
            <a href="courses.php" <?= $currentPage === 'courses.php' ? 'aria-current="page"' : '' ?>>Курсы</a>
            <a class="nav-cta" href="signup.php" <?= $currentPage === 'signup.php' ? 'aria-current="page"' : '' ?>>Записаться</a>
        </nav>
    </div>
</header>
