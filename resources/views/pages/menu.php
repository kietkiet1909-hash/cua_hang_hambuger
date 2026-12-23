<?php
/** @var list<array<string, mixed>> $products */
/** @var string $search */
/** @var string $category */
$title = __('menu.title');
$description = __('menu.subtitle');
?>
<section class="page-hero"><div class="container"><span class="eyebrow"><?= e(__('brand.tagline')) ?></span><h1><?= e(__('menu.title')) ?></h1><p><?= e(__('menu.subtitle')) ?></p></div></section>
<section class="section menu-section"><div class="container">
    <form class="menu-tools" method="get" action="<?= e(asset('index.php')) ?>"><input type="hidden" name="r" value="menu"><label class="search-box"><span class="sr-only"><?= e(__('menu.search')) ?></span><span aria-hidden="true">⌕</span><input name="q" type="search" value="<?= e($search) ?>" placeholder="<?= e(__('menu.search')) ?>"></label><div class="category-pills">
        <?php foreach (['' => 'menu.all', 'burgers' => 'menu.burgers', 'sides' => 'menu.sides', 'drinks' => 'menu.drinks'] as $value => $key): ?><a class="category-pill <?= $category === $value ? 'active' : '' ?>" href="<?= e(url('menu', array_filter(['category' => $value, 'q' => $search]))) ?>"><?= e(__($key)) ?></a><?php endforeach; ?>
    </div></form>
    <?php if ($products): ?><div class="product-grid"><?php foreach ($products as $product): require ROOT_PATH . '/resources/views/components/product-card.php'; endforeach; ?></div><?php else: ?><div class="empty-state"><span>⌕</span><h2><?= e(__('menu.no_results')) ?></h2><a class="button button-outline" href="<?= e(url('menu')) ?>"><?= e(__('menu.all')) ?></a></div><?php endif; ?>
    <?php $paginationRoute = 'menu'; $paginationParams = array_filter(['q' => $search, 'category' => $category]); require ROOT_PATH . '/resources/views/components/pagination.php'; ?>
</div></section>
