<?php
/**
 * Gau Prakruthi Naturals — Section: A Note From Nature
 * Editorial newsletter invitation placed directly above the site footer.
 */

$noteBase = (isset($noteAssetBase) && $noteAssetBase !== '')
    ? rtrim((string) $noteAssetBase, '/') . '/'
    : '';
$noteUrl = static function (string $filename) use ($noteBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $noteBase . implode('/', $segments);
};

$noteBowlImg = $noteUrl('a note from nature bowl.png');
?>

<section class="note-nature-section" id="note-from-nature" aria-labelledby="noteNatureHeading">
  <div class="note-sunlight-wash" aria-hidden="true"></div>

  <div class="note-nature-container">
    <!-- Left Column: Editorial Newsletter Copy -->
    <div class="note-nature-copy">
      <div class="note-eyebrow-row">
        <span class="note-eyebrow">A NOTE FROM NATURE</span>
        <span class="note-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h2 class="note-heading" id="noteNatureHeading">
        A little <em class="note-heading-accent">goodness,</em><br>
        delivered.
      </h2>

      <p class="note-description">
        Seasonal finds, thoughtful recipes and stories from our farm &mdash; occasionally, in your inbox.
      </p>

      <form class="note-form" id="noteNatureForm" novalidate>
        <label for="noteNatureEmail" class="sr-only">Your email address</label>
        <input
          type="email"
          id="noteNatureEmail"
          name="email"
          placeholder="Your email address"
          required
          autocomplete="email"
          class="note-input"
        />
        <button type="submit" class="note-submit-btn">
          <span>JOIN THE LIST</span>
          <span class="note-submit-arrow" aria-hidden="true">→</span>
        </button>
      </form>

      <p class="note-micro-note" id="noteNatureStatus" aria-live="polite">
        Only thoughtful updates. Unsubscribe anytime.
      </p>
    </div>

    <!-- Right Column: Ceramic & Wooden Bowl Composition -->
    <div class="note-nature-visual">
      <div class="note-bowl-stage">
        <div class="note-bowl-shadow" aria-hidden="true"></div>
        <img
          src="<?php echo htmlspecialchars($noteBowlImg, ENT_QUOTES, 'UTF-8'); ?>"
          alt="Ceramic bowl of white rice, wooden bowl of golden millet, fresh leaves, and linen cloth"
          class="note-bowl-img"
          loading="lazy"
          decoding="async"
        />
      </div>
    </div>
  </div>
</section>
