<?php
$titulo = 'Iniciar sesión | Afterdark';
require_once __DIR__ . '/../layout/head.php';
?>


<body
    class="relative flex min-h-screen flex-col bg-noche bg-[url('public/assets/img/bg.webp')] bg-cover bg-fixed bg-center px-4 font-serif text-luna">

    <!-- Degradado -->
    <div class="absolute inset-0 bg-gradient-to-b from-noche/20 via-noche/40 via-70% to-noche"></div>

    <!-- Cabecera -->
    <header class="relative z-10 w-full shrink-0 pt-3 sm:pt-4">

        <a href="index.php" class="inline-block">
            <img src="public/assets/img/logo.png" alt="Afterdark" class="h-10 w-auto sm:h-12">
        </a>

    </header>


    <!-- Contenido principal -->
    <main class="relative z-10 flex min-h-0 w-full flex-1 items-center justify-center py-3">

        <!-- Tarjeta de inició de sesión -->
        <section
            class="my-auto w-full max-w-[340px] rounded-3xl border border-lila/15 bg-noche/65 px-6 py-5 shadow-2xl shadow-black/20 backdrop-blur-md sm:px-7 sm:py-6">

            <h1 class="mb-5 text-center text-xl text-luna sm:text-2xl">
                Bienvenido de nuevo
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


            <form action="index.php?page=login" method="post" class="flex flex-col">

                <!-- Correo electrónico -->
                <label for="email" class="mb-1 text-xs text-luna sm:text-sm">
                    Correo electrónico
                </label>

                <div
                    class="mb-3 flex h-8 items-center gap-2.5 rounded-xl bg-violeta px-3 transition-all duration-300 focus-within:ring-1 focus-within:ring-lila/60">

                    <img src="public/assets/icons/mail.svg" alt="" class="h-4 w-4 shrink-0 opacity-90">

                    <input id="email" name="email" type="email" placeholder="tucorreo@ejemplo.com"
                        autocomplete="username" value="<?= htmlspecialchars($email) ?>" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">
                </div>


                <!-- Contraseña -->
                <label for="password" class="mb-1 text-xs text-luna sm:text-sm">
                    Contraseña
                </label>

                <div
                    class="flex h-8 items-center gap-2.5 rounded-xl bg-violeta px-3 transition-all duration-300 focus-within:ring-1 focus-within:ring-lila/60">

                    <img src="public/assets/icons/lock.svg" alt="" class="h-4 w-4 shrink-0 opacity-90">

                    <input id="password" name="password" type="password" placeholder="Tu contraseña"
                        autocomplete="current-password" required
                        class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60 sm:text-sm">

                    <button type="button" data-toggle-password="password" aria-label="Mostrar contraseña"
                        class="shrink-0 transition-opacity hover:opacity-70">

                        <img src="public/assets/icons/eye.svg" alt="" class="h-4 w-4">

                    </button>

                </div>


                <!-- Recuperación de contraseña -->
                <a href="#"
                    class="mb-3 mt-2 self-end font-sans text-[11px] text-luna/90 transition-colors hover:text-lila hover:underline sm:text-xs">
                    ¿Has olvidado tu contraseña?
                </a>


                <!-- Inició de sesión -->
                <button type="submit"
                    class="h-9 rounded-full bg-lila px-4 text-sm text-noche transition-all duration-300 hover:bg-luna">

                    Iniciar sesión

                </button>


                <!-- Acceso con Github -->
                <button type="button"
                    class="mt-2.5 flex h-9 items-center justify-center gap-2.5 rounded-full border border-luna/60 px-4 text-xs text-luna transition-all duration-300 hover:border-lila hover:bg-lila/10 sm:text-sm">

                    <img src="public/assets/icons/github-white-icon.svg" alt="" class="h-5 w-5 shrink-0">

                    <span>Continuar con Github</span>

                </button>

            </form>


            <!-- Enlace al registro -->
            <p class="mt-4 text-center font-sans text-[11px] leading-relaxed text-luna/90 sm:text-xs">

                ¿Todavía no tienes cuenta?

                <a href="index.php?page=registro"
                    class="font-semibold text-lila transition-colors hover:text-luna hover:underline">
                    Regístrate
                </a>

            </p>

        </section>

    </main>

</body>

</html>