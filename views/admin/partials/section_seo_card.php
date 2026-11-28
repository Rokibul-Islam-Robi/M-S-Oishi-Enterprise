<?php
$seoItem = CorePageSeo::findByKey($sectionSeoKey ?? 'home');
if ($seoItem):
?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2><?= Helper::e($seoItem['page_label']) ?> — Page SEO &amp; Social Tags</h2>
    <a class="btn btn-outline btn-sm" href="<?= Helper::url($seoItem['route_path']) ?>" target="_blank">View Page &nearr;</a>
  </div>
  <form method="post" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="section" value="section_seo">
    <input type="hidden" name="seo_page_key" value="<?= Helper::e($seoItem['page_key']) ?>">
    <?php
      $seoBox = [
          'route_path' => $seoItem['route_path'] ?? '/',
          'meta_title' => $seoItem['meta_title'] ?? '',
          'meta_description' => $seoItem['meta_description'] ?? '',
          'meta_keywords' => $seoItem['meta_keywords'] ?? '',
          'og_title' => $seoItem['og_title'] ?? '',
          'og_description' => $seoItem['og_description'] ?? '',
          'og_image' => $seoItem['og_image'] ?? '',
          'robots_directive' => $seoItem['robots_directive'] ?? 'index, follow',
          'fallback_title' => ($seoItem['page_label'] ?? 'Page') . ' | M/S Oishi Enterprise',
          'fallback_description' => $seoItem['banner_subtitle'] ?? '',
      ];
      include __DIR__ . '/seo_box.php';
    ?>
    <button class="btn btn-primary" type="submit">Save <?= Helper::e($seoItem['page_label']) ?> SEO</button>
  </form>
</div>
<?php endif; ?>
