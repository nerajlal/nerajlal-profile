<?php
$shopify_apps = [
    [
        'category' => 'Loyalty & Rewards',
        'title' => 'Profit Saver',
        'summary' => '7-tier customer loyalty rewards app that automates discount voucher delivery and tracks campaigns.',
        'architecture' => 'Built with Laravel & React (Polaris UI) using Shopify GraphQL Admin API and verified order webhooks to prevent fraudulent voucher claims and reduce API overhead.',
        'features' => ['7-tier automated loyalty & voucher engine', 'Real-time order webhook synchronization', 'Anti-fraud voucher validation', 'Merchant campaign analytics'],
        'stack' => 'Laravel · React · GraphQL · Shopify Polaris · Webhooks',
        'primaryLabel' => 'Shopify App Store',
        'primaryUrl' => 'https://apps.shopify.com/7-tier-loyalty',
        'secondaryLabel' => 'Case Notes',
        'secondaryUrl' => 'https://task19.com/shopify-apps/profit-saver/'
    ],
    [
        'category' => 'Conversion',
        'title' => 'Page Booster',
        'summary' => 'E-commerce conversion tool offering smart discount coupon tiers, countdowns, and bundle campaigns.',
        'architecture' => 'Combines lightweight storefront Liquid/JS blocks with a Laravel backend to render high-converting discount tiers without slowing storefront LCP.',
        'features' => ['Smart tiered discount coupons', 'Configurable urgency countdowns', 'Product bundle campaigns', 'Theme App Extension integration'],
        'stack' => 'Laravel · Liquid · JavaScript · Shopify App Bridge',
        'primaryLabel' => 'Shopify App Store',
        'primaryUrl' => 'https://apps.shopify.com/product-discount-3',
        'secondaryLabel' => 'Case Notes',
        'secondaryUrl' => 'https://task19.com/shopify-apps/page-booster/'
    ],
    [
        'category' => 'Pricing Rules',
        'title' => 'Marginmate Pricing',
        'summary' => 'Dynamic margin and tier pricing manager built to configure custom store pricing rules automatically.',
        'architecture' => 'Processes bulk catalog pricing rules via GraphQL bulk operations and background queues so large merchant inventories stay synced reliably.',
        'features' => ['Automated margin & tier pricing rules', 'Bulk catalog GraphQL synchronization', 'Customer-group pricing overrides', 'Queue-backed background processing'],
        'stack' => 'Laravel · React · GraphQL · MySQL · Queues',
        'primaryLabel' => 'Shopify App Store',
        'primaryUrl' => 'https://apps.shopify.com/custom-pricing-and-loyalty',
        'secondaryLabel' => 'Case Notes',
        'secondaryUrl' => 'https://task19.com/shopify-apps/marginmate-custom-pricing/'
    ],
    [
        'category' => 'Merchandising',
        'title' => 'Variant Image Manager',
        'summary' => 'Organizes product pages by mapping multiple images per variant, cleaning up cluttered layouts.',
        'architecture' => 'Maps variant-to-media relationships via Shopify Admin API and injects a fast storefront gallery filter that responds instantly on variant selection.',
        'features' => ['Multi-image per variant mapping', 'Instant storefront gallery filtering', 'Cleaner product detail layouts', 'Zero-flicker theme integration'],
        'stack' => 'Laravel · React · Shopify Liquid · Admin API',
        'primaryLabel' => 'Shopify App Store',
        'primaryUrl' => 'https://apps.shopify.com/variant-2',
        'secondaryLabel' => 'Case Notes',
        'secondaryUrl' => 'https://task19.com/shopify-apps/variant-image-manager/'
    ],
    [
        'category' => 'Storefront & OS 2.0 Blocks',
        'title' => 'SectionKit – Theme Sections & Blocks',
        'summary' => 'Add polished product-page blocks, delivery estimates, trust details, and storefront utilities to Online Store 2.0 themes — choose a block and customize it in the theme editor.',
        'architecture' => 'Built as 100% native Shopify Online Store 2.0 Theme App Extension blocks with Liquid schemas and lightweight storefront assets, customizable directly inside the Shopify Theme Editor.',
        'features' => [
            '32+ customizable widget choices',
            'Trust strips, policy badges & guarantees',
            'Merchant-controlled delivery timelines',
            'Promotion banners & stock status notes',
            'Free plan available ($0/month)',
            '100% native Shopify Theme Editor blocks'
        ],
        'stack' => 'Shopify OS 2.0 · Theme App Extensions · Liquid · Schema JSON',
        'primaryLabel' => '',
        'primaryUrl' => '',
        'secondaryLabel' => '',
        'secondaryUrl' => ''
    ]
];
?>
<section id="shopify-apps" class="band band-soft">
  <div class="wrap">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:1.25rem; margin-bottom:2rem;" class="reveal">
      <div>
        <div class="section-tag">Shopify App Store</div>
        <h2 class="section-title" style="margin-bottom:0.4rem;">Released Shopify Apps</h2>
        <p class="section-desc">Production apps and Online Store 2.0 blocks built for Shopify merchants. Click any card for technical details.</p>
      </div>

      <div class="slider-controls">
        <button type="button" id="apps-prev" class="slider-btn" aria-label="Previous apps">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" id="apps-next" class="slider-btn" aria-label="Next apps">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>
    </div>

    <div class="slider-track reveal" id="apps-slider">
      <?php foreach ($shopify_apps as $app): ?>
        <article class="card card-interactive card-pad slider-slide" style="display:flex; flex-direction:column; justify-content:space-between; cursor:pointer;" data-case="<?php echo htmlspecialchars(json_encode($app), ENT_QUOTES, 'UTF-8'); ?>">
          <div>
            <span class="tag" style="background:var(--accent-soft); color:var(--accent); margin-bottom:0.85rem;"><?php echo htmlspecialchars($app['category']); ?></span>
            <h3 style="font-family:var(--font-display); font-size:1.12rem; font-weight:700; margin-bottom:0.45rem;">
              <?php echo htmlspecialchars($app['title']); ?>
            </h3>
            <p style="font-size:0.86rem; color:var(--ink-2); line-height:1.6;">
              <?php echo htmlspecialchars($app['summary']); ?>
            </p>
          </div>
          <div style="margin-top:1.35rem; padding-top:0.9rem; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; font-size:0.8rem;">
            <?php if (!empty($app['primaryUrl'])): ?>
              <a href="<?php echo htmlspecialchars($app['primaryUrl']); ?>" target="_blank" rel="noopener noreferrer" data-external="true" style="font-weight:600; color:var(--accent);">App Store &nearr;</a>
            <?php else: ?>
              <span style="font-weight:600; color:var(--accent);">OS 2.0 &middot; Free Plan</span>
            <?php endif; ?>
            <span style="color:var(--ink-3); font-weight:500;">Details &rarr;</span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="slider-dots" id="apps-dots" aria-label="Slide pagination"></div>
  </div>
</section>
