<section class="page-banner"<?= PageSectionColor::bannerAttr('custom_page', 'banner') ?>>
  <div class="wrap">
    <div class="breadcrumb"><a href="<?= Helper::url('/') ?>">Home</a> / <span><?= Helper::e($page['title']) ?></span></div>
    <h1><?= Helper::e($page['title']) ?></h1>
    <?php if (!empty($page['hero_subtitle'])): ?>
      <p><?= Helper::e($page['hero_subtitle']) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('custom_page', 'content') ?>>
<div class="wrap section">
  <div style="max-width: 78ch; font-size: 1.0625rem; line-height: 1.7; color: #343d42;">
    <?= $page['content'] ?>
  </div>
</div>
</section>
