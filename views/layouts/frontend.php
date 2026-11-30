<?php
$companyName = $site['company_name'] ?? 'M/S Oishi Enterprise';
$favicon = !empty($site['favicon_path']) ? Helper::asset($site['favicon_path']) : Helper::asset('assets/images/favicon.svg');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="<?= Helper::e($theme['theme_meta_color'] ?? '#770f29') ?>">
  <title><?= Helper::e($seo['title'] ?? $companyName) ?></title>
  <?php if (!empty($seo['description'])): ?>
    <meta name="description" content="<?= Helper::e($seo['description']) ?>">
  <?php endif; ?>
  <?php if (!empty($seo['keywords'])): ?>
    <meta name="keywords" content="<?= Helper::e($seo['keywords']) ?>">
  <?php endif; ?>
  <meta name="robots" content="<?= Helper::e($seo['robots'] ?? 'index, follow') ?>">
  <link rel="canonical" href="<?= Helper::e($seo['canonical'] ?? Helper::baseUrl()) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= Helper::e($favicon) ?>">
  <link rel="apple-touch-icon" href="<?= Helper::e(Helper::asset('assets/images/logo-mark.png')) ?>">

  <!-- Open Graph / Social -->
  <meta property="og:title" content="<?= Helper::e($seo['og_title'] ?? ($seo['title'] ?? $companyName)) ?>">
  <meta property="og:description" content="<?= Helper::e($seo['og_description'] ?? ($seo['description'] ?? '')) ?>">
  <meta property="og:type" content="<?= Helper::e($seo['og_type'] ?? 'website') ?>">
  <meta property="og:url" content="<?= Helper::e($seo['canonical'] ?? Helper::baseUrl()) ?>">
  <?php if (!empty($seo['og_image'])): ?>
    <meta property="og:image" content="<?= Helper::e($seo['og_image']) ?>">
  <?php endif; ?>
  <meta name="twitter:card" content="<?= Helper::e($seo['twitter_card'] ?? 'summary_large_image') ?>">
  <meta name="twitter:title" content="<?= Helper::e($seo['og_title'] ?? ($seo['title'] ?? $companyName)) ?>">
  <meta name="twitter:description" content="<?= Helper::e($seo['og_description'] ?? ($seo['description'] ?? '')) ?>">
  <?php if (!empty($seo['og_image'])): ?>
    <meta name="twitter:image" content="<?= Helper::e($seo['og_image']) ?>">
  <?php endif; ?>

  <?php if (!empty($seo['google_verification'])): ?>
    <meta name="google-site-verification" content="<?= Helper::e($seo['google_verification']) ?>">
  <?php endif; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,400&family=Merriweather:wght@400;700&family=Montserrat:wght@700&family=Poppins:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helper::asset('assets/css/style.css') ?>">

  <!-- Dynamic Theme Colors from Backend -->
  <style>
    :root {
      --wine: <?= Helper::e($theme['primary_color'] ?? '#82132d') ?>;
      --wine-hover: <?= Helper::e($theme['primary_hover'] ?? '#680e24') ?>;
      --wine-dark: <?= Helper::e($theme['primary_dark'] ?? '#690f23') ?>;
      --accent: <?= Helper::e($theme['accent_color'] ?? '#db912d') ?>;
      --header-bg: <?= Helper::e($theme['header_bg_color'] ?? '#ffffff') ?>;
      --nav-text: <?= Helper::e($theme['nav_text_color'] ?? '#181f24') ?>;
      --nav-active: <?= Helper::e($theme['nav_active_color'] ?? '#82132d') ?>;
      --hero-bg: <?= Helper::e($theme['hero_bg_color'] ?? '#122027') ?>;
      --hero-text: <?= Helper::e($theme['hero_text_color'] ?? '#ffffff') ?>;
      --stats-bg: <?= Helper::e($theme['stats_bg_color'] ?? '#18272e') ?>;
      --body-bg: <?= Helper::e($theme['body_bg_color'] ?? '#ffffff') ?>;
      --paper: <?= Helper::e($theme['paper_bg_color'] ?? '#f6f5f2') ?>;
      --card-bg: <?= Helper::e($theme['card_bg_color'] ?? '#ffffff') ?>;
      --line: <?= Helper::e($theme['line_color'] ?? '#dcdcd8') ?>;
      --dark: <?= Helper::e($theme['dark_color'] ?? '#181f24') ?>;
      --muted: <?= Helper::e($theme['muted_text_color'] ?? '#556067') ?>;
      --obj-hover-1: <?= Helper::e($theme['objectives_hover_start'] ?? '#fff3f5') ?>;
      --obj-hover-2: <?= Helper::e($theme['objectives_hover_end'] ?? '#fef5e7') ?>;
      --scope-hover-1: <?= Helper::e($theme['scope_hover_start'] ?? '#82132d') ?>;
      --scope-hover-2: <?= Helper::e($theme['scope_hover_end'] ?? '#3d0614') ?>;
      --cta-1: <?= Helper::e($theme['cta_gradient_start'] ?? '#82132d') ?>;
      --cta-2: <?= Helper::e($theme['cta_gradient_end'] ?? '#590e21') ?>;
      --footer-bg: <?= Helper::e($theme['footer_bg_color'] ?? '#131d24') ?>;
      --footer-text: <?= Helper::e($theme['footer_text_color'] ?? '#9fb0bc') ?>;
    }
  </style>
  <script>
    window.applyOishiTheme = function(hex, accent) {
      if (!/^#[0-9a-fA-F]{6}$/.test(hex)) return;
      var toRgb = function(h) { return [parseInt(h.slice(1,3),16), parseInt(h.slice(3,5),16), parseInt(h.slice(5,7),16)]; };
      var toHex = function(r,g,b) {
        return '#' + [r,g,b].map(function(v){ return Math.max(0,Math.min(255,Math.round(v))).toString(16).padStart(2,'0'); }).join('');
      };
      var shade = function(h, f) { var c = toRgb(h), m = Math.max(0, 1 + f); return toHex(c[0]*m, c[1]*m, c[2]*m); };
      var tint = function(h, a) { var c = toRgb(h); return toHex(c[0]+(255-c[0])*a, c[1]+(255-c[1])*a, c[2]+(255-c[2])*a); };
      var r = document.documentElement.style;
      var d1 = shade(hex, -0.20), d2 = shade(hex, -0.34), deep = shade(hex, -0.58), stats = shade(hex, -0.50);
      var t1 = tint(hex, 0.92), acc = /^#[0-9a-fA-F]{6}$/.test(accent || '') ? accent : '#db912d';
      var t2 = tint(acc, 0.88);
      r.setProperty('--wine', hex);
      r.setProperty('--wine-hover', d1);
      r.setProperty('--wine-dark', d2);
      r.setProperty('--nav-active', hex);
      r.setProperty('--obj-hover-1', t1);
      r.setProperty('--obj-hover-2', t2);
      r.setProperty('--scope-hover-1', hex);
      r.setProperty('--scope-hover-2', d2);
      r.setProperty('--cta-1', hex);
      r.setProperty('--cta-2', d2);
      r.setProperty('--hero-bg', deep);
      r.setProperty('--stats-bg', stats);
      r.setProperty('--footer-bg', deep);
      if (accent && /^#[0-9a-fA-F]{6}$/.test(accent)) r.setProperty('--accent', accent);
      var meta = document.querySelector('meta[name="theme-color"]');
      if (meta) meta.setAttribute('content', hex);
    };
    try {
      var savedHex = localStorage.getItem('oishi_theme_hex');
      var savedAcc = localStorage.getItem('oishi_theme_accent');
      if (savedHex) window.applyOishiTheme(savedHex, savedAcc);
    } catch (e) {}
  </script>

  <!-- Structured Data (JSON-LD) -->
  <?php
    $curRoute = Helper::currentRoute();
    $pageKey = 'home';
    if ($curRoute === '/about') {
        $pageKey = 'about';
    } elseif ($curRoute === '/services') {
        $pageKey = 'services';
    } elseif (str_starts_with($curRoute, '/services/')) {
        $pageKey = 'service:' . substr($curRoute, 10);
    } elseif ($curRoute === '/projects') {
        $pageKey = 'projects';
    } elseif (str_starts_with($curRoute, '/projects/')) {
        $pageKey = 'project:' . substr($curRoute, 10);
    } elseif ($curRoute === '/contact') {
        $pageKey = 'contact';
    } elseif ($curRoute === '/faq') {
        $pageKey = 'faq';
    } elseif ($curRoute === '/gallery') {
        $pageKey = 'gallery';
    } elseif ($curRoute === '/news') {
        $pageKey = 'news';
    } elseif ($curRoute === '/clients') {
        $pageKey = 'clients';
    } elseif ($curRoute !== '/') {
        $pageKey = 'page:' . ltrim($curRoute, '/');
    }

    try {
        $dynamicSchemas = PageSchema::activeForPage($pageKey);
    } catch (\Throwable $e) {
        $dynamicSchemas = [];
    }
  ?>
  <?php if (!empty($dynamicSchemas)): ?>
    <?php foreach ($dynamicSchemas as $ds): ?>
      <script type="application/ld+json">
      <?= $ds['structured_data'] ?>
      </script>
    <?php endforeach; ?>
  <?php else: ?>
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => $seo['schema_org_type'] ?: 'Organization',
        'name' => $companyName,
        'url' => Helper::baseUrl(),
        'telephone' => $site['phone'] ?? '',
        'email' => $site['email'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => str_replace("\n", ', ', $site['office_address'] ?? ''),
            'addressCountry' => 'BD',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
  <?php endif; ?>

  <?php if (!empty($seo['schema_json'])): ?>
    <script type="application/ld+json">
    <?= json_encode($seo['schema_json'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
  <?php endif; ?>

  <?php if (!empty($seo['google_analytics_id'])): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= Helper::e($seo['google_analytics_id']) ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', <?= json_encode($seo['google_analytics_id']) ?>);
    </script>
  <?php endif; ?>
</head>
<body>
<a href="#main" class="skip">Skip to content</a>
<?php require __DIR__ . '/../frontend/partials/header.php'; ?>
<main id="main">
  <?= $content ?>
</main>
<?php require __DIR__ . '/../frontend/partials/footer.php'; ?>
<?php if (($site['show_palette_widget'] ?? '1') === '1'): ?>
  <?php $livePalettes = ThemePalette::all(true); $defaultHex = $theme['primary_color'] ?? '#82132d'; ?>
  <div class="palette-dock" id="palette-dock" data-default-hex="<?= Helper::e($defaultHex) ?>">
    <button type="button" class="palette-toggle" id="palette-toggle" aria-label="Open Theme Color Palette" aria-expanded="false">
      <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/>
        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/>
        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/>
        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/>
        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>
      </svg>
    </button>
    <div class="palette-popover" id="palette-popover" hidden role="dialog" aria-label="Theme Color Switcher">
      <div class="palette-head">
        <span class="palette-badge">THEME COLOR</span>
        <button type="button" class="palette-reset" id="palette-reset" title="Reset to Default">Reset</button>
      </div>
      <div class="palette-swatches">
        <?php foreach ($livePalettes as $pal): ?>
          <button type="button"
                  class="palette-swatch"
                  data-hex="<?= Helper::e($pal['primary_color']) ?>"
                  data-accent="<?= Helper::e($pal['accent_color'] ?? '#db912d') ?>"
                  title="<?= Helper::e($pal['name']) ?>"
                  style="background:<?= Helper::e($pal['primary_color']) ?>"></button>
        <?php endforeach; ?>
      </div>
      <div class="palette-custom-row">
        <label for="palette-custom-input">CUSTOM COLOR</label>
        <div class="palette-custom-box">
          <input type="color" id="palette-custom-input" value="<?= Helper::e($defaultHex) ?>" aria-label="Pick custom theme color">
        </div>
      </div>
      <div class="palette-section-box" id="palette-section-box" hidden>
        <div class="palette-section-head">
          <label for="palette-section-select">SECTION COLOR</label>
          <button type="button" class="palette-reset" id="palette-section-reset" title="Reset selected section">Default</button>
        </div>
        <div class="palette-section-controls">
          <select id="palette-section-select" class="palette-section-select" aria-label="Select page section"></select>
          <div class="palette-custom-box">
            <input type="color" id="palette-section-input" value="#ffffff" aria-label="Pick section background color">
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    window.__SECTION_LABELS__ = <?= json_encode(
        array_reduce(
            array_keys(PageSectionColor::catalog()),
            static function (array $carry, string $pKey): array {
                $cat = PageSectionColor::catalog()[$pKey];
                foreach ($cat['sections'] as $sKey => $meta) {
                    $carry[$pKey . '.' . $sKey] = [
                        'label' => $meta['label'],
                        'default' => $meta['default'],
                    ];
                }
                return $carry;
            },
            []
        ),
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    ) ?>;
  </script>
<?php endif; ?>

<?php
$rawSitePhone = !empty($site['phone']) ? $site['phone'] : '+880 1712-942593';
$primaryTel = '+8801712942593';
if (preg_match('/(\+?880\s?1[3-9]\d{2}-?\d{6}|01[3-9]\d{8})/', $rawSitePhone, $pm)) {
    $cleaned = preg_replace('/[^0-9+]/', '', $pm[1]);
    if (str_starts_with($cleaned, '01')) {
        $primaryTel = '+88' . $cleaned;
    } else {
        $primaryTel = $cleaned;
    }
}
?>
<!-- Global Floating Direct Call Button -->
<aside class="floating-call-widget" id="floatingCallWidget" aria-label="Direct Phone Call Support">
  <a href="tel:<?= Helper::e($primaryTel) ?>" class="floating-call-btn" id="floatingCallBtn" title="Call M/S Oishi Enterprise: +880 1712-942593" aria-label="Call M/S Oishi Enterprise (+880 1712-942593)">
    <span class="floating-call-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="23" height="23" fill="currentColor">
        <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
      </svg>
    </span>
    <span class="floating-call-ping" aria-hidden="true"></span>
  </a>
  <div class="floating-call-tooltip" role="tooltip" aria-hidden="true">
    <span class="fct-title">Direct Call Support</span>
    <span class="fct-number">+880 1712-942593</span>
    <span class="fct-sub">Click to Call Now</span>
  </div>
</aside>

<script src="<?= Helper::asset('assets/js/site.js') ?>" defer></script>
</body>
</html>
