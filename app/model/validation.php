<?php
  
header('Content-Type: application/json; charset=utf-8');

$get_store_json = 'store.json';

if(file_exists($get_store_json)){

$content_store_json = file_get_contents($get_store_json);

$array_store_json = json_decode($content_store_json, true);

if(isset($array_store_json['description'])) {

$description = ['description' => $array_store_json['description']];
} else {
    $description = ['error_description' => 'key of description is not found'];
}

echo json_encode($description);

} else {
      http_response_code(404);
    echo json_encode(['error' => 'file not found']);
}




?>