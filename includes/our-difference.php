<?php
/**
 * Gau Prakruthi Naturals — Section: The Gau Prakruthi Difference
 * Pinned GSAP ScrollTrigger Editorial Experience matching reference layout.
 */

$diffBase = (isset($differenceAssetBase) && $differenceAssetBase !== '')
    ? rtrim((string) $differenceAssetBase, '/') . '/'
    : '';
$diffUrl = static function (string $filename) use ($diffBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $diffBase . implode('/', $segments);
};

$diffRootedImg   = $diffUrl('differencerooted.png');
$diffSourcingImg = $diffUrl('difference sourcing.png');
$diffQualityMain = $diffUrl('difference quality.png');
$diffQualityImg  = $diffUrl('difference care in every step.png');
$diffTradThumb   = $diffUrl('difference rooted in tradition.png');
$diffSourcThumb  = $diffUrl('carefully selected.png');

$diffChapters = [
    [
        'num'     => '01',
        'subline' => 'IN NATURE AND TRADITION',
        'title'   => "ROOTED IN\nTRADITION",
        'desc'    => 'Inspired by generational farming wisdom and a deep respect for the land.',
        'thumb'   => $diffTradThumb,
        'alt'     => 'Farmer tending green crops in warm sunlight',
        'isHands' => false,
    ],
    [
        'num'     => '02',
        'subline' => 'THOUGHTFULLY SOURCED',
        'title'   => "THOUGHTFUL\nSOURCING",
        'desc'    => 'We source our produce directly from our farms and trusted farming communities.',
        'thumb'   => $diffSourcThumb,
        'alt'     => 'Farmer hands holding harvested golden paddy grains',
        'isHands' => false,
    ],
    [
        'num'     => '03',
        'subline' => 'QUALITY AT SOURCE',
        'title'   => "CARE IN\nEVERY STEP",
        'desc'    => 'From cleaning and sorting to thoughtful packing, we handle every step with care.',
        'thumb'   => $diffQualityImg,
        'alt'     => 'Woman inspecting natural grains in a woven bamboo tray',
        'isHands' => false,
    ],
];
?>

<section class="difference-section" id="gau-difference" aria-labelledby="differenceHeading">
  <div class="difference-scroll-track" data-diff-track>
  <div class="difference-pin-stage" data-diff-pin>
    <div class="difference-shell">

      <!-- Top Header Split -->
      <header class="difference-header">
        <div class="difference-header-left">
          <div class="difference-eyebrow-row">
            <span class="difference-eyebrow">THE GAU PRAKRUTHI DIFFERENCE</span>
            <span class="difference-eyebrow-line" aria-hidden="true"></span>
          </div>
          <h2 class="difference-main-title" id="differenceHeading">
            Why Choose<br>Gau Prakruthi?
          </h2>
        </div>

        <div class="difference-header-right">
          <p class="difference-header-quote">
            A blend of tradition, thoughtful sourcing and careful handling — bringing you natural, wholesome produce you can trust.
          </p>
        </div>
      </header>

      <!-- Center Pinned Stage with Left Vertical 01-02-03 Stepper -->
      <div class="difference-center-band">
        <nav class="difference-v-stepper" aria-label="Story chapters">
          <span class="difference-v-line" aria-hidden="true"></span>
          <?php foreach ($diffChapters as $idx => $ch): ?>
            <button
              type="button"
              class="difference-v-dot<?php echo $idx === 0 ? ' is-active' : ''; ?>"
              data-diff-pill="<?php echo $idx; ?>"
              aria-current="<?php echo $idx === 0 ? 'step' : 'false'; ?>"
              aria-label="Chapter <?php echo htmlspecialchars($ch['num'], ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($ch['subline'], ENT_QUOTES, 'UTF-8'); ?>"
            >
              <span><?php echo htmlspecialchars($ch['num'], ENT_QUOTES, 'UTF-8'); ?></span>
            </button>
          <?php endforeach; ?>
        </nav>

        <div class="difference-stage">
          <!-- Chapter 01: ROOTED -->
          <div class="diff-chapter diff-chapter-1 is-active" data-diff-chapter="0">
            <img
              src="<?php echo htmlspecialchars($diffRootedImg, ENT_QUOTES, 'UTF-8'); ?>"
              alt="ROOTED — Farmer tending green crops in sunset light"
              class="diff-composite-img diff-img-rooted"
              loading="eager"
              decoding="async"
            />
          </div>

          <!-- Chapter 02: SOURCING -->
          <div class="diff-chapter diff-chapter-2" data-diff-chapter="1">
            <img
              src="<?php echo htmlspecialchars($diffSourcingImg, ENT_QUOTES, 'UTF-8'); ?>"
              alt="SOURCING — Farmer hands holding freshly harvested golden grains"
              class="diff-composite-img diff-img-sourcing"
              loading="lazy"
              decoding="async"
            />
          </div>

          <!-- Chapter 03: QUALITY AT SOURCE -->
          <div class="diff-chapter diff-chapter-3" data-diff-chapter="2">
            <img
              src="<?php echo htmlspecialchars($diffQualityMain, ENT_QUOTES, 'UTF-8'); ?>"
              alt="QUALITY AT SOURCE — Woman inspecting natural grains"
              class="diff-composite-img diff-img-quality"
              loading="lazy"
              decoding="async"
            />
          </div>
        </div>
      </div>

      <!-- Centered Subline Rule -->
      <div class="difference-subline-row">
        <span class="difference-subline-rule" aria-hidden="true"></span>
        <span class="difference-subline-text" data-diff-subline aria-live="polite">IN NATURE AND TRADITION</span>
        <span class="difference-subline-rule" aria-hidden="true"></span>
      </div>

      <!-- Bottom 3-Column Feature Strip -->
      <div class="difference-pillars">
        <?php foreach ($diffChapters as $idx => $ch): ?>
          <article
            class="diff-pillar<?php echo $idx === 0 ? ' is-active' : ''; ?>"
            data-diff-pillar="<?php echo $idx; ?>"
            tabindex="0"
            role="button"
          >
            <div class="diff-pillar-thumb<?php echo $ch['isHands'] ? ' is-hands' : ''; ?>">
              <img
                src="<?php echo htmlspecialchars($ch['thumb'], ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($ch['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                loading="lazy"
                decoding="async"
              />
            </div>
            <div class="diff-pillar-body">
              <span class="diff-pillar-num"><?php echo htmlspecialchars($ch['num'], ENT_QUOTES, 'UTF-8'); ?></span>
              <h3 class="diff-pillar-title"><?php echo nl2br(htmlspecialchars($ch['title'], ENT_QUOTES, 'UTF-8')); ?></h3>
              <span class="diff-pillar-rule" aria-hidden="true"></span>
              <p class="diff-pillar-desc"><?php echo htmlspecialchars($ch['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
  </div>
</section>
