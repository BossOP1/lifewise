<?php
/** @var string $path */
/** @var array $services @var array $navServices @var array $providers */
$isService = $path === '/services/' || find_by($services, 'path', $path) !== null;
?>
    <header class="site-header<?= $path === '/' ? ' site-header--overlay' : '' ?>" data-site-header>
      <div class="header-inner">
        <a class="brand" href="/" aria-label="LifeWise home"><img src="/images/lifewise-logo.png" alt="LifeWise Counseling and Wellness" width="1200" height="178" /></a>
        <nav id="main-navigation" aria-label="Main navigation" class="nav-links">
          <div class="nav-service-group<?= $isService ? ' is-current' : '' ?>" data-service-group>
            <div class="nav-service-trigger">
              <a href="/services/"<?= current_attr($isService) ?>>Services</a>
              <button type="button" aria-label="Explore services" aria-controls="service-navigation" aria-expanded="false" data-service-toggle><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" /></svg></button>
            </div>
            <div class="nav-service-menu" id="service-navigation" hidden>
              <div class="nav-menu-intro">
                <p class="eyebrow">EXPLORE OUR SERVICES</p>
                <h2>The right support starts with <em>understanding your needs.</em></h2>
                <p>Explore our services and discover approaches tailored to you.</p>
                <a href="<?= CONSULTATION ?>">Begin Here <span aria-hidden="true">↗</span></a>
              </div>
              <div class="nav-service-options">
<?php foreach ($navServices as $i => [$itemPath, $itemLabel]): ?>
                <a href="<?= e($itemPath) ?>"<?= current_attr($path === $itemPath && $i !== 3) ?>><small><?= num($i + 1) ?></small><span><?= e($itemLabel) ?></span><b aria-hidden="true">↗</b></a>
<?php endforeach; ?>
                <a class="nav-all-services" href="/services/"><span>Explore All Services</span><b aria-hidden="true">↗</b></a>
              </div>
            </div>
          </div>
          <a href="/careteam/"<?= current_attr($path === '/careteam/' || find_by($providers, 'path', $path) !== null) ?>>Our Team</a>
          <a href="/reflections/"<?= current_attr($path === '/reflections/' || str_starts_with($path, '/2026/')) ?>>Insights</a>
          <a href="/pricing/"<?= current_attr($path === '/pricing/') ?>>Insurance &amp; Pricing</a>
          <div class="nav-mobile-footer">
            <a href="<?= CONSULTATION ?>">Book a Complimentary 15-Minute Consultation <span aria-hidden="true">↗</span></a>
            <p>Virtual counseling throughout Texas. In person in select locations.</p>
          </div>
        </nav>
        <div class="header-actions">
          <a class="nav-button" href="<?= CONSULTATION ?>">Begin Here <span aria-hidden="true">↗</span></a>
          <button class="menu-toggle" type="button" aria-controls="main-navigation" aria-expanded="false" aria-label="Open navigation" data-menu-toggle><span></span><span></span></button>
        </div>
      </div>
    </header>
