<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <h2><?= (int) $code ?></h2>
    <p><?= e($message) ?></p>
    <p><a href="<?= e(url('/')) ?>">&larr; Back to dashboard</a></p>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
