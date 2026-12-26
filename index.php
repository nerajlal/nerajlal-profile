<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neraj Lal S &mdash; Full-Stack Engineer</title>
    <link rel="icon" href="public/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="public/assets/avatar-3d.jpg">
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo filemtime(__DIR__ . '/public/css/style.css'); ?>">
</head>
<body>
    <div id="scroll-progress" class="scroll-progress"></div>

    <?php include 'partials/_navigation.php'; ?>

    <main>
        <?php include 'partials/_hero.php'; ?>
        <?php include 'partials/_about.php'; ?>
        <?php include 'partials/_projects.php'; ?>
        <?php include 'partials/_shopify_apps.php'; ?>
        <?php include 'partials/_skills.php'; ?>
        <?php include 'partials/_experience.php'; ?>
        <?php include 'partials/_testimonials.php'; ?>
        <?php include 'partials/_contact.php'; ?>
    </main>

    <?php include 'partials/_footer.php'; ?>

    <!-- Interactive Case Study Drawer -->
    <div id="drawer-backdrop" class="drawer-backdrop" aria-hidden="true"></div>
    <aside id="case-drawer" class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawer-title">
        <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:1rem; border-bottom:1px solid var(--border);">
            <span id="drawer-kicker" class="tag" style="background:var(--accent-soft); color:var(--accent);"></span>
            <button id="drawer-close" class="btn btn-outline btn-sm">Close [Esc]</button>
        </div>

        <div>
            <h2 id="drawer-title" class="section-title" style="font-size:1.75rem; margin-bottom:0.65rem;"></h2>
            <p id="drawer-summary" style="color:var(--ink-2); line-height:1.7;"></p>
        </div>

        <div style="padding-top:1.15rem; border-top:1px solid var(--border);">
            <div style="font-family:var(--font-mono); font-size:0.74rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--ink-3); margin-bottom:0.45rem;">Architecture &amp; Approach</div>
            <p id="drawer-arch" style="font-size:0.94rem; color:var(--ink-2); line-height:1.7;"></p>
        </div>

        <div style="padding-top:1.15rem; border-top:1px solid var(--border);">
            <div style="font-family:var(--font-mono); font-size:0.74rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--ink-3); margin-bottom:0.55rem;">Key Capabilities</div>
            <ul id="drawer-features" class="bullet-list" style="margin:0;"></ul>
        </div>

        <div style="padding-top:1.15rem; border-top:1px solid var(--border);">
            <div style="font-family:var(--font-mono); font-size:0.74rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--ink-3); margin-bottom:0.35rem;">Stack</div>
            <div id="drawer-stack" style="font-family:var(--font-mono); font-size:0.8rem; color:var(--ink);"></div>
        </div>

        <div style="margin-top:auto; padding-top:1.25rem; border-top:1px solid var(--border); display:flex; flex-wrap:wrap; gap:0.75rem;">
            <a id="drawer-primary-link" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary"></a>
            <a id="drawer-secondary-link" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline"></a>
        </div>
    </aside>

    <script src="public/js/app.js?v=<?php echo filemtime(__DIR__ . '/public/js/app.js'); ?>"></script>
</body>
</html>
