<?php
$titulo       = 'Contacto | Afterdark';
$paginaActual = 'contacto';
require_once __DIR__ . '/../layout/head.php';
?>

<?php
// TODO: Mejorar el diseño de la página de contacto.
// Revisar la composición del formulario e incorporar elementos visuales.
?>

<body class="min-h-screen flex flex-col bg-noche font-serif text-luna">

    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <main id="main" class="flex-1">
        <section class="px-5 py-8 sm:px-8 md:px-12">
            <div class="mx-auto w-full max-w-2xl">

                <h1 class="text-glow mb-3 text-2xl text-luna sm:text-3xl">
                    Contacto
                </h1>

                <p class="mb-6 font-sans text-sm leading-relaxed text-luna/70 sm:text-base">
                    Escríbenos cualquier duda o sugerencia sobre Afterdark.
                </p>

                <?php if (!empty($errors)): ?>
                    <div role="alert" class="mb-4 rounded-xl border border-lila/30 bg-violeta/30 px-3 py-2 font-sans text-xs text-luna">
                        <ul class="list-inside list-disc space-y-0.5">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($successMessage)): ?>
                    <p role="status" class="mb-4 rounded-xl border border-lila/40 bg-lila/20 px-3 py-2 font-sans text-xs text-luna sm:text-sm">
                        <?= htmlspecialchars($successMessage) ?>
                    </p>
                <?php endif; ?>

                <form action="index.php?page=contacto" method="post" class="flex flex-col gap-4">

                    <div>
                        <label for="name" class="mb-1 block text-xs text-luna sm:text-sm">
                            Nombre *
                        </label>
                        <input id="name" name="name" type="text" required maxlength="100"
                               value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                               class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm text-luna outline-none placeholder:text-luna/60 focus:border-lila/60">
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-xs text-luna sm:text-sm">
                            Correo electrónico *
                        </label>
                        <input id="email" name="email" type="email" required maxlength="255"
                               value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                               class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm text-luna outline-none placeholder:text-luna/60 focus:border-lila/60">
                    </div>

                    <div>
                        <label for="message" class="mb-1 block text-xs text-luna sm:text-sm">
                            Mensaje *
                        </label>
                        <textarea id="message" name="message" rows="6" required maxlength="5000"
                                  class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm leading-relaxed text-luna outline-none placeholder:text-luna/60 focus:border-lila/60"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <button type="submit"
                            class="mt-2 h-10 rounded-full bg-lila px-4 font-sans text-sm font-semibold text-noche transition-colors hover:bg-luna">
                        Enviar mensaje
                    </button>

                </form>

            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>