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
        ['label' => 'Dashboard', 'path' => '/', 'admin' => false],
    ],
    'CATALOG' => [
        ['label' => 'Books', 'path' => '/books', 'admin' => false],
        ['label' => 'Categories', 'path' => '/categories', 'admin' => false],
        ['label' => 'Shelves', 'path' => '/shelves', 'admin' => false],
    ],
    'CIRCULATION' => [
        ['label' => 'Borrow', 'path' => '/borrow', 'admin' => false],
        ['label' => 'Returns', 'path' => '/returns', 'admin' => false],
        ['label' => 'Fines', 'path' => '/fines', 'admin' => false],
    ],
    'MEMBERS' => [
        ['label' => 'Members', 'path' => '/members', 'admin' => false],
    ],
    'ADMINISTRATION' => [
        ['label' => 'Staff', 'path' => '/staff', 'admin' => true],
    ],
];
?>
<aside class="sidebar">
    <div class="brand">&#128218; Library IMS</div>
    <nav>
        <?php foreach ($sections as $label => $items): ?>
            <?php $visible = array_filter($items, static fn (array $item): bool => !$item['admin'] || $isAdmin); ?>
            <?php if ($visible === []) { continue; } ?>
            <div class="nav-group">
                <p class="nav-label"><?= e($label) ?></p>
                <?php foreach ($visible as $item): ?>
                    <a href="<?= e(url(ltrim($item['path'], '/'))) ?>" class="<?= $isActive($item['path']) ?>">
                        <?= e($item['label']) ?>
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
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="link">Log out</button>
            </form>
        <?php endif; ?>
    </div>
</aside>
