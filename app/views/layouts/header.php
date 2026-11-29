<?php /** @var string $title */ ?>
<?php
$styles = $styles ?? [];
$guest = $guest ?? false;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Library IMS') ?> &middot; Library IMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/layout.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/icon.css')) ?>">
    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="<?= e(url('assets/css/' . $style)) ?>">
    <?php endforeach; ?>
</head>
<body>
<div class="layout<?= $guest ? ' layout-guest' : '' ?>">
    <?php if (!$guest): ?>
        <?php require __DIR__ . '/sidebar.php'; ?>
    <?php endif; ?>
    <main class="content">
        <?php if (!$guest): ?>
            <header class="topbar">
                <h1><?= e($title ?? '') ?></h1>
            </header>
        <?php endif; ?>

        <?php if ($message = flash('success')): ?>
            <div class="alert alert-success" role="status"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="alert alert-error" role="alert"><?= e($message) ?></div>
        <?php endif; ?>
