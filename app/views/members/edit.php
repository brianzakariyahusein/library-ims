<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="panel">
    <?php
    $action = url('members/' . $member['id']);
    $submitLabel = 'Save changes';
    $showStatus = true;
    require __DIR__ . '/_form.php';
    ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
