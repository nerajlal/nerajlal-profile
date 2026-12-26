<?php
$featured_projects = [
    [
        'filter' => 'ai,saas',
        'title' => 'WritePost',
        'category' => 'AI Content Operations SaaS',
        'image' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=450&fit=crop',
        'summary' => 'Live SaaS for agencies and multi-site businesses managing content across client websites from one workspace using Claude APIs.',
        'architecture' => 'Built with Python, Claude API, and project-level REST APIs to publish directly to WordPress, Shopify, and custom frontends without altering existing site design. Includes Shopify edition (shopify.writepost.app).',
        'features' => [
            'Claude API-powered blog generation using brand voice, products & audience context',
            'Editorial approval workflow, scheduling, version recovery & social repurposing',
            'SEO health checks, internal linking & product-page accordions',
            'Direct REST API publishing to WordPress, Shopify & custom frontends'
        ],
        'tags' => ['Claude API', 'Python', 'REST APIs', 'Shopify'],
        'stack' => 'Claude API · Python · REST APIs · Shopify (shopify.writepost.app)',
        'primaryLabel' => 'Visit WritePost',
        'primaryUrl' => 'https://writepost.app',
        'secondaryLabel' => 'Shopify Edition',
        'secondaryUrl' => 'https://shopify.writepost.app'
    ],
    [
        'filter' => 'ai,python',
        'title' => 'Macoo',
        'category' => 'AI-Powered Desktop Assistant',
        'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800&h=450&fit=crop',
        'summary' => 'Autonomous AI agent bridging natural-language voice commands to deterministic macOS automation and developer tool execution.',
        'architecture' => 'Engineered an intent-resolution layer with Gemini function calling and contextual memory to execute reliable multi-step OS and developer workflows.',
        'features' => [
            'Autonomous AI agent with deterministic macOS automation',
            'Gemini API function calling & intent-resolution layer',
            'Contextual memory for multi-step operations',
            'Voice-driven developer tool execution'
        ],
        'tags' => ['Python', 'Gemini API', 'Function Calling'],
        'stack' => 'Python · Gemini API · Function Calling · System Automation',
        'primaryLabel' => 'GitHub Repo',
        'primaryUrl' => 'https://github.com/nerajlal',
        'secondaryLabel' => '',
        'secondaryUrl' => ''
    ],
    [
        'filter' => 'saas,python',
        'title' => 'MetoMenu',
        'category' => 'Restaurant Management SaaS',
        'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&h=450&fit=crop',
        'summary' => 'Multi-tenant SaaS backend with schema-level tenant isolation, granular RBAC, real-time order workflows, and Redis caching.',
        'architecture' => 'Architected with Python, MySQL, and Redis caching for sub-second responses, cutting tenant onboarding time by 50%.',
        'features' => [
            'Multi-tenant SaaS backend with schema-level tenant isolation',
            'Granular RBAC cutting tenant onboarding time by 50%',
            'Real-time order workflows & analytics dashboards',
            'Redis caching for sub-second response times'
        ],
        'tags' => ['Python', 'MySQL', 'Redis', 'REST APIs'],
        'stack' => 'Python · MySQL · Redis · REST APIs',
        'primaryLabel' => 'Live Demo',
        'primaryUrl' => 'https://metomenu.metora.in/',
        'secondaryLabel' => '',
        'secondaryUrl' => ''
    ]
];
?>
<section id="projects" class="band">
  <div class="wrap">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:1.5rem; margin-bottom:2.5rem;" class="reveal">
      <div>
        <div class="section-tag">Selected Work</div>
        <h2 class="section-title" style="margin-bottom:0.4rem;">Key Projects</h2>
        <p class="section-desc">Click any project card to inspect its architecture, LLM integrations, and capabilities.</p>
      </div>

      <div class="filter-bar" role="tablist" aria-label="Filter projects">
        <button class="filter-btn is-active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="ai">Applied AI</button>
        <button class="filter-btn" data-filter="saas">SaaS</button>
        <button class="filter-btn" data-filter="python">Python</button>
      </div>
    </div>

    <div class="grid-3 reveal">
      <?php foreach ($featured_projects as $p): ?>
        <article class="card card-interactive project-card" data-category="<?php echo htmlspecialchars($p['filter']); ?>" data-case="<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>">
          <div class="project-media">
            <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" loading="lazy">
            <span class="project-badge"><?php echo htmlspecialchars($p['category']); ?></span>
          </div>
          <div class="project-body">
            <h3 style="font-family:var(--font-display); font-size:1.25rem; font-weight:700; margin-bottom:0.45rem;">
              <?php echo htmlspecialchars($p['title']); ?>
            </h3>
            <p style="font-size:0.9rem; color:var(--ink-2); line-height:1.6; margin-bottom:1.1rem;">
              <?php echo htmlspecialchars($p['summary']); ?>
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.25rem;">
              <?php foreach ($p['tags'] as $t): ?>
                <span class="tag"><?php echo htmlspecialchars($t); ?></span>
              <?php endforeach; ?>
            </div>
            <div style="margin-top:auto; padding-top:1rem; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:0.84rem; font-weight:600; color:var(--accent);">Inspect Case &rarr;</span>
              <a href="<?php echo htmlspecialchars($p['primaryUrl']); ?>" target="_blank" rel="noopener noreferrer" data-external="true" class="btn btn-outline btn-sm">
                <?php echo htmlspecialchars($p['primaryLabel']); ?> &nearr;
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
