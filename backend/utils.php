<?php

declare(strict_types=1);

function json_response(array $payload, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    // Si vas a servir el HTML desde el mismo host (recomendado), no necesitas CORS.
    // Esto ayuda si abres el HTML desde otra ruta/puerto durante desarrollo.
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function handle_preflight(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        json_response(['ok' => true], 200);
    }
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function post_param(array $body, string $key): string {
    $value = $body[$key] ?? ($_POST[$key] ?? '');
    if (!is_string($value)) {
        return '';
    }
    return trim($value);
}
