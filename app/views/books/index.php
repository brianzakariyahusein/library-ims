<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <form class="search" method="get" action="<?= e(url('books')) ?>">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search title, author, or ISBN">
            <button type="submit" class="button secondary">Search</button>
            <?php if ($search !== ''): ?>
                <a class="button ghost" href="<?= e(url('books')) ?>">Clear</a>
            <?php endif; ?>
        </form>
        <a class="button" href="<?= e(url('books/create')) ?>">Add book</a>
    </div>

    <?php if ($books === []): ?>
        <p class="empty">
            <?= $search !== '' ? 'No books match your search.' : 'No books yet. Add your first book to get started.' ?>
        </p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Copies</th>
                <th class="actions">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><a href="<?= e(url('books/' . $book['id'])) ?>"><?= e($book['title']) ?></a></td>
                    <td><?= e($book['author']) ?></td>
                    <td><?= e($book['isbn']) ?></td>
                    <td><?= e($book['category_name']) ?></td>
                    <td><?= (int) $book['publication_year'] ?></td>
                    <td><?= (int) $book['total_copies'] ?></td>
                    <td class="actions">
                        <a href="<?= e(url('books/' . $book['id'] . '/edit')) ?>">Edit</a>
                        <form method="post" action="<?= e(url('books/' . $book['id'] . '/delete')) ?>"
                              data-confirm="Delete &quot;<?= e($book['title']) ?>&quot;?">
                            <?= csrf_field() ?>
                            <button type="submit" class="link danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p class="meta"><?= (int) $total ?> book<?= $total === 1 ? '' : 's' ?> found</p>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a class="<?= $p === $page ? 'active' : '' ?>"
                   href="<?= e(url('books') . '?' . http_build_query(['q' => $search, 'page' => $p])) ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
