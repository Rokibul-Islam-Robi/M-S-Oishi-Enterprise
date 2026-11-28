<div class="adm-card">
  <div class="adm-card-head">
    <h2>Add Licence, Enlistment, Certificate or Contract Document</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/resources') ?>" target="_blank" rel="noopener">Preview /resources &#8599;</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="form-group">
        <label>Document Type</label>
        <select class="form-control" name="doc_type">
          <option value="license">Certificates &amp; Licences</option>
          <option value="enlistment">Government Enlistment</option>
          <option value="certificate">Completion / Payment Certificate</option>
          <option value="work_order">Work Order &amp; NOA</option>
          <option value="profile">Company Profile PDF</option>
        </select>
      </div>
      <div class="form-group"><label>Document Title *</label><input class="form-control" type="text" name="title" required></div>
      <div class="form-group"><label>Issuing Authority</label><input class="form-control" type="text" name="authority"></div>
      <div class="form-group"><label>Reference / Licence No.</label><input class="form-control" type="text" name="reference_no"></div>
      <div class="form-group"><label>Issue Date / Period</label><input class="form-control" type="text" name="issue_date" placeholder="e.g. 2024 or Jan 2026"></div>
      <div class="form-group"><label>Expiry / Validity</label><input class="form-control" type="text" name="expiry_date" placeholder="e.g. Active or Dec 2027"></div>
      <div class="form-group"><label>Upload PDF Document (max 30MB)</label><input class="form-control" type="file" name="pdf_file" accept="application/pdf"></div>
      <div class="form-group"><label>Or Existing File Path</label><input class="form-control" type="text" name="file_path" placeholder="Profile Book-6.pdf"></div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
      <div class="form-group" style="display:flex; align-items:flex-end;">
        <label class="form-check"><input type="checkbox" name="is_public" checked> Publicly Visible on /resources (uncheck to keep Private in CMS)</label>
      </div>
      <div class="form-group full"><label>Summary</label><textarea class="form-control" name="summary" style="min-height:70px;"></textarea></div>
    </div>
    <button class="btn btn-primary" type="submit">Add Resource Document</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>All Resources &amp; Corporate Documents (<?= count($resources) ?>)</h2></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Type</th><th>Title</th><th>Authority &amp; Dates</th><th>Visibility</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($resources as $r): ?>
        <tr>
          <td><span class="badge badge-muted"><?= Helper::e($r['doc_type']) ?></span></td>
          <td>
            <strong><?= Helper::e($r['title']) ?></strong>
            <?php if (!empty($r['reference_no'])): ?>
              <br><small style="color:#6b7280;"><?= Helper::e($r['reference_no']) ?></small>
            <?php endif; ?>
          </td>
          <td>
            <?= Helper::e($r['authority']) ?>
            <?php if (!empty($r['issue_date']) || !empty($r['expiry_date'])): ?>
              <br><small style="color:#6b7280;">Issue: <?= Helper::e($r['issue_date'] ?: '—') ?> &bull; Expiry: <?= Helper::e($r['expiry_date'] ?: ($r['valid_until'] ?: 'Active')) ?></small>
            <?php endif; ?>
          </td>
          <td>
            <form method="post" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="toggle_public">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <button type="submit" class="badge <?= !empty($r['is_public']) ? 'badge-completed' : 'badge-ongoing' ?>" style="border:0; cursor:pointer;">
                <?= !empty($r['is_public']) ? 'Public' : 'Private (CMS)' ?>
              </button>
            </form>
          </td>
          <td>
            <button type="button" class="toggle-btn <?= $r['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/resources/' . $r['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this resource?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
