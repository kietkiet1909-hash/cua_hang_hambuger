<?php
/** @var string $error */
$title = __('auth.login');
?>
<section class="auth-section"><div class="auth-card"><div class="auth-heading"><span class="brand-mark" aria-hidden="true">B<span>&</span>B</span><span class="eyebrow"><?= e(__('brand.tagline')) ?></span><h1><?= e(__('auth.login')) ?></h1><p><?= e(__('auth.login_text')) ?></p></div>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack" novalidate><?= csrfField() ?><label><?= e(__('auth.email')) ?><input type="email" name="email" required autocomplete="email" maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label><label><?= e(__('auth.password')) ?><span class="password-field"><input type="password" id="login-password" name="password" required autocomplete="current-password"><button class="password-toggle" type="button" data-password-toggle="login-password" aria-label="<?= e(__('auth.show_password')) ?>"><?= e(__('auth.show_password')) ?></button></span></label><div class="form-between"><a class="text-link" href="<?= e(url('forgot-password')) ?>"><?= e(__('auth.forgot')) ?></a></div><button class="button button-primary button-full" type="submit"><?= e(__('auth.submit_login')) ?></button></form>
<p class="auth-switch"><?= e(__('auth.no_account')) ?> <a href="<?= e(url('register')) ?>"><?= e(__('nav.signup')) ?></a></p></div></section>
