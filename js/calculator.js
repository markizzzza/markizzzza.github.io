// Таблица цен
const prices = {
    angl: { vygodny: 1000, comfort: 1150, usil: 1500 },
    nem: { vygodny: 890, comfort: 1000, usil: 1390 },
    itl: { vygodny: 700, comfort: 900, usil: 1100 },
    kit: { vygodny: 1200, comfort: 1400, usil: 1600 }
};

const serviceSelect = document.getElementById('calc-service');
const tariffSelect = document.getElementById('calc-tariff');
const lessonsInput = document.getElementById('calc-lessons');
const resultSpan = document.getElementById('calc-result');

function calculate() {
    const service = serviceSelect.value;
    const tariff = tariffSelect.value;
    let lessons = parseInt(lessonsInput.value);

    const price = prices[service][tariff];
    const total = price * lessons;
    
    resultSpan.textContent = total;
}

serviceSelect.addEventListener('change', calculate);
tariffSelect.addEventListener('change', calculate);
lessonsInput.addEventListener('input', calculate);

// Считаем при загрузке
calculate();