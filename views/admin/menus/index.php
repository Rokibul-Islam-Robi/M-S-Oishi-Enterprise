<div class="adm-page-header">
  <div>
    <h1>Dynamic Menus</h1>
    <p>Control Header Navigation and Footer Quick Links with extensionless URLs.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/menus/create') ?>">+ Add Menu Item</a>
</div>

<div class="adm-card">
  <div class="adm-filter-bar">
    <select class="form-control" data-table-filter>
      <option value="all">All Locations</option>
      <option value="header">Header Navigation</option>
      <option value="footer">Footer Links</option>
    </select>
    <input class="form-control" type="search" placeholder="Search menu label or URL..." data-table-search>
  </div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Location</th>
          <th>Label</th>
          <th>URL (Extensionless)</th>
          <th>Style</th>
          <th>Order</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($menus as $m): ?>
          <tr data-filter-row data-category="<?= Helper::e($m['location']) ?>">
            <td><span class="pill pill-wine"><?= Helper::e(ucfirst($m['location'])) ?></span></td>
            <td><strong><?= Helper::e($m['label']) ?></strong></td>
            <td><code><?= Helper::e($m['url']) ?></code></td>
            <td><?= $m['is_button'] ? 'CTA Button' : 'Text Link' ?></td>
            <td><?= (int) $m['sort_order'] ?></td>
            <td>
              <button type="button" class="toggle-btn <?= $m['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/menus/' . $m['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/menus/edit/' . $m['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/menus/delete/' . $m['id']) ?>" data-confirm="Delete this menu item?">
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
