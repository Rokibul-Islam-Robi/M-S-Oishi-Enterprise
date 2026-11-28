<?php
$icons = ['calendar', 'layers', 'team', 'office', 'leaf', 'lamp', 'energy', 'pipe', 'solar', 'medical', 'tree'];
?>
<div class="adm-card">
  <div class="adm-card-head"><h2>Hero Section, Background Video &amp; Slider Speed</h2></div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="hero">
    <?php
      $heroMode = (string) ($site['hero_display_mode'] ?? 'split_slider');
      $heroBgType = ($site['hero_bg_type'] ?? 'video') === 'image' ? 'image' : 'video';
      $heroFont = (string) ($site['hero_font_style'] ?? 'jakarta');
      $heroFonts = HeroPresets::fonts();
      $allPresets = HeroPresets::allWithCustom($site);
      $activeHeroOpt = (int) ($site['hero_text_style_option'] ?? 1);
      if (!isset($allPresets[$activeHeroOpt])) {
          $activeHeroOpt = 1;
      }
    ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Hero Section Display Mode</label>
        <select class="form-control" name="hero_display_mode">
          <option value="split_slider" <?= $heroMode === 'split_slider' ? 'selected' : '' ?>>Option 1: Split Slider + Video Background (Default)</option>
          <option value="full_video" <?= $heroMode === 'full_video' ? 'selected' : '' ?>>Option 2: Full-Width Background Only</option>
          <option value="still_slider" <?= $heroMode === 'still_slider' ? 'selected' : '' ?>>Option 3: Still Image &amp; Slider (No Video, Category Dynamic Text)</option>
        </select>
      </div>
      <div class="form-group">
        <label>Hero Background Media Type</label>
        <select class="form-control" name="hero_bg_type">
          <option value="video" <?= $heroBgType === 'video' ? 'selected' : '' ?>>Background Video (MP4 / WEBM)</option>
          <option value="image" <?= $heroBgType === 'image' ? 'selected' : '' ?>>Background Image (JPG / PNG / WEBP)</option>
        </select>
      </div>
      <div class="form-group">
        <label>Hero Text &amp; Style Option (Active on Website)</label>
        <select class="form-control" name="hero_text_style_option" id="heroStyleSelect">
          <?php foreach ($allPresets as $optNum => $preset): ?>
            <option value="<?= $optNum ?>" <?= $activeHeroOpt === $optNum ? 'selected' : '' ?>><?= Helper::e($preset['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Hero Font Style</label>
        <select class="form-control" name="hero_font_style" id="heroFontSelect">
          <?php foreach ($heroFonts as $fKey => $fLabel): ?>
            <option value="<?= Helper::e($fKey) ?>" <?= $heroFont === $fKey ? 'selected' : '' ?>><?= Helper::e($fLabel) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Upload Hero Background Video (MP4 / WEBM, max 50MB)</label>
        <input class="form-control" type="file" name="hero_video_file" accept="video/mp4,video/webm">
      </div>
      <div class="form-group">
        <label>Or Hero Video Path</label>
        <input class="form-control" type="text" name="hero_video_path" value="<?= Helper::e($site['hero_video_path'] ?? 'assets/videos/oishi-video.mp4') ?>">
      </div>
      <div class="form-group">
        <label>Upload Hero Background Image (JPG / PNG / WEBP)</label>
        <input class="form-control" type="file" name="hero_image_file" accept="image/*">
      </div>
      <div class="form-group">
        <label>Or Hero Image Path</label>
        <input class="form-control" type="text" name="hero_image_path" value="<?= Helper::e($site['hero_image_path'] ?? '') ?>" placeholder="assets/images/hero-bg.jpg">
      </div>

      <div class="form-group">
        <label>Current Hero Video Preview</label>
        <video controls muted playsinline style="width:100%; max-width:360px; border-radius:8px; border:1px solid #e5e7eb; background:#0f172a; display:block;">
          <source src="<?= Helper::e(Helper::asset($site['hero_video_path'] ?? 'assets/videos/oishi-video.mp4')) ?>" type="video/mp4">
        </video>
      </div>
      <div class="form-group">
        <label>Current Hero Image Preview &amp; Slider Interval (ms)</label>
        <?php if (!empty($site['hero_image_path'])): ?>
          <img src="<?= Helper::e(Helper::asset($site['hero_image_path'])) ?>" alt="Hero Background Preview" style="width:100%; max-width:360px; max-height:140px; object-fit:cover; border-radius:8px; border:1px solid #e5e7eb; margin-bottom:10px; display:block;">
        <?php else: ?>
          <div style="padding:14px; border-radius:8px; border:1px dashed #cbd5e1; color:#64748b; font-size:12.5px; margin-bottom:10px; max-width:360px;">No custom hero background image uploaded yet.</div>
        <?php endif; ?>
        <input class="form-control" type="number" name="slider_interval_ms" value="<?= (int) ($site['slider_interval_ms'] ?? 6500) ?>" min="2000">
      </div>

      <div class="form-group full" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
          <div>
            <strong style="font-size:14px; color:#0f172a;">Manage Hero Text &amp; Style Presets</strong>
            <div style="font-size:12px; color:#64748b; margin-top:2px;">Click any Option tab to edit &amp; activate it, or click "+ Add New Option" to create a new custom text preset.</div>
          </div>
          <div id="heroOptTabs" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
            <?php foreach ($allPresets as $optNum => $preset): ?>
              <button
                type="button"
                class="btn btn-sm <?= $activeHeroOpt === $optNum ? 'btn-primary' : 'btn-outline' ?> hero-opt-tab"
                data-opt-tab="<?= $optNum ?>"
              >
                Option <?= $optNum ?><?= $activeHeroOpt === $optNum ? ' (Live)' : '' ?>
              </button>
            <?php endforeach; ?>
            <button type="button" id="toggleAddHeroPreset" class="btn btn-gold btn-sm">+ Add New Option</button>
          </div>
        </div>

        <?php foreach ($allPresets as $optNum => $preset): ?>
          <?php $optVal = HeroPresets::forOption($site, $optNum); ?>
          <div class="hero-opt-panel" data-opt-panel="<?= $optNum ?>" style="<?= $activeHeroOpt === $optNum ? '' : 'display:none;' ?>">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px; padding:10px 12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px;">
              <div>
                <span style="display:inline-block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#82132d; background:rgba(130,19,45,.09); padding:3px 8px; border-radius:99px; margin-right:6px;"><?= Helper::e($preset['badge']) ?></span>
                <span style="font-size:12.5px; color:#475569;"><?= Helper::e($preset['description']) ?></span>
              </div>
              <?php if (empty($preset['is_custom'])): ?>
                <button
                  type="button"
                  class="btn btn-outline btn-sm hero-opt-reset"
                  data-opt-reset="<?= $optNum ?>"
                  data-kicker="<?= Helper::e($preset['kicker']) ?>"
                  data-title="<?= Helper::e($preset['title']) ?>"
                  data-em="<?= Helper::e($preset['em']) ?>"
                  data-intro="<?= Helper::e($preset['intro']) ?>"
                >Reset Preset Default</button>
              <?php else: ?>
                <button
                  type="button"
                  class="btn btn-danger btn-sm hero-opt-delete-btn"
                  data-delete-id="<?= $optNum ?>"
                >Delete Option <?= $optNum ?></button>
              <?php endif; ?>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label>Option <?= $optNum ?> Kicker Badge</label>
                <input class="form-control" type="text" name="hero_opt<?= $optNum ?>_kicker" value="<?= Helper::e($optVal['kicker']) ?>">
              </div>
              <div class="form-group">
                <label>Option <?= $optNum ?> Accent Line</label>
                <input class="form-control" type="text" name="hero_opt<?= $optNum ?>_em" value="<?= Helper::e($optVal['em']) ?>">
              </div>
              <?php if (!empty($preset['is_custom'])): ?>
                <div class="form-group full">
                  <label>Option <?= $optNum ?> Visual Style</label>
                  <select class="form-control" name="hero_opt<?= $optNum ?>_style_id">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                      <option value="<?= $s ?>" <?= (int) ($optVal['style_option'] ?? 1) === $s ? 'selected' : '' ?>>Visual Style <?= $s ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
              <?php endif; ?>
              <div class="form-group">
                <label>Option <?= $optNum ?> Main Headline (line breaks supported)</label>
                <textarea class="form-control" name="hero_opt<?= $optNum ?>_title" style="min-height:74px;"><?= Helper::e($optVal['title']) ?></textarea>
              </div>
              <div class="form-group">
                <label>Option <?= $optNum ?> Intro Paragraph</label>
                <textarea class="form-control" name="hero_opt<?= $optNum ?>_intro" style="min-height:74px;"><?= Helper::e($optVal['intro']) ?></textarea>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="form-group">
        <label>Primary Button Text</label>
        <input class="form-control" type="text" name="hero_btn1_text" value="<?= Helper::e($site['hero_btn1_text'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Primary Button URL</label>
        <input class="form-control" type="text" name="hero_btn1_url" value="<?= Helper::e($site['hero_btn1_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Secondary Button Text</label>
        <input class="form-control" type="text" name="hero_btn2_text" value="<?= Helper::e($site['hero_btn2_text'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Secondary Button URL</label>
        <input class="form-control" type="text" name="hero_btn2_url" value="<?= Helper::e($site['hero_btn2_url'] ?? '') ?>">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save Hero Content</button>
  </form>

  <!-- Standalone Add New Hero Preset Form (toggleable via + Add New Option) -->
  <div id="addNewHeroPresetBox" style="display:none; margin-top:20px; padding:18px; background:#fffbeb; border:1px solid #f6e4b8; border-radius:12px;">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px;">
      <strong style="font-size:14.5px; color:#0f172a;">Create New Hero Text &amp; Style Option</strong>
      <button type="button" id="closeAddHeroPreset" class="btn btn-outline btn-sm">Cancel</button>
    </div>
    <form method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="section" value="hero_preset_add">
      <div class="form-grid">
        <div class="form-group">
          <label>Preset Name *</label>
          <input class="form-control" type="text" name="new_preset_name" placeholder="e.g. Option 6: Defense &amp; Infrastructure" required>
        </div>
        <div class="form-group">
          <label>Visual Style *</label>
          <select class="form-control" name="new_preset_style_id">
            <option value="1">Style 1: Editorial Serif</option>
            <option value="2">Style 2: Gold Gradient</option>
            <option value="3">Style 3: Executive Brand &amp; Serif</option>
            <option value="4">Style 4: Bold Architectural</option>
            <option value="5">Style 5: Dynamic Typing Reveal</option>
          </select>
        </div>
        <div class="form-group">
          <label>Kicker Badge *</label>
          <input class="form-control" type="text" name="new_preset_kicker" placeholder="e.g. 1st Class Govt. Contractor" required>
        </div>
        <div class="form-group">
          <label>Accent Line *</label>
          <input class="form-control" type="text" name="new_preset_em" placeholder="e.g. Built for Bangladesh" required>
        </div>
        <div class="form-group">
          <label>Main Headline *</label>
          <textarea class="form-control" name="new_preset_title" style="min-height:74px;" placeholder="Engineering&#10;Excellence." required></textarea>
        </div>
        <div class="form-group">
          <label>Intro Paragraph *</label>
          <textarea class="form-control" name="new_preset_intro" style="min-height:74px;" placeholder="Delivering turnkey civil, electrical, and institutional infrastructure." required></textarea>
        </div>
        <div class="form-group full" style="display:flex; align-items:center; gap:8px;">
          <input type="checkbox" id="newPresetActivate" name="new_preset_activate" value="1" checked style="width:auto;">
          <label for="newPresetActivate" style="margin:0; cursor:pointer;">Activate this new option on the live website immediately</label>
        </div>
      </div>
      <button class="btn btn-primary btn-sm" type="submit">+ Save New Hero Option</button>
    </form>
  </div>

  <!-- Hidden Delete Form for Custom Presets -->
  <form id="deleteHeroPresetForm" method="post" style="display:none;">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="hero_preset_delete">
    <input type="hidden" name="preset_id" id="deleteHeroPresetId" value="">
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Message from the CEO</h2></div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="ceo">
    <div class="form-grid">
      <div class="form-group">
        <label>Section Heading</label>
        <input class="form-control" type="text" name="ceo_heading" value="<?= Helper::e($site['ceo_heading'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>CEO Portrait Image</label>
        <input class="form-control" type="file" name="ceo_image" accept="image/*">
      </div>
      <div class="form-group full">
        <label>Quote</label>
        <textarea class="form-control" name="ceo_quote" style="min-height:74px;"><?= Helper::e($site['ceo_quote'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Bio / Description</label>
        <textarea class="form-control" name="ceo_bio" style="min-height:74px;"><?= Helper::e($site['ceo_bio'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>CEO Name</label>
        <input class="form-control" type="text" name="ceo_name" value="<?= Helper::e($site['ceo_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>CEO Designation</label>
        <input class="form-control" type="text" name="ceo_title" value="<?= Helper::e($site['ceo_title'] ?? '') ?>">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save CEO Message</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Section Headings &amp; Intros</h2></div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="headings">
    <div class="form-grid">
      <div class="form-group">
        <label>Clients Heading</label>
        <input class="form-control" type="text" name="clients_heading" value="<?= Helper::e($site['clients_heading'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Capabilities Title</label>
        <input class="form-control" type="text" name="capabilities_title" value="<?= Helper::e($site['capabilities_title'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Capabilities Subtitle</label>
        <input class="form-control" type="text" name="capabilities_subtitle" value="<?= Helper::e($site['capabilities_subtitle'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Objectives Title</label>
        <input class="form-control" type="text" name="objectives_title" value="<?= Helper::e($site['objectives_title'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Objectives Intro</label>
        <textarea class="form-control" name="objectives_intro" style="min-height:70px;"><?= Helper::e($site['objectives_intro'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Services Title</label>
        <input class="form-control" type="text" name="services_title" value="<?= Helper::e($site['services_title'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Projects Kicker</label>
        <input class="form-control" type="text" name="projects_kicker" value="<?= Helper::e($site['projects_kicker'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Services Intro</label>
        <textarea class="form-control" name="services_intro" style="min-height:70px;"><?= Helper::e($site['services_intro'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Projects Title</label>
        <input class="form-control" type="text" name="projects_title" value="<?= Helper::e($site['projects_title'] ?? '') ?>">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save Section Headings</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Stats / Metrics Bar</h2></div>
  <div class="table-responsive" style="margin-bottom:16px;">
    <table>
      <thead><tr><th>Icon</th><th>Value</th><th>Label</th><th>Auto Years</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($metrics as $m): ?>
          <tr>
            <td><code><?= Helper::e($m['icon_key']) ?></code></td>
            <td><strong><?= Helper::e($m['metric_value']) ?></strong></td>
            <td><?= Helper::e($m['label']) ?></td>
            <td><?= $m['is_auto_years'] ? 'Yes' : 'No' ?></td>
            <td>
              <form method="post" data-confirm="Delete metric?">
                <?= Csrf::field() ?>
                <input type="hidden" name="section" value="metric_delete">
                <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="metric_add">
    <div class="form-grid">
      <div class="form-group">
        <label>Icon</label>
        <select class="form-control" name="icon_key">
          <?php foreach ($icons as $ic): ?><option value="<?= $ic ?>"><?= $ic ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Value (e.g. 1,512+)</label><input class="form-control" type="text" name="metric_value" required></div>
      <div class="form-group"><label>Label</label><input class="form-control" type="text" name="label" required></div>
      <div class="form-group" style="display:flex; align-items:flex-end;">
        <label class="form-check"><input type="checkbox" name="is_auto_years"> Auto-calculate Years from Founding Year</label>
      </div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">+ Add Metric</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Our Capabilities</h2></div>
  <div class="table-responsive" style="margin-bottom:16px;">
    <table>
      <thead><tr><th>Image</th><th>Title</th><th>Scope</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($capabilities as $cap): ?>
          <tr>
            <td><img class="thumb" src="<?= Helper::e(Helper::asset($cap['image_path'])) ?>" alt=""></td>
            <td><strong><?= Helper::e($cap['title']) ?></strong></td>
            <td><?= Helper::e($cap['scope']) ?></td>
            <td>
              <form method="post" data-confirm="Delete capability?">
                <?= Csrf::field() ?>
                <input type="hidden" name="section" value="capability_delete">
                <input type="hidden" name="id" value="<?= (int) $cap['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="capability_add">
    <div class="form-grid">
      <div class="form-group"><label>Title *</label><input class="form-control" type="text" name="title" required></div>
      <div class="form-group"><label>Scope *</label><input class="form-control" type="text" name="scope" required></div>
      <div class="form-group"><label>Image *</label><input class="form-control" type="file" name="image" accept="image/*" required></div>
      <div class="form-group"><label>Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">+ Add Capability</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Our Objectives</h2></div>
  <div class="table-responsive" style="margin-bottom:16px;">
    <table>
      <thead><tr><th>Icon</th><th>Title</th><th>Description</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($objectives as $obj): ?>
          <tr>
            <td><code><?= Helper::e($obj['icon_key']) ?></code></td>
            <td><strong><?= Helper::e($obj['title']) ?></strong></td>
            <td><?= Helper::e($obj['description']) ?></td>
            <td>
              <form method="post" data-confirm="Delete objective?">
                <?= Csrf::field() ?>
                <input type="hidden" name="section" value="objective_delete">
                <input type="hidden" name="id" value="<?= (int) $obj['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="objective_add">
    <div class="form-grid">
      <div class="form-group">
        <label>Icon</label>
        <select class="form-control" name="icon_key">
          <?php foreach ($icons as $ic): ?><option value="<?= $ic ?>"><?= $ic ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Title *</label><input class="form-control" type="text" name="title" required></div>
      <div class="form-group full"><label>Description *</label><input class="form-control" type="text" name="description" required></div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">+ Add Objective</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = document.querySelectorAll('.hero-opt-tab');
  var panels = document.querySelectorAll('.hero-opt-panel');
  var select = document.getElementById('heroStyleSelect');

  function activateOptTab(opt, syncSelect) {
    tabs.forEach(function (t) {
      var tabOpt = t.getAttribute('data-opt-tab');
      var isTarget = tabOpt === String(opt);
      t.classList.toggle('btn-primary', isTarget);
      t.classList.toggle('btn-outline', !isTarget);
      t.textContent = 'Option ' + tabOpt + (isTarget ? ' (Selected)' : '');
    });
    panels.forEach(function (p) {
      p.style.display = p.getAttribute('data-opt-panel') === String(opt) ? '' : 'none';
    });
    if (syncSelect && select) {
      select.value = String(opt);
    }
  }

  tabs.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateOptTab(btn.getAttribute('data-opt-tab'), true);
    });
  });

  if (select) {
    select.addEventListener('change', function () {
      activateOptTab(select.value, false);
    });
  }

  document.querySelectorAll('.hero-opt-reset').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var opt = btn.getAttribute('data-opt-reset');
      var panel = document.querySelector('.hero-opt-panel[data-opt-panel="' + opt + '"]');
      if (!panel) return;
      panel.querySelector('[name="hero_opt' + opt + '_kicker"]').value = btn.getAttribute('data-kicker') || '';
      panel.querySelector('[name="hero_opt' + opt + '_title"]').value = btn.getAttribute('data-title') || '';
      panel.querySelector('[name="hero_opt' + opt + '_em"]').value = btn.getAttribute('data-em') || '';
      panel.querySelector('[name="hero_opt' + opt + '_intro"]').value = btn.getAttribute('data-intro') || '';
    });
  });

  var addToggleBtn = document.getElementById('toggleAddHeroPreset');
  var addBox = document.getElementById('addNewHeroPresetBox');
  var closeAddBtn = document.getElementById('closeAddHeroPreset');
  if (addToggleBtn && addBox) {
    addToggleBtn.addEventListener('click', function () {
      var isHidden = addBox.style.display === 'none';
      addBox.style.display = isHidden ? '' : 'none';
      if (isHidden) {
        addBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });
  }
  if (closeAddBtn && addBox) {
    closeAddBtn.addEventListener('click', function () {
      addBox.style.display = 'none';
    });
  }

  var delForm = document.getElementById('deleteHeroPresetForm');
  var delInput = document.getElementById('deleteHeroPresetId');
  document.querySelectorAll('.hero-opt-delete-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!delForm || !delInput) return;
      if (confirm('Delete this custom Hero option?')) {
        delInput.value = btn.getAttribute('data-delete-id') || '';
        delForm.submit();
      }
    });
  });
});
</script>

<?php $sectionSeoKey = 'home'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
