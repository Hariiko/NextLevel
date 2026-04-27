<?php

declare(strict_types=1);

require __DIR__ . '/utils.php';
require __DIR__ . '/config.php';

handle_preflight();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido. Usa POST.'], 405);
}

$body = read_json_body();

$usernameOrEmail = post_param($body, 'usuario');
$password = post_param($body, 'contrasena');

if ($usernameOrEmail === '' || $password === '') {
    json_response(['ok' => false, 'error' => 'Usuario/correo y contraseña son obligatorios.'], 400);
}

try {
    $pdo = db();

    $stmt = $pdo->prepare('SELECT id, username, email, password_hash FROM users WHERE username = :ue OR email = :ue LIMIT 1');
    $stmt->execute([':ue' => $usernameOrEmail]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string)$user['password_hash'])) {
        json_response(['ok' => false, 'error' => 'Usuario o contraseña incorrectos.'], 401);
    }

    json_response([
        'ok' => true,
        'user' => [
            'id' => (int)$user['id'],
            'usuario' => (string)$user['username'],
            'correo' => (string)$user['email'],
        ],
    ]);
} catch (PDOException $e) {
    json_response(['ok' => false, 'error' => 'Error de base de datos.'], 500);
}
