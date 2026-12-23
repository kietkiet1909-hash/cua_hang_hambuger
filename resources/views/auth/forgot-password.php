<?php
/** @var string $tokenForLocal */
$title = __('auth.forgot_title');
?>
<section class="auth-section"><div class="auth-card"><div class="auth-heading"><span class="eyebrow"><?= e(__('nav.signin')) ?></span><h1><?= e(__('auth.forgot_title')) ?></h1><p><?= e(__('auth.forgot_text')) ?></p></div><form method="post" class="form-stack"><?= csrfField() ?><label><?= e(__('auth.email')) ?><input type="email" name="email" required maxlength="190" autocomplete="email"></label><button class="button button-primary button-full" type="submit"><?= e(__('auth.send_reset')) ?></button></form>
<?php if ($tokenForLocal): ?><div class="local-reset"><strong><?= e(__('auth.local_token')) ?></strong><a href="<?= e(url('reset-password', ['token' => $tokenForLocal])) ?>"><?= e(url('reset-password', ['token' => $tokenForLocal])) ?></a></div><?php endif; ?><p class="auth-switch"><a href="<?= e(url('login')) ?>"><?= e(__('auth.submit_login')) ?></a></p></div></section>
