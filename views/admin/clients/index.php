<div class="adm-page-header">
  <div>
    <h1>Clients &amp; Organizations</h1>
    <p>Manage partner organizations and logos displayed in the marquee and Clients page.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/clients/create') ?>">+ Add Client</a>
</div>

<div class="adm-card">
  <div class="adm-filter-bar">
    <input class="form-control" type="search" placeholder="Search organization..." data-table-search>
  </div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr><th>Logo</th><th>Name</th><th>Order</th><th>Active</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($clients as $c): ?>
          <tr data-filter-row>
            <td><img class="thumb" src="<?= Helper::e(Helper::asset($c['logo_path'])) ?>" alt="" style="object-fit:contain;"></td>
            <td><strong><?= Helper::e($c['name']) ?></strong></td>
            <td><?= (int) $c['sort_order'] ?></td>
            <td>
              <button type="button" class="toggle-btn <?= $c['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/clients/' . $c['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/clients/edit/' . $c['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/clients/delete/' . $c['id']) ?>" data-confirm="Delete client?">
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

<?php $sectionSeoKey = 'clients'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
