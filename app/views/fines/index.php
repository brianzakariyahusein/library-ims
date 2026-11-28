<?php
require __DIR__ . '/../layouts/header.php';

$tabs = ['all' => 'All', 'unpaid' => 'Unpaid', 'paid' => 'Paid', 'waived' => 'Waived'];
?>

<section class="panel">
    <div class="panel-head">
        <nav class="tabs" aria-label="Fine status">
            <?php foreach ($tabs as $key => $label): ?>
                <a class="<?= $status === $key ? 'active' : '' ?>"
                   href="<?= e(url('fines') . '?' . http_build_query(['status' => $key])) ?>">
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <?php if ($fines === []): ?>
        <p class="empty">No fines in this list.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Member</th>
                <th>Book</th>
                <th>Days late</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Paid on</th>
                <th class="actions">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($fines as $fine): ?>
                <tr>
                    <td>
                        <?= e($fine['member_name']) ?>
                        <span class="muted"><?= e($fine['member_code']) ?></span>
                    </td>
                    <td><?= e($fine['book_title']) ?></td>
                    <td><?= (int) $fine['days_overdue'] ?></td>
                    <td><?= e(format_rupiah($fine['amount'])) ?></td>
                    <td>
                        <?php if ($fine['status'] === 'unpaid'): ?>
                            <span class="badge badge-danger">Unpaid</span>
                        <?php elseif ($fine['status'] === 'paid'): ?>
                            <span class="badge badge-success">Paid</span>
                        <?php else: ?>
                            <span class="badge badge-muted">Waived</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e(format_date($fine['paid_at'])) ?></td>
                    <td class="actions">
                        <?php if ($fine['status'] === 'unpaid'): ?>
                            <form method="post" action="<?= e(url('fines/' . $fine['id'] . '/pay')) ?>"
                                  data-confirm="Mark this fine as paid?">
                                <?= csrf_field() ?>
                                <button type="submit" class="button secondary">Mark paid</button>
                            </form>
                            <?php if ($isAdmin): ?>
                                <form method="post" action="<?= e(url('fines/' . $fine['id'] . '/waive')) ?>"
                                      data-confirm="Waive this fine? It will not be collected.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link danger">Waive</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p class="meta"><?= (int) $total ?> fine<?= $total === 1 ? '' : 's' ?></p>

    <?php
    $basePath = 'fines';
    $query = ['status' => $status];
    require __DIR__ . '/../layouts/pagination.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
