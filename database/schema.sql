-- База данных для демонстрационного экзамена: «Языковой портал»
-- Совместимо с MariaDB в составе XAMPP.
CREATE DATABASE IF NOT EXISTS language_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE language_portal;

CREATE TABLE IF NOT EXISTS courses (
    course_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(40) NOT NULL,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    image_file VARCHAR(160) NOT NULL,
    sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (course_id),
    UNIQUE KEY uq_courses_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS course_tariff_prices (
    course_id INT UNSIGNED NOT NULL,
    tariff_code VARCHAR(20) NOT NULL,
    tariff_name VARCHAR(40) NOT NULL,
    price_per_lesson SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (course_id, tariff_code),
    CONSTRAINT fk_tariff_course FOREIGN KEY (course_id)
        REFERENCES courses(course_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS course_requests (
    request_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(254) NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    tariff_code VARCHAR(20) NOT NULL,
    duration_minutes TINYINT UNSIGNED NOT NULL,
    lessons_per_month TINYINT UNSIGNED NOT NULL,
    price_per_lesson SMALLINT UNSIGNED NOT NULL,
    total_price INT UNSIGNED NOT NULL,
    personal_data_consent TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (request_id),
    KEY idx_requests_email (email),
    KEY idx_requests_course (course_id),
    KEY idx_requests_created (created_at),
    CONSTRAINT fk_request_tariff FOREIGN KEY (course_id, tariff_code)
        REFERENCES course_tariff_prices(course_id, tariff_code)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_lessons_count CHECK (lessons_per_month BETWEEN 8 AND 15),
    CONSTRAINT chk_lesson_duration CHECK (duration_minutes IN (45, 60, 90)),
    CONSTRAINT chk_consent CHECK (personal_data_consent = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Наполнение справочника курсов. Цены перенесены из файла приложения к заданию.
INSERT INTO courses (slug, name, description, image_file, sort_order) VALUES
('english', 'Английский язык', 'Интенсивный онлайн-курс для взрослых любого возраста, желающих говорить бегло на самом популярном языке мира.', 'english-course.jpg', 1),
('chinese', 'Китайский язык', 'Интенсивный онлайн-курс для людей любого возраста, желающих свободно общаться на одном из перспективных языков мира.', 'chinese-course.jpg', 2),
('italian', 'Итальянский язык', 'Курс для людей, отправляющихся в путешествие по Италии, Швейцарии, Сан-Марино или Ватикану.', 'italian-course.jpg', 3),
('spanish', 'Испанский язык', 'Интенсивный онлайн-курс для тех, кто желает разговаривать на иностранном языке свободно и без акцента.', 'spanish-course.jpg', 4)
ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description), image_file=VALUES(image_file), sort_order=VALUES(sort_order);

INSERT INTO course_tariff_prices (course_id, tariff_code, tariff_name, price_per_lesson)
SELECT course_id, 'economy', 'Выгодный', CASE slug WHEN 'english' THEN 500 WHEN 'chinese' THEN 700 WHEN 'italian' THEN 650 WHEN 'spanish' THEN 600 END
FROM courses WHERE slug IN ('english','chinese','italian','spanish')
ON DUPLICATE KEY UPDATE tariff_name=VALUES(tariff_name), price_per_lesson=VALUES(price_per_lesson);

INSERT INTO course_tariff_prices (course_id, tariff_code, tariff_name, price_per_lesson)
SELECT course_id, 'comfort', 'Комфортный', CASE slug WHEN 'english' THEN 550 WHEN 'chinese' THEN 760 WHEN 'italian' THEN 720 WHEN 'spanish' THEN 700 END
FROM courses WHERE slug IN ('english','chinese','italian','spanish')
ON DUPLICATE KEY UPDATE tariff_name=VALUES(tariff_name), price_per_lesson=VALUES(price_per_lesson);

INSERT INTO course_tariff_prices (course_id, tariff_code, tariff_name, price_per_lesson)
SELECT course_id, 'intensive', 'Усиленный', CASE slug WHEN 'english' THEN 650 WHEN 'chinese' THEN 820 WHEN 'italian' THEN 800 WHEN 'spanish' THEN 780 END
FROM courses WHERE slug IN ('english','chinese','italian','spanish')
ON DUPLICATE KEY UPDATE tariff_name=VALUES(tariff_name), price_per_lesson=VALUES(price_per_lesson);
