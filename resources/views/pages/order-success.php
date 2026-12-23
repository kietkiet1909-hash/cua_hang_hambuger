<?php
/** @var array<string, mixed>|null $order */
$title = __('order.success');
?>
<section class="section success-section"><div class="container"><div class="success-card"><span class="success-icon" aria-hidden="true">✓</span><span class="eyebrow"><?= e(__('checkout.submit')) ?></span><h1><?= e(__('order.success')) ?></h1><p><?= e(__('order.thanks')) ?></p><?php if ($order): ?><p><strong><?= e(__('order.number')) ?> #<?= (int)$order['id'] ?></strong></p><div class="success-items"><?php foreach ($order['items'] as $item): ?><div class="summary-row"><span><?= e($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span><span><?= moneyHtml($item['line_total']) ?></span></div><?php endforeach; ?><div class="summary-row summary-total"><span><?= e(__('cart.total')) ?></span><strong><?= moneyHtml($order['total']) ?></strong></div></div><?php endif; ?><a class="button button-primary" href="<?= e(url('menu')) ?>"><?= e(__('hero.cta')) ?></a></div></div></section>
