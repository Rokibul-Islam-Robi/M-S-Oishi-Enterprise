<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= $item ? 'Edit Slide' : 'Add Slide' ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/sliders') ?>">&larr; Back</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Slide Title / Sector Label *</label>
        <input class="form-control" type="text" name="title" value="<?= Helper::e($item['title'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Subtitle</label>
        <input class="form-control" type="text" name="subtitle" value="<?= Helper::e($item['subtitle'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Link URL (e.g. /services)</label>
        <input class="form-control" type="text" name="link_url" value="<?= Helper::e($item['link_url'] ?? '/services') ?>">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="<?= (int) ($item['sort_order'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label>Slide Image <?= $item ? '(Leave empty to keep current)' : '*' ?></label>
        <input class="form-control" type="file" name="image" accept="image/*" <?= $item ? '' : 'required' ?>>
        <?php if (!empty($item['image_path'])): ?>
          <img class="thumb" style="margin-top:8px; width:120px; height:70px;" src="<?= Helper::e(Helper::asset($item['image_path'])) ?>" alt="">
        <?php endif; ?>
      </div>
      <div class="form-group" style="display:flex; align-items:flex-end;">
        <label class="form-check"><input type="checkbox" name="is_active" <?= ($item === null || !empty($item['is_active'])) ? 'checked' : '' ?>> Active</label>
      </div>
      <div class="form-group full"><hr style="border:0; border-top:1px solid #e2e8f0;"><strong>Dynamic Hero Text (Displayed when this slide is active)</strong></div>
      <div class="form-group">
        <label>Slide Hero Kicker</label>
        <input class="form-control" type="text" name="hero_kicker" value="<?= Helper::e($item['hero_kicker'] ?? '') ?>" placeholder="e.g. Highway &amp; Urban Lighting">
      </div>
      <div class="form-group">
        <label>Slide Hero Accent</label>
        <input class="form-control" type="text" name="hero_accent" value="<?= Helper::e($item['hero_accent'] ?? '') ?>" placeholder="e.g. Safer Corridors.">
      </div>
      <div class="form-group">
        <label>Slide Hero Headline (line breaks supported)</label>
        <textarea class="form-control" name="hero_headline" style="min-height:74px;" placeholder="Illuminating&#10;Highways."><?= Helper::e($item['hero_headline'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Slide Hero Intro Paragraph</label>
        <textarea class="form-control" name="hero_intro" style="min-height:74px;" placeholder="Describe this sector slide..."><?= Helper::e($item['hero_intro'] ?? '') ?></textarea>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save Slide</button>
  </form>
</div>
