<?php
$current = basename($_SERVER['PHP_SELF']);
function nav_active($file) {
    global $current;
    return $current === $file ? 'active' : '';
}
?>
<nav class="navbar navbar-expand-lg navbar-light site-nav" id="mainNav" aria-label="Main navigation">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/">
      <span class="brand-mark">IF</span>
      <span class="brand-name">IdleForged</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
      aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= nav_active('index.php') ?>" href="<?= BASE_URL ?>/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= nav_active('demos.php') ?>" href="<?= BASE_URL ?>/demos.php">Demos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= nav_active('about.php') ?>" href="<?= BASE_URL ?>/about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= nav_active('audit.php') ?>" href="<?= BASE_URL ?>/audit.php">Free Audit</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= nav_active('contact.php') ?>" href="<?= BASE_URL ?>/contact.php">Contact</a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="btn btn-wa btn-sm" href="<?= whatsapp_link() ?>" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Chat with us
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
