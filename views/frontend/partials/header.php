<?php
$rawLogoPath = trim((string) ($site['logo_path'] ?? ''));
$useCustomRasterLogo = $rawLogoPath !== '' && $rawLogoPath !== 'assets/images/logo.png';
$logoPath = $useCustomRasterLogo ? Helper::asset($rawLogoPath) : '';
$companyName = $site['company_name'] ?? 'M/S Oishi Enterprise';
$tagline = $site['tagline'] ?? '(1st Class Govt. Contractor, All Kinds of Imports & Local Purchase Supplier)';
?>
<header id="home">
  <div class="wrap header">
    <a class="identity" href="<?= Helper::url('/') ?>" aria-label="<?= Helper::e($companyName) ?>">
      <?php if ($useCustomRasterLogo): ?>
        <img src="<?= Helper::e($logoPath) ?>" alt="<?= Helper::e($companyName) ?>">
      <?php else: ?>
        <span class="brand-lockup">
          <svg class="brand-triangle" viewBox="0 0 120 112" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <polygon points="56,4 8,100 18,100 10,108 112,108 69,20 65,28 56,4" fill="var(--wine)" />
            <text x="27" y="76" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="700" font-size="42">O</text>
            <text x="58" y="92" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="700" font-size="38">E</text>
            <text x="60" y="104.5" text-anchor="middle" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="600" font-size="8.2" letter-spacing="0.4">OISHI ENTERPRISE</text>
          </svg>
          <span class="brand-text">
            <strong class="brand-name"><?= Helper::e($companyName) ?></strong>
            <small class="brand-sub"><?= Helper::e($tagline) ?></small>
          </span>
        </span>
      <?php endif; ?>
    </a>
    <button id="toggle" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" aria-label="Primary Navigation">
      <?php foreach ($headerMenus as $menu): ?>
        <?php
          $classes = [];
          if (!empty($menu['is_button'])) {
              $classes[] = 'button small';
          } elseif (Helper::isActiveMenu($menu['url'])) {
              $classes[] = 'active';
          }
          $classAttr = $classes ? ' class="' . implode(' ', $classes) . '"' : '';
          $isDownload = str_contains($menu['url'], 'download') || stripos($menu['label'], 'download') !== false;
          $targetAttr = (!$isDownload && ($menu['target'] ?? '_self') === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : '';
          $downloadAttr = $isDownload ? ' download="M-S-Oishi-Enterprise-Company-Profile.pdf"' : '';
        ?>
        <a href="<?= Helper::e(Helper::url($menu['url'])) ?>"<?= $classAttr ?><?= $targetAttr ?><?= $downloadAttr ?>><?= Helper::e($menu['label']) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
