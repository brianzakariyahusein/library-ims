<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2><?= e($book['title']) ?></h2>
        <div class="toolbar">
            <a class="button" href="<?= e(url('books/' . $book['id'] . '/edit')) ?>">Edit</a>
            <form method="post" action="<?= e(url('books/' . $book['id'] . '/delete')) ?>"
                  data-confirm="Delete &quot;<?= e($book['title']) ?>&quot;?">
                <?= csrf_field() ?>
                <button type="submit" class="button danger">Delete</button>
            </form>
        </div>
    </div>

    <dl class="details">
        <dt>ISBN</dt><dd><?= e($book['isbn']) ?></dd>
        <dt>Title</dt><dd><?= e($book['title']) ?></dd>
        <dt>Author</dt><dd><?= e($book['author']) ?></dd>
        <dt>Category</dt><dd><?= e($book['category_name']) ?></dd>
        <dt>Publisher</dt><dd><?= e($book['publisher']) ?></dd>
        <dt>Publication year</dt><dd><?= (int) $book['publication_year'] ?></dd>
        <dt>Total copies</dt><dd><?= (int) $book['total_copies'] ?></dd>
        <dt>Description</dt>
        <dd><?= $book['description'] !== null && $book['description'] !== '' ? nl2br(e($book['description'])) : '<span class="muted">No description</span>' ?></dd>
        <dt>Added</dt><dd><?= e($book['created_at']) ?></dd>
        <dt>Last updated</dt><dd><?= e($book['updated_at']) ?></dd>
    </dl>

    <p><a href="<?= e(url('books')) ?>">&larr; Back to books</a></p>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
