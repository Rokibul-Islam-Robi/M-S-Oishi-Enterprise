<?php
declare(strict_types=1);

class ContentController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $site = SiteSetting::allMap();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $section = $_POST['section'] ?? '';
            try {
                if ($section === 'hero') {
                    $videoPath = Upload::video($_FILES['hero_video_file'] ?? [], 'videos', $site['hero_video_path'] ?? null);
                    $manualPath = trim((string) ($_POST['hero_video_path'] ?? ''));
                    if (($_FILES['hero_video_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE && $manualPath !== '') {
                        $videoPath = $manualPath;
                    }

                    $imagePath = Upload::image($_FILES['hero_image_file'] ?? [], 'hero', $site['hero_image_path'] ?? null);
                    $manualImgPath = trim((string) ($_POST['hero_image_path'] ?? ''));
                    if (($_FILES['hero_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE && $manualImgPath !== '') {
                        $imagePath = $manualImgPath;
                    }

                    $heroBgType = ($_POST['hero_bg_type'] ?? 'video') === 'image' ? 'image' : 'video';
                    $allowedModes = ['split_slider', 'full_video', 'still_slider'];
                    $heroMode = in_array($_POST['hero_display_mode'] ?? '', $allowedModes, true) ? $_POST['hero_display_mode'] : 'split_slider';

                    $fonts = HeroPresets::fonts();
                    $fontStyle = (string) ($_POST['hero_font_style'] ?? 'jakarta');
                    if (!isset($fonts[$fontStyle])) {
                        $fontStyle = 'jakarta';
                    }

                    $allPresets = HeroPresets::allWithCustom($site);
                    $heroStyleOption = (int) ($_POST['hero_text_style_option'] ?? 1);
                    if (!isset($allPresets[$heroStyleOption])) {
                        $heroStyleOption = 1;
                    }

                    $heroPayload = [
                        'hero_display_mode' => $heroMode,
                        'hero_bg_type' => $heroBgType,
                        'hero_text_style_option' => (string) $heroStyleOption,
                        'hero_font_style' => $fontStyle,
                        'hero_video_path' => $videoPath ?: 'assets/videos/oishi-video.mp4',
                        'hero_image_path' => $imagePath ?: '',
                        'hero_btn1_text' => trim((string) ($_POST['hero_btn1_text'] ?? '')),
                        'hero_btn1_url' => trim((string) ($_POST['hero_btn1_url'] ?? '')),
                        'hero_btn2_text' => trim((string) ($_POST['hero_btn2_text'] ?? '')),
                        'hero_btn2_url' => trim((string) ($_POST['hero_btn2_url'] ?? '')),
                        'slider_interval_ms' => (string) max(2000, (int) ($_POST['slider_interval_ms'] ?? 6500)),
                    ];

                    foreach (HeroPresets::all() as $optNum => $presetDef) {
                        $k = trim((string) ($_POST["hero_opt{$optNum}_kicker"] ?? ''));
                        $t = trim((string) ($_POST["hero_opt{$optNum}_title"] ?? ''));
                        $e = trim((string) ($_POST["hero_opt{$optNum}_em"] ?? ''));
                        $i = trim((string) ($_POST["hero_opt{$optNum}_intro"] ?? ''));
                        $heroPayload["hero_opt{$optNum}_kicker"] = $k !== '' ? $k : $presetDef['kicker'];
                        $heroPayload["hero_opt{$optNum}_title"] = $t !== '' ? $t : $presetDef['title'];
                        $heroPayload["hero_opt{$optNum}_em"] = $e !== '' ? $e : $presetDef['em'];
                        $heroPayload["hero_opt{$optNum}_intro"] = $i !== '' ? $i : $presetDef['intro'];
                    }

                    $customList = HeroPresets::customPresets($site);
                    $updatedCustom = [];
                    foreach ($customList as $cid => $cdef) {
                        $k = trim((string) ($_POST["hero_opt{$cid}_kicker"] ?? $cdef['kicker']));
                        $t = trim((string) ($_POST["hero_opt{$cid}_title"] ?? $cdef['title']));
                        $e = trim((string) ($_POST["hero_opt{$cid}_em"] ?? $cdef['em']));
                        $i = trim((string) ($_POST["hero_opt{$cid}_intro"] ?? $cdef['intro']));
                        $sid = max(1, min(5, (int) ($_POST["hero_opt{$cid}_style_id"] ?? $cdef['style_id'])));
                        $updatedCustom[] = [
                            'id' => $cid,
                            'name' => $cdef['label'],
                            'style_id' => $sid,
                            'kicker' => $k,
                            'title' => $t,
                            'em' => $e,
                            'intro' => $i,
                        ];
                    }
                    $heroPayload['hero_custom_presets'] = json_encode($updatedCustom, JSON_UNESCAPED_UNICODE);

                    if ($heroStyleOption <= 5) {
                        $heroPayload['hero_kicker'] = $heroPayload["hero_opt{$heroStyleOption}_kicker"];
                        $heroPayload['hero_title'] = $heroPayload["hero_opt{$heroStyleOption}_title"];
                        $heroPayload['hero_title_em'] = $heroPayload["hero_opt{$heroStyleOption}_em"];
                        $heroPayload['hero_intro'] = $heroPayload["hero_opt{$heroStyleOption}_intro"];
                    }
                    SiteSetting::setMany($heroPayload);
                } elseif ($section === 'hero_preset_add') {
                    $customList = HeroPresets::customPresets($site);
                    $nextId = empty($customList) ? 6 : (max(array_keys($customList)) + 1);
                    $name = trim((string) ($_POST['new_preset_name'] ?? '')) ?: ("Option {$nextId}: Custom Preset");
                    $styleId = max(1, min(5, (int) ($_POST['new_preset_style_id'] ?? 1)));
                    $kicker = trim((string) ($_POST['new_preset_kicker'] ?? '')) ?: 'M/S Oishi Enterprise';
                    $title = trim((string) ($_POST['new_preset_title'] ?? '')) ?: "Engineering\nExcellence.";
                    $em = trim((string) ($_POST['new_preset_em'] ?? '')) ?: 'Built for Bangladesh';
                    $intro = trim((string) ($_POST['new_preset_intro'] ?? '')) ?: 'Delivering civil, electrical, and institutional infrastructure across Bangladesh.';

                    $rows = [];
                    foreach ($customList as $cid => $cdef) {
                        $rows[] = [
                            'id' => $cid,
                            'name' => $cdef['label'],
                            'style_id' => $cdef['style_id'],
                            'kicker' => $cdef['kicker'],
                            'title' => $cdef['title'],
                            'em' => $cdef['em'],
                            'intro' => $cdef['intro'],
                        ];
                    }
                    $rows[] = [
                        'id' => $nextId,
                        'name' => $name,
                        'style_id' => $styleId,
                        'kicker' => $kicker,
                        'title' => $title,
                        'em' => $em,
                        'intro' => $intro,
                    ];

                    $saveData = [
                        'hero_custom_presets' => json_encode($rows, JSON_UNESCAPED_UNICODE),
                    ];
                    if (!empty($_POST['new_preset_activate'])) {
                        $saveData['hero_text_style_option'] = (string) $nextId;
                    }
                    SiteSetting::setMany($saveData);
                } elseif ($section === 'hero_preset_delete') {
                    $delId = (int) ($_POST['preset_id'] ?? 0);
                    $customList = HeroPresets::customPresets($site);
                    $rows = [];
                    foreach ($customList as $cid => $cdef) {
                        if ($cid === $delId) {
                            continue;
                        }
                        $rows[] = [
                            'id' => $cid,
                            'name' => $cdef['label'],
                            'style_id' => $cdef['style_id'],
                            'kicker' => $cdef['kicker'],
                            'title' => $cdef['title'],
                            'em' => $cdef['em'],
                            'intro' => $cdef['intro'],
                        ];
                    }
                    $saveData = [
                        'hero_custom_presets' => json_encode($rows, JSON_UNESCAPED_UNICODE),
                    ];
                    if ((int) ($site['hero_text_style_option'] ?? 1) === $delId) {
                        $saveData['hero_text_style_option'] = '1';
                    }
                    SiteSetting::setMany($saveData);
                } elseif ($section === 'section_seo') {
                    CorePageSeo::saveSectionSeo('home');
                } elseif ($section === 'ceo') {
                    $ceoImg = Upload::image($_FILES['ceo_image'] ?? [], 'ceo', $site['ceo_image'] ?? null);
                    SiteSetting::setMany([
                        'ceo_heading' => trim((string) ($_POST['ceo_heading'] ?? '')),
                        'ceo_quote' => trim((string) ($_POST['ceo_quote'] ?? '')),
                        'ceo_bio' => trim((string) ($_POST['ceo_bio'] ?? '')),
                        'ceo_name' => trim((string) ($_POST['ceo_name'] ?? '')),
                        'ceo_title' => trim((string) ($_POST['ceo_title'] ?? '')),
                        'ceo_image' => $ceoImg,
                    ]);
                } elseif ($section === 'headings') {
                    SiteSetting::setMany([
                        'clients_heading' => trim((string) ($_POST['clients_heading'] ?? '')),
                        'capabilities_title' => trim((string) ($_POST['capabilities_title'] ?? '')),
                        'capabilities_subtitle' => trim((string) ($_POST['capabilities_subtitle'] ?? '')),
                        'objectives_title' => trim((string) ($_POST['objectives_title'] ?? '')),
                        'objectives_intro' => trim((string) ($_POST['objectives_intro'] ?? '')),
                        'services_title' => trim((string) ($_POST['services_title'] ?? '')),
                        'services_intro' => trim((string) ($_POST['services_intro'] ?? '')),
                        'projects_kicker' => trim((string) ($_POST['projects_kicker'] ?? '')),
                        'projects_title' => trim((string) ($_POST['projects_title'] ?? '')),
                    ]);
                } elseif ($section === 'metric_add') {
                    Metric::create([
                        'icon_key' => trim((string) ($_POST['icon_key'] ?? 'layers')),
                        'metric_value' => trim((string) ($_POST['metric_value'] ?? '')),
                        'label' => trim((string) ($_POST['label'] ?? '')),
                        'is_auto_years' => isset($_POST['is_auto_years']) ? 1 : 0,
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                } elseif ($section === 'metric_delete') {
                    Metric::deleteById((int) ($_POST['id'] ?? 0));
                } elseif ($section === 'capability_add') {
                    $img = Upload::image($_FILES['image'] ?? [], 'capabilities');
                    if (!$img) {
                        throw new RuntimeException('Capability image is required.');
                    }
                    Capability::create([
                        'title' => trim((string) ($_POST['title'] ?? '')),
                        'scope' => trim((string) ($_POST['scope'] ?? '')),
                        'image_path' => $img,
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                } elseif ($section === 'capability_delete') {
                    Capability::deleteById((int) ($_POST['id'] ?? 0));
                } elseif ($section === 'objective_add') {
                    Objective::create([
                        'icon_key' => trim((string) ($_POST['icon_key'] ?? 'layers')),
                        'title' => trim((string) ($_POST['title'] ?? '')),
                        'description' => trim((string) ($_POST['description'] ?? '')),
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                } elseif ($section === 'objective_delete') {
                    Objective::deleteById((int) ($_POST['id'] ?? 0));
                }
                Helper::flash('success', 'Homepage section updated successfully.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/content');
        }

        Helper::render('admin/content/index', [
            'pageTitle' => 'Homepage & Video',
            'site' => $site,
            'metrics' => Metric::all(false),
            'capabilities' => Capability::all(false),
            'objectives' => Objective::all(false),
        ], 'layouts/admin');
    }
}
