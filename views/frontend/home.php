<?php
$heroMode = (string) ($site['hero_display_mode'] ?? 'split_slider');
if (!in_array($heroMode, ['split_slider', 'full_video', 'still_slider'], true)) {
    $heroMode = 'split_slider';
}
$heroPreset = HeroPresets::resolve($site);
$slidesPayload = array_map(static function (array $s, int $idx) use ($heroPreset): array {
    return [
        'title' => $s['title'],
        'image' => Helper::asset($s['image_path']),
        'link_url' => Helper::url($s['link_url'] ?: '/services'),
        'hero_kicker' => trim((string) ($s['hero_kicker'] ?? '')) ?: ($idx === 0 ? $heroPreset['kicker'] : $s['title']),
        'hero_headline' => trim((string) ($s['hero_headline'] ?? '')) ?: ($idx === 0 ? $heroPreset['title'] : $s['title']),
        'hero_accent' => trim((string) ($s['hero_accent'] ?? '')) ?: $heroPreset['em'],
        'hero_intro' => trim((string) ($s['hero_intro'] ?? '')) ?: ($s['subtitle'] ?: $heroPreset['intro']),
    ];
}, $sliders, array_keys($sliders));
$sectorSlots = array_slice($slidesPayload, 0, 3);
if (count($sectorSlots) < 3 && !empty($slidesPayload)) {
    $sectorSlots = array_pad($sectorSlots, 3, $slidesPayload[0]);
}
?>
<script>
  window.__SLIDES__ = <?= in_array($heroMode, ['split_slider', 'still_slider'], true) ? json_encode($slidesPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '[]' ?>;
  window.__HERO_MODE__ = <?= json_encode($heroMode) ?>;
  window.__SLIDER_INTERVAL__ = <?= (int) ($site['slider_interval_ms'] ?? 6500) ?>;
</script>

<section class="hero<?= $heroMode === 'full_video' ? ' hero-full-video' : '' ?><?= $heroMode === 'still_slider' ? ' hero-still-slider' : '' ?>"<?= PageSectionColor::attr('home', 'hero') ?>>
  <div class="hero-photo" aria-hidden="true">
    <?php if ($heroMode === 'still_slider'): ?>
      <?php $initialImg = !empty($site['hero_image_path']) ? Helper::asset($site['hero_image_path']) : ($slidesPayload[0]['image'] ?? ''); ?>
      <div class="hero-still-backdrop" style="position:absolute; inset:0; z-index:0; overflow:hidden;">
        <img class="hero-video hero-backdrop-img" src="<?= Helper::e($initialImg) ?>" alt="" style="object-fit:cover; width:100%; height:100%; transition:opacity 0.6s ease;">
      </div>
    <?php elseif (($site['hero_bg_type'] ?? 'video') === 'image' && !empty($site['hero_image_path'])): ?>
      <img class="hero-video" src="<?= Helper::e(Helper::asset($site['hero_image_path'])) ?>" alt="" style="object-fit:cover;">
    <?php else: ?>
      <video class="hero-video" autoplay muted loop playsinline preload="auto">
        <source src="<?= Helper::e(Helper::asset($site['hero_video_path'] ?? 'assets/videos/oishi-video.mp4')) ?>" type="video/mp4">
      </video>
    <?php endif; ?>
  </div>
  <div class="wrap hero-inner">
    <?php $heroPreset = HeroPresets::resolve($site); ?>
    <div class="hero-copy hero-style-<?= (int) $heroPreset['style_option'] ?> hero-font-<?= Helper::e($heroPreset['font_style']) ?>">
      <p class="kicker light" data-reveal="down"><?= Helper::e($heroPreset['kicker']) ?></p>
      <h1 data-reveal="up" data-delay="80">
        <span class="hero-title-main"><?= nl2br(Helper::e($heroPreset['title'])) ?></span>
        <?php if ((int) $heroPreset['style_option'] === 5): ?>
          <em data-hero-typing="<?= Helper::e($heroPreset['em']) ?>"><?= Helper::e($heroPreset['em']) ?></em>
        <?php else: ?>
          <em><?= Helper::e($heroPreset['em']) ?></em>
        <?php endif; ?>
      </h1>
      <p class="intro" data-reveal="up" data-delay="160"><?= Helper::e($heroPreset['intro']) ?></p>
      <div class="actions" data-reveal="up" data-delay="240">
        <a class="button" href="<?= Helper::e(Helper::url($site['hero_btn1_url'] ?? '/projects')) ?>"><?= Helper::e($site['hero_btn1_text'] ?? 'Explore projects') ?></a>
        <a class="secondary" href="<?= Helper::e(Helper::url($site['hero_btn2_url'] ?? '/services')) ?>"><?= Helper::e($site['hero_btn2_text'] ?? 'Our capabilities') ?></a>
      </div>
      <?php if (in_array($heroMode, ['split_slider', 'still_slider'], true) && count($slidesPayload) > 1): ?>
        <div class="hero-slider-controls" aria-label="Hero slider controls">
          <?php foreach ($slidesPayload as $i => $s): ?>
            <button type="button" class="slider-dot<?= $i === 0 ? ' active' : '' ?>" aria-label="Slide <?= $i + 1 ?>: <?= Helper::e($s['title']) ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php if (in_array($heroMode, ['split_slider', 'still_slider'], true) && !empty($sectorSlots)): ?>
    <div class="sectors">
      <?php foreach ($sectorSlots as $idx => $slot): ?>
        <a href="<?= Helper::e($slot['link_url']) ?>" class="sector sector-<?= $idx + 1 ?>">
          <span><?= Helper::e($slot['title']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<div class="stats"<?= PageSectionColor::attr('home', 'stats') ?>>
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

<section id="clients" class="clients"<?= PageSectionColor::attr('home', 'clients') ?>>
  <div class="wrap client-row">
    <h2 data-reveal="left"><?= nl2br(Helper::e($site['clients_heading'] ?? "Organizations we've\nworked with")) ?></h2>
    <div class="client-marquee" data-reveal="up" data-delay="80">
      <?php $stripClients = array_slice($clients, 0, 8); ?>
      <div class="client-track">
        <?php foreach ($stripClients as $client): ?>
          <div class="client">
            <?php if (!empty($client['website_url'])): ?>
              <a href="<?= Helper::e($client['website_url']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= Helper::e(Helper::asset($client['logo_path'])) ?>" loading="lazy" alt="<?= Helper::e($client['name']) ?>">
                <?= Helper::e($client['name']) ?>
              </a>
            <?php else: ?>
              <img src="<?= Helper::e(Helper::asset($client['logo_path'])) ?>" loading="lazy" alt="<?= Helper::e($client['name']) ?>">
              <?= Helper::e($client['name']) ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
        <?php foreach ($stripClients as $client): ?>
          <div class="client" aria-hidden="true">
            <?php if (!empty($client['website_url'])): ?>
              <a href="<?= Helper::e($client['website_url']) ?>" target="_blank" rel="noopener noreferrer" tabindex="-1">
                <img src="<?= Helper::e(Helper::asset($client['logo_path'])) ?>" loading="lazy" alt="">
                <?= Helper::e($client['name']) ?>
              </a>
            <?php else: ?>
              <img src="<?= Helper::e(Helper::asset($client['logo_path'])) ?>" loading="lazy" alt="">
              <?= Helper::e($client['name']) ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php $ceoSectionId = 'about'; $ceoPageKey = 'home'; require __DIR__ . '/partials/ceo-section.php'; ?>

<section class="shade"<?= PageSectionColor::attr('home', 'capabilities') ?>>
  <div class="wrap section">
    <h2 class="capabilities-title" data-reveal="up"><?= Helper::e($site['capabilities_title'] ?? 'Our capabilities') ?></h2>
    <p class="capabilities-subtitle" data-reveal="up" data-delay="70"><?= Helper::e($site['capabilities_subtitle'] ?? 'Excellence in execution') ?></p>
    <div id="features" class="features-marquee" data-reveal="up" data-delay="120">
      <?php
        $capUrlResolver = static function (string $title) use ($services): string {
            $t = strtolower($title);
            $rules = [
                'building' => 'civil-building-construction',
                'civil' => 'civil-building-construction',
                'steel' => 'steel-structure-industrial-construction',
                'road' => str_contains($t, 'lighting') ? 'electrical-electromechanical-works' : 'road-infrastructure-development',
                'highway' => 'road-infrastructure-development',
                'river' => 'river-protection-flood-control',
                'substation' => 'electrical-electromechanical-works',
                'electrical' => 'electrical-electromechanical-works',
                'lighting' => 'electrical-electromechanical-works',
                'solar' => 'solar-energy-solutions',
                'water' => 'water-supply-treatment',
                'earthwork' => 'land-development-earthworks',
                'medical' => 'medical-equipment-supply',
                'material' => 'construction-materials-general-supply',
                'landscap' => 'landscaping-arboriculture',
                'renovat' => 'renovation-maintenance',
            ];
            $existingSlugs = array_column($services ?? [], 'slug');
            foreach ($rules as $kw => $slug) {
                if (str_contains($t, $kw) && in_array($slug, $existingSlugs, true)) {
                    return Helper::url('/services/' . $slug);
                }
            }
            return Helper::url('/services');
        };
      ?>
      <div class="features-track">
        <?php foreach ($capabilities as $cap): ?>
          <?php $capHref = $capUrlResolver((string) ($cap['title'] ?? '')); ?>
          <article class="feature-card">
            <a class="feature-card-link" href="<?= Helper::e($capHref) ?>">
              <div class="feature-media">
                <img loading="lazy" src="<?= Helper::e(Helper::asset($cap['image_path'])) ?>" alt="<?= Helper::e($cap['title']) ?>">
              </div>
              <div class="feature-body">
                <h3><?= Helper::e($cap['title']) ?></h3>
                <p><?= Helper::e($cap['scope']) ?></p>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
        <?php foreach ($capabilities as $cap): ?>
          <?php $capHref = $capUrlResolver((string) ($cap['title'] ?? '')); ?>
          <article class="feature-card" aria-hidden="true">
            <a class="feature-card-link" href="<?= Helper::e($capHref) ?>" tabindex="-1">
              <div class="feature-media">
                <img loading="lazy" src="<?= Helper::e(Helper::asset($cap['image_path'])) ?>" alt="">
              </div>
              <div class="feature-body">
                <h3><?= Helper::e($cap['title']) ?></h3>
                <p><?= Helper::e($cap['scope']) ?></p>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('home', 'objectives') ?>>
<div class="wrap section objectives">
  <h2 data-reveal="up"><?= Helper::e($site['objectives_title'] ?? 'Our objectives') ?></h2>
  <p class="section-intro" data-reveal="up" data-delay="70"><?= Helper::e($site['objectives_intro'] ?? '') ?></p>
  <?php
    $objUrlResolver = static function (string $title): string {
        $t = strtolower($title);
        if (str_contains($t, 'partner')) return Helper::url('/clients');
        if (str_contains($t, 'industrial')) return Helper::url('/services/steel-structure-industrial-construction');
        if (str_contains($t, 'quality')) return Helper::url('/services');
        if (str_contains($t, 'market') || str_contains($t, 'national')) return Helper::url('/projects');
        if (str_contains($t, 'employment') || str_contains($t, 'local')) return Helper::url('/about');
        return Helper::url('/about');
    };
  ?>
  <ul id="objectives">
    <?php foreach ($objectives as $i => $obj): ?>
      <?php $objHref = $objUrlResolver((string) ($obj['title'] ?? '')); ?>
      <li data-reveal="up" data-delay="<?= ($i % 3) * 90 ?>">
        <a class="obj-card-link" href="<?= Helper::e($objHref) ?>">
          <span class="obj-num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span data-icon="<?= Helper::e($obj['icon_key']) ?>"></span>
          <h3><?= Helper::e($obj['title']) ?></h3>
          <p><?= Helper::e($obj['description']) ?></p>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</section>

<section id="services" class="shade"<?= PageSectionColor::attr('home', 'scope') ?>>
  <div class="wrap section">
    <?php $homeSvcGroups = array_values(array_unique(array_filter(array_column($services, 'category_group')))); ?>
    <div class="home-svc-head">
      <div class="home-svc-copy">
        <h2 data-reveal="up"><?= Helper::e($site['services_title'] ?? 'Scope of works') ?></h2>
        <p class="section-intro" data-reveal="up" data-delay="70"><?= Helper::e($site['services_intro'] ?? '') ?></p>
      </div>
      <?php if (!empty($homeSvcGroups)): ?>
        <div class="hs-filters" data-reveal="right" data-delay="80" role="tablist" aria-label="Filter scope of works">
          <button type="button" class="hs-pill active" data-hs-filter="all">All (<?= count($services) ?>)</button>
          <?php foreach ($homeSvcGroups as $grp): ?>
            <button type="button" class="hs-pill" data-hs-filter="<?= Helper::e($grp) ?>"><?= Helper::e($grp) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div id="service-list" class="grid">
      <?php foreach ($services as $i => $svc): ?>
        <a class="service service-slide-card" href="<?= Helper::url('/services/' . ($svc['slug'] ?? '')) ?>" data-hs-group="<?= Helper::e($svc['category_group'] ?? '') ?>" data-reveal="up" data-delay="<?= ($i % 4) * 70 ?>">
          <?php if (!empty($svc['image_path'])): ?>
            <span class="service-bg-slider" aria-hidden="true">
              <img loading="lazy" src="<?= Helper::e(Helper::asset($svc['image_path'])) ?>" alt="">
            </span>
          <?php endif; ?>
          <span class="service-icon" data-icon="<?= Helper::e($svc['icon_key']) ?>"></span>
          <h3><?= Helper::e($svc['title']) ?></h3>
          <p><?= Helper::e($svc['short_description']) ?></p>
          <span class="service-more">Learn more &rarr;</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/home-projects.php'; ?>
