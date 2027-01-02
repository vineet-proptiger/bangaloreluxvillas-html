<?php
/* ===============================================================
   SINGLE SOURCE OF TRUTH — PROJECT CONFIG & BACKEND SETTINGS
   Change values here and they reflect across the entire website.
   NOTE: Backend / CRM / Sheet / Cookie settings match original config.js
=============================================================== */

// 1. Project Identity & Display Constants
define('PROJECT_NAME', 'Shriram Bannerghatta Villament');
define('PROJECT_SHORT_NAME', 'Bannerghatta Villament');
define('DEVELOPER_NAME', 'Shriram Properties');
define('PROJECT_TAGLINE', 'Bannerghatta Road, South Bangalore');
define('PROJECT_LOCATION', 'Bannerghatta Road, Bangalore');
define('PROJECT_CONFIG', 'Luxe 4 & 5 BHK Villaments');
define('PROJECT_STATUS', 'EOI Window Opens');
define('PROJECT_PRICE', '₹3.25 Cr* Onwards');
define('RERA_NO', 'Coming Soon');

// 2. Original Backend API, CRM & Google Sheet Settings (PRESERVED)
define('PROJECT_ID', '3528546');
define('CITY_ID', '2');
define('CITY_DISPLAY', 'Bangalore');
define('CITY_SLUG', 'bangalore');
define('SHEET_NAME', 'Bangalore');
define('SECRET_KEY', '6c7f9ad8b2a1e0f4d5a8c0b9f6e2a4d190');
define('SHEET_WEBHOOK', 'https://script.google.com/macros/s/AKfycbw2MGrCI0lVGZZD049RrqM52ubNIHHZLzuk7mIg9KMVacJREV9sw05jnPMvT5OeNtWt/exec');
define('PROPTIGER_URL', 'https://www.proptiger.com/data/v1/entity/enquiry');

// 3. Domain & URLs (PRESERVED)
define('DOMAIN_NAME', 'https://bangaloreluxuryvillas.co.in/shriram-bannerghatta-villaments');
define('SITE_URL', DOMAIN_NAME);
define('BASE_URL', rtrim(DOMAIN_NAME, '/'));

// 4. Calling, WhatsApp & GTM (PRESERVED)
define('CALL_NUMBER', '919718344024');
define('CALL_DISPLAY', '+91 9718344024');
define('WHATSAPP_NO', '919560582493');
define(
    'WHATSAPP_URL',
    'https://wa.me/' . WHATSAPP_NO . '?text=' . rawurlencode('Hi i am interested in ' . PROJECT_NAME)
);
define('GTM_ID', 'GTM-575H8R87');

// 5. Global Sticky Buttons
$GLOBAL_BUTTONS = [
    'mobileCall'     => 'Call Now',
    'mobileEnquire'  => 'Enquire Now',
    'mobileWhatsApp' => 'WhatsApp',
];

// 6. Theme colors, typography & button sizes are managed ONLY in css/global.css (:root at top).

// 7. Static Asset Paths (Single place to swap Logo / Hero / Overview / Icons)
define('LOGO_DARK', 'images/logo/logo.webp');
define('LOGO_LIGHT', 'images/logo/logo.webp');
define('FAVICON_PNG', 'images/favicon/fav.webp');
define('APPLE_ICON', 'images/favicon/fav.webp');
define('HERO_IMAGE', file_exists(__DIR__ . '/images/hero/banner1.webp') ? 'images/hero/banner1.webp' : getFirstImage('images/hero', 'images/hero/banner1.webp'));
define('HERO_IMAGE_MOBILE', file_exists(__DIR__ . '/images/hero/smDevice.webp') ? 'images/hero/smDevice.webp' : HERO_IMAGE);
define('OVERVIEW_IMAGE', file_exists(__DIR__ . '/images/overview/overview.webp') ? 'images/overview/overview.webp' : getFirstImage('images/overview', HERO_IMAGE));
define('OFFICES_IMAGE', file_exists(__DIR__ . '/images/highlight/highlight.webp') ? 'images/highlight/highlight.webp' : getFirstImage('images/highlight', OVERVIEW_IMAGE));
define('VIRTUAL_VISIT_IMAGE', getFirstImage('images/virtual-visit', 'images/virtual-visit/interior-living-marble.webp'));

/* ===============================================================
   HELPER FUNCTIONS (Auto-discovery like solpp, cleaned & safe)
=============================================================== */

/**
 * Safely escape HTML output.
 */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Auto-load all image files from a folder (sorted alphabetically).
 * Adding a new image into images/amenities/ or images/gallery/ automatically reflects on site.
 */
function getImagesFromFolder(string $relativeFolder): array
{
    $absFolder = __DIR__ . '/' . trim($relativeFolder, '/');
    if (!is_dir($absFolder)) {
        return [];
    }

    $files = glob($absFolder . '/*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (!$files) {
        return [];
    }

    sort($files, SORT_NATURAL | SORT_FLAG_CASE);
    $relFolder = trim($relativeFolder, '/');

    return array_map(static function (string $filePath) use ($relFolder): string {
        return $relFolder . '/' . basename($filePath);
    }, $files);
}

/**
 * Return the first image found in a folder, or a fallback path.
 */
function getFirstImage(string $relativeFolder, string $fallback = ''): string
{
    $imgs = getImagesFromFolder($relativeFolder);
    return $imgs[0] ?? $fallback;
}

/**
 * Convert an image filename directly into its caption (exact filename without extension).
 * Example: "Clubhouse.webp" -> "Clubhouse", "Swimming_Pool-View.webp" -> "Swimming Pool View"
 */
function formatImageCaption(string $path, array $customCaptions = []): string
{
    $name = pathinfo(basename($path), PATHINFO_FILENAME);
    $name = str_replace(['-', '_'], ' ', $name);
    $name = trim((string)preg_replace('/\s+/', ' ', $name));

    return $name !== '' ? $name : PROJECT_NAME;
}

/**
 * Print PHP config bridge into window.* so existing formMeta.js,
 * dataLayer.js & form-integration.js work with ZERO changes.
 */
function renderJsConfigBridge(array $globalButtons): string
{
    $payload = [
        'PROJECT_ID'         => PROJECT_ID,
        'PROJECT_NAME'       => PROJECT_NAME,
        'PROJECT_SHORT_NAME' => PROJECT_SHORT_NAME,
        'DEVELOPER_NAME'     => DEVELOPER_NAME,
        'CITY_ID'            => CITY_ID,
        'CITY_DISPLAY'       => CITY_DISPLAY,
        'CITY_SLUG'          => CITY_SLUG,
        'PROJECT_LOCATION'   => PROJECT_LOCATION,
        'PROJECT_PRICE'      => PROJECT_PRICE,
        'PROJECT_CONFIG'     => PROJECT_CONFIG,
        'PROJECT_STATUS'     => PROJECT_STATUS,
        'RERA_NO'            => RERA_NO,
        'SHEET_NAME'         => SHEET_NAME,
        'SECRET_KEY'         => SECRET_KEY,
        'SHEET_WEBHOOK'      => SHEET_WEBHOOK,
        'PROPTIGER_URL'      => PROPTIGER_URL,
        'DOMAIN_NAME'        => DOMAIN_NAME,
        'SITE_URL'           => SITE_URL,
        'BASE_URL'           => BASE_URL,
        'LOGO_IMAGE'         => LOGO_DARK,
        'CALL_NO'            => CALL_NUMBER,
        'CALL_DISPLAY'       => CALL_DISPLAY,
        'WHATSAPP_NO'        => WHATSAPP_NO,
        'WHATSAPP_URL'       => WHATSAPP_URL,
        'GTM_ID'             => GTM_ID,
        'GLOBAL_BUTTONS'     => $globalButtons,
    ];

    $lines = [];
    foreach ($payload as $key => $val) {
        $lines[] = 'window.' . $key . ' = ' . json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';
    }
    $lines[] = 'window._cLink = window.WHATSAPP_URL;';
    $lines[] = 'window.applyProjectConfig = window.applyProjectConfig || function(){};';

    return implode("\n    ", $lines);
}
