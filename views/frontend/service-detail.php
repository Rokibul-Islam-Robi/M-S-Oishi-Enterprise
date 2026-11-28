<?php
$bannerBg = !empty($service['image_path']) ? Helper::asset($service['image_path']) : '';
$deliverables = array_values(array_filter(array_map('trim', explode('|', (string) ($service['deliverables'] ?? '')))));
?>
<section class="page-banner banner-services"<?= PageSectionColor::bannerAttr('service_detail', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down">
      <a href="<?= Helper::url('/') ?>">Home</a> /
      <a href="<?= Helper::url('/services') ?>">Services</a> /
      <span><?= Helper::e($service['title']) ?></span>
    </div>
    <span class="svc-detail-pill" data-reveal="down" data-delay="40"><?= Helper::e($service['category_group'] ?? 'Service Category') ?></span>
    <h1 data-reveal="up" data-delay="80"><?= Helper::e($service['title']) ?></h1>
    <p data-reveal="up" data-delay="140"><?= Helper::e($service['short_description']) ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('service_detail', 'overview') ?>>
<div class="wrap section svc-detail-layout">
  <div class="svc-detail-main" data-reveal="left">
    <p class="section-kicker">SCOPE OF WORKS</p>
    <h2>Overview &amp; Technical Execution</h2>
    <p class="svc-detail-lead"><?= nl2br(Helper::e($service['full_description'] ?: $service['short_description'])) ?></p>

    <?php if (!empty($deliverables)): ?>
      <h3 class="svc-deliv-heading">Key Deliverables &amp; Capabilities</h3>
      <ul class="svc-deliv-list">
        <?php foreach ($deliverables as $idx => $item): ?>
          <li data-reveal="up" data-delay="<?= $idx * 70 ?>">
            <span class="svc-deliv-check" data-icon="check"></span>
            <span><?= Helper::e($item) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="svc-detail-cta" data-reveal="up" data-delay="180">
      <a class="btn-solid" href="<?= Helper::url('/contact') ?>">Request Tender / Consultation</a>
      <a class="btn-ghost-dark" href="<?= Helper::url('/services') ?>">&larr; All 12 Services</a>
    </div>
  </div>

  <aside class="svc-detail-side" data-reveal="right" data-delay="100">
    <?php if (!empty($service['image_path'])): ?>
      <div class="svc-photo-card">
        <img src="<?= Helper::e(Helper::asset($service['image_path'])) ?>" alt="<?= Helper::e($service['title']) ?>">
      </div>
    <?php endif; ?>
    <div class="svc-cred-box">
      <div class="cred-card-head">
        <span data-icon="<?= Helper::e($service['icon_key']) ?>"></span>
        <div>
          <small>QUALITY ASSURANCE</small>
          <h3>Approved Execution</h3>
        </div>
      </div>
      <p>Delivered by M/S Oishi Enterprise under 1st Class Government Contractor standards, backed by dedicated Civil, Electrical, and QC engineering teams.</p>
    </div>
  </aside>
</div>
</section>

<?php if (!empty($relatedProjects)): ?>
<section class="shade"<?= PageSectionColor::attr('service_detail', 'related_projects') ?>>
  <div class="wrap section">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">PROVEN TRACK RECORD</p>
      <h2 data-reveal="up" data-delay="50">Featured Projects Portfolio</h2>
    </div>
    <div class="project-cards">
      <?php foreach ($relatedProjects as $i => $proj): ?>
        <?php $pStatus = (string) ($proj['status_type'] ?? 'completed'); ?>
        <a class="project-card" href="<?= Helper::url('/projects/' . $proj['slug']) ?>" data-reveal="up" data-delay="<?= $i * 90 ?>">
          <?php if (!empty($proj['thumbnail_path'])): ?>
            <img loading="lazy" src="<?= Helper::e(Helper::asset($proj['thumbnail_path'])) ?>" alt="<?= Helper::e($proj['title']) ?>">
          <?php endif; ?>
          <div class="project-card-body">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
              <span class="badge badge-<?= Helper::e($pStatus) ?>" style="margin-bottom:0;"><?= Helper::e(ucfirst($pStatus)) ?></span>
              <?php if (!empty($proj['completion_year'])): ?>
                <small style="font-size:12px; color:var(--muted); font-weight:600;"><?= Helper::e($proj['completion_year']) ?></small>
              <?php endif; ?>
            </div>
            <h3><?= Helper::e($proj['title']) ?></h3>
            <?php if (!empty($proj['client_name'])): ?>
              <small style="display:block; color:var(--wine); font-weight:600; font-size:12.5px; margin-bottom:8px;"><?= Helper::e($proj['client_name']) ?></small>
            <?php endif; ?>
            <p><?= Helper::e($proj['short_description']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($otherServices)): ?>
<section class="section-band"<?= PageSectionColor::attr('service_detail', 'other_services') ?>>
<div class="wrap section">
  <div class="section-head-center">
    <p class="section-kicker" data-reveal="down">EXPLORE MORE</p>
    <h2 data-reveal="up" data-delay="50">Other Service Categories</h2>
  </div>
  <div class="svc-other-grid">
    <?php foreach ($otherServices as $i => $os): ?>
      <a class="svc-card" href="<?= Helper::url('/services/' . $os['slug']) ?>" data-reveal="up" data-delay="<?= $i * 80 ?>">
        <div class="svc-card-top">
          <span class="svc-icon" data-icon="<?= Helper::e($os['icon_key']) ?>"></span>
          <span class="svc-group-pill"><?= Helper::e($os['category_group'] ?? 'Service') ?></span>
        </div>
        <h3><?= Helper::e($os['title']) ?></h3>
        <p><?= Helper::e($os['short_description']) ?></p>
        <span class="svc-more">View scope <span>&rarr;</span></span>
      </a>
    <?php endforeach; ?>
  </div>
</div>
</section>
<?php endif; ?>
