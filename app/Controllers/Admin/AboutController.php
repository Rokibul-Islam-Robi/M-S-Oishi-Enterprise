<?php
declare(strict_types=1);

class AboutController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $site = SiteSetting::allMap();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $section = $_POST['section'] ?? '';

            try {
                if ($section === 'section_seo') {
                    CorePageSeo::saveSectionSeo('about');
                } elseif ($section === 'overview_vision') {
                    SiteSetting::setMany([
                        'about_overview_kicker' => trim((string) ($_POST['about_overview_kicker'] ?? '')),
                        'about_overview_heading' => trim((string) ($_POST['about_overview_heading'] ?? '')),
                        'about_overview_text' => trim((string) ($_POST['about_overview_text'] ?? '')),
                        'about_overview_highlights' => trim((string) ($_POST['about_overview_highlights'] ?? '')),
                        'about_vision_title' => trim((string) ($_POST['about_vision_title'] ?? '')),
                        'about_vision_text' => trim((string) ($_POST['about_vision_text'] ?? '')),
                        'about_mission_title' => trim((string) ($_POST['about_mission_title'] ?? '')),
                        'about_mission_text' => trim((string) ($_POST['about_mission_text'] ?? '')),
                        'about_history_kicker' => trim((string) ($_POST['about_history_kicker'] ?? '')),
                        'about_history_title' => trim((string) ($_POST['about_history_title'] ?? '')),
                        'about_history_intro' => trim((string) ($_POST['about_history_intro'] ?? '')),
                        'about_values_kicker' => trim((string) ($_POST['about_values_kicker'] ?? '')),
                        'about_values_title' => trim((string) ($_POST['about_values_title'] ?? '')),
                        'about_values_intro' => trim((string) ($_POST['about_values_intro'] ?? '')),
                        'about_why_kicker' => trim((string) ($_POST['about_why_kicker'] ?? '')),
                        'about_why_title' => trim((string) ($_POST['about_why_title'] ?? '')),
                        'about_why_intro' => trim((string) ($_POST['about_why_intro'] ?? '')),
                        'about_team_kicker' => trim((string) ($_POST['about_team_kicker'] ?? '')),
                        'about_team_title' => trim((string) ($_POST['about_team_title'] ?? '')),
                        'about_team_intro' => trim((string) ($_POST['about_team_intro'] ?? '')),
                    ]);
                    Helper::flash('success', 'About Us Overview, Vision, Mission & Section Headings saved.');
                } elseif ($section === 'about_item_add') {
                    $type = trim((string) ($_POST['section_type'] ?? 'core_value'));
                    if (!in_array($type, ['history', 'core_value', 'why_choose'], true)) {
                        throw new RuntimeException('Invalid section type.');
                    }
                    $title = trim((string) ($_POST['title'] ?? ''));
                    if ($title === '') {
                        throw new RuntimeException('Title is required.');
                    }
                    AboutItem::create([
                        'section_type' => $type,
                        'icon_key' => trim((string) ($_POST['icon_key'] ?? 'shield')),
                        'badge_text' => trim((string) ($_POST['badge_text'] ?? '')),
                        'title' => $title,
                        'description' => trim((string) ($_POST['description'] ?? '')),
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', 'Item added to About Us.');
                } elseif ($section === 'about_item_delete') {
                    AboutItem::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'Item deleted.');
                } elseif ($section === 'team_add') {
                    $name = trim((string) ($_POST['name'] ?? ''));
                    $designation = trim((string) ($_POST['designation'] ?? ''));
                    if ($name === '' || $designation === '') {
                        throw new RuntimeException('Member name and designation are required.');
                    }
                    $photo = null;
                    if (!empty($_FILES['photo']['name'])) {
                        $photo = Upload::image($_FILES['photo'], 'team');
                    }
                    TeamMember::create([
                        'name' => $name,
                        'designation' => $designation,
                        'department' => trim((string) ($_POST['department'] ?? 'Management')),
                        'photo_path' => $photo,
                        'bio' => trim((string) ($_POST['bio'] ?? '')),
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', 'Team member added.');
                } elseif ($section === 'team_delete') {
                    TeamMember::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'Team member removed.');
                }
            } catch (\Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }

            Helper::redirect('/admin/about');
        }

        $historyItems = AboutItem::byType('history', false);
        $coreValues = AboutItem::byType('core_value', false);
        $whyChooseItems = AboutItem::byType('why_choose', false);
        $teamMembers = TeamMember::all(false);

        Helper::render('admin/about/index', [
            'pageTitle' => 'About Us Manager',
            'site' => $site,
            'historyItems' => $historyItems,
            'coreValues' => $coreValues,
            'whyChooseItems' => $whyChooseItems,
            'teamMembers' => $teamMembers,
        ], 'layouts/admin');
    }
}
