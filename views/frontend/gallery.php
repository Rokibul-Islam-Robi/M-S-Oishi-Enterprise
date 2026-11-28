<?php $bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : ''; ?>
<section class="page-banner banner-projects"<?= PageSectionColor::bannerAttr('gallery', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Gallery</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: 'Project & Equipment Gallery') ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Visual showcase of infrastructure works and company-owned construction machinery, tools, and safety gear.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('gallery', 'grid') ?>>
<div class="wrap section">
  <!-- Mode Switcher -->
  <div class="svc-filters" data-reveal="down" role="tablist" aria-label="Gallery sections">
    <button type="button" class="svc-tab active" data-gal-mode="all">All Showcase</button>
    <button type="button" class="svc-tab" data-gal-mode="projects">Project Gallery (<?= count($projectPhotos) ?>)</button>
    <button type="button" class="svc-tab" data-gal-mode="equipment">Equipment &amp; Machinery (<?= count($equipment) ?>)</button>
  </div>

  <!-- Project Gallery Section -->
  <div class="gal-section" data-gal-section="projects">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">FIELD PHOTOGRAPHY</p>
      <h2 data-reveal="up" data-delay="50">Category-Based Project Photo Gallery</h2>
    </div>

    <?php if (!empty($galleryProjectCats)): ?>
      <div class="team-filters" data-reveal="down" data-delay="80" role="tablist" aria-label="Filter project photos by category">
        <button type="button" class="team-tab active" data-gal-cat="all">All Photos (<?= count($projectPhotos) ?>)</button>
        <?php foreach ($galleryProjectCats as $cat): ?>
          <button type="button" class="team-tab" data-gal-cat="<?= Helper::e($cat) ?>"><?= Helper::e($cat) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="proj-gallery-grid">
      <?php foreach ($projectPhotos as $i => $img): ?>
        <?php
          $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up');
          $captionFull = ($img['project_title'] ?? '') . ($img['caption'] ? ' — ' . $img['caption'] : '');
        ?>
        <article class="proj-gallery-card" data-gal-pcat="<?= Helper::e($img['project_category'] ?? '') ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 3) * 80 ?>">
          <button type="button" class="proj-gallery-thumb" data-lightbox-src="<?= Helper::e(Helper::asset($img['image_path'])) ?>" data-lightbox-caption="<?= Helper::e($captionFull) ?>">
            <img loading="lazy" src="<?= Helper::e(Helper::asset($img['image_path'])) ?>" alt="<?= Helper::e($img['caption'] ?: $img['project_title']) ?>">
            <span class="proj-hover-cta">Full-Size Preview &rarr;</span>
          </button>
          <div class="proj-gallery-meta">
            <small class="gal-cat-tag"><?= Helper::e($img['project_category'] ?? 'Project') ?></small>
            <h4><?= Helper::e($img['caption'] ?: $img['project_title']) ?></h4>
            <div class="gal-card-actions">
              <button type="button" class="gal-zoom-btn" data-lightbox-src="<?= Helper::e(Helper::asset($img['image_path'])) ?>" data-lightbox-caption="<?= Helper::e($captionFull) ?>">Zoom Photo</button>
              <?php if (!empty($img['project_slug'])): ?>
                <a class="gal-proj-link" href="<?= Helper::url('/projects/' . $img['project_slug']) ?>">Open Project &rarr;</a>
              <?php endif; ?>
            </div>
          </div>
          <span class="proj-sweep-bar" aria-hidden="true"></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Equipment & Machinery Gallery Section -->
  <div class="gal-section" data-gal-section="equipment" style="margin-top:56px;">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">TECHNICAL RESOURCES</p>
      <h2 data-reveal="up" data-delay="50">Equipment, Machinery &amp; Safety Gear</h2>
      <p class="section-intro" data-reveal="up" data-delay="90">Company-owned construction equipment, specialized HDD machinery, QA/QC testing tools, safety PPE, and CAD workstations.</p>
    </div>

    <?php if (!empty($equipmentCategories)): ?>
      <div class="team-filters" data-reveal="down" data-delay="100">
        <button type="button" class="team-tab active" data-eq-filter="all">All Equipment</button>
        <?php foreach ($equipmentCategories as $cat): ?>
          <button type="button" class="team-tab" data-eq-filter="<?= Helper::e($cat) ?>"><?= Helper::e($cat) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="proj-arch-grid">
      <?php foreach ($equipment as $i => $eq): ?>
        <?php $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up'); ?>
        <article class="proj-card-arch eq-card" data-eq-cat="<?= Helper::e($eq['category']) ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 3) * 85 ?>">
          <div class="proj-arch-media">
            <?php if (!empty($eq['image_path'])): ?>
              <img loading="lazy" src="<?= Helper::e(Helper::asset($eq['image_path'])) ?>" alt="<?= Helper::e($eq['name']) ?>">
            <?php endif; ?>
            <div class="proj-arch-veil" aria-hidden="true"></div>
            <?php if (!empty($eq['quantity_note'])): ?>
              <span class="proj-year-pill"><?= Helper::e($eq['quantity_note']) ?></span>
            <?php endif; ?>
            <span class="proj-hover-cta" data-lightbox-src="<?= Helper::e(Helper::asset($eq['image_path'] ?? '')) ?>" data-lightbox-caption="<?= Helper::e($eq['name'] . ($eq['specs'] ? ' — ' . $eq['specs'] : '')) ?>">Zoom Photo &rarr;</span>
          </div>
          <div class="proj-arch-body">
            <span class="proj-arch-cat"><?= Helper::e($eq['category']) ?></span>
            <h3><?= Helper::e($eq['name']) ?></h3>
            <?php if (!empty($eq['specs'])): ?>
              <p class="proj-arch-meta"><?= Helper::e($eq['specs']) ?></p>
            <?php endif; ?>
            <p class="proj-arch-desc"><?= Helper::e($eq['description'] ?? '') ?></p>
          </div>
          <span class="proj-sweep-bar" aria-hidden="true"></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</section>

<!-- Lightbox Modal with Prev / Next -->
<div id="proj-lightbox" class="proj-lightbox" hidden aria-modal="true" role="dialog">
  <button type="button" class="lb-close" aria-label="Close gallery">&times;</button>
  <button type="button" class="lb-nav lb-prev" aria-label="Previous image">&#8249;</button>
  <div class="lb-stage">
    <img id="lb-img" src="" alt="">
    <p id="lb-cap"></p>
  </div>
  <button type="button" class="lb-nav lb-next" aria-label="Next image">&#8250;</button>
</div>
