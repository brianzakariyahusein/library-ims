<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <form class="search" method="get" action="<?= e(url('members')) ?>">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, member code, or phone">
            <button type="submit" class="button secondary">Search</button>
            <?php if ($search !== ''): ?>
                <a class="button ghost" href="<?= e(url('members')) ?>">Clear</a>
            <?php endif; ?>
        </form>
        <a class="button" href="<?= e(url('members/create')) ?>">Register member</a>
    </div>

    <?php if ($members === []): ?>
        <p class="empty">
            <?= $search !== '' ? 'No members match your search.' : 'No members yet. Register the first member.' ?>
        </p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Member code</th>
                    <th>Full name</th>
                    <th>Phone</th>
                    <th>Active loans</th>
                    <th>Status</th>
                    <th class="actions">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($members as $member): ?>
                    
                    <tr onclick="window.location.href='<?= e(url('members/' . $member['id'])) ?>'" style="cursor: pointer;">
                        <td class="member-code"><?= e($member['member_code']) ?></td>
                        <td><a href="<?= e(url('members/' . $member['id'])) ?>"><?= e($member['full_name']) ?></a></td>
                        <td><?= $member['phone'] !== null ? e($member['phone']) : '<span class="muted">-</span>' ?></td>
                        <td><?= (int) $member['active_loans'] ?></td>
                        <td>
                            <?php if ($member['status'] === 'active'): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a href="<?= e(url('members/' . $member['id'] . '/edit')) ?>"><i class="fa-solid fa-pen-to-square" style="color: rgb(173, 173, 173);"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <p class="meta"><?= (int) $total ?> member<?= $total === 1 ? '' : 's' ?> found</p>

    <?php
    $basePath = 'members';
    $query = ['q' => $search];
    require __DIR__ . '/../layouts/pagination.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
