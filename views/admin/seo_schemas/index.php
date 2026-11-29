<?php
$site = SiteSetting::allMap();
$selectedKey = $selectedKey ?? 'home';
$selectedPage = $selectedPage ?? ($catalog[0] ?? ['key' => 'home', 'label' => 'Homepage', 'route' => '/']);
$pageSchemas = $pageSchemas ?? [];
$editSchema = $editSchema ?? null;
$pageMeta = $pageMeta ?? [];

$defaultOrgName = $site['company_name'] ?? 'M/S Oishi Enterprise';
$defaultUrl = Helper::baseUrl();
$defaultLogo = Helper::baseUrl() . '/assets/images/logo-full.png';
$defaultPhone = $site['phone'] ?? '+880 1712-942593';
$defaultEmail = $site['email'] ?? 'oishi.ent2014@gmail.com';
?>

<div class="adm-card" style="margin-bottom:20px;">
  <div class="adm-card-head" style="flex-wrap:wrap; gap:12px;">
    <div>
      <h2 style="margin:0; font-size:20px; display:flex; align-items:center; gap:8px;">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        SEO Schema Management (JSON-LD Structured Data)
      </h2>
      <p style="margin:4px 0 0; font-size:13px; color:#64748b;">
        Manage Google rich-result JSON-LD structured data and individual page-level SEO meta tags for every section and sub-page.
      </p>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
      <a class="btn btn-outline btn-sm" href="<?= Helper::url($selectedPage['route'] ?? '/') ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        View Selected Page
      </a>
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/seo') ?>">Global SEO Settings</a>
      <a class="btn btn-outline btn-sm" href="<?= Helper::url('/admin/backup') ?>">Backup Database</a>
    </div>
  </div>
</div>

<!-- SECTION 1: Website Pages Schema Coverage -->
<div class="adm-card" style="margin-bottom:24px;">
  <div class="adm-card-head" style="flex-wrap:wrap; gap:12px; border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:16px;">
    <div>
      <h3 style="margin:0; font-size:17px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
        📖 Website Pages Schema Coverage
      </h3>
      <p style="margin:4px 0 0; font-size:12.5px; color:#64748b;">
        Select any page to configure its individual Schema.org objects and custom SEO metadata.
      </p>
    </div>
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <div class="schema-tab-filters" style="display:inline-flex; background:#f1f5f9; padding:3px; border-radius:8px;">
        <button type="button" class="schema-filter-btn active" data-cat="all">All Pages</button>
        <button type="button" class="schema-filter-btn" data-cat="core">Core Pages</button>
        <button type="button" class="schema-filter-btn" data-cat="services">Services</button>
        <button type="button" class="schema-filter-btn" data-cat="projects">Projects</button>
        <button type="button" class="schema-filter-btn" data-cat="custom">Custom</button>
      </div>
      <input type="search" id="schemaPageSearch" class="form-control" style="width:200px; padding:6px 10px; font-size:12.5px;" placeholder="Search page name...">
    </div>
  </div>

  <div class="schema-coverage-scroll" style="max-height:280px; overflow-y:auto; border:1px solid #e2e8f0; border-radius:8px;">
    <table class="adm-table" id="schemaCoverageTable" style="margin:0; font-size:13px;">
      <thead>
        <tr style="background:#f8fafc;">
          <th style="width:30%;">Page Title &amp; Category</th>
          <th style="width:28%;">Slug / Route</th>
          <th style="width:14%; text-align:center;">Schema Status</th>
          <th style="width:10%; text-align:center;">Coverage</th>
          <th style="width:18%; text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($catalog as $item): ?>
          <?php
            $isSelected = $item['key'] === $selectedKey;
            $isConfigured = $item['total_schemas'] > 0;
            $catLabel = strtoupper($item['category']);
          ?>
          <tr class="coverage-row <?= $isSelected ? 'is-selected-row' : '' ?>" data-cat="<?= Helper::e($item['category']) ?>" style="<?= $isSelected ? 'background:#f0fdf4;' : '' ?>">
            <td>
              <div style="font-weight:700; color:#0f172a; display:flex; align-items:center; gap:6px;">
                <?= Helper::e($item['label']) ?>
                <?php if ($isSelected): ?>
                  <span style="font-size:10px; background:#16a34a; color:#fff; padding:1px 6px; border-radius:4px; font-weight:800;">ACTIVE</span>
                <?php endif; ?>
              </div>
              <small style="color:#64748b; font-size:11px; text-transform:uppercase; letter-spacing:.04em; font-weight:700;"><?= Helper::e($catLabel) ?></small>
            </td>
            <td>
              <div style="font-family:monospace; font-size:11.5px; color:#334155;"><?= Helper::e($item['key']) ?></div>
              <small style="color:#64748b; font-size:11px;"><?= Helper::e($item['route']) ?></small>
            </td>
            <td style="text-align:center;">
              <?php if ($isConfigured): ?>
                <span class="badge" style="background:#dcfce7; color:#15803d; font-weight:700; font-size:11px; padding:3px 8px; border-radius:6px;">CONFIGURED</span>
              <?php else: ?>
                <span class="badge" style="background:#f1f5f9; color:#64748b; font-weight:700; font-size:11px; padding:3px 8px; border-radius:6px;">NOT CONFIGURED</span>
              <?php endif; ?>
            </td>
            <td style="text-align:center;">
              <strong style="color:#0f172a;"><?= Helper::e($item['ratio_str']) ?></strong>
              <div style="font-size:10.5px; color:#64748b;"><?= Helper::e($item['types_str']) ?></div>
            </td>
            <td style="text-align:right;">
              <a href="<?= Helper::url('/admin/seo-schemas?page=' . urlencode($item['key'])) ?>"
                 class="btn btn-sm <?= $isSelected ? 'btn-primary' : 'btn-outline' ?>"
                 style="font-size:11.5px; padding:4px 10px;">
                Manage Schemas &rarr;
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- SECTION 2: Page-Wise SEO Schema (JSON-LD Structured Data) -->
<div class="adm-card" style="margin-bottom:24px;">
  <div class="adm-card-head" style="flex-wrap:wrap; gap:12px; border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:16px;">
    <div>
      <div style="display:flex; align-items:center; gap:8px;">
        <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background:<?= count($pageSchemas) > 0 ? '#16a34a' : '#f59e0b' ?>;"></span>
        <h3 style="margin:0; font-size:18px; font-weight:700; color:#0f172a;">
          Page-Wise SEO Schema: <?= Helper::e($selectedPage['label']) ?>
        </h3>
        <span class="badge" style="background:<?= count($pageSchemas) > 0 ? '#dcfce7; color:#15803d;' : '#fef3c7; color:#b45309;' ?> font-size:11px; font-weight:800; padding:3px 8px; border-radius:6px;">
          <?= count($pageSchemas) > 0 ? 'CONFIGURED (' . count($pageSchemas) . ')' : 'NOT CONFIGURED' ?>
        </span>
      </div>
      <p style="margin:6px 0 0; font-size:13px; color:#64748b;">
        Configure one or more valid Schema.org JSON-LD objects specifically for <strong><?= Helper::e($selectedPage['label']) ?></strong> (<code><?= Helper::e($selectedKey) ?></code>). Only <strong>Enabled</strong> schemas are output inside HTML <code>&lt;head&gt;</code>.
      </p>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
      <a href="#schemaEditorBox" class="btn btn-primary btn-sm" onclick="prepareNewSchema();">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        + Add New Schema
      </a>
      <button type="button" class="btn btn-outline btn-sm" onclick="prefillRecommended('<?= Helper::e($selectedKey) ?>');">
        ⚡ Pre-fill Recommended
      </button>
    </div>
  </div>

  <?php if (empty($pageSchemas)): ?>
    <div style="text-align:center; padding:36px 16px; background:#f8fafc; border-radius:8px; border:1px dashed #cbd5e1;">
      <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="#94a3b8" stroke-width="1.6" style="margin-bottom:8px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div style="font-weight:700; color:#334155; font-size:14px;">No SEO Schemas configured for this page yet.</div>
      <div style="color:#64748b; font-size:12.5px; margin-top:4px;">Status: Not Configured. Click <strong>+ Add New Schema</strong> below or use <strong>Pre-fill Recommended</strong> to generate instant Schema.org markup.</div>
    </div>
  <?php else: ?>
    <div class="adm-table-wrap">
      <table class="adm-table" style="font-size:13px;">
        <thead>
          <tr style="background:#f8fafc;">
            <th style="width:26%;">Schema Name</th>
            <th style="width:16%;">Schema Type</th>
            <th style="width:18%;">Page Assignment</th>
            <th style="width:14%; text-align:center;">Status</th>
            <th style="width:12%;">Order</th>
            <th style="width:14%; text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pageSchemas as $s): ?>
            <?php $isActive = (int) $s['is_active'] === 1; ?>
            <tr>
              <td>
                <strong style="color:#0f172a;"><?= Helper::e($s['name']) ?></strong>
              </td>
              <td>
                <span class="badge" style="background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:11px; padding:3px 8px; border-radius:6px;">
                  <?= Helper::e($s['schema_type']) ?>
                </span>
              </td>
              <td>
                <code><?= Helper::e($s['page_label']) ?></code>
              </td>
              <td style="text-align:center;">
                <form method="post" action="<?= Helper::url('/admin/seo-schemas/toggle/' . $s['id']) ?>" style="display:inline; margin:0;">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="return_page" value="<?= Helper::e($selectedKey) ?>">
                  <button type="submit" class="btn btn-sm" style="border:none; cursor:pointer; font-size:11px; padding:3px 8px; border-radius:6px; font-weight:700; background:<?= $isActive ? '#dcfce7; color:#15803d;' : '#fee2e2; color:#b91c1c;' ?>">
                    <?= $isActive ? '✓ Enabled' : '✕ Disabled' ?>
                  </button>
                </form>
              </td>
              <td>
                <span style="font-weight:700;"><?= (int) $s['sort_order'] ?></span>
              </td>
              <td style="text-align:right; white-space:nowrap;">
                <a href="<?= Helper::url('/admin/seo-schemas?page=' . urlencode($selectedKey) . '&edit=' . $s['id'] . '#schemaEditorBox') ?>" class="btn btn-outline btn-sm" style="padding:3px 8px; font-size:11.5px;">Edit</a>
                <form method="post" action="<?= Helper::url('/admin/seo-schemas/delete/' . $s['id']) ?>" style="display:inline; margin:0;" onsubmit="return confirm('Delete this Schema permanently?');">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="return_page" value="<?= Helper::e($selectedKey) ?>">
                  <button type="submit" class="btn btn-danger btn-sm" style="padding:3px 8px; font-size:11.5px;">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<!-- SECTION 3: Create / Edit SEO Schema (JSON-LD) -->
<div class="adm-card" id="schemaEditorBox" style="margin-bottom:24px;">
  <div class="adm-card-head" style="flex-wrap:wrap; gap:12px; border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:16px;">
    <div>
      <h3 style="margin:0; font-size:18px; font-weight:700; color:#0f172a;" id="editorTitle">
        <?= $editSchema ? 'Edit SEO Schema: ' . Helper::e($editSchema['name']) : 'Create New SEO Schema' ?>
      </h3>
      <p style="margin:4px 0 0; font-size:12.5px; color:#64748b;">
        Define Schema.org properties using the guided builder or paste custom JSON-LD structured data.
      </p>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
      <button type="button" class="btn btn-outline btn-sm" onclick="prefillSampleData();">⚡ Pre-fill Sample Data</button>
      <a href="<?= Helper::url('/admin/seo-schemas?page=' . urlencode($selectedKey)) ?>" class="btn btn-outline btn-sm">↺ New / Reset</a>
    </div>
  </div>

  <form method="post" id="schemaForm">
    <?= Csrf::field() ?>
    <input type="hidden" name="sub_action" value="save_schema">
    <input type="hidden" name="schema_id" id="schema_id" value="<?= $editSchema['id'] ?? 0 ?>">

    <div class="form-grid" style="margin-bottom:16px;">
      <div class="form-group">
        <label>Schema Name *</label>
        <input class="form-control" type="text" name="name" id="schemaName" required
               value="<?= Helper::e($editSchema['name'] ?? ($selectedPage['label'] . ' — Structured Data')) ?>"
               placeholder="e.g. Homepage (Index) — Organization">
      </div>

      <div class="form-group">
        <label>Schema Type *</label>
        <select class="form-control" name="schema_type" id="schemaTypeSelect" onchange="handleSchemaTypeChange();">
          <?php
            $types = [
                'GeneralContractor' => 'GeneralContractor (Construction / Engineering)',
                'Organization' => 'Organization (Corporate entity & identity)',
                'LocalBusiness' => 'LocalBusiness (Headquarters, office & map location)',
                'WebSite' => 'WebSite (Sitewide search & identity)',
                'Service' => 'Service (Infrastructure / specialist service)',
                'Project' => 'Project / CreativeWork (Completed or ongoing work)',
                'BreadcrumbList' => 'BreadcrumbList (SERP navigation trail)',
                'FAQPage' => 'FAQPage (Q&A Accordion Rich Snippet)',
                'Custom' => 'Custom JSON-LD (Freeform object)',
            ];
            $currentType = $editSchema['schema_type'] ?? 'GeneralContractor';
          ?>
          <?php foreach ($types as $tKey => $tLabel): ?>
            <option value="<?= Helper::e($tKey) ?>" <?= $currentType === $tKey ? 'selected' : '' ?>><?= Helper::e($tLabel) ?></option>
          <?php endforeach; ?>
        </select>
        <small style="color:#64748b; font-size:11px;">Schema.org vocabulary item for Google rich snippets.</small>
      </div>

      <div class="form-group">
        <label>Page Assignment *</label>
        <select class="form-control" name="page_key" id="pageAssignmentSelect">
          <?php foreach ($catalog as $catItem): ?>
            <option value="<?= Helper::e($catItem['key']) ?>" <?= ($editSchema['page_key'] ?? $selectedKey) === $catItem['key'] ? 'selected' : '' ?>>
              <?= Helper::e($catItem['label']) ?> (<?= Helper::e($catItem['key']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Schema Status &amp; Order</label>
        <div style="display:flex; align-items:center; gap:14px; margin-top:6px;">
          <label style="display:inline-flex; align-items:center; gap:6px; cursor:pointer; font-weight:700; margin:0;">
            <input type="checkbox" name="is_active" value="1" <?= (!isset($editSchema['is_active']) || (int) $editSchema['is_active'] === 1) ? 'checked' : '' ?>>
            Enabled (Output in &lt;head&gt;)
          </label>
          <div style="display:inline-flex; align-items:center; gap:6px;">
            <span style="font-size:12px; color:#64748b;">Sort:</span>
            <input type="number" class="form-control" name="sort_order" style="width:65px; padding:4px 6px;" value="<?= (int) ($editSchema['sort_order'] ?? 0) ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- Guided Properties Builder -->
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin-bottom:16px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
        <strong style="color:#0f172a; font-size:14px; display:flex; align-items:center; gap:6px;">
          ⚙ Guided Properties Builder (<span id="guidedTypeName"><?= Helper::e($currentType) ?></span>)
        </strong>
        <button type="button" class="btn btn-outline btn-sm" onclick="syncJsonFromGuided();" style="font-size:12px;">
          ↓ Generate / Sync JSON-LD from Fields
        </button>
      </div>

      <div class="form-grid" id="guidedOrgFields">
        <div class="form-group">
          <label>Organization / Entity Name</label>
          <input type="text" class="form-control" id="propOrgName" value="<?= Helper::e($defaultOrgName) ?>">
        </div>
        <div class="form-group">
          <label>Website URL</label>
          <input type="url" class="form-control" id="propSiteUrl" value="<?= Helper::e($defaultUrl) ?>">
        </div>
        <div class="form-group">
          <label>Logo URL</label>
          <input type="url" class="form-control" id="propLogoUrl" value="<?= Helper::e($defaultLogo) ?>">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control" id="propEmail" value="<?= Helper::e($defaultEmail) ?>">
        </div>
        <div class="form-group">
          <label>Telephone</label>
          <input type="text" class="form-control" id="propTelephone" value="<?= Helper::e($defaultPhone) ?>">
        </div>
        <div class="form-group">
          <label>Street Address</label>
          <input type="text" class="form-control" id="propStreet" value="Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment">
        </div>
        <div class="form-group">
          <label>City / Locality</label>
          <input type="text" class="form-control" id="propCity" value="Dhaka">
        </div>
        <div class="form-group">
          <label>Postal Code</label>
          <input type="text" class="form-control" id="propPostal" value="1206">
        </div>
      </div>
    </div>

    <!-- Raw JSON-LD Structured Data Textarea -->
    <div class="form-group full" style="margin-bottom:16px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
        <label style="margin:0; font-weight:700;">JSON-LD Structured Data (Code / Payload) *</label>
        <span id="jsonValidationStatus" class="badge" style="background:#dcfce7; color:#15803d; font-weight:700; font-size:11.5px; padding:3px 8px; border-radius:6px;">
          ✓ Valid JSON
        </span>
      </div>
      <textarea class="form-control" name="structured_data" id="structuredDataInput" rows="12"
                style="font-family:monospace; font-size:12.5px; background:#0f172a; color:#f8fafc; border-color:#334155; line-height:1.5;"
                oninput="validateJsonPayload();" required><?= Helper::e($editSchema['structured_data'] ?? '') ?></textarea>
      <small style="color:#64748b; font-size:11.5px;">This structured data is directly injected into the frontend <code>&lt;script type="application/ld+json"&gt;</code> tag on the selected page.</small>
    </div>

    <div style="display:flex; gap:10px; align-items:center;">
      <button type="submit" class="btn btn-primary">💾 Save SEO Schema</button>
      <a href="<?= Helper::url('/admin/seo-schemas?page=' . urlencode($selectedKey)) ?>" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<!-- SECTION 4: Individual Page Meta SEO Customizer -->
<div class="adm-card" style="margin-bottom:24px;">
  <div class="adm-card-head" style="border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:16px;">
    <div>
      <h3 style="margin:0; font-size:18px; font-weight:700; color:#0f172a;">
        🏷 Individual Page Meta SEO: <?= Helper::e($selectedPage['label']) ?>
      </h3>
      <p style="margin:4px 0 0; font-size:12.5px; color:#64748b;">
        Customize the standard HTML meta tags (Title, Description, Keywords, Robots, Open Graph) specifically for this page.
      </p>
    </div>
  </div>

  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="sub_action" value="save_page_meta">
    <input type="hidden" name="meta_page_key" value="<?= Helper::e($selectedKey) ?>">
    <input type="hidden" name="existing_og_image" value="<?= Helper::e($pageMeta['og_image'] ?? '') ?>">

    <div class="form-grid">
      <div class="form-group full">
        <label>Page Meta Title</label>
        <input class="form-control" type="text" name="meta_title" value="<?= Helper::e($pageMeta['meta_title'] ?? '') ?>" placeholder="e.g. M/S Oishi Enterprise | Government Contractor">
      </div>

      <div class="form-group full">
        <label>Meta Description</label>
        <textarea class="form-control" name="meta_description" rows="3" placeholder="Brief summary for Google SERP snippet..."><?= Helper::e($pageMeta['meta_description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label>Meta Keywords (comma-separated)</label>
        <input class="form-control" type="text" name="meta_keywords" value="<?= Helper::e($pageMeta['meta_keywords'] ?? '') ?>" placeholder="civil construction, electrical substation, Dhaka">
      </div>

      <div class="form-group">
        <label>Robots Directive</label>
        <select class="form-control" name="robots_directive">
          <?php $curRobots = $pageMeta['robots_directive'] ?? 'index, follow'; ?>
          <option value="index, follow" <?= $curRobots === 'index, follow' ? 'selected' : '' ?>>index, follow (Default / Indexed)</option>
          <option value="noindex, follow" <?= $curRobots === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
          <option value="noindex, nofollow" <?= $curRobots === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Hidden)</option>
        </select>
      </div>

      <div class="form-group">
        <label>Open Graph Title</label>
        <input class="form-control" type="text" name="og_title" value="<?= Helper::e($pageMeta['og_title'] ?? '') ?>" placeholder="Social share title">
      </div>

      <div class="form-group">
        <label>Open Graph Description</label>
        <input class="form-control" type="text" name="og_description" value="<?= Helper::e($pageMeta['og_description'] ?? '') ?>" placeholder="Social share description">
      </div>

      <div class="form-group full">
        <label>Social Share Image (Open Graph Image)</label>
        <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap;">
          <?php if (!empty($pageMeta['og_image'])): ?>
            <img src="<?= Helper::e(Helper::asset($pageMeta['og_image'])) ?>" alt="OG Preview" style="width:120px; height:68px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1;">
          <?php endif; ?>
          <div style="flex:1; min-width:240px;">
            <input type="file" class="form-control" name="og_image" accept="image/*">
            <input type="text" class="form-control" style="margin-top:6px; font-size:12px;" name="manual_og_path" value="<?= Helper::e($pageMeta['og_image'] ?? '') ?>" placeholder="Or enter image path, e.g. assets/images/building-restored.jpg">
          </div>
        </div>
      </div>
    </div>

    <div style="margin-top:16px;">
      <button type="submit" class="btn btn-primary">💾 Save Page Meta SEO</button>
    </div>
  </form>
</div>

<style>
.schema-filter-btn {
  background: transparent;
  border: none;
  padding: 5px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 700;
  color: #475569;
  cursor: pointer;
  transition: all .2s ease;
}
.schema-filter-btn.active {
  background: #fff;
  color: #0f172a;
  box-shadow: 0 1px 3px rgba(0,0,0,.1);
}
.schema-coverage-scroll::-webkit-scrollbar {
  width: 6px;
}
.schema-coverage-scroll::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
</style>

<script>
function validateJsonPayload() {
  var val = document.getElementById('structuredDataInput').value.trim();
  var statusBadge = document.getElementById('jsonValidationStatus');
  if (!val) {
    statusBadge.innerText = 'Empty';
    statusBadge.style.background = '#fef3c7';
    statusBadge.style.color = '#b45309';
    return;
  }
  try {
    JSON.parse(val);
    statusBadge.innerText = '✓ Valid JSON-LD';
    statusBadge.style.background = '#dcfce7';
    statusBadge.style.color = '#15803d';
  } catch (e) {
    statusBadge.innerText = '✗ Invalid JSON: ' + e.message;
    statusBadge.style.background = '#fee2e2';
    statusBadge.style.color = '#b91c1c';
  }
}

function handleSchemaTypeChange() {
  var type = document.getElementById('schemaTypeSelect').value;
  document.getElementById('guidedTypeName').innerText = type;
  if (!document.getElementById('structuredDataInput').value.trim()) {
    prefillSampleData();
  }
}

function syncJsonFromGuided() {
  var type = document.getElementById('schemaTypeSelect').value;
  var org = document.getElementById('propOrgName').value.trim() || 'M/S Oishi Enterprise';
  var url = document.getElementById('propSiteUrl').value.trim() || window.location.origin;
  var logo = document.getElementById('propLogoUrl').value.trim();
  var phone = document.getElementById('propTelephone').value.trim();
  var email = document.getElementById('propEmail').value.trim();
  var street = document.getElementById('propStreet').value.trim();
  var city = document.getElementById('propCity').value.trim();
  var postal = document.getElementById('propPostal').value.trim();

  var payload = {
    '@context': 'https://schema.org',
    '@type': type,
    'name': org,
    'url': url,
    'telephone': phone,
    'email': email,
    'address': {
      '@type': 'PostalAddress',
      'streetAddress': street,
      'addressLocality': city,
      'postalCode': postal,
      'addressCountry': 'BD'
    }
  };

  if (logo) payload.logo = logo;
  if (type === 'GeneralContractor' || type === 'LocalBusiness') {
    payload.geo = {
      '@type': 'GeoCoordinates',
      'latitude': 23.82257,
      'longitude': 90.39343
    };
  }

  document.getElementById('structuredDataInput').value = JSON.stringify(payload, null, 2);
  validateJsonPayload();
}

function prefillSampleData() {
  var type = document.getElementById('schemaTypeSelect').value;
  var pageKey = document.getElementById('pageAssignmentSelect').value;
  var baseUrl = window.location.origin;

  var sample = {};
  if (type === 'GeneralContractor' || type === 'Organization') {
    sample = {
      "@context": "https://schema.org",
      "@type": type,
      "name": "M/S Oishi Enterprise",
      "legalName": "M/S Oishi Enterprise",
      "url": baseUrl,
      "logo": baseUrl + "/assets/images/logo-full.png",
      "description": "1st Class Government contractor and supplier specializing in civil construction, electrical substations, solar power, and equipment logistics in Bangladesh.",
      "telephone": "+880 1712-942593",
      "email": "oishi.ent2014@gmail.com",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment",
        "addressLocality": "Dhaka",
        "postalCode": "1206",
        "addressCountry": "BD"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 23.82257,
        "longitude": 90.39343
      }
    };
  } else if (type === 'WebSite') {
    sample = {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "M/S Oishi Enterprise",
      "url": baseUrl + "/",
      "potentialAction": {
        "@type": "SearchAction",
        "target": baseUrl + "/projects?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    };
  } else if (type === 'LocalBusiness') {
    sample = {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "M/S Oishi Enterprise Head Office",
      "image": baseUrl + "/assets/images/wasi-tower.jpg",
      "telephone": "+880 1712-942593",
      "email": "oishi.ent2014@gmail.com",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment",
        "addressLocality": "Dhaka",
        "postalCode": "1206",
        "addressCountry": "BD"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 23.82257,
        "longitude": 90.39343
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday"],
        "opens": "09:00",
        "closes": "18:00"
      }
    };
  } else if (type === 'Service') {
    sample = {
      "@context": "https://schema.org",
      "@type": "Service",
      "serviceType": "Civil & Infrastructure Engineering",
      "provider": {
        "@type": "Organization",
        "name": "M/S Oishi Enterprise"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Bangladesh"
      },
      "description": "Multi-storied building construction, electrical substations, transmission lines, and horizontal directional drilling."
    };
  } else if (type === 'FAQPage') {
    sample = {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What enlistments does M/S Oishi Enterprise hold?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "M/S Oishi Enterprise holds 1st Class government and defense enlistments including CAAB (A-Unlimited), MES (Class B), DGDP (Groups 1–12), Bangladesh Navy, and ABC Electrical Licensing."
          }
        },
        {
          "@type": "Question",
          "name": "Where is the head office of M/S Oishi Enterprise located?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our head office is at Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh."
          }
        }
      ]
    };
  } else if (type === 'BreadcrumbList') {
    sample = {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": baseUrl + "/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": pageKey.charAt(0).toUpperCase() + pageKey.slice(1),
          "item": baseUrl + "/" + pageKey
        }
      ]
    };
  } else {
    sample = {
      "@context": "https://schema.org",
      "@type": "Thing",
      "name": "M/S Oishi Enterprise"
    };
  }

  document.getElementById('structuredDataInput').value = JSON.stringify(sample, null, 2);
  validateJsonPayload();
}

function prepareNewSchema() {
  document.getElementById('schema_id').value = '0';
  document.getElementById('editorTitle').innerText = 'Create New SEO Schema';
  document.getElementById('schemaName').value = '<?= Helper::e($selectedPage['label']) ?> — New Schema';
  prefillSampleData();
}

function prefillRecommended(pageKey) {
  var typeSelect = document.getElementById('schemaTypeSelect');
  if (pageKey === 'home') {
    typeSelect.value = 'GeneralContractor';
  } else if (pageKey === 'contact') {
    typeSelect.value = 'LocalBusiness';
  } else if (pageKey.indexOf('service') !== -1) {
    typeSelect.value = 'Service';
  } else if (pageKey.indexOf('project') !== -1) {
    typeSelect.value = 'Project';
  } else if (pageKey === 'faq') {
    typeSelect.value = 'FAQPage';
  } else {
    typeSelect.value = 'Organization';
  }
  handleSchemaTypeChange();
  prefillSampleData();
  document.getElementById('schemaEditorBox').scrollIntoView({ behavior: 'smooth' });
}

// Category filter on top table
document.querySelectorAll('.schema-filter-btn').forEach(function(btn) {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.schema-filter-btn').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    var cat = btn.getAttribute('data-cat');
    document.querySelectorAll('.coverage-row').forEach(function(row) {
      if (cat === 'all' || row.getAttribute('data-cat') === cat) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
});

// Real-time table search
document.getElementById('schemaPageSearch').addEventListener('input', function(e) {
  var term = e.target.value.toLowerCase().trim();
  document.querySelectorAll('.coverage-row').forEach(function(row) {
    var txt = row.innerText.toLowerCase();
    row.style.display = txt.indexOf(term) !== -1 ? '' : 'none';
  });
});

// Run validation initially if textarea has content
if (document.getElementById('structuredDataInput').value.trim()) {
  validateJsonPayload();
} else {
  prefillSampleData();
}
</script>
