<?php
  
header('Content-Type: application/json; charset=utf-8');

$get_json = file_get_contents("php://input");
$json_element = json_decode($get_json, true);

$element_to_edit = $json_element['data_edit'];

echo $element_to_edit;

?>