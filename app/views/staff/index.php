<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Staff accounts</h2>
        <a class="button" href="<?= e(url('staff/create')) ?>">Add staff</a>
    </div>

    <div class="table-wrapper">
        <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th class="actions">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($staff as $person): ?>
            <tr>
                <td>
                    <?= e($person['name']) ?>
                    <?php if ((int) $person['id'] === $currentId): ?><span class="muted">(you)</span><?php endif; ?>
                </td>
                <td><?= e($person['username']) ?></td>
                <td>
                    <?= $person['role'] === 'admin'
                        ? '<span class="badge badge-info">Admin</span>'
                        : '<span class="badge badge-muted">Staff</span>' ?>
                </td>
                <td>
                    <?= (int) $person['is_active'] === 1
                        ? '<span class="badge badge-success">Active</span>'
                        : '<span class="badge badge-danger">Deactivated</span>' ?>
                </td>
                <td class="actions">
                    <a href="<?= e(url('staff/' . $person['id'] . '/edit')) ?>"><i class="fa-solid fa-pen-to-square" style="color: rgb(173, 173, 173);"></i></a>
                    <?php if ((int) $person['id'] !== $currentId): ?>
                        <form method="post" action="<?= e(url('staff/' . $person['id'] . '/status')) ?>"
                              data-confirm="<?= (int) $person['is_active'] === 1 ? 'Deactivate this account? The user cannot log in.' : 'Activate this account?' ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="link <?= (int) $person['is_active'] === 1 ? 'danger' : '' ?>">
                                <?= (int) $person['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
