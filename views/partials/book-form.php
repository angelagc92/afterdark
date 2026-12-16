<?php if (!empty($errors)): ?>
<div role="alert" class="mb-4 rounded-xl border border-lila/30 bg-violeta/30 px-3 py-2 font-sans text-xs text-luna">
    <ul class="list-inside list-disc space-y-0.5">
        <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" method="post" enctype="multipart/form-data"
    class="flex flex-col gap-4">

    <div>
        <label for="title" class="mb-1 block text-xs text-luna sm:text-sm">
            Título *
        </label>
        <input id="title" name="title" type="text" required maxlength="255"
            value="<?= htmlspecialchars((string) $bookValues['title'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm text-luna outline-none placeholder:text-luna/60 focus:border-lila/60">
    </div>

    <div>
        <label for="author" class="mb-1 block text-xs text-luna sm:text-sm">
            Autor *
        </label>
        <input id="author" name="author" type="text" required maxlength="255"
            value="<?= htmlspecialchars((string) $bookValues['author'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm text-luna outline-none placeholder:text-luna/60 focus:border-lila/60">
    </div>

    <div>
        <label for="publication_year" class="mb-1 block text-xs text-luna sm:text-sm">
            Año de publicación
        </label>
        <input id="publication_year" name="publication_year" type="number" min="0" max="<?= (int) date('Y') ?>"
            inputmode="numeric"
            value="<?= htmlspecialchars((string) $bookValues['publication_year'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm text-luna outline-none placeholder:text-luna/60 focus:border-lila/60">
    </div>

    <div>
        <label for="description" class="mb-1 block text-xs text-luna sm:text-sm">
            Descripción
        </label>
        <textarea id="description" name="description" rows="6"
            class="w-full rounded-xl border border-lila/20 bg-violeta/35 px-3 py-2 font-sans text-sm leading-relaxed text-luna outline-none placeholder:text-luna/60 focus:border-lila/60"><?= htmlspecialchars((string) $bookValues['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div>
        <label for="cover" class="mb-1 block text-xs text-luna sm:text-sm">
            Portada
        </label>
        <?php if (!empty($bookValues['cover_image'])): ?>
        <img src="public/<?= htmlspecialchars(ltrim((string) $bookValues['cover_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
            alt="Portada actual" class="mb-3 h-28 w-auto rounded-lg border border-violeta/40 object-cover">
        <p class="mb-2 font-sans text-xs text-luna/50">
            Si subes otra imagen sustituirá a la actual; si no subes ninguna, se conserva.
        </p>
        <?php endif; ?>
        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp"
            class="w-full rounded-xl px-3 py-2 font-sans text-sm text-luna outline-none file:mr-3 file:rounded-full file:border-0 file:bg-lila file:px-3 file:py-1 file:font-sans file:text-xs file:font-semibold file:text-noche focus:border-lila/60">
        <p class="mt-1 font-sans text-xs text-luna/50">
            JPG, PNG o WebP. Máximo 2 MB. Opcional.
        </p>
    </div>

    <fieldset>
        <legend class="mb-2 text-xs text-luna sm:text-sm">
            Género principal
        </legend>

        <div class="flex flex-wrap gap-2">
            <label for="genre-none"
                class="inline-flex cursor-pointer items-center gap-2 px-3 py-1.5 font-sans text-xs text-luna transition-colors hover:border-lila/40 sm:text-sm">
                <input id="genre-none" type="radio" name="genre_id" value=""
                    class="h-4 w-4 appearance-none rounded-full border border-lila/60 bg-transparent checked:border-lila checked:bg-lila focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lila"
                    <?= $bookValues['genre_id'] === null ? 'checked' : '' ?>>
                Sin género
            </label>

            <?php foreach ($genres as $genre): ?>
            <label for="genre-<?= (int) $genre['id'] ?>"
                class="inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-1.5 font-sans text-xs text-luna transition-colors hover:border-lila/40 sm:text-sm">
                <input id="genre-<?= (int) $genre['id'] ?>" type="radio" name="genre_id"
                    value="<?= (int) $genre['id'] ?>"
                    class="h-4 w-4 appearance-none rounded-full border border-lila/60 bg-transparent checked:border-lila checked:bg-lila focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lila"
                    <?= (int) $genre['id'] === $bookValues['genre_id'] ? 'checked' : '' ?>>
                <?= htmlspecialchars((string) $genre['name'], ENT_QUOTES, 'UTF-8') ?>
            </label>
            <?php endforeach; ?>
        </div>

        <p class="mt-1 font-sans text-xs text-luna/50">
            Solo se pueden elegir géneros ya existentes. Los nuevos los añadirá un usuario administrador.
        </p>
    </fieldset>

    <button type="submit"
        class="mt-2 inline-flex h-10 items-center justify-center rounded-full bg-lila px-4 font-sans text-sm font-semibold text-noche transition-colors hover:bg-luna sm:px-6">
        <?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?>
    </button>

</form>