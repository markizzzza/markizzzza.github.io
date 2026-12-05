
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('booking-form');

    if (!form) return;

    const fields = {
        fio: document.getElementById('fio'),
        phone: document.getElementById('phone'),
        email: document.getElementById('email'),
        tariff: document.getElementById('tariff'),
        policy: document.getElementById('policy')
    };

    const successMessage = document.getElementById('success-message');
    const submitButton = form.querySelector('button[type="submit"]');

    function showError(id, message) {
        document.getElementById(`error-${id}`).textContent = message;
    }

    function clearErrors() {
        ['fio', 'phone', 'email', 'tariff', 'policy'].forEach(id => {
            showError(id, '');
        });

        successMessage.textContent = '';
    }

    function validateForm() {
        clearErrors();

        let valid = true;

        const fio = fields.fio.value.trim();
        const phone = fields.phone.value.trim();
        const email = fields.email.value.trim();
        const tariff = fields.tariff.value;

        if (!/^[А-Яа-яЁё\s-]{5,150}$/.test(fio)) {
            showError('fio', 'Введите ФИО кириллицей.');
            valid = false;
        }

        if (!/^[0-9+\s()\-]{6,30}$/.test(phone)) {
            showError('phone', 'Введите корректный номер телефона.');
            valid = false;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showError('email', 'Введите корректный Email.');
            valid = false;
        }

        if (!['vygodny', 'comfort', 'usil'].includes(tariff)) {
            showError('tariff', 'Выберите тариф.');
            valid = false;
        }

        if (!fields.policy.checked) {
            showError('policy', 'Необходимо согласиться на обработку персональных данных.');
            valid = false;
        }

        return valid;
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();

        if (!validateForm()) return;

        submitButton.disabled = true;
        submitButton.textContent = 'Отправка...';

        try {
            const response = await fetch('save_booking.php', {
                method: 'POST',
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Не удалось отправить заявку.');
            }

            successMessage.textContent = result.message;
            form.reset();

        } catch (error) {
            successMessage.textContent =
                error.message || 'Ошибка соединения с сервером. Попробуйте позже.';
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Записаться';
        }
    });
});
