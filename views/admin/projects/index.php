<div class="adm-page-header">
  <div>
    <h1>Projects Portfolio</h1>
    <p>Manage completed and ongoing works, extensionless URLs, and per-project SEO.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/projects/create') ?>">+ Add Project</a>
</div>

<div class="adm-card">
  <div class="adm-filter-bar">
    <select class="form-control" data-table-filter>
      <option value="all">All Categories</option>
      <option value="completed">Completed Works</option>
      <option value="ongoing">Ongoing Works</option>
    </select>
    <input class="form-control" type="search" placeholder="Search project title, client..." data-table-search>
  </div>

  <div class="table-responsive">
    <table>
      <thead><tr><th>Project</th><th>Category</th><th>Extensionless URL</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($projects as $p): ?>
          <tr data-filter-row data-category="<?= Helper::e($p['status_type']) ?>">
            <td>
              <div style="display:flex; align-items:center; gap:10px;">
                <?php if (!empty($p['thumbnail_path'])): ?>
                  <img class="thumb" src="<?= Helper::e(Helper::asset($p['thumbnail_path'])) ?>" alt="">
                <?php endif; ?>
                <div>
                  <strong><?= Helper::e($p['title']) ?></strong>
                  <?php if (!empty($p['location'])): ?>
                    <small style="display:block; color:var(--adm-muted);"><?= Helper::e($p['location']) ?></small>
                  <?php endif; ?>
                </div>
              </div>
            </td>
            <td><span class="pill <?= $p['status_type'] === 'completed' ? 'pill-on' : 'pill-amber' ?>"><?= Helper::e(ucfirst($p['status_type'])) ?></span></td>
            <td><a href="<?= Helper::url('/projects/' . $p['slug']) ?>" target="_blank"><code>/projects/<?= Helper::e($p['slug']) ?></code></a></td>
            <td>
              <button type="button" class="toggle-btn <?= $p['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/projects/' . $p['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/projects/edit/' . $p['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/projects/delete/' . $p['id']) ?>" data-confirm="Delete project?">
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

<?php $sectionSeoKey = 'projects'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
