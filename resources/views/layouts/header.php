<?php
$title = $title ?? APP_NAME;
$cartCount = array_sum($_SESSION['cart'] ?? []);
$translationJson = json_encode($GLOBALS['translations'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$alternateParams = array_filter(['q' => $_GET['q'] ?? null, 'category' => $_GET['category'] ?? null], static fn($value) => $value !== null && $value !== '');
$currentRoute = inputString($_GET, 'r', 'home');
?>
<!DOCTYPE html>
<html lang="<?= e(getCurrentLanguage()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($description ?? __('brand.tagline')) ?>">
    <meta name="theme-color" content="#fffaf4">
    <meta name="referrer" content="no-referrer">
    <?php if (!in_array($currentRoute, ['home', 'menu', 'about'], true)): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description ?? __('brand.tagline')) ?>">
    <?php if (in_array($currentRoute, ['home', 'menu', 'about'], true)): ?>
        <?php foreach (getAvailableLanguages() as $code => $_languageName): ?><link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e(url($currentRoute, array_merge($alternateParams, ['lang' => $code]))) ?>"><?php endforeach; ?>
        <link rel="alternate" hreflang="x-default" href="<?= e(url($currentRoute, array_merge($alternateParams, ['lang' => 'vi']))) ?>">
    <?php endif; ?>
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(asset('assets/images/burger.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('assets/css/variables.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/responsive.css')) ?>">
    <script type="application/json" id="translations"><?= $translationJson ?></script>
    <script defer src="<?= e(asset('assets/js/main.js')) ?>"></script>
</head>
<body>
<a class="skip-link" href="#main-content"><?= e(__('a11y.skip')) ?></a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('home')) ?>" aria-label="<?= e(__('a11y.home_link')) ?>">
            <span class="brand-mark" aria-hidden="true">B<span>&</span>B</span>
            <span class="brand-copy"><strong>Bun <i>&</i> Beyond</strong><small><?= e(__('brand.tagline')) ?></small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?= e(__('a11y.open_menu')) ?>"><span></span><span></span></button>
        <nav class="primary-nav" id="primary-nav" aria-label="<?= e(__('a11y.main_nav')) ?>">
            <a href="<?= e(url('home')) ?>"><?= e(__('nav.home')) ?></a>
            <a href="<?= e(url('menu')) ?>"><?= e(__('nav.menu')) ?></a>
            <a href="<?= e(url('about')) ?>"><?= e(__('nav.about')) ?></a>
            <?php if (currentUser() && currentUser()['role'] === 'admin'): ?><a href="<?= e(url('admin')) ?>"><?= e(__('nav.admin')) ?></a><?php endif; ?>
            <a class="nav-cart" href="<?= e(url('cart')) ?>"><?= e(__('nav.cart')) ?> <span class="cart-count"><?= (int)$cartCount ?></span></a>
            <?php if (currentUser()): ?>
                <a href="<?= e(url('profile')) ?>"><?= e(__('nav.profile')) ?></a>
                <form class="nav-logout" action="<?= e(url('logout')) ?>" method="post"><?= csrfField() ?><button class="link-button" type="submit"><?= e(__('nav.logout')) ?></button></form>
            <?php else: ?>
                <a href="<?= e(url('login')) ?>"><?= e(__('nav.signin')) ?></a>
                <a class="nav-signup" href="<?= e(url('register')) ?>"><?= e(__('nav.signup')) ?></a>
            <?php endif; ?>
        </nav>
        <form class="language-form" action="<?= e(url('language')) ?>" method="post">
            <?= csrfField() ?><input type="hidden" name="return" value="<?= e($_SERVER['REQUEST_URI'] ?? url()) ?>">
            <label class="sr-only" for="language-select"><?= e(__('language.label')) ?></label>
            <select id="language-select" name="language" aria-label="<?= e(__('language.label')) ?>">
                <?php foreach (getAvailableLanguages() as $code => $name): ?>
                    <option value="<?= e($code) ?>" <?= getCurrentLanguage() === $code ? 'selected' : '' ?>><?= e($name) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</header>
<main id="main-content">
    <?php foreach (takeFlashes() as $notice): ?>
        <div class="container"><div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?><button type="button" class="alert-close" aria-label="<?= e(__('a11y.close_notice')) ?>">×</button></div></div>
    <?php endforeach; ?>
