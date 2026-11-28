<div class="adm-page-header">
  <div>
    <h1>Pages Content &amp; SEO Manager</h1>
    <p>Manage banner imagery &amp; SEO for core system pages or create unlimited custom extensionless pages.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/pages/create') ?>">+ Add Custom Page</a>
</div>

<div class="adm-media-banner">
  <div>
    <h2>Central Media Gallery</h2>
    <p>Upload and organize site banners, project photos, and hero videos with 1-click copy path.</p>
  </div>
  <a class="btn btn-white" href="<?= Helper::url('/admin/media') ?>">Open Media Library &rarr;</a>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Core System Pages</h2>
    <span style="font-size:12.5px; color:var(--adm-muted);">Extensionless routes built into your site</span>
  </div>
  <div class="adm-pages-grid">
    <?php foreach ($corePages as $cp): ?>
      <div class="adm-page-tile">
        <?php if (!empty($cp['banner_image'])): ?>
          <img class="thumb" src="<?= Helper::e(Helper::asset($cp['banner_image'])) ?>" alt="" style="width:100%; height:90px; border-radius:8px;">
        <?php endif; ?>
        <h3><?= Helper::e($cp['page_label']) ?></h3>
        <small>Route: <code><?= Helper::e($cp['route_path']) ?></code></small>
        <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/pages/core/' . $cp['page_key']) ?>">Edit Banner &amp; SEO &rarr;</a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Custom &amp; Sub Pages</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/pages/create') ?>">+ Create Page</a>
  </div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Title</th><th>Extensionless URL</th><th>Indexing</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($pages as $pg): ?>
          <tr>
            <td><strong><?= Helper::e($pg['title']) ?></strong></td>
            <td><a href="<?= Helper::url('/' . $pg['slug']) ?>" target="_blank"><code>/<?= Helper::e($pg['slug']) ?></code></a></td>
            <td><?= $pg['no_index'] ? 'noindex' : 'index' ?></td>
            <td>
              <button type="button" class="toggle-btn <?= $pg['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/pages/' . $pg['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/pages/edit/' . $pg['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/pages/delete/' . $pg['id']) ?>" data-confirm="Delete page?">
                <?= Csrf::field() ?>
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
