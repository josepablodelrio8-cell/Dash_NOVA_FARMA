<?php
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/utils/jwt.php';
require_once __DIR__ . '/middlewares/auth.php';

$c = $_GET['c'] ?? 'auth';
$a = $_GET['a'] ?? 'login';

$controladorNombre = ucfirst($c) . 'Controller';
$archivo = __DIR__ . "/controllers/{$controladorNombre}.php";

if (!file_exists($archivo)) {
    http_response_code(404);
    die('Página no encontrada: ' . htmlspecialchars($controladorNombre));
}

require_once $archivo;
$controlador = new $controladorNombre();

if (!method_exists($controlador, $a)) {
    http_response_code(404);
    die('Acción no encontrada: ' . htmlspecialchars($a));
}

$controlador->$a();
