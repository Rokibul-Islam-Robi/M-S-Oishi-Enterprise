<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Menu Item' : 'Add Menu Item' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/menus') ?>">&larr; Back</a>
  </div>
  <form method="post" action="">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Location</label>
        <select class="form-control" name="location">
          <option value="header" <?= ($item['location'] ?? 'header') === 'header' ? 'selected' : '' ?>>Header Navigation</option>
          <option value="footer" <?= ($item['location'] ?? '') === 'footer' ? 'selected' : '' ?>>Footer Links</option>
        </select>
      </div>
      <div class="form-group">
        <label>Label *</label>
        <input class="form-control" type="text" name="label" value="<?= Helper::e($item['label'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>URL (Extensionless, e.g. /about, /projects, /contact) *</label>
        <input class="form-control" type="text" name="url" value="<?= Helper::e($item['url'] ?? '/') ?>" required>
      </div>
      <div class="form-group">
        <label>Open Target</label>
        <select class="form-control" name="target">
          <option value="_self" <?= ($item['target'] ?? '_self') === '_self' ? 'selected' : '' ?>>Same Tab (_self)</option>
          <option value="_blank" <?= ($item['target'] ?? '') === '_blank' ? 'selected' : '' ?>>New Tab (_blank)</option>
        </select>
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($item['sort_order'] ?? 0) ?>">
      </div>
      <div class="form-group" style="display:flex; gap:20px; align-items:flex-end;">
        <label class="form-check"><input type="checkbox" name="is_button" <?= !empty($item['is_button']) ? 'checked' : '' ?>> Render as CTA Button</label>
        <label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Active</label>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save Menu Item</button>
  </form>
</div>
