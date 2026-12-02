<?php
/**
 * Gau Prakruthi Naturals — Shop Page Content
 */

$shopBase = (isset($shopAssetBase) && $shopAssetBase !== '')
    ? rtrim((string) $shopAssetBase, '/') . '/'
    : '';
$shopUrl = static function (string $filename) use ($shopBase): string {
    $segments = array_map('rawurlencode', explode('/', ltrim($filename, '/')));
    return $shopBase . implode('/', $segments);
};

$shopCategories = [
    [
        'key'   => 'all',
        'label' => 'All Products',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
    ],
    [
        'key'   => 'rice',
        'label' => 'Rice & Grains',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16a8 8 0 0 1-16 0Z"/><path d="M8 12c0-2.5 1.5-4.5 4-6 2.5 1.5 4 3.5 4 6"/></svg>',
    ],
    [
        'key'   => 'millets',
        'label' => 'Millets & Pulses',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="9" r="3"/><circle cx="16" cy="11" r="3"/><circle cx="11" cy="16" r="3"/></svg>',
    ],
    [
        'key'   => 'oils',
        'label' => 'Natural Oils',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
    ],
    [
        'key'   => 'spices',
        'label' => 'Spices & More',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/></svg>',
    ],
    [
        'key'   => 'ghee',
        'label' => 'Ghee & Dairy',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12v11a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V8Z"/><path d="M8 8V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
    ],
];

$shopProducts = [
    [
        'id'       => 'raw-rice',
        'title'    => 'Traditional Raw Rice',
        'category' => 'rice',
        'image'    => $shopUrl('images/prod-raw-rice.jpg'),
        'rank'     => 1,
        'packs'    => [
            ['label' => '500 g', 'price' => 65,  'mrp' => 75],
            ['label' => '1 kg',  'price' => 120, 'mrp' => 135],
            ['label' => '5 kg',  'price' => 560, 'mrp' => 620],
        ],
        'defaultPack' => 1,
    ],
    [
        'id'       => 'little-millet',
        'title'    => 'Little Millet',
        'category' => 'millets',
        'image'    => $shopUrl('images/prod-little-millet.jpg'),
        'rank'     => 2,
        'packs'    => [
            ['label' => '500 g', 'price' => 90,  'mrp' => 105],
            ['label' => '1 kg',  'price' => 170, 'mrp' => 195],
            ['label' => '2 kg',  'price' => 325, 'mrp' => 370],
        ],
        'defaultPack' => 0,
    ],
    [
        'id'       => 'groundnut-oil',
        'title'    => 'Cold Pressed Groundnut Oil',
        'category' => 'oils',
        'image'    => $shopUrl('images/prod-groundnut-oil.jpg'),
        'rank'     => 3,
        'packs'    => [
            ['label' => '500 ml', 'price' => 225, 'mrp' => 255],
            ['label' => '1 L',    'price' => 420, 'mrp' => 465],
            ['label' => '2 L',    'price' => 810, 'mrp' => 890],
        ],
        'defaultPack' => 1,
    ],
    [
        'id'       => 'turmeric-powder',
        'title'    => 'Turmeric Powder',
        'category' => 'spices',
        'image'    => $shopUrl('images/prod-turmeric.jpg'),
        'rank'     => 4,
        'packs'    => [
            ['label' => '250 g', 'price' => 150, 'mrp' => 170],
            ['label' => '500 g', 'price' => 285, 'mrp' => 320],
        ],
        'defaultPack' => 0,
    ],
    [
        'id'       => 'sona-masoori',
        'title'    => 'Unpolished Raw Rice',
        'category' => 'rice',
        'image'    => $shopUrl('images/cat-rice.jpg'),
        'rank'     => 5,
        'packs'    => [
            ['label' => '1 kg', 'price' => 108, 'mrp' => 120],
            ['label' => '5 kg', 'price' => 510, 'mrp' => 575],
        ],
        'defaultPack' => 0,
    ],
    [
        'id'       => 'foxtail-millet',
        'title'    => 'Heritage Millet & Moong',
        'category' => 'millets',
        'image'    => $shopUrl('images/cat-millets.jpg'),
        'rank'     => 6,
        'packs'    => [
            ['label' => '500 g', 'price' => 98,  'mrp' => 115],
            ['label' => '1 kg',  'price' => 185, 'mrp' => 210],
        ],
        'defaultPack' => 0,
    ],
    [
        'id'       => 'wood-pressed-oil',
        'title'    => 'Wood-Pressed Sesame Oil',
        'category' => 'oils',
        'image'    => $shopUrl('images/cat-oils.jpg'),
        'rank'     => 7,
        'packs'    => [
            ['label' => '500 ml', 'price' => 245, 'mrp' => 275],
            ['label' => '1 L',    'price' => 465, 'mrp' => 520],
        ],
        'defaultPack' => 1,
    ],
    [
        'id'       => 'a2-cow-ghee',
        'title'    => 'Bilona A2 Desi Cow Ghee',
        'category' => 'ghee',
        'image'    => $shopUrl('images/cat-ghee.jpg'),
        'rank'     => 8,
        'packs'    => [
            ['label' => '250 ml', 'price' => 490,  'mrp' => 540],
            ['label' => '500 ml', 'price' => 940,  'mrp' => 1040],
            ['label' => '1 L',    'price' => 1820, 'mrp' => 1980],
        ],
        'defaultPack' => 1,
    ],
];
?>

<section class="shop-page-section" aria-labelledby="shopPageHeading">
  <div class="shop-page-container">

    <!-- Page Intro -->
    <header class="shop-page-header">
      <span class="shop-eyebrow">OUR COLLECTION</span>
      <h1 class="shop-page-title" id="shopPageHeading">
        Shop Natural <em class="shop-title-accent">Goodness</em>
      </h1>
      <p class="shop-page-sub">
        Thoughtfully sourced staples, from our farms to your home.
      </p>
    </header>

    <!-- Category Pill Filters -->
    <div class="shop-categories-bar" role="tablist" aria-label="Product categories">
      <?php foreach ($shopCategories as $idx => $cat): ?>
        <button
          type="button"
          class="shop-cat-pill<?php echo $idx === 0 ? ' is-active' : ''; ?>"
          data-shop-cat="<?php echo htmlspecialchars($cat['key'], ENT_QUOTES, 'UTF-8'); ?>"
          role="tab"
          aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
        >
          <span class="shop-cat-icon" aria-hidden="true"><?php echo $cat['icon']; ?></span>
          <span><?php echo htmlspecialchars($cat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Toolbar: Count + Sort -->
    <div class="shop-toolbar">
      <p class="shop-count" id="shopProductCount">
        <?php echo count($shopProducts); ?> products
      </p>

      <div class="shop-toolbar-right">
        <label for="shopSortSelect" class="shop-sort-label">Sort by:</label>
        <select id="shopSortSelect" class="shop-sort-select">
          <option value="featured">Best Sellers</option>
          <option value="price-asc">Price: Low to High</option>
          <option value="price-desc">Price: High to Low</option>
          <option value="name-asc">Name: A to Z</option>
        </select>
      </div>
    </div>

    <!-- 4-Column Product Grid -->
    <div class="shop-grid" id="shopProductGrid">
      <?php foreach ($shopProducts as $product):
        $defIdx = $product['defaultPack'];
        $defPack = $product['packs'][$defIdx];
      ?>
        <article
          class="shop-card"
          data-category="<?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?>"
          data-rank="<?php echo (int) $product['rank']; ?>"
          data-price="<?php echo (int) $defPack['price']; ?>"
          data-title="<?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>"
        >
          <div class="shop-card-media">
            <button type="button" class="shop-wish-btn" aria-label="Add <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?> to wishlist" aria-pressed="false">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
              </svg>
            </button>
            <a href="product.php?id=<?php echo htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="View <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>">
              <img
                src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>"
                loading="lazy"
                decoding="async"
              />
            </a>
          </div>

          <div class="shop-card-body">
            <h2 class="shop-card-title">
              <a href="product.php?id=<?php echo htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8'); ?>" style="color:inherit;text-decoration:none;">
                <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>
              </a>
            </h2>
            <p class="shop-pack-label">Choose pack size:</p>

            <div class="shop-pack-pills" role="group" aria-label="Pack sizes for <?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?>">
              <?php foreach ($product['packs'] as $pIdx => $pack): ?>
                <button
                  type="button"
                  class="shop-pack-pill<?php echo $pIdx === $defIdx ? ' is-active' : ''; ?>"
                  data-pack-price="<?php echo (int) $pack['price']; ?>"
                  data-pack-mrp="<?php echo (int) $pack['mrp']; ?>"
                >
                  <?php echo htmlspecialchars($pack['label'], ENT_QUOTES, 'UTF-8'); ?>
                </button>
              <?php endforeach; ?>
            </div>

            <div class="shop-price-row">
              <span class="shop-price">&#8377;<?php echo (int) $defPack['price']; ?></span>
              <span class="shop-mrp">&#8377;<?php echo (int) $defPack['mrp']; ?></span>
            </div>

            <button type="button" class="shop-add-btn">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
              </svg>
              <span>Add to Cart</span>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
