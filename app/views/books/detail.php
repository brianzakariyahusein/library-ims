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

    <div class="book-detail">
        <?php if ($coverUrl !== null): ?>
            <img class="book-cover" src="<?= e($coverUrl) ?>" alt="Cover of <?= e($book['title']) ?>">
        <?php endif; ?>

        <dl class="details">
            <dt>ISBN</dt><dd><?= e($book['isbn']) ?></dd>
            <dt>Title</dt><dd><?= e($book['title']) ?></dd>
            <dt>Author</dt><dd><?= e($book['author']) ?></dd>
            <dt>Category</dt><dd><?= e($book['category_name']) ?></dd>
            <dt>Shelf</dt>
            <dd><?= $book['shelf_code'] !== null ? e($book['shelf_code'] . ' · ' . $book['shelf_name']) : '<span class="muted">Not shelved</span>' ?></dd>
            <dt>Publisher</dt><dd><?= e($book['publisher']) ?></dd>
            <dt>Publication year</dt><dd><?= (int) $book['publication_year'] ?></dd>
            <dt>Total copies</dt><dd><?= (int) $book['total_copies'] ?></dd>
            <dt>Available now</dt><dd><?= (int) $book['available_copies'] ?></dd>
            <dt>Description</dt>
            <dd><?= $book['description'] !== null && $book['description'] !== '' ? nl2br(e($book['description'])) : '<span class="muted">No description</span>' ?></dd>
            <dt>Added</dt><dd><?= e($book['created_at']) ?></dd>
            <dt>Last updated</dt><dd><?= e($book['updated_at']) ?></dd>
        </dl>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Loan history</h2>
        <span class="muted"><?= (int) $activeLoans ?> currently on loan</span>
    </div>

    <?php if ($loanHistory === []): ?>
        <p class="empty">This book has not been borrowed yet.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Member</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Returned</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($loanHistory as $loan): ?>
                <tr>
                    <td><a href="<?= e(url('members/' . $loan['member_id'])) ?>"><?= e($loan['member_name']) ?></a></td>
                    <td><?= e(format_date($loan['borrowed_at'])) ?></td>
                    <td><?= e(format_date($loan['due_date'])) ?></td>
                    <td><?= e(format_date($loan['returned_at'])) ?></td>
                    <td>
                        <?php if ($loan['returned_at'] === null): ?>
                            <span class="badge badge-info">On loan</span>
                        <?php else: ?>
                            <span class="badge badge-muted">Returned</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<p><a href="<?= e(url('books')) ?>">&larr; Back to books</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
