<?php
/**
 * Gau Prakruthi Naturals — Section: Our Promise (Scroll-Driven Storytelling)
 * Modular PHP template included via require_once / include.
 */

$promiseBase = (isset($promiseAssetBase) && $promiseAssetBase !== '')
    ? rtrim((string) $promiseAssetBase, '/') . '/'
    : '';
$promiseUrl = static function (string $filename) use ($promiseBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $promiseBase . implode('/', $segments);
};

$promiseBg = $promiseUrl('ourpromisebg.png');

$promiseStages = [
    [
        'number'      => '01',
        'title'       => 'Carefully Selected',
        'description' => 'The finest produce from our farms and trusted farming communities.',
        'image'       => $promiseUrl('carefully selected.png'),
        'alt'         => 'Farmer hands cradling golden harvested paddy stalks in sunlit fields',
        'eager'       => true,
    ],
    [
        'number'      => '02',
        'title'       => 'Thoughtfully Prepared',
        'description' => 'Carefully cleaned, sorted and handled to preserve the natural goodness of every harvest.',
        'image'       => $promiseUrl('thoughtfully prepared.png'),
        'alt'         => 'Artisan hands gently sorting and winnowing natural rice grains in a bamboo basket',
        'eager'       => false,
    ],
    [
        'number'      => '03',
        'title'       => 'Ready for Your Home',
        'description' => 'Thoughtfully packed and delivered to your doorstep, with the same care from farm to home.',
        'image'       => $promiseUrl('ready for your home.png'),
        'alt'         => 'Gau Prakruthi Naturals Little Millet kraft pouch beside a wooden bowl of millet',
        'eager'       => false,
    ],
];

$promisePillars = [
    [
        'label' => 'Naturally Grown',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    ],
    [
        'label' => 'Quality Checked',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.8l2.2 1.6 2.7-.2 1.1 2.5 2.4 1.2-.3 2.7 1.5 2.2-1.5 2.2.3 2.7-2.4 1.2-1.1 2.5-2.7-.2L12 21.2l-2.2-1.6-2.7.2-1.1-2.5-2.4-1.2.3-2.7L2.4 12l1.5-2.2-.3-2.7 2.4-1.2 1.1-2.5 2.7.2L12 2.8z"/><path d="M9 12.2l2.1 2.1 4.1-4.3"/></svg>',
    ],
    [
        'label' => 'Thoughtful Packaging',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="M3.27 6.96L12 12.01l8.73-5.05"/><path d="M12 22.08V12"/><path d="M7.5 4.27l9 5.15"/></svg>',
    ],
];
?>

<section class="promise-section" id="our-promise" aria-labelledby="promiseHeading">
  <!-- Scroll-Driven Sticky Storytelling Stage -->
  <div class="promise-scroll-track" data-promise-track>
    <div class="promise-sticky-viewport">

      <!-- Shared Editorial Background -->
      <div class="promise-bg-layer" aria-hidden="true">
        <img
          src="<?php echo htmlspecialchars($promiseBg, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="promise-bg-img"
          loading="eager"
          decoding="async"
        />
        <div class="promise-bg-veil"></div>
      </div>

      <div class="promise-container">
        <!-- Section Introduction -->
        <header class="promise-intro">
          <div class="promise-eyebrow-row">
            <span class="promise-eyebrow-line" aria-hidden="true"></span>
            <span class="promise-eyebrow">OUR PROMISE</span>
            <span class="promise-eyebrow-line" aria-hidden="true"></span>
          </div>
          <h2 class="promise-heading" id="promiseHeading">
            The Promise Behind <em class="promise-heading-accent">Every Product.</em>
          </h2>
          <p class="promise-lead">
            From the way we source to the way we pack, every step is guided by care, purity and a deep respect for nature.
          </p>
        </header>

        <!-- Mobile-only compact stepper -->
        <div class="promise-mobile-stepper" role="tablist" aria-label="Our Promise stages">
          <div class="promise-mobile-rail" aria-hidden="true">
            <span class="promise-mobile-fill" data-promise-mobile-line></span>
          </div>
          <?php foreach ($promiseStages as $index => $stage): ?>
            <button
              type="button"
              class="promise-mobile-node<?php echo $index === 0 ? ' is-active' : ''; ?>"
              data-promise-step="<?php echo $index; ?>"
              role="tab"
              aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
              aria-label="Stage <?php echo htmlspecialchars($stage['number'], ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($stage['title'], ENT_QUOTES, 'UTF-8'); ?>"
            >
              <span class="promise-mobile-dot" aria-hidden="true"></span>
            </button>
          <?php endforeach; ?>
        </div>

        <!-- 3-Position Sequential Triptych Stage -->
        <div class="promise-triptych">
          <!-- Curved Connecting Line (Desktop / Tablet) -->
          <svg
            class="promise-connector-svg"
            viewBox="0 0 900 120"
            fill="none"
            preserveAspectRatio="none"
            aria-hidden="true"
          >
            <path
              class="promise-connector-base"
              d="M 150 75 Q 300 22 450 75 Q 600 22 750 75"
              stroke="rgba(196, 163, 107, 0.45)"
              stroke-width="1.5"
              stroke-linecap="round"
            />
            <path
              class="promise-connector-progress"
              data-promise-curve
              d="M 150 75 Q 300 22 450 75 Q 600 22 750 75"
              stroke="#A4532E"
              stroke-width="1.75"
              stroke-linecap="round"
            />
          </svg>

          <?php foreach ($promiseStages as $index => $stage): ?>
            <article
              class="promise-stage-col<?php echo $index === 0 ? ' is-active is-revealed' : ''; ?>"
              data-promise-col="<?php echo $index; ?>"
            >
              <div class="promise-col-num-wrap">
                <span class="promise-col-num"><?php echo htmlspecialchars($stage['number'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="promise-col-underline" aria-hidden="true"></span>
              </div>

              <div class="promise-arch-frame">
                <img
                  src="<?php echo htmlspecialchars($stage['image'], ENT_QUOTES, 'UTF-8'); ?>"
                  alt="<?php echo htmlspecialchars($stage['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                  class="promise-arch-img"
                  loading="<?php echo $stage['eager'] ? 'eager' : 'lazy'; ?>"
                  decoding="async"
                />
              </div>

              <div class="promise-col-copy">
                <h3 class="promise-stage-title">
                  <?php echo htmlspecialchars($stage['title'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p class="promise-stage-desc">
                  <?php echo htmlspecialchars($stage['description'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </div>

  <!-- Minimal Information Strip (Released After Sticky Stage) -->
  <div class="promise-pillars-strip">
    <div class="promise-pillars-inner">
      <?php foreach ($promisePillars as $pIdx => $pillar): ?>
        <?php if ($pIdx > 0): ?>
          <span class="promise-pillar-divider" aria-hidden="true"></span>
        <?php endif; ?>
        <div class="promise-pillar">
          <span class="promise-pillar-icon"><?php echo $pillar['icon']; ?></span>
          <span class="promise-pillar-label"><?php echo htmlspecialchars($pillar['label'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
