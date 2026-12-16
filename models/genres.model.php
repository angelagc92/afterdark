<?php
require_once ROOT_PATH . '/config/database.php';

// TODO: Ampliar el sistema de géneros para permitir que un libro
// tenga varios géneros mediante una relación N:M.
// Recuperar la tabla intermedia book_genres y adaptar las consultas
// y el CRUD para gestionar múltiples géneros por libro.

// TODO: Implementar la gestión de géneros por parte del administrador.
// Permitir crear, editar y eliminar géneros desde el panel de administración.

// Todos los géneros disponibles para el formulario
function getAllGenres(): array
{
    $stmt = db()->prepare(
        'SELECT id, name, parent_id
         FROM genres
         ORDER BY name ASC'
    );
    $stmt->execute();

    return $stmt->fetchAll();
}

// Comprovar si existe un género con el id
function genreExistsById(int $genreId): bool
{
    $stmt = db()->prepare(
        'SELECT 1 FROM genres WHERE id = :id LIMIT 1'
    );
    $stmt->bindValue(':id', $genreId, PDO::PARAM_INT);
    $stmt->execute();

    return (bool) $stmt->fetchColumn();
}

