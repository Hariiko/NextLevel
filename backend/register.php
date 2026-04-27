<?php

declare(strict_types=1);

require __DIR__ . '/utils.php';
require __DIR__ . '/config.php';

handle_preflight();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido. Usa POST.'], 405);
}

$body = read_json_body();

$username = post_param($body, 'usuario');
$email = post_param($body, 'correo');
$password = post_param($body, 'contrasena');

if ($username === '' || $email === '' || $password === '') {
    json_response(['ok' => false, 'error' => 'Faltan campos obligatorios.'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'error' => 'Correo no válido.'], 400);
}

if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    json_response(['ok' => false, 'error' => 'El usuario debe tener entre 3 y 50 caracteres.'], 400);
}

if (mb_strlen($password) < 4) {
    json_response(['ok' => false, 'error' => 'La contraseña debe tener al menos 4 caracteres.'], 400);
}

try {
    $pdo = db();

    $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)');
    $stmt->execute([
        ':u' => $username,
        ':e' => $email,
        ':p' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    json_response(['ok' => true]);
} catch (PDOException $e) {
    // 1062 = duplicate key
    if ((int)($e->errorInfo[1] ?? 0) === 1062) {
        json_response(['ok' => false, 'error' => 'Usuario o correo ya existe.'], 409);
    }

    json_response(['ok' => false, 'error' => 'Error de base de datos.'], 500);
}
