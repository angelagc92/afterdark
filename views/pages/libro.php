<?php
$titulo       = 'Afterdark | ' . htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8');
$paginaActual = 'explorar';
require_once __DIR__ . '/../layout/head.php';

$coverImage = trim((string) ($book['cover_image'] ?? ''));
$coverSrc = $coverImage !== ''
    ? 'public/' . ltrim($coverImage, '/')
    : 'public/assets/img/book-placeholder.webp';

$publicationYear = $book['publication_year'] ?? null;
$genreName = $book['genre_name'] ?? null;
?>

<body class="min-h-screen flex flex-col bg-noche font-serif text-luna">

    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <main id="main" class="flex-1">

        <section class="px-5 py-8 sm:px-8 md:px-12">

            <div class="mx-auto max-w-5xl">

                <!-- VOLVER A EXPLORAR -->
                <a href="index.php?page=explorar"
                    class="mb-10 inline-flex items-center gap-2 font-serif text-base text-lila transition-colors hover:text-luna">

                    <span aria-hidden="true">←</span>
                    Explorar

                    <span class="text-luna/50">/</span>

                    <span class="text-luna">
                        <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </a>

                <!-- FICHA DEL LIBRO -->
                <div class="grid items-start gap-8 md:grid-cols-[300px_minmax(0,1fr)] md:gap-10">

                    <!-- PORTADA -->
                    <img src="<?= htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Portada de <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>"
                        class="mx-auto aspect-[2/3] w-full max-w-[340px] rounded-xl border border-violeta/40 object-cover shadow-lg shadow-violeta/20">

                    <!-- INFORMACIÓN -->
                    <div class="min-w-0">

                        <!-- TÍTULO Y AUTOR -->
                        <h1 class="text-glow text-4xl leading-tight text-luna sm:text-5xl">
                            <?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>

                        <p class="mt-2 font-serif text-2xl text-lila sm:text-3xl">
                            <?= htmlspecialchars((string) $book['author'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <!-- TODO: Implementar la visualización jerárquica de géneros.
                        Mostrar el género principal destacado y los subgéneros
                        asociados mediante etiquetas redondeadas después de la descripción. -->

                        <!-- METADATOS -->
                        <?php if (!empty($genreName) || ($publicationYear !== null && $publicationYear !== '')): ?>
                        <div
                            class="mt-7 flex items-center gap-6 border-t border-violeta/60 pt-7 font-serif text-base text-luna/90">

                            <?php if (!empty($genreName)): ?>
                            <span>
                                <?= htmlspecialchars((string) $genreName, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php endif; ?>

                            <?php if (!empty($genreName) && $publicationYear !== null && $publicationYear !== ''): ?>
                            <span class="h-8 w-px bg-violeta/60" aria-hidden="true"></span>
                            <?php endif; ?>

                            <?php if ($publicationYear !== null && $publicationYear !== ''): ?>
                            <span>
                                Publicado en <?= (int) $publicationYear ?>
                            </span>
                            <?php endif; ?>

                        </div>
                        <?php endif; ?>

                        <!-- DESCRIPCIÓN -->
                        <?php if (!empty($book['description'])): ?>
                        <p class="mt-7 max-w-prose font-sans text-base leading-relaxed text-luna/85">
                            <?= nl2br(htmlspecialchars((string) $book['description'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>
                        <?php endif; ?>

                        <!-- BOTONES EDITAR Y ELIMINAR -->
                        <?php if ($canEditBook): ?>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="index.php?page=editar-libro&id=<?= (int) $book['id'] ?>"
                                class="inline-flex h-10 items-center rounded-full bg-lila px-4 font-sans text-sm font-semibold text-noche transition-colors hover:bg-luna">
                                Editar
                            </a>

                            <form method="post" action="index.php?page=eliminar-libro&id=<?= (int) $book['id'] ?>"
                                onsubmit="return confirm('¿Seguro que quieres eliminar este libro? Esta acción no se puede deshacer.')">
                                <button type="submit"
                                    class="inline-flex h-10 items-center rounded-full border border-red-400/60 px-4 font-sans text-sm font-semibold text-red-200 transition-colors hover:bg-red-500/20">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>