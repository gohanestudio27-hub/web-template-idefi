<?php

header('Content-Type: application/json; charset=utf-8');
function respond(int $status, bool $success, string $message): never {

    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Validate request method.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, false, 'Método no permitido.');
}

// Read the request body.

$new_content = file_get_contents('php://input');
$new_content_php = json_decode($new_content, true);

if (
    !isset($new_content_php['file'], $new_content_php['new_value']) ||
    !is_string($new_content_php['file']) ||
    !is_string($new_content_php['new_value']))
     {
    respond(400, false, 'Datos incompletos o inválidos.');
}

// Find the field in the JSON structure.
$route = explode('/', trim($new_content_php['file'], '/'));
$field = &$store;

foreach ($route as $key) {
    $key = str_replace(['~1', '~0'], ['/', '~'], $key);
    if (!is_array($field) || !array_key_exists($key, $field)) {
        respond(400, false, 'El campo solicitado no existe.');
    }

    $field = &$field[$key];

}

// Prevent replacing an entire array with text.
if (is_array($field)) {

    respond(400, false, 'No se puede modificar una estructura completa.');

}

// Update the selected field.
$field = $new_content_php['new_value'];

unset($field);

// Encode and save the JSON file.
$content = json_encode(
    $store,
    JSON_PRETTY_PRINT |
    JSON_UNESCAPED_UNICODE |
    JSON_UNESCAPED_SLASHES
);

if ($content === false) {
    respond(500, false, 'Error al codificar el JSON.');
}

if (file_put_contents(STORE_PATH, $content, LOCK_EX) === false) {
    respond(500, false, 'No se pudo guardar el archivo.');
}

respond(200, true, 'Cambio guardado correctamente.');