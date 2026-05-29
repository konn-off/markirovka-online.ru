document.getElementById('org-type').addEventListener('change', function() {
    const selectedType = this.value;
    
    // Скрываем ненужные поля для ИП и убираем атрибут required
    const fieldsToHideForIP = ['ogrn', 'kpp'];
    
    fieldsToHideForIP.forEach(id => {
        const element = document.getElementById(id);
        const label = document.querySelector(`label[for="${id}"]`);
        
        if (selectedType === 'ip') {
            element.style.display = 'none'; // Скрываем поле
            label.style.display = 'none'; // Скрываем подпись
            element.required = false; // УБИРАЕМ ATTRIBUTE REQUIRED
        } else {
            element.style.display = ''; // Показываем обратно
            label.style.display = '';
            element.required = true; // ВОЗВРАЩАЕМ ATTRIBUTE REQUIRED
        }
    });
    
    // Делаем необязательным юридическое название для ИП
    const orgNameField = document.getElementById('org-name');
    if (selectedType === 'ip') {
        orgNameField.required = false;
        orgNameField.placeholder = 'Имя и фамилия ИП';
    } else {
        orgNameField.required = true;
        orgNameField.placeholder = 'Введите название организации';
    }
});

document.querySelector('#but_save_rekvizit_bank').addEventListener('click', async function(event) {
    event.preventDefault(); // Отключаем стандартное поведение кнопки
    
    // Получаем все обязательные поля ВНУТРИ КОНТЕЙНЕРА .form-raschetniy
    const container = document.querySelector('.form-raschetniy');
    const requiredFields = Array.from(container.querySelectorAll('[required]'));

    // Проверяем заполненность обязательных полей
    const isValid = requiredFields.every(field => field.value.trim() !== '');

    if (!isValid) {
        alert('Заполните все обязательные поля!');
        return;
    }

    // Создаем объект с ВСЕМИ полями, даже скрытыми
    const formData = {
        orgType: container.querySelector('#org-type').value,
        orgName: container.querySelector('#org-name').value || '',
        inn: container.querySelector('#inn').value || '',
        kpp: container.querySelector('#kpp').value || '', // Даже если скрыто, отправляем пустую строку
        ogrn: container.querySelector('#ogrn').value || '', // То же самое
        legalAddress: container.querySelector('#legal-address').value || '',
        taxSystem: container.querySelector('input[name="tax-system"]:checked').value,
        edoId: container.querySelector('#edo-id').value || '',
        emailEdo: container.querySelector('#email-edo').value || '',
        edoType: container.querySelector('input[name="edo-type"]:checked').value,
        bankName: container.querySelector('#bank-name-org').value || '',
        corrAccount: container.querySelector('#corr-account').value || '',
        bic: container.querySelector('#bic').value || '',
        calcAccount: container.querySelector('#calc-account').value || '',
        offerAccept: container.querySelector('#offer-accept').checked,
        sposob: container.querySelector('#sposob').value || '',
        partnerId: document.querySelector('.input_partner_id').value || '',
        work: 'new_rekvizit'
    };

    try {
        // Отправляем данные методом POST на PHP-скрипт
        const response = await fetch('//markirovka-online.ru/my_script/partner/partner_admin.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (!response.ok) throw new Error('Ошибка сервера');

        const result = await response.json(); 
        if (result.success) {
            alert(result.message || 'Данные успешно отправлены!');
            resetForm(); // Очищаем форму после успешной отправки
            document.querySelector('.block_vibor_schet ').innerHTML = result.data_spisok_chet;
            document.querySelector('.blog_new_rekvizit').style.display = 'none';
        } else {
            alert(result.error || 'Произошла ошибка при отправке данных');
        }
    } catch(error) {
        console.error(error);
        alert('Произошла ошибка при отправке данных');
    }
});


document.querySelector('#but_save_rekvizit_card').addEventListener('click', async function(event) {
    event.preventDefault(); // Отключаем стандартное поведение кнопки
    
    // Получаем все обязательные поля ВНУТРИ КОНТЕЙНЕРА .form-raschetniy
    const container2 = document.querySelector('.form-card');
    const requiredFields2 = Array.from(container2.querySelectorAll('[required]'));

    // Проверяем заполненность обязательных полей
    const isValid = requiredFields2.every(field => field.value.trim() !== '');

    if (!isValid) {
        alert('Заполните все обязательные поля!');
        return;
    }

    // Создаем объект с ВСЕМИ полями, даже скрытыми
    const formData = {
        offerAccept: container2.querySelector('#offer-accept-card').checked,
        phoneAccount: container2.querySelector('#phone-account').value || '',
        bankName: container2.querySelector('#bank-name-fiz').value || '',
        sposob: container2.querySelector('#sposob').value || '',
        partnerId: document.querySelector('.input_partner_id').value || '',
        work: 'new_rekvizit'
    };

    try {
        // Отправляем данные методом POST на PHP-скрипт
        const response = await fetch('//markirovka-online.ru/my_script/partner/partner_admin.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (!response.ok) throw new Error('Ошибка сервера');

        const result = await response.json(); console.log(result);
        if (result.success) {
            alert(result.message || 'Данные успешно отправлены!');
            resetForm(); // Очищаем форму после успешной отправки
            document.querySelector('.block_vibor_schet ').innerHTML = result.data_spisok_chet;
            document.querySelector('.blog_new_rekvizit').style.display = 'none';
        } else {
            alert(result.error || 'Произошла ошибка при отправке данных');
        }
    } catch(error) {
        console.error(error);
        alert('Произошла ошибка при отправке данных');
    }
});

// Вспомогательная функция для очистки формы
function resetForm() {
    document.querySelectorAll('input, textarea, select').forEach(el => el.value = '');
    document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => el.checked = false);
}



document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.block_vibor_schet');


    if (!container) {
        console.error('Контейнер .block_vibor_schet не найден!');
        return;
    }

    container.addEventListener('click', async function(event) {
        const target = event.target;

        // Проверяем, что клик был по .del_rekvizit или его дочерним элементам
        const delButton = target.closest('.del_rekvizit');
        if (!delButton) return;

        event.preventDefault();

        // Находим ближайший родительский контейнер с data-idschetpartner
        const parentContainer = delButton.closest('.vibor_schet');
        if (!parentContainer) {
            console.error('Не найден родительский контейнер .vibor_schet');
            return;
        }

        const id = parentContainer.dataset.idschetpartner;
        if (!id) {
            console.warn('У контейнера .vibor_schet отсутствует атрибут data-idschetpartner');
            return;
        }

        const formData = {
            work: 'del_rekvizit',
            id_schet_partner: id,
            partnerId: document.querySelector('.input_partner_id').value
        };

        try {
            const response = await fetch('//markirovka-online.ru/my_script/partner/partner_admin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                document.querySelector('.block_vibor_schet').innerHTML = result.data_spisok_chet;
            } else {
                alert(result.error || 'Произошла ошибка.');
            }
        } catch (error) {
            console.error('Ошибка при удалении реквизита:', error);
            alert('Произошла ошибка при отправке данных.');
        }
    });
});



/*
// Добавляем слушатель событий для всех элементов del_rekvizit
document.querySelectorAll('.del_rekvizit').forEach(element => {
    element.addEventListener('click', async function() {
        // Получаем значение атрибута data-id_schet_partner
        const id = this.dataset.idschetpartner;
        
        // Формируем данные для отправки
        const formData = {
            work: 'del_rekvizit',
            id_schet_partner: id,
            partnerId: document.querySelector('.input_partner_id').value
        };

        try {
            // Отправляем POST-запрос
            const response = await fetch('//markirovka-online.ru/my_script/partner/partner_admin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            // Обрабатываем ответ
            const result = await response.json();

            if (result.success) {
                document.querySelector('.block_vibor_schet ').innerHTML = result.data_spisok_chet;
                //alert(result.message || 'Действие выполнено успешно!');
            } else {
                alert(result.error || 'Произошла ошибка.');
            }
        } catch(error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при отправке данных.');
        }
    });
});
*/



// Вешаем обработчик на статический контейнер .block_vibor_schet
document.querySelector('.block_vibor_schet').addEventListener('click', function(e) {
    // Проверяем, был ли клик по элементу .vibor_rekvizit_chek
    if (e.target.matches('.vibor_rekvizit_chek') ||
        e.target.closest('.vibor_rekvizit_chek')) {

        // Находим родительский .vibor_schet относительно кликнутого элемента
        const clickedCheck = e.target.matches('.vibor_rekvizit_chek')
            ? e.target
            : e.target.closest('.vibor_rekvizit_chek');
        const parent = clickedCheck.closest('.vibor_schet');

        // Проверяем, найден ли родительский элемент
        if (!parent) {
            console.warn('Родительский элемент .vibor_schet не найден');
            return;
        }

        // Получаем все .vibor_schet внутри .block_vibor_schet
        const allSchets = this.querySelectorAll('.vibor_schet');

        // Удаляем класс .vibor_schet_activ у всех элементов
        allSchets.forEach(schet => {
            schet.classList.remove('vibor_schet_activ');
        });

        // Добавляем класс .vibor_schet_activ только текущему родительскому элементу
        parent.classList.add('vibor_schet_activ');
    }
});






document.getElementById('but_zakaz_pay').addEventListener('click', async function(event) {
    event.preventDefault(); // Отключаем стандартное поведение кнопки

    // Получаем сумму из input
    const summInput = document.querySelector('.input_partner_summ');
    const summ = parseFloat(summInput.value.trim());

    // Получаем активный элемент и его атрибут
    const activeDiv = document.querySelector('.vibor_schet_activ');
    const id_schetpartner = activeDiv ? activeDiv.dataset.idschetpartner : null;

    // Проверяем наличие данных
    if (!summ || isNaN(summ)) {
        alert('Введите корректную сумму для вывода!');
        return;
    }

    if (!id_schetpartner) {
        alert('Выберите счёт для оплаты!');
        return;
    }

    // Формируем данные для отправки
    const formData = {
        work: 'new_zakaz_pay',
        summ: summ,
        id_schetpartner: id_schetpartner,
        partnerId: document.querySelector('.input_partner_id').value
    };

    try {
        // Отправляем POST-запрос
        const response = await fetch('https://markirovka-online.ru/my_script/partner/partner_admin.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (!response.ok) throw new Error('Ошибка сервера');

        const result = await response.json();

        if (result.success) {
            // Находим все элементы с классом .my_balance
            document.querySelectorAll('.my_balance').forEach(element => {
                const description = element.querySelector('.elementor-icon-box-description');
                // Заменяем текст на новую сумму
                if (description) {
                    description.textContent = result.newBalance+' руб.';
                }
            });
            alert(result.message || 'Заказ успешно создан!');
            location.reload();
        } else {
            alert(result.error || 'Произошла ошибка при создании заказа');
        }
    } catch(error) {
        console.error(error);
        alert('Произошла ошибка при отправке данных');
    }
});



var wpcf7Elm = document.querySelector( '.wpcf7' );
    wpcf7Elm.addEventListener( 'wpcf7submit', function( event ) {
    location.reload();
}, false );






document.addEventListener('DOMContentLoaded', function() {
  const linkInputLand = document.getElementById('link-input-land');
  const linkInputLand2 = document.getElementById('link-input-land2');
  const copyBtnLand = document.getElementById('copy-btn-land');
  const copyBtnLand2 = document.getElementById('copy-btn-land2');
  const openBtnLand = document.getElementById('open-btn-land');
  const openBtnLand2 = document.getElementById('open-btn-land2');
  const statusMessageLand = document.getElementById('status-message-land');
  const statusMessageLand2 = document.getElementById('status-message-land2');

  // Функция копирования в буфер обмена
  async function handleCopy(event, linkInput, statusMessage) {
      event.preventDefault(); // Добавляем preventDefault()
    const link = linkInput.value.trim();

    if (!link) {
      showStatus('Ошибка: поле ссылки пустое!', 'error', statusMessage);
      return;
    }

    try {
      await navigator.clipboard.writeText(link);
      showStatus('Ссылка скопирована в буфер обмена!', 'success', statusMessage);
    } catch (err) {
      // Резервный метод для старых браузеров
      copyToClipboardFallback(link);
      showStatus('Ссылка скопирована (устаревший метод)', 'success', statusMessage);
    }
  }

  // Функция открытия в новом окне
  function handleOpen(event, linkInput) {
      event.preventDefault(); // Добавляем preventDefault()
    const link = linkInput.value.trim();

    if (!link) {
      showStatus('Ошибка: поле ссылки пустое!', 'error', statusMessageLand);
      return;
    }

    const url = link.startsWith('http') ? link : 'http://' + link;
    window.open(url, '_blank');
  }

  // Обработчики кликов для первой ссылки
  copyBtnLand.addEventListener('click', (event) => handleCopy(event, linkInputLand, statusMessageLand));
  openBtnLand.addEventListener('click', (event) => handleOpen(event, linkInputLand));

  // Обработчики кликов для второй ссылки
  copyBtnLand2.addEventListener('click', (event) => handleCopy(event, linkInputLand2, statusMessageLand2));
  openBtnLand2.addEventListener('click', (event) => handleOpen(event, linkInputLand2));

  // Вспомогательная функция для отображения статуса
  function showStatus(message, type, statusMessage) {
    statusMessage.textContent = message;
    statusMessage.className = `status-message ${type}`;

    setTimeout(() => {
      statusMessage.textContent = '';
      statusMessage.className = 'status-message';
    }, 3000);
  }

  // Резервный метод копирования для старых браузеров
  function copyToClipboardFallback(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
      document.execCommand('copy');
    } catch (err) {
      console.error('Не удалось скопировать:', err);
    }

    document.body.removeChild(textArea);
  }
});































