<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $site = SiteSetting::allMap();
        $theme = ThemeSetting::current();
        $seoSettings = SeoSetting::current();
        $headerMenus = Menu::byLocation('header', true);
        $footerMenus = Menu::byLocation('footer', true);

        $sliders = Slider::all(true);
        $metrics = Metric::all(true);
        $clients = Client::all(true);
        $capabilities = Capability::all(true);
        $objectives = Objective::all(true);
        $services = Service::all(true);
        $completedProjects = Project::byStatus('completed', true);
        $ongoingProjects = Project::byStatus('ongoing', true);

        $foundingYear = (int) ($site['founding_year'] ?? 2002);
        $yearsOfExperience = max(0, (int) date('Y') - $foundingYear);

        $corePage = CorePageSeo::findByKey('home') ?: [];
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
            'url' => Helper::baseUrl() . '/',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => Helper::baseUrl() . '/projects?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        $seo = Seo::resolve($seoSettings, $site, [
            'meta_title' => $corePage['meta_title'] ?? '',
            'meta_description' => $corePage['meta_description'] ?? '',
            'meta_keywords' => $corePage['meta_keywords'] ?? '',
            'og_title' => $corePage['og_title'] ?? '',
            'og_description' => $corePage['og_description'] ?? '',
            'og_image' => $corePage['og_image'] ?? '',
            'robots_directive' => $corePage['robots_directive'] ?? '',
            'schema_json' => $homeSchema,
        ]);

        Helper::render('frontend/home', compact(
            'site',
            'theme',
            'seo',
            'headerMenus',
            'footerMenus',
            'sliders',
            'metrics',
            'clients',
            'capabilities',
            'objectives',
            'services',
            'completedProjects',
            'ongoingProjects',
            'yearsOfExperience'
        ), 'layouts/frontend');
    }
}
