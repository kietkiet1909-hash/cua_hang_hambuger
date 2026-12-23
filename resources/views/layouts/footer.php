</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand"><a class="brand brand-light" href="<?= e(url('home')) ?>"><span class="brand-mark" aria-hidden="true">B<span>&</span>B</span><span class="brand-copy"><strong>Bun <i>&</i> Beyond</strong><small><?= e(__('brand.tagline')) ?></small></span></a><p><?= e(__('footer.note')) ?></p></div>
        <div><h2><?= e(__('footer.links')) ?></h2><a href="<?= e(url('menu')) ?>"><?= e(__('nav.menu')) ?></a><a href="<?= e(url('about')) ?>"><?= e(__('nav.about')) ?></a><a href="<?= e(url('cart')) ?>"><?= e(__('nav.cart')) ?></a></div>
        <div><h2><?= e(__('footer.contact')) ?></h2><a href="tel:+842838221122">+84 28 3822 1122</a><p><?= e(__('home.address')) ?></p><p><?= e(__('home.hours')) ?></p></div>
    </div>
    <div class="container footer-bottom"><span><?= e(__('footer.rights', ['year' => date('Y')])) ?></span><a href="<?= e(url('login')) ?>"><?= e(__('nav.signin')) ?></a></div>
</footer>
</body>
</html>
