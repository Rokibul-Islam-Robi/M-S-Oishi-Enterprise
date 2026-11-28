<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Client' : 'Add Client' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/clients') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group"><label>Organization Name *</label><input class="form-control" type="text" name="name" value="<?= Helper::e($item['name'] ?? '') ?>" required></div>
      <div class="form-group"><label>Website URL (optional)</label><input class="form-control" type="url" name="website_url" value="<?= Helper::e($item['website_url'] ?? '') ?>"></div>
      <div class="form-group">
        <label>Logo Image <?= $item ? '(Leave empty to keep current)' : '*' ?></label>
        <input class="form-control" type="file" name="logo" accept="image/*" <?= $item ? '' : 'required' ?>>
      </div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int) ($item['sort_order'] ?? 0) ?>"></div>
      <div class="form-group full"><label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">Save Client</button>
  </form>
</div>
