<?php
/**
 * Gau Prakruthi Naturals — Single Product Page Content
 */

$prodBase = (isset($productAssetBase) && $productAssetBase !== '')
    ? rtrim((string) $productAssetBase, '/') . '/'
    : '';
$prodUrl = static function (string $filename) use ($prodBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $prodBase . implode('/', $segments);
};

$catalog = [
    'raw-rice' => [
        'id'       => 'raw-rice',
        'badge'    => 'BESTSELLER',
        'category' => 'Rice & Grains',
        'title'    => 'Traditional Raw Rice',
        'short'    => 'Naturally grown, minimally processed and rich in natural nutrition.',
        'gallery'  => [
            $prodUrl('images/prod-raw-rice.jpg'),
            $prodUrl('images/cat-rice.jpg'),
            $prodUrl('carefully selected.png'),
        ],
        'highlights' => ['Farm-Sourced', 'Chemical-Free', 'Unpolished'],
        'packs' => [
            ['label' => '500 g', 'price' => 65,  'mrp' => 75],
            ['label' => '1 kg',  'price' => 120, 'mrp' => 135],
            ['label' => '5 kg',  'price' => 560, 'mrp' => 620],
        ],
        'defaultPack' => 1,
        'about'       => 'Our Traditional Raw Rice is grown on family farms using natural, chemical-free methods. Minimally processed to retain its natural nutrients, delicate aroma, and wholesome goodness, it makes a nourishing choice for everyday meals.',
        'nutrition'   => 'Per 100 g (approx.): Energy 348 kcal, Carbohydrates 78 g, Protein 7.1 g, Dietary Fibre 1.4 g, Fat 0.6 g. Naturally gluten-free and unbleached.',
        'howToUse'    => 'Rinse gently twice in clean water, soak for 20 minutes, and cook with 2.5 parts water for fluffy, aromatic everyday rice.',
        'storage'     => 'Store in a cool, dry airtight container away from direct sunlight. Best consumed within 9 months of packing.',
    ],
    'little-millet' => [
        'id'       => 'little-millet',
        'badge'    => 'HERITAGE GRAIN',
        'category' => 'Millets & Pulses',
        'title'    => 'Little Millet',
        'short'    => 'Light, fibre-rich heirloom millet harvested with traditional care.',
        'gallery'  => [
            $prodUrl('images/prod-little-millet.jpg'),
            $prodUrl('images/cat-millets.jpg'),
            $prodUrl('thoughtfully prepared.png'),
        ],
        'highlights' => ['Farm-Sourced', 'Chemical-Free', 'High Fibre'],
        'packs' => [
            ['label' => '500 g', 'price' => 90,  'mrp' => 105],
            ['label' => '1 kg',  'price' => 170, 'mrp' => 195],
            ['label' => '2 kg',  'price' => 325, 'mrp' => 370],
        ],
        'defaultPack' => 0,
        'about'       => 'Sourced directly from rain-fed millet farms, our Little Millet is gently dehulled and cleaned to preserve its natural minerals and nutty flavour.',
        'nutrition'   => 'Per 100 g (approx.): Energy 341 kcal, Protein 7.7 g, Dietary Fibre 7.6 g, Iron 9.3 mg. Low glycaemic index grain.',
        'howToUse'    => 'Soak for 30 minutes and simmer with 2 parts water. Ideal for pongal, upma, khichdi, or steamed millet bowls.',
        'storage'     => 'Keep sealed in a dry glass or steel jar in a cool pantry.',
    ],
    'groundnut-oil' => [
        'id'       => 'groundnut-oil',
        'badge'    => 'WOOD-PRESSED',
        'category' => 'Natural Oils',
        'title'    => 'Cold Pressed Groundnut Oil',
        'short'    => 'Unrefined, single-pressed groundnut oil with rich natural aroma.',
        'gallery'  => [
            $prodUrl('images/prod-groundnut-oil.jpg'),
            $prodUrl('images/cat-oils.jpg'),
            $prodUrl('carefully selected.png'),
        ],
        'highlights' => ['Farm-Sourced', 'Cold-Pressed', 'Unrefined'],
        'packs' => [
            ['label' => '500 ml', 'price' => 225, 'mrp' => 255],
            ['label' => '1 L',    'price' => 420, 'mrp' => 465],
            ['label' => '2 L',    'price' => 810, 'mrp' => 890],
        ],
        'defaultPack' => 1,
        'about'       => 'Extracted slowly at room temperature in traditional wooden ghani presses from sun-dried peanuts, retaining natural antioxidants and authentic flavour.',
        'nutrition'   => 'Per 100 g: Energy 900 kcal, Monounsaturated Fats 46 g, Polyunsaturated Fats 32 g, Zero Trans Fat, Zero Cholesterol.',
        'howToUse'    => 'Ideal for everyday Indian cooking, tempering, sautéing, and traditional shallow frying.',
        'storage'     => 'Store tightly capped in a cool, dark place away from stove heat.',
    ],
    'turmeric-powder' => [
        'id'       => 'turmeric-powder',
        'badge'    => 'HIGH CURCUMIN',
        'category' => 'Spices & More',
        'title'    => 'Turmeric Powder',
        'short'    => 'Sun-dried heirloom turmeric roots stone-ground in small batches.',
        'gallery'  => [
            $prodUrl('images/prod-turmeric.jpg'),
            $prodUrl('images/cat-spices.jpg'),
            $prodUrl('thoughtfully prepared.png'),
        ],
        'highlights' => ['Farm-Sourced', 'Chemical-Free', 'Small Batch'],
        'packs' => [
            ['label' => '250 g', 'price' => 150, 'mrp' => 170],
            ['label' => '500 g', 'price' => 285, 'mrp' => 320],
        ],
        'defaultPack' => 0,
        'about'       => 'Harvested at peak maturity, our turmeric rhizomes are boiled, sun-cured, and ground at low temperatures to preserve vibrant colour and natural curcumin.',
        'nutrition'   => '100% pure single-origin turmeric powder with zero added colour or fillers.',
        'howToUse'    => 'Use in daily curries, dals, golden turmeric milk, and immunity infusions.',
        'storage'     => 'Keep tightly sealed in its glass jar away from moisture.',
    ],
];

$requestedId = isset($_GET['id']) ? (string) $_GET['id'] : 'raw-rice';
$product = $catalog[$requestedId] ?? $catalog['raw-rice'];
$defPack = $product['packs'][$product['defaultPack']];
$defDiscount = $defPack['mrp'] > $defPack['price']
    ? (int) round((($defPack['mrp'] - $defPack['price']) / $defPack['mrp']) * 100)
    : 0;

$relatedProducts = array_values(array_filter(
    $catalog,
    static fn (array $item): bool => $item['id'] !== $product['id']
));
?>

<section class="pdp-section" aria-labelledby="pdpHeading">
  <div class="pdp-container">

    <!-- Breadcrumb -->
    <nav class="pdp-breadcrumb" aria-label="Breadcrumb">
      <a href="index.php" class="pdp-crumb-home" aria-label="Home">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
      </a>
      <span aria-hidden="true">&rsaquo;</span>
      <a href="shop.php">Shop</a>
      <span aria-hidden="true">&rsaquo;</span>
      <a href="shop.php"><?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></a>
      <span aria-hidden="true">&rsaquo;</span>
      <span class="pdp-crumb-current"><?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?></span>
    </nav>

    <!-- 2-Column Product Hero -->
    <div class="pdp-hero-grid">
      <!-- Left: Vertical Thumbnails + Main Image -->
      <div class="pdp-gallery">
        <div class="pdp-thumbs" role="tablist" aria-label="Product photos">
          <?php foreach ($product['gallery'] as $gIdx => $imgUrl): ?>
            <button
              type="button"
              class="pdp-thumb-btn<?php echo $gIdx === 0 ? ' is-active' : ''; ?>"
              data-pdp-thumb="<?php echo htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8'); ?>"
              role="tab"
              aria-selected="<?php echo $gIdx === 0 ? 'true' : 'false'; ?>"
              aria-label="View photo <?php echo $gIdx + 1; ?>"
            >
              <img src="<?php echo htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" decoding="async" />
            </button>
          <?php endforeach; ?>
        </div>

        <div class="pdp-main-frame">
          <img
            src="<?php echo htmlspecialchars($product['gallery'][0], ENT_QUOTES, 'UTF-8'); ?>"
            alt="<?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>"
            class="pdp-main-img"
            id="pdpMainImg"
            decoding="async"
          />
        </div>
      </div>

      <!-- Right: Product Details & Purchase Controls -->
      <div class="pdp-info">
        <span class="pdp-eyebrow"><?php echo htmlspecialchars($product['badge'], ENT_QUOTES, 'UTF-8'); ?></span>

        <h1 class="pdp-title" id="pdpHeading">
          <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>
        </h1>

        <p class="pdp-short-desc">
          <?php echo htmlspecialchars($product['short'], ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <div class="pdp-highlights">
          <div class="pdp-highlight-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
            <span><?php echo htmlspecialchars($product['highlights'][0], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="pdp-highlight-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M10 7v3.5L7.5 16h9L14 10.5V7"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <span><?php echo htmlspecialchars($product['highlights'][1], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="pdp-highlight-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8Z"/></svg>
            <span><?php echo htmlspecialchars($product['highlights'][2], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>

        <div class="pdp-price-row">
          <span class="pdp-price" id="pdpPrice">&#8377;<?php echo (int) $defPack['price']; ?></span>
          <span class="pdp-mrp" id="pdpMrp">&#8377;<?php echo (int) $defPack['mrp']; ?></span>
          <?php if ($defDiscount > 0): ?>
            <span class="pdp-discount-pill" id="pdpDiscount"><?php echo $defDiscount; ?>% Off</span>
          <?php endif; ?>
        </div>

        <div class="pdp-control-group">
          <span class="pdp-control-label">Pack Size</span>
          <div class="pdp-pack-pills">
            <?php foreach ($product['packs'] as $pIdx => $pack): ?>
              <button
                type="button"
                class="pdp-pack-pill<?php echo $pIdx === $product['defaultPack'] ? ' is-active' : ''; ?>"
                data-pdp-price="<?php echo (int) $pack['price']; ?>"
                data-pdp-mrp="<?php echo (int) $pack['mrp']; ?>"
              >
                <?php echo htmlspecialchars($pack['label'], ENT_QUOTES, 'UTF-8'); ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="pdp-qty-row">
          <span class="pdp-control-label">Quantity</span>
          <div class="pdp-qty-stepper">
            <button type="button" class="pdp-qty-btn" id="pdpQtyDec" aria-label="Decrease quantity">&minus;</button>
            <span class="pdp-qty-val" id="pdpQtyVal">1</span>
            <button type="button" class="pdp-qty-btn" id="pdpQtyInc" aria-label="Increase quantity">+</button>
          </div>
        </div>

        <div class="pdp-action-row">
          <button type="button" class="pdp-add-btn" id="pdpAddBtn">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <span>Add to Cart</span>
          </button>

          <button type="button" class="pdp-wish-btn" id="pdpWishBtn" aria-label="Add to wishlist" aria-pressed="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Interactive Product Tabs -->
    <div class="pdp-tabs-section">
      <div class="pdp-tabs-nav" role="tablist" aria-label="Product details tabs">
        <button type="button" class="pdp-tab-btn is-active" data-pdp-tab="details" role="tab" aria-selected="true">Product Details</button>
        <button type="button" class="pdp-tab-btn" data-pdp-tab="nutrition" role="tab" aria-selected="false">Nutritional Information</button>
        <button type="button" class="pdp-tab-btn" data-pdp-tab="usage" role="tab" aria-selected="false">How to Use</button>
        <button type="button" class="pdp-tab-btn" data-pdp-tab="storage" role="tab" aria-selected="false">Storage &amp; Care</button>
      </div>

      <div class="pdp-tabs-body">
        <div class="pdp-tab-panel is-active" data-pdp-panel="details" role="tabpanel">
          <h2 class="pdp-tab-heading">About This Product</h2>
          <p class="pdp-tab-text"><?php echo htmlspecialchars($product['about'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <div class="pdp-tab-panel" data-pdp-panel="nutrition" role="tabpanel">
          <h2 class="pdp-tab-heading">Nutritional Information</h2>
          <p class="pdp-tab-text"><?php echo htmlspecialchars($product['nutrition'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <div class="pdp-tab-panel" data-pdp-panel="usage" role="tabpanel">
          <h2 class="pdp-tab-heading">How to Use</h2>
          <p class="pdp-tab-text"><?php echo htmlspecialchars($product['howToUse'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <div class="pdp-tab-panel" data-pdp-panel="storage" role="tabpanel">
          <h2 class="pdp-tab-heading">Storage &amp; Care</h2>
          <p class="pdp-tab-text"><?php echo htmlspecialchars($product['storage'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      </div>
    </div>

    <!-- You May Also Like -->
    <div class="pdp-related-section">
      <div class="pdp-related-header">
        <span class="pdp-related-line" aria-hidden="true"></span>
        <h2 class="pdp-related-title">You May Also Like</h2>
        <span class="pdp-related-line" aria-hidden="true"></span>
      </div>

      <div class="pdp-related-grid">
        <?php foreach (array_slice($relatedProducts, 0, 3) as $rel):
          $relPack = $rel['packs'][$rel['defaultPack']];
        ?>
          <article class="pdp-rel-card">
            <a href="product.php?id=<?php echo htmlspecialchars($rel['id'], ENT_QUOTES, 'UTF-8'); ?>" class="pdp-rel-thumb">
              <img src="<?php echo htmlspecialchars($rel['gallery'][0], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async" />
            </a>
            <div class="pdp-rel-info">
              <a href="product.php?id=<?php echo htmlspecialchars($rel['id'], ENT_QUOTES, 'UTF-8'); ?>" class="pdp-rel-name">
                <?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>
              </a>
              <span class="pdp-rel-pack"><?php echo htmlspecialchars($relPack['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              <span class="pdp-rel-price">&#8377;<?php echo (int) $relPack['price']; ?></span>
            </div>
            <button type="button" class="pdp-rel-add" aria-label="Add <?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?> to cart">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
              </svg>
            </button>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>
