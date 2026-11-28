<?php /** @var array<string, mixed> $values */ ?>
<?php if ($errors !== []): ?>
    <div class="alert alert-error" role="alert">Please fix the highlighted fields.</div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form" novalidate>
    <?= csrf_field() ?>

    <div class="field">
        <label for="member_code">Member code</label>
        <input id="member_code" name="member_code" value="<?= e($values['member_code'] ?? '') ?>" required>
        <?php if (isset($errors['member_code'])): ?><p class="error"><?= e($errors['member_code']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="full_name">Full name</label>
        <input id="full_name" name="full_name" value="<?= e($values['full_name'] ?? '') ?>" required>
        <?php if (isset($errors['full_name'])): ?><p class="error"><?= e($errors['full_name']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" value="<?= e($values['phone'] ?? '') ?>">
        <?php if (isset($errors['phone'])): ?><p class="error"><?= e($errors['phone']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($values['email'] ?? '') ?>">
        <?php if (isset($errors['email'])): ?><p class="error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>

    <?php if ($showStatus ?? false): ?>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?= ($values['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="suspended" <?= ($values['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
            </select>
            <?php if (isset($errors['status'])): ?><p class="error"><?= e($errors['status']) ?></p><?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="field field-wide">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?= e($values['address'] ?? '') ?></textarea>
        <?php if (isset($errors['address'])): ?><p class="error"><?= e($errors['address']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="button"><?= e($submitLabel) ?></button>
        <a class="button ghost" href="<?= e(url('members')) ?>">Cancel</a>
    </div>
</form>
