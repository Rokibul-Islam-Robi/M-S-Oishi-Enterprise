<div class="adm-page-header">
  <div>
    <h1>Client Inquiries &amp; Leads</h1>
    <p>Review and manage project inquiries submitted through the contact page.</p>
  </div>
</div>

<div class="adm-card">
  <div class="adm-filter-bar">
    <select class="form-control" data-table-filter>
      <option value="all">All Statuses</option>
      <option value="new">New (Unread)</option>
      <option value="read">Read</option>
    </select>
    <input class="form-control" type="search" placeholder="Search name, email, subject..." data-table-search>
  </div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Client</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($inquiries)): ?>
          <tr><td colspan="6">No inquiries received yet.</td></tr>
        <?php else: ?>
          <?php foreach ($inquiries as $inq): ?>
            <tr data-filter-row data-category="<?= $inq['is_read'] ? 'read' : 'new' ?>">
              <td><strong><?= Helper::e($inq['name']) ?></strong></td>
              <td><?= Helper::e($inq['email']) ?></td>
              <td><?= Helper::e($inq['subject']) ?></td>
              <td><span class="pill <?= $inq['is_read'] ? 'pill-off' : 'pill-wine' ?>"><?= $inq['is_read'] ? 'Read' : 'New' ?></span></td>
              <td><?= Helper::e(date('M d, Y H:i', strtotime($inq['created_at']))) ?></td>
              <td style="display:flex; gap:6px;">
                <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/inquiries/view/' . $inq['id']) ?>">View</a>
                <form method="post" action="<?= Helper::url('/admin/inquiries/delete/' . $inq['id']) ?>" data-confirm="Delete inquiry?">
                  <?= Csrf::field() ?>
                  <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $sectionSeoKey = 'contact'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
