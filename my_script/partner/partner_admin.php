<?php
// Включаем отображение ошибок для отладки
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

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

// Безопасная обработка входящих данных
$data = json_decode(file_get_contents('php://input'), true);

// Удаляем потенциально опасные символы
foreach ($data as &$value) {
    if (is_string($value)) {
        $value = trim(strip_tags($value));
    }
}
unset($value);



$datetime = time();
$date = date('d.m.Y H:i:s', $datetime);




if($data['work']=='new_rekvizit'){

    // Определяем способ вывода средств
    $sposob = $data['sposob']; // на расчетный счет или на карту
    
    // Динамически определяем обязательные поля
    if ($sposob === 'на расчетный счет') {
        // Определяем тип организации
        $orgType = $data['orgType']; // юр-лицо или ип
        
        $required_fields = [
            'orgType', 'inn', 'taxSystem', 'edoId', 'emailEdo', 
            'edoType', 'bankName', 'calcAccount', 'offerAccept', 'partnerId'
        ];
        
        // Для юридических лиц добавляем дополнительные обязательные поля
        if ($orgType === 'yr') {
            $required_fields = array_merge($required_fields, [
                'orgName', 'kpp', 'ogrn', 'legalAddress', 'bic', 'corrAccount'
            ]);
        }
        
        // Для ИП добавляем только обязательные поля
        else if ($orgType === 'ip') {
            $required_fields = array_merge($required_fields, [
                'orgName', 'bic', 'corrAccount' // Только для ИП: Имя и фамилия
            ]);
        }
        
        // Подготовленные выражения для вставки данных
        $sql = "
        INSERT INTO rekvizity (
            orgType, orgName, inn, kpp, ogrn, legalAddress, taxSystem, 
            edoId, emailEdo, edoType, bankName, corrAccount, bic, calcAccount, sposob, partner_id, date, datetime
        ) VALUES (
            :orgType, :orgName, :inn, :kpp, :ogrn, :legalAddress, :taxSystem, 
            :edoId, :emailEdo, :edoType, :bankName, :corrAccount, :bic, :calcAccount, :sposob, :partner_id, :date, :datetime
        )";
        
        // Привязываем параметры
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':orgType', $data['orgType'], PDO::PARAM_STR);
        $stmt->bindValue(':orgName', $data['orgName'], PDO::PARAM_STR);
        $stmt->bindValue(':inn', $data['inn'], PDO::PARAM_STR);
        $stmt->bindValue(':kpp', $data['kpp'], PDO::PARAM_STR);
        $stmt->bindValue(':ogrn', $data['ogrn'], PDO::PARAM_STR);
        $stmt->bindValue(':legalAddress', $data['legalAddress'], PDO::PARAM_STR);
        $stmt->bindValue(':taxSystem', $data['taxSystem'], PDO::PARAM_STR);
        $stmt->bindValue(':edoId', $data['edoId'], PDO::PARAM_STR);
        $stmt->bindValue(':emailEdo', $data['emailEdo'], PDO::PARAM_STR);
        $stmt->bindValue(':edoType', $data['edoType'], PDO::PARAM_STR);
        $stmt->bindValue(':bankName', $data['bankName'], PDO::PARAM_STR);
        $stmt->bindValue(':corrAccount', $data['corrAccount'], PDO::PARAM_STR);
        $stmt->bindValue(':bic', $data['bic'], PDO::PARAM_STR);
        $stmt->bindValue(':calcAccount', $data['calcAccount'], PDO::PARAM_STR);
        $stmt->bindValue(':sposob', $data['sposob'], PDO::PARAM_STR);
        $stmt->bindValue(':partner_id', $data['partnerId'], PDO::PARAM_STR);
        $stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        
        
        // Проверка E-mail
        if (!filter_var($data['emailEdo'], FILTER_VALIDATE_EMAIL)) {
            //http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Некорректный адрес электронной почты']);
            exit;
        }
    }
    
    elseif ($sposob === 'на карту') {
        $required_fields = [
            'bankName', 'phoneAccount', 'offerAccept', 'partnerId'
        ];
        
        // Подготовленные выражения для вставки данных
        $sql = "
        INSERT INTO rekvizity (
            bankName, phone, sposob, partner_id, date, datetime
        ) VALUES (
            :bankName, :phone, :sposob, :partner_id, :date, :datetime
        )";
        
        // Привязываем параметры
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':bankName', $data['bankName'], PDO::PARAM_STR);
        $stmt->bindValue(':phone', $data['phoneAccount'], PDO::PARAM_STR);
        $stmt->bindValue(':sposob', $data['sposob'], PDO::PARAM_STR);
        $stmt->bindValue(':partner_id', $data['partnerId'], PDO::PARAM_STR);
        $stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
    }
    
    // Проверка обязательных полей
    $missing_fields = array_filter($required_fields, function($field) use ($data) {
        return empty($data[$field]);
    });
    
    
    // Проверка согласий
    if (!$data['offerAccept']) {
        //http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Необходимо принять условия оферты']);
        exit;
    }
    
    if (!empty($missing_fields)) {
        //http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Поля ' . implode(', ', $missing_fields) . ' не заполнены']);
        exit;
    }
    
    
    /**/
    // Выполняем запрос
    try {
        $stmt->execute();
        //http_response_code(200);
        
        
        
        // Подготовленный SELECT-запрос с параметром
        $sql = "SELECT * FROM rekvizity WHERE partner_id = :partner_id";
        
        // Подготавливаем запрос
        $stmt = $pdo->prepare($sql);
        
        // Привязываем параметр (партнер с ID = 1)
        $stmt->bindValue(':partner_id', $data['partnerId'], PDO::PARAM_INT);
        
        // Выполняем запрос
        $stmt->execute();
        
        // Получаем все результаты
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Выводим результаты (для примера)
        if ($results) {
            $data_spisok_chet = '';
            foreach ($results as $row) {
                if($row['sposob']=='на карту'){
                    $lastFourDigits = substr($row['phone'], -4);
                    $sposob_name = 'СБП';
                }else{
                    $lastFourDigits = substr($row['calcAccount'], -4);
                    $sposob_name = 'Р/сч.';
                }
                $data_spisok_chet=$data_spisok_chet.'<div class="elementor-element elementor-element-7fa57a5 e-con-full vibor_schet e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="7fa57a5" data-element_type="container" data-e-type="container" data-idschetpartner="'.$row['id'].'"><div class="elementor-element elementor-element-5624f58 elementor-view-default elementor-widget elementor-widget-icon" data-id="5624f58" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default"><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-checkmark-circle"></i></div></div></div><div class="elementor-element elementor-element-28c1a02 elementor-widget elementor-widget-text-editor" data-id="28c1a02" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p><span class="">'.$sposob_name.'</span> '.$row['bankName'].' (****'.$lastFourDigits.')</p></div><div class="elementor-element elementor-element-5001dd6 elementor-view-default elementor-widget elementor-widget-icon del_rekvizit" data-id="5001dd6" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default" data-idschetpartner="'.$row['id'].'"><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-trash1"></i></div></div></div></div>';
            }
        } else {
            $data_spisok_chet = $data_spisok_chet.'<p class="spisok_chet_p">У вас пока нет добавленных реквизитов для вывода.</p>';
        }
        echo json_encode(['success' => true, 'message' => 'Данные успешно сохранены в базе данных', 'data_spisok_chet' => $data_spisok_chet]);
        
        
        
        
        
        
        
        
        
        
    } catch (PDOException $e) {
        //http_response_code(500);
        error_log($e->getMessage()); // Логируем ошибку
        echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении данных']);
    }
}



if($data['work']=='del_rekvizit'){
    
    // Получаем ID для удаления
    $id_schet_partner = $data['id_schet_partner'];
    $partnerId = $data['partnerId'];
    
    // Подготовленный DELETE-запрос
    $sql = "DELETE FROM rekvizity WHERE id = :id_schet_partner";
    
    // Подготавливаем запрос
    $stmt = $pdo->prepare($sql);
    
    // Привязываем параметр
    $stmt->bindValue(':id_schet_partner', $id_schet_partner, PDO::PARAM_INT);
    
    // Выполняем удаление
    try {
        $stmt->execute();
        
        // Проверяем, удалена ли хотя бы одна строка
        if ($stmt->rowCount() > 0) {
            http_response_code(200);
            
            // Подготовленный SELECT-запрос с параметром
            $sql = "SELECT * FROM rekvizity WHERE partner_id = :partner_id";
            
            // Подготавливаем запрос
            $stmt = $pdo->prepare($sql);
            
            // Привязываем параметр (партнер с ID = 1)
            $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
            
            // Выполняем запрос
            $stmt->execute();
            
            // Получаем все результаты
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Выводим результаты (для примера)
            if ($results) {
                $data_spisok_chet = '';
                foreach ($results as $row) {
                    if($row['sposob']=='на карту'){
                        $lastFourDigits = substr($row['phone'], -4);
                        $sposob_name = 'СБП';
                    }else{
                        $lastFourDigits = substr($row['calcAccount'], -4);
                        $sposob_name = 'Р/сч.';
                    }
                    $data_spisok_chet=$data_spisok_chet.'<div class="elementor-element elementor-element-7fa57a5 e-con-full vibor_schet e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="7fa57a5" data-element_type="container" data-e-type="container" data-idschetpartner="'.$row['id'].'"><div class="elementor-element elementor-element-5624f58 elementor-view-default elementor-widget elementor-widget-icon" data-id="5624f58" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default" ><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-checkmark-circle"></i></div></div></div><div class="elementor-element elementor-element-28c1a02 elementor-widget elementor-widget-text-editor" data-id="28c1a02" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p><span class="">'.$sposob_name.'</span> '.$row['bankName'].' (****'.$lastFourDigits.')</p></div><div class="elementor-element elementor-element-5001dd6 elementor-view-default elementor-widget elementor-widget-icon del_rekvizit" data-id="5001dd6" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default" data-idschetpartner="'.$row['id'].'"><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-trash1"></i></div></div></div></div>';
                }
            } else {
                $data_spisok_chet = $data_spisok_chet.'<p class="spisok_chet_p">У вас пока нет добавленных реквизитов для вывода.</p>';
            }
            echo json_encode(['success' => true, 'message' => 'Данные успешно удалены', 'data_spisok_chet' => $data_spisok_chet]);
            

        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Запись не найдена']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage()); // Логируем ошибку
        echo json_encode(['success' => false, 'error' => 'Ошибка при удалении данных']);
    }
}




if($data['work']=='new_zakaz_pay'){
    
    $partnerId = $data['partnerId'];
    $summ = floatval($data['summ']); // Обязательно float для денежных сумм
    $sposob = $data['id_schetpartner'];
    
    $sql = "
    SELECT * FROM rekvizity WHERE id = :sposob
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':sposob', $sposob, PDO::PARAM_INT);
    $stmt->execute();

    $partner_sposob = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($partner_sposob['sposob']=='на карту'){
        $lastFourDigits = substr($partner_sposob['phone'], -4);
        $sposob_name = 'СБП';
    }else{
        $lastFourDigits = substr($partner_sposob['calcAccount'], -4);
        $sposob_name = 'Р/сч.';
    }
    
    $sposob_title = $sposob_name.' '.$partner_sposob['bankName'].' (****'.$lastFourDigits.')';
    

    // Проверяем баланс партнёра
    $sql = "
    SELECT * FROM partners WHERE id = :partner_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
    $stmt->execute();

    $partner = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$partner) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Партнёр не найден']);
        exit;
    }

    if ($partner['balance'] < $summ) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Недостаточно средств на балансе']);
        exit;
    }

    // Новый баланс
    $newBalance = $partner['balance'] - $summ;
    $waiting_payment = $partner['waiting_payment']+$summ;

    // Начинаем транзакцию (очень важно для финансовых операций!)
    $pdo->beginTransaction();

    try {
        // Вставляем запись в выплаты
        $insertSql = "
        INSERT INTO viplaty_partners (date, date_time, partner_id, summ, status, sposob, sposob_name) 
        VALUES (:date, :date_time, :partner_id, :summ, :status, :sposob, :sposob_name)
        ";

        $stmt = $pdo->prepare($insertSql);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        $stmt->bindValue(':date_time', $datetime, PDO::PARAM_STR);
        $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
        $stmt->bindValue(':summ', $summ, PDO::PARAM_INT);
        $stmt->bindValue(':status', 'Ожидание оплаты', PDO::PARAM_STR);
        $stmt->bindValue(':sposob', $sposob, PDO::PARAM_INT);
        $stmt->bindValue(':sposob_name', $sposob_title, PDO::PARAM_STR);
        
        $stmt->execute();

        // Обновляем баланс партнёра
        $updateSql = "
        UPDATE partners SET balance = :new_balance, waiting_payment = :waiting_payment WHERE id = :partner_id
        ";

        $stmt = $pdo->prepare($updateSql);
        $stmt->bindValue(':new_balance', $newBalance, PDO::PARAM_STR);
        $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
        $stmt->bindValue(':waiting_payment', $waiting_payment, PDO::PARAM_INT);

        $stmt->execute();

        // Подтверждаем транзакцию
        $pdo->commit();

        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Оплата создана успешно', 'newBalance' => $newBalance]);

    } catch (PDOException $e) {
        // Откатываем транзакцию при ошибке
        $pdo->rollBack();
        //http_response_code(500);
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Ошибка при создании оплаты']);
    }
    
    
    
    
    
    
}























?>