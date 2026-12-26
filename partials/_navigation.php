<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$is_home = ($uri === '/' || $uri === '/index' || $uri === '/index.php');
$home_prefix = $is_home ? '' : '/';
?>
<header id="main-nav" class="topbar">
  <div class="wrap">
    <div class="topbar-inner">
      <a href="<?php echo $home_prefix; ?>#home" class="wordmark">
        <span class="wordmark-dot"></span>
        <span>Neraj Lal</span>
      </a>

      <nav class="nav-list" aria-label="Primary">
        <a href="<?php echo $home_prefix; ?>#about" class="nav-item">About</a>
        <a href="<?php echo $home_prefix; ?>#projects" class="nav-item">Projects</a>
        <a href="<?php echo $home_prefix; ?>#shopify-apps" class="nav-item">Shopify Apps</a>
        <a href="<?php echo $home_prefix; ?>#skills" class="nav-item">Stack</a>
        <a href="<?php echo $home_prefix; ?>#experience" class="nav-item">Experience</a>
        <a href="<?php echo $home_prefix; ?>#contact" class="nav-item">Contact</a>
      </nav>

      <div class="nav-actions">
        <a href="resume" class="btn btn-primary btn-sm">
          Resume / CV &nearr;
        </a>
      </div>

      <button id="mobile-menu-button" class="mobile-btn" aria-label="Toggle Menu">Menu</button>
    </div>

    <div id="mobile-menu" class="mobile-drawer">
      <a href="<?php echo $home_prefix; ?>#about">About</a>
      <a href="<?php echo $home_prefix; ?>#projects">Projects</a>
      <a href="<?php echo $home_prefix; ?>#shopify-apps">Shopify Apps</a>
      <a href="<?php echo $home_prefix; ?>#skills">Stack</a>
      <a href="<?php echo $home_prefix; ?>#experience">Experience</a>
      <a href="<?php echo $home_prefix; ?>#contact">Contact</a>
      <a href="resume" style="color:var(--accent); font-weight:600;">View Resume &nearr;</a>
    </div>
  </div>
</header>
