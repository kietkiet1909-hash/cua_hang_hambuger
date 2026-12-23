<?php
/** @var string $error */
/** @var string $token */
$title = __('auth.reset_title');
?>
<section class="auth-section"><div class="auth-card"><div class="auth-heading"><span class="eyebrow"><?= e(__('nav.signin')) ?></span><h1><?= e(__('auth.reset_title')) ?></h1></div><?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?><form method="post" class="form-stack"><?= csrfField() ?><input type="hidden" name="token" value="<?= e($token) ?>"><label><?= e(__('auth.new_password')) ?><input type="password" name="password" required minlength="10" autocomplete="new-password"></label><small class="form-hint"><?= e(__('validation.password')) ?></small><button class="button button-primary button-full" type="submit"><?= e(__('auth.reset_submit')) ?></button></form></div></section>
