<?php
$titulo       = 'Novedades | Afterdark';
$paginaActual = 'novedades';
require_once __DIR__ . '/../layout/head.php';
?>

<body class="min-h-screen flex flex-col bg-noche font-serif text-luna">

    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="main" class="flex-1">


        <!-- HERO -->
        <section
            class="relative flex h-40 items-center justify-center overflow-hidden bg-cover bg-center px-4 sm:h-48 md:h-56"
            style="background-image: url('public/assets/img/hero.webp');">

            <!-- Degradado -->
            <div class="absolute inset-0 bg-gradient-to-b from-noche/20 via-noche/40 via-70% to-noche"></div>

            <!-- Contenido -->
            <div class="relative z-10 flex w-full flex-col items-start gap-3 px-8 text-left sm:px-14 md:px-20">
                <h1 class="text-glow text-2xl text-lila sm:text-3xl md:text-4xl">
                    Novedades literarias
                </h1>

                <p class="font-sans text-sm text-lila sm:text-base">
                    Descubre las últimas publicaciones.
                </p>
            </div>

        </section>


        <!-- ÚLTIMAS INCORPORACIONES -->
        <section id="libros" class="mt-6 px-6 sm:px-10 lg:px-14">

            <!-- TÍTULO -->
            <div class="mb-5">
                <h2 class="text-xl text-luna sm:text-2xl">
                    Riecén llegados
                </h2>
            </div>

            <!-- CUADRÍCULA DE LIBROS -->
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 sm:gap-6 md:grid-cols-4 lg:grid-cols-5 lg:gap-8">

                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $book): ?>
                        <?php require __DIR__ . '/../partials/book-card.php'; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="col-span-full font-sans text-sm text-luna/70">
                        Todavía no hay libros en la biblioteca.
                    </p>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>