<?php
declare(strict_types=1);

$appConfig = require __DIR__ . '/config/app.php';
date_default_timezone_set($appConfig['timezone']);

if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Helper.php';
require_once __DIR__ . '/core/Csrf.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Upload.php';
require_once __DIR__ . '/core/HeroPresets.php';
require_once __DIR__ . '/core/Seo.php';
require_once __DIR__ . '/core/Router.php';

// Autoload Models
spl_autoload_register(function (string $class): void {
    $modelPath = __DIR__ . '/app/Models/' . $class . '.php';
    if (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

$router = new Router();

// Frontend Extensionless Routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'PageController@about');
$router->get('/services', 'PageController@services');
$router->get('/services/{slug}', 'PageController@serviceDetail');
$router->get('/projects', 'PageController@projects');
$router->get('/projects/{slug}', 'PageController@projectDetail');
$router->get('/gallery', 'PageController@gallery');
$router->get('/news', 'PageController@news');
$router->get('/faq', 'PageController@faq');
$router->get('/clients', 'PageController@clients');
$router->match(['GET', 'POST'], '/contact', 'PageController@contact');
$router->get('/download-profile', 'PageController@downloadProfile');
$router->get('/profile-book', 'PageController@downloadProfile');
$router->get('/profile-book.pdf', 'PageController@downloadProfile');

// Dynamic SEO Endpoints
$router->get('/sitemap.xml', 'SeoController@sitemap');
$router->get('/robots.txt', 'SeoController@robots');

// Admin Auth Routes
$router->match(['GET', 'POST'], '/admin/login', 'Admin\AuthController@login');
$router->post('/admin/logout', 'Admin\AuthController@logout');

// Admin Panel Routes
$router->get('/admin', 'Admin\DashboardController@index');
$router->post('/admin/toggle/{entity}/{id}', 'Admin\ToggleController@toggle');
$router->get('/admin/backup', 'Admin\BackupController@download');

$router->get('/admin/menus', 'Admin\MenuController@index');
$router->match(['GET', 'POST'], '/admin/menus/create', 'Admin\MenuController@create');
$router->match(['GET', 'POST'], '/admin/menus/edit/{id}', 'Admin\MenuController@edit');
$router->post('/admin/menus/delete/{id}', 'Admin\MenuController@delete');

$router->get('/admin/sliders', 'Admin\SliderController@index');
$router->match(['GET', 'POST'], '/admin/sliders/create', 'Admin\SliderController@create');
$router->match(['GET', 'POST'], '/admin/sliders/edit/{id}', 'Admin\SliderController@edit');
$router->post('/admin/sliders/delete/{id}', 'Admin\SliderController@delete');

$router->match(['GET', 'POST'], '/admin/theme', 'Admin\ThemeController@index');
$router->match(['GET', 'POST'], '/admin/seo', 'Admin\SeoSettingsController@index');
$router->match(['GET', 'POST'], '/admin/content', 'Admin\ContentController@index');
$router->match(['GET', 'POST'], '/admin/about', 'Admin\AboutController@index');
$router->match(['GET', 'POST'], '/admin/equipment', 'Admin\EquipmentController@index');
$router->match(['GET', 'POST'], '/admin/news', 'Admin\NewsController@index');
$router->match(['GET', 'POST'], '/admin/faqs', 'Admin\FaqController@index');
$router->match(['GET', 'POST'], '/admin/contact', 'Admin\ContactController@index');

$router->get('/admin/clients', 'Admin\ClientController@index');
$router->match(['GET', 'POST'], '/admin/clients/create', 'Admin\ClientController@create');
$router->match(['GET', 'POST'], '/admin/clients/edit/{id}', 'Admin\ClientController@edit');
$router->post('/admin/clients/delete/{id}', 'Admin\ClientController@delete');

$router->get('/admin/services', 'Admin\ServiceController@index');
$router->match(['GET', 'POST'], '/admin/services/create', 'Admin\ServiceController@create');
$router->match(['GET', 'POST'], '/admin/services/edit/{id}', 'Admin\ServiceController@edit');
$router->post('/admin/services/delete/{id}', 'Admin\ServiceController@delete');

$router->get('/admin/projects', 'Admin\ProjectController@index');
$router->match(['GET', 'POST'], '/admin/projects/create', 'Admin\ProjectController@create');
$router->match(['GET', 'POST'], '/admin/projects/edit/{id}', 'Admin\ProjectController@edit');
$router->post('/admin/projects/image-delete/{id}', 'Admin\ProjectController@deleteImage');
$router->post('/admin/projects/delete/{id}', 'Admin\ProjectController@delete');

$router->get('/admin/pages', 'Admin\PageManagerController@index');
$router->match(['GET', 'POST'], '/admin/pages/core/{key}', 'Admin\PageManagerController@editCore');
$router->match(['GET', 'POST'], '/admin/pages/create', 'Admin\PageManagerController@create');
$router->match(['GET', 'POST'], '/admin/pages/edit/{id}', 'Admin\PageManagerController@edit');
$router->post('/admin/pages/delete/{id}', 'Admin\PageManagerController@delete');

$router->get('/admin/media', 'Admin\MediaController@index');
$router->post('/admin/media/upload', 'Admin\MediaController@upload');
$router->post('/admin/media/delete', 'Admin\MediaController@delete');

$router->get('/admin/inquiries', 'Admin\InquiryController@index');
$router->get('/admin/inquiries/view/{id}', 'Admin\InquiryController@show');
$router->post('/admin/inquiries/delete/{id}', 'Admin\InquiryController@delete');

$router->match(['GET', 'POST'], '/admin/settings', 'Admin\SettingsController@index');
$router->match(['GET', 'POST'], '/admin/profile', 'Admin\SettingsController@profile');

// Dynamic Custom CMS Page Catch-All (must stay last)
$router->get('/{slug}', 'PageController@dynamicPage');

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', Helper::currentRoute());
