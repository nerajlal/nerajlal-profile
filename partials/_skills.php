<section id="skills" class="band">
  <div class="wrap">
    <div class="section-head reveal">
      <div class="section-tag">Capabilities</div>
      <h2 class="section-title">Interactive Stack Explorer</h2>
      <p class="section-desc">Select a domain to inspect the technologies, architectural patterns, and production metrics behind it.</p>
    </div>

    <div class="explorer reveal">
      <div class="explorer-nav" role="tablist" aria-label="Technical domains">
        <button class="explorer-btn is-active" data-stack-tab="backend">
          <div style="font-weight:700; font-size:0.95rem;">Backend Architecture</div>
          <div style="font-size:0.78rem; color:var(--ink-3);">Python, Django, FastAPI, GraphQL</div>
        </button>
        <button class="explorer-btn" data-stack-tab="ai">
          <div style="font-weight:700; font-size:0.95rem;">Applied AI &amp; LLMs</div>
          <div style="font-size:0.78rem; color:var(--ink-3);">Claude, Gemini, OpenAI, Agents</div>
        </button>
        <button class="explorer-btn" data-stack-tab="databases">
          <div style="font-weight:700; font-size:0.95rem;">Databases &amp; Caching</div>
          <div style="font-size:0.78rem; color:var(--ink-3);">PostgreSQL, MySQL, Redis</div>
        </button>
        <button class="explorer-btn" data-stack-tab="devops">
          <div style="font-weight:700; font-size:0.95rem;">Frontend &amp; DevOps</div>
          <div style="font-size:0.78rem; color:var(--ink-3);">React, TypeScript, Docker, Nginx</div>
        </button>
      </div>

      <div class="card card-pad-lg">
        <div class="explorer-panel" data-stack-panel="backend">
          <span class="tag" style="background:var(--accent-soft); color:var(--accent); margin-bottom:0.75rem;">Core Systems</span>
          <h3 style="font-family:var(--font-display); font-size:1.5rem; font-weight:700; margin-bottom:0.6rem;">Python Backends &amp; Multi-Tenant APIs</h3>
          <p style="color:var(--ink-2); line-height:1.7; margin-bottom:1.25rem;">
            Shipping production REST and GraphQL APIs in Python, Django, and FastAPI with OAuth2, JWT, RBAC, event-driven webhooks, and schema-level multi-tenant isolation.
          </p>
          <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.5rem;">
            <span class="tag">Python</span><span class="tag">Django</span><span class="tag">FastAPI</span><span class="tag">REST APIs</span><span class="tag">GraphQL</span><span class="tag">Webhooks</span><span class="tag">OAuth2 / JWT</span><span class="tag">RBAC</span><span class="tag">Multi-Tenant</span>
          </div>
          <div class="grid-3" style="gap:1rem;">
            <div class="stat-tile"><div class="stat-num">-40%</div><div class="stat-lbl">API Overhead</div></div>
            <div class="stat-tile"><div class="stat-num">-35%</div><div class="stat-lbl">Sync Errors &amp; Onboarding</div></div>
            <div class="stat-tile"><div class="stat-num">&lt; 1s</div><div class="stat-lbl">Response Latency</div></div>
          </div>
        </div>

        <div class="explorer-panel" data-stack-panel="ai" style="display:none;">
          <span class="tag" style="background:var(--accent-soft); color:var(--accent); margin-bottom:0.75rem;">Applied AI</span>
          <h3 style="font-family:var(--font-display); font-size:1.5rem; font-weight:700; margin-bottom:0.6rem;">Claude, Gemini &amp; Agentic Workflows</h3>
          <p style="color:var(--ink-2); line-height:1.7; margin-bottom:1.25rem;">
            Building production LLM features with Claude API, Gemini API, and OpenAI API&mdash;including function calling, prompt evaluation, catalog automation, and autonomous desktop agents.
          </p>
          <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.5rem;">
            <span class="tag">Claude API</span><span class="tag">Gemini API</span><span class="tag">OpenAI API</span><span class="tag">Function Calling</span><span class="tag">Prompt Evaluation</span><span class="tag">Agentic Workflows</span>
          </div>
          <div class="grid-2" style="gap:1rem;">
            <div class="stat-tile"><div class="stat-num">-80%</div><div class="stat-lbl">Manual Merchant Effort</div></div>
            <div class="stat-tile"><div class="stat-num">+30%</div><div class="stat-lbl">Internal Delivery Speed</div></div>
          </div>
        </div>

        <div class="explorer-panel" data-stack-panel="databases" style="display:none;">
          <span class="tag" style="background:var(--accent-soft); color:var(--accent); margin-bottom:0.75rem;">Data Layer</span>
          <h3 style="font-family:var(--font-display); font-size:1.5rem; font-weight:700; margin-bottom:0.6rem;">Relational Schemas &amp; Redis Caching</h3>
          <p style="color:var(--ink-2); line-height:1.7; margin-bottom:1.25rem;">
            Designing high-throughput relational schemas, indexing strategies, query optimisation, and Redis caching layers across PostgreSQL and MySQL.
          </p>
          <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.5rem;">
            <span class="tag">PostgreSQL</span><span class="tag">MySQL</span><span class="tag">Redis Caching</span><span class="tag">Schema Design</span><span class="tag">Query Optimisation</span>
          </div>
          <div class="grid-2" style="gap:1rem;">
            <div class="stat-tile"><div class="stat-num">-25%</div><div class="stat-lbl">Server Traffic Load</div></div>
            <div class="stat-tile"><div class="stat-num">-50%</div><div class="stat-lbl">Tenant Onboarding Time</div></div>
          </div>
        </div>

        <div class="explorer-panel" data-stack-panel="devops" style="display:none;">
          <span class="tag" style="background:var(--accent-soft); color:var(--accent); margin-bottom:0.75rem;">Frontend &amp; Infrastructure</span>
          <h3 style="font-family:var(--font-display); font-size:1.5rem; font-weight:700; margin-bottom:0.6rem;">React, TypeScript, Docker &amp; Cloud</h3>
          <p style="color:var(--ink-2); line-height:1.7; margin-bottom:1.25rem;">
            Building React &amp; TypeScript interfaces alongside Shopify GraphQL/Polaris, and owning production DigitalOcean deployments with Docker, Linux, Nginx, and CI/CD.
          </p>
          <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:1.5rem;">
            <span class="tag">React</span><span class="tag">TypeScript</span><span class="tag">Node.js</span><span class="tag">Docker</span><span class="tag">DigitalOcean</span><span class="tag">Linux / Nginx</span><span class="tag">CI/CD</span><span class="tag">Shopify GraphQL/Polaris</span>
          </div>
          <div class="grid-2" style="gap:1rem;">
            <div class="stat-tile"><div class="stat-num">99.9%</div><div class="stat-lbl">Uptime Under Peak Load</div></div>
            <div class="stat-tile"><div class="stat-num">End-to-End</div><div class="stat-lbl">Discovery to Rollout</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
