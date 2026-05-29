window.onload = function() {
    // Находим элемент load_page
    const loadPage = document.querySelector('.load_page');
    
    // Скрываем его
    loadPage.style.display = 'none';
};



function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000)); // Конвертируем дни в миллисекунды
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/"; // Кодируем значение
}


function getCookie(name) {
    const cookies = document.cookie.split(';');
    for (let i = 0; i < cookies.length; i++) {
        let cookie = cookies[i].trim();
        if (cookie.startsWith(name + '=')) {
            return decodeURIComponent(cookie.substring(name.length + 1)); // Декодируем значение
        }
    }
    return null; // Если cookie не найдено
}


function deleteCookie(name) {
    document.cookie = name + '=; Max-Age=-99999999; path=/'; // Устанавливаем отрицательное время жизни
}

//$(document).ready(function() {});
  // Код, который выполняется при готовности DOM


const partnerId = getCookie('partnerId');

const url_partner_int = document.getElementById('link-input-land').value;
const url_partner_int2 = document.getElementById('link-input-land2').value;
document.getElementById('link-input-land').value=url_partner_int+partnerId;
document.getElementById('link-input-land2').value=url_partner_int2+partnerId;



//alert(partnerId);

// Отправляем данные на сервер для загрузки страницы
async function loadData() {
    
    try {
        // Ждём завершения запроса
        const response = await fetch('//markirovka-online.ru/my_script/partner/load_page.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ partnerId })
        });

        // Ждём преобразования ответа в JSON
        const data = await response.json();
        //console.log(data);
        if (data.success) {
            document.querySelector('.block_vibor_schet').innerHTML = data.data_spisok_chet;
            
            document.querySelectorAll('.my_balance').forEach(element => {
                const description = element.querySelector('.elementor-icon-box-description');
                // Заменяем текст на новую сумму
                if (description) {
                    description.textContent = data.Balance+' руб.';
                }
            });
            
            document.querySelector('.block_spisok_tranzact').innerHTML = data.data_spisok_viplaty;
            
            document.querySelector('.block_spisok_leads').innerHTML = data.data_spisok_leads;
            
            document.querySelector('.input_reg_partner').value = data.input_reg_partner;
            
            document.getElementById('count_work_leads').innerHTML = data.count_work_leads;
            
            document.getElementById('count_all_leads').innerHTML = data.count_all_leads;
            
            document.getElementById('count_sale_leads').innerHTML = data.count_sale_leads;
            
        } else {
            alert(data.error);
        }
    } catch(error) {
        console.error('Ошибка:', error);
        alert('Произошла ошибка при получении данных');
    }
}

// Вызываем функцию
loadData();




async function loadDataCalendar(calendarDate) {

    // Формируем данные для отправки
    const formData = {
        work: 'load_page_calendar',
        partnerId: partnerId,
        calendarDate: calendarDate
    };

    try {
        // Отправляем POST-запрос
        const response = await fetch('//markirovka-online.ru/my_script/partner/load_page.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        // Проверяем статус ответа (важный момент!)
        if (!response.ok) {
            throw new Error(`Ошибка сервера: ${response.status}`);
        }

        // Ждём преобразования ответа в JSON
        const data = await response.json();
        //console.log(data);
        // Проверяем успешность
        if (data.success) {
            // Обновляем списки выплат и лидов
            document.querySelector('.block_spisok_tranzact').innerHTML = data.data_spisok_viplaty;
            document.querySelector('.block_spisok_leads').innerHTML = data.data_spisok_leads;
            document.getElementById('count_work_leads').innerHTML = data.count_work_leads;
            
            document.getElementById('count_all_leads').innerHTML = data.count_all_leads;
            
            document.getElementById('count_sale_leads').innerHTML = data.count_sale_leads;
        } else {
            alert(data.error || 'Произошла ошибка');
        }
    } catch(error) {
        // Логируем ошибку для отладки
        console.error('Ошибка:', error);
        alert('Произошла ошибка при получении данных');
    }
}





/*
const monthNames = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

// Текущая дата (сегодня)
const TODAY = new Date();
TODAY.setHours(0, 0, 0, 0);
let START_DATE;
// Дата, с которой разрешено смотреть календарь
//const START_DATE = new Date(2026, 1, 13); // Пример: с 13 февраля 2026
// Получаем элемент с timestamp
const startDateInput = document.querySelector('.input_reg_partner').value;
if (!startDateInput) {
    console.log('Элемент .input_reg_partner не найден!');
    // Устанавливаем fallback-значение
    START_DATE = new Date(2026, 1, 13);
} else {
    console.log('Элемент .input_reg_partner = '+startDateInput);
    // Основная логика получения даты
    // Извлекаем значение и преобразуем в число
    const startTimestamp = parseInt(startDateInput.value, 10);
    
    
    // Создаём дату из timestamp (учитываем, что timestamp может быть в секундах или миллисекундах)
    
    if (startTimestamp > 10000000000) { // Если timestamp в миллисекундах (13 цифр)
        START_DATE = new Date(startTimestamp);
    } else { // Если timestamp в секундах (10 цифр), умножаем на 1000
        START_DATE = new Date(startTimestamp * 1000);
    }
}


let currentMonth = TODAY.getMonth();
let currentYear = TODAY.getFullYear();

const monthTitle = document.getElementById('monthTitle');
const monthTitle2 = document.getElementById('monthTitle2');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const prevBtn2 = document.getElementById('prevBtn2');
const nextBtn2 = document.getElementById('nextBtn2');

// Функция обновления обоих календарей
function updateBothCalendars() {
    updateMonthDisplay();
    updateMonthDisplay2();
    updateButtonVisibility();
    updateButtonVisibility2();
}

function updateMonthDisplay() {
    monthTitle.textContent = `${monthNames[currentMonth]} ${currentYear}`;
}

function updateMonthDisplay2() {
    monthTitle2.textContent = `${monthNames[currentMonth]} ${currentYear}`;
}

function getMonthTimestamp() {
    return new Date(currentYear, currentMonth, 1).getTime();
}

monthTitle.addEventListener('click', () => {
    alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
});

monthTitle2.addEventListener('click', () => {
    alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
});

prevBtn.addEventListener('click', async () => {
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
    if (currentMonth === 11) currentYear--;
    updateBothCalendars(); // Обновляем оба календаря
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

prevBtn2.addEventListener('click', async () => {
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
    if (currentMonth === 11) currentYear--;
    updateBothCalendars(); // Обновляем оба календаря
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

nextBtn.addEventListener('click', async () => {
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
    if (currentMonth === 0) currentYear++;
    updateBothCalendars(); // Обновляем оба календаря
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

nextBtn2.addEventListener('click', async () => {
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
    if (currentMonth === 0) currentYear++;
    updateBothCalendars(); // Обновляем оба календаря
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

function updateButtonVisibility() {
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn.classList.add('hidden');
        prevBtn.disabled = true;
    } else {
        prevBtn.classList.remove('hidden');
        prevBtn.disabled = false;
    }

    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn.classList.add('hidden');
        nextBtn.disabled = true;
    } else {
        nextBtn.classList.remove('hidden');
        nextBtn.disabled = false;
    }
}

function updateButtonVisibility2() {
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn2.classList.add('hidden');
        prevBtn2.disabled = true;
    } else {
        prevBtn2.classList.remove('hidden');
        prevBtn2.disabled = false;
    }

    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn2.classList.add('hidden');
        nextBtn2.disabled = true;
    } else {
        nextBtn2.classList.remove('hidden');
        nextBtn2.disabled = false;
    }
}

// Запуск при загрузке страницы
updateBothCalendars();
*/




const monthNames = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

// Текущая дата (сегодня)
const TODAY = new Date();
TODAY.setHours(0, 0, 0, 0);

let currentMonth = TODAY.getMonth();
let currentYear = TODAY.getFullYear();


let START_DATE = null; // Инициализируем как null

// Элементы календаря (пока не инициализируем — могут быть не готовы)
let monthTitle, monthTitle2, prevBtn, nextBtn, prevBtn2, nextBtn2;

// Функция инициализации календаря — вызывается после загрузки данных
function initCalendar() {
    // Получаем элементы (теперь они должны быть готовы)
    monthTitle = document.getElementById('monthTitle');
    monthTitle2 = document.getElementById('monthTitle2');
    prevBtn = document.getElementById('prevBtn');
    nextBtn = document.getElementById('nextBtn');
    prevBtn2 = document.getElementById('prevBtn2');
    nextBtn2 = document.getElementById('nextBtn2');

    // Получаем элемент с timestamp
    const startDateInput = document.querySelector('.input_reg_partner');

    if (!startDateInput) {
        console.error('Элемент .input_reg_partner не найден!');
        // Устанавливаем fallback-значение
        START_DATE = new Date(2026, 1, 13);
    } else {
        const startTimestamp = parseInt(startDateInput.value, 10);
        if (isNaN(startTimestamp)) {
            console.error('Некорректный timestamp в поле .input_reg_partner');
            START_DATE = new Date(2026, 1, 13); // Fallback
        } else {
            // Создаём дату из timestamp (учитываем миллисекунды/секунды)
            if (startTimestamp > 10000000000) { // Миллисекунды
                START_DATE = new Date(startTimestamp);
            } else { // Секунды — умножаем на 1000
                START_DATE = new Date(startTimestamp * 1000);
            }
             
        }
    }

    // Проверяем валидность START_DATE
    if (isNaN(START_DATE.getTime())) {
        console.error('Некорректная дата START_DATE');
        START_DATE = new Date(2026, 1, 13); // Final fallback
    }

    // Инициализация обработчиков событий
    setupEventListeners();

    // Запуск при загрузке страницы
    updateBothCalendars();
}

    function canGoBack() {
        const startMonth = START_DATE.getMonth();
        const startYear = START_DATE.getFullYear();
    
        // Можно листать назад, если текущий месяц/год > START_DATE
        return currentYear > startYear || (currentYear === startYear && currentMonth > startMonth);
    }
    
    function canGoForward() {
        const todayMonth = TODAY.getMonth();
        const todayYear = TODAY.getFullYear();
    
        // Можно листать вперёд, если текущий месяц/год < TODAY
        return currentYear < todayYear || (currentYear === todayYear && currentMonth < todayMonth);
    }

// Функция установки обработчиков событий
function setupEventListeners() {
    monthTitle.addEventListener('click', () => {
        alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
        console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    });

    monthTitle2.addEventListener('click', () => {
        alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
        console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    });

    
    
    prevBtn.addEventListener('click', async () => {
        if (!canGoBack()) {
            return; // Блокируем, если нельзя листать назад
        }
        currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
        if (currentMonth === 11) currentYear--;
        updateBothCalendars();
        const calendarDate = getMonthTimestamp();
        await loadDataCalendar(calendarDate);
    });
    
    prevBtn2.addEventListener('click', async () => {
        if (!canGoBack()) {
            return; // Блокируем, если нельзя листать назад
        }
        currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
        if (currentMonth === 11) currentYear--;
        updateBothCalendars();
        const calendarDate = getMonthTimestamp();
        await loadDataCalendar(calendarDate);
    });
    
    nextBtn.addEventListener('click', async () => {
        if (!canGoForward()) {
            return; // Блокируем, если нельзя листать вперёд
        }
        currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
        if (currentMonth === 0) currentYear++;
        updateBothCalendars();
        const calendarDate = getMonthTimestamp();
        await loadDataCalendar(calendarDate);
    });
    
    nextBtn2.addEventListener('click', async () => {
        if (!canGoForward()) {
            return; // Блокируем, если нельзя листать вперёд
        }
        currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
        if (currentMonth === 0) currentYear++;
        updateBothCalendars();
        const calendarDate = getMonthTimestamp();
        await loadDataCalendar(calendarDate);
    });
}

// Функция обновления обоих календарей
function updateBothCalendars() {
    updateMonthDisplay();
    updateMonthDisplay2();
    updateButtonVisibility();
    updateButtonVisibility2();
}

function updateMonthDisplay() {
    if (monthTitle) {
        monthTitle.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    }
}

function updateMonthDisplay2() {
    if (monthTitle2) {
        monthTitle2.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    }
}

function getMonthTimestamp() {
    return new Date(currentYear, currentMonth, 1).getTime();
}

function updateButtonVisibility() {
    if (!prevBtn || !nextBtn) return;
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn.classList.add('hidden');
        prevBtn.disabled = true;
    } else {
        prevBtn.classList.remove('hidden');
        prevBtn.disabled = false;
    }
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn.classList.add('hidden');
        nextBtn.disabled = true;
    } else {
        nextBtn.classList.remove('hidden');
        nextBtn.disabled = false;
    }
}

function updateButtonVisibility2() {
    if (!prevBtn2 || !nextBtn2) return;
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn2.classList.add('hidden');
        prevBtn2.disabled = true;
    } else {
        prevBtn2.classList.remove('hidden');
        prevBtn2.disabled = false;
    }
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn2.classList.add('hidden');
        nextBtn2.disabled = true;
    } else {
        nextBtn2.classList.remove('hidden');
        nextBtn2.disabled = false;
    }
}


const observer = new MutationObserver((mutations) => {
    const input = document.querySelector('.input_reg_partner');
    if (input && input.value) {
        observer.disconnect(); // Останавливаем наблюдение
        initCalendar();
    }
});

observer.observe(document.body, {
    childList: true,
    subtree: true
});





















/*
const monthNames = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

// Текущая дата (сегодня)
const TODAY = new Date();
TODAY.setHours(0, 0, 0, 0);

// Дата, с которой разрешено смотреть календарь.
// Меняем здесь, если нужно ограничить прошлое.
//const START_DATE = new Date(TODAY); // По умолчанию — с сегодняшнего дня
 const START_DATE = new Date(2026, 1, 13); // Пример: с 13 февраля 2026

let currentMonth = TODAY.getMonth();
let currentYear = TODAY.getFullYear();

const monthTitle = document.getElementById('monthTitle');
const monthTitle2 = document.getElementById('monthTitle2');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const prevBtn2 = document.getElementById('prevBtn2');
const nextBtn2 = document.getElementById('nextBtn2');

function updateMonthDisplay() {
    monthTitle.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    //alert(getMonthTimestamp());
    updateButtonVisibility();
}

function updateMonthDisplay2() {
    monthTitle2.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    updateButtonVisibility2();
}

function getMonthTimestamp() {
    return new Date(currentYear, currentMonth, 1).getTime();
}

monthTitle.addEventListener('click', () => {
    alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
});

monthTitle2.addEventListener('click', () => {
    alert(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
    console.log(`Timestamp первого дня месяца: ${getMonthTimestamp()}`);
});

prevBtn.addEventListener('click', async () => {
    // Если мы на самом раннем разрешенном месяце — ничего не делаем
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
    if (currentMonth === 11) currentYear--;
    updateMonthDisplay();
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

prevBtn2.addEventListener('click', async () => {
    // Если мы на самом раннем разрешенном месяце — ничего не делаем
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
    if (currentMonth === 11) currentYear--;
    updateMonthDisplay2();
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

nextBtn.addEventListener('click', async () => {
    // Если мы в текущем месяце — ничего не делаем
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
    if (currentMonth === 0) currentYear++;
    updateMonthDisplay();
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

nextBtn2.addEventListener('click', async () => {
    // Если мы в текущем месяце — ничего не делаем
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        return;
    }
    currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
    if (currentMonth === 0) currentYear++;
    updateMonthDisplay2();
    const calendarDate = getMonthTimestamp();
    await loadDataCalendar(calendarDate);
});

function updateButtonVisibility() {
    // Кнопка "Назад" (Предыдущий)
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn.classList.add('hidden');
        prevBtn.disabled = true;
    } else {
        prevBtn.classList.remove('hidden');
        prevBtn.disabled = false;
    }

    // Кнопка "Вперед" (Следующий)
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn.classList.add('hidden');
        nextBtn.disabled = true;
    } else {
        nextBtn.classList.remove('hidden');
        nextBtn.disabled = false;
    }
}

function updateButtonVisibility2() {
    // Кнопка "Назад" (Предыдущий)
    if (currentMonth === START_DATE.getMonth() && currentYear === START_DATE.getFullYear()) {
        prevBtn2.classList.add('hidden');
        prevBtn2.disabled = true;
    } else {
        prevBtn2.classList.remove('hidden');
        prevBtn2.disabled = false;
    }

    // Кнопка "Вперед" (Следующий)
    if (currentMonth === TODAY.getMonth() && currentYear === TODAY.getFullYear()) {
        nextBtn2.classList.add('hidden');
        nextBtn2.disabled = true;
    } else {
        nextBtn2.classList.remove('hidden');
        nextBtn2.disabled = false;
    }
}

// Запуск при загрузке страницы
updateMonthDisplay();
updateMonthDisplay2();
*/