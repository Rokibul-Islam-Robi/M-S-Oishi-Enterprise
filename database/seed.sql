USE `oishi_enterprise`;

-- Default Admin User (admin@oishienterprise.com / admin123)
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password_hash`, `role`) VALUES
(1, 'Administrator', 'admin@oishienterprise.com', '$2y$10$o4TiOAKZtBFLuBDUJo951.W58BvjlbLlwhg6IXPVvl3FlQ./g.oTa', 'admin');

-- Theme Settings (Default Palette matching reference PDF)
INSERT IGNORE INTO `theme_settings` (`id`, `primary_color`, `primary_hover`, `primary_dark`, `dark_color`, `hero_bg_color`, `stats_bg_color`, `footer_bg_color`, `paper_bg_color`, `line_color`, `accent_color`, `theme_meta_color`) VALUES
(1, '#82132d', '#680e24', '#690f23', '#181f24', '#122027', '#18272e', '#590e21', '#f6f5f2', '#dcdcd8', '#db912d', '#770f29');

-- Global SEO Settings
INSERT IGNORE INTO `seo_settings` (`id`, `site_title_suffix`, `default_meta_title`, `default_meta_description`, `default_meta_keywords`, `canonical_base_url`, `og_image`, `twitter_card`, `robots_directive`, `robots_txt_content`, `google_verification`, `google_analytics_id`, `schema_org_type`) VALUES
(1, 'M/S Oishi Enterprise', 'M/S Oishi Enterprise | Infrastructure & Engineering in Bangladesh', 'Explore civil construction, electrical infrastructure and specialist supply projects from M/S Oishi Enterprise in Bangladesh.', 'Oishi Enterprise, civil construction Bangladesh, electrical substations, road lighting, solar power, government contractor Dhaka', '', 'assets/images/building-restored.jpg', 'summary_large_image', 'index, follow', "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /config/\nDisallow: /core/\n", '', '', 'Organization');

-- Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('company_name', 'M/S Oishi Enterprise'),
('tagline', 'Government contractor and supplier in Bangladesh.'),
('founding_year', '2002'),
('logo_path', 'assets/images/logo.png'),
('favicon_path', 'assets/images/logo.png'),
('office_address', "Flat 7/B, Dhaka Cantonment\nDhaka, Bangladesh"),
('phone', '+880 1712 942593'),
('email', 'oishi.ent2014@gmail.com'),
('footer_about', 'Government contractor and supplier in Bangladesh.'),
('hero_kicker', 'Engineering & construction'),
('hero_title', "Building\nInfrastructure."),
('hero_title_em', 'Powering Progress.'),
('hero_intro', 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.'),
('hero_btn1_text', 'Explore projects'),
('hero_btn1_url', '/projects'),
('hero_btn2_text', 'Our capabilities'),
('hero_btn2_url', '/services'),
('slider_interval_ms', '6500'),
('clients_heading', "Organizations we've\nworked with"),
('ceo_heading', 'Message from the CEO'),
('ceo_quote', '“We proudly contribute to the nation’s growth through reliable, efficient, and quality-driven solutions.”'),
('ceo_bio', 'Our work brings together engineering construction, real estate development, electromechanical projects, supply and arboriculture across Bangladesh.'),
('ceo_name', 'Md. Hossen (Mijan)'),
('ceo_title', 'Founder & CEO, M/S Oishi Enterprise'),
('ceo_image', 'assets/images/ceo.jpg'),
('capabilities_title', 'Our capabilities'),
('capabilities_subtitle', 'Excellence in execution'),
('objectives_title', 'Our objectives'),
('objectives_intro', 'We aim to earn lasting partnerships through quality construction. As we enter new markets, we want our work to create local jobs, help industries grow and contribute to Bangladesh’s development.'),
('services_title', 'Scope of works'),
('services_intro', 'We construct buildings, shape landscapes and care for trees. Our teams also install road lighting, substations and solar power systems, drill routes for underground utilities and supply medical equipment.'),
('projects_kicker', 'Project portfolio'),
('projects_title', 'Completed & ongoing works')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- Dynamic Menus (Extensionless URLs)
INSERT IGNORE INTO `menus` (`id`, `location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`) VALUES
(1, 'header', 'Home', '/', '_self', 0, 1, 1),
(2, 'header', 'About', '/about', '_self', 0, 2, 1),
(3, 'header', 'Services', '/services', '_self', 0, 3, 1),
(4, 'header', 'Projects', '/projects', '_self', 0, 4, 1),
(5, 'header', 'Clients', '/clients', '_self', 0, 5, 1),
(6, 'header', 'Contact us', '/contact', '_self', 1, 6, 1),
(7, 'footer', 'About Us', '/about', '_self', 0, 1, 1),
(8, 'footer', 'Services', '/services', '_self', 0, 2, 1),
(9, 'footer', 'Projects', '/projects', '_self', 0, 3, 1),
(10, 'footer', 'Contact', '/contact', '_self', 0, 4, 1);

-- Dynamic Sliders
INSERT IGNORE INTO `sliders` (`id`, `title`, `subtitle`, `image_path`, `link_url`, `sort_order`, `is_active`) VALUES
(1, 'Building construction', 'Civil and structural works', 'assets/images/building-restored.jpg', '/services', 1, 1),
(2, 'Road lighting', 'Highway and urban lighting systems', 'assets/images/night-road-restored.jpg', '/services', 2, 1),
(3, 'Electrical substations', 'Power distribution infrastructure', 'assets/images/power-restored.jpg', '/services', 3, 1),
(4, 'Solar power', 'Clean solar energy systems', 'assets/images/solar-restored.jpg', '/services', 4, 1);

-- Metrics
INSERT IGNORE INTO `metrics` (`id`, `icon_key`, `metric_value`, `label`, `is_auto_years`, `sort_order`, `is_active`) VALUES
(1, 'calendar', '24+', 'Years of experience', 1, 1, 1),
(2, 'layers', '1,512+', 'Projects delivered', 0, 2, 1),
(3, 'team', '50+', 'Professionals', 0, 3, 1),
(4, 'office', '100+', 'Clients served', 0, 4, 1);

-- Clients
INSERT IGNORE INTO `clients` (`id`, `name`, `logo_path`, `website_url`, `sort_order`, `is_active`) VALUES
(1, 'Bangladesh Army', 'assets/images/army.png', '', 1, 1),
(2, 'Bangladesh Air Force', 'assets/images/air-force.png', '', 2, 1),
(3, 'Bangladesh Navy', 'assets/images/navy.png', '', 3, 1),
(4, 'CAAB', 'assets/images/caab.png', '', 4, 1),
(5, 'Border Guard Bangladesh', 'assets/images/bgb.png', '', 5, 1),
(6, 'Bangladesh Ansar VDP', 'assets/images/ansar-vdp.png', '', 6, 1),
(7, 'Fire Service & Civil Defence', 'assets/images/fire-service.png', '', 7, 1),
(8, 'LGED', 'assets/images/lged.png', '', 8, 1),
(9, 'BPDB', 'assets/images/bpdb.png', '', 9, 1),
(10, 'PWD', 'assets/images/pwd.png', '', 10, 1);

-- Capabilities
INSERT IGNORE INTO `capabilities` (`id`, `title`, `scope`, `image_path`, `sort_order`, `is_active`) VALUES
(1, 'Building construction', 'Civil and structural works', 'assets/images/building.jpg', 1, 1),
(2, 'Electrical substations', 'Power distribution infrastructure', 'assets/images/power.jpg', 2, 1),
(3, 'Road lighting', 'Highway and urban lighting systems', 'assets/images/road.jpg', 3, 1),
(4, 'Solar power plants', 'Clean solar energy generation systems', 'assets/images/solar.jpg', 4, 1),
(5, 'Medical equipment supply', 'Hospital and healthcare support systems', 'assets/images/hospital.jpg', 5, 1),
(6, 'Water treatment plants', 'Iron removal and purification facilities', 'assets/images/iron-removal.jpg', 6, 1),
(7, 'Highway & internal roads', 'Bituminous roads and surface drainage', 'assets/images/highway.jpg', 7, 1);

-- Objectives
INSERT IGNORE INTO `objectives` (`id`, `icon_key`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, 'layers', 'Quality construction', 'Deliver works and materials to each client’s specifications.', 1, 1),
(2, 'team', 'Lasting partnerships', 'Build long-term relationships with clients and suppliers.', 2, 1),
(3, 'office', 'Market expansion', 'Pursue opportunities in Bangladesh and abroad.', 3, 1),
(4, 'team', 'Local employment', 'Create opportunities for a skilled local workforce.', 4, 1),
(5, 'energy', 'Industrial development', 'Support the infrastructure that growing industries need.', 5, 1),
(6, 'leaf', 'National development', 'Contribute to economic and social development across Bangladesh.', 6, 1);

-- Services (Scope of works)
INSERT IGNORE INTO `services` (`id`, `icon_key`, `title`, `slug`, `short_description`, `full_description`, `sort_order`, `is_active`) VALUES
(1, 'office', 'Buildings', 'buildings', 'Structural and civil works for institutional facilities.', 'End-to-end civil engineering, RCC framing, finishing, and institutional building construction tailored to government and defense standards.', 1, 1),
(2, 'leaf', 'Landscaping', 'landscaping', 'Site preparation and integration of green spaces.', 'Comprehensive site grading, earthworks, drainage, and ecological landscape development for campuses and cantonments.', 2, 1),
(3, 'lamp', 'Lighting solutions', 'lighting-solutions', 'Road and area lighting for urban infrastructure.', 'Design, supply, and commissioning of LED highway, street, and perimeter security lighting systems.', 3, 1),
(4, 'energy', 'Substation solutions', 'substation-solutions', 'Substation installation and power distribution.', 'Turnkey electrical substations, transformers, switchgear, and high/medium-voltage power distribution networks.', 4, 1),
(5, 'pipe', 'HDD solutions', 'hdd-solutions', 'Horizontal directional drilling for underground pipelines and utilities.', 'Trenchless horizontal directional drilling (HDD) for fiber optics, power cables, and water pipelines under roads and waterways.', 5, 1),
(6, 'solar', 'Solar power plants', 'solar-power-plants', 'Solar energy systems for power generation projects.', 'Grid-tied and off-grid solar photovoltaic installations for institutional rooftops and utility-scale sites.', 6, 1),
(7, 'medical', 'Medical supply', 'medical-supply', 'Hospital equipment and healthcare support systems.', 'Procurement, installation, and commissioning of specialized hospital and diagnostic medical equipment.', 7, 1),
(8, 'tree', 'Arboriculture', 'arboriculture', 'Tree planting, landscape development and maintenance.', 'Large-scale afforestation, ornamental plantation, and ongoing arboricultural maintenance.', 8, 1);

-- Projects
INSERT IGNORE INTO `projects` (`id`, `status_type`, `title`, `slug`, `thumbnail_path`, `short_description`, `full_description`, `client_name`, `location`, `completion_year`, `meta_title`, `meta_description`, `sort_order`, `is_active`) VALUES
(1, 'completed', 'Purbachal Link Road lighting', 'purbachal-link-road-lighting', 'assets/images/night-road.jpg', 'Supply and installation of road lamps along both sides of the 12.30 km route from Kuril to Kanchan.', 'Complete highway illumination project covering 12.30 km of dual carriageway from Kuril Flyover to Kanchan Bridge, including poles, underground cabling, feeder pillars, and high-efficiency LED luminaires.', 'RAJUK / Government Infrastructure', 'Purbachal, Dhaka', '2023', 'Purbachal Link Road Lighting Project | M/S Oishi Enterprise', 'Supply and installation of 12.30 km road lighting along Purbachal Link Road from Kuril to Kanchan.', 1, 1),
(2, 'completed', 'BNS Sher-E-Bangla hospital equipment', 'bns-sher-e-bangla-hospital-equipment', 'assets/images/hospital.jpg', 'Supply and installation of hospital equipment for the 50-bed facility in Patuakhali.', 'Turnkey medical equipment supply, installation, calibration, and staff orientation for the 50-bed BNS Sher-E-Bangla naval hospital in Patuakhali.', 'Bangladesh Navy', 'Patuakhali', '2022', 'BNS Sher-E-Bangla Hospital Equipment | M/S Oishi Enterprise', 'Supply and installation of specialized hospital equipment for the 50-bed facility at BNS Sher-E-Bangla, Patuakhali.', 2, 1),
(3, 'completed', 'Purbachal New Town internal roads', 'purbachal-new-town-internal-roads', 'assets/images/highway.jpg', 'Construction of internal roads and surface drains in part of Sector 15.', 'Civil engineering works including subgrade preparation, bituminous carpeting, and reinforced concrete surface drainage networks in Sector 15 of Purbachal New Town.', 'RAJUK', 'Sector 15, Purbachal', '2023', 'Purbachal New Town Internal Roads | M/S Oishi Enterprise', 'Construction of internal roads and surface drainage infrastructure in Sector 15, Purbachal New Town.', 3, 1),
(4, 'ongoing', 'BAF Base Bashar officers’ mess', 'baf-base-bashar-officers-mess', 'assets/images/construction.jpg', 'Construction of officers’ accommodation and mess facilities in Tejgaon, including the Phase 2 frame structure.', 'Multi-story RCC frame structure, architectural masonry, electromechanical services, and interior finishing for Bangladesh Air Force Base Bashar officers’ accommodation and mess.', 'Bangladesh Air Force', 'Tejgaon, Dhaka', 'Ongoing', 'BAF Base Bashar Officers Mess | M/S Oishi Enterprise', 'Ongoing construction of BAF Base Bashar officers accommodation and mess facilities in Tejgaon, Dhaka.', 1, 1),
(5, 'ongoing', 'Jolshiri Abashon site development', 'jolshiri-abashon-site-development', 'assets/images/site-development.png', 'Sand filling for Project 2 at Jolshiri Abashon.', 'Large-scale hydraulic sand filling, compaction, and embankment stabilization works for Project 2 residential sectors at Jolshiri Abashon.', 'Bangladesh Army / Jolshiri Abashon', 'Jolshiri Abashon, Narayanganj', 'Ongoing', 'Jolshiri Abashon Site Development | M/S Oishi Enterprise', 'Ongoing site development and sand filling works for Project 2 at Jolshiri Abashon.', 2, 1),
(6, 'ongoing', 'Cumilla Cantonment water treatment', 'cumilla-cantonment-water-treatment', 'assets/images/iron-removal.jpg', 'Supply and installation of an iron removal plant with ancillary works.', 'Design, supply, erection, and commissioning of an industrial-capacity iron removal water treatment plant with pump house and distribution piping at Cumilla Cantonment.', 'Bangladesh Army', 'Cumilla Cantonment', 'Ongoing', 'Cumilla Cantonment Water Treatment | M/S Oishi Enterprise', 'Supply and installation of an iron removal plant with ancillary works at Cumilla Cantonment.', 3, 1);

-- Sample Custom Page
INSERT IGNORE INTO `pages` (`id`, `title`, `slug`, `hero_subtitle`, `content`, `meta_title`, `meta_description`, `is_active`) VALUES
(1, 'Quality & Safety Policy', 'quality-policy', 'Our commitment to engineering excellence and workplace safety', '<p>M/S Oishi Enterprise maintains strict adherence to national building codes, electrical safety standards, and environmental guidelines across every civil, electromechanical, and supply contract.</p><p>Every project undergoes multi-stage quality inspection from material procurement to final commissioning.</p>', 'Quality & Safety Policy | M/S Oishi Enterprise', 'Learn about M/S Oishi Enterprise quality assurance and safety standards across Bangladesh.', 1);
