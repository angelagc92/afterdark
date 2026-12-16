<?php
$titulo = 'Crea tu cuenta | Afterdark';
require_once __DIR__ . '/../layout/head.php';
?>


<body
    class="relative flex min-h-screen flex-col bg-noche bg-[url('public/assets/img/bg.webp')] bg-cover bg-center px-4 font-serif text-luna">

    <!-- Degradado -->
    <div class="absolute inset-0 bg-gradient-to-b from-noche/20 via-noche/40 via-70% to-noche"></div>

    <!-- Cabecera -->
    <header class="relative z-10 w-full shrink-0 pt-3 sm:pt-4">
        <a href="index.php" class="inline-block">
            <img src="public/assets/img/logo.png" alt="Afterdark" class="h-10 w-auto sm:h-12">
        </a>
    </header>

    <!-- Contenido principal -->
    <main class="relative z-10 flex min-h-0 w-full flex-1 items-center justify-center py-2">

        <!-- Tarjeta de registro -->
        <section
            class="my-auto w-full max-w-[340px] rounded-3xl border border-lila/15 bg-noche/65 px-6 py-5 shadow-2xl shadow-black/20 backdrop-blur-md sm:px-7 sm:py-6">

            <h1 class="mb-5 text-center text-xl text-luna sm:text-2xl">
                Crea tu cuenta
            </h1>

            <?php if (!empty($errors)): ?>
            <div role="alert"
                class="mb-4 rounded-xl border border-lila/30 bg-violeta/30 px-3 py-2 font-sans text-xs text-luna">
                <ul class="list-inside list-disc space-y-0.5">
                    <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>


            <form action="index.php?page=registro" method="post" class="flex flex-col">

                <!-- Nombre de usuario -->
                <label for="username" class="mb-1 text-xs text-luna sm:text-sm">
                    Nombre de usuario
                </label>

                <div class="mb-2.5 flex h-8 items-center gap-3 rounded-xl bg-violeta px-3">
                    <img src="public/assets/icons/user.svg" alt="" class="h-4 w-4 shrink-0">

                    <input id="username" name="username" type="text" placeholder="Elige un nombre de usuario"
                        autocomplete="nickname" value="<?= htmlspecialchars($nickname)?>" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">
                </div>

                <!-- Correo electrónico -->
                <label for="email" class="mb-1 text-xs text-luna sm:text-sm">
                    Correo electrónico
                </label>

                <div class="mb-2.5 flex h-8 items-center gap-3 rounded-xl bg-violeta px-3">
                    <img src="public/assets/icons/mail.svg" alt="" class="h-4 w-4 shrink-0">

                    <input id="email" name="email" type="email" placeholder="tucorreo@ejemplo.com"
                        autocomplete="username" value="<?= htmlspecialchars($email) ?>" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">
                </div>

                <!-- Contraseña -->
                <label for="password" class="mb-1 text-xs text-luna sm:text-sm">
                    Contraseña
                </label>

                <div class="mb-2.5 flex h-8 items-center gap-3 rounded-xl bg-violeta px-3">
                    <img src="public/assets/icons/lock.svg" alt="" class="h-4 w-4 shrink-0">

                    <input id="password" name="password" type="password" placeholder="Mínimo 8 caracteres"
                        autocomplete="new-password" minlength="8" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">

                    <button type="button" data-toggle-password="password" aria-label="Mostrar contraseña"
                        class="shrink-0">
                        <img src="public/assets/icons/eye.svg" alt="" class="h-4 w-4">
                    </button>
                </div>

                <!-- Confirmar contraseña -->
                <label for="confirm" class="mb-1 text-xs text-luna sm:text-sm">
                    Confirmar contraseña
                </label>

                <div class="flex h-8 items-center gap-3 rounded-xl bg-violeta px-3">
                    <img src="public/assets/icons/lock.svg" alt="" class="h-4 w-4 shrink-0">

                    <input id="confirm" name="confirm" type="password" placeholder="Repite tu contraseña"
                        autocomplete="new-password" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">

                    <button type="button" data-toggle-password="confirm" aria-label="Mostrar contraseña"
                        class="shrink-0">
                        <img src="public/assets/icons/eye.svg" alt="" class="h-4 w-4">
                    </button>
                </div>

                <!-- Crear cuenta -->
                <button type="submit" class="mt-4 h-9 rounded-full bg-lila px-4 text-sm text-noche hover:bg-luna">
                    Crear cuenta
                </button>

            </form>

            <!-- Enlace al login -->
            <p class="mt-4 text-center text-xs text-luna sm:text-sm">
                ¿Ya tienes cuenta?
                <a href="index.php?page=login" class="font-semibold hover:underline">
                    Iniciar sesión
                </a>
            </p>

        </section>
    </main>
</body>

</html>