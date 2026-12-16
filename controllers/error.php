<?php
$codes = [
    403 => ['Acceso denegado', 'No tienes permiso para ver esta página.'],
    404 => ['Página no encontrada', 'La página que buscas no existe o se ha movido.'],
    500 => ['Algo ha fallado', 'Ha ocurrido un error en el servidor. Inténtalo de nuevo más tarde.'],
];

// El código viene de ?code=... o de index.php (si ya lo ha definido)
$errorCode = (int) ($errorCode ?? $_GET['code'] ?? 404);

if (!isset($codes[$errorCode])) {
    $errorCode = 404;
}

http_response_code($errorCode);   // el navegador y los buscadores reciben el estado real
[$errorTitle, $errorText] = $codes[$errorCode];

require ROOT_PATH . '/views/pages/error.php';