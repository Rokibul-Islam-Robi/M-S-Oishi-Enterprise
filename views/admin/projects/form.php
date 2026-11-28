<?php
$projectCategories = [
    'Building & Civil Construction',
    'Infrastructure & Roads',
    'Steel Structure',
    'Electrical & Electromechanical',
    'Water Supply & Treatment',
    'River Protection & Embankment',
    'Land Development & Earthworks',
    'Medical Equipment Supply',
    'General Supply & Procurement',
];
?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Project' : 'Add Project' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/projects') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Project Title *</label>
        <input class="form-control" type="text" name="title" value="<?= Helper::e($item['title'] ?? '') ?>" data-slug-source required>
      </div>
      <div class="form-group">
        <label>URL Slug (e.g. purbachal-link-road)</label>
        <input class="form-control" type="text" name="slug" value="<?= Helper::e($item['slug'] ?? '') ?>" data-slug-target>
      </div>
      <div class="form-group">
        <label>Project Category</label>
        <select class="form-control" name="category">
          <?php foreach ($projectCategories as $cat): ?>
            <option value="<?= Helper::e($cat) ?>" <?= ($item['category'] ?? '') === $cat ? 'selected' : '' ?>><?= Helper::e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Project Status</label>
        <select class="form-control" name="status_type">
          <option value="completed" <?= ($item['status_type'] ?? 'completed') === 'completed' ? 'selected' : '' ?>>Completed Work</option>
          <option value="ongoing" <?= ($item['status_type'] ?? '') === 'ongoing' ? 'selected' : '' ?>>Ongoing Work</option>
        </select>
      </div>
      <div class="form-group">
        <label>Client / Authority</label>
        <input class="form-control" type="text" name="client_name" value="<?= Helper::e($item['client_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Location</label>
        <input class="form-control" type="text" name="location" value="<?= Helper::e($item['location'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Completion Year</label>
        <input class="form-control" type="text" name="completion_year" value="<?= Helper::e($item['completion_year'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Project Duration (e.g. 2023 – 2024)</label>
        <input class="form-control" type="text" name="project_duration" value="<?= Helper::e($item['project_duration'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Contract Value (optional)</label>
        <input class="form-control" type="text" name="contract_value" value="<?= Helper::e($item['contract_value'] ?? '') ?>" placeholder="e.g. 12.50 Crore TK">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($item['sort_order'] ?? 0) ?>">
      </div>
      <div class="form-group full">
        <label>Cover Thumbnail Image</label>
        <input class="form-control" type="file" name="thumbnail" accept="image/*">
      </div>
      <div class="form-group full">
        <label>Short Summary *</label>
        <textarea class="form-control" name="short_description" style="min-height:74px;" required><?= Helper::e($item['short_description'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Scope of Work (Detailed Project Description)</label>
        <textarea class="form-control" name="full_description" style="min-height:110px;"><?= Helper::e($item['full_description'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Project Highlights (separate items with <code>|</code>)</label>
        <textarea class="form-control" name="highlights" style="min-height:80px;" placeholder="Highlight 1|Highlight 2|Highlight 3"><?= Helper::e($item['highlights'] ?? '') ?></textarea>
      </div>

      <div class="form-group full"><hr style="border:0; border-top:1px solid #e1e4e8;"><strong>Add Gallery Photo (Optional)</strong></div>
      <div class="form-group">
        <label>Gallery Photo File</label>
        <input class="form-control" type="file" name="gallery_image" accept="image/*">
      </div>
      <div class="form-group">
        <label>Photo Caption</label>
        <input class="form-control" type="text" name="gallery_caption" placeholder="e.g. Substation Transformer Bay">
      </div>

      <div class="form-group full">
        <label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Active</label>
      </div>
    </div>
    <?php
      $seoBox = [
          'route_path' => '/projects/' . ltrim((string) ($item['slug'] ?? 'project-slug'), '/'),
          'meta_title' => $item['meta_title'] ?? '',
          'meta_description' => $item['meta_description'] ?? '',
          'meta_keywords' => $item['meta_keywords'] ?? '',
          'og_title' => $item['og_title'] ?? '',
          'og_description' => $item['og_description'] ?? '',
          'og_image' => ($item['og_image'] ?? '') ?: ($item['thumbnail_path'] ?? ''),
          'robots_directive' => $item['robots_directive'] ?? 'index, follow',
          'fallback_title' => ($item['title'] ?? 'Project') . ' | M/S Oishi Enterprise',
          'fallback_description' => $item['short_description'] ?? '',
      ];
      include __DIR__ . '/../partials/seo_box.php';
    ?>
    <button class="btn btn-primary" type="submit">Save Project</button>
  </form>
</div>

<?php if (!empty($gallery)): ?>
<div class="adm-card">
  <div class="adm-card-head"><h2>Project Photo Gallery (<?= count($gallery) ?>)</h2></div>
  <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px;">
    <?php foreach ($gallery as $g): ?>
      <div style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; background:#fff;">
        <img src="<?= Helper::e(Helper::asset($g['image_path'])) ?>" alt="" style="width:100%; height:130px; object-fit:cover; display:block;">
        <div style="padding:10px;">
          <p style="margin:0 0 8px; font-size:13px; color:#374151;"><?= Helper::e($g['caption'] ?: 'Project Photo') ?></p>
          <form method="post" action="<?= Helper::url('/admin/projects/image-delete/' . $g['id']) ?>" onsubmit="return confirm('Remove this photo?');">
            <?= Csrf::field() ?>
            <button class="btn btn-danger btn-sm" type="submit">Remove</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
