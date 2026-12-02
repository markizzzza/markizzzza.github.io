<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function course_catalog(): array
{
    return [
        'english' => [
            'name' => 'Английский язык',
            'short' => 'Английский',
            'description' => 'Интенсивный онлайн-курс для взрослых любого возраста, желающих уверенно и свободно говорить на одном из самых востребованных языков мира.',
            'image' => 'english-course.jpg',
            'prices' => ['economy' => 500, 'comfort' => 550, 'intensive' => 650],
        ],
        'chinese' => [
            'name' => 'Китайский язык',
            'short' => 'Китайский',
            'description' => 'Интенсивный онлайн-курс для тех, кто хочет свободно общаться на одном из перспективных языков мира.',
            'image' => 'chinese-course.jpg',
            'prices' => ['economy' => 700, 'comfort' => 760, 'intensive' => 820],
        ],
        'italian' => [
            'name' => 'Итальянский язык',
            'short' => 'Итальянский',
            'description' => 'Курс для путешественников, которые хотят уверенно чувствовать себя в Италии, Швейцарии, Сан-Марино и Ватикане.',
            'image' => 'italian-course.jpg',
            'prices' => ['economy' => 650, 'comfort' => 720, 'intensive' => 800],
        ],
        'spanish' => [
            'name' => 'Испанский язык',
            'short' => 'Испанский',
            'description' => 'Интенсивный онлайн-курс для тех, кто хочет свободно разговаривать на испанском языке.',
            'image' => 'spanish-course.jpg',
            'prices' => ['economy' => 600, 'comfort' => 700, 'intensive' => 780],
        ],
    ];
}

function tariff_catalog(): array
{
    return [
        'economy' => ['name' => 'Выгодный', 'description' => 'Экономичный вариант без отмен и переносов.'],
        'comfort' => ['name' => 'Комфортный', 'description' => 'Более гибкий график с возможностью отмены занятий.'],
        'intensive' => ['name' => 'Усиленный', 'description' => 'Избранные преподаватели и сопровождение методиста.'],
    ];
}

function format_rub(int $amount): string
{
    return number_format($amount, 0, ',', ' ') . ' ₽';
}
