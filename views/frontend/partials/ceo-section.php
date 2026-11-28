<?php
$rawQuote = trim((string) ($site['ceo_quote'] ?? ''), " \t\n\r\0\x0B\"'“”");
$ceoPageKey = $ceoPageKey ?? 'home';
?>
<section<?= !empty($ceoSectionId) ? ' id="' . Helper::e($ceoSectionId) . '"' : '' ?> class="section-band"<?= PageSectionColor::attr($ceoPageKey, 'ceo') ?>>
<div class="wrap section ceo-overlap-wrap">
  <div class="ceo-overlap-media">
    <div class="ceo-portrait-frame">
      <img src="<?= Helper::e(Helper::asset($site['ceo_image'] ?? 'assets/images/ceo.jpg')) ?>" loading="lazy" alt="<?= Helper::e($site['ceo_name'] ?? 'CEO') ?>">
      <div class="ceo-portrait-overlay">
        <span class="ceo-pill">LEADERSHIP &amp; VISION</span>
        <strong><?= Helper::e($site['ceo_name'] ?? 'Md. Hossen (Mijan)') ?></strong>
        <small><?= Helper::e($site['ceo_title'] ?? 'Founder & CEO, M/S Oishi Enterprise') ?></small>
      </div>
    </div>
  </div>

  <div class="ceo-overlap-card" data-reveal="right" data-delay="120">
    <h2 data-reveal="up" data-delay="60"><?= Helper::e($site['ceo_heading'] ?? 'A Message From The Founder & CEO') ?></h2>
    <p class="ceo-overlap-bio" data-reveal="up" data-delay="130"><?= Helper::e($site['ceo_bio'] ?? '') ?></p>
    <blockquote class="ceo-overlap-quote" data-reveal="up" data-delay="200">
      <?= Helper::e($rawQuote) ?>
    </blockquote>
    <div class="ceo-overlap-foot" data-reveal="up" data-delay="260">
      <span class="ceo-overlap-sign"><?= Helper::e($site['ceo_name'] ?? 'Md. Hossen (Mijan)') ?></span>
    </div>
  </div>
</div>
</section>
