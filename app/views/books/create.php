<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <?php
    $action = url('books');
    $submitLabel = 'Add book';
    require __DIR__ . '/_form.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
