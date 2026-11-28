<?php $bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : ''; ?>
<section class="page-banner banner-clients"<?= PageSectionColor::bannerAttr('clients', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Clients</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: "Organizations We've Worked With") ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Trusted partner for defense, government, and public infrastructure institutions across Bangladesh.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('clients', 'grid') ?>>
<div class="wrap section">
  <?php if (!empty($sectors)): ?>
    <div class="svc-filters" data-reveal="down" role="tablist" aria-label="Filter clients by sector">
      <button type="button" class="svc-tab active" data-cli-filter="all">All Organizations (<?= count($clients) ?>)</button>
      <?php foreach ($sectors as $sec): ?>
        <button type="button" class="svc-tab" data-cli-filter="<?= Helper::e($sec) ?>"><?= Helper::e($sec) ?></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="clients-arch-grid">
    <?php foreach ($clients as $i => $client): ?>
      <?php $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up'); ?>
      <article class="client-arch-card" data-cli-sector="<?= Helper::e($client['sector'] ?? 'Government & Infrastructure') ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 4) * 70 ?>">
        <div class="client-arch-logo">
          <img src="<?= Helper::e(Helper::asset($client['logo_path'])) ?>" loading="lazy" alt="<?= Helper::e($client['name']) ?>">
        </div>
        <span class="client-sector-pill"><?= Helper::e($client['sector'] ?? 'Public Sector') ?></span>
        <h3><?= Helper::e($client['name']) ?></h3>
        <?php if (!empty($client['linked_project_slug'])): ?>
          <a class="client-proj-link" href="<?= Helper::url('/projects/' . $client['linked_project_slug']) ?>">View Related Project &rarr;</a>
        <?php endif; ?>
        <span class="proj-sweep-bar" aria-hidden="true"></span>
      </article>
    <?php endforeach; ?>
  </div>
</div>
</section>
