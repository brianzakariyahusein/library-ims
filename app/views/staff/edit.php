<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <?php
    $action = url('staff/' . $user['id']);
    $submitLabel = 'Save changes';
    $showPassword = false;
    require __DIR__ . '/_form.php';
    ?>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Reset password</h2>
    </div>

    <?php if (isset($passwordErrors)): ?>
        <div class="alert alert-error" role="alert"><?= e(reset($passwordErrors)) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('staff/' . $user['id'] . '/password')) ?>" class="inline-form">
        <?= csrf_field() ?>
        <input type="password" name="password" autocomplete="new-password" placeholder="New password (min. 8 characters)" required>
        <button type="submit" class="button secondary">Reset password</button>
    </form>
</section>

<p><a href="<?= e(url('staff')) ?>">&larr; Back to staff</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
