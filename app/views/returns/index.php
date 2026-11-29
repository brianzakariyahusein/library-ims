<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <form class="search" method="get" action="<?= e(url('returns')) ?>">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search member, code, title, or ISBN">
            <button type="submit" class="button secondary">Search</button>
            <?php if ($search !== ''): ?>
                <a class="button ghost" href="<?= e(url('returns')) ?>">Clear</a>
            <?php endif; ?>
        </form>
        <a class="button" href="<?= e(url('borrow')) ?>">Record loan</a>
    </div>

    <?php if ($loans === []): ?>
        <p class="empty">
            <?= $search !== '' ? 'No active loans match your search.' : 'No books are currently on loan.' ?>
        </p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
            <thead>
            <tr>
                <th>Member</th>
                <th>Book</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th class="actions">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($loans as $loan): ?>
                <tr class="<?= (int) $loan['id'] === $highlight ? 'row-highlight' : '' ?>">
                    <td>
                        <?= e($loan['member_name']) ?>
                        <span class="muted"><?= e($loan['member_code']) ?></span>
                    </td>
                    <td><?= e($loan['book_title']) ?></td>
                    <td><?= e(format_date($loan['borrowed_at'])) ?></td>
                    <td><?= e(format_date($loan['due_date'])) ?></td>
                    <td>
                        <?php if ((int) $loan['is_overdue'] === 1): ?>
                            <span class="badge badge-danger">Overdue by <?= (int) $loan['days_late'] ?> day(s)</span>
                        <?php else: ?>
                            <span class="badge badge-info">On time</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <form method="post" action="<?= e(url('returns/' . $loan['id'])) ?>"
                              data-confirm="Record return of &quot;<?= e($loan['book_title']) ?>&quot;?">
                            <?= csrf_field() ?>
                            <button type="submit" class="button secondary">Mark returned</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

    <p class="meta"><?= (int) $total ?> active loan<?= $total === 1 ? '' : 's' ?></p>

    <?php
    $basePath = 'returns';
    $query = ['q' => $search];
    require __DIR__ . '/../layouts/pagination.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
