<!doctype html>
<html lang="es">

    <head>
        <!-- Metadatos -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?= $titulo ?></title>

        <?php if (!empty($errorCode)): ?>
        <!-- Solo en páginas de error: las rutas relativas se resuelven desde la raíz del proyecto -->
        <base href="<?= BASE_PATH ?>/">
        <?php endif; ?>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="public/assets/img/favicon.png">

        <!-- Tipografías -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Literata:wght@200;300;400;500;600&display=swap"
            rel="stylesheet">

        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">

        <!-- Tailwind -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Configuración Tailwind -->
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            noche: '#0F061E',
                            violeta: '#7151A9',
                            lila: '#DAC7FF',
                            luna: '#F4EFFA'
                        },
                        fontFamily: {
                            serif: ['Literata', 'Georgia', 'serif'],
                            sans: ['DM Sans', 'sans-serif']
                        }
                    }
                }
            }
        </script>

        <!-- Estilos propios -->
        <link rel="stylesheet" href="public/assets/css/style.css">

        <!-- Javascript -->
        <script src="public/assets/js/main.js" defer></script>
    </head>