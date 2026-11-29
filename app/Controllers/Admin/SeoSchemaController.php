<?php
declare(strict_types=1);

class SeoSchemaController
{
    public function index(): void
    {
        Auth::requireAdmin();
        PageSchema::ensureTable();
        PageSchema::seedDefaults();

        $catalog = PageSchema::catalogPages();
        $selectedKey = trim((string) ($_GET['page'] ?? 'home'));

        // Validate selected key exists in catalog, fallback to first
        $catalogMap = [];
        foreach ($catalog as $item) {
            $catalogMap[$item['key']] = $item;
        }
        if (!isset($catalogMap[$selectedKey])) {
            $selectedKey = $catalog[1]['key'] ?? 'home';
        }
        $selectedPage = $catalogMap[$selectedKey] ?? $catalog[0];

        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editSchema = $editId > 0 ? PageSchema::find($editId) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = trim((string) ($_POST['sub_action'] ?? 'save_schema'));

            try {
                if ($action === 'save_schema') {
                    $name = trim((string) ($_POST['name'] ?? ''));
                    $schemaType = trim((string) ($_POST['schema_type'] ?? 'Organization'));
                    $pageKey = trim((string) ($_POST['page_key'] ?? $selectedKey));
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
                    $rawJson = trim((string) ($_POST['structured_data'] ?? ''));
                    $schemaId = (int) ($_POST['schema_id'] ?? 0);

                    if ($name === '') {
                        throw new InvalidArgumentException('Schema Name cannot be empty.');
                    }
                    if ($rawJson === '') {
                        throw new InvalidArgumentException('JSON-LD Structured Data cannot be empty.');
                    }

                    $decoded = json_decode($rawJson, true);
                    if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                        throw new InvalidArgumentException('Invalid JSON-LD Syntax: ' . json_last_error_msg());
                    }

                    // Format JSON cleanly
                    $prettyJson = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                    $pageLabel = $catalogMap[$pageKey]['label'] ?? ucfirst($pageKey);

                    $guidedProps = [
                        'org_name' => trim((string) ($_POST['prop_org_name'] ?? '')),
                        'site_url' => trim((string) ($_POST['prop_site_url'] ?? '')),
                        'logo_url' => trim((string) ($_POST['prop_logo_url'] ?? '')),
                        'telephone' => trim((string) ($_POST['prop_telephone'] ?? '')),
                        'email' => trim((string) ($_POST['prop_email'] ?? '')),
                        'street' => trim((string) ($_POST['prop_street'] ?? '')),
                        'city' => trim((string) ($_POST['prop_city'] ?? '')),
                        'postal' => trim((string) ($_POST['prop_postal'] ?? '')),
                        'country' => trim((string) ($_POST['prop_country'] ?? 'BD')),
                    ];

                    $saveData = [
                        'page_key' => $pageKey,
                        'page_label' => $pageLabel,
                        'name' => $name,
                        'schema_type' => $schemaType,
                        'is_active' => $isActive,
                        'sort_order' => $sortOrder,
                        'structured_data' => $prettyJson,
                        'meta_properties' => json_encode($guidedProps, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                    ];

                    if ($schemaId > 0) {
                        PageSchema::update($schemaId, $saveData);
                        Helper::flash('success', "Schema \"{$name}\" updated successfully.");
                    } else {
                        PageSchema::create($saveData);
                        Helper::flash('success', "New Schema \"{$name}\" created successfully.");
                    }

                    Helper::redirect('/admin/seo-schemas?page=' . urlencode($pageKey));
                }

                if ($action === 'save_page_meta') {
                    $targetKey = trim((string) ($_POST['meta_page_key'] ?? $selectedKey));
                    $metaTitle = trim((string) ($_POST['meta_title'] ?? ''));
                    $metaDesc = trim((string) ($_POST['meta_description'] ?? ''));
                    $metaKeywords = trim((string) ($_POST['meta_keywords'] ?? ''));
                    $robots = trim((string) ($_POST['robots_directive'] ?? 'index, follow'));
                    $ogTitle = trim((string) ($_POST['og_title'] ?? ''));
                    $ogDesc = trim((string) ($_POST['og_description'] ?? ''));
                    $existingOg = trim((string) ($_POST['existing_og_image'] ?? ''));

                    $ogImage = Upload::image($_FILES['og_image'] ?? [], 'seo', $existingOg ?: null);
                    $manualOg = trim((string) ($_POST['manual_og_path'] ?? ''));
                    if (empty($ogImage) && $manualOg !== '') {
                        $ogImage = $manualOg;
                    }

                    if (str_starts_with($targetKey, 'service:')) {
                        $slug = substr($targetKey, 8);
                        Database::query(
                            'UPDATE services SET meta_title = ?, meta_description = ?, meta_keywords = ?, robots_directive = ?, og_title = ?, og_description = ? WHERE slug = ?',
                            [$metaTitle, $metaDesc, $metaKeywords, $robots, $ogTitle, $ogDesc, $slug]
                        );
                    } elseif (str_starts_with($targetKey, 'project:')) {
                        $slug = substr($targetKey, 8);
                        Database::query(
                            'UPDATE projects SET meta_title = ?, meta_description = ?, meta_keywords = ?, robots_directive = ?, og_title = ?, og_description = ? WHERE slug = ?',
                            [$metaTitle, $metaDesc, $metaKeywords, $robots, $ogTitle, $ogDesc, $slug]
                        );
                    } elseif (str_starts_with($targetKey, 'page:')) {
                        $slug = substr($targetKey, 5);
                        Database::query(
                            'UPDATE pages SET meta_title = ?, meta_description = ?, meta_keywords = ?, robots_directive = ?, og_title = ?, og_description = ? WHERE slug = ?',
                            [$metaTitle, $metaDesc, $metaKeywords, $robots, $ogTitle, $ogDesc, $slug]
                        );
                    } else {
                        // Core Page
                        CorePageSeo::updateByKey($targetKey, [
                            'meta_title' => $metaTitle,
                            'meta_description' => $metaDesc,
                            'meta_keywords' => $metaKeywords,
                            'robots_directive' => $robots,
                            'og_title' => $ogTitle,
                            'og_description' => $ogDesc,
                            'og_image' => $ogImage ?: null,
                        ]);
                    }

                    Cache::flush();
                    Helper::flash('success', "Page SEO metadata updated for [{$targetKey}].");
                    Helper::redirect('/admin/seo-schemas?page=' . urlencode($targetKey));
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
                Helper::redirect('/admin/seo-schemas?page=' . urlencode($selectedKey));
            }
        }

        // Fetch schemas for selected page
        $pageSchemas = PageSchema::allByPage($selectedKey);

        // Fetch existing Page SEO Metadata for selected page
        $pageMeta = self::resolvePageMeta($selectedKey);

        Helper::render('admin/seo_schemas/index', [
            'pageTitle' => 'SEO Schema Management (JSON-LD)',
            'catalog' => $catalog,
            'selectedKey' => $selectedKey,
            'selectedPage' => $selectedPage,
            'pageSchemas' => $pageSchemas,
            'editSchema' => $editSchema,
            'pageMeta' => $pageMeta,
        ], 'layouts/admin');
    }

    public function toggle(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        PageSchema::toggle((int) $id);
        Helper::flash('success', 'Schema status updated.');
        $page = $_POST['return_page'] ?? 'home';
        Helper::redirect('/admin/seo-schemas?page=' . urlencode($page));
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        PageSchema::delete((int) $id);
        Helper::flash('success', 'Schema deleted successfully.');
        $page = $_POST['return_page'] ?? 'home';
        Helper::redirect('/admin/seo-schemas?page=' . urlencode($page));
    }

    private static function resolvePageMeta(string $key): array
    {
        if (str_starts_with($key, 'service:')) {
            $slug = substr($key, 8);
            $row = Database::fetchOne('SELECT title, meta_title, meta_description, meta_keywords, robots_directive, og_title, og_description, image_path AS og_image FROM services WHERE slug = ? LIMIT 1', [$slug]);
            return $row ?: [];
        }
        if (str_starts_with($key, 'project:')) {
            $slug = substr($key, 8);
            $row = Database::fetchOne('SELECT title, meta_title, meta_description, meta_keywords, robots_directive, og_title, og_description, thumbnail_path AS og_image FROM projects WHERE slug = ? LIMIT 1', [$slug]);
            return $row ?: [];
        }
        if (str_starts_with($key, 'page:')) {
            $slug = substr($key, 5);
            $row = Database::fetchOne('SELECT title, meta_title, meta_description, meta_keywords, robots_directive, og_title, og_description, banner_image AS og_image FROM pages WHERE slug = ? LIMIT 1', [$slug]);
            return $row ?: [];
        }

        // Core Page
        return CorePageSeo::findByKey($key) ?: [];
    }
}
