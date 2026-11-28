<?php
declare(strict_types=1);

class SeoController
{
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $seo = SeoSetting::current();
        $base = rtrim($seo['canonical_base_url'] ?: Helper::baseUrl(), '/');

        $urls = [
            ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $base . '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $base . '/services', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => $base . '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $base . '/clients', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $base . '/contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        foreach (Project::all(true) as $project) {
            $urls[] = [
                'loc' => $base . '/projects/' . $project['slug'],
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (Page::all(true) as $page) {
            if (!empty($page['no_index'])) {
                continue;
            }
            $urls[] = [
                'loc' => $base . '/' . $page['slug'],
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            echo "  <url>\n";
            echo '    <loc>' . Helper::e($u['loc']) . "</loc>\n";
            echo '    <changefreq>' . Helper::e($u['changefreq']) . "</changefreq>\n";
            echo '    <priority>' . Helper::e($u['priority']) . "</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        $seo = SeoSetting::current();
        $base = rtrim($seo['canonical_base_url'] ?: Helper::baseUrl(), '/');
        $content = trim((string) ($seo['robots_txt_content'] ?? "User-agent: *\nAllow: /\nDisallow: /admin/"));
        echo $content . "\n\nSitemap: " . $base . "/sitemap.xml\n";
    }
}
