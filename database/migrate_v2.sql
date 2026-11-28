USE `oishi_enterprise`;

-- Expand theme_settings with granular component color tokens
ALTER TABLE `theme_settings`
  ADD COLUMN `active_preset` VARCHAR(50) NOT NULL DEFAULT 'oishi-classic' AFTER `id`,
  ADD COLUMN `header_bg_color` VARCHAR(20) NOT NULL DEFAULT '#ffffff' AFTER `theme_meta_color`,
  ADD COLUMN `nav_text_color` VARCHAR(20) NOT NULL DEFAULT '#181f24' AFTER `header_bg_color`,
  ADD COLUMN `nav_active_color` VARCHAR(20) NOT NULL DEFAULT '#82132d' AFTER `nav_text_color`,
  ADD COLUMN `hero_text_color` VARCHAR(20) NOT NULL DEFAULT '#ffffff' AFTER `hero_bg_color`,
  ADD COLUMN `body_bg_color` VARCHAR(20) NOT NULL DEFAULT '#ffffff' AFTER `stats_bg_color`,
  ADD COLUMN `card_bg_color` VARCHAR(20) NOT NULL DEFAULT '#ffffff' AFTER `paper_bg_color`,
  ADD COLUMN `muted_text_color` VARCHAR(20) NOT NULL DEFAULT '#556067' AFTER `dark_color`,
  ADD COLUMN `objectives_hover_start` VARCHAR(20) NOT NULL DEFAULT '#fff3f5' AFTER `muted_text_color`,
  ADD COLUMN `objectives_hover_end` VARCHAR(20) NOT NULL DEFAULT '#fef5e7' AFTER `objectives_hover_start`,
  ADD COLUMN `scope_hover_start` VARCHAR(20) NOT NULL DEFAULT '#82132d' AFTER `objectives_hover_end`,
  ADD COLUMN `scope_hover_end` VARCHAR(20) NOT NULL DEFAULT '#3d0614' AFTER `scope_hover_start`,
  ADD COLUMN `cta_gradient_start` VARCHAR(20) NOT NULL DEFAULT '#82132d' AFTER `scope_hover_end`,
  ADD COLUMN `cta_gradient_end` VARCHAR(20) NOT NULL DEFAULT '#590e21' AFTER `cta_gradient_start`,
  ADD COLUMN `footer_text_color` VARCHAR(20) NOT NULL DEFAULT '#9fb0bc' AFTER `footer_bg_color`;

UPDATE `theme_settings` SET `footer_bg_color` = '#131d24' WHERE `id` = 1;

-- Core System Pages SEO & Banner Manager
CREATE TABLE IF NOT EXISTS `core_pages_seo` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `page_key` VARCHAR(50) NOT NULL UNIQUE,
  `page_label` VARCHAR(100) NOT NULL,
  `route_path` VARCHAR(100) NOT NULL,
  `banner_image` VARCHAR(255) NULL,
  `banner_title` VARCHAR(255) NULL,
  `banner_subtitle` TEXT NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` TEXT NULL,
  `meta_keywords` TEXT NULL,
  `og_image` VARCHAR(255) NULL,
  `robots_directive` VARCHAR(100) NOT NULL DEFAULT 'index, follow',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `core_pages_seo` (`page_key`, `page_label`, `route_path`, `banner_image`, `banner_title`, `banner_subtitle`, `meta_title`, `meta_description`) VALUES
('home', 'Home Page', '/', 'assets/images/building-restored.jpg', 'Building Infrastructure. Powering Progress.', 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.', 'M/S Oishi Enterprise | Infrastructure & Engineering in Bangladesh', 'Explore civil construction, electrical infrastructure and specialist supply projects from M/S Oishi Enterprise in Bangladesh.'),
('about', 'About Us', '/about', 'assets/images/building-restored.jpg', 'About M/S Oishi Enterprise', 'Government contractor and supplier in Bangladesh.', 'About Us | M/S Oishi Enterprise', 'Learn about M/S Oishi Enterprise leadership, objectives, and over 24 years of engineering excellence in Bangladesh.'),
('services', 'Services (Scope)', '/services', 'assets/images/power-restored.jpg', 'Scope of works', 'We construct buildings, shape landscapes and care for trees. Our teams also install road lighting, substations and solar power systems, drill routes for underground utilities and supply medical equipment.', 'Services & Capabilities | M/S Oishi Enterprise', 'Explore civil construction, electrical substations, road lighting, solar power, HDD, and medical supply services.'),
('projects', 'Projects Portfolio', '/projects', 'assets/images/night-road-restored.jpg', 'Completed & ongoing works', 'Explore our civil construction, electrical substation, road lighting, and specialist supply portfolio across Bangladesh.', 'Projects Portfolio | M/S Oishi Enterprise', 'Explore completed and ongoing infrastructure projects delivered by M/S Oishi Enterprise across Bangladesh.'),
('clients', 'Clients & Partners', '/clients', 'assets/images/solar-restored.jpg', 'Organizations We''ve Worked With', 'Trusted partner for defense, government, and public infrastructure institutions across Bangladesh.', 'Clients & Organizations | M/S Oishi Enterprise', 'Government, defense, and institutional organizations served by M/S Oishi Enterprise.'),
('contact', 'Contact Us', '/contact', 'assets/images/building-hero.jpg', 'Contact Us', 'Reach out for civil construction, electrical infrastructure, solar, or specialist supply inquiries.', 'Contact Us | M/S Oishi Enterprise', 'Get in touch with M/S Oishi Enterprise for project tenders, partnerships, and inquiries.');

-- Additional Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('hero_video_path', 'assets/videos/oishi-video.mp4'),
('footer_logo_path', 'assets/images/logo-footer.png'),
('copyright_text', 'All rights reserved.'),
('developed_by_text', 'COGNOVA IT'),
('facebook_url', ''),
('linkedin_url', ''),
('twitter_url', ''),
('instagram_url', '')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
