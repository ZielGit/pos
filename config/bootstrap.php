<?php

/**
 * Arranque común de la aplicación.
 * Carga el autoload de Composer, las variables de .env y los ajustes globales.
 * Es seguro incluirlo varias veces: solo se ejecuta la primera.
 */

if (defined('BASE_PATH')) {
    return;
}

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';

try {
    $dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
    $dotenv->load();
} catch (Dotenv\Exception\InvalidPathException $e) {
    http_response_code(500);
    exit('Falta el archivo .env: copia .env.example a .env y ajusta los valores.');
}

$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER'])->notEmpty();
$dotenv->required('DB_PASS');
$dotenv->ifPresent(['APP_DEBUG', 'DEBUGBAR_ENABLED'])->isBoolean();
$dotenv->ifPresent('DB_PORT')->isInteger();

/**
 * Lee una variable de entorno. Convierte "true"/"false"/"null"/"" a su tipo PHP.
 */
function env($key, $default = null)
{
    if (!array_key_exists($key, $_ENV)) {
        return $default;
    }

    $value = $_ENV[$key];

    switch (strtolower($value)) {
        case 'true':
            return true;
        case 'false':
            return false;
        case 'null':
        case '':
            return $default;
    }

    return $value;
}

// Zona horaria única para toda la aplicación
date_default_timezone_set(env('APP_TIMEZONE', 'America/Lima'));

// Mostrar errores solo en modo debug
ini_set('display_errors', env('APP_DEBUG', false) ? '1' : '0');
error_reporting(E_ALL);
