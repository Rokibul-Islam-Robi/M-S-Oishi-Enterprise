<?php
$success = Helper::flash('success');
$error = Helper::flash('error');
$phone = $site['phone'] ?? '+880 1712 942593';
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
$email = $site['email'] ?? 'oishi.ent2014@gmail.com';
$headOffice = $site['head_office_address'] ?? 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206';
$regOffice = $site['registered_office_address'] ?? 'Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206';
$hours = $site['business_hours'] ?? 'Sunday – Thursday: 9:00 AM – 6:00 PM';
$mapUrl = $site['google_maps_embed_url'] ?? 'https://www.google.com/maps?q=ECB%20Chattar%2C%20Dhaka%20Cantonment%2C%20Dhaka-1206&output=embed';
$bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : '';
?>
<section class="page-banner banner-contact"<?= PageSectionColor::bannerAttr('contact', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>Contact</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: 'Contact Us') ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Reach out for civil construction, electrical infrastructure, solar, or specialist supply inquiries.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('contact', 'cards') ?>>
<div class="wrap section" style="padding-bottom:10px;">
  <div class="section-head-center" data-reveal="up" style="margin-bottom:30px;">
    <p class="section-kicker" data-reveal="down">DIRECT SUPPORT</p>
    <h2>Connect With Our Engineering &amp; Tender Desk</h2>
  </div>
  <div class="contact-quick-grid">
    <article class="cq-card cq-tone-1" data-reveal="left">
      <div class="cq-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      </div>
      <h3>Direct Phone &amp; Hours</h3>
      <p><a href="<?= Helper::e($telHref) ?>"><?= Helper::e($phone) ?></a></p>
      <small><?= Helper::e($hours) ?></small>
    </article>

    <article class="cq-card cq-tone-2" data-reveal="up" data-delay="90">
      <div class="cq-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
      </div>
      <h3>Official Email</h3>
      <p><a href="mailto:<?= Helper::e($email) ?>"><?= Helper::e($email) ?></a></p>
      <small>For Tenders, BOQs &amp; Institutional Supply</small>
    </article>

    <article class="cq-card cq-tone-3" data-reveal="right" data-delay="180">
      <div class="cq-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
      <h3>Dhaka Cantonment Offices</h3>
      <p>Wasi Tower, Flat 9-A, ECB Chattar</p>
      <small>Reg. Office: Road 05, House 36, Flat 7-B, Dhaka-1206</small>
    </article>
  </div>
</div>
</section>

<section class="section-band"<?= PageSectionColor::attr('contact', 'form_map') ?>>
<div class="wrap section">
  <div class="contact-arch-grid">
    <!-- Left: Dual Offices, Hours, Social & Google Map -->
    <div class="contact-info-col" data-reveal="left">
      <div class="contact-card-arch">
        <p class="section-kicker">CORPORATE OFFICES</p>
        <h2>Get in Touch</h2>
        <p class="section-intro">We welcome project tenders, institutional procurement, and engineering partnerships across Bangladesh.</p>

        <div class="contact-spec-list">
          <div class="spec-row">
            <small>Head Office</small>
            <strong><?= nl2br(Helper::e($headOffice)) ?></strong>
          </div>
          <div class="spec-row">
            <small>Registered Office</small>
            <strong><?= nl2br(Helper::e($regOffice)) ?></strong>
          </div>
          <div class="spec-row">
            <small>Phone</small>
            <strong><a href="<?= Helper::e($telHref) ?>"><?= Helper::e($phone) ?></a></strong>
          </div>
          <div class="spec-row">
            <small>Email</small>
            <strong><a href="mailto:<?= Helper::e($email) ?>"><?= Helper::e($email) ?></a></strong>
          </div>
          <div class="spec-row">
            <small>Business Hours</small>
            <strong><?= Helper::e($hours) ?></strong>
          </div>
        </div>
      </div>

      <div class="contact-map-card" data-reveal="up" data-delay="100">
        <iframe title="M/S Oishi Enterprise Office Location" src="<?= Helper::e($mapUrl) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    <!-- Right: Request a Project Inquiry (7 Fields) -->
    <div class="contact-form-card" data-reveal="right" data-delay="80">
      <p class="section-kicker">TENDERS &amp; CONSULTATIONS</p>
      <h2>Request a Project Inquiry</h2>
      <p class="section-intro" style="margin-bottom:20px;">Share your project scope, category, or tender attachment and our engineering team will respond promptly.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= Helper::e($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error"><?= Helper::e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= Helper::url('/contact') ?>" enctype="multipart/form-data">
        <?= Csrf::field() ?>
        <div class="contact-form-grid">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input class="form-control" type="text" id="name" name="name" placeholder="Your full name" required>
          </div>
          <div class="form-group">
            <label for="organization_designation">Organization / Designation</label>
            <input class="form-control" type="text" id="organization_designation" name="organization_designation" placeholder="Company or Agency &amp; Role">
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input class="form-control" type="email" id="email" name="email" placeholder="name@organization.com" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input class="form-control" type="text" id="phone" name="phone" placeholder="+880 1XXX-XXXXXX">
          </div>
          <div class="form-group">
            <label for="inquiry_type">Inquiry Type</label>
            <select class="form-control" id="inquiry_type" name="inquiry_type">
              <option value="Project Inquiry">Project Inquiry</option>
              <option value="Service Inquiry">Service Inquiry</option>
              <option value="Supply & Procurement">Supply &amp; Procurement</option>
              <option value="Partnership">Partnership / Joint Venture</option>
              <option value="General Inquiry">General Inquiry</option>
            </select>
          </div>
          <div class="form-group">
            <label for="project_category_location">Project Category / Location</label>
            <input class="form-control" type="text" id="project_category_location" name="project_category_location" placeholder="e.g. Substation / Dhaka">
          </div>
          <div class="form-group">
            <label for="estimated_budget">Estimated Budget (optional)</label>
            <input class="form-control" type="text" id="estimated_budget" name="estimated_budget" placeholder="e.g. 50 Lakh – 2 Crore TK">
          </div>
          <div class="form-group">
            <label for="attachment">Attachment (Tender / BOQ, optional)</label>
            <input class="form-control" type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
          </div>
          <div class="form-group full">
            <label for="message">Project Description *</label>
            <textarea class="form-control" id="message" name="message" style="min-height:115px;" placeholder="Describe scope, timeline, and technical requirements..." required></textarea>
          </div>
        </div>
        <button class="button" type="submit" style="width:100%;">Submit Project Inquiry &rarr;</button>
      </form>
    </div>
  </div>
</div>
</section>

<?php if (!empty($faqs)): ?>
<section class="shade"<?= PageSectionColor::attr('contact', 'hours_cta') ?>>
  <div class="wrap section">
    <div class="section-head-center">
      <p class="section-kicker" data-reveal="down">QUICK ANSWERS</p>
      <h2 data-reveal="up" data-delay="50">Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
        <article class="faq-item<?= $i === 0 ? ' is-open' : '' ?>" data-reveal="up" data-delay="<?= $i * 65 ?>">
          <button type="button" class="faq-q" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
            <span><small class="faq-cat"><?= Helper::e($f['category']) ?></small><?= Helper::e($f['question']) ?></span>
            <i class="faq-plus" aria-hidden="true"></i>
          </button>
          <div class="faq-a">
            <p><?= Helper::e($f['answer']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
