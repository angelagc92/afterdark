<div class="mt-8 flex flex-col items-center gap-4 sm:flex-row sm:justify-between">

    <!-- SELECTOR DE LIBROS POR PÁGINA -->
    <form method="post" action="index.php?page=explorar" class="flex items-center gap-2 font-sans text-xs sm:text-sm">
        <label for="postsPerPage" class="text-luna/70">Libros por página</label>
        <select id="postsPerPage" name="postsPerPage" onchange="this.form.submit()"
            class="rounded-full border border-lila/20 bg-violeta/35 px-3 py-1.5 text-luna outline-none transition-colors hover:border-lila/40 focus:border-lila/60">
            <?php foreach ($perPageOptions as $perPageOption): ?>
            <option value="<?= $perPageOption ?>" <?= $perPageOption === $perPage ? 'selected' : '' ?>
                class="bg-noche/80 text-luna">
                <?= $perPageOption ?>
            </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($totalPages > 1): ?>

    <?php
        // Clases comunes para no repetirlas en cada enlace
        $paginationBaseClasses     = 'flex min-h-9 min-w-9 items-center justify-center rounded-full border px-3 font-sans text-sm transition-colors';
        $paginationLinkClasses     = $paginationBaseClasses . ' border-violeta/40 text-luna hover:border-lila/60 hover:bg-violeta/35';
        $paginationActiveClasses   = $paginationBaseClasses . ' border-lila bg-lila font-semibold text-noche';
        $paginationDisabledClasses = $paginationBaseClasses . ' cursor-not-allowed border-violeta/40 text-luna opacity-40';
        ?>

    <nav aria-label="Paginación de libros">
        <ul class="flex flex-wrap items-center gap-2">

            <!-- ANTERIOR -->
            <li>
                <?php if ($currentPage > 1): ?>
                <a class="<?= $paginationLinkClasses ?>"
                    href="<?= htmlspecialchars($baseUrl . '&pagina=' . ($currentPage - 1), ENT_QUOTES, 'UTF-8') ?>">
                    Anterior
                </a>
                <?php else: ?>
                <span class="<?= $paginationDisabledClasses ?>" aria-disabled="true">Anterior</span>
                <?php endif; ?>
            </li>

            <!-- NÚMEROS DE PÁGINA -->
            <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
            <li>
                <?php if ($pageNumber === $currentPage): ?>
                <span class="<?= $paginationActiveClasses ?>" aria-current="page"><?= $pageNumber ?></span>
                <?php else: ?>
                <a class="<?= $paginationLinkClasses ?>"
                    href="<?= htmlspecialchars($baseUrl . '&pagina=' . $pageNumber, ENT_QUOTES, 'UTF-8') ?>">
                    <?= $pageNumber ?>
                </a>
                <?php endif; ?>
            </li>
            <?php endfor; ?>

            <!-- SIGUIENTE -->
            <li>
                <?php if ($currentPage < $totalPages): ?>
                <a class="<?= $paginationLinkClasses ?>"
                    href="<?= htmlspecialchars($baseUrl . '&pagina=' . ($currentPage + 1), ENT_QUOTES, 'UTF-8') ?>">
                    Siguiente
                </a>
                <?php else: ?>
                <span class="<?= $paginationDisabledClasses ?>" aria-disabled="true">Siguiente</span>
                <?php endif; ?>
            </li>

        </ul>
    </nav>

    <?php endif; ?>

</div>