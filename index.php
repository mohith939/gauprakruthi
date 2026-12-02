<?php
/**
 * Gau Prakruthi Naturals — PHP Entry Point
 * Integrates the modular Our Promise section into the existing home page.
 */

$promiseAssetBase = '';
$impactAssetBase = '';
$differenceAssetBase = '';
$recipeAssetBase = '';
$noteAssetBase = '';
$footerAssetBase = '';

ob_start();
require_once __DIR__ . '/includes/our-difference.php';
require_once __DIR__ . '/includes/our-promise.php';
require_once __DIR__ . '/includes/our-impact.php';
require_once __DIR__ . '/includes/recipe-hero.php';
require_once __DIR__ . '/includes/note-from-nature.php';
$dynamicSectionsMarkup = ob_get_clean();

ob_start();
require_once __DIR__ . '/includes/footer.php';
$footerMarkup = ob_get_clean();

$html = file_get_contents(__DIR__ . '/index.html');
if ($html === false) {
    http_response_code(500);
    exit('Unable to load home page template.');
}

$html = str_replace(
    '</head>',
    "  <link rel=\"stylesheet\" href=\"assets/css/our-difference.css\">\n  <link rel=\"stylesheet\" href=\"assets/css/our-promise.css\">\n  <link rel=\"stylesheet\" href=\"assets/css/our-impact.css\">\n  <link rel=\"stylesheet\" href=\"assets/css/recipe-hero.css\">\n  <link rel=\"stylesheet\" href=\"assets/css/note-from-nature.css\">\n  <link rel=\"stylesheet\" href=\"assets/css/footer.css\">\n</head>",
    $html
);

$html = str_replace(
    '</main>',
    $dynamicSectionsMarkup . "\n  </main>\n" . $footerMarkup,
    $html
);

$html = str_replace(
    '</body>',
    "  <script src=\"https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js\" defer></script>\n  <script src=\"https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js\" defer></script>\n  <script src=\"assets/js/our-difference.js\" defer></script>\n  <script src=\"assets/js/our-promise.js\" defer></script>\n  <script src=\"assets/js/our-impact.js\" defer></script>\n  <script src=\"assets/js/recipe-hero.js\" defer></script>\n  <script src=\"assets/js/note-from-nature.js\" defer></script>\n  <script src=\"assets/js/footer.js\" defer></script>\n</body>",
    $html
);

$html = str_replace(
    ['href="#contact"', 'href="#shop"'],
    ['href="contact.php"', 'href="shop.php"'],
    $html
);

echo $html;
