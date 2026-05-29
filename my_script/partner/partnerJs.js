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

/*
$('.but_open_form_reg').on('click', function(){
    const partnerId = getCookie('partnerId');
    console.log('partnerId '+partnerId);
    if(partnerId){
        window.location.href = "//markirovka-online.ru/lk_partner/";
    }else{
        $('.block_form_reg_partner').fadeIn();
    }
});

$('.but_close_form_reg_partner').on('click', function(){
    $('.block_form_reg_partner').fadeOut();
});
*/


// Открытие формы регистрации
document.querySelectorAll('.but_open_form_reg').forEach(button => {
    button.addEventListener('click', function(event) {
        event.preventDefault();
        const partnerId = getCookie('partnerId');
        console.log('partnerId: ' + partnerId);
        
        if (partnerId) {
            window.location.href = '//markirovka-online.ru/lk_partner/';
        } else {
            document.querySelector('.block_form_reg_partner').style.display = 'block';
        }
    });
});

// Закрытие формы регистрации
document.querySelectorAll('.but_close_form_reg_partner').forEach(button => {
    button.addEventListener('click', function() {
        document.querySelector('.block_form_reg_partner').style.display = 'none';
    });
});




document.getElementById('registration-form').addEventListener('submit', async function(event) {
    event.preventDefault();

    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var VerificationStep = 1;

    // Отправляем данные на сервер
    var response = await fetch('//markirovka-online.ru/my_script/partner/reg_vhod.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ name, email, VerificationStep })
    });

    var data = await response.json();

    if (data.success) {
        showVerificationStep(data.verificationCode);
    } else {
        alert(data.error);
    }
});

function showVerificationStep(code) {
    document.getElementById('registration-form').style.display = 'none';
    document.getElementById('verification-step').style.display = 'block';
    localStorage.setItem('expectedCode', code); // Храним ожидаемый код локально
}

async function verifyCode() {
    const enteredCode = document.getElementById('verification-code').value;
    const expectedCode = localStorage.getItem('expectedCode');
    var VerificationStep = 2;
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;


    if (enteredCode === expectedCode) {
        
        // Отправляем данные на сервер
        var response = await fetch('//markirovka-online.ru/my_script/partner/reg_vhod.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name, email, VerificationStep })
        });
    
        var data = await response.json();
    
        if (data.success) {
            // Создать cookie на 7 дней
            setCookie('partnerId', data.partnerId, 7);
        } else {
            alert(data.error);
        }
    
        //alert('Код верный!');
        window.location.href = "//markirovka-online.ru/lk_partner/";
        //location.reload(); // Перезагружаем страницу для повторного тестирования
    } else {
        alert('Неправильный код.');
    }
}