<?php
/**
 * Gau Prakruthi Naturals — Single Product Page
 */

$productAssetBase = '';
$footerAssetBase = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Product Details — Gau Prakruthi Naturals</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="assets/css/product-page.css">
  <link rel="stylesheet" href="assets/css/footer.css">
</head>
<body>
  <header class="navbar" id="navbar">
    <div class="nav-container">
      <a href="index.php" class="brand-logo" aria-label="Gau Prakruthi Naturals Homepage">
        <div class="brand-lockup">
          <div class="emblem-frame">
            <img src="logo.png" alt="Gau Prakruthi Emblem" class="emblem-crop">
          </div>
          <div class="brand-text-block">
            <span class="brand-title">Gau Prakruthi<span class="brand-tm">TM</span></span>
            <span class="brand-subtitle">NATURALS</span>
          </div>
        </div>
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="index.php" class="nav-link">Home</a>
        <a href="shop.php" class="nav-link active">
          <span>Shop</span>
          <span class="nav-active-pill" aria-hidden="true"></span>
        </a>
        <a href="index.php#gau-difference" class="nav-link">Our Farm</a>
        <a href="index.php#story" class="nav-link">Our Story</a>
        <a href="contact.php" class="nav-link">Contact</a>
      </nav>

      <div class="nav-utilities">
        <span class="utility-divider" aria-hidden="true">|</span>
        <a href="cart.php" class="utility-btn cart-btn" aria-label="Shopping Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
          <span class="cart-badge">0</span>
        </a>
      </div>

      <button class="nav-toggle" aria-label="Toggle navigation menu" id="navToggle" aria-expanded="false">
        <span class="hamburger-bar bar-1"></span>
        <span class="hamburger-bar bar-2"></span>
        <span class="hamburger-bar bar-3"></span>
      </button>
    </div>
  </header>

  <div class="mobile-nav-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer-inner">
      <div class="mobile-nav-links">
        <a href="index.php" class="mobile-nav-link">Home</a>
        <a href="shop.php" class="mobile-nav-link active">Shop</a>
        <a href="index.php#gau-difference" class="mobile-nav-link">Our Farm</a>
        <a href="index.php#story" class="mobile-nav-link">Our Story</a>
        <a href="contact.php" class="mobile-nav-link">Contact</a>
      </div>
    </div>
  </div>

  <main>
    <?php require_once __DIR__ . '/includes/product-detail-content.php'; ?>
  </main>

  <?php require_once __DIR__ . '/includes/footer.php'; ?>

  <script src="script.js" defer></script>
  <script src="assets/js/product-page.js" defer></script>
  <script src="assets/js/footer.js" defer></script>
</body>
</html>
