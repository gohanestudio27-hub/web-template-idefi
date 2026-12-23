<?php

function get_database(): PDO
{
    $path = __DIR__ . '/../../storage/auth.sqlite';

    return new PDO(
        'sqlite:' . $path,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}