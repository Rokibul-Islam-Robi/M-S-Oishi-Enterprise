<?php
$bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : '';
$overviewHighlights = array_values(array_filter(array_map('trim', explode('|', (string) ($site['about_overview_highlights'] ?? '')))));

$coreCapabilities = [
    [
        'title' => 'Road & Highway Construction',
        'desc'  => 'Flexible & rigid pavements, national highways, and urban arterial networks.'
    ],
    [
        'title' => 'Bridge & Culvert Engineering',
        'desc'  => 'RCC girder bridges, box culverts, river embankments, and structural piling.'
    ],
    [
        'title' => 'Electrical Sub-station & Power Grid',
        'desc'  => 'HT/LT transmission lines, 33/11 kV sub-stations, and industrial electrification.'
    ],
    [
        'title' => 'Public Building & Civil Infrastructure',
        'desc'  => 'Multi-story government complexes, hospitals, educational & industrial facilities.'
    ],
    [
        'title' => 'Water Supply & Drainage Systems',
        'desc'  => 'Municipal storm drainage, deep tube-wells, water treatment & pipeline grids.'
    ],
];
?>
<section class="page-banner banner-about"<?= PageSectionColor::bannerAttr('about', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>About Us</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: ('About ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'))) ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: ($site['tagline'] ?? 'Government contractor and supplier in Bangladesh.')) ?></p>
  </div>
</section>

<!-- 1. Leadership Message (First on About Page) -->
<?php $ceoSectionId = ''; $ceoPageKey = 'about'; require __DIR__ . '/partials/ceo-section.php'; ?>

<!-- Animated Metrics Bar (Right after Leadership Message) -->
<div class="stats"<?= PageSectionColor::attr('about', 'stats') ?>>
  <div class="wrap metrics">
    <?php foreach ($metrics as $i => $m): ?>
      <?php $val = !empty($m['is_auto_years']) ? ($yearsOfExperience . '+') : $m['metric_value']; ?>
      <div class="metric" data-reveal="up" data-delay="<?= $i * 80 ?>">
        <span data-icon="<?= Helper::e($m['icon_key']) ?>"></span>
        <div>
          <b data-countup="<?= Helper::e($val) ?>"><?= Helper::e($val) ?></b>
          <small><?= Helper::e($m['label']) ?></small>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- 2. Company Overview + Verified Credentials -->
<section class="section-band"<?= PageSectionColor::attr('about', 'overview') ?>>
<div class="wrap section about-overview">
  <div class="about-overview-copy" data-reveal="left">
    <p class="section-kicker"><?= Helper::e($site['about_overview_kicker'] ?? 'COMPANY OVERVIEW') ?></p>
    <h2><?= Helper::e($site['about_overview_heading'] ?? 'Engineering Excellence & Trusted Government Contracting Since 2003') ?></h2>
    <p class="about-lead"><?= Helper::e($site['about_overview_text'] ?? '') ?></p>
    <div class="about-overview-actions">
      <a class="btn-solid" href="<?= Helper::url('/services') ?>">Explore Our Scope</a>
      <a class="btn-ghost-dark" href="<?= Helper::url('/projects') ?>">View Projects Portfolio</a>
    </div>
  </div>
  <div class="about-capabilities-card" data-reveal="right" data-delay="100">
    <div class="caps-card-head">
      <div class="caps-head-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="5" rx="1.5"></rect>
          <path d="M5 9v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9"></path>
          <path d="M10 13h4"></path>
        </svg>
      </div>
      <div>
        <h3 class="caps-title"><?= Helper::e($site['about_capabilities_title'] ?? 'Core Capabilities') ?></h3>
        <p class="caps-subtitle"><?= Helper::e($site['about_capabilities_subtitle'] ?? 'Specialized Turnkey Engineering Divisions') ?></p>
      </div>
    </div>
    <div class="caps-list">
      <?php foreach ($coreCapabilities as $cap): ?>
        <div class="caps-item">
          <div class="caps-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </div>
          <div class="caps-item-content">
            <h4 class="caps-item-title"><?= Helper::e($cap['title']) ?></h4>
            <p class="caps-item-desc"><?= Helper::e($cap['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</section>

<!-- 3. Company History & Milestones -->
<section class="shade about-history-section"<?= PageSectionColor::attr('about', 'history') ?>>
  <div class="wrap section">
    <div class="section-head-center" data-reveal="up">
      <p class="section-kicker"><?= Helper::e($site['about_history_kicker'] ?? 'OUR JOURNEY') ?></p>
      <h2><?= Helper::e($site['about_history_title'] ?? 'Company History & Growth Milestones') ?></h2>
      <?php if (!empty($site['about_history_intro'])): ?>
        <p class="section-intro"><?= Helper::e($site['about_history_intro']) ?></p>
      <?php endif; ?>
    </div>
    <div class="history-grid">
      <?php foreach ($historyItems as $i => $item): ?>
        <article class="history-card" data-reveal="up" data-delay="<?= ($i % 4) * 90 ?>">
          <div class="history-card-top">
            <span class="history-year"><?= Helper::e($item['badge_text'] ?: ('Phase ' . ($i + 1))) ?></span>
            <span class="history-icon" data-icon="<?= Helper::e($item['icon_key']) ?>"></span>
          </div>
          <h3><?= Helper::e($item['title']) ?></h3>
          <p><?= Helper::e($item['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Vision & Mission -->
<section class="section-band"<?= PageSectionColor::attr('about', 'vision_mission') ?>>
<div class="wrap section">
  <div class="vision-mission-grid">
    <article class="vm-card vm-card-vision" data-reveal="left">
      <div class="vm-icon" data-icon="trending"></div>
      <p class="section-kicker">LONG-TERM DIRECTION</p>
      <h3><?= Helper::e($site['about_vision_title'] ?? 'Our Vision') ?></h3>
      <p><?= Helper::e($site['about_vision_text'] ?? '') ?></p>
      <div class="vm-watermark vm-watermark-target" aria-hidden="true">
        <svg viewBox="0 0 220 220" fill="none">
          <circle cx="155" cy="155" r="110" stroke="currentColor" stroke-width="26" opacity="0.6"/>
          <circle cx="155" cy="155" r="64" stroke="currentColor" stroke-width="20" opacity="0.8"/>
          <circle cx="155" cy="155" r="26" fill="currentColor" opacity="0.95"/>
        </svg>
      </div>
    </article>
    <article class="vm-card vm-card-mission" data-reveal="right" data-delay="100">
      <div class="vm-icon" data-icon="award"></div>
      <p class="section-kicker">OUR PURPOSE</p>
      <h3><?= Helper::e($site['about_mission_title'] ?? 'Our Mission') ?></h3>
      <p><?= Helper::e($site['about_mission_text'] ?? '') ?></p>
      <div class="vm-watermark vm-watermark-peak" aria-hidden="true">
        <svg viewBox="0 0 200 230" fill="none">
          <polygon points="115,15 15,230 115,230" fill="currentColor" opacity="0.85"/>
          <polygon points="115,15 195,230 115,230" fill="currentColor" opacity="0.45"/>
        </svg>
      </div>
    </article>
  </div>
</div>
</section>

<!-- 5. Core Values -->
<section class="shade about-values-section"<?= PageSectionColor::attr('about', 'core_values') ?>>
  <div class="wrap section">
    <div class="section-head-center" data-reveal="up">
      <p class="section-kicker"><?= Helper::e($site['about_values_kicker'] ?? 'OPERATING PRINCIPLES') ?></p>
      <h2><?= Helper::e($site['about_values_title'] ?? 'Our Core Values') ?></h2>
      <?php if (!empty($site['about_values_intro'])): ?>
        <p class="section-intro"><?= Helper::e($site['about_values_intro']) ?></p>
      <?php endif; ?>
    </div>
    <div class="values-grid">
      <?php foreach ($coreValues as $i => $val): ?>
        <article class="value-card" data-reveal="up" data-delay="<?= ($i % 3) * 85 ?>">
          <div class="value-card-head">
            <span class="value-icon" data-icon="<?= Helper::e($val['icon_key']) ?>"></span>
            <span class="value-num"><?= Helper::e($val['badge_text'] ?: str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) ?></span>
          </div>
          <h3><?= Helper::e($val['title']) ?></h3>
          <p><?= Helper::e($val['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Why Choose Us (2-Color Wine Hover Grid) -->
<section class="section-band"<?= PageSectionColor::attr('about', 'why_choose_us') ?>>
<div class="wrap section">
  <div class="section-head-center" data-reveal="up">
    <p class="section-kicker"><?= Helper::e($site['about_why_kicker'] ?? 'THE OISHI ADVANTAGE') ?></p>
    <h2><?= Helper::e($site['about_why_title'] ?? 'Why Choose Us') ?></h2>
    <?php if (!empty($site['about_why_intro'])): ?>
      <p class="section-intro"><?= Helper::e($site['about_why_intro']) ?></p>
    <?php endif; ?>
  </div>
  <div class="why-grid">
    <?php foreach ($whyChooseItems as $i => $why): ?>
      <article class="why-card" data-reveal="up" data-delay="<?= ($i % 3) * 90 ?>">
        <div class="why-card-top">
          <span class="why-icon" data-icon="<?= Helper::e($why['icon_key']) ?>"></span>
          <?php if (!empty($why['badge_text'])): ?>
            <span class="why-badge"><?= Helper::e($why['badge_text']) ?></span>
          <?php endif; ?>
        </div>
        <h3><?= Helper::e($why['title']) ?></h3>
        <p><?= Helper::e($why['description']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- 7. Our Team & Organizational Capability -->
<section class="shade" id="our-team"<?= PageSectionColor::attr('about', 'team') ?>>
  <div class="wrap section">
    <div class="section-head-center" data-reveal="up">
      <p class="section-kicker"><?= Helper::e($site['about_team_kicker'] ?? 'ORGANIZATIONAL CAPABILITY') ?></p>
      <h2><?= Helper::e($site['about_team_title'] ?? 'Our Leadership & Engineering Team') ?></h2>
      <?php if (!empty($site['about_team_intro'])): ?>
        <p class="section-intro"><?= Helper::e($site['about_team_intro']) ?></p>
      <?php endif; ?>
    </div>

    <?php if (!empty($departments)): ?>
      <div class="team-filters" data-reveal="up" data-delay="60" role="tablist" aria-label="Filter team by department">
        <button type="button" class="team-tab active" data-dept="all">All Personnel (<?= count($teamMembers) ?>)</button>
        <?php foreach ($departments as $dept): ?>
          <button type="button" class="team-tab" data-dept="<?= Helper::e($dept) ?>"><?= Helper::e($dept) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="team-grid">
      <?php foreach ($teamMembers as $i => $member): ?>
        <?php
          $initials = '';
          $parts = preg_split('/\s+/', trim((string) $member['name']));
          foreach (array_slice($parts ?: [], 0, 2) as $p) {
              $initials .= strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $p), 0, 1));
          }
          $initials = $initials ?: 'OE';
        ?>
        <article class="team-card" data-dept="<?= Helper::e($member['department']) ?>" data-reveal="up" data-delay="<?= ($i % 4) * 70 ?>">
          <div class="team-card-head">
            <?php if (!empty($member['photo_path'])): ?>
              <img class="team-avatar-img" src="<?= Helper::e(Helper::asset($member['photo_path'])) ?>" alt="<?= Helper::e($member['name']) ?>">
            <?php else: ?>
              <div class="team-avatar-fallback" aria-hidden="true"><?= Helper::e($initials) ?></div>
            <?php endif; ?>
            <span class="team-dept-pill"><?= Helper::e($member['department']) ?></span>
          </div>
          <h3><?= Helper::e($member['name']) ?></h3>
          <p class="team-role"><?= Helper::e($member['designation']) ?></p>
          <?php if (!empty($member['bio'])): ?>
            <p class="team-bio"><?= Helper::e($member['bio']) ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="team-field-banner" data-reveal="up" data-delay="120">
      <div class="team-field-icon" data-icon="users"></div>
      <div>
        <strong>Field Supervision &amp; Technical Workforce</strong>
        <p>Supported by 20+ experienced Site Supervisors, Surveyors, Equipment Operators, and Skilled Technicians deployed nationwide across civil, electrical, and road lighting sites.</p>
      </div>
    </div>
  </div>
</section>
