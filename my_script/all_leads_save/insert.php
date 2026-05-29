<?php

function writeToLog($data, $title = '') {
    $log = "\n------------------------\n";
    $log .= date("Y.m.d G:i:s") . "\n";
    $log .= (strlen($title) > 0 ? $title : 'DEBUG') . "\n";
    $log .= print_r ($data,1);
    $log .= "\n------------------------\n";
    file_put_contents(getcwd() . '/hookMax.log', $log, FILE_APPEND);
    return true;
}



//$data = json_decode(file_get_contents('php://input'), true);
//$gg = $data['messages'];

writeToLog($_REQUEST, 'incoming_raw');




function phone_format($phone) 
{
    $phone = trim($phone);
 
    $res = preg_replace(
        array(
            '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{3})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
            '/[\+]?([7|8])[-|\s]?(\d{3})[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
            '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
            '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',	
            '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{3})/',
            '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{3})[-|\s]?(\d{3})/',					
        ), 
        array(
            '7$2$3$4$5', 
            '7$2$3$4$5', 
            '7$2$3$4$5', 
            '7$2$3$4$5', 	
            '7$2$3$4', 
            '7$2$3$4', 
        ), 
        $phone
    );
    if(str_split($res)[0]==9){$res='7'.$res;}
    return $res;
}


function getInfoYa($url,$token,$data,$boundary){
    
    $ch=curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');	
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Host:api-metrika.yandex.net','Authorization: OAuth '.$token,"Content-Type: multipart/form-data; boundary=------------------------$boundary","Content-Length: " . strlen($data)));
  
    $response = array();
    $response['html']     = curl_exec($ch);
    $response['err']      = curl_errno($ch);
    $response['errmsg']   = curl_error($ch);
    $response['header']   = curl_getinfo($ch);
    
    
    
    curl_close($ch);		
    
    
    return $response;		
}




/*** Отправляем увеомление в Месcенджер Loop ***/
function sent_Loop($mess,$for){
    if($for==0){$url = 'https://san-dez.loop.ru/hooks/crjxgcihnjr6xqcp3xhhpighih';} // В канал для меня
    if($for==1){$url = 'https://san-dez.loop.ru/hooks/hq8ahfi817rbzk4u4taea4fjey';} // В канал для всех
    // Инициализация cURL сессии
    $ch = curl_init();
    
    // Настройка параметров запроса
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'text' => $mess
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_SSL_VERIFYPEER => false // Отключить проверку SSL (можно убрать для продакшена)
    ]);
    // Выполнение запроса
    $response = curl_exec($ch);
    // Проверка на ошибки
    if(curl_errno($ch)) {
        echo 'cURL error: ' . curl_error($ch);
    } 
    else {
        // Получение HTTP статуса
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // Вывод ответа
        /*echo "HTTP статус: $httpCode\n";
        echo "Ответ сервера:\n";
        var_dump($response);*/
    }
    // Закрытие сессии
    curl_close($ch);
}




function apiCRM ($type,$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column){
  
  if($type=='task_list'){//Получить список сделок (задач)
    $url = 'https://yougile.com/api-v2/tasks?limit=5';
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='task'){//Получить сделку (задачу) по id
    $url = 'https://yougile.com/api-v2/tasks/'.$id_task;
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='new_task'){//Создать сделку (задачу)
    $url = 'https://yougile.com/api-v2/tasks';
    $http_type = 'POST';
    $taskData = json_encode($taskData);
  }
  if($type=='lead_list'){//Получить список контактов
    $url = 'https://yougile.com/api-v2/crm/contact-persons/';
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='lead'){//Получить контакт по id
    $url = 'https://yougile.com/api-v2/crm/contact-persons/'.$id_lead;
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='new_lead'){//Создать контакт
    $url = 'https://yougile.com/api-v2/crm/contact-persons';
    $http_type = 'POST';
    $taskData = json_encode($taskData);
  }
  if($type=='company_list'){//Получить список компаний
    $url = 'https://yougile.com/api-v2/crm/organizations/';
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='company'){//Получить компанию по id
    $url = 'https://yougile.com/api-v2/crm/organizations/'.$id_company;
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='new_company'){//Создать контакт
    $url = 'https://yougile.com/api-v2/crm/organizations';
    $http_type = 'POST';
    $taskData = json_encode($taskData);
  }
  if($type=='column'){//Получить колонку по id
    $url = 'https://yougile.com/api-v2/columns/'.$id_column;
    $http_type = 'GET';
    $taskData = "";
  }
  if($type=='board'){//Получить доску по id
    $url = 'https://yougile.com/api-v2/boards/'.$id_board;
    $http_type = 'GET';
    $taskData = "";
  }
  
  
  $curl = curl_init();

  curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => $http_type,
    CURLOPT_POSTFIELDS => $taskData,
    CURLOPT_HTTPHEADER => [
      "Authorization: Bearer jZHRoSBQimQXyyL6HeRXUd1XDIx1KEPV3RgQQKwTHgVNf8ymSXoZ5H8mzhxXy1at",
      "Content-Type: application/json"
    ],
  ]);
  
  $response = curl_exec($curl);
  $err = curl_error($curl);
  
  curl_close($curl);
  
  if ($err) {
    echo "cURL Error #:" . $err;
  } else {
    //echo $response;
    return json_decode($response, true);
  }
}



$mess = 'уведомление - '.$_REQUEST;
//sent_Loop($mess,0);




// Включаем отображение ошибок для отладки
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

// Подключение к базе данных через PDO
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
$data = filter_input_array(INPUT_POST, [
    'name' => FILTER_SANITIZE_STRING,
    'mail' => FILTER_SANITIZE_EMAIL,
    'phone' => FILTER_SANITIZE_STRING,
    'site' => FILTER_SANITIZE_URL,
    'url' => FILTER_SANITIZE_URL,
    'yclid' => FILTER_SANITIZE_STRING,
    'utm_source' => FILTER_SANITIZE_STRING,
    'utm_medium' => FILTER_SANITIZE_STRING,
    'utm_campaign' => FILTER_SANITIZE_STRING,
    'utm_content' => FILTER_SANITIZE_STRING,
    'utm_term' => FILTER_SANITIZE_STRING,
    'partner_id' => FILTER_SANITIZE_STRING,
    'referrer_url' => FILTER_SANITIZE_URL,
    'koment' => FILTER_SANITIZE_STRING
]);



// Назначаем значения по умолчанию
$name = $data['name'] ?? 'Имя не известно';
$mail = $data['mail'] ?? '';
$phone = phone_format($data['phone']) ?? '';
$site = $data['site'] ?? '';
$url = $data['url'] ?? '';
$yclid = $data['yclid'] ?? '';
$utm_source = $data['utm_source'] ?? '';
$utm_medium = $data['utm_medium'] ?? '';
$utm_campaign = $data['utm_campaign'] ?? '';
$utm_content = $data['utm_content'] ?? '';
$utm_term = $data['utm_term'] ?? '';
$partner_id = $data['partner_id'] ?? '';
$referrer_url = $data['referrer_url'] ?? '';
$koment = $data['koment'] ?? '';

$source = '';
$name_leads = 'Заявка - ' . $phone;

$datetime = time();
$date = date('d.m.Y H:i:s', $datetime);

// Подготовленный INSERT-запрос
$sql = "
INSERT INTO leads (
    dateTime, date, name, mail, phone, site, url, yclid, 
    utm_source, utm_medium, utm_campaign, utm_content, utm_term, 
    referrer_url, partner_id, koment
) VALUES (
    :datetime, :date, :name, :mail, :phone, :site, :url, :yclid, 
    :utm_source, :utm_medium, :utm_campaign, :utm_content, :utm_term, 
    :referrer_url, :partner_id, :koment
)";

// Подготавливаем запрос
$stmt = $pdo->prepare($sql);

// Привязываем параметры
$stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
$stmt->bindValue(':date', $date, PDO::PARAM_STR);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':mail', $mail, PDO::PARAM_STR);
$stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
$stmt->bindValue(':site', $site, PDO::PARAM_STR);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':yclid', $yclid, PDO::PARAM_STR);
$stmt->bindValue(':utm_source', $utm_source, PDO::PARAM_STR);
$stmt->bindValue(':utm_medium', $utm_medium, PDO::PARAM_STR);
$stmt->bindValue(':utm_campaign', $utm_campaign, PDO::PARAM_STR);
$stmt->bindValue(':utm_content', $utm_content, PDO::PARAM_STR);
$stmt->bindValue(':utm_term', $utm_term, PDO::PARAM_STR);
$stmt->bindValue(':referrer_url', $referrer_url, PDO::PARAM_STR);
$stmt->bindValue(':partner_id', $partner_id, PDO::PARAM_STR);
$stmt->bindValue(':koment', $koment, PDO::PARAM_STR);

// Выполняем запрос
try {
    $stmt->execute();
    
    // Получаем последний вставленный ID
    $id = $pdo->lastInsertId();
    
    //http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Данные успешно добавлены', 'id' => $id]);
} catch (PDOException $e) {
    //http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Ошибка при добавлении данных']);
}


if($partner_id != ''){
    //находим в базе партнера и $source = имя партнера
}


// Последовательное выполнение запросов

// Шаг 1: Создаём компанию
$taskDataCompany = [
    'projectId' => '512d42f9-ccbb-42a1-8a36-393de36b34dc',
    'title' => $name,
    'fields' => [
        'inn' => '', //ИНН
        'website' => '',
        'phone' => $phone,
        'email' => $mail,
        'address' => ''
    ]
];

 
// Выполняем запрос и ждём ответа
$resCompany = apiCRM('new_company', $id_task, $id_board, $id_lead, $id_company, $taskDataCompany, $id_column);

// Проверяем успешность
if (isset($resCompany['id'])) {
    $id_company_CRM = $resCompany['id'];
    
    // Обновляем базу
    // Обновляем базу (PDO)
    $sql = "
    UPDATE leads
    SET id_company_CRM = :id_company_CRM
    WHERE id = :id
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id_company_CRM', $id_company_CRM, PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    
    try {
        $stmt->execute();
        
        // Проверяем, обновлена ли хотя бы одна строка
        if ($stmt->rowCount() > 0) {
            // Продолжаем выполнение
        } else {
            throw new Exception('Запись не найдена');
        }
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Ошибка при обновлении данных']);
        exit;
    }
    
    // Шаг 2: Создаём контакт (только после успешного создания компании)
    $taskDataContact = [
        'projectId' => '512d42f9-ccbb-42a1-8a36-393de36b34dc',
        'title' => $name,
        'fields' => [
            'position' => '', //Должность
            'additionalPhone' => '',
            'phone' => $phone,
            'email' => $mail,
            'address' => '',
            'organizations' => [$id_company_CRM]
        ]
    ];


    // Выполняем запрос и ждём ответа
    $resContact = apiCRM('new_lead', $id_task, $id_board, $id_lead, $id_company, $taskDataContact, $id_column);

    // Проверяем успешность
    if (isset($resContact['id'])) {
        $id_contact_CRM = $resContact['id'];
        
        // Обновляем базу
        // Обновляем базу (PDO)
        $sql = "
        UPDATE leads
        SET id_contact_CRM = :id_contact_CRM
        WHERE id = :id
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_contact_CRM', $id_contact_CRM, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        
        try {
            $stmt->execute();
            
            // Проверяем, обновлена ли хотя бы одна строка
            if ($stmt->rowCount() > 0) {
                // Продолжаем выполнение
            } else {
                throw new Exception('Запись не найдена');
            }
        } catch (PDOException $e) {
            http_response_code(500);
            error_log($e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Ошибка при обновлении данных']);
            exit;
        }
        
        // Шаг 3: Создаём сделку (только после успешного создания контакта)
        $taskDataDeal = [
            'title' => $name_leads,
            'columnId' => 'c14cf701-a49e-4e01-8fb0-6ab693d1f031',
            'assigned' => ['b09df45a-249c-4baa-a0cf-67d898619dc0'],
            'deal' => [
                'dealAmount' => 0,
                'customFields' => (object)[
                    '0c30f650-0930-4f8e-9308-c756756d4184' => $source,
                    '70661da5-2cc5-4ef2-acad-bdedb50d67d8' => $partner_id //partner_id
                ],
                'organizationId' => $id_company_CRM,
                'contactPersonIds' => [$id_contact_CRM]
            ]
        ];
        


        // Выполняем запрос и ждём ответа
        $resDeal = apiCRM('new_task', $id_task, $id_board, $id_lead, $id_company, $taskDataDeal, $id_column);

        // Проверяем успешность
        if (isset($resDeal['id'])) {
            $id_task_CRM = $resDeal['id'];
            
            // Обновляем базу
            // Обновляем базу (PDO)
            $sql = "
            UPDATE leads
            SET id_task_CRM = :id_task_CRM
            WHERE id = :id
            ";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id_task_CRM', $id_task_CRM, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            try {
                $stmt->execute();
                
                // Проверяем, обновлена ли хотя бы одна строка
                if ($stmt->rowCount() > 0) {
                    http_response_code(200);
                    echo json_encode(['success' => true, 'message' => 'Данные успешно обновлены']);
                } else {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'error' => 'Запись не найдена']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                error_log($e->getMessage());
                echo json_encode(['success' => false, 'error' => 'Ошибка при обновлении данных']);
            }
        } else {
            // Обработка ошибки создания сделки
            echo "Ошибка при создании сделки";
        }
    } else {
        // Обработка ошибки создания контакта
        echo "Ошибка при создании контакта";
    }
} else {
    // Обработка ошибки создания компании
    echo "Ошибка при создании компании";
}




/// Отправляем конверсию в метрику


