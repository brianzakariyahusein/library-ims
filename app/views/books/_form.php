<?php /** @var array<string, mixed> $values */ ?>
<?php if ($errors !== []): ?>
    <div class="alert alert-error" role="alert">Please fix the highlighted fields.</div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="field">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" value="<?= e($values['isbn'] ?? '') ?>" required>
        <?php if (isset($errors['isbn'])): ?><p class="error"><?= e($errors['isbn']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" value="<?= e($values['title'] ?? '') ?>" required>
        <?php if (isset($errors['title'])): ?><p class="error"><?= e($errors['title']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="author">Author</label>
        <input id="author" name="author" value="<?= e($values['author'] ?? '') ?>" required>
        <?php if (isset($errors['author'])): ?><p class="error"><?= e($errors['author']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"
                    <?= (int) ($values['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><p class="error"><?= e($errors['category_id']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="shelf_id">Shelf (optional)</label>
        <select id="shelf_id" name="shelf_id">
            <option value="">No shelf yet</option>
            <?php foreach ($shelves as $shelf): ?>
                <option value="<?= (int) $shelf['id'] ?>"
                    <?= (int) ($values['shelf_id'] ?? 0) === (int) $shelf['id'] ? 'selected' : '' ?>>
                    <?= e($shelf['code']) ?> &middot; <?= e($shelf['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['shelf_id'])): ?><p class="error"><?= e($errors['shelf_id']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="publisher">Publisher</label>
        <input id="publisher" name="publisher" value="<?= e($values['publisher'] ?? '') ?>" required>
        <?php if (isset($errors['publisher'])): ?><p class="error"><?= e($errors['publisher']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="publication_year">Publication year</label>
        <input id="publication_year" name="publication_year" type="number" min="1901" max="<?= (int) date('Y') + 1 ?>"
               value="<?= e($values['publication_year'] ?? '') ?>" required>
        <?php if (isset($errors['publication_year'])): ?><p class="error"><?= e($errors['publication_year']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="total_copies">Total copies</label>
        <input id="total_copies" name="total_copies" type="number" min="0"
               value="<?= e($values['total_copies'] ?? '') ?>" required>
        <?php if (isset($errors['total_copies'])): ?><p class="error"><?= e($errors['total_copies']) ?></p><?php endif; ?>
    </div>

    <div class="field field-wide">
        <label for="cover">Cover image (JPG, PNG, or WebP, up to 2 MB)</label>
        <?php if (!empty($coverUrl)): ?>
            <div class="cover-preview">
                <img src="<?= e($coverUrl) ?>" alt="Current cover">
                <label class="checkbox">
                    <input type="checkbox" name="remove_cover" value="1"> Remove current cover
                </label>
            </div>
        <?php endif; ?>
        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp">
        <?php if (isset($errors['cover'])): ?><p class="error"><?= e($errors['cover']) ?></p><?php endif; ?>
    </div>

    <div class="field field-wide">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5"><?= e($values['description'] ?? '') ?></textarea>
        <?php if (isset($errors['description'])): ?><p class="error"><?= e($errors['description']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="button"><?= e($submitLabel) ?></button>
        <a class="button ghost" href="<?= e(url('books')) ?>">Cancel</a>
    </div>
</form>
