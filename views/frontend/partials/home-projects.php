<?php
$featuredCompleted = array_slice($completedProjects, 0, 4);
$featuredOngoing = array_slice($ongoingProjects, 0, 2);
$allHomeProjects = array_merge($completedProjects, $ongoingProjects);
$totalCount = count($allHomeProjects);
$completedCount = count($completedProjects);
$ongoingCount = count($ongoingProjects);
// Order initial 6 as 4 completed + 2 ongoing, keeping remaining in DOM hidden until filtered if needed, or capped at 6 per filter
$orderedProjects = array_merge($featuredCompleted, $featuredOngoing, array_slice($completedProjects, 4), array_slice($ongoingProjects, 2));
?>
<section id="projects" class="section-band"<?= PageSectionColor::attr('home', 'projects') ?>>
<div class="wrap section">
  <div class="home-proj-head">
    <div data-reveal="left">
      <p class="ceo-kicker"><?= Helper::e($site['projects_kicker'] ?? 'PROJECT PORTFOLIO') ?></p>
      <h2><?= Helper::e($site['projects_title'] ?? 'Completed & Ongoing Works') ?></h2>
      <p class="home-proj-sub">Explore our verified track record of completed government milestones and active infrastructure developments. Click any project for detailed specifications.</p>
    </div>

    <div class="home-proj-controls" data-reveal="right" data-delay="80">
      <div class="hp-seg" role="tablist" aria-label="Filter homepage projects">
        <button type="button" class="hp-seg-btn active" data-hp-filter="all">All Works <span>(<?= $totalCount ?>)</span></button>
        <button type="button" class="hp-seg-btn is-comp" data-hp-filter="completed">Completed <span>(<?= $completedCount ?>)</span></button>
        <button type="button" class="hp-seg-btn is-ong" data-hp-filter="ongoing">Ongoing <span>(<?= $ongoingCount ?>)</span></button>
      </div>
      <div class="hp-search-box">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" id="hp-search" placeholder="Search client or location..." aria-label="Search homepage projects">
      </div>
    </div>
  </div>

  <!-- 3-Column Portfolio Grid (Max 6 Shown on Homepage) -->
  <div class="home-proj-grid" id="hp-grid">
    <?php foreach ($orderedProjects as $i => $proj): ?>
      <?php
        $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up');
        $haystack = strtolower(trim(
            ($proj['title'] ?? '') . ' ' .
            ($proj['client_name'] ?? '') . ' ' .
            ($proj['location'] ?? '') . ' ' .
            ($proj['category'] ?? '')
        ));
        $isOngoing = ($proj['status_type'] ?? 'completed') === 'ongoing';
      ?>
      <a class="home-proj-card"
         href="<?= Helper::e(Helper::url('projects/' . $proj['slug'])) ?>"
         data-hp-status="<?= Helper::e($proj['status_type'] ?? 'completed') ?>"
         data-hp-search="<?= Helper::e($haystack) ?>"
         <?= $i >= 6 ? 'style="display:none;"' : '' ?>
         data-reveal="<?= $dir ?>"
         data-delay="<?= ($i % 3) * 80 ?>">
        <div class="hp-card-media">
          <?php if (!empty($proj['thumbnail_path'])): ?>
            <img loading="lazy" src="<?= Helper::e(Helper::asset($proj['thumbnail_path'])) ?>" alt="<?= Helper::e($proj['title']) ?>">
          <?php endif; ?>
          <span class="hp-cat-pill"><?= Helper::e($proj['category'] ?? 'Infrastructure') ?></span>
        </div>
        <div class="hp-card-body">
          <div class="hp-card-meta">
            <span class="hp-status-dot <?= $isOngoing ? 'is-ongoing' : 'is-completed' ?>">
              <i aria-hidden="true"></i><?= $isOngoing ? 'Ongoing' : 'Completed' ?>
            </span>
            <?php if (!empty($proj['location'])): ?>
              <small class="hp-loc"><?= Helper::e($proj['location']) ?></small>
            <?php endif; ?>
          </div>
          <h3><?= Helper::e($proj['title']) ?></h3>
          <?php if (!empty($proj['client_name'])): ?>
            <p class="hp-client">
              <span><?= Helper::e($proj['client_name']) ?></span>
            </p>
          <?php endif; ?>
          <span class="hp-read-more">READ MORE</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <div style="margin-top:34px; text-align:center;" data-reveal="up" data-delay="120">
    <a class="btn-solid" href="<?= Helper::url('/projects') ?>">View All <?= $totalCount ?> Projects &rarr;</a>
  </div>
</div>
</section>
