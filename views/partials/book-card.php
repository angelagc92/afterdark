<?php
// Tarjeta de un libro. Espera que exista $book.
$coverImage = trim((string) ($book['cover_image'] ?? ''));

$coverSrc = $coverImage !== ''
    ? 'public/' . ltrim($coverImage, '/')
    : 'public/assets/img/book-placeholder.webp';
$currentUserId = $currentUserId ?? 0;
$canEditBook = $currentUserId !== 0
    && (int) ($book['user_id'] ?? 0) === $currentUserId;
?>

<article
    class="group relative aspect-[3/4] overflow-hidden rounded-xl border border-violeta/40 bg-noche shadow-[0_0_12px_rgba(139,92,246,0.12)] transition-all duration-300 hover:-translate-y-1 hover:border-lila/80 hover:shadow-[0_0_22px_rgba(167,139,250,0.3)]">

    <a href="index.php?page=libro&id=<?= (int) $book['id'] ?>" class="block h-full w-full">

        <img src="<?= htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8') ?>"
            alt="Portada de <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>"
            class="absolute inset-0 h-full w-full object-cover" loading="lazy">

        <div
            class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-noche via-noche/90 via-50% to-transparent px-3 pb-3 pt-16 sm:px-4 sm:pb-4">

            <h3 class="line-clamp-2 font-serif text-sm leading-tight text-luna sm:text-base">
                <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>
            </h3>

            <p class="mt-1 font-sans text-xs text-lila sm:text-sm">
                <?= htmlspecialchars((string) $book['author'], ENT_QUOTES, 'UTF-8') ?>
            </p>

        </div>

    </a>

    <?php if ($canEditBook): ?>
    <a href="index.php?page=editar-libro&id=<?= (int) $book['id'] ?>"
        aria-label="Editar <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>" title="Editar"
        class="absolute right-3 bottom-3 z-10 flex h-6 w-6 items-center justify-center rounded-full bg-noche/75 opacity-80 backdrop-blur-sm transition-all duration-300 hover:bg-violeta/90 hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lila">
        <img src="public/assets/icons/pencil.svg" alt="" class="h-3.5 w-3.5">
    </a>

    <form method="post" action="index.php?page=eliminar-libro&id=<?= (int) $book['id'] ?>"
        class="absolute right-10 bottom-3 z-10"
        onsubmit="return confirm('¿Seguro que quieres eliminar este libro? Esta acción no se puede deshacer.')">
        <button type="submit"
            aria-label="Eliminar <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>" title="Eliminar"
            class="flex h-6 w-6 items-center justify-center rounded-full bg-noche/75 opacity-80 backdrop-blur-sm transition-all duration-300 hover:bg-red-500/90 hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lila">
            <img src="public/assets/icons/trash.svg" alt="" class="h-3.5 w-3.5">
        </button>
    </form>
    <?php endif; ?>

</article>