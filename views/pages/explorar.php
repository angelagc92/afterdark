<?php
$titulo       = 'Explorar | Afterdark';
$paginaActual = 'explorar';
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
                    Explora la biblioteca
                </h1>

                <p class="font-sans text-sm text-lila sm:text-base">
                    Descubre todos los libros de Afterdark.
                </p>
            </div>

        </section>



        <!-- CATÁLOGO -->
        <section id="libros" class="mt-6 px-6 sm:px-10 lg:px-14">

            <!-- TÍTULO + BOTÓN AÑADIR -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl text-luna sm:text-2xl">
                    Todos los libros
                </h2>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="post" action="index.php?page=explorar" class="flex items-center gap-2">
                        <label for="orderBy" class="font-sans text-xs text-luna/70 sm:text-sm">Ordenar</label>
                        <select id="orderBy" name="orderBy" onchange="this.form.submit()"
                            class="rounded-full border border-lila/20 bg-violeta/35 px-3 py-1.5 font-sans text-xs text-luna outline-none transition-colors hover:border-lila/40 focus:border-lila/60 sm:text-sm">
                            <option value="date-desc" <?= $orderBy === 'date-desc' ? 'selected' : '' ?>>Fecha ↓</option>
                            <option value="date-asc" <?= $orderBy === 'date-asc' ? 'selected' : '' ?>>Fecha ↑</option>
                            <option value="title-asc" <?= $orderBy === 'title-asc' ? 'selected' : '' ?>>Título A-Z
                            </option>
                            <option value="title-desc" <?= $orderBy === 'title-desc' ? 'selected' : '' ?>>Título Z-A
                            </option>
                        </select>
                    </form>

                    <?php if ($currentUserId !== 0): ?>
                    <a href="index.php?page=anadir-libro"
                        class="inline-flex h-9 items-center rounded-full bg-lila px-4 font-sans text-sm font-semibold text-noche transition-colors hover:bg-luna">Añadir libro</a>
                    <?php endif; ?>
                </div>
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

            <!-- PAGINACIÓN -->
            <?php require __DIR__ . '/../partials/pagination.php'; ?>


        </section>

    </main>

    <!-- FOOTER -->
    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>