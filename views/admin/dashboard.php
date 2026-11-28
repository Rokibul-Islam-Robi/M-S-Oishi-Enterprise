<div class="adm-page-header">
  <div>
    <h1>Dashboard Overview</h1>
    <p>Welcome back. Here is your live M/S Oishi Enterprise CMS summary.</p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn-primary" href="<?= Helper::url('/admin/projects/create') ?>">+ Add Project</a>
    <a class="btn btn-outline" href="<?= Helper::url('/admin/theme') ?>">Color Palette</a>
  </div>
</div>

<div class="adm-stats">
  <a class="adm-stat-card tone-card-wine" href="<?= Helper::url('/admin/projects') ?>">
    <div><span>Total Projects</span><strong><?= (int) $stats['projects'] ?></strong></div>
    <div class="adm-stat-icon tone-wine"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h20M5 20V8l7-5 7 5v12M9 20v-5h6v5"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-blue" href="<?= Helper::url('/admin/services') ?>">
    <div><span>Services (Scope)</span><strong><?= (int) $stats['services'] ?></strong></div>
    <div class="adm-stat-icon tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-emerald" href="<?= Helper::url('/admin/clients') ?>">
    <div><span>Clients &amp; Partners</span><strong><?= (int) $stats['clients'] ?></strong></div>
    <div class="adm-stat-icon tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-amber" href="<?= Helper::url('/admin/inquiries') ?>">
    <div><span>Unread Inquiries</span><strong><?= (int) $stats['unread_inquiries'] ?></strong></div>
    <div class="adm-stat-icon tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-blue" href="<?= Helper::url('/admin/pages') ?>">
    <div><span>CMS Pages</span><strong><?= (int) $stats['pages'] ?></strong></div>
    <div class="adm-stat-icon tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-wine" href="<?= Helper::url('/admin/sliders') ?>">
    <div><span>Sector Sliders</span><strong><?= (int) $stats['sliders'] ?></strong></div>
    <div class="adm-stat-icon tone-wine"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m10 9 5 3-5 3z"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-emerald" href="<?= Helper::url('/admin/content') ?>">
    <div><span>Capabilities</span><strong><?= (int) $stats['capabilities'] ?></strong></div>
    <div class="adm-stat-icon tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
  </a>
  <a class="adm-stat-card tone-card-amber" href="<?= Helper::url('/admin/menus') ?>">
    <div><span>Dynamic Menus</span><strong><?= (int) $stats['menus'] ?></strong></div>
    <div class="adm-stat-icon tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></div>
  </a>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Quick Content &amp; System Editors</h2>
    <span style="font-size:12.5px; color:var(--adm-muted);">All website sections editable in real time</span>
  </div>
  <div class="adm-quick-grid">
    <a class="adm-quick-card tone-card-wine" href="<?= Helper::url('/admin/content') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-wine"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>Homepage &amp; Hero Video</strong>
      <small>Upload hero MP4 video, edit headline, animated metrics, CEO message, capabilities &amp; objectives.</small>
    </a>
    <a class="adm-quick-card tone-card-amber" href="<?= Helper::url('/admin/theme') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a7 7 0 0 0 0 14 2 2 0 0 1 2 2v1"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>Theme &amp; Color Palette</strong>
      <small>Switch 1-click preset palettes or customize 25 component colors across header, cards &amp; footer.</small>
    </a>
    <a class="adm-quick-card tone-card-blue" href="<?= Helper::url('/admin/pages') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>Pages Content &amp; Banners</strong>
      <small>Edit banner images &amp; SEO for Home, About, Services, Projects, Clients, Contact &amp; custom pages.</small>
    </a>
    <a class="adm-quick-card tone-card-emerald" href="<?= Helper::url('/admin/projects') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h20M5 20V8l7-5 7 5v12"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>Projects Portfolio</strong>
      <small>Manage completed &amp; ongoing works, thumbnails, extensionless slugs &amp; per-project SEO.</small>
    </a>
    <a class="adm-quick-card tone-card-wine" href="<?= Helper::url('/admin/media') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-wine"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>Central Media Library</strong>
      <small>Browse, upload, and copy paths for all images and videos across your website.</small>
    </a>
    <a class="adm-quick-card tone-card-blue" href="<?= Helper::url('/admin/seo') ?>">
      <div class="adm-quick-head">
        <span class="adm-quick-icon tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
        <span class="adm-quick-arrow">&rarr;</span>
      </div>
      <strong>SEO &amp; Sitemap Settings</strong>
      <small>Configure global meta tags, Open Graph, Schema.org, Google Analytics &amp; robots.txt.</small>
    </a>
  </div>
</div>

<div class="adm-dash-split">
  <div class="adm-card">
    <div class="adm-card-head">
      <h2>Latest Projects</h2>
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/projects') ?>">View All</a>
    </div>
    <div class="table-responsive">
      <table style="min-width:460px;">
        <thead>
          <tr><th>Project</th><th>Category</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($latestProjects as $p): ?>
            <tr>
              <td>
                <div style="display:flex; align-items:center; gap:10px;">
                  <?php if (!empty($p['thumbnail_path'])): ?>
                    <img class="thumb" src="<?= Helper::e(Helper::asset($p['thumbnail_path'])) ?>" alt="">
                  <?php endif; ?>
                  <strong><?= Helper::e($p['title']) ?></strong>
                </div>
              </td>
              <td><span class="pill <?= $p['status_type'] === 'completed' ? 'pill-on' : 'pill-amber' ?>"><?= Helper::e(ucfirst($p['status_type'])) ?></span></td>
              <td><span class="pill <?= $p['is_active'] ? 'pill-on' : 'pill-off' ?>"><?= $p['is_active'] ? 'Active' : 'Hidden' ?></span></td>
              <td><a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/projects/edit/' . $p['id']) ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2>Recent Inquiries</h2>
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/inquiries') ?>">View All</a>
    </div>
    <?php if (empty($recentInquiries)): ?>
      <p style="color:var(--adm-muted); margin:0;">No client inquiries received yet.</p>
    <?php else: ?>
      <div style="display:grid; gap:12px;">
        <?php foreach ($recentInquiries as $inq): ?>
          <a href="<?= Helper::url('/admin/inquiries/view/' . $inq['id']) ?>" style="display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 12px; border:1px solid var(--adm-border); border-radius:8px;">
            <div style="min-width:0;">
              <strong style="display:block; font-size:13.5px;"><?= Helper::e($inq['name']) ?></strong>
              <small style="display:block; color:var(--adm-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= Helper::e($inq['subject']) ?></small>
            </div>
            <span class="pill <?= $inq['is_read'] ? 'pill-off' : 'pill-wine' ?>"><?= $inq['is_read'] ? 'Read' : 'New' ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
