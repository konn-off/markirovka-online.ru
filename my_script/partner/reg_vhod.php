<?php

// Указываем пространство имён
namespace PHPMailer\PHPMailer;

// Подключаем нужные файлы
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Генерируем случайный 4-значный код
function generateVerificationCode() {
    return mt_rand(1000, 9999);
}



// Функция отправки письма
function sendEmail(string $recipientEmail, string $subject, string $body): bool {
    // Создаём экземпляр PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Указываем кодировку письма
        $mail->CharSet = 'UTF-8';

        // Серверные настройки SMTP
        $mail->SMTPDebug = 0;                      // Отключаем дебаг
        $mail->isSMTP();                           // Используем SMTP
        $mail->Host       = 'smtp.mail.ru';        // SMTP-сервер
        $mail->SMTPAuth   = true;                  // Включаем аутентификацию
        $mail->Username   = 'partners@markirovka-online.ru'; // Адрес отправителя
        $mail->Password   = 'QYulIhWodCkgWoYvuFIx'; // Пароль от аккаунта
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Используем SSL/TLS
        $mail->Port       = 465;                   // Порт для SSL/TLS

        // Получатели
        $mail->setFrom('partners@markirovka-online.ru', 'Маркировка Онлайн'); // Адрес отправителя
        $mail->addAddress($recipientEmail);        // Адрес получателя

        // Контент письма
        $mail->isHTML(true);                                  // HTML-формат
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Отправляем письмо
        $mail->send();
        
        // Ответ клиенту
        //http_response_code(200);
        //echo json_encode(['success' => true, 'verificationCode' => $verificationCode]);
        
        return true; // Успех
        
    } catch (Exception $e) {
        // Логируем ошибку
        error_log('Ошибка отправки письма: ' . $mail->ErrorInfo);
        return false; // Ошибка
    }
}





// Безопасная обработка входящих данных
$data = json_decode(file_get_contents('php://input'), true);

// Удаляем потенциально опасные символы
foreach ($data as &$value) {
    if (is_string($value)) {
        $value = trim(strip_tags($value));
    }
}
unset($value);


if($data['VerificationStep']==1){
    
    // Проверяем наличие обязательных полей
    if (empty($data['name']) || empty($data['email'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
        exit;
    }
    
    // Проверяем корректность email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Некорректный email']);
        exit;
    }
        
    // Генерируем код подтверждения
    $verificationCode = generateVerificationCode();
    
    
    // Настраиваем отправку письма
    $mail = new PHPMailer(true);
    
    // Указываем кодировку письма
    $mail->CharSet = 'UTF-8'; 
    
    try {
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
        $mail->setFrom('partners@markirovka-online.ru', 'Маркировка Онлайн'); 
        $mail->addAddress($data['email']);         
    
        // Контент письма
        $mail->isHTML(true);                                  
        $mail->Subject = 'Код подтверждения регистрации';
        $mail->Body    = "<h3>Здравствуйте, {$data['name']}!</h3><p>Ваш код подтверждения: <strong>{$verificationCode}</strong></p>";
    
        // Отправляем письмо
        $mail->send();
    
        // Ответ клиенту
        http_response_code(200);
        echo json_encode(['success' => true, 'verificationCode' => $verificationCode]);
    
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Ошибка отправки письма: ' . $mail->ErrorInfo]);
        exit; // Завершаем выполнение, если произошла ошибка отправки
    }
    
    
}



if($data['VerificationStep']==2){

    // Подключение к базе данных
    $conn = mysqli_connect("localhost", "j82405427", "123b4re8XGq", "j82405427");
    if (!$conn) {
        die("Ошибка подключения: " . mysqli_connect_error());
    }
    //echo "Успешное подключение к базе данных!";
    //echo json_encode(['success' => true, 'mess' => 'Успешное подключение к базе данных!']);
    //mysqli_close($connection);
    
    $date_time = time();
    $date_reg = date('d.m.Y H:i:s', $date_time);
    $mail = $data['email'];
    $name = $data['name'];
    
    $sql = "SELECT * FROM partners WHERE mail='".$mail."'";

    // Выполнение запроса
    $result = $conn->query($sql);
    
    // Обработка результата
    if ($result->num_rows > 0) {
        // Получаем только первую строку
        $firstRow = $result->fetch_assoc();
        $partnerId = $firstRow['id'];
        echo json_encode(['success' => true, 'partnerId' => $partnerId]);
    } else {
        
        // Подготовленные выражения для вставки данных
        $sql = "INSERT INTO partners (name, mail, date_time, date_reg) VALUES ('".$name."', '".$mail."', '".$date_time."', '".$date_reg."')";
        if ($conn->query($sql) === TRUE) {
            // Сообщение об успешном сохранении
            //echo json_encode(['success' => true, 'message' => 'Данные успешно сохранены в базе данных']);
            $partnerId = mysqli_insert_id($conn);
            echo json_encode(['success' => true, 'partnerId' => $partnerId]);
            
            // Отправляем информаионное письмо новому партнеру
            $mess = '<h3>Здравствуйте, '.$name.'!</h3><p>Вы зарегистрировались в партнерской программе.</p>';
            $subject = 'Регистрация в партнерской программе';
            $success = sendEmail($mail, $subject, $body);
            if ($success) {
                // Ответ клиенту
                //http_response_code(200);
                //echo json_encode(['success' => true, 'verificationCode' => $verificationCode]);
            } else {
                //echo 'Ошибка отправки.';
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении данных']);
        }
        
    }
    
    $conn->close();
    
    
}


/*
if($data['VerificationStep'] === 2) {
    
    // Подключение к базе данных
    $dsn = 'mysql:host=localhost;dbname=j82405427;charset=utf8mb4';
    $username = 'j82405427';
    $password = '123b4re8XGq';
    
    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Подключение к базе данных не удалось: " . $e->getMessage());
    }


    $date_time = time();
    $date_reg = date('d.m.Y H:i:s', $date_time);
    $recipientEmail = $data['email'];
    $name = $data['name'];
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
        <h1>Здравствуйте, '.$name.'!</h1>
        <p>Рад приветствовать вас!</p>
    
        <h3>📌 Основные данные</h3>
        <p><a href="https://markirovka-online.ru/partner">Ссылка для входа в партнерский аккаунт</a></p>
    
        <h3>📌 Обратная связь</h3>
        <p>По любым вопросам о партнерке обращайтесь:</p>
        <p>Телефон: <a href="tel:+79181418783">+7 (918) 141-87-83</a></p>
        <p>E-mail: <a href="mailto:partners@markirovka-online.ru">partners@markirovka-online.ru</a></p>
    
        <h3>📌 Необходимые материалы для партнеров</h3>
        <p>В личном кабинете собраны все необходимые материалы для нашего с вами успешного сотрудничества.</p>
        <p>Пожалуйста, внимательно ознакомьтесь с офертой. В ней указан размер комиссионных.</p>
        <p>Найти оферту можно в личном кабинете, в разделе "Условия".</p>
        <p>‼️ Это основной официальный документ, регулирующий наши с вами партнерские отношения.</p>
    
        <h3>Плодотворной работы!</h3>
        <p>С уважением,<br>Алексей Коннов.</p>
    
        <div class="footer">
            <p>© 2026 Маркировка Онлайн</p>
        </div>
    </div>
    
    </body>
    </html>';

    
    // Подготовленный SELECT-запрос
    $sql = "
    SELECT * 
    FROM partners 
    WHERE mail = :email
    ";

    // Подготавливаем запрос
    $stmt = $pdo->prepare($sql);

    // Привязываем параметр
    $stmt->bindValue(':email', $recipientEmail, PDO::PARAM_STR);

    // Выполняем запрос
    $stmt->execute();

    // Получаем результат
    $firstRow = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($firstRow) {
        // Партнёр уже существует
        $partnerId = $firstRow['id'];
        echo json_encode(['success' => true, 'partnerId' => $partnerId]);
    } else {
        // Подготовленные выражения для вставки данных
        $sql = "
        INSERT INTO partners (name, mail, date_time, date_reg) 
        VALUES (:name, :mail, :date_time, :date_reg)
        ";

        // Подготавливаем запрос
        $stmt = $pdo->prepare($sql);

        // Привязываем параметры
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':mail', $recipientEmail, PDO::PARAM_STR);
        $stmt->bindValue(':date_time', $date_time, PDO::PARAM_STR);
        $stmt->bindValue(':date_reg', $date_reg, PDO::PARAM_STR);

        // Выполняем запрос
        try {
            $stmt->execute();
            
            // Получаем последний вставленный ID
            $partnerId = $pdo->lastInsertId();
            
            // Отправляем информационное письмо новому партнёру
            $subject = 'Регистрация в партнёрской программе';
            //$body = '<h3>Здравствуйте, ' . $name . '!<\h3><p>Вы зарегистрировались в партнёрской программе.</p>';
            $success = sendEmail($recipientEmail, $subject, $mailShablon);
            
            if ($success) {
                echo json_encode(['success' => true, 'partnerId' => $partnerId]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Ошибка отправки письма']);
            }
        } catch (PDOException $e) {
            //http_response_code(500);
            error_log($e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении данных']);
        }
    }
}
*/









// Использования функции:
    
    
    
    
    
    



// *** ОТДЕЛЬНЫЙ БЛОК ДЛЯ РАБОТЫ С БАЗОЙ ДАННЫХ ***

// Сохраняем данные в базу

    
/*
    // Подготовленные выражения для вставки данных
    $sql = "INSERT INTO partners (name, mail, date_time, date_reg) VALUES ('".$name."', '".$mail."', '".$date_time."', '".$date_reg."')";
    if ($conn->query($sql) === TRUE) {
        // Сообщение об успешном сохранении
        echo json_encode(['success' => true, 'message' => 'Данные успешно сохранены в базе данных']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении данных']);
    }
*/
    

