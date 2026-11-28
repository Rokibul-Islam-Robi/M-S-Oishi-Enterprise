<?php
declare(strict_types=1);

class DashboardController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $stats = [
            'projects' => Project::countAll(),
            'services' => Service::countAll(),
            'clients' => Client::countAll(),
            'unread_inquiries' => Inquiry::unreadCount(),
            'pages' => Page::countAll() + count(CorePageSeo::all()),
            'sliders' => Slider::countAll(),
            'capabilities' => Capability::countAll(),
            'menus' => Menu::countAll(),
        ];
        $latestProjects = Database::fetchAll('SELECT * FROM projects ORDER BY id DESC LIMIT 5');
        $recentInquiries = Inquiry::recent(5);

        Helper::render('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'latestProjects' => $latestProjects,
            'recentInquiries' => $recentInquiries,
        ], 'layouts/admin');
    }
}
