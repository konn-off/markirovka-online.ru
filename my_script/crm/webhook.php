<?php

function writeToLog($data, $title = '') {
      $log = "\n------------------------\n";
      $log .= date("Y.m.d G:i:s") . "\n";
      $log .= (strlen($title) > 0 ? $title : 'DEBUG') . "\n";
      $log .= print_r ($data,1);
      $log .= "\n------------------------\n";
      file_put_contents(getcwd() . '/hookCRM.log', $log, FILE_APPEND);
      return true;
}


// Безопасная обработка входящих данных
$data = json_decode(file_get_contents('php://input'), true);


//writeToLog($_REQUEST, 'incoming_REQUEST');
writeToLog($data, 'incoming_RAW');



// Удаляем потенциально опасные символы
foreach ($data as &$value) {
      if (is_string($value)) {
            $value = trim(strip_tags($value));
      }
}
unset($value);







///4f6f0391-0f94-4d30-9b0e-99430a36d4fb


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


//$mess = 'хук chz';
//sent_Loop($mess,0);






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
      //CURLOPT_POSTFIELDS => $taskData,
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



if($data['event'] === 'task-moved'){
   $id_task = $data['payload']['id'];
   
   //$mess = $id_task;
   //sent_Loop($mess,0);
   
   $sql = "SELECT * FROM leads WHERE id_task_CRM = :id_task_CRM";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с id_task_CRM = 1)
      $stmt->bindValue(':id_task_CRM', $id_task, PDO::PARAM_STR);
      // Выполняем запрос
      $stmt->execute();
      
      if (!$stmt->execute()) {
         $error = $stmt->errorInfo();
         writeToLog("Ошибка выполнения запроса: " . $error[2], 'ERROR');
         $mess = 'Ошибка выполнения запроса: ' . $error[2];
         sent_Loop($mess,0);
         return;
      }

      // Получаем все результаты
      $results = $stmt->fetch(PDO::FETCH_ASSOC);

      // Выводим результаты (список реквизитов клиента)
      if ($results) {
         
         $partnerId = $results['partner_id'];
         $leadId = $results['id'];
         $voronka_id = $results['voronka_id'];
         $datetime = time();
         $date = date('d.m.Y H:i:s', $datetime);
         
         // узнаем название сделки и ид этапа
         $res = apiCRM ('task',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
         $id_column = $res['columnId'];
         if (isset($res['deal']) && isset($res['deal']['dealAmount'])) {
            $summ_lead = $res['deal']['dealAmount'];
         } else {
            $summ_lead = 0; // Или другое значение по умолчанию
         }
         //$summ_lead = $res['deal']['dealAmount'];
         $summ_partner = $summ_lead*0.4;
               
         // узнаем название этапа и ид воронки
         $res1 = apiCRM ('column',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
         $titlecolumn = $res1['title'];
         
         if($partnerId != 0){
            $sql_partners = "SELECT * FROM partners WHERE id = :id";
            // Подготавливаем запрос
            $stmt = $pdo->prepare($sql_partners);
            // Привязываем параметр (партнер с id_task_CRM = 1)
            $stmt->bindValue(':id', $partnerId, PDO::PARAM_STR);
            // Выполняем запрос
            $stmt->execute();
            // Получаем все результаты
            $result_partners = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result_partners) {
               $Balance = $result_partners['balance'];
               
               
               
               if($id_column === 'b1a220e1-f285-4759-8806-d191dd014113'){ // Если статус успешно, обновляем баланс партнера
                  $newBalace = $Balance + $summ_partner;
                  // Обновляем баланс партнёра
                  $updateSql = "UPDATE partners SET balance = :balance WHERE id = :id_partner";
                  $stmt = $pdo->prepare($updateSql);
                  $stmt->bindValue(':balance', $newBalace, PDO::PARAM_INT);
                  $stmt->bindValue(':id_partner', $partnerId, PDO::PARAM_INT);
                  $stmt->execute();
                  
                  // Добавляем в базу начисление партнеру

                  $sql_accruals = "INSERT INTO accruals (
                        partner_id, date, datetime, summ, lead_id, param
                    ) VALUES (
                        :partner_id, :date, :datetime, :summ, :lead_id, :param
                    )";
                    
                  // Привязываем параметры
                  $stmt = $pdo->prepare($sql_accruals);
                  $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
                  $stmt->bindValue(':date', $date, PDO::PARAM_STR);
                  $stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
                  $stmt->bindValue(':summ', $summ_partner, PDO::PARAM_INT);
                  $stmt->bindValue(':lead_id', $leadId, PDO::PARAM_INT);
                  $stmt->bindValue(':param', 'plus', PDO::PARAM_STR);
                  $stmt->execute();
               } else {// Проверяем был ли статус Успешно, если, то отнимаем начисление вознаграждения
                  if($voronka_id === 'b1a220e1-f285-4759-8806-d191dd014113'){
                     $newBalace = $Balance - $summ_partner;
                     $updateSql = "UPDATE partners SET balance = :balance WHERE id = :id_partner";
                     $stmt = $pdo->prepare($updateSql);
                     $stmt->bindValue(':balance', $newBalace, PDO::PARAM_INT);
                     $stmt->bindValue(':id_partner', $partnerId, PDO::PARAM_INT);
                     $stmt->execute();
                     
                     // Добавляем в базу начисление партнеру

                     $sql_accruals = "INSERT INTO accruals (
                           partner_id, date, datetime, summ, lead_id, param
                       ) VALUES (
                           :partner_id, :date, :datetime, :summ, :lead_id, :param
                       )";
                       
                     // Привязываем параметры
                     $stmt = $pdo->prepare($sql_accruals);
                     $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
                     $stmt->bindValue(':date', $date, PDO::PARAM_STR);
                     $stmt->bindValue(':datetime', $datetime, PDO::PARAM_STR);
                     $stmt->bindValue(':summ', $summ_partner, PDO::PARAM_INT);
                     $stmt->bindValue(':lead_id', $leadId, PDO::PARAM_INT);
                     $stmt->bindValue(':param', 'minus', PDO::PARAM_STR);
                     $stmt->execute();
                  }
               }
            }
         }
         $updateSqlLead = "UPDATE leads SET voronka_id = :voronka_id, voronka_name = :voronka_name WHERE id = :id_leads";
         $stmt = $pdo->prepare($updateSqlLead);
         $stmt->bindValue(':voronka_id', $id_column, PDO::PARAM_STR);
         $stmt->bindValue(':voronka_name', $titlecolumn, PDO::PARAM_STR);
         $stmt->bindValue(':id_leads', $leadId, PDO::PARAM_INT);
         $stmt->execute();
      }
}




















