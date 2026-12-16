<?php
require_once ROOT_PATH . '/models/users.model.php';
require_once ROOT_PATH . '/controllers/input-common.php';

// Si ya hay un usuario logueado, redirige a home
if (getSessionUserId() !== 0) {
    header('Location: index.php');
    exit;
}

$errors = []; // Array de errores de validación
$email = '';   // Email introducido por el usuario (para rellenar el campo si hay errores)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // Datos del formulario, comprobación de errores de formato
    $errors = checkUserInput($email, $password);

    // Comprobar si el email existe y la contraseña coincide
    if (!$errors) {
        $hash = getUserHash($email);

        if ($hash === null || !password_verify($password, $hash)) {
            $errors[] = 'Correo o contraseña incorrectos.'; // El mensaje genérico evita dar pistas sobre qué dato es incorrecto
        }
    }

    // Si está todo correcto, iniciar sesión y redirigir a home
    if (!$errors) {
        $user = getUserByEmail($email);
        startSessionByUserId((int) $user['id'], $user['nickname']);

        header('Location: index.php');
        exit;
    }
}   

require ROOT_PATH . '/views/auth/login.php';

