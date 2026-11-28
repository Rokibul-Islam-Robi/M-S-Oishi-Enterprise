<div class="adm-page-header">
  <div>
    <h1>Central Media Library</h1>
    <p>Upload, preview, and copy paths for all images and videos used across your CMS.</p>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Quick Upload</h2></div>
  <form method="post" action="<?= Helper::url('/admin/media/upload') ?>" enctype="multipart/form-data" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
    <?= Csrf::field() ?>
    <input class="form-control" type="file" name="media_file" accept="image/*,video/mp4,video/webm" required style="max-width:340px;">
    <button class="btn btn-primary" type="submit">Upload Media</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>All Media Files (<?= count($items) ?>)</h2>
    <div class="adm-filter-bar" style="margin-bottom:0;">
      <input class="form-control" type="search" placeholder="Search filename..." data-table-search>
      <select class="form-control" data-table-filter>
        <option value="all">All Types</option>
        <option value="image">Images</option>
        <option value="video">Videos</option>
      </select>
    </div>
  </div>
  <div class="media-grid">
    <?php foreach ($items as $item): ?>
      <div class="media-item" data-filter-row data-category="<?= Helper::e($item['type']) ?>">
        <div class="media-thumb">
          <?php if ($item['type'] === 'video'): ?>
            <video src="<?= Helper::e(Helper::asset($item['path'])) ?>" muted preload="metadata"></video>
          <?php else: ?>
            <img loading="lazy" src="<?= Helper::e(Helper::asset($item['path'])) ?>" alt="<?= Helper::e($item['name']) ?>">
          <?php endif; ?>
        </div>
        <div class="media-meta">
          <div class="media-name" title="<?= Helper::e($item['path']) ?>"><?= Helper::e($item['name']) ?></div>
          <small style="color:var(--adm-muted); font-size:11px;"><?= strtoupper($item['type']) ?> &middot; <?= $item['size_kb'] ?> KB</small>
          <div class="media-actions">
            <button class="btn btn-outline btn-sm" type="button" data-copy-path="<?= Helper::e($item['path']) ?>" style="flex:1;">Copy Path</button>
            <?php if ($item['source'] === 'upload'): ?>
              <form method="post" action="<?= Helper::url('/admin/media/delete') ?>" data-confirm="Delete this uploaded file?" style="margin:0;">
                <?= Csrf::field() ?>
                <input type="hidden" name="path" value="<?= Helper::e($item['path']) ?>">
                <button class="btn btn-danger btn-sm" type="submit">Del</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php $sectionSeoKey = 'gallery'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
