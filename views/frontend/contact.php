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
        <!-- Top Google Maps Search Bar & Office Switcher -->
        <div class="map-card-header">
          <div class="map-search-bar">
            <span class="map-search-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </span>
            <input type="text" id="map-search-input" class="map-search-input" value="M/S Oishi Enterprise • Wasi Tower, ECB Chattar" readonly aria-label="Google Maps Search">
            <button type="button" id="map-toggle-panel-btn" class="map-toggle-panel-btn" title="Toggle Place Details Panel" aria-label="Toggle Place Details Panel">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <span class="btn-text">Place Details</span>
            </button>
          </div>

          <div class="map-loc-tabs" role="tablist" aria-label="Select Office Location">
            <button type="button" class="map-tab active" data-map-key="head" aria-selected="true">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/></svg>
              Head Office
            </button>
            <button type="button" class="map-tab" data-map-key="reg" aria-selected="false">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
              Reg. Office
            </button>
          </div>
        </div>

        <div class="map-frame-wrapper" id="map-frame-wrapper">
          <!-- Google Maps Place Profile Card Overlay (Example Image Match) -->
          <aside class="gmap-place-card" id="gmap-place-card" aria-label="Google Maps Location Details">
            <!-- Collapse Handle Button -->
            <button type="button" class="gmap-card-collapse-btn" id="gmap-card-collapse-btn" title="Collapse place panel" aria-label="Collapse place panel">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <!-- Card Photo Header -->
            <div class="gmap-card-photo-wrap">
              <img id="gmap-card-img" src="<?= Helper::asset('assets/images/wasi-tower.jpg') ?>" alt="Wasi Tower - M/S Oishi Enterprise Head Office, ECB Chattar" loading="lazy">
              <div class="gmap-card-photo-overlay"></div>
              <span class="gmap-photo-badge"><i class="status-live-dot"></i> <span id="gmap-open-status">Open Now &bull; Closes 6 PM</span></span>
              <span class="gmap-photo-verified">Verified 1st Class Govt Contractor</span>
            </div>

            <!-- Card Content Body -->
            <div class="gmap-card-content">
              <!-- Identity -->
              <div class="gmap-card-title-group">
                <h3 id="gmap-place-name">M/S Oishi Enterprise &bull; Wasi Tower</h3>
                <p id="gmap-place-branch" class="gmap-branch-tag">Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206</p>
                <div class="gmap-rating-row">
                  <span class="gmap-rating-score">4.9</span>
                  <span class="gmap-stars" aria-label="5 stars">★★★★★</span>
                  <span class="gmap-reviews-count">(48)</span>
                  <span class="gmap-cat-dot">&bull;</span>
                  <span class="gmap-category-text" id="gmap-category-text">Govt Contractor &bull; Engineering Firm</span>
                </div>
              </div>

              <!-- Google Maps Tabs (Overview, Details, Reviews) -->
              <div class="gmap-pill-tabs">
                <button type="button" class="gmap-pill-tab active">Overview</button>
                <button type="button" class="gmap-pill-tab">Services</button>
                <button type="button" class="gmap-pill-tab">Enlistments</button>
              </div>

              <!-- Google Maps Round Action Buttons (Directions, Save, Nearby, Call, Share) -->
              <div class="gmap-action-buttons">
                <a id="gmap-act-directions" class="gmap-action-btn primary"
                   href="https://www.google.com/maps/dir/?api=1&amp;destination=Wasi+Tower,+ECB+Chattar,+Dhaka+Cantonment,+Dhaka-1206"
                   target="_blank" rel="noopener noreferrer" title="Get Directions in Google Maps">
                  <span class="gmap-btn-circle">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                  </span>
                  <span class="gmap-btn-label">Directions</span>
                </a>

                <button type="button" id="gmap-act-save" class="gmap-action-btn" title="Save this office">
                  <span class="gmap-btn-circle">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                  </span>
                  <span class="gmap-btn-label">Save</span>
                </button>

                <a id="gmap-act-nearby" class="gmap-action-btn"
                   href="https://www.google.com/maps/search/nearby+ECB+Chattar+Dhaka"
                   target="_blank" rel="noopener noreferrer" title="Explore Nearby on Google Maps">
                  <span class="gmap-btn-circle">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                  </span>
                  <span class="gmap-btn-label">Nearby</span>
                </a>

                <a id="gmap-act-call" class="gmap-action-btn" href="tel:+8801712942593" title="Call Office Phone">
                  <span class="gmap-btn-circle">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  </span>
                  <span class="gmap-btn-label">Call</span>
                </a>

                <button type="button" id="gmap-act-share" class="gmap-action-btn" title="Share Location">
                  <span class="gmap-btn-circle">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                  </span>
                  <span class="gmap-btn-label">Share</span>
                </button>
              </div>

              <!-- Google Maps Detailed Info Rows with Official Icons -->
              <div class="gmap-details-list">
                <!-- Address Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p id="gmap-detail-address">Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh.</p>
                  </div>
                  <button type="button" class="gmap-copy-btn" id="gmap-copy-addr-btn" title="Copy Address" aria-label="Copy address to clipboard">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                  </button>
                </div>

                <!-- Hours Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p><strong class="status-open-text">Open</strong> &bull; Closes 6:00 PM <span class="gmap-sub-hours">(Sun &ndash; Thu)</span></p>
                  </div>
                </div>

                <!-- Email / Web Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p><a id="gmap-detail-web" href="mailto:<?= Helper::e($email) ?>"><?= Helper::e($email) ?></a></p>
                  </div>
                </div>

                <!-- Phone Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p><a id="gmap-detail-phone" href="<?= Helper::e($telHref) ?>"><?= Helper::e($phone) ?></a></p>
                  </div>
                </div>

                <!-- Plus Code & Lat Long Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p id="gmap-detail-code">M/S Oishi Enterprise &bull; Wasi Tower &bull; 23.82257&deg; N, 90.39343&deg; E</p>
                  </div>
                </div>

                <!-- Enlistment Summary Row -->
                <div class="gmap-detail-item">
                  <span class="gmap-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4"/></svg>
                  </span>
                  <div class="gmap-detail-text">
                    <p id="gmap-detail-enlist">CAAB (A-Unltd), MES (Class B), DGDP, Bangladesh Navy, Mongla Port</p>
                  </div>
                </div>
              </div>
            </div>
          </aside>

          <!-- Re-open Floating Pill when panel is collapsed -->
          <button type="button" class="gmap-reopen-pill" id="gmap-reopen-pill" style="display:none;" title="Show Place Details">
            <span class="map-pulse-beacon" style="position:static;display:inline-block;margin-right:6px;"></span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>Show Place Details</span>
          </button>

          <!-- Google Maps Iframe -->
          <iframe id="contact-map-iframe"
                  title="M/S Oishi Enterprise - Wasi Tower, ECB Chattar, Dhaka Cantonment"
                  src="https://maps.google.com/maps?q=23.82257,90.39343+(M%2FS+Oishi+Enterprise+-+Wasi+Tower)&amp;hl=en&amp;z=17&amp;output=embed"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>

          <!-- Bottom Floating Quick Direct Actions -->
          <div class="map-floating-bar">
            <div class="map-floating-info">
              <span class="map-floating-building-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/></svg>
              </span>
              <span id="map-floating-address">Wasi Tower, Flat 9-A, ECB Chattar, Dhaka-1206</span>
            </div>
            <div class="map-floating-actions">
              <a id="map-dir-btn" class="map-btn map-btn-dir"
                 href="https://www.google.com/maps/dir/?api=1&amp;destination=23.82257,90.39343"
                 target="_blank" rel="noopener noreferrer" title="Get direct turn-by-turn directions to Wasi Tower in Google Maps">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polygon points="3 11 22 2 13 21 11 13 3 11"/>
                </svg>
                Get Directions
              </a>
              <a id="map-view-btn" class="map-btn map-btn-view"
                 href="https://www.google.com/maps/place/23.82257,90.39343/@23.82257,90.39343,17z/"
                 target="_blank" rel="noopener noreferrer" title="Open full interactive map for Wasi Tower in Google Maps">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                </svg>
                Open in Maps
              </a>
            </div>
          </div>
        </div>

        <!-- Custom Toast Notification -->
        <div class="gmap-toast" id="gmap-toast" role="status" aria-live="polite"></div>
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
