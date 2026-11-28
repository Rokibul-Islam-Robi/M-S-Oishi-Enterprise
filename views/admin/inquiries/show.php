<div class="adm-card">
  <div class="adm-card-head">
    <h2>Inquiry from <?= Helper::e($item['name']) ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/inquiries') ?>">&larr; Back</a>
  </div>
  <?php if (!empty($item['organization_designation'])): ?>
    <p><strong>Organization / Designation:</strong> <?= Helper::e($item['organization_designation']) ?></p>
  <?php endif; ?>
  <p><strong>Email:</strong> <a href="mailto:<?= Helper::e($item['email']) ?>"><?= Helper::e($item['email']) ?></a></p>
  <p><strong>Phone:</strong> <?= Helper::e($item['phone'] ?: 'N/A') ?></p>
  <p><strong>Inquiry Type:</strong> <span class="badge badge-muted"><?= Helper::e($item['inquiry_type'] ?? 'Project Inquiry') ?></span></p>
  <?php if (!empty($item['project_category_location'])): ?>
    <p><strong>Project Category / Location:</strong> <?= Helper::e($item['project_category_location']) ?></p>
  <?php endif; ?>
  <?php if (!empty($item['estimated_budget'])): ?>
    <p><strong>Estimated Budget:</strong> <?= Helper::e($item['estimated_budget']) ?></p>
  <?php endif; ?>
  <p><strong>Subject:</strong> <?= Helper::e($item['subject']) ?></p>
  <p><strong>Received:</strong> <?= Helper::e($item['created_at']) ?></p>
  <?php if (!empty($item['attachment_path'])): ?>
    <p><strong>Tender / BOQ Attachment:</strong> <a class="btn btn-outline btn-sm" href="<?= Helper::e(Helper::asset($item['attachment_path'])) ?>" target="_blank" rel="noopener">Open / Download Attachment &#8599;</a></p>
  <?php endif; ?>
  <hr style="border:0; border-top:1px solid #e1e4e8; margin:16px 0;">
  <div style="white-space:pre-wrap; line-height:1.65;"><?= Helper::e($item['message']) ?></div>
</div>
