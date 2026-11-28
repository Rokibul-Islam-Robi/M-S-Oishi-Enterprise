<?php
$bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : '';
$docLabels = [
    'enlistment' => 'Enlistment',
    'license' => 'Licence',
    'certificate' => 'Certificate',
    'work_order' => 'Work Order / NOA',
    'profile' => 'Company Profile',
];
?>
<section class="page-banner banner-about"<?= PageSectionColor::bannerAttr('custom_page', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Resources</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: 'Certificates, Licences & Enlistments') ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Verified government enlistments, trade & electrical licences, financial solvency records, and corporate profile.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('custom_page', 'content') ?>>
<div class="wrap section">
  <!-- Executive Company Profile Download & Preview Banner -->
  <div class="res-profile-banner" data-reveal="up">
    <div class="res-profile-copy" data-reveal="left">
      <p class="section-kicker" style="color:var(--accent);">OFFICIAL CORPORATE PROFILE</p>
      <h2>M/S Oishi Enterprise — Profile Book (144 Pages)</h2>
      <p>Complete documentation of our 1st Class Government Contractor enlistments, 103.38 Crore TK 5-year construction turnover, engineering manpower, machinery fleet, and verified project records.</p>
    </div>
    <div class="res-profile-actions" data-reveal="right" data-delay="90">
      <a class="proj-spotlight-cta" href="<?= Helper::e(Helper::asset('Profile Book-6.pdf')) ?>" target="_blank" rel="noopener">
        Preview PDF <span>&rarr;</span>
      </a>
      <a class="res-dl-outline" href="<?= Helper::e(Helper::asset('Profile Book-6.pdf')) ?>" download="Oishi-Enterprise-Profile-Book.pdf">
        Download PDF &#8595;
      </a>
    </div>
  </div>

  <!-- Verified 5-Year Financial Experience Strip (Profile Book-6.pdf p.21) -->
  <div class="res-turnover-strip" data-reveal="up" data-delay="60">
    <div>
      <small>5-Year Construction Turnover (2022–2026)</small>
      <strong>103,37,69,185.00 TK</strong>
    </div>
    <div>
      <small>Average Annual Turnover</small>
      <strong>20,67,53,837.00 TK</strong>
    </div>
    <div>
      <small>Electrical &amp; Civil Standing</small>
      <strong>CAAB A-Unltd &bull; ABC Cat.</strong>
    </div>
  </div>

  <!-- Filter Tabs -->
  <div class="svc-filters" data-reveal="down" data-delay="80" role="tablist" aria-label="Filter resources">
    <button type="button" class="svc-tab active" data-res-filter="all">All Credentials (<?= count($resources) ?>)</button>
    <button type="button" class="svc-tab" data-res-filter="enlistment">Enlistments</button>
    <button type="button" class="svc-tab" data-res-filter="license">Certificates &amp; Licences</button>
    <button type="button" class="svc-tab" data-res-filter="certificate">Financial &amp; Completion</button>
    <button type="button" class="svc-tab" data-res-filter="work_order">Work Orders &amp; NOA</button>
  </div>

  <div class="res-grid">
    <?php foreach ($resources as $i => $r): ?>
      <?php $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up'); ?>
      <article class="res-card" data-res-type="<?= Helper::e($r['doc_type']) ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 3) * 85 ?>">
        <div class="res-card-top">
          <span class="res-icon" data-icon="shield"></span>
          <span class="svc-group-pill"><?= Helper::e($docLabels[$r['doc_type']] ?? ucfirst($r['doc_type'])) ?></span>
        </div>
        <h3><?= Helper::e($r['title']) ?></h3>
        <p class="res-auth"><?= Helper::e($r['authority']) ?></p>
        <?php if (!empty($r['reference_no'])): ?>
          <div class="res-ref-badge"><?= Helper::e($r['reference_no']) ?></div>
        <?php endif; ?>
        <?php if (!empty($r['summary'])): ?>
          <p class="res-summary"><?= Helper::e($r['summary']) ?></p>
        <?php endif; ?>
        <div class="res-dates-row">
          <span>Issue: <strong><?= Helper::e($r['issue_date'] ?: 'Verified') ?></strong></span>
          <span>Expiry: <strong><?= Helper::e($r['expiry_date'] ?: ($r['valid_until'] ?: 'Active')) ?></strong></span>
        </div>
        <?php if (!empty($r['file_path'])): ?>
          <div class="res-pdf-actions">
            <a class="res-pdf-btn" href="<?= Helper::e(Helper::asset($r['file_path'])) ?>" target="_blank" rel="noopener">Preview PDF</a>
            <a class="res-pdf-dl" href="<?= Helper::e(Helper::asset($r['file_path'])) ?>" download>Download &#8595;</a>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</div>
</section>
