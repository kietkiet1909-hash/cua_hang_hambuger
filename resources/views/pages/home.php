<?php
/** @var list<array<string, mixed>> $products */
$title = __('nav.home');
$description = __('hero.text');
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy"><span class="eyebrow"><span class="eyebrow-dot"></span><?= e(__('hero.eyebrow')) ?></span><h1><?= e(__('hero.title')) ?></h1><p><?= e(__('hero.text')) ?></p><div class="hero-actions"><a class="button button-primary" href="<?= e(url('menu')) ?>"><?= e(__('hero.cta')) ?><span aria-hidden="true">↗</span></a><a class="text-link" href="<?= e(url('about')) ?>"><?= e(__('hero.secondary')) ?> <span aria-hidden="true">→</span></a></div><div class="hero-rating"><span class="rating-stars" aria-hidden="true">✳</span><span><?= e(__('hero.rating')) ?></span></div></div>
        <div class="hero-art"><div class="hero-sun"></div><img class="hero-burger" src="<?= e(asset('assets/images/burger.svg')) ?>" alt="<?= e(__('hero.burger_alt')) ?>"><span class="hero-sticker"><?= e(__('hero.fresh_label')) ?></span><div class="hero-caption"><span class="caption-icon" aria-hidden="true">✳</span><span><?= e(__('hero.mood')) ?></span></div></div>
    </div>
</section>
<section class="section favorites-section">
    <div class="container"><div class="section-heading"><div><span class="eyebrow"><?= e(__('product.featured')) ?></span><h2><?= e(__('home.favorites')) ?></h2><p><?= e(__('home.favorites_text')) ?></p></div><a class="text-link desktop-link" href="<?= e(url('menu')) ?>"><?= e(__('home.all_menu')) ?> <span aria-hidden="true">→</span></a></div>
        <?php if ($products): ?><div class="product-grid"><?php foreach ($products as $product): require ROOT_PATH . '/resources/views/components/product-card.php'; endforeach; ?></div><?php else: ?><div class="empty-state"><span>🍔</span><p><?= e(__('menu.no_results')) ?></p><a class="button button-outline" href="<?= e(url('menu')) ?>"><?= e(__('home.all_menu')) ?></a></div><?php endif; ?>
        <a class="button button-outline mobile-menu-link" href="<?= e(url('menu')) ?>"><?= e(__('home.all_menu')) ?> <span aria-hidden="true">→</span></a>
    </div>
</section>
<section class="promise-section"><div class="container promise-grid"><div class="promise-photo"><img src="<?= e(asset('assets/images/ingredients.svg')) ?>" alt="<?= e(__('home.ingredients_alt')) ?>" loading="lazy"><span class="photo-note"><?= e(__('hero.mood')) ?></span></div><div class="promise-copy"><span class="eyebrow"><?= e(__('about.values')) ?></span><h2><?= e(__('home.promise_title')) ?></h2><p><?= e(__('home.promise_text')) ?></p><div class="promise-points"><span>✳ <?= e(__('about.fresh')) ?></span><span>✳ <?= e(__('about.care')) ?></span><span>✳ <?= e(__('about.local')) ?></span></div><a class="text-link" href="<?= e(url('about')) ?>"><?= e(__('hero.secondary')) ?> <span aria-hidden="true">→</span></a></div></div></section>
<section class="visit-section"><div class="container visit-card"><div><span class="eyebrow"><?= e(__('home.visit')) ?></span><h2><?= e(__('home.visit')) ?></h2><p><?= e(__('home.address')) ?></p><p><?= e(__('home.hours')) ?></p></div><a class="button button-light" href="https://maps.google.com/?q=12+Nguyen+Hue+Ho+Chi+Minh+City" target="_blank" rel="noopener noreferrer"><?= e(__('home.visit')) ?> <span aria-hidden="true">↗</span></a></div></section>
