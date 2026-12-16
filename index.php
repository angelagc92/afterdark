<?php
require_once __DIR__ . '/config/config.php'; // Ruta absoluta a la raíz del proyecto
require_once __DIR__ . '/controllers/session.php'; // Funciones para manejar la sesión

// Arranca la sesión
initSession();

// Lista de páginas permitidas: nombre en la URL => archivo que se carga
// Las páginas públicas pasan primero por su controlador, que prepara los datos
// (p. ej. los libros) y después carga la vista correspondiente.
$routes = [
    'home'              => '/controllers/home.php',
    'explorar'          => '/controllers/explorar.php',
    'novedades'         => '/controllers/novedades.php',
    'login'             => '/controllers/login.php',
    'registro'          => '/controllers/signup.php',
    'logout'            => '/controllers/logout.php',
    'error'             => '/controllers/error.php',
    'libro'             => '/controllers/libro.php',
    'anadir-libro'      => '/controllers/add-book.php',
    'editar-libro'      => '/controllers/edit-book.php',
    'eliminar-libro'    => '/controllers/delete-book.php',
    'contacto'          => '/controllers/contacto.php',
];

// Qué página piden. Si no piden ninguna, "home".
$page = $_GET['page'] ?? 'home';

// Si no está en la lista, error 404
if (!is_string($page) || !isset($routes[$page])) {
    $errorCode = 404;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

require ROOT_PATH . $routes[$page];