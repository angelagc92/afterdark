<?php
require_once ROOT_PATH . '/config/database.php';

// ¿Existe ya un usuario con este email?
function userExistsByEmail(string $email): bool
{
    $stmt = db()->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);

    return (bool) $stmt->fetchColumn();
}

// ¿Existe ya un usuario con este nombre?
function userExistsByNickname(string $nickname): bool
{
    $stmt = db()->prepare('SELECT 1 FROM users WHERE nickname = :nickname LIMIT 1');
    $stmt->execute([':nickname' => $nickname]);

    return (bool) $stmt->fetchColumn();
}

// Devuelve el hash guardado para ese email, o null si no existe
function getUserHash(string $email): ?string
{
    $stmt = db()->prepare('SELECT password FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $hash = $stmt->fetchColumn();

    return $hash === false ? null : $hash;
}

// Inserta un usuario nuevo y devuelve su id
function insertNewUser(string $email, string $nickname, string $passwordHash): int
{
    $stmt = db()->prepare(
        'INSERT INTO users (email, nickname, password) VALUES (:email, :nickname, :password)'
    );
    $stmt->execute([
        ':email'    => $email,
        ':nickname' => $nickname,
        ':password' => $passwordHash,
    ]);

    return (int) db()->lastInsertId();
}

// Devuelve id, nickname y email del usuario, o null si no existe
function getUserByEmail(string $email): ?array
{
    $stmt = db()->prepare('SELECT id, nickname, email FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);

    return $stmt->fetch() ?: null;
}