<?php
require_once __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /
Disallow: /config.php
Disallow: /form.php
Disallow: /includes/

Sitemap: <?= rtrim(SITE_URL, '/') ?>/sitemap.xml
