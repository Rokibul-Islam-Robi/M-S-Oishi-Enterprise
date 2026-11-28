<?php
$bannerBg = !empty($project['thumbnail_path']) ? Helper::asset($project['thumbnail_path']) : '';
$highlights = array_values(array_filter(array_map('trim', explode('|', (string) ($project['highlights'] ?? '')))));
?>
<section class="page-banner banner-projects"<?= PageSectionColor::bannerAttr('project_detail', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down">
      <a href="<?= Helper::url('/') ?>">Home</a> /
      <a href="<?= Helper::url('/projects') ?>">Projects</a> /
      <span><?= Helper::e($project['title']) ?></span>
    </div>
    <div class="proj-detail-badges" data-reveal="down" data-delay="40">
      <span class="svc-detail-pill"><?= Helper::e($project['category'] ?? 'Infrastructure') ?></span>
      <span class="svc-detail-pill"><?= Helper::e(ucfirst($project['status_type'])) ?></span>
    </div>
    <h1 data-reveal="up" data-delay="80"><?= Helper::e($project['title']) ?></h1>
    <p data-reveal="up" data-delay="140"><?= Helper::e($project['short_description']) ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('project_detail', 'overview') ?>>
<div class="wrap section">
  <div class="project-detail-grid">
    <div data-reveal="left">
      <?php if (!empty($project['thumbnail_path'])): ?>
        <img class="project-detail-img" src="<?= Helper::e(Helper::asset($project['thumbnail_path'])) ?>" alt="<?= Helper::e($project['title']) ?>">
      <?php endif; ?>

      <p class="section-kicker">PROJECT OVERVIEW</p>
      <h2>Scope of Work</h2>
      <p class="svc-detail-lead"><?= nl2br(Helper::e($project['full_description'] ?: $project['short_description'])) ?></p>

      <?php if (!empty($highlights)): ?>
        <h3 class="svc-deliv-heading">Project Highlights &amp; Key Deliverables</h3>
        <ul class="svc-deliv-list">
          <?php foreach ($highlights as $idx => $hl): ?>
            <li data-reveal="up" data-delay="<?= $idx * 70 ?>">
              <span class="svc-deliv-check" data-icon="check"></span>
              <span><?= Helper::e($hl) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <aside class="spec-box" data-reveal="right" data-delay="100">
      <h3>Project Specifications</h3>
      <div class="spec-row">
        <small>Category</small>
        <strong><?= Helper::e($project['category'] ?? 'Civil & Infrastructure') ?></strong>
      </div>
      <div class="spec-row">
        <small>Project Status</small>
        <strong><?= Helper::e(ucfirst($project['status_type'])) ?></strong>
      </div>
      <?php if (!empty($project['client_name'])): ?>
        <div class="spec-row">
          <small>Client / Authority</small>
          <strong><?= Helper::e($project['client_name']) ?></strong>
        </div>
      <?php endif; ?>
      <?php if (!empty($project['location'])): ?>
        <div class="spec-row">
          <small>Location</small>
          <strong><?= Helper::e($project['location']) ?></strong>
        </div>
      <?php endif; ?>
      <?php if (!empty($project['project_duration']) || !empty($project['completion_year'])): ?>
        <div class="spec-row">
          <small>Project Duration</small>
          <strong><?= Helper::e($project['project_duration'] ?: $project['completion_year']) ?></strong>
        </div>
      <?php endif; ?>
      <?php if (!empty($project['contract_value'])): ?>
        <div class="spec-row">
          <small>Contract Value</small>
          <strong><?= Helper::e($project['contract_value']) ?></strong>
        </div>
      <?php endif; ?>
      <div style="margin-top:22px; display:grid; gap:10px;">
        <a class="button" style="width:100%;" href="<?= Helper::url('/contact') ?>">Enquire About Similar Work</a>
        <a class="btn-ghost-dark" style="width:100%;" href="<?= Helper::url('/projects') ?>">&larr; Back to All Projects</a>
      </div>
    </aside>
  </div>
</div>
</section>

<?php if (!empty($gallery)): ?>
<section class="shade"<?= PageSectionColor::attr('project_detail', 'gallery') ?>>
  <div class="wrap section">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">VISUAL DOCUMENTATION</p>
      <h2 data-reveal="up" data-delay="50">Project Photo Gallery</h2>
    </div>
    <div class="proj-gallery-grid">
      <?php foreach ($gallery as $i => $img): ?>
        <button type="button" class="proj-gallery-item" data-lightbox-src="<?= Helper::e(Helper::asset($img['image_path'])) ?>" data-lightbox-caption="<?= Helper::e($img['caption'] ?: $project['title']) ?>" data-reveal="up" data-delay="<?= ($i % 3) * 90 ?>">
          <img loading="lazy" src="<?= Helper::e(Helper::asset($img['image_path'])) ?>" alt="<?= Helper::e($img['caption'] ?: $project['title']) ?>">
          <span class="proj-gallery-cap"><?= Helper::e($img['caption'] ?: 'View Photograph') ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div id="proj-lightbox" class="proj-lightbox" hidden aria-modal="true" role="dialog">
  <button type="button" class="lb-close" aria-label="Close gallery">&times;</button>
  <img id="lb-img" src="" alt="">
  <p id="lb-cap"></p>
</div>
<?php endif; ?>

<?php if (!empty($relatedProjects)): ?>
  <section class="section-band"<?= PageSectionColor::attr('project_detail', 'related') ?>>
  <div class="wrap section">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">MORE PORTFOLIO</p>
      <h2 data-reveal="up" data-delay="50">Related Infrastructure Projects</h2>
    </div>
    <div class="project-cards">
      <?php foreach ($relatedProjects as $i => $rel): ?>
        <article class="project-card" data-reveal="up" data-delay="<?= $i * 90 ?>">
          <?php if (!empty($rel['thumbnail_path'])): ?>
            <div class="proj-thumb-wrap">
              <img loading="lazy" src="<?= Helper::e(Helper::asset($rel['thumbnail_path'])) ?>" alt="<?= Helper::e($rel['title']) ?>">
              <span class="proj-cat-badge"><?= Helper::e($rel['category'] ?? 'Project') ?></span>
            </div>
          <?php endif; ?>
          <div class="project-card-body">
            <span class="badge badge-<?= Helper::e($rel['status_type']) ?>"><?= Helper::e(ucfirst($rel['status_type'])) ?></span>
            <h3><?= Helper::e($rel['title']) ?></h3>
            <p><?= Helper::e($rel['short_description']) ?></p>
            <a class="button small" href="<?= Helper::e(Helper::url('projects/' . $rel['slug'])) ?>">View Case Study &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
  </section>
<?php endif; ?>
