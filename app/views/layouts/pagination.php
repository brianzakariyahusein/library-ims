<?php
/** @var int $page */
/** @var int $totalPages */
/** @var string $basePath */
/** @var array<string, scalar> $query */
?>
<?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a class="<?= $p === $page ? 'active' : '' ?>"
               href="<?= e(url($basePath) . '?' . http_build_query($query + ['page' => $p])) ?>">
                <?= $p ?>
            </a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
