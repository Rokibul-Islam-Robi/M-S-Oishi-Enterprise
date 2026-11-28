<?php
declare(strict_types=1);

class PageController
{
    private function sharedData(array $seoOverrides = []): array
    {
        $site = SiteSetting::allMap();
        $theme = ThemeSetting::current();
        $seoSettings = SeoSetting::current();
        $headerMenus = Menu::byLocation('header', true);
        $footerMenus = Menu::byLocation('footer', true);
        $seo = Seo::resolve($seoSettings, $site, $seoOverrides);

        return compact('site', 'theme', 'seo', 'headerMenus', 'footerMenus');
    }

    private function coreSeoData(string $key, array $site, array $fallbacks = []): array
    {
        $core = CorePageSeo::findByKey($key) ?: [];
        $data = $this->sharedData([
            'meta_title' => ($core['meta_title'] ?? '') ?: ($fallbacks['meta_title'] ?? ''),
            'meta_description' => ($core['meta_description'] ?? '') ?: ($fallbacks['meta_description'] ?? ''),
            'meta_keywords' => $core['meta_keywords'] ?? '',
            'og_title' => $core['og_title'] ?? '',
            'og_description' => $core['og_description'] ?? '',
            'og_image' => $core['og_image'] ?? '',
            'robots_directive' => $core['robots_directive'] ?? '',
            'schema_json' => $fallbacks['schema_json'] ?? null,
        ]);
        $data['corePage'] = $core;
        return $data;
    }

    public function about(): void
    {
        $site = SiteSetting::allMap();
        $objectives = Objective::all(true);
        $metrics = Metric::all(true);
        $historyItems = AboutItem::byType('history', true);
        $coreValues = AboutItem::byType('core_value', true);
        $whyChooseItems = AboutItem::byType('why_choose', true);
        $teamMembers = TeamMember::all(true);
        $departments = TeamMember::departments(true);
        $foundingYear = (int) ($site['founding_year'] ?? 2003);
        $yearsOfExperience = max(0, (int) date('Y') - $foundingYear);

        $aboutSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => 'About Us | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'description' => $site['about_overview_text'] ?? ($site['ceo_bio'] ?? ''),
            'url' => Helper::baseUrl() . '/about',
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
                'foundingDate' => (string) ($site['founding_year'] ?? '2002'),
                'url' => Helper::baseUrl(),
            ],
        ];

        $data = $this->coreSeoData('about', $site, [
            'meta_title' => 'About Us | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => $site['about_overview_text'] ?? ($site['ceo_bio'] ?? ''),
            'schema_json' => $aboutSchema,
        ]);

        Helper::render('frontend/about', array_merge($data, compact(
            'objectives',
            'metrics',
            'historyItems',
            'coreValues',
            'whyChooseItems',
            'teamMembers',
            'departments',
            'yearsOfExperience'
        )), 'layouts/frontend');
    }

    public function services(): void
    {
        $site = SiteSetting::allMap();
        $services = Service::all(true);
        $serviceGroups = Service::groups(true);
        $capabilities = Capability::all(true);

        $serviceListSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Services & Capabilities | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'url' => Helper::baseUrl() . '/services',
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => array_map(static function (array $s, int $i): array {
                    return [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'item' => [
                            '@type' => 'Service',
                            'name' => $s['title'],
                            'url' => Helper::baseUrl() . '/services/' . $s['slug'],
                        ],
                    ];
                }, $services, array_keys($services)),
            ],
        ];

        $data = $this->coreSeoData('services', $site, [
            'meta_title' => 'Services & Capabilities | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => $site['services_intro'] ?? '',
            'schema_json' => $serviceListSchema,
        ]);

        Helper::render('frontend/services', array_merge($data, compact('services', 'serviceGroups', 'capabilities')), 'layouts/frontend');
    }

    public function serviceDetail(string $slug): void
    {
        $service = Service::findBySlug($slug, true);
        if (!$service) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $site = SiteSetting::allMap();
        $relatedProjects = array_slice(Project::all(true), 0, 3);
        $otherServices = array_values(array_filter(
            Service::all(true),
            static fn(array $s): bool => (int) $s['id'] !== (int) $service['id']
        ));
        $otherServices = array_slice($otherServices, 0, 4);

        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['title'],
            'serviceType' => $service['category_group'] ?: $service['title'],
            'description' => $service['meta_description'] ?: $service['short_description'],
            'provider' => [
                '@type' => 'Organization',
                'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
                'url' => Helper::baseUrl(),
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Bangladesh',
            ],
            'url' => Helper::baseUrl() . '/services/' . $service['slug'],
        ];
        if (!empty($service['image_path'])) {
            $serviceSchema['image'] = Helper::baseUrl() . '/' . ltrim($service['image_path'], '/');
        }

        $data = $this->sharedData([
            'meta_title' => ($service['meta_title'] ?? '') ?: ($service['title'] . ' | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise')),
            'meta_description' => ($service['meta_description'] ?? '') ?: $service['short_description'],
            'meta_keywords' => $service['meta_keywords'] ?? '',
            'og_title' => $service['og_title'] ?? '',
            'og_description' => $service['og_description'] ?? '',
            'og_image' => ($service['og_image'] ?? '') ?: ($service['image_path'] ?? ''),
            'robots_directive' => $service['robots_directive'] ?? '',
            'og_type' => 'article',
            'schema_json' => $serviceSchema,
        ]);

        Helper::render('frontend/service-detail', array_merge($data, compact('service', 'relatedProjects', 'otherServices')), 'layouts/frontend');
    }

    public function projects(): void
    {
        $site = SiteSetting::allMap();
        $allProjects = Project::all(true);
        $projectCategories = Project::categories(true);
        $projectYears = Project::years(true);
        $projectLocations = Project::locations(true);

        $projectsSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Projects Portfolio | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'url' => Helper::baseUrl() . '/projects',
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => array_map(static function (array $p, int $i): array {
                    return [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'item' => [
                            '@type' => 'CreativeWork',
                            'name' => $p['title'],
                            'url' => Helper::baseUrl() . '/projects/' . $p['slug'],
                        ],
                    ];
                }, $allProjects, array_keys($allProjects)),
            ],
        ];

        $data = $this->coreSeoData('projects', $site, [
            'meta_title' => 'Projects Portfolio | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Explore completed and ongoing civil, electrical, road lighting, and supply projects by M/S Oishi Enterprise.',
            'schema_json' => $projectsSchema,
        ]);

        Helper::render('frontend/projects', array_merge($data, compact('allProjects', 'projectCategories', 'projectYears', 'projectLocations')), 'layouts/frontend');
    }

    public function projectDetail(string $slug): void
    {
        $project = Project::findBySlug($slug, true);
        if (!$project) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $site = SiteSetting::allMap();
        $gallery = ProjectImage::byProject((int) $project['id']);
        $relatedProjects = array_values(array_filter(
            Project::all(true),
            static fn(array $p): bool => (int) $p['id'] !== (int) $project['id']
        ));
        $relatedProjects = array_slice($relatedProjects, 0, 3);

        $projectSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project['title'],
            'description' => $project['meta_description'] ?: $project['short_description'],
            'creator' => [
                '@type' => 'Organization',
                'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
            ],
            'url' => Helper::baseUrl() . '/projects/' . $project['slug'],
        ];
        if (!empty($project['location'])) {
            $projectSchema['locationCreated'] = ['@type' => 'Place', 'name' => $project['location']];
        }
        if (!empty($project['completion_year'])) {
            $projectSchema['datePublished'] = (string) $project['completion_year'];
        }
        if (!empty($project['thumbnail_path'])) {
            $projectSchema['image'] = Helper::baseUrl() . '/' . ltrim($project['thumbnail_path'], '/');
        }

        $data = $this->sharedData([
            'meta_title' => $project['meta_title'] ?: ($project['title'] . ' | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise')),
            'meta_description' => $project['meta_description'] ?: $project['short_description'],
            'meta_keywords' => $project['meta_keywords'] ?? '',
            'og_title' => $project['og_title'] ?? '',
            'og_description' => $project['og_description'] ?? '',
            'og_image' => ($project['og_image'] ?? '') ?: ($project['thumbnail_path'] ?: ''),
            'robots_directive' => $project['robots_directive'] ?? '',
            'og_type' => 'article',
            'schema_json' => $projectSchema,
        ]);

        Helper::render('frontend/project-detail', array_merge($data, compact('project', 'gallery', 'relatedProjects')), 'layouts/frontend');
    }

    public function gallery(): void
    {
        $site = SiteSetting::allMap();
        $projectPhotos = Database::fetchAll(
            'SELECT pi.*, p.title AS project_title, p.slug AS project_slug, p.category AS project_category
             FROM project_images pi
             INNER JOIN projects p ON p.id = pi.project_id
             WHERE p.is_active = 1
             ORDER BY pi.sort_order ASC, pi.id DESC'
        );
        $galleryProjectCats = array_values(array_unique(array_filter(array_column($projectPhotos, 'project_category'))));
        $equipment = Equipment::all(true);
        $equipmentCategories = Equipment::categories(true);

        $gallerySchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => 'Project & Equipment Gallery | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'description' => 'Project photographs and company-owned construction equipment fleet of M/S Oishi Enterprise.',
            'url' => Helper::baseUrl() . '/gallery',
            'associatedMedia' => array_map(static function (array $p): array {
                return [
                    '@type' => 'ImageObject',
                    'name' => $p['caption'] ?: ($p['project_title'] ?? 'Project Photo'),
                    'contentUrl' => Helper::baseUrl() . '/' . ltrim($p['image_path'], '/'),
                ];
            }, array_slice($projectPhotos, 0, 20)),
        ];

        $data = $this->coreSeoData('gallery', $site, [
            'meta_title' => 'Project & Equipment Gallery | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Project photographs and company-owned construction equipment fleet of M/S Oishi Enterprise.',
            'schema_json' => $gallerySchema,
        ]);

        Helper::render('frontend/gallery', array_merge($data, compact('projectPhotos', 'galleryProjectCats', 'equipment', 'equipmentCategories')), 'layouts/frontend');
    }

    public function news(): void
    {
        $site = SiteSetting::allMap();
        $posts = NewsPost::all(true);

        $newsSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => 'News & Updates | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'description' => 'Latest company announcements and project updates from M/S Oishi Enterprise.',
            'url' => Helper::baseUrl() . '/news',
            'blogPost' => array_map(static function (array $post) use ($site): array {
                return [
                    '@type' => 'BlogPosting',
                    'headline' => $post['title'],
                    'description' => $post['summary'] ?? '',
                    'datePublished' => $post['published_date'] ?? '',
                    'author' => [
                        '@type' => 'Organization',
                        'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
                    ],
                ];
            }, array_slice($posts, 0, 15)),
        ];

        $data = $this->coreSeoData('news', $site, [
            'meta_title' => 'News & Updates | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Latest company announcements and project updates from M/S Oishi Enterprise.',
            'schema_json' => $newsSchema,
        ]);

        Helper::render('frontend/news', array_merge($data, compact('posts')), 'layouts/frontend');
    }

    public function faq(): void
    {
        $site = SiteSetting::allMap();
        $faqs = Faq::all(true);

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static function (array $f): array {
                return [
                    '@type' => 'Question',
                    'name' => $f['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['answer'],
                    ],
                ];
            }, $faqs),
        ];

        $data = $this->coreSeoData('faq', $site, [
            'meta_title' => 'Frequently Asked Questions | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Answers on M/S Oishi Enterprise services, enlistments, project inquiries, and quotations.',
            'schema_json' => $faqSchema,
        ]);

        Helper::render('frontend/faq', array_merge($data, compact('faqs')), 'layouts/frontend');
    }

    public function clients(): void
    {
        $site = SiteSetting::allMap();
        $clients = Client::all(true);
        $sectors = array_values(array_unique(array_filter(array_column($clients, 'sector'))));

        $clientsSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Clients & Organizations | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'description' => 'Government, defense, and institutional organizations served by M/S Oishi Enterprise across Bangladesh.',
            'url' => Helper::baseUrl() . '/clients',
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => array_map(static function (array $c, int $i): array {
                    return [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'item' => [
                            '@type' => 'Organization',
                            'name' => $c['name'],
                        ],
                    ];
                }, $clients, array_keys($clients)),
            ],
        ];

        $data = $this->coreSeoData('clients', $site, [
            'meta_title' => 'Clients & Organizations | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Government, defense, and institutional organizations served by M/S Oishi Enterprise across Bangladesh.',
            'schema_json' => $clientsSchema,
        ]);

        Helper::render('frontend/clients', array_merge($data, compact('clients', 'sectors')), 'layouts/frontend');
    }

    public function contact(): void
    {
        $site = SiteSetting::allMap();
        $faqs = Faq::all(true);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $name = trim((string) ($_POST['name'] ?? ''));
            $org = trim((string) ($_POST['organization_designation'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $type = trim((string) ($_POST['inquiry_type'] ?? 'Project Inquiry'));
            $catLoc = trim((string) ($_POST['project_category_location'] ?? ''));
            $budget = trim((string) ($_POST['estimated_budget'] ?? ''));
            $subject = trim((string) ($_POST['subject'] ?? ''));
            $message = trim((string) ($_POST['message'] ?? ''));

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
                Helper::flash('error', 'Please fill in your name, a valid email address, and project description.');
                Helper::redirect('/contact');
            }

            try {
                $attachmentPath = null;
                if (!empty($_FILES['attachment']['name'])) {
                    $attachmentPath = Upload::attachment($_FILES['attachment'], 'inquiries');
                }
                Inquiry::create([
                    'name' => $name,
                    'organization_designation' => $org ?: null,
                    'email' => $email,
                    'phone' => $phone,
                    'inquiry_type' => $type ?: 'Project Inquiry',
                    'project_category_location' => $catLoc ?: null,
                    'estimated_budget' => $budget ?: null,
                    'subject' => $subject !== '' ? $subject : ($type . ($catLoc ? ' — ' . $catLoc : '')),
                    'message' => $message,
                    'attachment_path' => $attachmentPath,
                ]);
                Helper::flash('success', 'Thank you! Your project inquiry has been received. Our engineering team will contact you shortly.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/contact');
        }

        $contactSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact Us | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'description' => 'Get in touch with M/S Oishi Enterprise for engineering, construction, electrical, and supply tenders or inquiries.',
            'url' => Helper::baseUrl() . '/contact',
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
                'telephone' => $site['phone'] ?? '',
                'email' => $site['email'] ?? '',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => str_replace("\n", ', ', $site['office_address'] ?? ''),
                    'addressCountry' => 'BD',
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => $site['phone'] ?? '',
                    'email' => $site['email'] ?? '',
                    'contactType' => 'customer service',
                    'areaServed' => 'BD',
                ],
            ],
        ];

        $data = $this->coreSeoData('contact', $site, [
            'meta_title' => 'Contact Us | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'meta_description' => 'Get in touch with M/S Oishi Enterprise for engineering, construction, electrical, and supply tenders or inquiries.',
            'schema_json' => $contactSchema,
        ]);

        Helper::render('frontend/contact', array_merge($data, compact('faqs')), 'layouts/frontend');
    }

    public function downloadProfile(): void
    {
        $possiblePaths = [
            __DIR__ . '/../../Profile Book.pdf',
            __DIR__ . '/../../uploads/documents/Profile-Book.pdf',
            __DIR__ . '/../../uploads/documents/Profile Book.pdf',
        ];
        $target = null;
        foreach ($possiblePaths as $path) {
            if (is_file($path)) {
                $target = $path;
                break;
            }
        }
        if (!$target) {
            http_response_code(404);
            echo 'Profile PDF document not found.';
            return;
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="M-S-Oishi-Enterprise-Company-Profile.pdf"');
        header('Content-Length: ' . (string) filesize($target));
        header('Cache-Control: public, max-age=86400');
        header('Accept-Ranges: bytes');
        readfile($target);
        exit;
    }

    public function dynamicPage(string $slug): void
    {
        $page = Page::findBySlug($slug, true);
        if (!$page) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $site = SiteSetting::allMap();
        $pageUrl = Helper::baseUrl() . '/' . ltrim($page['slug'], '/');
        $pageTitle = $page['meta_title'] ?: ($page['title'] . ' | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'));
        $pageDesc = $page['meta_description'] ?: strip_tags(substr($page['content'], 0, 160));
        $webPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'description' => $pageDesc,
            'url' => $pageUrl,
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => $site['company_name'] ?? 'M/S Oishi Enterprise',
                'url' => Helper::baseUrl() . '/',
            ],
        ];

        $data = $this->sharedData([
            'meta_title' => $pageTitle,
            'meta_description' => $pageDesc,
            'meta_keywords' => $page['meta_keywords'] ?? '',
            'og_title' => $page['og_title'] ?? '',
            'og_description' => $page['og_description'] ?? '',
            'og_image' => $page['og_image'] ?? '',
            'robots_directive' => $page['robots_directive'] ?? '',
            'no_index' => !empty($page['no_index']),
            'schema_json' => $webPageSchema,
        ]);

        Helper::render('frontend/page', array_merge($data, compact('page')), 'layouts/frontend');
    }

    public function notFound(): void
    {
        $site = SiteSetting::allMap();
        $data = $this->sharedData([
            'meta_title' => 'Page Not Found | ' . ($site['company_name'] ?? 'M/S Oishi Enterprise'),
            'no_index' => true,
        ]);
        Helper::render('errors/404', $data, 'layouts/frontend');
    }
}
