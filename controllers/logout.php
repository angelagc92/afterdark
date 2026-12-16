<?php
// Solo se cierra la sesión si la petición es POST, para evitar que un enlace externo cierre la sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logout();

    header('Location: index.php');
    exit;
}