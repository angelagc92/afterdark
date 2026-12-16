<?php
require_once ROOT_PATH . '/models/users.model.php';
require_once ROOT_PATH . '/controllers/input-common.php';

$errors   = [];
$nickname = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nickname = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm'] ?? '');

    $errors = array_merge(
        checkNickname($nickname),
        checkEmail($email, true),
        checkPasswords($password, $confirm)
    );

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        insertNewUser($email, $nickname, $hash);

        header('Location: index.php?page=login');
        exit;
    }
}

require ROOT_PATH . '/views/auth/registro.php';