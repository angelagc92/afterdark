<?php
$titulo       = $errorCode . ' | Afterdark';
$paginaActual = '';
require_once __DIR__ . '/../layout/head.php';
?>

<body
    class="relative flex min-h-screen flex-col bg-noche bg-[url('public/assets/img/bg-error.webp')] bg-cover bg-center bg-no-repeat bg-fixed px-4 font-serif text-luna">

    <div class="pointer-events-none absolute inset-0 bg-noche/40"></div>

    <main id="main" class="relative z-10 flex w-full flex-1 items-center justify-center py-8">

        <section class="flex w-full max-w-xl flex-col items-center gap-4 text-center">

            <p class="text-glow text-6xl text-lila sm:text-7xl">
                <?= htmlspecialchars((string) $errorCode) ?>
            </p>

            <h1 class="text-glow text-2xl text-lila sm:text-3xl">
                <?= htmlspecialchars($errorTitle) ?>
            </h1>

            <p class="font-sans text-sm leading-relaxed text-luna/80 sm:text-base">
                <?= htmlspecialchars($errorText) ?>
            </p>

            <a href="index.php"
                class="mt-4 rounded-full bg-lila px-6 py-2 font-sans text-sm text-noche transition-all duration-300 hover:bg-luna">
                Volver al inicio
            </a>

        </section>

    </main>

</body>

</html>