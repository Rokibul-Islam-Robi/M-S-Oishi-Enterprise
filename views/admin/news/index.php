<div class="adm-card">
  <div class="adm-card-head">
    <h2>Publish News or Project Update</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/news') ?>" target="_blank" rel="noopener">Preview /news &#8599;</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="form-group"><label>Headline *</label><input class="form-control" type="text" name="title" required></div>
      <div class="form-group"><label>Category</label><input class="form-control" type="text" name="category" value="Company Update"></div>
      <div class="form-group"><label>Published Date</label><input class="form-control" type="date" name="published_date" value="<?= date('Y-m-d') ?>"></div>
      <div class="form-group"><label>Image (Upload)</label><input class="form-control" type="file" name="image" accept="image/*"></div>
      <div class="form-group"><label>Or Image Path</label><input class="form-control" type="text" name="image_path" placeholder="assets/images/building-restored.jpg"></div>
      <div class="form-group"><label>Related Project Slug (optional)</label><input class="form-control" type="text" name="related_project_slug" placeholder="e.g. purbachal-link-road-lighting"></div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
      <div class="form-group full"><label>Summary *</label><textarea class="form-control" name="summary" style="min-height:70px;" required></textarea></div>
      <div class="form-group full"><label>Full Details</label><textarea class="form-control" name="content" style="min-height:95px;"></textarea></div>
    </div>
    <button class="btn btn-primary" type="submit">Publish Update</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>All News &amp; Updates (<?= count($posts) ?>)</h2></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Date</th><th>Category</th><th>Headline</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
        <tr>
          <td><?= Helper::e($p['published_date']) ?></td>
          <td><span class="badge badge-muted"><?= Helper::e($p['category']) ?></span></td>
          <td><strong><?= Helper::e($p['title']) ?></strong></td>
          <td>
            <button type="button" class="toggle-btn <?= $p['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/news_posts/' . $p['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this news post?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $sectionSeoKey = 'news'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
