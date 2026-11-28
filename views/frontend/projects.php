<?php
$bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : '';
$ongoingProjects = array_values(array_filter($allProjects, static function($p) {
    return ($p['status_type'] ?? '') === 'ongoing';
}));
if (empty($ongoingProjects)) {
    $ongoingProjects = !empty($allProjects) ? array_slice($allProjects, 0, 3) : [];
}
?>
<section class="page-banner banner-projects"<?= PageSectionColor::bannerAttr('projects', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Projects</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: ($site['projects_title'] ?? 'Completed & ongoing works')) ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Explore our civil construction, electrical substation, road lighting, and specialist supply portfolio across Bangladesh.') ?></p>
  </div>
</section>

<?php if (!empty($ongoingProjects)): ?>
<section class="section-band"<?= PageSectionColor::attr('projects', 'spotlight') ?>>
<div class="wrap section proj-spotlight-wrap">
  <div class="proj-spotlight-slider" id="projSpotlightSlider" aria-roledescription="carousel" aria-label="Ongoing Projects Showcase">
    <div class="proj-spotlight-progress" aria-hidden="true">
      <div class="proj-spotlight-bar" id="projSpotProgressBar"></div>
    </div>
    <div class="proj-spotlight-track">
      <?php foreach ($ongoingProjects as $idx => $proj): ?>
        <article class="proj-spotlight proj-spotlight-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-slide-index="<?= $idx ?>" aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
          <div class="proj-spotlight-media" data-reveal="left">
            <?php if (!empty($proj['thumbnail_path'])): ?>
              <img src="<?= Helper::e(Helper::asset($proj['thumbnail_path'])) ?>" alt="<?= Helper::e($proj['title']) ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
            <?php else: ?>
              <img src="<?= Helper::e(Helper::asset('assets/images/construction.jpg')) ?>" alt="<?= Helper::e($proj['title']) ?>">
            <?php endif; ?>
            <span class="proj-flagship-badge"><?= $idx === 0 ? 'Flagship Project' : 'Ongoing Showcase' ?></span>
            <span class="proj-status-pill is-ongoing">
              <i aria-hidden="true"></i>Ongoing
            </span>
          </div>
          <div class="proj-spotlight-body" data-reveal="right" data-delay="90">
            <div class="proj-spotlight-body-top">
              <p class="proj-spotlight-kicker"><?= Helper::e($proj['category'] ?? 'Featured Infrastructure') ?></p>
              <?php if (count($ongoingProjects) > 1): ?>
                <div class="proj-spotlight-counter" aria-hidden="true">
                  <span class="curr-slide"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span> / <span class="total-slides"><?= str_pad((string)count($ongoingProjects), 2, '0', STR_PAD_LEFT) ?></span>
                </div>
              <?php endif; ?>
            </div>
            <h2><?= Helper::e($proj['title']) ?></h2>
            <p class="proj-spotlight-desc"><?= Helper::e($proj['short_description']) ?></p>
            <div class="proj-spotlight-specs">
              <?php if (!empty($proj['client_name'])): ?>
                <div><small>Authority</small><strong><?= Helper::e($proj['client_name']) ?></strong></div>
              <?php endif; ?>
              <?php if (!empty($proj['location'])): ?>
                <div><small>Location</small><strong><?= Helper::e($proj['location']) ?></strong></div>
              <?php endif; ?>
              <?php if (!empty($proj['project_duration']) || !empty($proj['completion_year'])): ?>
                <div><small>Timeline</small><strong><?= Helper::e($proj['project_duration'] ?: $proj['completion_year']) ?></strong></div>
              <?php endif; ?>
            </div>
            <div class="proj-spotlight-foot">
              <a class="proj-spotlight-cta" href="<?= Helper::e(Helper::url('projects/' . $proj['slug'])) ?>">
                Explore Case Study <span>&rarr;</span>
              </a>
              <?php if (count($ongoingProjects) > 1): ?>
                <div class="proj-spotlight-nav" aria-label="Slider navigation controls">
                  <button type="button" class="proj-spot-btn prev" aria-label="Previous Ongoing Project" title="Previous Ongoing Project">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                  </button>
                  <button type="button" class="proj-spot-btn next" aria-label="Next Ongoing Project" title="Next Ongoing Project">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                  </button>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if (count($ongoingProjects) > 1): ?>
      <div class="proj-spotlight-dots" role="tablist" aria-label="Project slide navigation">
        <?php foreach ($ongoingProjects as $idx => $proj): ?>
          <button type="button" class="proj-spot-dot <?= $idx === 0 ? 'active' : '' ?>" data-goto="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>: <?= Helper::e($proj['title']) ?>"></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
</section>
<?php endif; ?>

<section class="shade"<?= PageSectionColor::attr('projects', 'portfolio_grid') ?>>
  <div class="wrap section">
    <!-- Sleek Editorial Search & Filter Bar -->
    <div class="proj-toolbar-arch" data-reveal="down">
      <div class="proj-toolbar-top">
        <div class="proj-status-tabs" role="tablist" aria-label="Filter projects by status">
          <button class="filter-tab active" type="button" data-proj-status="all">All Projects (<?= count($allProjects) ?>)</button>
          <button class="filter-tab" type="button" data-proj-status="completed">Completed</button>
          <button class="filter-tab" type="button" data-proj-status="ongoing">Ongoing</button>
        </div>
        <div class="proj-count-bar">
          Showing <strong id="proj-visible-count"><?= count($allProjects) ?></strong> of <?= count($allProjects) ?> projects
        </div>
      </div>

      <div class="proj-filter-controls">
        <div class="proj-search-wrap">
          <input type="search" id="proj-search" class="proj-input" placeholder="Search project, client, or location..." aria-label="Search projects">
        </div>
        <select id="proj-cat" class="proj-select" aria-label="Filter by category">
          <option value="all">All Categories</option>
          <?php foreach ($projectCategories as $cat): ?>
            <option value="<?= Helper::e($cat) ?>"><?= Helper::e($cat) ?></option>
          <?php endforeach; ?>
        </select>
        <select id="proj-year" class="proj-select" aria-label="Filter by year">
          <option value="all">All Years</option>
          <?php foreach ($projectYears as $yr): ?>
            <option value="<?= Helper::e($yr) ?>"><?= Helper::e($yr) ?></option>
          <?php endforeach; ?>
        </select>
        <select id="proj-loc" class="proj-select" aria-label="Filter by location">
          <option value="all">All Locations</option>
          <?php foreach ($projectLocations as $loc): ?>
            <option value="<?= Helper::e($loc) ?>"><?= Helper::e($loc) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="button" id="proj-reset" class="proj-reset-btn">Reset</button>
      </div>
    </div>

    <!-- Cinematic Architectural Project Cards -->
    <div class="proj-arch-grid" id="proj-grid">
      <?php foreach ($allProjects as $i => $proj): ?>
        <?php
          $dir = $i % 3 === 0 ? 'left' : ($i % 3 === 2 ? 'right' : 'up');
          $searchHaystack = strtolower(trim(
              ($proj['title'] ?? '') . ' ' .
              ($proj['client_name'] ?? '') . ' ' .
              ($proj['location'] ?? '') . ' ' .
              ($proj['category'] ?? '') . ' ' .
              ($proj['short_description'] ?? '')
          ));
        ?>
        <a class="proj-card-arch proj-item"
           href="<?= Helper::e(Helper::url('projects/' . $proj['slug'])) ?>"
           data-status="<?= Helper::e($proj['status_type']) ?>"
           data-category="<?= Helper::e($proj['category'] ?? '') ?>"
           data-year="<?= Helper::e($proj['completion_year'] ?? '') ?>"
           data-location="<?= Helper::e($proj['location'] ?? '') ?>"
           data-search="<?= Helper::e($searchHaystack) ?>"
           data-reveal="<?= $dir ?>"
           data-delay="<?= ($i % 3) * 85 ?>">
          <div class="proj-arch-media">
            <?php if (!empty($proj['thumbnail_path'])): ?>
              <img loading="lazy" src="<?= Helper::e(Helper::asset($proj['thumbnail_path'])) ?>" alt="<?= Helper::e($proj['title']) ?>">
            <?php endif; ?>
            <div class="proj-arch-veil" aria-hidden="true"></div>
            <?php if (!empty($proj['completion_year'])): ?>
              <span class="proj-year-pill"><?= Helper::e($proj['completion_year']) ?></span>
            <?php endif; ?>
            <span class="proj-status-pill <?= $proj['status_type'] === 'ongoing' ? 'is-ongoing' : 'is-completed' ?>">
              <i aria-hidden="true"></i><?= Helper::e(ucfirst($proj['status_type'])) ?>
            </span>
            <span class="proj-hover-cta">View Case Study &rarr;</span>
          </div>

          <div class="proj-arch-body">
            <span class="proj-arch-cat"><?= Helper::e($proj['category'] ?? 'Infrastructure') ?></span>
            <h3><?= Helper::e($proj['title']) ?></h3>
            <?php if (!empty($proj['client_name']) || !empty($proj['location'])): ?>
              <p class="proj-arch-meta">
                <?= Helper::e($proj['client_name'] ?? '') ?>
                <?php if (!empty($proj['client_name']) && !empty($proj['location'])): ?> &bull; <?php endif; ?>
                <?= Helper::e($proj['location'] ?? '') ?>
              </p>
            <?php endif; ?>
            <p class="proj-arch-desc"><?= Helper::e($proj['short_description']) ?></p>
            <div class="proj-arch-foot">
              <span><?= Helper::e($proj['project_duration'] ?: ($proj['completion_year'] ?: 'Verified')) ?></span>
              <strong>Explore &rarr;</strong>
            </div>
          </div>
          <span class="proj-sweep-bar" aria-hidden="true"></span>
        </a>
      <?php endforeach; ?>
    </div>

    <div id="proj-empty" class="proj-empty" style="display:none;">
      <p>No projects matched your current search or filter criteria.</p>
      <button type="button" id="proj-empty-reset" class="btn-solid">Show All Projects</button>
    </div>
  </div>
</section>
