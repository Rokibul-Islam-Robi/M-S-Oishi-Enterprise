<?php $eqCats = ['Construction Equipment', 'Machinery', 'Tools & Testing', 'Safety Equipment', 'Office Equipment']; ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2>Add Equipment &amp; Machinery Item</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/gallery') ?>" target="_blank" rel="noopener">Preview /gallery &#8599;</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="form-group">
        <label>Category</label>
        <select class="form-control" name="category">
          <?php foreach ($eqCats as $c): ?>
            <option value="<?= Helper::e($c) ?>"><?= Helper::e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Equipment Name *</label><input class="form-control" type="text" name="name" required></div>
      <div class="form-group"><label>Specifications</label><input class="form-control" type="text" name="specs" placeholder="e.g. 20-Ton Class | Deep Trenching"></div>
      <div class="form-group"><label>Availability / Fleet Note</label><input class="form-control" type="text" name="quantity_note" placeholder="Company Fleet"></div>
      <div class="form-group"><label>Photograph (Upload)</label><input class="form-control" type="file" name="image" accept="image/*"></div>
      <div class="form-group"><label>Or Image Path</label><input class="form-control" type="text" name="image_path" placeholder="assets/images/construction.jpg"></div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
      <div class="form-group full"><label>Description</label><textarea class="form-control" name="description" style="min-height:70px;"></textarea></div>
    </div>
    <button class="btn btn-primary" type="submit">Add Equipment</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Equipment &amp; Machinery Directory (<?= count($items) ?>)</h2></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Category</th><th>Name</th><th>Specifications</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $eq): ?>
        <tr>
          <td><span class="badge badge-muted"><?= Helper::e($eq['category']) ?></span></td>
          <td><strong><?= Helper::e($eq['name']) ?></strong></td>
          <td><?= Helper::e($eq['specs'] ?? '') ?></td>
          <td>
            <button type="button" class="toggle-btn <?= $eq['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/equipment/' . $eq['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this equipment item?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $eq['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
