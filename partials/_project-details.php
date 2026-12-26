<section id="project-details" class="band" style="padding-top:3.5rem;">
  <div class="wrap wrap-narrow">
    <div style="margin-bottom:2rem;">
      <a href="/#projects" class="btn-outline">&larr; All Work</a>
    </div>

    <div style="padding-bottom:2rem; border-bottom:1px solid var(--ink); margin-bottom:2rem;">
      <div class="section-kicker"><?php echo htmlspecialchars($project['category']); ?></div>
      <h1 class="section-heading" style="font-size:2.5rem; margin-bottom:0.65rem;">
        <?php echo htmlspecialchars($project['title']); ?>
      </h1>
      <p style="font-size:1.05rem; color:var(--ink-2); line-height:1.7;">
        <?php echo htmlspecialchars($project['description']); ?>
      </p>
    </div>

    <div style="margin-bottom:2.25rem; border:1px solid var(--rule);">
      <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" style="width:100%; max-height:380px; object-fit:cover;">
    </div>

    <div style="margin-bottom:2.25rem;">
      <div class="section-kicker" style="margin-bottom:0.5rem;">Overview</div>
      <p style="color:var(--ink-2); line-height:1.75;">
        <?php echo htmlspecialchars($project['long_description']); ?>
      </p>
    </div>

    <div class="spec-table" style="margin-bottom:2.25rem;">
      <div class="spec-row">
        <div class="spec-key">Key Features</div>
        <div>
          <ul class="cv-bullets" style="margin-bottom:0;">
            <?php foreach ($project['features'] as $feature): ?>
              <li><?php echo htmlspecialchars($feature); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="spec-row">
        <div class="spec-key">Technologies</div>
        <div class="spec-val"><?php echo htmlspecialchars(implode(' · ', $project['technologies'])); ?></div>
      </div>
    </div>

    <div style="display:flex; flex-wrap:wrap; gap:1rem;">
      <a href="<?php echo htmlspecialchars($project['github']); ?>" target="_blank" rel="noopener noreferrer" class="btn-outline">View Code &nearr;</a>
      <a href="<?php echo htmlspecialchars($project['demo']); ?>" target="_blank" rel="noopener noreferrer" class="btn-ink">Live Demo &nearr;</a>
    </div>
  </div>
</section>
