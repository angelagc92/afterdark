<?php
require_once ROOT_PATH . '/models/books.model.php';

// Usuario en sesión
$currentUserId = getSessionUserId();

// --- Preferencia de ordenación ---
$orderByOptions = ['date-desc', 'date-asc', 'title-asc', 'title-desc'];
$defaultOrderBy = 'date-desc';

if (isset($_POST['orderBy']) && in_array($_POST['orderBy'], $orderByOptions, true)) {
    $orderBy = $_POST['orderBy'];
    setcookie('orderBy', $orderBy, [
        'expires'  => 2147483647,
        'path'     => '/',
        'samesite' => 'Lax',
        'httponly' => true,
    ]);
} elseif (isset($_COOKIE['orderBy']) && in_array($_COOKIE['orderBy'], $orderByOptions, true)) {
    $orderBy = $_COOKIE['orderBy'];
} else {
    $orderBy = $defaultOrderBy;
}

// --- Preferencia de libros por página ---
$perPageOptions = [5, 10, 15, 20];
$defaultPerPage = 10; // mantengo tu defecto actual; el del ejemplo era 5

$requestedPerPage = isset($_POST['postsPerPage']) ? (int) $_POST['postsPerPage'] : null;

if ($requestedPerPage !== null && in_array($requestedPerPage, $perPageOptions, true)) {
    $perPage = $requestedPerPage;
    setcookie('postsPerPage', (string) $perPage, [
        'expires'  => 2147483647,
        'path'     => '/',
        'samesite' => 'Lax',
        'httponly' => true,
    ]);
} elseif (isset($_COOKIE['postsPerPage']) && in_array((int) $_COOKIE['postsPerPage'], $perPageOptions, true)) {
    $perPage = (int) $_COOKIE['postsPerPage'];
} else {
    $perPage = $defaultPerPage;
}

// Tras guardar las preferencias en cookies, redirigir con GET.
// Así, al refrescar (F5/Ctrl+F5) la petición repetida es un GET
// y ya no aparece el aviso de reenvío de formulario.
if (isset($_POST['orderBy']) || isset($_POST['postsPerPage'])) {
    header('Location: index.php?page=explorar');
    exit;
}

// Página actual (por defecto 1)
$currentPage = max(1, (int) ($_GET['pagina'] ?? 1));

// Total de páginas según la selección y recorte si se pasa de la última
$totalBooks = countBooks();
$totalPages = max(1, (int) ceil($totalBooks / $perPage));
$currentPage = min($currentPage, $totalPages); 

// Selección de libros para la página actual
$offset = ($currentPage - 1) * $perPage;
$books = getPaginatedBooks($perPage, $offset, $orderBy);

$baseUrl = 'index.php?page=explorar';

require_once ROOT_PATH . '/views/pages/explorar.php';