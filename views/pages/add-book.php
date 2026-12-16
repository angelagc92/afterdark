<?php
$titulo       = 'Añadir libro | Afterdark';
$paginaActual = 'explorar';
require_once __DIR__ . '/../layout/head.php';
?>

<body class="min-h-screen flex flex-col bg-noche font-serif text-luna">

    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <main id="main" class="flex-1">
        <section class="px-5 py-8 sm:px-8 md:px-12">
            <div class="mx-auto w-full max-w-2xl">

                <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>"
                    class="mb-8 inline-flex items-center gap-2 font-serif text-base text-lila transition-colors hover:text-luna focus-visible:rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lila">
                    <span aria-hidden="true">←</span>
                    <?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>

                <h1 class="text-glow mb-6 text-2xl text-luna sm:text-3xl">
                    Añadir libro
                </h1>

                <?php require_once __DIR__ . '/../partials/book-form.php'; ?>

            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>