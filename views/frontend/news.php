<?php
$bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : '';
$newsCats = array_values(array_unique(array_filter(array_column($posts, 'category'))));
?>
<section class="page-banner banner-services"<?= PageSectionColor::bannerAttr('news', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>News &amp; Updates</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: 'News & Project Updates') ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Latest corporate announcements, tender milestones, and ongoing infrastructure progress across Bangladesh.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('news', 'feed') ?>>
<div class="wrap section">
  <?php if (!empty($newsCats)): ?>
    <div class="svc-filters" data-reveal="down" role="tablist" aria-label="Filter news by category">
      <button type="button" class="svc-tab active" data-news-filter="all">All Updates (<?= count($posts) ?>)</button>
      <?php foreach ($newsCats as $nc): ?>
        <button type="button" class="svc-tab" data-news-filter="<?= Helper::e($nc) ?>"><?= Helper::e($nc) ?></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="news-grid">
    <?php foreach ($posts as $i => $post): ?>
      <?php $dir = $i % 2 === 0 ? 'left' : 'right'; ?>
      <article class="news-card" data-news-cat="<?= Helper::e($post['category']) ?>" data-reveal="<?= $dir ?>" data-delay="<?= ($i % 2) * 100 ?>">
        <?php if (!empty($post['image_path'])): ?>
          <div class="news-media">
            <img loading="lazy" src="<?= Helper::e(Helper::asset($post['image_path'])) ?>" alt="<?= Helper::e($post['title']) ?>">
            <span class="proj-year-pill"><?= Helper::e(date('M d, Y', strtotime($post['published_date']))) ?></span>
          </div>
        <?php endif; ?>
        <div class="news-body">
          <span class="proj-arch-cat"><?= Helper::e($post['category']) ?></span>
          <h2><?= Helper::e($post['title']) ?></h2>
          <p class="news-summary"><?= Helper::e($post['summary']) ?></p>
          <?php if (!empty($post['content'])): ?>
            <p class="news-detail"><?= Helper::e($post['content']) ?></p>
          <?php endif; ?>
          <?php if (!empty($post['related_project_slug'])): ?>
            <div style="margin-top:auto; padding-top:10px;">
              <a class="client-proj-link" href="<?= Helper::url('/projects/' . $post['related_project_slug']) ?>">View Related Project Case Study &rarr;</a>
            </div>
          <?php endif; ?>
        </div>
        <span class="proj-sweep-bar" aria-hidden="true"></span>
      </article>
    <?php endforeach; ?>
  </div>
</div>
</section>
