<?php
define('JWT_SECRET', 'nova_salud_clave_secreta_2024_cambiar');
define('JWT_EXPIRY', 3600 * 8);
define('BASE_URL', 'http://localhost/nova_salud_mvc');
define('STOCK_ALERTA_DEFAULT', 10);

// Genera URL del sistema: url('auth','login') => index.php?c=auth&a=login
function url(string $c, string $a = 'index', array $extra = []): string {
    $params = array_merge(['c' => $c, 'a' => $a], $extra);
    return BASE_URL . '/index.php?' . http_build_query($params);
}

function redirect(string $c, string $a = 'index', array $extra = []): void {
    header('Location: ' . url($c, $a, $extra));
    exit;
}

function view(string $vista, array $datos = []): void {
    extract($datos);
    $archivo = __DIR__ . '/../views/' . $vista . '.php';
    if (!file_exists($archivo)) die('Vista no encontrada: ' . $vista);
    require_once $archivo;
}

function usuarioActual(): ?array {
    return $_SESSION['usuario'] ?? null;
}

function estaAutenticado(): bool {
    return isset($_SESSION['usuario']);
}

function requireAuth(): void {
    if (!estaAutenticado()) redirect('auth', 'login');
}

function requireRol(array $roles): void {
    requireAuth();
    $user = usuarioActual();
    if (!in_array($user['rol'], $roles)) redirect('dashboard', 'index');
}

function flash(string $tipo, string $mensaje): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
