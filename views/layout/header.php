        <!-- SALTAR AL MAIN -->
        <a href="#main" class="skip-link">
            Saltar al contenido principal
        </a>

        <!-- CABECERA -->
<header class="flex flex-wrap items-center gap-x-3 gap-y-2 bg-noche/80 px-4 py-3 sm:gap-x-6 sm:px-6 border-b border-violeta/30">
            <!-- LOGO -->
            <a href="index.php" class="shrink-0">
                <img src="public/assets/img/logo.png" alt="Afterdark" class="h-10 w-auto sm:h-12">
            </a>

            <!-- NAVEGACIÓN -->
            <nav aria-label="Navegación principal"
                class="order-last flex w-full justify-between px-6 pt-3 text-base text-luna/90 sm:order-none sm:ml-4 sm:w-auto sm:justify-start sm:gap-5 sm:px-0 sm:pt-0">

                <?php if ($paginaActual === 'inicio'): ?>
                <span class="text-lila" aria-current="page">Inicio</span>
                <?php else: ?>
                <a href="index.php" class="transition-colors hover:text-lila">Inicio</a>
                <?php endif; ?>

                <?php if ($paginaActual === 'explorar'): ?>
                <span class="text-lila" aria-current="page">Explorar</span>
                <?php else: ?>
                <a href="index.php?page=explorar" class="transition-colors hover:text-lila">Explorar</a>
                <?php endif; ?>

                <?php if ($paginaActual === 'novedades'): ?>
                <span class="text-lila" aria-current="page">Novedades</span>
                <?php else: ?>
                <a href="index.php?page=novedades" class="transition-colors hover:text-lila">Novedades</a>
                <?php endif; ?>

            </nav>

            <!-- BUSCADOR -->
            <form id="search-form"
                class="ml-auto flex w-32 items-center gap-2 rounded-full border border-lila/20 bg-violeta/35 px-3 py-1.5 shadow-inner shadow-lila/5 backdrop-blur-md transition-all duration-300 hover:border-lila/40 hover:bg-violeta/50 focus-within:border-lila/50 focus-within:bg-violeta/55 sm:w-48">

                <img src="public/assets/icons/search.svg" alt=""
                    class="h-4 w-4 shrink-0 opacity-80 transition-opacity duration-300 group-focus-within:opacity-100">

                <input type="search" id="search" name="search" placeholder="Buscar libros, autores..."
                    aria-label="Buscar libros"
                    class="w-full min-w-0 bg-transparent font-sans text-xs text-luna outline-none placeholder:text-luna/60">

            </form>

            <!-- FAVORITOS Y PERFIL -->
            <div class="flex items-center gap-1">

                <!-- FAVORITOS -->
                <a href="#favoritos" aria-label="Favoritos"
                    class="group flex items-center justify-center rounded-full p-2 transition-all duration-300 hover:bg-violeta/25 hover:shadow-[0_0_12px_rgba(218,199,255,0.12)]">

                    <img src="public/assets/icons/book-heart.svg" alt=""
                        class="h-7 w-7 opacity-90 transition-all duration-300 group-hover:scale-110 group-hover:opacity-100">
                </a>

                <!-- PERFIL -->
                <!-- TODO: Cuando se implemente el panel de usuario,
                sustituir el logout directo por un acceso al perfil
                y trasladar la opción de cerrar sesión al panel. -->
                <?php if (getSessionUserId() !== 0): ?>
                <!-- Con sesión iniciada, el enlace cierra la sesión provisionalmente -->
                <form action="index.php?page=logout" method="post">
                    <button type="submit" aria-label="Cerrar sesión de <?= htmlspecialchars($_SESSION['nickname']) ?>"
                        title="Cerrar sesión" class="group flex items-center justify-center rounded-full p-2 transition-all duration-300
                        hover:bg-violeta/25 hover:shadow-[0_0_12px_rgba(218,199,255,0.12)]">

                        <img src="public/assets/icons/circle-user-round.svg" alt=""
                            class="h-7 w-7 opacity-90 transition-all duration-300 group-hover:scale-110 group-hover:opacity-100">
                    </button>
                </form>

                <?php else: ?>
                <!-- Sin sesión iniciada, el enlace lleva a la página de login -->
                <a href="index.php?page=login" aria-label="Iniciar sesión" title="Iniciar sesión"
                    class="group flex items-center justify-center rounded-full p-2 transition-all duration-300 hover:bg-violeta/25 hover:shadow-[0_0_12px_rgba(218,199,255,0.12)]">

                    <img src="public/assets/icons/circle-user-round.svg" alt=""
                        class="h-7 w-7 opacity-90 transition-all duration-300 group-hover:scale-110 group-hover:opacity-100">
                </a>
                <?php endif; ?>

            </div>

        </header>