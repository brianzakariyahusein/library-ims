<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="login-card">
    <h1 class="login-brand">&#128218; Library IMS</h1>
    <p class="muted">Sign in with your admin or staff account.</p>

    <?php if ($error !== null): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('login')) ?>" class="login-form">
        <?= csrf_field() ?>

        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="button">Log in</button>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
