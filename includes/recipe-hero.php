<?php
/**
 * Gau Prakruthi Naturals — Section: Animated Recipe Hero
 * "Simple Recipes, Natural Living."
 */

$recipeBase = (isset($recipeAssetBase) && $recipeAssetBase !== '')
    ? rtrim((string) $recipeAssetBase, '/') . '/'
    : '';
$recipeUrl = static function (string $filename) use ($recipeBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $recipeBase . implode('/', $segments);
};

$recipeBowlImg   = $recipeUrl('01_bowl_main.png');
$recipeScoopImg  = $recipeUrl('02_wooden_scoop.png');
$recipeGrainsImg = $recipeUrl('03_falling_grains.png');
$recipeLeafTop   = $recipeUrl('04_leaf_top.png');
$recipeLeafMid   = $recipeUrl('05_leaf_middle.png');
$recipeLeafBot   = $recipeUrl('06_leaf_bottom.png');
$recipeShadowImg = $recipeUrl('07_soft_ground_shadow.png');
$recipeCtaHref   = isset($recipeCtaUrl) ? (string) $recipeCtaUrl : '#shop';
?>

<section class="recipe-hero-section" id="recipe-hero" aria-labelledby="recipeHeroHeading">
  <div class="recipe-hero-container">

    <!-- Left Column: Editorial Copy -->
    <div class="recipe-hero-copy">
      <div class="recipe-eyebrow-row" data-recipe-reveal>
        <span class="recipe-eyebrow">FROM OUR KITCHEN</span>
        <span class="recipe-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h2 class="recipe-hero-heading" id="recipeHeroHeading">
        <span class="recipe-line-mask">
          <span class="recipe-line-inner" data-recipe-reveal>Simple Recipes,</span>
        </span>
        <span class="recipe-line-mask">
          <span class="recipe-line-inner recipe-heading-accent" data-recipe-reveal>Natural Living.</span>
        </span>
      </h2>

      <p class="recipe-hero-desc" data-recipe-reveal>
        Wholesome recipes, mindful tips and everyday inspiration from the world of natural food.
      </p>

      <div class="recipe-hero-cta-wrap" data-recipe-reveal>
        <a href="<?php echo htmlspecialchars($recipeCtaHref, ENT_QUOTES, 'UTF-8'); ?>" class="recipe-cta-btn">
          <span>EXPLORE RECIPES &amp; JOURNAL</span>
          <span class="recipe-cta-arrow" aria-hidden="true">→</span>
        </a>
      </div>
    </div>

    <!-- Right Column: Animated Food Composition -->
    <div class="recipe-hero-visual">
      <div
        class="recipe-stage"
        data-recipe-stage
        data-grain-src="<?php echo htmlspecialchars($recipeGrainsImg, ENT_QUOTES, 'UTF-8'); ?>"
      >
        <!-- Soft Ground Shadow -->
        <img
          src="<?php echo htmlspecialchars($recipeShadowImg, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="recipe-shadow-img"
          aria-hidden="true"
          loading="lazy"
          decoding="async"
        />

        <!-- Gravity-Driven Falling Millet Grain Canvas -->
        <canvas class="recipe-grain-canvas" data-recipe-canvas aria-hidden="true"></canvas>

        <!-- Main Wooden Bowl -->
        <div class="recipe-bowl-wrap" data-recipe-bowl>
          <img
            src="<?php echo htmlspecialchars($recipeBowlImg, ENT_QUOTES, 'UTF-8'); ?>"
            alt="Wooden bowl filled with freshly cooked golden millet and curry leaves"
            class="recipe-bowl-img"
            loading="eager"
            decoding="async"
          />
        </div>

        <!-- Wooden Scoop Above -->
        <div class="recipe-scoop-wrap" data-recipe-scoop>
          <img
            src="<?php echo htmlspecialchars($recipeScoopImg, ENT_QUOTES, 'UTF-8'); ?>"
            alt="Wooden scoop pouring golden millet grains"
            class="recipe-scoop-img"
            loading="eager"
            decoding="async"
          />
        </div>

        <!-- Floating Green Leaves -->
        <img
          src="<?php echo htmlspecialchars($recipeLeafTop, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="recipe-leaf recipe-leaf-top"
          data-recipe-leaf="0"
          aria-hidden="true"
          loading="lazy"
          decoding="async"
        />
        <img
          src="<?php echo htmlspecialchars($recipeLeafMid, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="recipe-leaf recipe-leaf-mid"
          data-recipe-leaf="1"
          aria-hidden="true"
          loading="lazy"
          decoding="async"
        />
        <img
          src="<?php echo htmlspecialchars($recipeLeafBot, ENT_QUOTES, 'UTF-8'); ?>"
          alt=""
          class="recipe-leaf recipe-leaf-bot"
          data-recipe-leaf="2"
          aria-hidden="true"
          loading="lazy"
          decoding="async"
        />
      </div>
    </div>

  </div>
</section>
