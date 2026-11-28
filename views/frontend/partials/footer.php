<?php
$companyName = $site['company_name'] ?? 'M/S Oishi Enterprise';
$headOffice = $site['head_office_address'] ?? 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh.';
$regOffice = $site['registered_office_address'] ?? 'Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206, Bangladesh.';
$phone = '01712-942593';
$telHref = 'tel:+8801712942593';
$email = 'oishi.ent2014@gmail.com';
$foundingYear = (int) ($site['founding_year'] ?? 2002);
$expYears = max(0, (int) date('Y') - $foundingYear);
$rawFooterLogo = trim((string) ($site['footer_logo_path'] ?? ''));
$useCustomFooterLogo = $rawFooterLogo !== '' && $rawFooterLogo !== 'assets/images/logo-footer.png';
$footerLogo = $useCustomFooterLogo ? Helper::asset($rawFooterLogo) : '';
$footerTagline = $site['tagline'] ?? '(1st Class Govt. Contractor, All Kinds of Imports & Local Purchase Supplier)';
$copyrightText = $site['copyright_text'] ?? 'All rights reserved.';
$developedBy = $site['developed_by_text'] ?? 'COGNOVA IT';
$footerServices = array_slice(Service::all(true), 0, 6);
?>
<div class="footer-wrapper">
  <div class="wrap footer-cta-wrap" data-reveal="up">
    <div class="footer-cta">
      <div class="footer-cta-copy">
        <h3>Have a project in mind?</h3>
        <p>Talk to us about your construction, electrical or supply needs.</p>
      </div>
      <div class="footer-cta-actions">
        <a class="cta-btn-white" href="<?= Helper::e($telHref) ?>">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>Call us now</span>
        </a>
        <a class="cta-btn-outline" href="mailto:<?= Helper::e($email) ?>">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          <span>Send an email</span>
        </a>
      </div>
    </div>
  </div>

  <footer id="contact" class="footer">
    <div class="wrap footer-grid">
      <div class="footer-brand" data-reveal="up">
        <a class="footer-logo-original" href="<?= Helper::url('/') ?>" aria-label="<?= Helper::e($companyName) ?>">
          <?php if ($useCustomFooterLogo): ?>
            <img src="<?= Helper::e($footerLogo) ?>" alt="<?= Helper::e($companyName) ?>">
          <?php else: ?>
            <span class="brand-lockup brand-lockup-footer">
              <svg class="brand-triangle" viewBox="0 0 120 112" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <polygon points="56,4 8,100 18,100 10,108 112,108 69,20 65,28 56,4" fill="var(--wine)" />
                <text x="27" y="76" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="700" font-size="42">O</text>
                <text x="58" y="92" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="700" font-size="38">E</text>
                <text x="60" y="104.5" text-anchor="middle" fill="#ffffff" font-family="Georgia, 'Times New Roman', serif" font-weight="600" font-size="8.2" letter-spacing="0.4">OISHI ENTERPRISE</text>
              </svg>
              <span class="brand-text">
                <strong class="brand-name brand-name-footer"><?= Helper::e($companyName) ?></strong>
                <small class="brand-sub brand-sub-footer"><?= Helper::e($footerTagline) ?></small>
              </span>
            </span>
          <?php endif; ?>
        </a>
        <p><?= Helper::e($site['footer_about'] ?? 'Government contractor and supplier in Bangladesh.') ?> <?= Helper::e($site['hero_intro'] ?? '') ?></p>
        <span class="footer-exp-pill"><?= $expYears ?>+ years of experience</span>
      </div>

      <div data-reveal="up" data-delay="70">
        <p class="footer-col-title">Quick Links</p>
        <?php if (!empty($footerMenus)): ?>
          <div class="footer-nav">
            <?php foreach ($footerMenus as $fMenu): ?>
              <?php
                $isFDownload = str_contains($fMenu['url'], 'download') || stripos($fMenu['label'], 'download') !== false;
                $fTarget = (!$isFDownload && ($fMenu['target'] ?? '_self') === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : '';
                $fDlAttr = $isFDownload ? ' download="M-S-Oishi-Enterprise-Company-Profile.pdf"' : '';
              ?>
              <a href="<?= Helper::e(Helper::url($fMenu['url'])) ?>"<?= $fTarget ?><?= $fDlAttr ?>><?= Helper::e($fMenu['label']) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div data-reveal="up" data-delay="140">
        <p class="footer-col-title">Our Services</p>
        <div class="footer-nav">
          <?php foreach ($footerServices as $fSvc): ?>
            <a href="<?= Helper::url('/services/' . ($fSvc['slug'] ?? '')) ?>"><?= Helper::e($fSvc['title']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div id="contact-details" data-reveal="up" data-delay="210">
        <p class="footer-col-title">Get In Touch</p>
        <address class="footer-address">
          <div class="footer-contact-row">
            <span class="footer-icon-badge" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div class="footer-contact-info">
              <small class="footer-contact-type">Head Office:</small>
              <span><?= Helper::e($headOffice) ?></span>
            </div>
          </div>
          <div class="footer-contact-row">
            <span class="footer-icon-badge" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M8 10h.01"/><path d="M16 10h.01"/></svg>
            </span>
            <div class="footer-contact-info">
              <small class="footer-contact-type">Registered Office:</small>
              <span><?= Helper::e($regOffice) ?></span>
            </div>
          </div>
          <div class="footer-contact-row">
            <span class="footer-icon-badge" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <div class="footer-contact-info">
              <small class="footer-contact-type">Mobile:</small>
              <div class="footer-phones-grid">
                <a href="tel:+8801712942593">01712-942593</a>, <a href="tel:+8801913038272">01913-038272</a><br>
                <a href="tel:+8801686907759">01686-907759</a>, <a href="tel:+8801822211372">01822-211372</a>
              </div>
            </div>
          </div>
          <div class="footer-contact-row">
            <span class="footer-icon-badge" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <div class="footer-contact-info">
              <small class="footer-contact-type">Email:</small>
              <div class="footer-emails-grid">
                <a href="mailto:oishi.ent2014@gmail.com">oishi.ent2014@gmail.com</a><br>
                <a href="mailto:oishi.ent2008@yahoo.com">oishi.ent2008@yahoo.com</a>
              </div>
            </div>
          </div>
        </address>
        <?php
          $socials = [
              ['key' => 'facebook_url', 'label' => 'Facebook', 'svg' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>'],
              ['key' => 'twitter_url', 'label' => 'X (Twitter)', 'svg' => '<path d="M4 4l11.733 16h4.267l-11.733-16zM4 20l6.768-6.768m2.464-2.464L20 4"/>'],
              ['key' => 'linkedin_url', 'label' => 'LinkedIn', 'svg' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>'],
              ['key' => 'pinterest_url', 'label' => 'Pinterest', 'svg' => '<circle cx="12" cy="12" r="10"/><path d="M8.5 12a3.5 3.5 0 1 0 6.5 1.5c0-2-1.5-3.5-3.5-3.5a3.5 3.5 0 0 0-3.5 3.5c0 .7.3 1.4.8 1.8"/><path d="M10.5 14L9 20"/>'],
              ['key' => 'telegram_url', 'label' => 'Telegram', 'svg' => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>'],
          ];
        ?>
        <div class="footer-social" aria-label="Social Media Links">
          <?php foreach ($socials as $soc): ?>
            <?php $href = trim((string) ($site[$soc['key']] ?? '')) ?: '#'; ?>
            <a class="footer-social-btn" href="<?= Helper::e($href) ?>"<?= $href !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="<?= Helper::e($soc['label']) ?>" title="<?= Helper::e($soc['label']) ?>">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $soc['svg'] ?></svg>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="wrap footline">
      <span>&copy; <?= date('Y') ?> <?= Helper::e($companyName) ?>. <?= Helper::e($copyrightText) ?></span>
      <div class="footline-right">
        <span class="dev-credit">Developed by <a href="https://cognovait.com/" target="_blank" rel="noopener noreferrer" style="color:inherit; text-decoration:none;"><strong><?= Helper::e($developedBy) ?></strong></a></span>
        <a class="back-top-group" href="#home" aria-label="Back to top">
          <span class="back-top-arrow" aria-hidden="true">&uarr;</span>
        </a>
      </div>
    </div>
  </footer>
</div>
