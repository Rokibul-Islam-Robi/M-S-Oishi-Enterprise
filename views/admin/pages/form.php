<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Custom Page' : 'Add Custom Page' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/pages') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group"><label>Page Title *</label><input class="form-control" type="text" name="title" value="<?= Helper::e($item['title'] ?? '') ?>" data-slug-source required></div>
      <div class="form-group"><label>URL Slug (e.g. quality-policy)</label><input class="form-control" type="text" name="slug" value="<?= Helper::e($item['slug'] ?? '') ?>" data-slug-target></div>
      <div class="form-group full"><label>Banner Subtitle</label><input class="form-control" type="text" name="hero_subtitle" value="<?= Helper::e($item['hero_subtitle'] ?? '') ?>"></div>
      <div class="form-group full"><label>Page Content (HTML supported) *</label><textarea class="form-control" name="content" style="min-height:180px;" required><?= Helper::e($item['content'] ?? '') ?></textarea></div>

      <div class="form-group full"><hr style="border:0; border-top:1px solid #e1e4e8;"><strong>Page SEO Settings</strong></div>
      <div class="form-group full" style="display:flex; gap:20px;">
        <label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Published</label>
        <label class="form-check"><input type="checkbox" name="no_index" <?= !empty($item['no_index']) ? 'checked' : '' ?>> Exclude from search engines (noindex)</label>
      </div>
    </div>
    <?php
      $seoBox = [
          'route_path' => '/' . ltrim((string) ($item['slug'] ?? 'custom-page'), '/'),
          'meta_title' => $item['meta_title'] ?? '',
          'meta_description' => $item['meta_description'] ?? '',
          'meta_keywords' => $item['meta_keywords'] ?? '',
          'og_title' => $item['og_title'] ?? '',
          'og_description' => $item['og_description'] ?? '',
          'og_image' => $item['og_image'] ?? '',
          'robots_directive' => $item['robots_directive'] ?? (!empty($item['no_index']) ? 'noindex, nofollow' : 'index, follow'),
          'fallback_title' => ($item['title'] ?? 'Custom Page') . ' | M/S Oishi Enterprise',
          'fallback_description' => $item['hero_subtitle'] ?? '',
      ];
      include __DIR__ . '/../partials/seo_box.php';
    ?>
    <button class="btn btn-primary" type="submit">Save Page</button>
  </form>
</div>
