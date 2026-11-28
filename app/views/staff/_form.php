<?php /** @var array<string, mixed> $values */ ?>
<?php if ($errors !== []): ?>
    <div class="alert alert-error" role="alert">Please fix the highlighted fields.</div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="form" novalidate>
    <?= csrf_field() ?>

    <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" value="<?= e($values['name'] ?? '') ?>" required>
        <?php if (isset($errors['name'])): ?><p class="error"><?= e($errors['name']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= e($values['username'] ?? '') ?>" autocomplete="off" required>
        <?php if (isset($errors['username'])): ?><p class="error"><?= e($errors['username']) ?></p><?php endif; ?>
    </div>

    <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role" <?= ($isSelf ?? false) ? 'disabled' : '' ?>>
            <option value="staff" <?= ($values['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
            <option value="admin" <?= ($values['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <?php if ($isSelf ?? false): ?>
            <input type="hidden" name="role" value="admin">
        <?php endif; ?>
        <?php if (isset($errors['role'])): ?><p class="error"><?= e($errors['role']) ?></p><?php endif; ?>
    </div>

    <?php if ($showPassword ?? false): ?>
        <div class="field field-wide">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>
            <p class="muted">At least 8 characters.</p>
            <?php if (isset($errors['password'])): ?><p class="error"><?= e($errors['password']) ?></p><?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="button"><?= e($submitLabel) ?></button>
        <a class="button ghost" href="<?= e(url('staff')) ?>">Cancel</a>
    </div>
</form>
