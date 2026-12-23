<?php

define('STORE_PATH', __DIR__ . '/../storage/store.json');

$action = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');


session_start();


if ($action === '') {
    $action = 'main-page';
};

function get_json_data(): ?array {

    $content_json = file_get_contents(STORE_PATH);

    if ($content_json === false) {
        http_response_code(500);
        echo 'No se pudo cargar la información del negocio.';
        return null;
    }

    try {
        return json_decode($content_json, true, 512, JSON_THROW_ON_ERROR);

    } catch (JsonException $e) {
        http_response_code(500);
        echo 'El archivo de información del negocio tiene un formato inválido.';
        return null;
    }
}


switch ($action) {

    case 'main-page':

        $store = get_json_data();

        if ($store === null) {
            break;
        }

        require_once __DIR__ . '/../app/view/main-page.php';
        break;

    case 'admin':

        $is_admin_logged = $_SESSION['admin_is_log'] = false;

       if ($is_admin_logged !== true) {
           header('Location: /login');
          exit;
      }

       $store = get_json_data();

       if ($store === null) {
          break;
      }

       require_once __DIR__ . '/../app/view/admin-page.php';
       break;
       
    case 'edit_element':

        if ($is_admin_logged !== true) {
          http_response_code(401);
          header('Content-Type: application/json');
          echo json_encode([
            'success' => false,
            'message' => 'Sesión no válida.'
        ]);
        exit;
    }

         $store = get_json_data();

        if ($store === null) {
            break;
        }
        require_once __DIR__ . '/../app/control/edit_element.php';
        break;

    case 'login':
         require_once __DIR__ . '/../app/view/sesion-page.php';
         break;


    default:
        http_response_code(404);
        echo 'page not found';
        break;
}
