<?php
declare(strict_types=1);

class Seo
{
    public static function resolve(array $seoSettings, array $siteSettings, array $overrides = []): array
    {
        $baseUrl = rtrim($seoSettings['canonical_base_url'] ?: Helper::baseUrl(), '/');
        $currentPath = Helper::currentRoute();
        $canonical = $overrides['canonical_url'] ?? ($baseUrl . ($currentPath === '/' ? '/' : $currentPath));

        $title = trim((string) ($overrides['meta_title'] ?? ''));
        if ($title === '') {
            $title = $seoSettings['default_meta_title'] ?: ($siteSettings['company_name'] ?? 'M/S Oishi Enterprise');
        }

        $description = trim((string) ($overrides['meta_description'] ?? ''));
        if ($description === '') {
            $description = (string) ($seoSettings['default_meta_description'] ?? '');
        }

        $keywords = trim((string) ($overrides['meta_keywords'] ?? ''));
        if ($keywords === '') {
            $keywords = (string) ($seoSettings['default_meta_keywords'] ?? '');
        }

        $ogImage = trim((string) ($overrides['og_image'] ?? ''));
        if ($ogImage === '') {
            $ogImage = (string) ($seoSettings['og_image'] ?? 'assets/images/building-restored.jpg');
        }
        if ($ogImage !== '' && !preg_match('#^https?://#i', $ogImage)) {
            $ogImage = $baseUrl . '/' . ltrim($ogImage, '/');
        }

        $ogTitle = trim((string) ($overrides['og_title'] ?? ''));
        if ($ogTitle === '') {
            $ogTitle = $title;
        }

        $ogDescription = trim((string) ($overrides['og_description'] ?? ''));
        if ($ogDescription === '') {
            $ogDescription = $description;
        }

        $robots = !empty($overrides['no_index'])
            ? 'noindex, nofollow'
            : (trim((string) ($overrides['robots_directive'] ?? '')) ?: ($seoSettings['robots_directive'] ?: 'index, follow'));

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_type' => $overrides['og_type'] ?? 'website',
            'twitter_card' => $seoSettings['twitter_card'] ?: 'summary_large_image',
            'robots' => $robots,
            'google_verification' => $seoSettings['google_verification'] ?? '',
            'google_analytics_id' => $seoSettings['google_analytics_id'] ?? '',
            'schema_org_type' => $seoSettings['schema_org_type'] ?: 'Organization',
            'schema_json' => $overrides['schema_json'] ?? null,
        ];
    }
}
