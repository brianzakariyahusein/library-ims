<?php
require __DIR__ . '/../layouts/header.php';

$sortLink = static function (string $column) use ($sort, $dir, $search): string {
    $nextDir = ($sort === $column && $dir === 'asc') ? 'desc' : 'asc';

    return url('books') . '?' . http_build_query(['q' => $search, 'sort' => $column, 'dir' => $nextDir]);
};
$sortMark = static function (string $column) use ($sort, $dir): string {
    if ($sort !== $column) {
        return '';
    }

    return $dir === 'asc' ? ' &uarr;' : ' &darr;';
};
?>

<section class="panel">
    <div class="panel-head">
        <form class="search" method="get" action="<?= e(url('books')) ?>">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="dir" value="<?= e($dir) ?>">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search title, author, or ISBN">
            <button type="submit" class="button secondary">Search</button>
            <?php if ($search !== ''): ?>
                <a class="button ghost" href="<?= e(url('books')) ?>">Clear</a>
            <?php endif; ?>
        </form>
        <div class="toolbar">
            <a class="button ghost" href="<?= e(url('books/export') . '?' . http_build_query(['q' => $search, 'sort' => $sort, 'dir' => $dir])) ?>">Export CSV</a>
            <a class="button" href="<?= e(url('books/create')) ?>">Add book</a>
        </div>
    </div>

    <?php if ($books === []): ?>
        <p class="empty">
            <?= $search !== '' ? 'No books match your search.' : 'No books yet. Add your first book to get started.' ?>
        </p>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
            <tr>
                <th><a href="<?= e($sortLink('title')) ?>">Title<?= $sortMark('title') ?></a></th>
                <th><a href="<?= e($sortLink('author')) ?>">Author<?= $sortMark('author') ?></a></th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Shelf</th>
                <th><a href="<?= e($sortLink('publication_year')) ?>">Year<?= $sortMark('publication_year') ?></a></th>
                <th>Available</th>
                <th class="actions">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr onclick="window.location.href='<?= e(url('books/' . $book['id'])) ?>'"style="cursor: pointer;">
                    <td><?= e($book['title']) ?></td>
                    <td><?= e($book['author']) ?></td>
                    <td><?= e($book['isbn']) ?></td>
                    <td><?= e($book['category_name']) ?></td>
                    <td><?= $book['shelf_code'] !== null ? e($book['shelf_code']) : '<span class="muted">-</span>' ?></td>
                    <td><?= (int) $book['publication_year'] ?></td>
                    <td>
                        <?= (int) $book['available_copies'] ?> / <?= (int) $book['total_copies'] ?>
                    </td>
                    <td class="actions">
                        <a href="<?= e(url('books/' . $book['id'] . '/edit')) ?>"><i class="fa-solid fa-pen-to-square" style="color: rgb(173, 173, 173);"></i></a>
                        <form method="post" action="<?= e(url('books/' . $book['id'] . '/delete')) ?>"
                            data-confirm="Delete &quot;<?= e($book['title']) ?>&quot;?">
                            <?= csrf_field() ?>
                            <button type="submit" class="link danger"><i class="fa-solid fa-trash" style="color: rgb(173, 173, 173);"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <p class="meta"><?= (int) $total ?> book<?= $total === 1 ? '' : 's' ?> found</p>

    <?php
    $basePath = 'books';
    $query = ['q' => $search, 'sort' => $sort, 'dir' => $dir];
    require __DIR__ . '/../layouts/pagination.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
