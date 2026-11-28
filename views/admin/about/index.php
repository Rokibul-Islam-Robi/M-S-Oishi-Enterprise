<?php
$iconChoices = ['calendar', 'layers', 'energy', 'trending', 'shield', 'award', 'check', 'hard-hat', 'briefcase', 'truck', 'users'];
$departments = ['Management', 'Civil Engineering', 'Electrical Engineering', 'IT & Accounts', 'Site Supervision'];
?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2>Company Overview, Vision &amp; Mission, and Section Headings</h2>
    <a class="btn btn-secondary btn-sm" href="<?= Helper::url('/about') ?>" target="_blank" rel="noopener">Preview /about &#8599;</a>
  </div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="overview_vision">
    <div class="form-grid">
      <div class="form-group">
        <label>Overview Kicker</label>
        <input class="form-control" type="text" name="about_overview_kicker" value="<?= Helper::e($site['about_overview_kicker'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Overview Heading</label>
        <input class="form-control" type="text" name="about_overview_heading" value="<?= Helper::e($site['about_overview_heading'] ?? '') ?>">
      </div>
      <div class="form-group full">
        <label>Company Overview Narrative</label>
        <textarea class="form-control" name="about_overview_text" style="min-height:92px;"><?= Helper::e($site['about_overview_text'] ?? '') ?></textarea>
      </div>
      <div class="form-group full">
        <label>Verified Credentials &amp; Office Highlights (separate items with <code>|</code>)</label>
        <textarea class="form-control" name="about_overview_highlights" style="min-height:74px;"><?= Helper::e($site['about_overview_highlights'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label>Vision Card Title</label>
        <input class="form-control" type="text" name="about_vision_title" value="<?= Helper::e($site['about_vision_title'] ?? 'Our Vision') ?>">
      </div>
      <div class="form-group">
        <label>Mission Card Title</label>
        <input class="form-control" type="text" name="about_mission_title" value="<?= Helper::e($site['about_mission_title'] ?? 'Our Mission') ?>">
      </div>
      <div class="form-group">
        <label>Vision Statement</label>
        <textarea class="form-control" name="about_vision_text" style="min-height:80px;"><?= Helper::e($site['about_vision_text'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Mission Statement</label>
        <textarea class="form-control" name="about_mission_text" style="min-height:80px;"><?= Helper::e($site['about_mission_text'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label>History Section Kicker</label>
        <input class="form-control" type="text" name="about_history_kicker" value="<?= Helper::e($site['about_history_kicker'] ?? 'OUR JOURNEY') ?>">
      </div>
      <div class="form-group">
        <label>History Section Title</label>
        <input class="form-control" type="text" name="about_history_title" value="<?= Helper::e($site['about_history_title'] ?? 'Company History & Growth Milestones') ?>">
      </div>
      <div class="form-group full">
        <label>History Section Intro</label>
        <input class="form-control" type="text" name="about_history_intro" value="<?= Helper::e($site['about_history_intro'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Core Values Kicker</label>
        <input class="form-control" type="text" name="about_values_kicker" value="<?= Helper::e($site['about_values_kicker'] ?? 'OPERATING PRINCIPLES') ?>">
      </div>
      <div class="form-group">
        <label>Core Values Title</label>
        <input class="form-control" type="text" name="about_values_title" value="<?= Helper::e($site['about_values_title'] ?? 'Our Core Values') ?>">
      </div>
      <div class="form-group full">
        <label>Core Values Intro</label>
        <input class="form-control" type="text" name="about_values_intro" value="<?= Helper::e($site['about_values_intro'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Why Choose Us Kicker</label>
        <input class="form-control" type="text" name="about_why_kicker" value="<?= Helper::e($site['about_why_kicker'] ?? 'THE OISHI ADVANTAGE') ?>">
      </div>
      <div class="form-group">
        <label>Why Choose Us Title</label>
        <input class="form-control" type="text" name="about_why_title" value="<?= Helper::e($site['about_why_title'] ?? 'Why Choose Us') ?>">
      </div>
      <div class="form-group full">
        <label>Why Choose Us Intro</label>
        <input class="form-control" type="text" name="about_why_intro" value="<?= Helper::e($site['about_why_intro'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Team Section Kicker</label>
        <input class="form-control" type="text" name="about_team_kicker" value="<?= Helper::e($site['about_team_kicker'] ?? 'ORGANIZATIONAL CAPABILITY') ?>">
      </div>
      <div class="form-group">
        <label>Team Section Title</label>
        <input class="form-control" type="text" name="about_team_title" value="<?= Helper::e($site['about_team_title'] ?? 'Our Leadership & Engineering Team') ?>">
      </div>
      <div class="form-group full">
        <label>Team Section Intro</label>
        <input class="form-control" type="text" name="about_team_intro" value="<?= Helper::e($site['about_team_intro'] ?? '') ?>">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Save About Overview &amp; Headings</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head"><h2>Add History Milestone / Core Value / Why Choose Us Card</h2></div>
  <form method="post">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="about_item_add">
    <div class="form-grid">
      <div class="form-group">
        <label>Section Type</label>
        <select class="form-control" name="section_type">
          <option value="history">Company History Milestone</option>
          <option value="core_value">Core Value</option>
          <option value="why_choose">Why Choose Us</option>
        </select>
      </div>
      <div class="form-group">
        <label>Icon Key</label>
        <select class="form-control" name="icon_key">
          <?php foreach ($iconChoices as $ic): ?>
            <option value="<?= Helper::e($ic) ?>"><?= Helper::e($ic) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Badge / Year / Number (e.g. 2003, 01, Own Fleet)</label>
        <input class="form-control" type="text" name="badge_text" placeholder="01">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="0">
      </div>
      <div class="form-group full">
        <label>Title</label>
        <input class="form-control" type="text" name="title" required>
      </div>
      <div class="form-group full">
        <label>Description</label>
        <textarea class="form-control" name="description" style="min-height:70px;" required></textarea>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Add About Item</button>
  </form>
</div>

<?php
$groups = [
    ['title' => 'Company History Milestones', 'items' => $historyItems],
    ['title' => 'Core Values (Integrity, Quality, Commitment, Safety, Professionalism, Accountability)', 'items' => $coreValues],
    ['title' => 'Why Choose Us Cards', 'items' => $whyChooseItems],
];
foreach ($groups as $g):
?>
<div class="adm-card">
  <div class="adm-card-head"><h2><?= Helper::e($g['title']) ?></h2></div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Badge</th>
          <th>Title</th>
          <th>Description</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($g['items'] as $item): ?>
        <tr>
          <td><?= (int) $item['sort_order'] ?></td>
          <td><span class="badge badge-muted"><?= Helper::e($item['badge_text'] ?: $item['icon_key']) ?></span></td>
          <td><strong><?= Helper::e($item['title']) ?></strong></td>
          <td><?= Helper::e($item['description']) ?></td>
          <td>
            <label class="switch">
              <input type="checkbox" class="js-toggle" data-entity="about_items" data-id="<?= (int) $item['id'] ?>" <?= !empty($item['is_active']) ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this item?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="section" value="about_item_delete">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endforeach; ?>

<div class="adm-card">
  <div class="adm-card-head"><h2>Our Team &amp; Personnel Directory</h2></div>
  <form method="post" enctype="multipart/form-data" style="margin-bottom:24px;">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="team_add">
    <div class="form-grid">
      <div class="form-group">
        <label>Full Name</label>
        <input class="form-control" type="text" name="name" required>
      </div>
      <div class="form-group">
        <label>Designation</label>
        <input class="form-control" type="text" name="designation" required>
      </div>
      <div class="form-group">
        <label>Department</label>
        <select class="form-control" name="department">
          <?php foreach ($departments as $dept): ?>
            <option value="<?= Helper::e($dept) ?>"><?= Helper::e($dept) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input class="form-control" type="number" name="sort_order" value="0">
      </div>
      <div class="form-group">
        <label>Portrait Photo (optional)</label>
        <input class="form-control" type="file" name="photo" accept="image/*">
      </div>
      <div class="form-group">
        <label>Short Bio / Role Summary</label>
        <input class="form-control" type="text" name="bio">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Add Team Member</button>
  </form>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Name</th>
          <th>Designation</th>
          <th>Department</th>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($teamMembers as $member): ?>
        <tr>
          <td><?= (int) $member['sort_order'] ?></td>
          <td><strong><?= Helper::e($member['name']) ?></strong></td>
          <td><?= Helper::e($member['designation']) ?></td>
          <td><span class="badge badge-muted"><?= Helper::e($member['department']) ?></span></td>
          <td>
            <label class="switch">
              <input type="checkbox" class="js-toggle" data-entity="team_members" data-id="<?= (int) $member['id'] ?>" <?= !empty($member['is_active']) ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Remove this team member?');" style="display:inline;">
              <?= Csrf::field() ?>
              <input type="hidden" name="section" value="team_delete">
              <input type="hidden" name="id" value="<?= (int) $member['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $sectionSeoKey = 'about'; include __DIR__ . '/../partials/section_seo_card.php'; ?>
