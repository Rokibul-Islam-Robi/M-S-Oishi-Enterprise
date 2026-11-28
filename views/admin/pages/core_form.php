<div class="adm-card">
  <div class="adm-card-head">
    <h2>Edit Core Page: <?= Helper::e($item['page_label']) ?> (<code><?= Helper::e($item['route_path']) ?></code>)</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/pages') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group full">
        <label>Banner Heading</label>
        <input class="form-control" type="text" name="banner_title" value="<?= Helper::e($item['banner_title'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Banner Subtitle</label>
        <textarea class="form-control" name="banner_subtitle" style="min-height:80px;"><?= Helper::e($item['banner_subtitle'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Banner Background Image</label>
        <input class="form-control" type="file" name="banner_image" accept="image/*">
        <?php if (!empty($item['banner_image'])): ?>
          <img class="thumb" style="margin-top:8px; width:160px; height:84px;" src="<?= Helper::e(Helper::asset($item['banner_image'])) ?>" alt="">
        <?php endif; ?>
      </div>
    </div>

    <?php
      $seoBox = [
          'route_path' => $item['route_path'] ?? '/',
          'meta_title' => $item['meta_title'] ?? '',
          'meta_description' => $item['meta_description'] ?? '',
          'meta_keywords' => $item['meta_keywords'] ?? '',
          'og_title' => $item['og_title'] ?? '',
          'og_description' => $item['og_description'] ?? '',
          'og_image' => $item['og_image'] ?? '',
          'robots_directive' => $item['robots_directive'] ?? 'index, follow',
          'fallback_title' => ($item['page_label'] ?? 'Page') . ' | M/S Oishi Enterprise',
          'fallback_description' => $item['banner_subtitle'] ?? '',
      ];
      include __DIR__ . '/../partials/seo_box.php';
    ?>

    <button class="btn btn-primary" type="submit">Save Core Page Settings</button>
  </form>
</div>
