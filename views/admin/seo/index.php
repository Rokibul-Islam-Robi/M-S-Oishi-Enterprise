<div class="adm-card">
  <div class="adm-card-head">
    <h2>Global SEO &amp; Search Engine Settings</h2>
    <div style="display:flex; gap:8px;">
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/sitemap.xml') ?>" target="_blank">Open sitemap.xml</a>
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/robots.txt') ?>" target="_blank">Open robots.txt</a>
    </div>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Site Title Suffix</label>
        <input class="form-control" type="text" name="site_title_suffix" value="<?= Helper::e($seo['site_title_suffix'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Default Meta Title</label>
        <input class="form-control" type="text" name="default_meta_title" value="<?= Helper::e($seo['default_meta_title'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Default Meta Description</label>
        <textarea class="form-control" name="default_meta_description"><?= Helper::e($seo['default_meta_description'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Default Meta Keywords (comma-separated)</label>
        <input class="form-control" type="text" name="default_meta_keywords" value="<?= Helper::e($seo['default_meta_keywords'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Canonical Base URL (leave empty for auto-detect)</label>
        <input class="form-control" type="url" name="canonical_base_url" value="<?= Helper::e($seo['canonical_base_url'] ?? '') ?>" placeholder="https://oishienterprise.com">
      </div>
      <div class="form-group">
        <label>Robots Meta Directive</label>
        <select class="form-control" name="robots_directive">
          <option value="index, follow" <?= ($seo['robots_directive'] ?? '') === 'index, follow' ? 'selected' : '' ?>>index, follow</option>
          <option value="noindex, follow" <?= ($seo['robots_directive'] ?? '') === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
          <option value="noindex, nofollow" <?= ($seo['robots_directive'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
        </select>
      </div>
      <div class="form-group">
        <label>Twitter Card Type</label>
        <select class="form-control" name="twitter_card">
          <option value="summary_large_image" <?= ($seo['twitter_card'] ?? '') === 'summary_large_image' ? 'selected' : '' ?>>summary_large_image</option>
          <option value="summary" <?= ($seo['twitter_card'] ?? '') === 'summary' ? 'selected' : '' ?>>summary</option>
        </select>
      </div>
      <div class="form-group">
        <label>Schema.org Organization Type</label>
        <input class="form-control" type="text" name="schema_org_type" value="<?= Helper::e($seo['schema_org_type'] ?? 'Organization') ?>">
      </div>
      <div class="form-group">
        <label>Google Site Verification Code</label>
        <input class="form-control" type="text" name="google_verification" value="<?= Helper::e($seo['google_verification'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Google Analytics Measurement ID (G-XXXX)</label>
        <input class="form-control" type="text" name="google_analytics_id" value="<?= Helper::e($seo['google_analytics_id'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Default Open Graph Share Image</label>
        <input class="form-control" type="file" name="og_image" accept="image/*">
        <?php if (!empty($seo['og_image'])): ?>
          <img class="thumb" style="margin-top:8px; width:140px; height:80px;" src="<?= Helper::e(Helper::asset($seo['og_image'])) ?>" alt="">
        <?php endif; ?>
      </div>
      <div class="form-group full">
        <label>robots.txt Content (Sitemap URL is appended automatically)</label>
        <textarea class="form-control" name="robots_txt_content" style="font-family:monospace;"><?= Helper::e($seo['robots_txt_content'] ?? '') ?></textarea>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save SEO Settings</button>
  </form>
</div>
