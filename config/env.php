<?php
// Lee un archivo .env y guarda sus valores
function loadEnv(string $file): void
{
    if (!is_readable($file)) {
        return;
    }

    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        // Saltar comentarios (#) y líneas sin "="
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        envStore(trim($key), trim($value));
    }
}

// Almacén interno de valores
function envStore(?string $key = null, ?string $value = null): array
{
    static $store = [];

    if ($key !== null && $value !== null) {
        $store[$key] = $value;
    }

    return $store;
}

// Pide un valor: env('DB_HOST', 'localhost')
function env(string $key, ?string $default = null): ?string
{
    $store = envStore();

    return array_key_exists($key, $store) ? $store[$key] : $default;
}