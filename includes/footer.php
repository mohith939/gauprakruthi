<?php
/**
 * Gau Prakruthi Naturals — Site Footer
 * Upper sunlit meadow banner + deep forest-green wave footer + Finstics credit badge.
 */

$footerBase = (isset($footerAssetBase) && $footerAssetBase !== '')
    ? rtrim((string) $footerAssetBase, '/') . '/'
    : '';
$footerUrl = static function (string $filename) use ($footerBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $footerBase . implode('/', $segments);
};

$footerPastureBg   = $footerUrl('Section-1BG.png');
$footerBrandLogo   = $footerUrl('logo.png');
$footerFinsticsLogo = $footerUrl('assets/images/finstics-logo.png');
$currentYear       = date('Y');

$quickLinks = [
    ['label' => 'Our Story', 'href' => '#story'],
    ['label' => 'Recipes & Journal', 'href' => '#recipe-hero'],
    ['label' => 'Our Products', 'href' => '#products'],
    ['label' => 'The Gau Prakruthi Difference', 'href' => '#gau-difference'],
    ['label' => 'Our Promise', 'href' => '#our-promise'],
    ['label' => 'Track Your Order', 'href' => 'track-order.php'],
];

$promiseItems = [
    [
        'label' => '100% Natural',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    ],
    [
        'label' => 'No Chemicals',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>',
    ],
    [
        'label' => 'Holistic Wellness',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
    ],
    [
        'label' => 'Sustainable Farming',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8Z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2Z"/></svg>',
    ],
];
?>

<footer class="gp-footer" id="contact" aria-label="Site Footer">
  <!-- Upper Sunlit Pasture Banner -->
  <div class="gp-footer-pasture">
    <img
      src="<?php echo htmlspecialchars($footerPastureBg, ENT_QUOTES, 'UTF-8'); ?>"
      alt=""
      class="gp-footer-pasture-img"
      aria-hidden="true"
      loading="lazy"
      decoding="async"
    />
    <div class="gp-footer-pasture-veil" aria-hidden="true"></div>

    <div class="gp-footer-banner-content">
      <h2 class="gp-footer-banner-title">
        Together for a
        <em class="gp-footer-banner-accent">Healthier Tomorrow</em>
      </h2>
      <p class="gp-footer-banner-sub">Pure food. Pure life. A greener planet.</p>
      <div class="gp-footer-banner-divider" aria-hidden="true">
        <span class="gp-banner-rule"></span>
        <svg class="gp-banner-leaf" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
        </svg>
        <span class="gp-banner-rule"></span>
      </div>
    </div>

    <!-- Organic Forest-Green Wave Transition -->
    <svg
      class="gp-footer-wave"
      viewBox="0 0 1440 90"
      preserveAspectRatio="none"
      aria-hidden="true"
    >
      <path d="M0,48 C280,96 560,12 880,44 C1140,70 1320,38 1440,22 L1440,90 L0,90 Z" fill="#133220" />
    </svg>
  </div>

  <!-- Deep Forest-Green Main Footer Body -->
  <div class="gp-footer-body">
    <div class="gp-footer-container">

      <div class="gp-footer-grid">
        <!-- Column 1: Brand Highlight + Socials -->
        <div class="gp-footer-col gp-footer-brand-col">
          <a href="#heroSection" class="gp-footer-brand-lockup" aria-label="Gau Prakruthi Naturals Home">
            <span class="gp-footer-emblem-ring">
              <img
                src="<?php echo htmlspecialchars($footerBrandLogo, ENT_QUOTES, 'UTF-8'); ?>"
                alt="Gau Prakruthi Naturals Emblem"
                class="gp-footer-emblem-img"
                loading="lazy"
                decoding="async"
              />
            </span>
            <span class="gp-footer-brand-text">
              <span class="gp-footer-brand-name">GAU PRAKRUTHI</span>
              <span class="gp-footer-brand-sub">NATURALS</span>
            </span>
          </a>

          <p class="gp-footer-brand-desc">
            Bringing you natural, wholesome and traditional food products, inspired by the wisdom of our land.
          </p>

          <div class="gp-footer-socials" aria-label="Social Media">
            <a href="#" class="gp-social-btn" aria-label="Instagram">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
            </a>
            <a href="#" class="gp-social-btn" aria-label="YouTube">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/></svg>
            </a>
            <a href="#" class="gp-social-btn" aria-label="Facebook">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" class="gp-social-btn" aria-label="LinkedIn">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="gp-footer-col">
          <h3 class="gp-footer-col-title">Quick Links</h3>
          <ul class="gp-footer-links">
            <?php foreach ($quickLinks as $link): ?>
              <li>
                <a href="<?php echo htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>" class="gp-footer-link">
                  <span><?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="gp-link-arrow" aria-hidden="true">→</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Column 3: Our Promise -->
        <div class="gp-footer-col">
          <h3 class="gp-footer-col-title">Our Promise</h3>
          <ul class="gp-footer-promises">
            <?php foreach ($promiseItems as $item): ?>
              <li class="gp-footer-promise-item">
                <span class="gp-promise-icon"><?php echo $item['icon']; ?></span>
                <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Column 4: Stay Connected -->
        <div class="gp-footer-col">
          <h3 class="gp-footer-col-title">Stay Connected</h3>
          <p class="gp-footer-newsletter-desc">
            Get healthy living tips, new recipes and exclusive updates.
          </p>
          <form class="gp-newsletter-form" id="gpNewsletterForm" novalidate>
            <label for="gpNewsletterEmail" class="sr-only">Your Email Address</label>
            <span class="gp-newsletter-mail-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <input
              type="email"
              id="gpNewsletterEmail"
              name="email"
              placeholder="Your Email Address"
              required
              autocomplete="email"
              class="gp-newsletter-input"
            />
            <button type="submit" class="gp-newsletter-submit" aria-label="Subscribe to newsletter">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </form>
          <p class="gp-newsletter-status" id="gpNewsletterStatus" aria-live="polite"></p>
        </div>
      </div>

      <!-- Highlighted Designed by Finstics Strip (Above Bottom Divider) -->
      <div class="gp-finstics-showcase">
        <div class="gp-finstics-highlight">
          <span class="gp-finstics-kicker">Designed &amp; Crafted by</span>
          <span class="gp-finstics-logo-pill">
            <img
              src="<?php echo htmlspecialchars($footerFinsticsLogo, ENT_QUOTES, 'UTF-8'); ?>"
              alt="Finstics"
              class="gp-finstics-logo-img"
              loading="lazy"
              decoding="async"
            />
          </span>
        </div>
      </div>

      <!-- Bottom Bar: Copyright & Legal -->
      <div class="gp-footer-bottom">
        <p class="gp-footer-copy">
          &copy; <?php echo htmlspecialchars($currentYear, ENT_QUOTES, 'UTF-8'); ?> Gau Prakruthi Naturals. All rights reserved.
        </p>

        <div class="gp-footer-legal">
          <a href="#our-promise">Privacy Policy</a>
          <span aria-hidden="true">|</span>
          <a href="#our-promise">Terms &amp; Conditions</a>
          <span aria-hidden="true">|</span>
          <a href="#shop">Shipping Policy</a>
        </div>
      </div>

    </div>
  </div>
</footer>
