<?php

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


$datetime = time();
$date = date('d.m.Y H:i:s', $datetime);
$bankName = 'банкТест';
$phone = '89999999999';
$sposob = 'Тестовый способ';
$partner_id = 1;





// Подготовленные выражения для вставки данных
    $sql = "
    INSERT INTO rekvizity (
        bankName, phone, sposob, partner_id, date, datetime
    ) VALUES (
        :bankName, :phone, :sposob, :partner_id, :date, :datetime
    )";
    
    // Привязываем параметры
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':bankName', $bankName, PDO::PARAM_STR);
    $stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindValue(':sposob', $sposob, PDO::PARAM_STR);
    $stmt->bindValue(':partner_id', $partner_id, PDO::PARAM_STR);
    $stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
    $stmt->bindValue(':date', $date, PDO::PARAM_STR);
    
    
    
    
    
    // Выполняем запрос
try {
    $stmt->execute();
    //http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Данные успешно сохранены в базе данных']);
} catch (PDOException $e) {
    //http_response_code(500);
    error_log($e->getMessage()); // Логируем ошибку
    echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении данных']);
}
























