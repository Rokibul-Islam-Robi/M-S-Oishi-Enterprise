<div class="adm-card">
  <div class="adm-card-head">
    <h2>Add Frequently Asked Question</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/faq') ?>" target="_blank" rel="noopener">Preview /faq &#8599;</a>
  </div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="form-group"><label>Category</label><input class="form-control" type="text" name="category" value="Services & Scope"></div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
      <div class="form-group full"><label>Question *</label><input class="form-control" type="text" name="question" required></div>
      <div class="form-group full"><label>Answer *</label><textarea class="form-control" name="answer" style="min-height:90px;" required></textarea></div>
    </div>
    <button class="btn btn-primary" type="submit">Add FAQ</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>All FAQs (<?= count($faqs) ?>)</h2></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Order</th><th>Category</th><th>Question</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($faqs as $f): ?>
        <tr>
          <td><?= (int) $f['sort_order'] ?></td>
          <td><span class="badge badge-muted"><?= Helper::e($f['category']) ?></span></td>
          <td><strong><?= Helper::e($f['question']) ?></strong><br><small style="color:#6b7280;"><?= Helper::e($f['answer']) ?></small></td>
          <td>
            <button type="button" class="toggle-btn <?= $f['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/faqs/' . $f['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this FAQ?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $sectionSeoKey = 'faq'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
