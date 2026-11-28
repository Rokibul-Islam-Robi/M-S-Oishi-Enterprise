<div class="adm-page-header">
  <div>
    <h1>Hero Sector Sliders</h1>
    <p>Manage the right-side hero sector cards and dynamic slide images.</p>
  </div>
  <a class="btn btn-primary" href="<?= Helper::url('/admin/sliders/create') ?>">+ Add Slide</a>
</div>

<div class="adm-card">
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Title (Sector Label)</th>
          <th>Link URL</th>
          <th>Order</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sliders as $s): ?>
          <tr>
            <td><img class="thumb" src="<?= Helper::e(Helper::asset($s['image_path'])) ?>" alt=""></td>
            <td><strong><?= Helper::e($s['title']) ?></strong></td>
            <td><code><?= Helper::e($s['link_url']) ?></code></td>
            <td><?= (int) $s['sort_order'] ?></td>
            <td>
              <button type="button" class="toggle-btn <?= $s['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/sliders/' . $s['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
            </td>
            <td style="display:flex; gap:6px;">
              <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/sliders/edit/' . $s['id']) ?>">Edit</a>
              <form method="post" action="<?= Helper::url('/admin/sliders/delete/' . $s['id']) ?>" data-confirm="Delete this slide?">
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
