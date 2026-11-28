<div class="adm-page-header">
  <div>
    <h1>Company &amp; Branding Settings</h1>
    <p>Manage company details, header/footer logos, favicon, and social media links.</p>
  </div>
</div>

<form method="post" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <div class="adm-card">
    <div class="adm-card-head"><h2>Company Information</h2></div>
    <div class="form-grid">
      <div class="form-group"><label>Company Name *</label><input class="form-control" type="text" name="company_name" value="<?= Helper::e($site['company_name'] ?? '') ?>" required></div>
      <div class="form-group"><label>Founding Year (for auto experience calculation)</label><input class="form-control" type="number" name="founding_year" value="<?= (int) ($site['founding_year'] ?? 2002) ?>"></div>
      <div class="form-group full"><label>Tagline</label><input class="form-control" type="text" name="tagline" value="<?= Helper::e($site['tagline'] ?? '') ?>"></div>
      <div class="form-group"><label>Phone / Call Us Number</label><input class="form-control" type="text" name="phone" value="<?= Helper::e($site['phone'] ?? '') ?>"></div>
      <div class="form-group"><label>Official Email Address</label><input class="form-control" type="email" name="email" value="<?= Helper::e($site['email'] ?? '') ?>"></div>
      <div class="form-group full"><label>Office Address</label><textarea class="form-control" name="office_address" style="min-height:80px;"><?= Helper::e($site['office_address'] ?? '') ?></textarea></div>
      <div class="form-group full"><label>Footer About Text</label><input class="form-control" type="text" name="footer_about" value="<?= Helper::e($site['footer_about'] ?? '') ?>"></div>
      <div class="form-group"><label>Copyright Suffix</label><input class="form-control" type="text" name="copyright_text" value="<?= Helper::e($site['copyright_text'] ?? 'All rights reserved.') ?>"></div>
      <div class="form-group"><label>Developed By Credit</label><input class="form-control" type="text" name="developed_by_text" value="<?= Helper::e($site['developed_by_text'] ?? 'COGNOVA IT') ?>"></div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head"><h2>Branding &amp; Logos</h2></div>
    <div class="form-grid">
      <div class="form-group">
        <label>Site Header Logo (Light Background)</label>
        <input class="form-control" type="file" name="logo" accept="image/*">
        <?php if (!empty($site['logo_path'])): ?>
          <div style="margin-top:10px; padding:12px; border:1px solid var(--adm-border); border-radius:8px; background:#fff; display:inline-block;">
            <img style="height:46px; width:auto; display:block;" src="<?= Helper::e(Helper::asset($site['logo_path'])) ?>" alt="">
          </div>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label>Footer Logo (Dark Background)</label>
        <input class="form-control" type="file" name="footer_logo" accept="image/*">
        <?php if (!empty($site['footer_logo_path'])): ?>
          <div style="margin-top:10px; padding:12px; border-radius:8px; background:#131d24; display:inline-block;">
            <img style="height:46px; width:auto; display:block;" src="<?= Helper::e(Helper::asset($site['footer_logo_path'])) ?>" alt="">
          </div>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label>Browser Favicon</label>
        <input class="form-control" type="file" name="favicon" accept="image/*">
      </div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head"><h2>Social Media Links (Optional)</h2></div>
    <div class="form-grid">
      <div class="form-group"><label>Facebook URL</label><input class="form-control" type="url" name="facebook_url" value="<?= Helper::e($site['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/..."></div>
      <div class="form-group"><label>LinkedIn URL</label><input class="form-control" type="url" name="linkedin_url" value="<?= Helper::e($site['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/company/..."></div>
      <div class="form-group"><label>X (Twitter) URL</label><input class="form-control" type="url" name="twitter_url" value="<?= Helper::e($site['twitter_url'] ?? '') ?>" placeholder="https://x.com/..."></div>
      <div class="form-group"><label>Instagram URL</label><input class="form-control" type="url" name="instagram_url" value="<?= Helper::e($site['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/..."></div>
    </div>
    <button class="btn btn-primary" type="submit">Save Company &amp; Branding Settings</button>
  </div>
</form>
