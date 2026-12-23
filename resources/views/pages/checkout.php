<?php
/** @var list<string> $errors */
/** @var list<array<string, mixed>> $summary */
/** @var int|float $total */
$title = __('checkout.title');
?>
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow"><?= e(__('cart.title')) ?></span><h1><?= e(__('checkout.title')) ?></h1><p><?= e(__('checkout.subtitle')) ?></p></div></section>
<section class="section"><div class="container checkout-layout"><form class="form-card" method="post" novalidate><?= csrfField() ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<label><?= e(__('checkout.name')) ?><input name="name" required minlength="2" maxlength="100" autocomplete="name" value="<?= e($_POST['name'] ?? currentUser()['name'] ?? '') ?>"></label>
<label><?= e(__('checkout.email')) ?><input name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($_POST['email'] ?? currentUser()['email'] ?? '') ?>"></label>
<label><?= e(__('checkout.phone')) ?><input name="phone" type="tel" required maxlength="20" autocomplete="tel" value="<?= e($_POST['phone'] ?? '') ?>"></label>
<label><?= e(__('checkout.note')) ?><textarea name="note" rows="3" maxlength="500"><?= e($_POST['note'] ?? '') ?></textarea></label>
<p class="form-hint"><?= e(__('checkout.privacy')) ?></p><button class="button button-primary button-full" type="submit"><?= e(__('checkout.submit')) ?></button></form>
<aside class="order-summary"><h2><?= e(__('order.summary')) ?></h2><?php foreach ($summary as $item): ?><div class="summary-row"><span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span><span><?= moneyHtml($item['line_total']) ?></span></div><?php endforeach; ?><div class="summary-row summary-total"><span><?= e(__('cart.total')) ?></span><strong><?= moneyHtml($total) ?></strong></div></aside>
</div></section>
