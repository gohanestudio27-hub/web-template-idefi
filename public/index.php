<?php

define('STORE_PATH', __DIR__ . '/../storage/store.json');

$action = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$is_https = isset($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $is_https,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$is_admin_logged = (
    ($_SESSION['admin_is_log'] ?? false) === true
    && isset($_SESSION['admin_id'])
);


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

      if (!$is_admin_logged) {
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

      if (!$is_admin_logged) {

        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');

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

      if ($is_admin_logged) {
         header('Location: /admin');
         exit;
     }

      require_once __DIR__ . '/../app/view/sesion-page.php';
       break;

    case 'login_system':

      require_once __DIR__ . '/../app/control/login_system.php';
      exit;

    default:
        http_response_code(404);
        echo 'page not found';
        break;
}
