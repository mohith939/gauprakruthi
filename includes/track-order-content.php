<?php
/**
 * Gau Prakruthi Naturals — Track Your Order Content
 */

$trackBase = (isset($trackAssetBase) && $trackAssetBase !== '')
    ? rtrim((string) $trackAssetBase, '/') . '/'
    : '';
$trackUrl = static function (string $filename) use ($trackBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $trackBase . implode('/', $segments);
};

$trackSteps = [
    [
        'num'   => '01',
        'title' => 'Order Confirmed',
        'desc'  => 'Received and verified at our farm store.',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    ],
    [
        'num'   => '02',
        'title' => 'Thoughtfully Packed',
        'desc'  => 'Quality checked and sealed in eco-friendly pouches.',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="M3.27 6.96L12 12.01l8.73-5.05"/><path d="M12 22.08V12"/></svg>',
    ],
    [
        'num'   => '03',
        'title' => 'In Transit',
        'desc'  => 'Dispatched and travelling toward your city.',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="11" x="1" y="5" rx="2"/><path d="M15 8h4l4 4v4h-8V8Z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    ],
    [
        'num'   => '04',
        'title' => 'Delivered',
        'desc'  => 'Delivered safely to your doorstep.',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    ],
];
?>

<!-- Order Lookup Hero -->
<section class="track-hero-section" aria-labelledby="trackHeroHeading">
  <div class="track-container">
    <div class="track-hero-header">
      <span class="track-eyebrow">TRACK YOUR ORDER</span>
      <h1 class="track-hero-heading" id="trackHeroHeading">
        Follow Your Harvest From<br>
        <em class="track-heading-accent">Farm to Home.</em>
      </h1>
      <p class="track-hero-desc">
        Enter your order ID and email or phone number to view live preparation and delivery updates.
      </p>
    </div>

    <!-- Lookup Card -->
    <div class="track-lookup-card">
      <form class="track-lookup-form" id="trackOrderForm" novalidate>
        <div class="track-field">
          <label for="trackOrderId">Order ID <span class="req">*</span></label>
          <input
            type="text"
            id="trackOrderId"
            name="orderId"
            placeholder="e.g. GP-2026-1048"
            value="GP-2026-1048"
            required
          />
        </div>

        <div class="track-field">
          <label for="trackContact">Email or Phone <span class="req">*</span></label>
          <input
            type="text"
            id="trackContact"
            name="contact"
            placeholder="Email address or 10-digit phone"
            value="hello@gauprakruthinaturals.com"
            required
          />
        </div>

        <button type="submit" class="track-submit-btn">
          <span>TRACK ORDER</span>
          <span class="track-btn-arrow" aria-hidden="true">→</span>
        </button>
      </form>

      <div class="track-sample-bar">
        <span class="track-sample-label">Try sample orders:</span>
        <button type="button" class="track-sample-chip is-active" data-sample-id="GP-2026-1048">GP-2026-1048 (In Transit)</button>
        <button type="button" class="track-sample-chip" data-sample-id="GP-2026-0982">GP-2026-0982 (Delivered)</button>
        <button type="button" class="track-sample-chip" data-sample-id="GP-2026-1105">GP-2026-1105 (Packed)</button>
      </div>
      <p class="track-form-error" id="trackFormError" aria-live="polite"></p>
    </div>
  </div>
</section>

<!-- Order Status & Timeline Result -->
<section class="track-result-section" id="trackResultSection" aria-live="polite">
  <div class="track-container">
    <div class="track-result-card">

      <!-- Top Summary Meta -->
      <div class="track-summary-bar">
        <div>
          <span class="track-meta-kicker">ORDER NUMBER</span>
          <h2 class="track-meta-value" id="resOrderId">GP-2026-1048</h2>
        </div>
        <div>
          <span class="track-meta-kicker">STATUS</span>
          <span class="track-status-badge" id="resStatusBadge">In Transit</span>
        </div>
        <div>
          <span class="track-meta-kicker">ESTIMATED DELIVERY</span>
          <p class="track-meta-sub" id="resEta">Thursday, 4 Dec 2026</p>
        </div>
        <div>
          <span class="track-meta-kicker">DESTINATION</span>
          <p class="track-meta-sub" id="resDestination">Hyderabad, Telangana</p>
        </div>
      </div>

      <!-- 4-Step Progress Timeline -->
      <div class="track-timeline" id="trackTimeline" data-active-step="2">
        <div class="track-rail" aria-hidden="true">
          <span class="track-rail-fill" id="trackRailFill"></span>
        </div>

        <?php foreach ($trackSteps as $idx => $step): ?>
          <div class="track-step<?php echo $idx <= 2 ? ' is-done' : ''; ?><?php echo $idx === 2 ? ' is-current' : ''; ?>" data-track-step="<?php echo $idx; ?>">
            <div class="track-step-circle">
              <?php echo $step['icon']; ?>
            </div>
            <span class="track-step-num"><?php echo htmlspecialchars($step['num'], ENT_QUOTES, 'UTF-8'); ?></span>
            <h3 class="track-step-title"><?php echo htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="track-step-desc"><?php echo htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Bottom Split: Order Items + Assistance -->
      <div class="track-bottom-grid">
        <div class="track-items-box">
          <h3 class="track-box-title">Items in This Shipment</h3>
          <div class="track-items-list" id="trackItemsList">
            <div class="track-item-row">
              <img src="<?php echo htmlspecialchars($trackUrl('images/prod-raw-rice.jpg'), ENT_QUOTES, 'UTF-8'); ?>" alt="Traditional Raw Rice" class="track-item-img" />
              <div class="track-item-info">
                <span class="track-item-name">Traditional Raw Rice</span>
                <span class="track-item-meta">1 kg &times; 2</span>
              </div>
              <span class="track-item-price">&#8377; 240</span>
            </div>

            <div class="track-item-row">
              <img src="<?php echo htmlspecialchars($trackUrl('images/prod-groundnut-oil.jpg'), ENT_QUOTES, 'UTF-8'); ?>" alt="Cold Pressed Groundnut Oil" class="track-item-img" />
              <div class="track-item-info">
                <span class="track-item-name">Cold Pressed Groundnut Oil</span>
                <span class="track-item-meta">1 L &times; 1</span>
              </div>
              <span class="track-item-price">&#8377; 420</span>
            </div>
          </div>
        </div>

        <div class="track-help-box">
          <h3 class="track-box-title">Need Assistance?</h3>
          <p class="track-help-text">
            Have a question about your delivery window or packaging? Our farm support team is glad to help.
          </p>
          <div class="track-help-actions">
            <a href="contact.php#contact-form" class="track-help-btn">
              <span>Contact Support</span>
              <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
