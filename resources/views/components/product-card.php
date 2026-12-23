<?php
/** @var array<string, mixed> $product */
?>
<article class="product-card">
    <a class="product-image" href="<?= e(url('menu')) ?>" aria-label="<?= e($product['display_name']) ?>">
        <img src="<?= e(asset($product['image'])) ?>" alt="" loading="lazy" width="480" height="360">
        <?php if ($product['featured']): ?><span class="product-badge"><?= e(__('product.featured')) ?></span><?php endif; ?>
    </a>
    <div class="product-info">
        <div class="product-heading"><h3><?= e($product['display_name']) ?></h3><span class="product-price"><?= moneyHtml($product['price']) ?></span></div>
        <p><?= e($product['display_description']) ?></p>
        <form action="<?= e(url('cart-action')) ?>" method="post">
            <?= csrfField() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>"><input type="hidden" name="quantity" value="1"><input type="hidden" name="return" value="<?= e($_SERVER['REQUEST_URI'] ?? url('menu')) ?>">
            <button class="button button-outline button-small" type="submit"><?= e(__('menu.add')) ?> <span aria-hidden="true">+</span></button>
        </form>
    </div>
</article>
