<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="stats">
    <article class="stat">
        <span class="stat-label">Books</span>
        <strong class="stat-value"><?= (int) $bookCount ?></strong>
    </article>
    <article class="stat">
        <span class="stat-label">Categories</span>
        <strong class="stat-value"><?= (int) $categoryCount ?></strong>
    </article>
    <article class="stat">
        <span class="stat-label">Copies</span>
        <strong class="stat-value"><?= (int) $copyCount ?></strong>
    </article>
    <article class="stat">
        <span class="stat-label">Active loans</span>
        <strong class="stat-value"><?= (int) $activeLoans ?></strong>
    </article>
    <article class="stat stat-warning">
        <span class="stat-label">Overdue loans</span>
        <strong class="stat-value"><?= (int) $overdueLoans ?></strong>
    </article>
    <article class="stat">
        <span class="stat-label">Unpaid fines</span>
        <strong class="stat-value"><?= (int) $unpaidFineCount ?></strong>
        <span class="muted"><?= e(format_rupiah($unpaidFineAmount)) ?></span>
    </article>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Recently added</h2>
        <a class="button" href="<?= e(url('books/create')) ?>">Add book</a>
    </div>

    <?php if ($recent === []): ?>
        <p class="empty">No books yet. Add your first book to get started.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Copies</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recent as $book): ?>
                    <tr onclick="window.location.href='<?= e(url('books/' . $book['id'])) ?>'"style="cursor: pointer;">
                        <td><?= e($book['title']) ?></td>
                        <td><?= e($book['author']) ?></td>
                        <td><?= e($book['category_name']) ?></td>
                        <td><?= (int) $book['publication_year'] ?></td>
                        <td><?= (int) $book['total_copies'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
