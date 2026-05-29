<?php

// Указываем пространство имён
namespace PHPMailer\PHPMailer;

// Подключаем нужные файлы
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



$mailShablon = '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1,h2,h3 {
            color: #333;
        }
        p {
            margin: 10px 0;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Здравствуйте, Алексей!</h1>
    <p>Рад приветствовать вас!</p>

    <h2>📌 Основные данные</h2>
    <p><a href="https://markirovka-online.ru/partner">Ссылка для входа в партнерский аккаунт</a></p>

    <h2>📌 Обратная связь</h2>
    <p>По любым вопросам о партнерке обращайтесь:</p>
    <p>Телефон: <a href="tel:+79181418783">+7 (918) 141-87-83</a></p>
    <p>E-mail: <a href="mailto:partners@markirovka-online.ru">partners@markirovka-online.ru</a></p>

    <h2>📌 Необходимые материалы для партнеров</h2>
    <p>В личном кабинете собраны все необходимые материалы для нашего с вами успешного сотрудничества.</p>
    <p>Пожалуйста, внимательно ознакомьтесь с офертой. В ней указан размер комиссионных.</p>
    <p>Найти оферту можно в личном кабинете, в разделе "Условия".</p>
    <p>‼️ Это основной официальный документ, регулирующий наши с вами партнерские отношения.</p>

    <h2>Плодотворной работы!</h2>
    <p>С уважением,<br>Алексей Коннов.</p>

    <div class="footer">
        <p>© 2026 Маркировка Онлайн</p>
    </div>
</div>

</body>
</html>';








// Генерируем случайный код подтверждения
$verificationCode = rand(1000, 9999); // 4-значный код

$mail = new PHPMailer(true);

try {
    // Указываем кодировку письма
        $mail->CharSet = 'UTF-8';

        // Серверные настройки SMTP
        $mail->SMTPDebug = 0;                      
        $mail->isSMTP();                           
        $mail->Host       = 'smtp.mail.ru'; 
        $mail->SMTPAuth   = true;                  
        $mail->Username   = 'partners@markirovka-online.ru'; 
        $mail->Password   = 'QYulIhWodCkgWoYvuFIx'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
        $mail->Port       = 465;

    // Получатели
    $mail->setFrom('partners@markirovka-online.ru', 'Маркировка Онлайн'); // Адрес отправителя
    $mail->addAddress('konn-off@mail.ru');         // Адрес получателя

    // Контент письма
    $mail->isHTML(true);                                   // HTML-формат
    $mail->Subject = 'Регистрация в партнёрской программе';
    $mail->Body    = $mailShablon;

    // Отправляем письмо
    $mail->send();

    // Ответ клиенту
    //http_response_code(200);
    echo json_encode(['success' => true, 'verificationCode' => $verificationCode]); // Вернём код

} catch (Exception $e) {
    //http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Ошибка отправки письма: ' . $mail->ErrorInfo]);
}