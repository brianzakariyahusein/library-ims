<?php /** @var string $title */ ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Library IMS') ?> &middot; Library IMS</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<div class="layout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="content">
        <header class="topbar">
            <h1><?= e($title ?? '') ?></h1>
        </header>

        <?php if ($message = flash('success')): ?>
            <div class="alert alert-success" role="status"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="alert alert-error" role="alert"><?= e($message) ?></div>
        <?php endif; ?>
