<?php
require_once ROOT_PATH . '/models/users.model.php';

// Reglas de validación de los campos de registro

// $mustBeNew = true -> además comprueba que el email no esté ya registrado
function checkEmail(string $email, bool $mustBeNew = false): array
{
    if ($email === '') {
        return ['Escribe tu correo electrónico.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
        return ['El correo electrónico no es válido.'];
    }

    if ($mustBeNew && userExistsByEmail($email)) {
        return ['Ya existe una cuenta con ese correo.'];
    }

    return [];
}

// Comprueba que el nickname cumpla las reglas y que no esté ya en uso
function checkNickname(string $nickname): array
{
    $length = strlen($nickname);

    if ($nickname === '') {
        return ['Elige un nombre de usuario.'];
    }

    if ($length < 3 || $length > 20) {
        return ['El nombre de usuario debe tener entre 3 y 20 caracteres.'];
    }

    // Letras y números; "." y "_" solo entre medias, nunca al principio, al final ni repetidos
    if (!preg_match('/^[A-Za-z0-9]+(?:[._][A-Za-z0-9]+)*$/', $nickname)) {
        return ['Usa solo letras, números, "." y "_" (sin empezar ni terminar con ellos).'];
    }

    if (userExistsByNickname($nickname)) {
        return ['Ese nombre de usuario ya está en uso.'];
    }

    return [];
}

// Comprueba que las contraseñas coincidan y cumplan las reglas
function checkPasswords(string $password, string $confirm): array
{
    if ($password === '' || $confirm === '') {
        return ['Escribe y repite la contraseña.'];
    }

    if ($password !== $confirm) {
        return ['Las contraseñas no coinciden.'];
    }

    if (strlen($password) < 8 || strlen($password) > 30) {
        return ['La contraseña debe tener entre 8 y 30 caracteres.'];
    }

    if (!preg_match('/\d/', $password) || !preg_match('/[A-Za-z]/', $password)) {
        return ['La contraseña debe llevar al menos una letra y un número.'];
    }

    return [];
}


// Reglas de validación de los campos de login

// comprueba el formato del email y que la contraseña no esté vacía
function checkUserInput(string $email, string $password): array
{
    $errors = checkEmail($email);

    if ($password === '') {
        $errors[] = 'Escribe tu contraseña.';
    }

    return $errors;
}