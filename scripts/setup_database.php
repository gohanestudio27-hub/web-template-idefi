<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

require_once __DIR__ . '/../app/config/database.php';

$db = get_database();

$db->exec("
    CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY,

        admin_user TEXT NOT NULL UNIQUE
            CHECK (length(admin_user) BETWEEN 1 AND 35),

        password_hash TEXT NOT NULL,

        role TEXT NOT NULL DEFAULT 'admin'
            CHECK (role IN ('owner', 'admin')),

        is_active INTEGER NOT NULL DEFAULT 1
            CHECK (is_active IN (0, 1)),

        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

$db->exec("
    CREATE UNIQUE INDEX IF NOT EXISTS unique_owner
    ON admins(role)
    WHERE role = 'owner'
");

$password = getenv('IDEFI_ADMIN_PASSWORD');
$admin_user = getenv('IDEFI_ADMIN_USER');

if (
    $password === false ||
    strlen($password) < 15 ||
    strlen($password) > 72
) {
    fwrite(STDERR, "La contraseña debe tener entre 15 y 72 bytes.\n");
    exit(1);
}

if (
    $admin_user === false ||
    trim($admin_user) === '' ||
    mb_strlen(trim($admin_user), 'UTF-8') > 35
) {
    fwrite(STDERR, "El nombre de usuario debe tener entre 1 y 35 caracteres.\n");
    exit(1);
}

$admin_user = trim($admin_user);

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $db->prepare("
    INSERT INTO admins (admin_user, password_hash, role)
    VALUES (:admin_user, :password_hash, 'owner')
    ON CONFLICT(role) WHERE role = 'owner' DO NOTHING
");

$stmt->execute([
    'admin_user' => $admin_user,
    'password_hash' => $password_hash
]);

if ($stmt->rowCount() === 1) {
    echo "Administrador principal creado correctamente.\n";
} else {
    echo "Ya existe un administrador principal.\n";
}