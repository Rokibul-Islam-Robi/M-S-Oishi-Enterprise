<?php
$icons = ['office', 'layers', 'truck', 'shield', 'energy', 'solar', 'pipe', 'hard-hat', 'medical', 'briefcase', 'tree', 'award', 'leaf', 'lamp', 'team', 'calendar'];
$groups = ['Civil & Infrastructure', 'Electromechanical & Energy', 'Supply, Medical & Environment'];
?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Service' : 'Add Service' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/services') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Service Title *</label>
        <input class="form-control" type="text" name="title" value="<?= Helper::e($item['title'] ?? '') ?>" data-slug-source required>
      </div>
      <div class="form-group">
        <label>Slug (Extensionless URL: /services/{slug})</label>
        <input class="form-control" type="text" name="slug" value="<?= Helper::e($item['slug'] ?? '') ?>" data-slug-target>
      </div>
      <div class="form-group">
        <label>Category Group</label>
        <select class="form-control" name="category_group">
          <?php foreach ($groups as $grp): ?>
            <option value="<?= Helper::e($grp) ?>" <?= ($item['category_group'] ?? '') === $grp ? 'selected' : '' ?>><?= Helper::e($grp) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Icon</label>
        <select class="form-control" name="icon_key">
          <?php foreach ($icons as $ic): ?>
            <option value="<?= Helper::e($ic) ?>" <?= ($item['icon_key'] ?? '') === $ic ? 'selected' : '' ?>><?= Helper::e($ic) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($item['sort_order'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label>Supporting Photograph (Upload)</label>
        <input class="form-control" type="file" name="image" accept="image/*">
      </div>
      <div class="form-group full">
        <label>Or Existing Image Path</label>
        <input class="form-control" type="text" name="image_path" value="<?= Helper::e($item['image_path'] ?? '') ?>" placeholder="assets/images/building-restored.jpg">
      </div>
      <div class="form-group full">
        <label>Short Scope Summary *</label>
        <textarea class="form-control" name="short_description" style="min-height:74px;" required><?= Helper::e($item['short_description'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Full Scope Description (shown on /services/{slug})</label>
        <textarea class="form-control" name="full_description" style="min-height:110px;"><?= Helper::e($item['full_description'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Key Deliverables (separate items with <code>|</code>)</label>
        <textarea class="form-control" name="deliverables" style="min-height:80px;" placeholder="Deliverable 1|Deliverable 2|Deliverable 3"><?= Helper::e($item['deliverables'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Active</label>
      </div>
    </div>
    <?php
      $seoBox = [
          'route_path' => '/services/' . ltrim((string) ($item['slug'] ?? 'service-slug'), '/'),
          'meta_title' => $item['meta_title'] ?? '',
          'meta_description' => $item['meta_description'] ?? '',
          'meta_keywords' => $item['meta_keywords'] ?? '',
          'og_title' => $item['og_title'] ?? '',
          'og_description' => $item['og_description'] ?? '',
          'og_image' => ($item['og_image'] ?? '') ?: ($item['image_path'] ?? ''),
          'robots_directive' => $item['robots_directive'] ?? 'index, follow',
          'fallback_title' => ($item['title'] ?? 'Service') . ' | M/S Oishi Enterprise',
          'fallback_description' => $item['short_description'] ?? '',
      ];
      include __DIR__ . '/../partials/seo_box.php';
    ?>
    <button class="btn btn-primary" type="submit">Save Service</button>
  </form>
</div>
