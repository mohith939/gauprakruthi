<?php
/**
 * Gau Prakruthi Naturals — Contact Page Hero & Enquiry Form
 */

$contactBase = (isset($contactAssetBase) && $contactAssetBase !== '')
    ? rtrim((string) $contactAssetBase, '/') . '/'
    : '';
$contactUrl = static function (string $filename) use ($contactBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $contactBase . implode('/', $segments);
};

$contactBgImg = $contactUrl('contact farmer.png');
$contactSec2Img = $contactUrl('contactsec2.png');
$contactBowlImg = $contactUrl('a note from nature bowl.png');
$contactHomeImg = $contactUrl('contacthome.png');
$farmAddress    = isset($farmAddressText) ? (string) $farmAddressText : 'Gau Prakruthi Farmstead, Andhra Pradesh';
$farmMapUrl     = isset($farmDirectionsUrl) ? (string) $farmDirectionsUrl : 'https://maps.google.com/?q=Gau+Prakruthi+Naturals';

$reachRows = [
    [
        'title' => 'Call our team',
        'sub'   => 'For a quick conversation',
        'href'  => 'tel:+919000000000',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    ],
    [
        'title' => 'Write to us',
        'sub'   => 'For product and order questions',
        'href'  => 'mailto:hello@gauprakruthinaturals.com',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
    ],
    [
        'title' => 'WhatsApp',
        'sub'   => 'For a convenient message',
        'href'  => '#contact-form',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
    ],
    [
        'title' => 'Visit our farm',
        'sub'   => 'Find us and plan a visit',
        'href'  => '#contact-form',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    ],
];

$contactChannels = [
    [
        'label' => 'Call Us',
        'href'  => 'tel:+919000000000',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    ],
    [
        'label' => 'Email Us',
        'href'  => 'mailto:hello@gauprakruthinaturals.com',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
    ],
    [
        'label' => 'WhatsApp',
        'href'  => '#contact-form',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
    ],
    [
        'label' => 'Find Us',
        'href'  => '#contact-form',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    ],
];
?>

<!-- Contact Hero Section -->
<section class="contact-hero-section" aria-labelledby="contactHeroHeading">
  <div class="contact-hero-bg" aria-hidden="true">
    <img
      src="<?php echo htmlspecialchars($contactBgImg, ENT_QUOTES, 'UTF-8'); ?>"
      alt=""
      class="contact-hero-bg-img"
      loading="eager"
      decoding="async"
    />
    <div class="contact-hero-veil"></div>
  </div>

  <div class="contact-hero-container">
    <div class="contact-hero-content">
      <div class="contact-eyebrow-row">
        <span class="contact-eyebrow">CONTACT US</span>
        <span class="contact-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h1 class="contact-hero-heading" id="contactHeroHeading">
        We&rsquo;re Here to<br>
        <em class="contact-heading-accent">Connect.</em>
      </h1>

      <p class="contact-hero-desc">
        Have a question, feedback or a special requirement?<br>
        We&rsquo;d love to hear from you.
      </p>

      <!-- 4 Quick Contact Channels -->
      <div class="contact-channels-row">
        <?php foreach ($contactChannels as $idx => $channel): ?>
          <?php if ($idx > 0): ?>
            <span class="contact-channel-divider" aria-hidden="true"></span>
          <?php endif; ?>
          <a href="<?php echo htmlspecialchars($channel['href'], ENT_QUOTES, 'UTF-8'); ?>" class="contact-channel-item">
            <span class="contact-channel-icon"><?php echo $channel['icon']; ?></span>
            <span class="contact-channel-label"><?php echo htmlspecialchars($channel['label'], ENT_QUOTES, 'UTF-8'); ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Primary & Secondary CTAs -->
      <div class="contact-hero-actions">
        <a href="#contact-form" class="contact-btn-primary" data-enquiry-type="General Message">
          <span>Send Us a Message</span>
          <span class="contact-btn-arrow" aria-hidden="true">→</span>
        </a>
        <a href="#contact-form" class="contact-btn-outline" data-enquiry-type="Bulk / Wholesale Enquiry">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="M3.27 6.96L12 12.01l8.73-5.05"/>
            <path d="M12 22.08V12"/>
          </svg>
          <span>Bulk Enquiry</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Section 2: A Few Ways to Reach Us (Animated Editorial Band) -->
<section class="reach-section" id="reach-us" aria-labelledby="reachHeading">
  <div class="reach-container">

    <!-- Top Centered Intro -->
    <header class="reach-intro">
      <div class="reach-eyebrow-row">
        <span class="reach-eyebrow-line" aria-hidden="true"></span>
        <span class="reach-eyebrow">WE&rsquo;RE EASY TO REACH</span>
        <span class="reach-eyebrow-line" aria-hidden="true"></span>
      </div>
      <h2 class="reach-heading" id="reachHeading">A few ways to reach us.</h2>
      <p class="reach-subtitle">Choose what works best for you. We&rsquo;ll be glad to help.</p>
      <div class="reach-leaf-divider" aria-hidden="true">
        <span class="reach-leaf-rule"></span>
        <svg class="reach-leaf-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
        </svg>
        <span class="reach-leaf-rule"></span>
      </div>
    </header>

    <!-- 3-Column Editorial Band -->
    <div class="reach-grid">
      <!-- Left: A conversation starts here. -->
      <div class="reach-quote-col">
        <h3 class="reach-quote-title">
          A conversation<br>
          <em class="reach-quote-accent">starts here.</em>
        </h3>
        <svg class="reach-underline-svg" viewBox="0 0 220 22" fill="none" aria-hidden="true">
          <path
            class="reach-underline-path"
            d="M 4 15 Q 110 2 214 10"
            stroke="#A5532E"
            stroke-width="2"
            stroke-linecap="round"
          />
        </svg>
      </div>

      <!-- Center: Portrait Image -->
      <div class="reach-portrait-col">
        <div class="reach-portrait-frame">
          <img
            src="<?php echo htmlspecialchars($contactSec2Img, ENT_QUOTES, 'UTF-8'); ?>"
            alt="Smiling farmer holding freshly harvested golden paddy stalks"
            class="reach-portrait-img"
            loading="lazy"
            decoding="async"
          />
        </div>
      </div>

      <!-- Right: Interactive Channel Rows -->
      <div class="reach-list-col">
        <div class="reach-rows">
          <?php foreach ($reachRows as $idx => $row): ?>
            <a
              href="<?php echo htmlspecialchars($row['href'], ENT_QUOTES, 'UTF-8'); ?>"
              class="reach-row"
              style="--row-delay: <?php echo 0.28 + ($idx * 0.1); ?>s;"
            >
              <span class="reach-row-icon"><?php echo $row['icon']; ?></span>
              <span class="reach-row-vsep" aria-hidden="true"></span>
              <span class="reach-row-text">
                <span class="reach-row-title"><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="reach-row-sub"><?php echo htmlspecialchars($row['sub'], ENT_QUOTES, 'UTF-8'); ?></span>
              </span>
              <span class="reach-row-arrow" aria-hidden="true">→</span>
            </a>
          <?php endforeach; ?>
        </div>

        <p class="reach-footer-prompt">
          <span>Prefer a detailed enquiry?</span>
          <a href="#contact-form" class="reach-footer-link">
            <span>Send us a message</span>
            <span aria-hidden="true">→</span>
          </a>
        </p>
      </div>
    </div>

  </div>
</section>

<!-- Editorial Message Form Section -->
<section class="contact-form-section" id="contact-form" aria-labelledby="contactFormHeading">
  <img
    src="<?php echo htmlspecialchars($contactBowlImg, ENT_QUOTES, 'UTF-8'); ?>"
    alt=""
    class="contact-form-bowl-decor"
    aria-hidden="true"
    loading="lazy"
    decoding="async"
  />

  <div class="contact-form-shell">
    <!-- Left Column: Editorial Intro + 3 Support Highlights -->
    <div class="contact-form-left">
      <div class="contact-eyebrow-row">
        <span class="contact-eyebrow">SEND US A MESSAGE</span>
        <span class="contact-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h2 class="contact-form-title" id="contactFormHeading">
        Tell us how<br>
        <em class="contact-heading-accent">we can help.</em>
      </h2>

      <p class="contact-form-sub">
        Have a question about our products, an order, or a partnership? Drop us a message and our team will get back to you soon.
      </p>

      <ul class="contact-highlights-list">
        <li class="contact-highlight-item">
          <span class="contact-highlight-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          </span>
          <div>
            <h3 class="contact-highlight-title">Quick Response</h3>
            <p class="contact-highlight-desc">We typically reply within 24 hours.</p>
          </div>
        </li>

        <li class="contact-highlight-item">
          <span class="contact-highlight-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
          </span>
          <div>
            <h3 class="contact-highlight-title">Real Support</h3>
            <p class="contact-highlight-desc">Talk to a friendly, knowledgeable team.</p>
          </div>
        </li>

        <li class="contact-highlight-item">
          <span class="contact-highlight-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8Z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2Z"/></svg>
          </span>
          <div>
            <h3 class="contact-highlight-title">Thoughtful Assistance</h3>
            <p class="contact-highlight-desc">For orders, products, bulk enquiries and more.</p>
          </div>
        </li>
      </ul>
    </div>

    <!-- Right Column: Elevated Form Card -->
    <div class="contact-form-card">
      <form class="contact-form-grid" id="gpContactForm" novalidate>
        <div class="contact-field">
          <label for="cfName">Full Name <span class="req">*</span></label>
          <div class="contact-input-wrap">
            <span class="contact-input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <input type="text" id="cfName" name="name" placeholder="Enter your name" required />
          </div>
        </div>

        <div class="contact-field">
          <label for="cfEmail">Email Address <span class="req">*</span></label>
          <div class="contact-input-wrap">
            <span class="contact-input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <input type="email" id="cfEmail" name="email" placeholder="Enter your email" required />
          </div>
        </div>

        <div class="contact-field">
          <label for="cfPhone">Phone Number</label>
          <div class="contact-input-wrap">
            <span class="contact-input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <input type="tel" id="cfPhone" name="phone" placeholder="Enter your phone number" />
          </div>
        </div>

        <div class="contact-field">
          <label for="cfTopic">Enquiry Type <span class="req">*</span></label>
          <div class="contact-input-wrap">
            <span class="contact-input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
            </span>
            <select id="cfTopic" name="topic">
              <option value="General Message">Select an option</option>
              <option value="Product Question">Product Question</option>
              <option value="Bulk / Wholesale Enquiry">Bulk / Wholesale Enquiry</option>
              <option value="Farm &amp; Partnership">Farm &amp; Partnership</option>
            </select>
          </div>
        </div>

        <div class="contact-field contact-field-full">
          <label for="cfMessage">Your Message <span class="req">*</span></label>
          <div class="contact-input-wrap contact-textarea-wrap">
            <span class="contact-input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
            </span>
            <textarea id="cfMessage" name="message" rows="4" maxlength="500" placeholder="Tell us what you’re looking for..." required></textarea>
          </div>
          <div class="contact-char-count" id="cfCharCount">0 / 500</div>
        </div>

        <div class="contact-form-submit-row">
          <button type="submit" class="contact-submit-full">
            <span>Send Message</span>
            <span class="contact-btn-arrow" aria-hidden="true">→</span>
          </button>
          <p class="contact-safe-note">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <span>Your information is safe with us. We&rsquo;ll use it only to respond to your enquiry.</span>
          </p>
          <p class="contact-form-status" id="gpContactStatus" aria-live="polite"></p>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Section 4: Come Closer to Our Roots (Farm Visit & Map) -->
<section class="farm-visit-section" id="farm-visit" aria-labelledby="farmVisitHeading">
  <div class="farm-visit-container">

    <!-- Left Column -->
    <div class="farm-visit-left">
      <div class="contact-eyebrow-row">
        <span class="contact-eyebrow">COME CLOSER TO OUR ROOTS</span>
        <span class="contact-eyebrow-line" aria-hidden="true"></span>
      </div>

      <h2 class="farm-visit-heading" id="farmVisitHeading">
        A place where<br>
        good things <em class="contact-heading-accent">grow.</em>
      </h2>

      <p class="farm-visit-desc">
        You&rsquo;re welcome to discover our farm, see our practices up close and experience the source of our natural goodness &mdash; by prior appointment.
      </p>

      <div class="farm-visit-details">
        <div class="farm-detail-item">
          <span class="farm-detail-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          </span>
          <span class="farm-detail-sep" aria-hidden="true"></span>
          <div>
            <h3 class="farm-detail-title">Our Farm</h3>
            <p class="farm-detail-text"><?php echo htmlspecialchars($farmAddress, ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        </div>

        <div class="farm-detail-item">
          <span class="farm-detail-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          </span>
          <span class="farm-detail-sep" aria-hidden="true"></span>
          <div>
            <h3 class="farm-detail-title">Farm Visits</h3>
            <p class="farm-detail-text">Visits by prior arrangement.</p>
          </div>
        </div>
      </div>

      <a
        href="<?php echo htmlspecialchars($farmMapUrl, ENT_QUOTES, 'UTF-8'); ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="farm-directions-btn"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <polygon points="3 11 22 2 13 21 11 13 3 11"/>
        </svg>
        <span class="farm-btn-sep" aria-hidden="true"></span>
        <span>GET DIRECTIONS</span>
        <span class="contact-btn-arrow" aria-hidden="true">→</span>
      </a>
    </div>

    <!-- Right Column: Farmstead Photo + Map Preview & Note -->
    <div class="farm-visit-right">
      <div class="farm-photo-frame">
        <img
          src="<?php echo htmlspecialchars($contactHomeImg, ENT_QUOTES, 'UTF-8'); ?>"
          alt="Gau Prakruthi Farmstead surrounded by lush green paddy fields and coconut palms"
          class="farm-photo-img"
          loading="lazy"
          decoding="async"
        />
      </div>

      <div class="farm-bottom-row">
        <a
          href="<?php echo htmlspecialchars($farmMapUrl, ENT_QUOTES, 'UTF-8'); ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="farm-map-card"
          aria-label="Open farm location on map"
        >
          <svg class="farm-map-svg" viewBox="0 0 360 130" fill="none" aria-hidden="true">
            <rect width="360" height="130" fill="#F2E9D8"/>
            <path d="M0 24 L95 0 L130 58 L42 130 L0 130 Z" fill="#DDE4CD"/>
            <path d="M240 0 L360 0 L360 88 L275 52 Z" fill="#DDE4CD"/>
            <path d="M180 95 L235 68 L268 130 L175 130 Z" fill="#E3E8D4"/>
            <path d="M0 95 Q130 62 360 35" stroke="#FAF4EA" stroke-width="6"/>
            <path d="M90 0 Q165 65 210 130" stroke="#FAF4EA" stroke-width="5"/>
            <path d="M235 0 L145 130" stroke="#FAF4EA" stroke-width="3.5"/>
            <path d="M180 34 C172 34 166 40 166 48 C166 59 180 73 180 73 C180 73 194 59 194 48 C194 40 188 34 180 34 Z" fill="#A5532E"/>
            <circle cx="180" cy="48" r="5" fill="#FAF4EA"/>
          </svg>
        </a>

        <div class="farm-glimpse-note">
          <svg class="farm-glimpse-leaf" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
          </svg>
          <p class="farm-glimpse-text">
            A glimpse of life<br>at the farm.
          </p>
          <span class="farm-glimpse-rule" aria-hidden="true"></span>
        </div>
      </div>
    </div>

  </div>
</section>
