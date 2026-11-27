<?php
/* Funciones auxiliares para las vistas y controladores */

/** Escapa texto para imprimirlo en HTML (previene XSS). */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** URL absoluta dentro de la aplicación: url('doctores') */
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

/** URL de un recurso estático: asset('style.css') */
function asset(string $path): string {
    return BASE_URL . '/resources/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

/* ---- Mensajes flash (se muestran una sola vez) ---- */
function flash(string $type, string $message): void {
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function pullFlash(): array {
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/* ---- Protección CSRF para formularios POST ---- */
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfVerify(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/** Configuración de la portada/aplicación (config/app.php), cargada una sola vez. */
function appConfig(): array {
    static $config = null;
    if ($config === null) {
        $config = require ROOT_PATH . '/config/app.php';
    }
    return $config;
}
