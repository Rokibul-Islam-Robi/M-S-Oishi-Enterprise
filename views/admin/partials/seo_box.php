<?php
$seoBox = $seoBox ?? [];
$seoRoute = trim((string) ($seoBox['route_path'] ?? '/'));
$seoBaseDisplay = preg_replace('#^https?://#i', '', rtrim(Helper::baseUrl(), '/'));
$seoFullPreviewUrl = $seoBaseDisplay . ($seoRoute === '/' ? '' : '/' . ltrim($seoRoute, '/'));

$seoTitleVal = (string) ($seoBox['meta_title'] ?? '');
$seoDescVal = (string) ($seoBox['meta_description'] ?? '');
$seoKeywordsVal = (string) ($seoBox['meta_keywords'] ?? '');
$seoOgTitleVal = (string) ($seoBox['og_title'] ?? '');
$seoOgDescVal = (string) ($seoBox['og_description'] ?? '');
$seoOgImageVal = (string) ($seoBox['og_image'] ?? '');
$seoRobotsVal = (string) ($seoBox['robots_directive'] ?? 'index, follow');

$seoPreviewTitle = $seoTitleVal !== '' ? $seoTitleVal : ((string) ($seoBox['fallback_title'] ?? 'M/S Oishi Enterprise | Engineering & Construction'));
$seoPreviewDesc = $seoDescVal !== '' ? $seoDescVal : ((string) ($seoBox['fallback_description'] ?? 'Civil construction, electrical engineering, solar energy, and specialist supply solutions across Bangladesh.'));
$seoKeywordChips = array_values(array_filter(array_map('trim', explode(',', $seoKeywordsVal))));
$seoSchemaLabel = (string) ($seoBox['schema_type'] ?? match (true) {
    $seoRoute === '/' => 'WebSite + SearchAction',
    $seoRoute === '/about' => 'AboutPage',
    $seoRoute === '/gallery' => 'ImageGallery',
    $seoRoute === '/news' => 'Blog + BlogPosting',
    $seoRoute === '/clients' => 'CollectionPage (Clients)',
    $seoRoute === '/contact' => 'ContactPage',
    $seoRoute === '/faq' => 'FAQPage',
    $seoRoute === '/services' => 'CollectionPage (Services)',
    str_starts_with($seoRoute, '/services/') => 'Service',
    $seoRoute === '/projects' => 'CollectionPage (Projects)',
    str_starts_with($seoRoute, '/projects/') => 'CreativeWork (Project)',
    default => 'WebPage',
});
?>
<div class="seo-box" data-seo-box data-fallback-title="<?= Helper::e($seoPreviewTitle) ?>" data-fallback-desc="<?= Helper::e($seoPreviewDesc) ?>">
  <div class="seo-box-head">
    <div class="seo-box-title">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <strong>Search Engine Optimization (SEO) &amp; Social Tags</strong>
    </div>
    <span class="seo-box-meta-tag">META &bull; KEYWORDS &bull; OPEN GRAPH &bull; SCHEMA: <?= Helper::e($seoSchemaLabel) ?></span>
  </div>

  <div class="seo-google-preview">
    <span class="seo-preview-label">LIVE GOOGLE SEARCH PREVIEW</span>
    <div class="seo-preview-url" data-seo-preview-url><?= Helper::e($seoFullPreviewUrl) ?></div>
    <div class="seo-preview-title" data-seo-preview-title><?= Helper::e($seoPreviewTitle) ?></div>
    <div class="seo-preview-desc" data-seo-preview-desc><?= Helper::e($seoPreviewDesc) ?></div>
  </div>

  <div class="form-grid">
    <div class="form-group">
      <div class="seo-label-row">
        <label>SEO Meta Title</label>
        <span class="seo-counter-pill" data-seo-title-count>0 / 60</span>
      </div>
      <input class="form-control" type="text" name="meta_title" data-seo-title-input value="<?= Helper::e($seoTitleVal) ?>" placeholder="<?= Helper::e($seoPreviewTitle) ?>">
    </div>

    <div class="form-group">
      <label>Search Engine Indexing (Robots)</label>
      <select class="form-control" name="robots_directive">
        <option value="index, follow" <?= $seoRobotsVal === 'index, follow' ? 'selected' : '' ?>>index, follow (Recommended — Public Search)</option>
        <option value="noindex, follow" <?= $seoRobotsVal === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow (Hide from Search Results)</option>
        <option value="noindex, nofollow" <?= $seoRobotsVal === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Private / Blocked)</option>
      </select>
    </div>

    <div class="form-group full">
      <div class="seo-label-row">
        <label>SEO Meta Description</label>
        <span class="seo-counter-pill" data-seo-desc-count>0 / 160</span>
      </div>
      <textarea class="form-control" name="meta_description" data-seo-desc-input style="min-height:76px;" placeholder="<?= Helper::e($seoPreviewDesc) ?>"><?= Helper::e($seoDescVal) ?></textarea>
    </div>

    <div class="form-group full">
      <label>SEO Focus Keywords &amp; Tags</label>
      <input type="hidden" name="meta_keywords" data-seo-keywords-hidden value="<?= Helper::e($seoKeywordsVal) ?>">
      <div class="seo-tags-wrap" data-seo-tags-wrap>
        <div class="seo-tags-list" data-seo-tags-list>
          <?php foreach ($seoKeywordChips as $chip): ?>
            <span class="seo-tag-chip" data-tag="<?= Helper::e($chip) ?>">
              <span><?= Helper::e($chip) ?></span>
              <button type="button" class="seo-tag-remove" aria-label="Remove keyword">&times;</button>
            </span>
          <?php endforeach; ?>
        </div>
        <input class="seo-tag-input" type="text" data-seo-tag-input placeholder="Type keyword &amp; press Enter or comma...">
        <button type="button" class="btn btn-outline btn-sm" data-seo-tag-add>+ Add Tag</button>
      </div>
      <small class="seo-help-note">Press <strong>Enter</strong> or <strong>Comma (,)</strong> after each keyword to add it as an SEO tag.</small>
    </div>

    <div class="form-group">
      <label>Social Share Title (Open Graph — Optional)</label>
      <input class="form-control" type="text" name="og_title" value="<?= Helper::e($seoOgTitleVal) ?>" placeholder="Defaults to SEO Meta Title">
    </div>

    <div class="form-group">
      <label>Social Share Description (Open Graph — Optional)</label>
      <input class="form-control" type="text" name="og_description" value="<?= Helper::e($seoOgDescVal) ?>" placeholder="Defaults to SEO Meta Description">
    </div>

    <div class="form-group full">
      <label>Social Share Preview Image (OG Image)</label>
      <div class="seo-og-grid">
        <div class="seo-og-thumb" data-seo-og-thumb>
          <?php if ($seoOgImageVal !== ''): ?>
            <img src="<?= Helper::e(Helper::asset($seoOgImageVal)) ?>" alt="OG Preview">
          <?php else: ?>
            <span>NO IMAGE</span>
          <?php endif; ?>
        </div>
        <div class="seo-og-inputs">
          <input class="form-control" type="file" name="og_image" accept="image/*" data-seo-og-file>
          <input class="form-control" type="text" name="og_image_path" value="<?= Helper::e($seoOgImageVal) ?>" placeholder="e.g. assets/images/building-restored.jpg or uploads/seo/...">
          <small class="seo-help-note">Recommended 1200&times;630px JPG/PNG for Facebook, WhatsApp &amp; LinkedIn previews.</small>
        </div>
      </div>
    </div>
  </div>
</div>
