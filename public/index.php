<?php

$action = $_GET['action'] ?? 'main-page';

switch($action){

    case 'main-page':
        require_once '../app/view/main-page.php';
        break;

    default:
        http_response_code(404);
        echo "page not found";
        break;
}

?>