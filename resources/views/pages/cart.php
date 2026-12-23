<?php
/** @var list<array<string, mixed>> $lines */
/** @var int|float $total */
$title = __('cart.title');
?>
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow"><?= e(__('checkout.subtitle')) ?></span><h1><?= e(__('cart.title')) ?></h1></div></section>
<section class="section"><div class="container">
<?php if (!$lines): ?><div class="empty-state"><span>🛍</span><h2><?= e(__('cart.empty')) ?></h2><a class="button button-primary" href="<?= e(url('menu')) ?>"><?= e(__('cart.continue')) ?></a></div>
<?php else: ?><div class="cart-layout"><div class="cart-lines">
<?php foreach ($lines as $item): ?><article class="cart-line"><img src="<?= e(asset($item['image'])) ?>" alt="" width="120" height="90"><div class="cart-line-info"><h2><?= e($item['display_name']) ?></h2><p><?= moneyHtml($item['price']) ?></p><form action="<?= e(url('cart-action')) ?>" method="post"><?= csrfField() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="return" value="<?= e(url('cart')) ?>"><button class="text-button" type="submit"><?= e(__('cart.remove')) ?></button></form></div><label class="quantity-control"><span class="sr-only"><?= e(__('cart.quantity')) ?></span><input aria-label="<?= e(__('cart.quantity')) ?>" type="number" min="1" max="20" value="<?= (int)$item['quantity'] ?>" form="update-cart" name="quantity[<?= (int)$item['id'] ?>]"></label><strong><?= moneyHtml($item['line_total']) ?></strong></article><?php endforeach; ?>
<form id="update-cart" action="<?= e(url('cart-action')) ?>" method="post"><?= csrfField() ?><input type="hidden" name="action" value="update"><input type="hidden" name="return" value="<?= e(url('cart')) ?>"><button class="button button-outline button-small" type="submit"><?= e(__('cart.update')) ?></button></form>
</div><aside class="order-summary"><h2><?= e(__('order.summary')) ?></h2><div class="summary-row"><span><?= e(__('cart.subtotal')) ?></span><span><?= moneyHtml($total) ?></span></div><div class="summary-row summary-total"><span><?= e(__('cart.total')) ?></span><strong><?= moneyHtml($total) ?></strong></div><a class="button button-primary button-full" href="<?= e(url('checkout')) ?>"><?= e(__('cart.checkout')) ?> <span aria-hidden="true">→</span></a></aside></div><?php endif; ?>
</div></section>
