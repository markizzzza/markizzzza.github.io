// Таблица цен
const prices = {
    yoga: { vygodny: 600, comfort: 650, usil: 700 },
    stretching: { vygodny: 500, comfort: 550, usil: 600 },
    jumping: { vygodny: 650, comfort: 700, usil: 750 },
    pilates: { vygodny: 560, comfort: 600, usil: 660 }
};

const serviceSelect = document.getElementById('calc-service');
const tariffSelect = document.getElementById('calc-tariff');
const lessonsInput = document.getElementById('calc-lessons');
const resultSpan = document.getElementById('calc-result');

function calculate() {
    const service = serviceSelect.value;
    const tariff = tariffSelect.value;
    let lessons = parseInt(lessonsInput.value);

    // Ограничиваем от 4 до 12
    if (lessons < 4) {
        lessons = 4;
        lessonsInput.value = 4;
    }
    if (lessons > 12) {
        lessons = 12;
        lessonsInput.value = 12;
    }

    // Считаем
    const price = prices[service][tariff];
    const total = price * lessons;
    
    resultSpan.textContent = total;
}

// Слушаем изменения
serviceSelect.addEventListener('change', calculate);
tariffSelect.addEventListener('change', calculate);
lessonsInput.addEventListener('input', calculate);

// Считаем при загрузке
calculate();