<?php
require_once ROOT_PATH . '/models/books.model.php';

// Usuario en sesión
$currentUserId = getSessionUserId();

// En novedades se muestran los libros más recientes
$books = getLatestBooks(10);

require ROOT_PATH . '/views/pages/novedades.php';
