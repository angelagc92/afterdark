<?php

function initSession(): void 
{  
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    // Rechaza ids de sesión que el servidor no ha creado, y no admite ids de sesión en la URL
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    // Nombre de la cookie de sesión
    session_name('AFTERDARKSESSID');

    // Parametros de la cookie de sesión
    session_set_cookie_params([
        'lifetime' => 0, // se borra al cerrar el navegador
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', // solo HTTPS
        'httponly' => true, // no accesible desde JavaScript
        'samesite' => 'Lax', // no se envia desde otras webs, salvo enlaces normales
    ]);

    session_start();

    // Caducidad por inactividad
    $idleSeconds = (int) env('SESSION_IDLE_MINUTES', '30') * 60;

    if (isset($_SESSION['last_activity'])
        && time() - $_SESSION['last_activity'] > $idleSeconds) {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    $_SESSION['last_activity'] = time();
}

// Id del usuario logueado, o 0 si es un visitante
function getSessionUserId(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

// Marca a un usuario como logueado
function startSessionByUserId(int $userId, string $nickname): void
{
    session_regenerate_id(true);

    $_SESSION['user_id']  = $userId;
    $_SESSION['nickname'] = $nickname;
}

// Cierra la sesión del usuario
function logout(): void
{
    // Borra todas las variables de sesión
    $_SESSION = [];

    // Borra la cookie de sesión
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'],
            $p['secure'], $p['httponly']
        );
    }

    // Destruye la sesión
    session_destroy();
}   