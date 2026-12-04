<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Add shelf</h2>
    </div>

    <?php if ($errors !== []): ?>
        <div class="alert alert-error" role="alert"><?= e(reset($errors)) ?></div>
    <?php endif; ?>

    <?php if ($editingId === null): ?>
        <form method="post" action="<?= e(url('shelves')) ?>" class="shelf-form">
            <?= csrf_field() ?>
            <input name="code" value="<?= e($values['code'] ?? '') ?>" placeholder="Code, e.g. A-01" required>
            <input name="name" value="<?= e($values['name'] ?? '') ?>" placeholder="Name or location" required>
            <button type="submit" class="button">Add shelf</button>
        </form>
    <?php endif; ?>
</section>

<section class="panel">
    <?php if ($shelves === []): ?>
        <p class="empty">No shelves yet. Add a shelf to record where books are stored.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Code ID</th>
                    <th>Name or location</th>
                    <th>Books</th>
                    <th class="actions">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($shelves as $shelf): ?>
                    <tr>
                        <?php if ($editingId === (int) $shelf['id']): ?>
                            <td colspan="4">
                                <form method="post" action="<?= e(url('shelves/' . $shelf['id'])) ?>" class="shelf-form">
                                    <?= csrf_field() ?>
                                    <input name="code" value="<?= e($values['code'] ?? '') ?>" required>
                                    <input name="name" value="<?= e($values['name'] ?? '') ?>" required>
                                    <button type="submit" class="button secondary">Save</button>
                                    <a class="button ghost" href="<?= e(url('shelves')) ?>">Cancel</a>
                                </form>
                            </td>
                        <?php else: ?>
                            <td><strong><?= e($shelf['code']) ?></strong></td>
                            <td><?= e($shelf['name']) ?></td>
                            <td><?= (int) $shelf['book_count'] ?></td>
                            <td class="actions">
                                <a href="<?= e(url('shelves?edit=' . $shelf['id'])) ?>"><i class="fa-solid fa-pen-to-square" style="color: rgb(173, 173, 173);"></i></a>
                                <form method="post" action="<?= e(url('shelves/' . $shelf['id'] . '/delete')) ?>"
                                    data-confirm="Delete shelf &quot;<?= e($shelf['code']) ?>&quot;?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link danger"><i class="fa-solid fa-trash" style="color: rgb(173, 173, 173);"></i></button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
