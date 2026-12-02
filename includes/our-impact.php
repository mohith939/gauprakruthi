<?php
/**
 * Gau Prakruthi Naturals — Section: Our Impact
 * Asymmetrical editorial composition with organic leaf masks & animated counters.
 */

$impactBase = (isset($impactAssetBase) && $impactAssetBase !== '')
    ? rtrim((string) $impactAssetBase, '/') . '/'
    : '';
$impactUrl = static function (string $filename) use ($impactBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $impactBase . implode('/', $segments);
};

$impactPrimaryImg = $impactUrl('The People.png');
$impactSecondaryImg = $impactUrl('Section-1BG.png');
$impactCtaHref = isset($impactCtaUrl) ? (string) $impactCtaUrl : '#story';

// Configurable impact metrics (reference figures; override $impactStats before include if needed)
$impactMetrics = isset($impactStats) && is_array($impactStats) ? $impactStats : [
    [
        'target' => 500,
        'suffix' => '+',
        'label'  => "Farming\nFamilies",
        'icon'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 10h14"/><path d="M7.5 10a4.5 4.5 0 0 1 9 0"/><path d="M8.5 13.5a3.5 3.5 0 0 0 7 0"/><path d="M6 21c.6-2.8 3.1-4.5 6-4.5s5.4 1.7 6 4.5"/></svg>',
    ],
    [
        'target' => 1200,
        'suffix' => '+',
        'label'  => "Acres of\nCultivation",
        'icon'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    ],
    [
        'target' => 15,
        'suffix' => '+',
        'label'  => "Rural\nCommunities",
        'icon'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7.5" r="2.5"/><path d="M7.5 20v-1.2a4.5 4.5 0 0 1 9 0V20"/><circle cx="5.5" cy="10" r="2"/><path d="M2.5 20v-.8A3.2 3.2 0 0 1 6 16"/><circle cx="18.5" cy="10" r="2"/><path d="M21.5 20v-.8A3.2 3.2 0 0 0 18 16"/></svg>',
    ],
];
?>

<section class="impact-section" id="our-impact" aria-labelledby="impactHeading">
  <!-- Organic Leaf ClipPaths -->
  <svg class="impact-clip-defs" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
      <clipPath id="impactLeafPrimary" clipPathUnits="objectBoundingBox">
        <path d="M 0.99 0.02 C 0.50 0.01, 0.14 0.34, 0.01 0.96 C 0.34 0.96, 0.64 0.80, 0.82 0.56 C 0.95 0.39, 0.99 0.20, 0.99 0.02 Z" />
      </clipPath>
      <clipPath id="impactLeafSecondary" clipPathUnits="objectBoundingBox">
        <path d="M 0.98 0.05 C 0.52 0.04, 0.18 0.34, 0.02 0.94 C 0.38 0.97, 0.72 0.80, 0.90 0.52 C 0.98 0.38, 0.99 0.20, 0.98 0.05 Z" />
      </clipPath>
    </defs>
  </svg>

  <div class="impact-container">
    <!-- Left / Editorial Header & Copy -->
    <div class="impact-intro-block">
      <div class="impact-eyebrow-row">
        <span class="impact-eyebrow">OUR IMPACT</span>
        <span class="impact-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h2 class="impact-heading" id="impactHeading">
        <span class="impact-line-mask">
          <span class="impact-line-text impact-line-1">Growing Goodness</span>
        </span>
        <span class="impact-line-mask">
          <span class="impact-line-text impact-line-2"><em>Beyond The Farm</em></span>
        </span>
      </h2>

      <p class="impact-description">
        Creating a positive difference for our farmers, communities and the land we all depend on.
      </p>
    </div>

    <!-- Right / Organic Leaf Visual Composition -->
    <div class="impact-visual-block">
      <div class="impact-leaf-primary">
        <img
          src="<?php echo htmlspecialchars($impactPrimaryImg, ENT_QUOTES, 'UTF-8'); ?>"
          alt="Elderly Indian farmer wearing a cream turban smiling in sunlit agricultural fields"
          class="impact-img-primary"
          loading="lazy"
          decoding="async"
        />
      </div>

      <div class="impact-leaf-secondary" aria-hidden="true">
        <img
          src="<?php echo htmlspecialchars($impactSecondaryImg, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="impact-img-secondary"
          loading="lazy"
          decoding="async"
        />
      </div>
    </div>

    <!-- Statistics & CTA -->
    <div class="impact-metrics-block">
      <div class="impact-stats-row">
        <?php foreach ($impactMetrics as $idx => $stat): ?>
          <?php if ($idx > 0): ?>
            <span class="impact-stat-divider" aria-hidden="true"></span>
          <?php endif; ?>
          <div class="impact-stat-item" style="--stat-delay: <?php echo 0.38 + ($idx * 0.12); ?>s;">
            <span class="impact-stat-icon"><?php echo $stat['icon']; ?></span>
            <div class="impact-stat-value">
              <span
                class="impact-counter"
                data-target="<?php echo (int) $stat['target']; ?>"
                data-suffix="<?php echo htmlspecialchars((string) $stat['suffix'], ENT_QUOTES, 'UTF-8'); ?>"
              >0<?php echo htmlspecialchars((string) $stat['suffix'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <p class="impact-stat-label"><?php echo nl2br(htmlspecialchars((string) $stat['label'], ENT_QUOTES, 'UTF-8')); ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="impact-cta-wrap">
        <a href="<?php echo htmlspecialchars($impactCtaHref, ENT_QUOTES, 'UTF-8'); ?>" class="impact-cta-btn">
          <span>Our Impact Story</span>
          <span class="impact-cta-arrow" aria-hidden="true">→</span>
        </a>
      </div>
    </div>
  </div>
</section>
