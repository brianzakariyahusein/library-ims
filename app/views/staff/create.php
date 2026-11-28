<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <?php
    $action = url('staff');
    $submitLabel = 'Create account';
    $showPassword = true;
    $isSelf = false;
    require __DIR__ . '/_form.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
