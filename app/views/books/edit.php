<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <?php
    $action = url('books/' . $book['id']);
    $submitLabel = 'Save changes';
    require __DIR__ . '/_form.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
