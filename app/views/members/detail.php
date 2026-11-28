<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2><?= e($member['full_name']) ?></h2>
        <div class="toolbar">
            <a class="button" href="<?= e(url('members/' . $member['id'] . '/edit')) ?>">Edit</a>
        </div>
    </div>

    <?php if ($member['status'] === 'suspended'): ?>
        <div class="alert alert-error" role="alert">
            This member is suspended and cannot borrow books
            <?= $unpaidFines > 0 ? 'until their unpaid fines are settled.' : '.' ?>
        </div>
    <?php endif; ?>

    <dl class="details">
        <dt>Member code</dt><dd class="member-code"><?= e($member['member_code']) ?></dd>
        <dt>Full name</dt><dd><?= e($member['full_name']) ?></dd>
        <dt>Phone</dt><dd><?= $member['phone'] !== null ? e($member['phone']) : '<span class="muted">-</span>' ?></dd>
        <dt>Email</dt><dd><?= $member['email'] !== null ? e($member['email']) : '<span class="muted">-</span>' ?></dd>
        <dt>Address</dt>
        <dd><?= $member['address'] !== null ? nl2br(e($member['address'])) : '<span class="muted">-</span>' ?></dd>
        <dt>Status</dt>
        <dd>
            <?php if ($member['status'] === 'active'): ?>
                <span class="badge badge-success">Active</span>
            <?php else: ?>
                <span class="badge badge-danger">Suspended</span>
            <?php endif; ?>
        </dd>
        <dt>Active loans</dt><dd><?= (int) $activeLoans ?></dd>
        <dt>Unpaid fines</dt><dd><?= (int) $unpaidFines ?></dd>
        <dt>Registered</dt><dd><?= e(format_date($member['created_at'])) ?></dd>
    </dl>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Loan history</h2>
    </div>

    <?php if ($loanHistory === []): ?>
        <p class="empty">No loans yet.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Book</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Returned</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($loanHistory as $loan): ?>
                <tr>
                    <td><a href="<?= e(url('books/' . $loan['book_id'])) ?>"><?= e($loan['book_title']) ?></a></td>
                    <td><?= e(format_date($loan['borrowed_at'])) ?></td>
                    <td><?= e(format_date($loan['due_date'])) ?></td>
                    <td><?= e(format_date($loan['returned_at'])) ?></td>
                    <td>
                        <?php if ($loan['returned_at'] === null): ?>
                            <?php if ($loan['due_date'] < date('Y-m-d')): ?>
                                <span class="badge badge-danger">Overdue</span>
                            <?php else: ?>
                                <span class="badge badge-info">On loan</span>
                            <?php endif; ?>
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

<p><a href="<?= e(url('members')) ?>">&larr; Back to members</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
