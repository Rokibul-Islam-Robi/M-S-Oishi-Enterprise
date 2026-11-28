<?php $bannerBg = !empty($corePage['banner_image']) ? Helper::asset($corePage['banner_image']) : ''; ?>
<section class="page-banner banner-about"<?= PageSectionColor::bannerAttr('faq', 'banner', $bannerBg) ?>>
  <div class="wrap">
    <div class="breadcrumb" data-reveal="down"><a href="<?= Helper::url('/') ?>">Home</a> / <span>FAQ</span></div>
    <h1 data-reveal="up" data-delay="60"><?= Helper::e(($corePage['banner_title'] ?? '') ?: 'Frequently Asked Questions') ?></h1>
    <p data-reveal="up" data-delay="120"><?= Helper::e(($corePage['banner_subtitle'] ?? '') ?: 'Clear answers on our engineering services, government enlistments, project inquiries, and tender quotations.') ?></p>
  </div>
</section>

<section class="section-band"<?= PageSectionColor::attr('faq', 'accordion') ?>>
<div class="wrap section">
  <div class="faq-list">
    <?php foreach ($faqs as $i => $f): ?>
      <article class="faq-item<?= $i === 0 ? ' is-open' : '' ?>" data-reveal="up" data-delay="<?= $i * 75 ?>">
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

  <div class="team-field-banner" data-reveal="up" data-delay="140" style="margin-top:38px; justify-content:space-between; flex-wrap:wrap;">
    <div>
      <strong>Need a Custom Quotation or Tender Consultation?</strong>
      <p>Submit your project scope, BOQ, or tender documents directly through our Request a Project Inquiry form.</p>
    </div>
    <a class="btn-solid" href="<?= Helper::url('/contact') ?>">Submit Project Inquiry &rarr;</a>
  </div>
</div>
</section>
