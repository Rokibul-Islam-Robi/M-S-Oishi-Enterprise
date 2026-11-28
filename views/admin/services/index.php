<div class="adm-page-header">
  <div>
    <h1>Services (Scope of Works)</h1>
    <p>Manage engineering, electrical, solar, and supply service cards.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/services/create') ?>">+ Add Service</a>
</div>

<div class="adm-card">
  <div class="adm-filter-bar">
    <input class="form-control" type="search" placeholder="Search services..." data-table-search>
  </div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Icon</th><th>Title</th><th>Category</th><th>Short Description</th><th>Order</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr data-filter-row>
            <td><code><?= Helper::e($s['icon_key']) ?></code></td>
            <td><strong><?= Helper::e($s['title']) ?></strong></td>
            <td><span class="badge badge-muted"><?= Helper::e($s['category_group'] ?? 'General') ?></span></td>
            <td><?= Helper::e($s['short_description']) ?></td>
            <td><?= (int) $s['sort_order'] ?></td>
            <td>
              <button type="button" class="toggle-btn <?= $s['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/services/' . $s['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/services/edit/' . $s['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/services/delete/' . $s['id']) ?>" data-confirm="Delete service?">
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

<?php $sectionSeoKey = 'services'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
