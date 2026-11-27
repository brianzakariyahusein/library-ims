<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim((string) config('app.base_path', ''), '/');
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath)) ?: '/';
}
$isActive = static fn (string $prefix): string => $prefix === '/'
    ? ($currentPath === '/' ? 'active' : '')
    : (str_starts_with($currentPath, $prefix) ? 'active' : '');
?>
<aside class="sidebar">
    <div class="brand">&#128218; Library IMS</div>
    <nav>
        <a href="<?= e(url('/')) ?>" class="<?= $isActive('/') ?>">Dashboard</a>
        <a href="<?= e(url('books')) ?>" class="<?= $isActive('/books') ?>">Books</a>
        <a href="<?= e(url('categories')) ?>" class="<?= $isActive('/categories') ?>">Categories</a>
    </nav>
</aside>
