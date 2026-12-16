<?php
define('ROOT_PATH', dirname(__DIR__));

// Carga el .env (o la plantilla si no existe)
require_once __DIR__ . '/env.php';
loadEnv(is_file(__DIR__ . '/.env') ? __DIR__ . '/.env' : __DIR__ . '/.env.example');

// BASE_PATH: el del .env o, si está vacío, se deduce de la URL
$base = env('BASE_PATH');

if ($base === null || $base === '') {
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
}

$base = trim($base, '/');
define('BASE_PATH', $base === '' ? '' : '/' . $base);