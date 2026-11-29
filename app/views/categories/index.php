<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Add category</h2>
    </div>

    <?php if ($errors !== []): ?>
        <div class="alert alert-error" role="alert"><?= e(reset($errors)) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('categories')) ?>" class="inline-form">
        <?= csrf_field() ?>
        <input name="name" value="<?= e($values['name'] ?? '') ?>" placeholder="Category name" required>
        <button type="submit" class="button">Add category</button>
    </form>

    <?php if ($categories === []): ?>
        <p class="empty">No categories yet.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Books</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>
                            <form method="post" action="<?= e(url('categories/' . $category['id'])) ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input name="name" value="<?= e($category['name']) ?>" required>
                                <button type="submit" class="button secondary">Save</button>
                            </form>
                        </td>
                        <td><?= (int) $category['book_count'] ?></td>
                        <td class="actions">
                            <form method="post" action="<?= e(url('categories/' . $category['id'] . '/delete')) ?>"
                                data-confirm="Delete category &quot;<?= e($category['name']) ?>&quot;?">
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
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
