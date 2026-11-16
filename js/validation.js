document.getElementById('booking-form').addEventListener('submit', function(e) {
    e.preventDefault(); // Останавливаем отправку формы

    let isValid = true;

    // Очищаем старые ошибки
    document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
    document.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));

    // Получаем элементы
    const fio = document.getElementById('fio');
    const phone = document.getElementById('phone');
    const email = document.getElementById('email');
    const tariff = document.getElementById('tariff');
    const policy = document.getElementById('policy');

    // Регулярки
    const fioRegex = /^[А-Яа-яЁё\s]+$/;
    const phoneRegex = /^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // ФИО
    if (!fioRegex.test(fio.value.trim()) || fio.value.trim() === '') {
        showError(fio, 'error-fio', 'Введите корректное ФИО');
        isValid = false;
    }

    // Телефон
    if (!phoneRegex.test(phone.value.trim())) {
        showError(phone, 'error-phone', 'Формат: +7(XXX)-XXX-XX-XX');
        isValid = false;
    }

    // Email
    if (!emailRegex.test(email.value.trim())) {
        showError(email, 'error-email', 'Введите корректный Email');
        isValid = false;
    }

    // Тариф
    if (tariff.value === '') {
        showError(tariff, 'error-tariff', 'Выберите тариф');
        isValid = false;
    }

    // Чекбокс
    if (!policy.checked) {
        document.getElementById('error-policy').textContent = 'Необходимо согласие';
        isValid = false;
    }

    // Если всё верно
    if (isValid) {
        // Тут по заданию нужно отправлять данные в БД
        // Пока просто выводим сообщение
        document.getElementById('success-message').textContent = 'Вы успешно записаны!';
        this.reset(); // Очищаем форму
    }
});

function showError(input, errorId, text) {
    input.classList.add('input-error');
    document.getElementById(errorId).textContent = text;
}

// Маска для телефона (простая)
document.getElementById('phone').addEventListener('input', function (e) {
    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
    e.target.value = !x[2] ? x[1] : '+' + x[1] + '(' + x[2] + ') - ' + x[3] + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
});