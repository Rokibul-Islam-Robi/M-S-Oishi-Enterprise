<?php $bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : ''; ?>
<section class="page-banner banner-services"<?= PageSectionColor::bannerAttr('services', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Services</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: ($site['services_title'] ?? 'Scope of works')) ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: ($site['services_intro'] ?? '')) ?></p>
  </div>
</section>

<!-- 1. Core Capabilities Showcase -->
<section class="section-band"<?= PageSectionColor::attr('services', 'intro_grid') ?>>
<div class="wrap section">
  <div class="section-head-center" data-reveal="up">
    <p class="section-kicker" data-reveal="down">CORE SECTOR CAPABILITIES</p>
    <h2 class="capabilities-title" data-reveal="up" data-delay="50"><?= Helper::e($site['capabilities_title'] ?? 'Our capabilities') ?></h2>
    <p class="capabilities-subtitle" data-reveal="up" data-delay="100"><?= Helper::e($site['capabilities_subtitle'] ?? 'Excellence in execution') ?></p>
  </div>
  <div class="features">
    <?php foreach ($capabilities as $i => $cap): ?>
      <?php $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up'); ?>
      <article class="feature-card" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 3) * 100 ?>">
        <div class="feature-media">
          <img loading="lazy" src="<?= Helper::e(Helper::asset($cap['image_path'])) ?>" alt="<?= Helper::e($cap['title']) ?>">
        </div>
        <div class="feature-body">
          <h3><?= Helper::e($cap['title']) ?></h3>
          <p><?= Helper::e($cap['scope']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- 2. 12 Grouped Service Categories -->
<section class="shade"<?= PageSectionColor::attr('services', 'methodology') ?>>
  <div class="wrap section">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">12 SERVICE CATEGORIES</p>
      <h2 data-reveal="up" data-delay="50">Specialized Engineering &amp; Supply Services</h2>
      <p class="section-intro" data-reveal="up" data-delay="100">Grouped across Civil &amp; Infrastructure, Electromechanical &amp; Energy, and Supply, Medical &amp; Environment. Select any category to view full scope and deliverables.</p>
    </div>

    <?php if (!empty($serviceGroups)): ?>
      <div class="svc-filters" data-reveal="down" data-delay="120" role="tablist" aria-label="Filter services by category group">
        <button type="button" class="svc-tab active" data-svc-filter="all">All Categories (<?= count($services) ?>)</button>
        <?php foreach ($serviceGroups as $grp): ?>
          <button type="button" class="svc-tab" data-svc-filter="<?= Helper::e($grp) ?>"><?= Helper::e($grp) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="svc-grid">
      <?php foreach ($services as $i => $svc): ?>
        <?php
          $dir = $i % 4 === 0 ? 'left' : ($i % 4 === 3 ? 'right' : 'up');
          $deliv = array_values(array_filter(array_map('trim', explode('|', (string) ($svc['deliverables'] ?? '')))));
        ?>
        <a class="svc-card" href="<?= Helper::url('/services/' . $svc['slug']) ?>" data-svc-group="<?= Helper::e($svc['category_group'] ?? '') ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 4) * 75 ?>">
          <div class="svc-card-top">
            <span class="svc-icon" data-icon="<?= Helper::e($svc['icon_key']) ?>"></span>
            <span class="svc-group-pill"><?= Helper::e($svc['category_group'] ?? 'Service') ?></span>
          </div>
          <h3><?= Helper::e($svc['title']) ?></h3>
          <p><?= Helper::e($svc['short_description']) ?></p>
          <?php if (!empty($deliv)): ?>
            <ul class="svc-mini-list">
              <?php foreach (array_slice($deliv, 0, 2) as $d): ?>
                <li><?= Helper::e($d) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <span class="svc-more">View scope &amp; deliverables <span>&rarr;</span></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Verified Enlistments & Machinery Fleet (Profile Book-6.pdf) -->
<section class="section-band"<?= PageSectionColor::attr('services', 'equipment') ?>>
<div class="wrap section">
  <div class="section-head-center">
    <p class="section-kicker" data-reveal="down">VERIFIED RESOURCES</p>
    <h2 data-reveal="up" data-delay="50">Enlistments &amp; Company-Owned Fleet</h2>
    <p class="section-intro" data-reveal="up" data-delay="100">Backed by top-tier defense and government enlistments alongside our own heavy construction and drilling machinery.</p>
  </div>
  <div class="fleet-grid">
    <article class="fleet-card" data-reveal="left">
      <div class="fleet-icon" data-icon="shield"></div>
      <h3>1st Class Enlistments</h3>
      <p>CAAB (A-Unltd Civil &amp; E/M), MES (Class B, Index E in C/B-199), DGDP (Groups 1–12), Bangladesh Navy (NSSD), Mongla Port &amp; ABC Electrical Licence (C20230008455).</p>
      <div class="fleet-watermark fleet-watermark-target" aria-hidden="true">
        <svg viewBox="0 0 220 220" fill="none">
          <circle cx="155" cy="155" r="110" stroke="currentColor" stroke-width="26" opacity="0.6"/>
          <circle cx="155" cy="155" r="64" stroke="currentColor" stroke-width="20" opacity="0.8"/>
          <circle cx="155" cy="155" r="26" fill="currentColor" opacity="0.95"/>
        </svg>
      </div>
    </article>
    <article class="fleet-card" data-reveal="up" data-delay="90">
      <div class="fleet-icon" data-icon="truck"></div>
      <h3>Heavy Construction Fleet</h3>
      <p>Company-owned Excavators, Bulldozers, Dredgers, Cranes, Vibratory Rollers, Dump Trucks, Concrete Mixers, and Horizontal Directional Drilling (HDD) Rigs.</p>
      <div class="fleet-watermark fleet-watermark-peak" aria-hidden="true">
        <svg viewBox="0 0 200 230" fill="none">
          <polygon points="115,15 15,230 115,230" fill="currentColor" opacity="0.85"/>
          <polygon points="115,15 195,230 115,230" fill="currentColor" opacity="0.45"/>
        </svg>
      </div>
    </article>
    <article class="fleet-card" data-reveal="right" data-delay="180">
      <div class="fleet-icon" data-icon="award"></div>
      <h3>Financial &amp; QA Capacity</h3>
      <p>103,37,69,185.00 TK 5-year construction turnover (2022–2026) with dedicated Civil, Electrical, Design, and Quality Control engineers supervising every site.</p>
      <div class="fleet-watermark fleet-watermark-target" aria-hidden="true">
        <svg viewBox="0 0 220 220" fill="none">
          <circle cx="155" cy="155" r="110" stroke="currentColor" stroke-width="26" opacity="0.6"/>
          <circle cx="155" cy="155" r="64" stroke="currentColor" stroke-width="20" opacity="0.8"/>
          <circle cx="155" cy="155" r="26" fill="currentColor" opacity="0.95"/>
        </svg>
      </div>
    </article>
  </div>
</div>
</section>
