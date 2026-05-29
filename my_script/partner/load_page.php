<?php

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

// Безопасная обработка входящих данных
$data = json_decode(file_get_contents('php://input'), true);

// Удаляем потенциально опасные символы
foreach ($data as &$value) {
      if (is_string($value)) {
            $value = trim(strip_tags($value));
      }
}
unset($value);

$partnerId = $data['partnerId'];
$firstDayOfMonth = strtotime('first day of this month');


if(!$data['work']){
   

   $sql = "SELECT * FROM partners WHERE id = :partner_id";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с ID = 1)
      $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
      // Выполняем запрос
      $stmt->execute();
      // Получаем все результаты
      $results = $stmt->fetch(PDO::FETCH_ASSOC);
      $Balance = $results['balance'];
      $input_reg_partner = $results['date_time'];
      $count_all_leads = 0;
      $count_sale_leads = 0;
      $count_work_leads = 0;
      $count_otkaz_leads = 0;
      
      
      // Подготовленный SELECT-запрос с параметром
   $sql = "SELECT * FROM leads WHERE partner_id = :partner_id AND dateTime >= :first_day_of_month ORDER BY dateTime DESC";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с ID = 1)
      $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
      $stmt->bindValue(':first_day_of_month', $firstDayOfMonth, PDO::PARAM_INT);
      // Выполняем запрос
      $stmt->execute();
      // Получаем все результаты
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Выводим результаты (список Лидов клиента)
      if ($results) {
            $data_spisok_leads = '';
            foreach ($results as $row) {  
                  $id_task = $row['id_task_CRM'];
                  // узнаем название сделки и ид этапа
                  $res = apiCRM ('task',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  $titletask = $res['title'];
                  $id_column = $res['columnId'];
                  if (isset($res['deal']) && isset($res['deal']['dealAmount'])) {
                        $summ_lead = $res['deal']['dealAmount'];
                  } else {
                        $summ_lead = 0; // Или другое значение по умолчанию
                  }
                  //$summ_lead = $res['deal']['dealAmount'];
                  $summ_partner = $summ_lead*0.4;
                  
                  if($id_column === 'b1a220e1-f285-4759-8806-d191dd014113'){//Успешные
                     $count_sale_leads++;
                  }
                  if($id_column === '0c900769-b9bf-4e5c-a051-1d04a493d0b8'){//Отказ
                     $count_otkaz_leads++;
                  }
                  
                  // узнаем название этапа и ид воронки
                  $res1 = apiCRM ('column',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  $titlecolumn = $res1['title'];
                  $id_board = $res1['boardId'];
                  
                  // узнаем название воронки
                  //$res2 = apiCRM ('board',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  //$titleboard = $res2['title'];
                  
                  $data_spisok_leads = $data_spisok_leads.'<div class="elementor-element elementor-element-e180fbe e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="e180fbe" data-element_type="container" data-e-type="container"><div class="elementor-element elementor-element-353ea56 elementor-widget elementor-widget-text-editor" data-id="353ea56" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="lead_data_creat">'.$row['date'].'</p><!--p class="lead_Offer">'.$titleboard.'</p--><p class="lead_Title">'.$titletask.'</p><p class="lead_money"><span class="lead_summ">'.$summ_lead.'</span> руб. вознаграждение <span class="lead_payment">'.$summ_partner.'</span> руб</p></div><div class="elementor-element elementor-element-f887ef0 elementor-widget elementor-widget-text-editor" data-id="f887ef0" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p>'.$titlecolumn.'</p></div></div>';
                  
                  $count_all_leads++;
            }
            $fjfjfj = $count_sale_leads + $count_otkaz_leads;
            $count_work_leads = $count_all_leads - $fjfjfj;
      } else {
         $data_spisok_leads = '<p class="spisok_chet_p">У вас пока нет добавленных клиентов.</p>';
      }
      
      
      
      
      
      
   // Подготовленный SELECT-запрос с параметром
   $sql = "SELECT * FROM viplaty_partners WHERE partner_id = :partner_id AND date_time >= :first_day_of_month ORDER BY date_time DESC";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с ID = 1)
      $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
      $stmt->bindValue(':first_day_of_month', $firstDayOfMonth, PDO::PARAM_INT);
      // Выполняем запрос
      $stmt->execute();
      // Получаем все результаты
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Выводим результаты (список реквизитов клиента)
      if ($results) {
            $data_spisok_viplaty = '';
            foreach ($results as $row) {    
                  $data_spisok_viplaty = $data_spisok_viplaty.'<div class="elementor-element elementor-element-c4626ab e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="c4626ab" data-element_type="container" data-e-type="container"><div class="elementor-element elementor-element-6467453 elementor-widget elementor-widget-text-editor" data-id="6467453" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="partner_data_creat">Дата заявки — '.$row['date'].'</p><p class="partner_Title">№ заявки — '.$row['id'].'</p><p class="partner_money">сумма <span class="partner_payment">'.$row['summ'].'</span> руб</p><p class="partner_bank">'.$row['sposob_name'].'</p></div><div class="elementor-element elementor-element-70653a2 elementor-widget elementor-widget-text-editor" data-id="70653a2" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="partner_status_money">'.$row['status'].'</p><p class="partner_date_transact">'.$row['date_pay'].'</p></div></div>';
            }
      } else {
         $data_spisok_viplaty = 'У вас пока нет заявок и выплат.';
      }
      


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

      // Выводим результаты (список реквизитов клиента)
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
                  $data_spisok_chet=$data_spisok_chet.'<div class="elementor-element elementor-element-7fa57a5 e-con-full vibor_schet e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="7fa57a5" data-element_type="container" data-e-type="container" data-idschetpartner="'.$row['id'].'"><div class="elementor-element elementor-element-5624f58 elementor-view-default elementor-widget elementor-widget-icon vibor_rekvizit_chek" data-id="5624f58" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default"><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-checkmark-circle"></i></div></div></div><div class="elementor-element elementor-element-28c1a02 elementor-widget elementor-widget-text-editor" data-id="28c1a02" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p><span class="">'.$sposob_name.'</span> '.$row['bankName'].' (****'.$lastFourDigits.')</p></div><div class="elementor-element elementor-element-5001dd6 elementor-view-default elementor-widget elementor-widget-icon del_rekvizit" data-id="5001dd6" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default" data-idschetpartner="'.$row['id'].'"><div class="elementor-icon-wrapper"><div class="elementor-icon"><i aria-hidden="true" class="icon icon-trash1"></i></div></div></div></div>';
            }
      } else {
            $data_spisok_chet = $data_spisok_chet.'<p class="spisok_chet_p">У вас пока нет добавленных реквизитов для вывода.</p>';
      }
      echo json_encode(['success' => true, 'data_spisok_chet' => $data_spisok_chet, 'Balance' => $Balance, 'data_spisok_viplaty' => $data_spisok_viplaty, 'data_spisok_leads' => $data_spisok_leads, 'input_reg_partner' => $input_reg_partner, 'count_work_leads' => $count_work_leads, 'count_all_leads' => $count_all_leads, 'count_sale_leads' => $count_sale_leads]);

}





/*
// Пример использования
$range = getMonthRange(1772312400000); // Пример JavaScript-timestamp

echo "Начало: " . date('Y-m-d H:i:s', $range[0]) . "<br>";
echo "Конец: " . date('Y-m-d H:i:s', $range[1]) . "<br>";





list($start, $end) = getMonthRange('03.2026');

$sql = "
SELECT * 
FROM your_table
WHERE dateTime BETWEEN :start AND :end
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':end', $end, PDO::PARAM_INT);
$stmt->execute();
*/

function getMonthRange($jsTimestamp) {
      // Преобразуем JavaScript-timestamp в PHP-timestamp (делим на 1000)
      $start = intval($jsTimestamp / 1000);
      
      // Конец месяца (последний день)
      $end = strtotime("-1 second", strtotime("+1 month", $start));
      
      return [$start, $end];
}

if($data['work']==='calendar'){
   $calendarDate = $data['calendarDate'];
   
   list($start, $end) = getMonthRange($calendarDate);
   echo json_encode(['success' => true, 'start' => $start, 'end' => $end]);
}


if($data['work']==='load_page_calendar'){
   

   $calendarDate = $data['calendarDate'];
   
   list($start, $end) = getMonthRange($calendarDate);
   
   $count_all_leads = 0;
   $count_sale_leads = 0;
   $count_work_leads = 0;
   $count_otkaz_leads = 0; 
      
      
      // Подготовленный SELECT-запрос с параметром
   $sql = "SELECT * FROM leads WHERE partner_id = :partner_id AND dateTime BETWEEN :start AND :end ORDER BY dateTime DESC";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с ID = 1)
      $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
      $stmt->bindValue(':start', $start, PDO::PARAM_INT);
      $stmt->bindValue(':end', $end, PDO::PARAM_INT);
      // Выполняем запрос
      $stmt->execute();
      // Получаем все результаты
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Выводим результаты (список реквизитов клиента)
      if ($results) {
            $data_spisok_leads = '';
            foreach ($results as $row) {  
                  $id_task = $row['id_task_CRM'];
                  // узнаем название сделки и ид этапа
                  $res = apiCRM ('task',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  $titletask = $res['title'];
                  $id_column = $res['columnId'];
                  if (isset($res['deal']) && isset($res['deal']['dealAmount'])) {
                        $summ_lead = $res['deal']['dealAmount'];
                  } else {
                        $summ_lead = 0; // Или другое значение по умолчанию
                  }
                  //$summ_lead = $res['deal']['dealAmount'];
                  $summ_partner = $summ_lead*0.4;
                  
                  if($id_column === 'b1a220e1-f285-4759-8806-d191dd014113'){//Успешные
                     $count_sale_leads++;
                  }
                  if($id_column === '0c900769-b9bf-4e5c-a051-1d04a493d0b8'){//Отказ
                     $count_otkaz_leads++;
                  }
                  
                  // узнаем название этапа и ид воронки
                  $res1 = apiCRM ('column',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  $titlecolumn = $res1['title'];
                  $id_board = $res1['boardId'];
                  
                  // узнаем название воронки
                  //$res2 = apiCRM ('board',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
                  //$titleboard = $res2['title'];
                  
                  $data_spisok_leads = $data_spisok_leads.'<div class="elementor-element elementor-element-e180fbe e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="e180fbe" data-element_type="container" data-e-type="container"><div class="elementor-element elementor-element-353ea56 elementor-widget elementor-widget-text-editor" data-id="353ea56" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="lead_data_creat">'.$row['date'].'</p><!--p class="lead_Offer">'.$titleboard.'</p--><p class="lead_Title">'.$titletask.'</p><p class="lead_money"><span class="lead_summ">'.$summ_lead.'</span> руб. вознаграждение <span class="lead_payment">'.$summ_partner.'</span> руб</p></div><div class="elementor-element elementor-element-f887ef0 elementor-widget elementor-widget-text-editor" data-id="f887ef0" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p>'.$titlecolumn.'</p></div></div>';
                  
                  $count_all_leads++;
            }
            $fjfjfj = $count_sale_leads + $count_otkaz_leads;
            $count_work_leads = $count_all_leads - $fjfjfj;
      } else {
         $data_spisok_leads = '<p class="spisok_chet_p">У вас пока нет добавленных клиентов.</p>';
      }
      
      
      
      
      
      
   // Подготовленный SELECT-запрос с параметром
   $sql = "SELECT * FROM viplaty_partners WHERE partner_id = :partner_id AND date_time BETWEEN :start AND :end ORDER BY date_time DESC";
      // Подготавливаем запрос
      $stmt = $pdo->prepare($sql);
      // Привязываем параметр (партнер с ID = 1)
      $stmt->bindValue(':partner_id', $partnerId, PDO::PARAM_INT);
      $stmt->bindValue(':start', $start, PDO::PARAM_INT);
      $stmt->bindValue(':end', $end, PDO::PARAM_INT);
      // Выполняем запрос
      $stmt->execute();
      // Получаем все результаты
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Выводим результаты (список реквизитов клиента)
      if ($results) {
            $data_spisok_viplaty = '';
            foreach ($results as $row) {    
                  $data_spisok_viplaty = $data_spisok_viplaty.'<div class="elementor-element elementor-element-c4626ab e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no wpr-equal-height-no e-con e-child" data-id="c4626ab" data-element_type="container" data-e-type="container"><div class="elementor-element elementor-element-6467453 elementor-widget elementor-widget-text-editor" data-id="6467453" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="partner_data_creat">Дата заявки — '.$row['date'].'</p><p class="partner_Title">№ заявки — '.$row['id'].'</p><p class="partner_money">сумма <span class="partner_payment">'.$row['summ'].'</span> руб</p><p class="partner_bank">'.$row['sposob_name'].'</p></div><div class="elementor-element elementor-element-70653a2 elementor-widget elementor-widget-text-editor" data-id="70653a2" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default"><p class="partner_status_money">'.$row['status'].'</p><p class="partner_date_transact">'.$row['date_pay'].'</p></div></div>';
            }
      } else {
         $data_spisok_viplaty = '<p class="spisok_chet_p">У вас пока нет заявок и выплат.</p>';
      }
      


    
      echo json_encode(['success' => true, 'data_spisok_viplaty' => $data_spisok_viplaty, 'data_spisok_leads' => $data_spisok_leads, 'count_work_leads' => $count_work_leads, 'count_all_leads' => $count_all_leads, 'count_sale_leads' => $count_sale_leads]);


}














