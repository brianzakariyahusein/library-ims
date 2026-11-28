<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Record a loan</h2>
        <span class="muted">Loan period: <?= (int) $loanDays ?> days</span>
    </div>

    <?php if ($errors !== []): ?>
        <div class="alert alert-error" role="alert"><?= e(reset($errors)) ?></div>
    <?php endif; ?>

    <?php if ($members === []): ?>
        <p class="empty">No active members. <a href="<?= e(url('members/create')) ?>">Register a member</a> first.</p>
    <?php else: ?>
        <form method="post" action="<?= e(url('borrow')) ?>" class="form borrow-form">
            <?= csrf_field() ?>

            <div class="field field-wide">
                <label for="member_id">Member</label>
                <select id="member_id" name="member_id" required>
                    <option value="">Select a member</option>
                    <?php foreach ($members as $member): ?>
                        <option value="<?= (int) $member['id'] ?>"
                            <?= (int) ($values['member_id'] ?? 0) === (int) $member['id'] ? 'selected' : '' ?>>
                            <?= e($member['full_name']) ?> (<?= e($member['member_code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="muted">Only active members are listed. Suspended members cannot borrow.</p>
            </div>

            <div class="field field-wide">
                <label for="book_id">Book</label>
                <select id="book_id" name="book_id" required>
                    <option value="">Select a book</option>
                    <?php foreach ($books as $book): ?>
                        <option value="<?= (int) $book['id'] ?>"
                            <?= (int) $book['available_copies'] < 1 ? 'disabled' : '' ?>
                            <?= (int) ($values['book_id'] ?? 0) === (int) $book['id'] ? 'selected' : '' ?>>
                            <?= e($book['title']) ?> &middot; <?= e($book['author']) ?>
                            (<?= (int) $book['available_copies'] ?> of <?= (int) $book['total_copies'] ?> available)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="button">Record loan</button>
                <a class="button ghost" href="<?= e(url('returns')) ?>">View active loans</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
