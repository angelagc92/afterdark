<?php
$titulo       = 'Afterdark | Inicio';   
$paginaActual = 'inicio';              
require_once __DIR__ . '/../layout/head.php';
?>


<body class="min-h-screen flex flex-col bg-noche font-serif text-luna">

    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="main" class="flex-1">

        <!-- HERO -->
        <section
            class="relative flex h-64 items-center justify-center overflow-hidden bg-cover bg-center px-4 sm:h-72 md:h-80"
            style="background-image: url('public/assets/img/hero.webp');">

            <!-- Degradado -->
            <div class="absolute inset-0 bg-gradient-to-b from-noche/20 via-noche/40 via-70% to-noche"></div>

            <!-- CONTENIDO -->
            <div class="relative z-10 flex w-full flex-col items-start gap-3 px-8 text-left sm:px-14 md:px-20">

                <p class="font-sans text-xs font-semibold uppercase tracking-[0.2em] text-lila">
                    Bienvenida a Afterdark
                </p>

                <h1 class="text-glow text-2xl leading-tight text-lila sm:text-3xl md:text-4xl">
                    Historias para perderse después del anochecer
                </h1>

                <p class="max-w-lg font-sans text-sm leading-relaxed text-lila sm:text-base">
                    Un rincón para descubrir libros, explorar nuevos mundos y encontrar tu próxima lectura.
                </p>


            </div>

        </section>


        <!-- NUESTRA BIBLIOTECA -->
        <section class="px-5 py-8 sm:px-8 md:px-12">

            <!-- TÍTULO Y ENLACE -->
            <div class="mb-5 flex items-center justify-between">

                <h2 class="text-xl text-luna sm:text-2xl">
                    Nuestra biblioteca
                </h2>

                <a href="index.php?page=explorar"
                    class="font-sans text-xs text-lila transition-colors hover:text-luna sm:text-sm">
                    Ver todos →
                </a>

            </div>


            <!-- TARJETAS DE LIBROS -->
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



        <!-- SOBRE AFTERDARK -->
        <section id="sobre-afterdark" class="px-5 pb-8 sm:px-8 md:px-12">

            <div
                class="grid items-center gap-4 overflow-hidden rounded-2xl border border-violeta/40 bg-gradient-to-r from-violeta/15 via-noche to-violeta/10 px-5 py-6 sm:px-8 md:grid-cols-[0.9fr_1.1fr] md:gap-8 md:py-4">

                <!-- ILUSTRACIÓN -->
                <div class="flex items-center justify-center">
                    <img src="public/assets/img/about-book.png" alt=""
                        class="w-full max-w-[400px] object-contain md:max-w-[500px]">
                </div>

                <!-- TEXTO -->
                <div class="flex flex-col justify-center text-center md:text-left">

                    <h2 class="text-glow text-xl md:text-2xl text-luna">
                        ¿Qué es Afterdark?
                    </h2>

                    <p
                        class="mx-auto mt-4 w-full max-w-md font-sans text-sm leading-relaxed text-luna/65 md:mx-0 md:mt-5 md:text-base">
                        Una biblioteca digital para amantes de la lectura,
                        donde conviven la fantasía, el terror, los clásicos
                        y mucho más.
                    </p>

                </div>

            </div>

        </section>


    </main>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>