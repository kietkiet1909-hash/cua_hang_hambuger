<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/app.php';

$base = APP_URL !== '' ? APP_URL : 'http://localhost' . BASE_URL;
$routes = ['home', 'menu', 'about'];
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($routes as $route) {
    foreach (getAvailableLanguages() as $language => $_name) {
        $loc = $base . '/index.php?' . http_build_query(['r' => $route, 'lang' => $language]);
        echo '<url><loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
        foreach (getAvailableLanguages() as $alternate => $_alternateName) {
            $href = $base . '/index.php?' . http_build_query(['r' => $route, 'lang' => $alternate]);
            echo '<xhtml:link rel="alternate" hreflang="' . htmlspecialchars($alternate, ENT_QUOTES, 'UTF-8') . '" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"/>';
        }
        echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($base . '/index.php?' . http_build_query(['r' => $route, 'lang' => 'vi']), ENT_QUOTES, 'UTF-8') . '"/>';
        echo '</url>' . "\n";
    }
}
echo '</urlset>';
