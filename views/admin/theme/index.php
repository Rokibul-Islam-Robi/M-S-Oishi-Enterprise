<?php
$groups = [
    'Brand & Core Accents' => [
        ['primary_color', 'Primary Brand Color', '--wine'],
        ['primary_hover', 'Primary Button Hover', '--wine-hover'],
        ['primary_dark', 'Brand Dark Accent', '--wine-dark'],
        ['accent_color', 'Gold / Focus Accent', '--accent'],
        ['theme_meta_color', 'Mobile Browser Bar', ''],
    ],
    'Header & Navigation' => [
        ['header_bg_color', 'Header Background', '--header-bg'],
        ['nav_text_color', 'Nav Link Text', '--nav-text'],
        ['nav_active_color', 'Nav Active / Hover', '--nav-active'],
    ],
    'Hero & Metrics Bar' => [
        ['hero_bg_color', 'Hero / Banner Fallback', '--hero-bg'],
        ['hero_text_color', 'Hero Text Color', '--hero-text'],
        ['stats_bg_color', 'Metrics Bar Background', '--stats-bg'],
    ],
    'Sections, Cards & Typography' => [
        ['body_bg_color', 'Main Page Background', '--body-bg'],
        ['paper_bg_color', 'Alternating Section Shade', '--paper'],
        ['card_bg_color', 'Card Surface Color', '--card-bg'],
        ['line_color', 'Borders & Dividers', '--line'],
        ['dark_color', 'Primary Heading & Text', '--dark'],
        ['muted_text_color', 'Muted / Caption Text', '--muted'],
    ],
    'Interactive Card Hover Gradients' => [
        ['objectives_hover_start', 'Objectives Hover Start (Light)', '--obj-hover-1'],
        ['objectives_hover_end', 'Objectives Hover End (Light)', '--obj-hover-2'],
        ['scope_hover_start', 'Scope Card Hover Start', '--scope-hover-1'],
        ['scope_hover_end', 'Scope Card Hover End', '--scope-hover-2'],
    ],
    'Footer & Floating CTA' => [
        ['cta_gradient_start', 'Floating CTA Start', '--cta-1'],
        ['cta_gradient_end', 'Floating CTA End', '--cta-2'],
        ['footer_bg_color', 'Footer Background', '--footer-bg'],
        ['footer_text_color', 'Footer Text & Links', '--footer-text'],
    ],
];
$activePreset = $theme['active_preset'] ?? 'oishi-classic';
?>
<div class="adm-page-header">
  <div>
    <h1>Theme &amp; Component Color Palette</h1>
    <p>Choose a 1-click corporate preset or customize every component color across the live website.</p>
  </div>
  <form method="post" data-confirm="Reset all 25 colors back to Oishi Classic Wine defaults?">
    <?= Csrf::field() ?>
    <input type="hidden" name="reset_defaults" value="1">
    <button class="btn btn-outline" type="submit">Reset to Default Palette</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Frontend Floating Color Palette Swatches</h2>
    <form method="post" style="margin:0;">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="toggle_widget">
      <button type="submit" class="btn btn-outline btn-sm">
        Widget: <?= !empty($showWidget) ? 'Visible on Site' : 'Hidden' ?>
      </button>
    </form>
  </div>
  <p style="margin:0 0 16px; color:#556067; font-size:14px;">Add new colors here to make them immediately available in the website's floating right-edge <strong>THEME COLOR</strong> palette switcher, or click <strong>Set Default</strong> to apply any color site-wide.</p>

  <form method="post" style="margin-bottom:22px;">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="palette_add">
    <div class="form-grid">
      <div class="form-group"><label>Color Name *</label><input class="form-control" type="text" name="palette_name" placeholder="e.g. Teal Ocean" required></div>
      <div class="form-group"><label>Primary Color *</label><input class="form-control" type="color" name="palette_primary" value="#0f766e" style="height:42px; padding:4px;"></div>
      <div class="form-group"><label>Accent Color</label><input class="form-control" type="color" name="palette_accent" value="#f59e0b" style="height:42px; padding:4px;"></div>
      <div class="form-group"><label>Sort Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
    </div>
    <button class="btn btn-primary" type="submit">+ Add Color to Palette</button>
  </form>

  <div class="table-responsive">
    <table>
      <thead><tr><th>Swatch</th><th>Name</th><th>Hex</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($palettes as $pal): ?>
        <tr>
          <td><span style="display:inline-block; width:26px; height:26px; border-radius:50%; background:<?= Helper::e($pal['primary_color']) ?>; border:2px solid #fff; box-shadow:0 0 0 1px #cbd5e1;"></span></td>
          <td><strong><?= Helper::e($pal['name']) ?></strong></td>
          <td><code><?= Helper::e($pal['primary_color']) ?></code></td>
          <td>
            <button type="button" class="toggle-btn <?= $pal['is_active'] ? 'on' : '' ?>" data-toggle-url="<?= Helper::url('/admin/toggle/theme_palettes/' . $pal['id']) ?>" data-csrf="<?= Helper::e(Csrf::token()) ?>" aria-label="Toggle active"></button>
          </td>
          <td style="display:flex; gap:6px;">
            <form method="post" style="margin:0;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="palette_apply">
              <input type="hidden" name="palette_id" value="<?= (int) $pal['id'] ?>">
              <button class="btn btn-outline btn-sm" type="submit">Set Default</button>
            </form>
            <form method="post" onsubmit="return confirm('Remove this color swatch?');" style="margin:0;">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="palette_delete">
              <input type="hidden" name="palette_id" value="<?= (int) $pal['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>1-Click Corporate Color Palettes</h2>
    <span class="pill pill-wine">Active: <?= Helper::e($activePreset) ?></span>
  </div>
  <div class="preset-grid">
    <?php foreach ($presets as $key => $preset): ?>
      <?php $c = $preset['colors']; ?>
      <form method="post" style="margin:0;">
        <?= Csrf::field() ?>
        <input type="hidden" name="apply_preset" value="<?= Helper::e($key) ?>">
        <button type="submit" class="preset-card <?= $activePreset === $key ? 'active' : '' ?>">
          <div class="preset-swatches">
            <span style="background:<?= Helper::e($c['primary_color']) ?>"></span>
            <span style="background:<?= Helper::e($c['hero_bg_color']) ?>"></span>
            <span style="background:<?= Helper::e($c['accent_color']) ?>"></span>
            <span style="background:<?= Helper::e($c['paper_bg_color']) ?>"></span>
          </div>
          <strong><?= Helper::e($preset['label']) ?></strong>
          <small><?= Helper::e($preset['description']) ?></small>
        </button>
      </form>
    <?php endforeach; ?>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Granular Component Color Customizer</h2>
  </div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="active_preset" value="custom">

    <?php foreach ($groups as $groupName => $fields): ?>
      <div class="color-section-title"><?= Helper::e($groupName) ?></div>
      <div class="color-grid">
        <?php foreach ($fields as [$key, $label, $cssVar]): ?>
          <?php $val = $theme[$key] ?? ($defaults[$key] ?? '#82132d'); ?>
          <div class="color-item">
            <label for="c_<?= $key ?>"><?= Helper::e($label) ?></label>
            <div class="color-inputs">
              <input type="color" id="c_<?= $key ?>" name="<?= $key ?>" value="<?= Helper::e($val) ?>" data-color-picker data-css-var="<?= Helper::e($cssVar) ?>">
              <input type="text" class="form-control" value="<?= Helper::e($val) ?>" data-color-hex="<?= $key ?>" maxlength="7">
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div id="theme-preview" class="theme-preview-box">
      <div style="background: var(--header-bg); color: var(--nav-text); padding: 14px 20px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--line);">
        <strong style="color: var(--nav-active);">M/S Oishi Enterprise</strong>
        <span style="font-size:13px;">Home &nbsp; About &nbsp; <span style="color:var(--nav-active); font-weight:700;">Services</span></span>
      </div>
      <div style="background: var(--hero-bg); color: var(--hero-text); padding: 24px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
          <small style="text-transform:uppercase; letter-spacing:.12em; opacity:.85;">Live Component Preview</small>
          <h3 style="margin:4px 0 0;">Building Infrastructure.</h3>
        </div>
        <span style="background: var(--wine); color:#fff; padding:10px 18px; border-radius:4px; font-weight:600;">Explore Projects</span>
      </div>
      <div style="background: var(--paper); padding: 20px; display:grid; grid-template-columns:1fr 1fr; gap:14px;">
        <div style="background: linear-gradient(135deg, var(--obj-hover-1), var(--obj-hover-2)); color: var(--dark); padding: 14px; border-radius:8px; border:1px solid var(--line);">
          <strong style="color: var(--wine);">Objectives Hover Preview</strong>
          <div style="font-size:12.5px; color: var(--muted);">Light 2-color hover surface</div>
        </div>
        <div style="background: linear-gradient(135deg, var(--scope-hover-1), var(--scope-hover-2)); color: #fff; padding: 14px; border-radius:8px;">
          <strong>Scope Card Hover Preview</strong>
          <div style="font-size:12.5px; opacity:.88;">Dark 2-color hover gradient</div>
        </div>
      </div>
      <div style="background: linear-gradient(125deg, var(--cta-1), var(--cta-2)); color: #fff; padding: 14px 20px; font-weight:600; font-size:13.5px;">
        Floating CTA Banner Gradient Preview
      </div>
      <div style="background: var(--footer-bg); color: var(--footer-text); padding: 14px 20px; font-size:13px;">
        Footer Background &amp; Text Preview
      </div>
    </div>

    <div style="margin-top:22px;">
      <button class="btn btn-primary" type="submit">Save &amp; Apply Custom Colors</button>
    </div>
  </form>
</div>

<?php
$sectionCatalog = $sectionCatalog ?? [];
$sectionColors = $sectionColors ?? [];
$firstPageKey = array_key_first($sectionCatalog) ?: 'home';
?>
<div class="adm-card" id="section-colors-card">
  <div class="adm-card-head" style="flex-wrap:wrap; gap:12px;">
    <div>
      <h2 style="margin:0;">Per-Page &amp; Per-Section Background Colors</h2>
      <p style="margin:4px 0 0; color:#556067; font-size:13.5px;">Set an independent background color for any section on any page. Leave unchecked to inherit the active global palette.</p>
    </div>
    <form method="post" data-confirm="Clear all custom per-page section background colors and revert every section to theme defaults?" style="margin:0;">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="reset_all_section_colors">
      <button class="btn btn-outline btn-sm" type="submit">Reset All Section Colors</button>
    </form>
  </div>

  <div class="sec-page-tabs" role="tablist" aria-label="Pages">
    <?php foreach ($sectionCatalog as $pKey => $pMeta): ?>
      <?php $customCount = isset($sectionColors[$pKey]) ? count($sectionColors[$pKey]) : 0; ?>
      <button type="button"
              class="sec-page-tab<?= $pKey === $firstPageKey ? ' active' : '' ?>"
              data-sec-tab="<?= Helper::e($pKey) ?>"
              role="tab"
              aria-selected="<?= $pKey === $firstPageKey ? 'true' : 'false' ?>">
        <span><?= Helper::e($pMeta['label']) ?></span>
        <?php if ($customCount > 0): ?>
          <em class="sec-tab-badge"><?= $customCount ?></em>
        <?php endif; ?>
      </button>
    <?php endforeach; ?>
  </div>

  <form method="post" id="section-colors-form">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="save_section_colors">

    <?php foreach ($sectionCatalog as $pKey => $pMeta): ?>
      <div class="sec-page-panel<?= $pKey === $firstPageKey ? ' active' : '' ?>" data-sec-panel="<?= Helper::e($pKey) ?>">
        <div class="sec-panel-bar">
          <strong><?= Helper::e($pMeta['label']) ?> — <?= count($pMeta['sections']) ?> Sections</strong>
          <button type="button" class="btn btn-outline btn-sm" data-sec-reset-page="<?= Helper::e($pKey) ?>">Reset This Page to Default</button>
        </div>

        <div class="sec-color-grid">
          <?php foreach ($pMeta['sections'] as $sKey => $sMeta): ?>
            <?php
              $savedBg = $sectionColors[$pKey][$sKey] ?? null;
              $isEnabled = $savedBg !== null;
              $displayVal = $savedBg ?: ($sMeta['default'] ?? '#ffffff');
            ?>
            <div class="sec-color-item<?= $isEnabled ? ' is-custom' : '' ?>" data-sec-item>
              <div class="sec-item-top">
                <div>
                  <label class="sec-item-title" for="sec_pick_<?= Helper::e($pKey . '_' . $sKey) ?>"><?= Helper::e($sMeta['label']) ?></label>
                  <small class="sec-item-key"><code><?= Helper::e($pKey . '.' . $sKey) ?></code> · Default: <code><?= Helper::e($sMeta['default']) ?></code></small>
                </div>
                <label class="sec-enable-wrap">
                  <input type="checkbox"
                         name="section_enabled[<?= Helper::e($pKey) ?>][<?= Helper::e($sKey) ?>]"
                         value="1"
                         <?= $isEnabled ? 'checked' : '' ?>
                         data-sec-enable>
                  <span>Custom</span>
                </label>
              </div>
              <div class="sec-item-controls">
                <input type="color"
                       id="sec_pick_<?= Helper::e($pKey . '_' . $sKey) ?>"
                       value="<?= Helper::e($displayVal) ?>"
                       data-sec-picker>
                <input type="text"
                       class="form-control"
                       name="section_bg[<?= Helper::e($pKey) ?>][<?= Helper::e($sKey) ?>]"
                       value="<?= Helper::e($displayVal) ?>"
                       maxlength="7"
                       pattern="^#[0-9a-fA-F]{6}$"
                       data-sec-hex>
                <button type="button"
                        class="btn btn-outline btn-sm"
                        data-sec-default="<?= Helper::e($sMeta['default']) ?>">Default</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div style="margin-top:22px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
      <button class="btn btn-primary" type="submit">Save Page &amp; Section Colors</button>
      <span style="font-size:13px; color:#556067;">Auto-adjusts heading &amp; caption contrast on dark section backgrounds.</span>
    </div>
  </form>
</div>

<style>
  .sec-page-tabs { display:flex; flex-wrap:wrap; gap:8px; margin:14px 0 18px; padding-bottom:14px; border-bottom:1px solid #e2e8f0; }
  .sec-page-tab { display:inline-flex; align-items:center; gap:7px; padding:8px 13px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#1e293b; font-size:13px; font-weight:600; cursor:pointer; transition:.18s ease; }
  .sec-page-tab:hover { border-color:#82132d; color:#82132d; }
  .sec-page-tab.active { background:#82132d; color:#fff; border-color:#82132d; }
  .sec-tab-badge { font-style:normal; font-size:11px; font-weight:700; padding:1px 6px; border-radius:999px; background:rgba(255,255,255,.22); }
  .sec-page-tab:not(.active) .sec-tab-badge { background:#82132d; color:#fff; }
  .sec-page-panel { display:none; }
  .sec-page-panel.active { display:block; }
  .sec-panel-bar { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
  .sec-color-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(290px, 1fr)); gap:14px; }
  .sec-color-item { border:1px solid #e2e8f0; border-radius:10px; padding:14px; background:#fff; transition:border-color .18s ease, box-shadow .18s ease; }
  .sec-color-item.is-custom { border-color:#82132d; box-shadow:0 2px 10px rgba(130,19,45,.08); background:#fffafb; }
  .sec-item-top { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; margin-bottom:10px; }
  .sec-item-title { display:block; font-weight:700; font-size:14px; color:#0f172a; margin-bottom:2px; }
  .sec-item-key { display:block; font-size:11.5px; color:#64748b; }
  .sec-enable-wrap { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:600; color:#334155; cursor:pointer; white-space:nowrap; }
  .sec-item-controls { display:flex; align-items:center; gap:8px; }
  .sec-item-controls input[type="color"] { width:44px; height:38px; padding:2px; border:1px solid #cbd5e1; border-radius:6px; background:#fff; cursor:pointer; flex-shrink:0; }
  .sec-item-controls input[type="text"] { height:38px; font-family:monospace; font-size:13px; }
</style>

<script>
(() => {
  const tabs = document.querySelectorAll('[data-sec-tab]');
  const panels = document.querySelectorAll('[data-sec-panel]');
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const key = tab.getAttribute('data-sec-tab');
      tabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('active', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      panels.forEach((p) => p.classList.toggle('active', p.getAttribute('data-sec-panel') === key));
    });
  });

  document.querySelectorAll('[data-sec-item]').forEach((item) => {
    const chk = item.querySelector('[data-sec-enable]');
    const picker = item.querySelector('[data-sec-picker]');
    const hex = item.querySelector('[data-sec-hex]');
    const defBtn = item.querySelector('[data-sec-default]');
    const syncState = () => item.classList.toggle('is-custom', !!chk.checked);

    picker.addEventListener('input', () => {
      hex.value = picker.value.toLowerCase();
      chk.checked = true;
      syncState();
    });
    hex.addEventListener('input', () => {
      const v = hex.value.trim();
      if (/^#[0-9a-fA-F]{6}$/.test(v)) {
        picker.value = v.toLowerCase();
        chk.checked = true;
        syncState();
      }
    });
    chk.addEventListener('change', syncState);
    defBtn.addEventListener('click', () => {
      const def = defBtn.getAttribute('data-sec-default') || '#ffffff';
      picker.value = def;
      hex.value = def;
      chk.checked = false;
      syncState();
    });
  });

  document.querySelectorAll('[data-sec-reset-page]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const key = btn.getAttribute('data-sec-reset-page');
      const panel = document.querySelector(`[data-sec-panel="${key}"]`);
      if (!panel) return;
      panel.querySelectorAll('[data-sec-default]').forEach((defBtn) => defBtn.click());
    });
  });
})();
</script>
