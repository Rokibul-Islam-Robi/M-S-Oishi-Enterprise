<div class="adm-page-header">
  <div>
    <h1>Contact Page Manager</h1>
    <p>Manage the Contact Us banner, corporate office addresses, phone, email, and ContactPage SEO.</p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn-outline" href="<?= Helper::url('/contact') ?>" target="_blank">View Contact Page &nearr;</a>
    <a class="btn btn-primary" href="<?= Helper::url('/admin/inquiries') ?>">View Client Inquiries</a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Contact Page Banner &amp; Corporate Offices</h2>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="contact_details">
    <div class="form-grid">
      <div class="form-group">
        <label>Banner Heading</label>
        <input class="form-control" type="text" name="banner_title" value="<?= Helper::e($corePage['banner_title'] ?? 'Contact Us') ?>">
      </div>
      <div class="form-group">
        <label>Banner Background Image</label>
        <input class="form-control" type="file" name="banner_image" accept="image/*">
        <?php if (!empty($corePage['banner_image'])): ?>
          <img class="thumb" style="margin-top:8px; width:160px; height:84px;" src="<?= Helper::e(Helper::asset($corePage['banner_image'])) ?>" alt="">
        <?php endif; ?>
      </div>
      <div class="form-group full">
        <label>Banner Subtitle</label>
        <textarea class="form-control" name="banner_subtitle" style="min-height:74px;"><?= Helper::e($corePage['banner_subtitle'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Head Office Address</label>
        <textarea class="form-control" name="office_address" style="min-height:74px;"><?= Helper::e($site['office_address'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Registered Office Address</label>
        <textarea class="form-control" name="registered_office" style="min-height:74px;"><?= Helper::e($site['registered_office'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input class="form-control" type="text" name="phone" value="<?= Helper::e($site['phone'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input class="form-control" type="email" name="email" value="<?= Helper::e($site['email'] ?? '') ?>">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save Contact Page Settings</button>
  </form>
</div>

<?php $sectionSeoKey = 'contact'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
