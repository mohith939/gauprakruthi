<?php
/**
 * Gau Prakruthi Naturals — Cart Page Content
 */

$cartBase = (isset($cartAssetBase) && $cartAssetBase !== '')
    ? rtrim((string) $cartAssetBase, '/') . '/'
    : '';
$cartUrl = static function (string $filename) use ($cartBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $cartBase . implode('/', $segments);
};

$cartBgIllustration = $cartUrl('cartbg.png');
?>

<section class="cart-page-section" aria-labelledby="cartPageHeading">
  <img
    src="<?php echo htmlspecialchars($cartBgIllustration, ENT_QUOTES, 'UTF-8'); ?>"
    alt=""
    class="cart-bg-illustration"
    aria-hidden="true"
    loading="lazy"
    decoding="async"
  />

  <div class="cart-page-container">
    <!-- Page Intro -->
    <header class="cart-page-header">
      <span class="cart-eyebrow">YOUR CART</span>
      <h1 class="cart-page-title" id="cartPageHeading">Review Your Cart</h1>
      <p class="cart-page-sub">A little closer to natural goodness.</p>
    </header>

    <!-- 2-Column Cart Workspace -->
    <div class="cart-layout" id="cartWorkspace">
      <!-- Left Column: Items Card -->
      <div class="cart-items-col">
        <div class="cart-table-card" id="cartTableCard">
          <div class="cart-table-head" aria-hidden="true">
            <span>Product</span>
            <span>Price</span>
            <span>Quantity</span>
            <span>Total</span>
            <span></span>
          </div>

          <div class="cart-rows" id="cartRowsContainer">
            <!-- Hydrated by cart-page.js -->
          </div>
        </div>

        <!-- Empty State (hidden when items exist) -->
        <div class="cart-empty-card is-hidden" id="cartEmptyCard">
          <h2 class="cart-empty-title">Your cart is currently empty.</h2>
          <p class="cart-empty-sub">Discover thoughtfully grown staples from our farms to your kitchen.</p>
          <a href="shop.php" class="cart-checkout-btn cart-empty-btn">
            <span>Explore Natural Products</span>
            <span aria-hidden="true">→</span>
          </a>
        </div>

        <div class="cart-actions-bar" id="cartActionsBar">
          <a href="shop.php" class="cart-continue-link">
            <span aria-hidden="true">←</span>
            <span>Continue Shopping</span>
          </a>

          <button type="button" class="cart-clear-btn" id="cartClearBtn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
            </svg>
            <span>Clear Cart</span>
          </button>
        </div>
      </div>

      <!-- Right Column: Order Summary -->
      <aside class="cart-summary-col" aria-label="Order Summary">
        <div class="cart-summary-card">
          <h2 class="cart-summary-title">Order Summary</h2>

          <div class="cart-summary-row">
            <span id="cartSubtotalLabel">Subtotal (0 items)</span>
            <span class="cart-summary-val" id="cartSubtotalVal">&#8377;0</span>
          </div>

          <div class="cart-summary-row">
            <span>Delivery</span>
            <span class="cart-summary-val" id="cartDeliveryVal">&#8377;40</span>
          </div>

          <div class="cart-summary-divider" aria-hidden="true"></div>

          <div class="cart-summary-total-row">
            <span>Total Payable</span>
            <span class="cart-total-val" id="cartTotalVal">&#8377;0</span>
          </div>

          <button type="button" class="cart-checkout-btn" id="cartCheckoutBtn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <span>Proceed to Checkout</span>
            <span aria-hidden="true">→</span>
          </button>

          <p class="cart-checkout-status" id="cartCheckoutStatus" aria-live="polite"></p>
        </div>

        <div class="cart-free-ship-pill">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="14" height="11" x="1" y="5" rx="2"/><path d="M15 8h4l4 4v4h-8V8Z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
          </svg>
          <span>Free delivery on orders above &#8377;1,499</span>
        </div>
      </aside>
    </div>

    <!-- Section 2: Why Shop with Gau Prakruthi? -->
    <div class="cart-trust-block" aria-labelledby="cartTrustHeading">
      <div class="cart-trust-heading-row">
        <span class="cart-trust-line" aria-hidden="true"></span>
        <h2 class="cart-trust-heading" id="cartTrustHeading">
          Why Shop with <em class="cart-trust-accent">Gau Prakruthi?</em>
        </h2>
        <span class="cart-trust-line" aria-hidden="true"></span>
      </div>

      <div class="cart-trust-grid">
        <div class="cart-trust-card">
          <span class="cart-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
          </span>
          <h3 class="cart-trust-title">Farm-Sourced</h3>
          <p class="cart-trust-desc">Direct from our farms</p>
        </div>

        <div class="cart-trust-card">
          <span class="cart-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 7v3.5L7.5 16h9L14 10.5V7"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </span>
          <h3 class="cart-trust-title">Chemical-Free</h3>
          <p class="cart-trust-desc">No harmful additives</p>
        </div>

        <div class="cart-trust-card">
          <span class="cart-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8l2.2 1.6 2.7-.2 1.1 2.5 2.4 1.2-.3 2.7 1.5 2.2-1.5 2.2.3 2.7-2.4 1.2-1.1 2.5-2.7-.2L12 21.2l-2.2-1.6-2.7.2-1.1-2.5-2.4-1.2.3-2.7L2.4 12l1.5-2.2-.3-2.7 2.4-1.2 1.1-2.5 2.7.2L12 2.8z"/><path d="M9 12.2l2.1 2.1 4.1-4.3"/></svg>
          </span>
          <h3 class="cart-trust-title">Quality Assured</h3>
          <p class="cart-trust-desc">Carefully tested &amp; packed</p>
        </div>

        <div class="cart-trust-card">
          <span class="cart-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="11" x="1" y="5" rx="2"/><path d="M15 8h4l4 4v4h-8V8Z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </span>
          <h3 class="cart-trust-title">Safe &amp; Reliable Delivery</h3>
          <p class="cart-trust-desc">Across India</p>
        </div>
      </div>
    </div>
  </div>
</section>
