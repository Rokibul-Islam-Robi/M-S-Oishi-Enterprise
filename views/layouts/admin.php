<?php
$current = Helper::currentRoute();
$unread = Inquiry::unreadCount();
$adminUser = Auth::user();
$adminName = $adminUser['name'] ?? 'Administrator';
$adminInitial = strtoupper(substr($adminName, 0, 1));
$success = Helper::flash('success');
$error = Helper::flash('error');

$icons = [
    'dashboard' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>',
    'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'sliders' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m10 9 5 3-5 3z"/></svg>',
    'projects' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h20M5 20V8l7-5 7 5v12M9 20v-5h6v5"/></svg>',
    'services' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>',
    'clients' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'pages' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
    'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
    'menus' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
    'theme' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
    'seo' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
    'inquiries' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    'profile' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
];

$navItem = static function (string $path, string $label, string $iconKey, ?int $badge = null) use ($current, $icons): string {
    $active = ($path === '/admin' ? $current === '/admin' : str_starts_with($current, $path)) ? 'active' : '';
    $badgeHtml = ($badge !== null && $badge > 0) ? '<span class="adm-badge">' . $badge . '</span>' : '';
    $icon = $icons[$iconKey] ?? '';
    return '<a href="' . Helper::e(Helper::url($path)) . '" class="' . $active . '"><span class="adm-nav-link">' . $icon . '<span>' . Helper::e($label) . '</span></span>' . $badgeHtml . '</a>';
};
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Helper::e($pageTitle ?? 'Dashboard') ?> | Oishi Enterprise CMS</title>
  <link rel="icon" type="image/svg+xml" href="<?= Helper::e(Helper::asset('assets/images/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helper::asset('assets/css/admin.css') ?>">
</head>
<body>
<div class="adm-shell">
  <div id="adm-backdrop" class="adm-backdrop"></div>
  <aside id="adm-sidebar" class="adm-sidebar" aria-label="Admin Navigation">
    <a class="adm-brand" href="<?= Helper::url('/admin') ?>" aria-label="M/S Oishi Enterprise CMS Home">
      <span class="adm-brand-logo-wrap">
        <img src="<?= Helper::e(Helper::asset('assets/images/logo-full.png')) ?>" alt="M/S Oishi Enterprise">
      </span>
    </a>

    <nav class="adm-nav">
      <div class="adm-nav-label">Overview &amp; Analytics</div>
      <?= $navItem('/admin', 'Dashboard', 'dashboard') ?>

      <div class="adm-nav-label">Content &amp; Portfolio</div>
      <?= $navItem('/admin/content', 'Homepage & Video', 'home') ?>
      <?= $navItem('/admin/about', 'About Us Manager', 'profile') ?>
      <?= $navItem('/admin/sliders', 'Hero Sector Sliders', 'sliders') ?>
      <?= $navItem('/admin/projects', 'Projects Portfolio', 'projects') ?>
      <?= $navItem('/admin/services', 'Services (Scope)', 'services') ?>
      <?= $navItem('/admin/equipment', 'Equipment & Fleet', 'sliders') ?>
      <?= $navItem('/admin/news', 'News & Updates', 'media') ?>
      <?= $navItem('/admin/faqs', 'FAQ Manager', 'pages') ?>
      <?= $navItem('/admin/clients', 'Clients & Partners', 'clients') ?>
      <?= $navItem('/admin/contact', 'Contact Page', 'inquiries') ?>

      <div class="adm-nav-label">Pages &amp; Media</div>
      <?= $navItem('/admin/pages', 'Pages Content Manager', 'pages') ?>
      <?= $navItem('/admin/media', 'Media Library', 'media') ?>
      <?= $navItem('/admin/menus', 'Dynamic Menus', 'menus') ?>

      <div class="adm-nav-label">Appearance &amp; SEO</div>
      <?= $navItem('/admin/theme', 'Theme & Color Palette', 'theme') ?>
      <?= $navItem('/admin/seo', 'Global SEO Settings', 'seo') ?>
      <?= $navItem('/admin/seo-schemas', 'SEO Schema Management', 'seo') ?>

      <div class="adm-nav-label">System &amp; Leads</div>
      <?= $navItem('/admin/inquiries', 'Client Inquiries', 'inquiries', $unread) ?>
      <?= $navItem('/admin/settings', 'Company & Branding', 'settings') ?>
      <?= $navItem('/admin/profile', 'Admin Profile', 'profile') ?>
    </nav>

    <div class="adm-sidebar-footer">
      <div class="adm-dev-pill">
        SYSTEM ARCHITECTURE
        <strong>Developed by <a href="https://cognovait.com/" target="_blank" rel="noopener noreferrer" style="color:inherit; text-decoration:none;">COGNOVA IT</a></strong>
      </div>
      <div class="adm-user-box">
        <div class="adm-user-meta">
          <div class="adm-avatar"><?= Helper::e($adminInitial) ?></div>
          <div>
            <strong><?= Helper::e($adminName) ?></strong>
            <small>Super Admin</small>
          </div>
        </div>
        <form method="post" action="<?= Helper::url('/admin/logout') ?>" style="margin:0;">
          <?= Csrf::field() ?>
          <button class="adm-logout-icon" type="submit" title="Logout" aria-label="Logout">&#x21AA;</button>
        </form>
      </div>
    </div>
  </aside>

  <div class="adm-main">
    <header class="adm-topbar">
      <div class="adm-topbar-left">
        <button id="adm-burger" class="adm-burger" type="button" aria-expanded="false" aria-controls="adm-sidebar">&#9776;</button>
        <div class="adm-breadcrumb">
          <span>Portal</span> &rsaquo; <strong><?= Helper::e($pageTitle ?? 'Dashboard') ?></strong>
        </div>
      </div>
      <div class="adm-topbar-actions">
        <a class="btn btn-primary btn-sm" href="<?= Helper::url('/') ?>" target="_blank">Live Website &nearr;</a>
        <a class="btn btn-gold btn-sm" href="<?= Helper::url('/admin/backup') ?>">Backup Database</a>
      </div>
    </header>

    <main class="adm-content">
      <?php if ($success): ?>
        <div class="alert alert-success"><?= Helper::e($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error"><?= Helper::e($error) ?></div>
      <?php endif; ?>
      <?= $content ?>
    </main>

    <footer class="adm-footer">
      <span>&copy; <?= date('Y') ?> <strong>M/S Oishi Enterprise</strong>. Corporate Management System.</span>
      <span>Developed by <a href="https://cognovait.com/" target="_blank" rel="noopener noreferrer" style="color:inherit; text-decoration:none;"><strong>COGNOVA IT</strong></a></span>
    </footer>
  </div>
</div>
<script src="<?= Helper::asset('assets/js/admin.js') ?>"></script>
</body>
</html>
