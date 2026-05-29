<?php

//ID компании 31089065-ee99-44e6-b894-da2006046690 
//key":"jZHRoSBQimQXyyL6HeRXUd1XDIx1KEPV3RgQQKwTHgVNf8ymSXoZ5H8mzhxXy1at"


//{"title":"Продажи","projectId":"512d42f9-ccbb-42a1-8a36-393de36b34dc","stickers":{"assignee":true,"custom":{"00000000-783c-46c9-b1b9-c828973c7dd5":true,"83fad3be-12be-4cbe-8a26-1e09450aa33f":true}},"id":"000b348a-8e71-4751-8de1-ba4bb1c217b7","deleted":null}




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



$id_task = '6f9ef858-3a46-410c-a707-428abec39321';//'bf404306-bd83-4c23-8274-c67fd87e14de'; 
$id_lead = 'd165a3d6-9ac6-461e-a497-3e4a85f6289d';
$id_company = 'e60cf600-170b-47e7-8a00-5a9d0acfed82';//ab6d93a6-7c2e-41cc-b0b1-883f26af2b03






$taskData = [
  'projectId' => '512d42f9-ccbb-42a1-8a36-393de36b34dc',
  'title' => 'New Company',
  'fields' => [
    'inn' => '',//Должность
    'website' => '',
    'phone' => '89998884443',
    'email' => 'test2@test.ru',
    'address' => ''
    ]
  ];
/**/
$resCompany = apiCRM ('new_company',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
if (isset($resCompany['id'])) {
    $id_company_CRM = $resCompany['id'];
    print_r($resCompany);
}
/*
$taskData = [
  'projectId' => '512d42f9-ccbb-42a1-8a36-393de36b34dc',
  'title' => 'New Lead1',
  'fields' => [
    'position' => '',//Должность
    'additionalPhone' => '',
    'phone' => '89998884443',
    'email' => 'test2@test.ru',
    'address' => '',
    'organizations' => ['e60cf600-170b-47e7-8a00-5a9d0acfed82']
    ]
  ];
*/
/*
$taskData = [
  'title' => 'New Task4',
  'columnId' => 'c14cf701-a49e-4e01-8fb0-6ab693d1f031',
  'assigned' => ['b09df45a-249c-4baa-a0cf-67d898619dc0'],
  //'stickers' => [
    //'00000000-783c-46c9-b1b9-c828973c7dd5' => '500',
    //'a6350498-b5f2-4109-ab21-18c1426241a8' => '31cb4809f552'//если стикер партнер
  //  ],
  'deal' => [
    'dealAmount' => 0,
    'customFields' => (object) [
      '0c30f650-0930-4f8e-9308-c756756d4184' => 'Источник сделки например партнер',
      '70661da5-2cc5-4ef2-acad-bdedb50d67d8' => 'us_1246676' //partner_id
      ],
    'organizationId' => 'e60cf600-170b-47e7-8a00-5a9d0acfed82',
    'contactPersonIds' => ['d165a3d6-9ac6-461e-a497-3e4a85f6289d']
    ]
  ];
//57bc80c7-2541-468a-be0f-dbd9b3465901
//bf404306-bd83-4c23-8274-c67fd87e14de
*/

//apiCRM ('chats',$id_task,$id_board,$id_lead,$id_company,$taskData);
//$id_company_CRM = $res['id'];
//print_r($res);
//echo '<br><br>';





/*
$res = apiCRM ('task',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);
$titletask = $res['title'];
$id_column = $res['columnId'];
echo $titletask.' '.$id_column;
echo '<br><br>';
print_r($res);
echo '<br><br>';

$res1 = apiCRM ('column',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);

$titlecolumn = $res1['title'];
$id_board = $res1['boardId'];
echo $titlecolumn;
echo '<br><br>';

$res2 = apiCRM ('board',$id_task,$id_board,$id_lead,$id_company,$taskData,$id_column);

$titleboard = $res2['title'];
echo $titleboard;
*/





//echo '<br>';
//echo $res['fields']['phone'];

//1a07f5d4-8d34-4c53-9c3d-a01479e545db





/*
//Список досок id
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://yougile.com/api-v2/boards",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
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
  echo $response;
}
*/





/*
//Список колонок
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://yougile.com/api-v2/columns?boardId=000b348a-8e71-4751-8de1-ba4bb1c217b7",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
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
  echo $response;
}

*/





/*
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://yougile.com/api-v2/tasks/6f9ef858-3a46-410c-a707-428abec39321",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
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
  echo $response;
}
*/


















