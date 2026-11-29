<?php
use App\Core\Auth;

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim((string) config('app.base_path', ''), '/');
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath)) ?: '/';
}
$isActive = static fn (string $prefix): string => $prefix === '/'
    ? ($currentPath === '/' ? 'active' : '')
    : (str_starts_with($currentPath, $prefix) ? 'active' : '');

$currentUser = Auth::user();
$isAdmin = Auth::isAdmin();

$sections = [
    'OVERVIEW' => [
        ['label' => 'Dashboard', 'path' => '/', 'icon' => 'dashboard', 'admin' => false],
    ],
    'CATALOG' => [
        ['label' => 'Books', 'path' => '/books', 'icon' => 'books', 'admin' => false],
        ['label' => 'Categories', 'path' => '/categories', 'icon' => 'categories', 'admin' => false],
        ['label' => 'Shelves', 'path' => '/shelves', 'icon' => 'shelves', 'admin' => false],
    ],
    'CIRCULATION' => [
        ['label' => 'Borrow', 'path' => '/borrow', 'icon' => 'borrow', 'admin' => false],
        ['label' => 'Returns', 'path' => '/returns', 'icon' => 'returns', 'admin' => false],
        ['label' => 'Fines', 'path' => '/fines', 'icon' => 'fines', 'admin' => false],
    ],
    'USERS' => [
        ['label' => 'Members', 'path' => '/members', 'icon' => 'members', 'admin' => false],
        ['label' => 'Staff', 'path' => '/staff', 'icon' => 'staff', 'admin' => true],
    ],
];
?>

<aside class="sidebar">
    <div class="brand">
        <span class="icon icon-library"></span>
        <span>Library IMS</span>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($sections as $label => $items): ?>
            <?php $visible = array_filter($items, static fn (array $item): bool => !$item['admin'] || $isAdmin); ?>
            <?php if ($visible === []) { continue; } ?>

            <div class="nav-group">
                <p class="nav-label"><?= e($label) ?></p>

                <?php foreach ($visible as $item): ?>
                    <a
                        href="<?= e(url(ltrim($item['path'], '/'))) ?>"
                        class="sidebar-link <?= e($isActive($item['path'])) ?>"
                    >
                        <span class="icon icon-<?= e($item['icon']) ?>"></span>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <?php if ($currentUser !== null): ?>
            <p class="sidebar-user">
                <strong><?= e($currentUser['name']) ?></strong><br>
                <span><?= $isAdmin ? 'Administrator' : 'Staff' ?></span>
            </p>

            <form method="post" action="<?= e(url('logout')) ?>" class="sidebar-logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-link sidebar-logout">
                    <span class="icon icon-logout"></span>
                    <span>Log out</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</aside>