<?php
/** @var int $page */
/** @var int $totalPages */
/** @var string $paginationRoute */
/** @var array<string, string> $paginationParams */
?>
<?php if ($totalPages > 1): ?>
<nav class="pagination" aria-label="<?= e(__('pagination.label')) ?>">
    <?php if ($page > 1): ?><a href="<?= e(url($paginationRoute, array_merge($paginationParams, ['page' => $page - 1]))) ?>"><?= e(__('pagination.previous')) ?></a><?php endif; ?>
    <span><?= e(__('pagination.page')) ?> <?= (int)$page ?> <?= e(__('pagination.of')) ?> <?= (int)$totalPages ?></span>
    <?php if ($page < $totalPages): ?><a href="<?= e(url($paginationRoute, array_merge($paginationParams, ['page' => $page + 1]))) ?>"><?= e(__('pagination.next')) ?></a><?php endif; ?>
</nav>
<?php endif; ?>
