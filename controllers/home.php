<?php
require_once ROOT_PATH . '/models/books.model.php';

// Usuario en sesión
$currentUserId = getSessionUserId();

// En inicio se muestran los 5 libros más recientes
$books = getLatestBooks(5);

require ROOT_PATH . '/views/pages/home.php';
