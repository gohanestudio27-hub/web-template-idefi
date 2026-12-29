<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function login_response(
    int $code,
    bool $success,
    string $message
): never {

    http_response_code($code);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {

    require_once __DIR__ . '/../config/database.php';

    // Comprobar el método HTTP.

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        header('Allow: POST');

        login_response(
            405,
            false,
            'Método no permitido.'
        );
    }

    // Comprobar el token CSRF.

    $csrf_token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($csrf_token)
        || !isset($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $csrf_token)
    ) {
        login_response(
            403,
            false,
            'La solicitud ha expirado. Recarga la página.'
        );
    }

    // Obtener los datos del formulario.

    $admin_name = $_POST['admin_user_name'] ?? '';
    $admin_password = $_POST['password'] ?? '';

    // Comprobar los tipos de datos.

    if (
        !is_string($admin_name)
        || !is_string($admin_password)
    ) {
        login_response(
            400,
            false,
            'Datos de inicio de sesión inválidos.'
        );
    }

    $admin_name = trim($admin_name);

    // Validar los valores recibidos.

    if (
        $admin_name === ''
        || mb_strlen($admin_name, 'UTF-8') > 35
        || $admin_password === ''
        || strlen($admin_password) > 72
        || str_contains($admin_password, "\0")
    ) {
        login_response(
            400,
            false,
            'Datos de inicio de sesión inválidos.'
        );
    }

    // Establecer la conexión.

    $db = get_database();

    // Buscar al administrador.

    $stmt = $db->prepare("
        SELECT
            id,
            admin_user,
            password_hash,
            role,
            is_active
        FROM admins
        WHERE admin_user = :admin_user
        LIMIT 1
    ");

    $stmt->execute([
        'admin_user' => $admin_name
    ]);

    $admin = $stmt->fetch();

    // Hash ficticio para usuarios inexistentes.

    $dummy_hash =
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

    $password_is_valid = password_verify(
        $admin_password,
        $admin['password_hash'] ?? $dummy_hash
    );

    // Comprobar las credenciales y el estado de la cuenta.

    if (
        !$admin
        || !$password_is_valid
        || (int) $admin['is_active'] !== 1
    ) {
        login_response(
            401,
            false,
            'El nombre de administrador o la contraseña son incorrectos.'
        );
    }

    // Renovar el identificador de sesión.

    if (!session_regenerate_id(true)) {
        throw new RuntimeException(
            'No se pudo renovar la sesión.'
        );
    }

    // Guardar los datos de autenticación.

    $_SESSION['admin_is_log'] = true;
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_user'] = $admin['admin_user'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['last_activity'] = time();

    // Renovar el token CSRF.

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    login_response(
        200,
        true,
        'Inicio de sesión exitoso.'
    );

} catch (Throwable $error) {

    error_log(
        'Error interno de autenticación: ' . $error->getMessage()
    );

    login_response(
        500,
        false,
        'No se pudo procesar el inicio de sesión.'
    );
}