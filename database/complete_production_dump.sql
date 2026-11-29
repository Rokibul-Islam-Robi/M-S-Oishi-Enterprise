-- M/S Oishi Enterprise Complete Production Database Dump
-- Generated on 2026-11-28 12:27:03
-- Database: oishi_enterprise

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+06:00";

-- --------------------------------------------------------
-- Table structure for table `about_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `about_items`;
CREATE TABLE `about_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `section_type` enum('history','core_value','why_choose') NOT NULL,
  `icon_key` varchar(60) NOT NULL DEFAULT 'shield',
  `badge_text` varchar(80) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `about_items`

INSERT INTO `about_items` (`id`, `section_type`, `icon_key`, `badge_text`, `title`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'history', 'calendar', '2003', 'Foundation & Government Contracting', 'Established M/S Oishi Enterprise in Dhaka Cantonment as a 1st Class Government Contractor, Importer, Indentor, and Local Purchase Supplier.', '1', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('2', 'history', 'layers', '2008 – 2015', 'National Infrastructure & Defense Civil Works', 'Expanded operations into multi-storied buildings, bridges, culverts, roads, and specialized civil works for defense and public sector institutions.', '2', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('3', 'history', 'energy', '2016 – 2022', 'Electromechanical, Road Lighting & Solar Expansion', 'Scaled into 33/11kV substations, Purbachal expressway road lighting, Horizontal Directional Drilling (HDD), water treatment, and solar power systems.', '3', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('4', 'history', 'trending', '2023 – 2026', '103+ Crore TK Turnover & Multi-Sector Leadership', 'Achieved 103,37,69,185.00 TK 5-year construction turnover with top-tier enlistments across CAAB (A-Unltd), MES (Class B), DGDP, Bangladesh Navy, and Mongla Port.', '4', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('5', 'core_value', 'shield', '01', 'Integrity', 'Transparent tendering, ethical procurement, and strict compliance with government and institutional regulations.', '1', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('6', 'core_value', 'award', '02', 'Quality', 'Uncompromising engineering standards, certified materials, and rigorous QA/QC supervision at every site.', '2', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('7', 'core_value', 'check', '03', 'Commitment', 'Delivering on \"Your Dream. Our Commitment.\" with timely execution and dependable after-handover support.', '3', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('8', 'core_value', 'hard-hat', '04', 'Safety', 'Zero-compromise occupational safety protocols for our engineers, site supervisors, and public infrastructure users.', '4', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('9', 'core_value', 'briefcase', '05', 'Professionalism', 'Multidisciplinary engineering teams, structured project management, and disciplined site governance.', '5', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('10', 'core_value', 'layers', '06', 'Accountability', 'Full ownership of project timelines, budgets, technical specifications, and environmental stewardship.', '6', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('11', 'why_choose', 'calendar', '24+ Years', 'Verified Experience', 'Over two decades of proven execution since 2003 across civil, electrical, road lighting, and government supply contracts.', '1', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('12', 'why_choose', 'layers', '1st Class', 'Project Execution Capability', 'Enlisted with CAAB (A-Unltd Civil & E/M), MES (Class B), DGDP (Groups 1–12), Bangladesh Navy (NSSD), and Mongla Port.', '2', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('13', 'why_choose', 'award', 'QA / QC', 'Quality Approach', 'Dedicated QC engineering, modern testing practices, and strict adherence to PWD, LGED, and defense specifications.', '3', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('14', 'why_choose', 'truck', 'Own Fleet', 'Technical Resources & Fleet', 'Equipped with company-owned excavators, bulldozers, dredgers, cranes, rollers, dump trucks, and HDD machinery.', '4', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('15', 'why_choose', 'check', 'Trusted', 'Client Commitment', 'Long-standing trust from Bangladesh Army, Air Force, Navy, BGB, BPDB, Fire Service, and public sector agencies.', '5', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('16', 'why_choose', 'trending', '103.38 Cr', 'Financial Solvency', 'Strong 5-year construction turnover (103,37,69,185.00 TK) backed by sound banking credit facilities and ABC Electrical Licence.', '6', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35');

-- --------------------------------------------------------
-- Table structure for table `capabilities`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `capabilities`;
CREATE TABLE `capabilities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `scope` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_capabilities_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `capabilities`

INSERT INTO `capabilities` (`id`, `title`, `scope`, `image_path`, `sort_order`, `is_active`) VALUES
('1', 'Building construction', 'Civil and structural works', 'assets/images/building.jpg', '1', '1'),
('2', 'Electrical substations', 'Power distribution infrastructure', 'assets/images/power.jpg', '2', '1'),
('3', 'Road lighting', 'Highway and urban lighting systems', 'assets/images/road.jpg', '3', '1'),
('4', 'Solar power plants', 'Clean solar energy generation systems', 'assets/images/solar.jpg', '4', '1'),
('5', 'Medical equipment supply', 'Hospital and healthcare support systems', 'assets/images/hospital.jpg', '5', '1'),
('6', 'Water treatment plants', 'Iron removal and purification facilities', 'assets/images/iron-removal.jpg', '6', '1'),
('7', 'Highway & internal roads', 'Bituminous roads and surface drainage', 'assets/images/highway.jpg', '7', '1');

-- --------------------------------------------------------
-- Table structure for table `clients`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `logo_path` varchar(255) NOT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `sector` varchar(100) NOT NULL DEFAULT 'Government & Infrastructure',
  `linked_project_slug` varchar(220) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_clients_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `clients`

INSERT INTO `clients` (`id`, `name`, `logo_path`, `website_url`, `sector`, `linked_project_slug`, `sort_order`, `is_active`) VALUES
('1', 'Bangladesh Army', 'assets/images/army.png', '', 'Defense & Armed Forces', 'cantonment-site-development-earthworks', '1', '1'),
('2', 'Bangladesh Air Force', 'assets/images/air-force.png', '', 'Defense & Armed Forces', 'baf-base-bashar-officers-mess', '2', '1'),
('3', 'Bangladesh Navy', 'assets/images/navy.png', '', 'Defense & Armed Forces', 'bns-sher-e-bangla-hospital-equipment', '3', '1'),
('4', 'CAAB', 'assets/images/caab.png', '', 'Power, Ports & Institutions', '33-11kv-substation-power-distribution', '4', '1'),
('5', 'Border Guard Bangladesh', 'assets/images/bgb.png', '', 'Defense & Armed Forces', 'cantonment-site-development-earthworks', '5', '1'),
('6', 'Bangladesh Ansar VDP', 'assets/images/ansar-vdp.png', '', 'Defense & Armed Forces', 'cantonment-site-development-earthworks', '6', '1'),
('7', 'Fire Service & Civil Defence', 'assets/images/fire-service.png', '', 'Government & Infrastructure', 'deep-tube-well-iron-removal-plant', '7', '1'),
('8', 'LGED', 'assets/images/lged.png', '', 'Government & Infrastructure', 'deep-tube-well-iron-removal-plant', '8', '1'),
('9', 'BPDB', 'assets/images/bpdb.png', '', 'Power, Ports & Institutions', '33-11kv-substation-power-distribution', '9', '1'),
('10', 'PWD', 'assets/images/pwd.png', '', 'Government & Infrastructure', 'deep-tube-well-iron-removal-plant', '10', '1');

-- --------------------------------------------------------
-- Table structure for table `core_pages_seo`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `core_pages_seo`;
CREATE TABLE `core_pages_seo` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(50) NOT NULL,
  `page_label` varchar(100) NOT NULL,
  `route_path` varchar(100) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `banner_title` varchar(255) DEFAULT NULL,
  `banner_subtitle` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `robots_directive` varchar(100) NOT NULL DEFAULT 'index, follow',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_key` (`page_key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `core_pages_seo`

INSERT INTO `core_pages_seo` (`id`, `page_key`, `page_label`, `route_path`, `banner_image`, `banner_title`, `banner_subtitle`, `meta_title`, `meta_description`, `meta_keywords`, `og_image`, `og_title`, `og_description`, `robots_directive`, `updated_at`) VALUES
('1', 'home', 'Home Page', '/', 'assets/images/building-restored.jpg', 'Building Infrastructure. Powering Progress.', 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.', 'M/S Oishi Enterprise | Infrastructure & Engineering in Bangladesh', 'Explore civil construction, electrical infrastructure and specialist supply projects from M/S Oishi Enterprise in Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 00:28:11'),
('2', 'about', 'About Us', '/about', 'assets/images/building-restored.jpg', 'About M/S Oishi Enterprise', 'Government contractor and supplier in Bangladesh.', 'About Us | M/S Oishi Enterprise', 'Learn about M/S Oishi Enterprise leadership, objectives, and over 24 years of engineering excellence in Bangladesh.', 'Government Contractor Bangladesh', NULL, 'About M/S Oishi Enterprise — 1st Class Contractor', '', 'index, follow', '2026-11-28 12:55:59'),
('3', 'services', 'Services (Scope)', '/services', 'assets/images/power-restored.jpg', 'Scope of works', 'We construct buildings, shape landscapes and care for trees. Our teams also install road lighting, substations and solar power systems, drill routes for underground utilities and supply medical equipment.', 'Services & Capabilities | M/S Oishi Enterprise', 'Explore civil construction, electrical substations, road lighting, solar power, HDD, and medical supply services.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 00:28:11'),
('4', 'projects', 'Projects Portfolio', '/projects', 'assets/images/night-road-restored.jpg', 'Completed & ongoing works', 'Explore our civil construction, electrical substation, road lighting, and specialist supply portfolio across Bangladesh.', 'Projects Portfolio | M/S Oishi Enterprise', 'Explore completed and ongoing infrastructure projects delivered by M/S Oishi Enterprise across Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 00:28:11'),
('5', 'clients', 'Clients & Partners', '/clients', 'assets/images/solar-restored.jpg', 'Organizations We\'ve Worked With', 'Trusted partner for defense, government, and public infrastructure institutions across Bangladesh.', 'Clients & Organizations | M/S Oishi Enterprise', 'Government, defense, and institutional organizations served by M/S Oishi Enterprise.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 00:28:11'),
('6', 'contact', 'Contact Us', '/contact', 'assets/images/building-hero.jpg', 'Contact Us', 'Reach out for civil construction, electrical infrastructure, solar, or specialist supply inquiries.', 'Contact Us | M/S Oishi Enterprise', 'Get in touch with M/S Oishi Enterprise for project tenders, partnerships, and inquiries.', 'Civil Engineering, Solar Power, Dhaka Contractor', NULL, '', '', 'index, follow', '2026-11-28 13:03:42'),
('8', 'gallery', 'Project & Equipment Gallery', '/gallery', 'assets/images/construction.jpg', 'Project & Equipment Gallery', 'Visual showcase of completed infrastructure works alongside our company-owned construction machinery and safety gear.', 'Gallery & Equipment | M/S Oishi Enterprise', 'Browse project photographs and construction equipment fleet of M/S Oishi Enterprise.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 01:47:12'),
('9', 'news', 'News & Updates', '/news', 'assets/images/night-road-restored.jpg', 'News & Project Updates', 'Latest corporate announcements, tender milestones, and ongoing infrastructure progress across Bangladesh.', 'News & Updates | M/S Oishi Enterprise', 'Stay updated on M/S Oishi Enterprise project milestones, enlistments, and corporate announcements.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 01:47:12'),
('10', 'faq', 'Frequently Asked Questions', '/faq', 'assets/images/building-restored.jpg', 'Frequently Asked Questions', 'Clear answers on our engineering services, government enlistments, project inquiries, and tender quotations.', 'FAQ | M/S Oishi Enterprise', 'Frequently asked questions about M/S Oishi Enterprise civil, electrical, and supply services.', NULL, NULL, NULL, NULL, 'index, follow', '2026-11-27 02:09:02');

-- --------------------------------------------------------
-- Table structure for table `equipment`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `equipment`;
CREATE TABLE `equipment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category` enum('Construction Equipment','Machinery','Tools & Testing','Safety Equipment','Office Equipment') NOT NULL DEFAULT 'Construction Equipment',
  `name` varchar(180) NOT NULL,
  `specs` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `quantity_note` varchar(80) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `equipment`

INSERT INTO `equipment` (`id`, `category`, `name`, `specs`, `description`, `image_path`, `quantity_note`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('9', 'Construction Equipment', 'BOMAG Vibratory Road Roller & 10-Wheeler Dump Truck', 'BOMAG Heavy Soil & Asphalt Compactor + 15-Ton Heavy Tipper Dump Truck', 'Heavy compaction and earthmoving fleet for highway base preparation, sub-base densification, and aggregate transport.', 'image/image 46.jpg', 'Available on Demand', '1', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('10', 'Construction Equipment', 'Komatsu PC210 Hydraulic Excavator & CAT D8T Crawler Bulldozer', 'Komatsu 21-Ton Heavy Excavator + Caterpillar D8T Heavy Track-Type Bulldozer', 'High-capacity earthwork, canal excavation, deep trenching, rock pushing, and site preparation machinery.', 'image/image 47.jpg', 'Company-Owned Fleet', '2', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('11', 'Machinery', 'Cutter Suction Dredger Machine & GROVE All-Terrain Mobile Crane', 'Hydraulic River/Canal Cutter Suction Dredger + GROVE Heavy Telescopic Crane', 'Specialized marine waterway dredging for flood control and heavy structural steel erection cranes.', 'image/image 48.jpg', 'Institutional Deployment', '3', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('12', 'Machinery', 'Heavy Industrial Concrete Mixer Machines with Hydraulic Skip Hopper', 'Diesel/Electric Powered Heavy Drum Concrete Mixers with Mechanical Loading Hopper', 'On-site high-throughput concrete batching and mixing for building foundations, culverts, and structural casting.', 'image/image 49.jpg', 'Multiple Site Units', '4', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('13', 'Tools & Testing', '5.5 HP Petrol Concrete Vibration Machines & Immersion Needle Shafts', '5.5 HP High-Frequency Vibration Power Units with Flexible Immersion Poker Needles', 'Essential compaction equipment ensuring void-free, dense, and high-strength concrete for foundations, columns, and slabs.', 'image/image 50.jpg', 'Multi-Unit Fleet', '5', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('14', 'Safety Equipment', 'Comprehensive Site Safety PPE, Fall-Arrest Harnesses & Safety Gear', 'OSHA/CE Certified Hard Hats, High-Visibility Vests, Ear Muffs, Eye Goggles, Full Body Harnesses, Safety Boots & Cones', 'Complete personal protective equipment and site safety demarcation apparatus ensuring zero-accident protocols.', 'image/image 51.jpg', 'Full Workforce Standard', '6', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('15', 'Office Equipment', 'Toyota Land Cruiser Prado SUV & Toyota Premio Inspection Vehicles', 'Toyota Land Cruiser Prado 4WD + Toyota Premio Luxury Sedan', 'Dedicated senior management and executive field inspection vehicles for high-priority defense and institutional sites.', 'image/image 43.jpg', 'Executive Fleet', '7', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('16', 'Office Equipment', 'Nissan Titan XD Heavy Crew Cab Pickup & Field Fleet', 'Nissan Titan XD Heavy-Duty Double Cabin 4x4 Project Support Pickup', 'Rugged all-terrain field support vehicle for engineering supervision, rapid tool transport, and site logistics.', 'image/image 44.jpg', 'Project Operations', '8', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('17', 'Machinery', 'Eicher Heavy Commercial Cargo Truck & JAC Light Mini Transport Truck', 'Eicher Heavy Multi-Axle Cargo Carrier + JAC Light Urban Delivery Mini Truck', 'Materials delivery, structural steel transport, aggregate logistics, and rapid site replenishment fleet.', 'image/image 45.jpg', 'Logistics Fleet', '9', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19');

-- --------------------------------------------------------
-- Table structure for table `faqs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL DEFAULT 'General',
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `faqs`

INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Services & Scope', 'What services and project types does M/S Oishi Enterprise undertake?', 'We undertake 12 specialized categories across Civil & Building Construction, Steel Structures, Road & Infrastructure Development, River Protection & Flood Control, 33/11kV Electrical & Road Lighting, Solar Energy Solutions, Water Supply & Treatment, Land Development, Medical Equipment Supply, General Supply & Procurement, Landscaping, and Renovation.', '1', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02'),
('2', 'Experience & Enlistments', 'What is your government and institutional work experience?', 'Operating since 2003, M/S Oishi Enterprise is a 1st Class Government Contractor enlisted with CAAB (A-Unltd Civil & E/M), MES (Class B), DGDP (Groups 1–12), Bangladesh Navy (NSSD Dhaka), and Mongla Port, with a 5-year construction turnover of 103,37,69,185.00 TK (2022–2026).', '2', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02'),
('3', 'Electrical & Supply', 'Are you licensed for high-voltage electrical and specialized supply contracts?', 'Yes. We hold an Electricity Licensing Board ABC Category Licence (C20230008455) for 33/11kV substations and highway lighting, along with IRC, ERC, and BIAA registrations for medical equipment and institutional procurement.', '3', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02'),
('4', 'Project Inquiries', 'How can institutions or partners submit a project inquiry?', 'You can submit a detailed project inquiry directly through our Contact Us page by specifying your organization, inquiry type, project category/location, estimated budget, and attaching tender or BOQ documents.', '4', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02'),
('5', 'Quotations & Tenders', 'How do we request a formal quotation or tender proposal?', 'Select \"Project Inquiry\" or \"Supply & Procurement\" in our Request a Project Inquiry form on the Contact page, or reach our Head Office at Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment during business hours (Sun–Thu, 9:00 AM – 6:00 PM).', '5', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02');

-- --------------------------------------------------------
-- Table structure for table `inquiries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `organization_designation` varchar(180) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `inquiry_type` varchar(80) NOT NULL DEFAULT 'Project Inquiry',
  `project_category_location` varchar(180) DEFAULT NULL,
  `estimated_budget` varchar(100) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_inquiries_read_created` (`is_read`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `menus`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `menus`;
CREATE TABLE `menus` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `location` enum('header','footer') NOT NULL DEFAULT 'header',
  `label` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `target` enum('_self','_blank') NOT NULL DEFAULT '_self',
  `is_button` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_menus_loc_sort` (`location`,`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `menus`

INSERT INTO `menus` (`id`, `location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`) VALUES
('7', 'footer', 'About Us', '/about', '_self', '0', '1', '1'),
('8', 'footer', 'Services', '/services', '_self', '0', '2', '1'),
('9', 'footer', 'Projects', '/projects', '_self', '0', '3', '1'),
('10', 'footer', 'Contact', '/contact', '_self', '0', '4', '1'),
('11', 'header', 'Home', '/', '_self', '0', '1', '1'),
('12', 'header', 'About Us', '/about', '_self', '0', '2', '1'),
('13', 'header', 'Services', '/services', '_self', '0', '3', '1'),
('14', 'header', 'Projects', '/projects', '_self', '0', '4', '1'),
('16', 'header', 'Gallery', '/gallery', '_self', '0', '6', '1'),
('17', 'header', 'News & Updates', '/news', '_self', '0', '7', '1'),
('18', 'header', 'Contact', '/contact', '_self', '0', '8', '1'),
('19', 'header', 'DOWNLOAD PROFILE', '/download-profile', '_blank', '1', '9', '1'),
('20', 'footer', 'FAQ', '/faq', '_self', '0', '10', '1'),
('21', 'footer', 'Privacy Policy', '/privacy-policy', '_self', '0', '11', '1'),
('22', 'footer', 'Terms of Use', '/terms-of-use', '_self', '0', '12', '1');

-- --------------------------------------------------------
-- Table structure for table `metrics`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `metrics`;
CREATE TABLE `metrics` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `icon_key` varchar(50) NOT NULL DEFAULT 'layers',
  `metric_value` varchar(50) NOT NULL,
  `label` varchar(100) NOT NULL,
  `is_auto_years` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_metrics_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `metrics`

INSERT INTO `metrics` (`id`, `icon_key`, `metric_value`, `label`, `is_auto_years`, `sort_order`, `is_active`) VALUES
('1', 'calendar', '24+', 'Years of experience', '1', '1', '1'),
('2', 'layers', '1,512+', 'Projects delivered', '0', '2', '1'),
('3', 'team', '50+', 'Professionals', '0', '3', '1'),
('4', 'office', '100+', 'Clients served', '0', '4', '1');

-- --------------------------------------------------------
-- Table structure for table `news_posts`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `news_posts`;
CREATE TABLE `news_posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(220) NOT NULL,
  `slug` varchar(240) NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Company Update',
  `published_date` date NOT NULL,
  `summary` text NOT NULL,
  `content` longtext DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `related_project_slug` varchar(220) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_posts`

INSERT INTO `news_posts` (`id`, `title`, `slug`, `category`, `published_date`, `summary`, `content`, `image_path`, `related_project_slug`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'M/S Oishi Enterprise Crosses 103.38 Crore TK 5-Year Construction Turnover', 'crosses-103-crore-5-year-turnover', 'Corporate Milestone', '2026-10-15', 'Audited 2022–2026 construction turnover reached 103,37,69,185.00 TK across civil, electromechanical, and defense supply works.', 'M/S Oishi Enterprise has achieved a verified 5-year construction turnover of 103,37,69,185.00 TK (averaging 20,67,53,837.00 TK annually), reinforcing our financial solvency and execution capacity for mega-scale national infrastructure tenders.', 'assets/images/building-restored.jpg', NULL, '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:47:12'),
('2', 'BAF Base Bashar Officers\' Mess Civil & MEP Works Progressing On Schedule', 'baf-base-bashar-progress-update', 'Project Update', '2026-09-22', 'Structural RCC framing and MEP integration continue at BAF Base Bashar under strict MES and Air Force QA/QC supervision.', 'Our civil and electrical engineering teams are advancing the multi-storied Officers\' Mess facility at BAF Base Bashar, Tejgaon, Dhaka, maintaining strict compliance with defense structural standards and safety protocols.', 'assets/images/building-hero.jpg', 'baf-base-bashar-officers-mess', '2', '1', '2026-11-27 01:47:12', '2026-11-27 02:09:02'),
('3', 'Purbachal Link Road Lighting & 33/11kV Power Projects Commissioned', 'purbachal-road-lighting-commissioned', 'Infrastructure', '2026-08-10', 'High-efficiency LED highway lighting and underground armored cabling completed for safer night-time expressway transit.', 'Executed with automated dusk-to-dawn control panels and HDD underground ducting, our road lighting and substation installations continue to power vital urban corridors.', 'assets/images/night-road-restored.jpg', 'purbachal-link-road-lighting', '3', '1', '2026-11-27 01:47:12', '2026-11-27 02:09:02'),
('4', 'Electricity Licensing Board ABC Category & CAAB A-Unlimited Active', 'abc-electrical-caab-enlistments-active', 'Compliance & Licences', '2026-07-05', 'Full compliance maintained across CAAB A-Unlimited (Civil & E/M), MES Class B, DGDP Groups 1–12, and ABC Electrical Licence.', 'M/S Oishi Enterprise maintains active top-tier government and defense enlistments enabling seamless participation in civil, steel, electrical, solar, water, and medical supply tenders nationwide.', 'assets/images/power-restored.jpg', NULL, '4', '1', '2026-11-27 01:47:12', '2026-11-27 01:47:12');

-- --------------------------------------------------------
-- Table structure for table `objectives`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `objectives`;
CREATE TABLE `objectives` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `icon_key` varchar(50) NOT NULL DEFAULT 'layers',
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_objectives_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `objectives`

INSERT INTO `objectives` (`id`, `icon_key`, `title`, `description`, `sort_order`, `is_active`) VALUES
('1', 'layers', 'Quality construction', 'Deliver works and materials to each client’s specifications.', '1', '1'),
('2', 'team', 'Lasting partnerships', 'Build long-term relationships with clients and suppliers.', '2', '1'),
('3', 'office', 'Market expansion', 'Pursue opportunities in Bangladesh and abroad.', '3', '1'),
('4', 'team', 'Local employment', 'Create opportunities for a skilled local workforce.', '4', '1'),
('5', 'energy', 'Industrial development', 'Support the infrastructure that growing industries need.', '5', '1'),
('6', 'leaf', 'National development', 'Contribute to economic and social development across Bangladesh.', '6', '1');

-- --------------------------------------------------------
-- Table structure for table `page_section_colors`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `page_section_colors`;
CREATE TABLE `page_section_colors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_key` varchar(64) NOT NULL,
  `section_key` varchar(64) NOT NULL,
  `bg_color` varchar(7) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_page_section` (`page_key`,`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `pages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `pages`;
CREATE TABLE `pages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `hero_subtitle` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `no_index` tinyint(1) NOT NULL DEFAULT 0,
  `robots_directive` varchar(100) DEFAULT 'index, follow',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `pages`

INSERT INTO `pages` (`id`, `title`, `slug`, `hero_subtitle`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `og_image`, `og_title`, `og_description`, `no_index`, `robots_directive`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Quality & Safety Policy', 'quality-policy', 'Our commitment to engineering excellence and workplace safety', '<p>M/S Oishi Enterprise maintains strict adherence to national building codes, electrical safety standards, and environmental guidelines across every civil, electromechanical, and supply contract.</p><p>Every project undergoes multi-stage quality inspection from material procurement to final commissioning.</p>', 'Quality & Safety Policy | M/S Oishi Enterprise', 'Learn about M/S Oishi Enterprise quality assurance and safety standards across Bangladesh.', NULL, NULL, NULL, NULL, '0', 'index, follow', '1', '2026-11-26 15:47:12', '2026-11-26 15:47:12'),
('2', 'Privacy Policy', 'privacy-policy', 'How M/S Oishi Enterprise collects, handles, and protects contact-form inquiries, uploaded tender documents, and browsing data.', 'M/S Oishi Enterprise respects your privacy and is committed to protecting personal and institutional information submitted through our website.\n\n1. Information We Collect\nWhen you submit a Project Inquiry or contact form, we collect your name, organization/designation, email address, phone number, project details, and any optional tender, BOQ, or supporting documents you choose to attach.\n\n2. Use of Submitted Data & Uploads\nSubmitted information and uploaded attachments are used strictly to evaluate project scope, prepare engineering quotations, and communicate regarding tenders or partnerships. Files are stored securely and are never sold or shared with unauthorized third parties.\n\n3. Cookies & Analytics\nWe use essential session cookies for security (such as CSRF protection) and basic site operation. No intrusive tracking profiles are created.\n\n4. Data Retention & Contact\nYou may request updates or deletion of your inquiry records at any time by contacting our Head Office at Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206 or emailing oishi.ent2014@gmail.com.', 'Privacy Policy | M/S Oishi Enterprise', 'Privacy Policy explaining contact-form data, tender uploads, cookies, and data handling at M/S Oishi Enterprise.', NULL, NULL, NULL, NULL, '0', 'index, follow', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02'),
('3', 'Terms of Use', 'terms-of-use', 'Site content guidelines, usage conditions, disclaimers, and liability terms for M/S Oishi Enterprise.', 'By accessing and using the M/S Oishi Enterprise website, you agree to comply with the following Terms of Use.\n\n1. Site Content & Intellectual Property\nAll project descriptions, corporate credentials, photographs, and technical profiles published on this website belong to M/S Oishi Enterprise and are provided for informational and institutional evaluation purposes.\n\n2. Usage Conditions\nVisitors may view and download approved corporate materials solely for legitimate business, tender evaluation, or partnership inquiries. Automated scraping, unauthorized reproduction, or misrepresentation of credentials is prohibited.\n\n3. Disclaimers & Verification\nWhile we strive to keep all project, equipment, and enlistment records accurate and current, formal tender submissions and contract terms are governed exclusively by signed official documents and Notices of Award.\n\n4. Limitation of Liability\nM/S Oishi Enterprise shall not be liable for any indirect or consequential damages arising from the use or temporary unavailability of this website.', 'Terms of Use | M/S Oishi Enterprise', 'Terms of Use covering site content, usage conditions, disclaimers, and liability for M/S Oishi Enterprise.', NULL, NULL, NULL, NULL, '0', 'index, follow', '1', '2026-11-27 02:09:02', '2026-11-27 02:09:02');

-- --------------------------------------------------------
-- Table structure for table `project_images`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `project_images`;
CREATE TABLE `project_images` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(200) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_proj_img` (`project_id`,`sort_order`),
  CONSTRAINT `fk_proj_img_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `project_images`

INSERT INTO `project_images` (`id`, `project_id`, `image_path`, `caption`, `sort_order`, `created_at`) VALUES
('22', '1', 'image/image 2.jpg', 'Purbachal 12.30 KM Expressway Night Underpass Illumination', '1', '2026-11-28 16:52:19'),
('23', '1', 'image/image 3.jpg', 'Purbachal 100ft Khal Link Road Night Roundabout Interchange', '2', '2026-11-28 16:52:19'),
('24', '1', 'image/image 4.jpg', '12.30 KM Road & 100ft Wide Khal Daytime Canal Walkway & Dual-Arm Poles', '3', '2026-11-28 16:52:19'),
('25', '1', 'image/image 5.jpg', 'Kuril to Kanchan 12.30 KM Expressway & Waterway Canal View', '4', '2026-11-28 16:52:19'),
('26', '1', 'image/image 6.jpg', 'Purbachal Link Road Daytime Aerial: Underpass, Cloverleaf, Bridges & Canal', '5', '2026-11-28 16:52:19'),
('27', '1', 'image/image 7.jpg', 'Underpass Tunnel Night Roadway & Curved Architectural Sconce Lights', '6', '2026-11-28 16:52:19'),
('28', '1', 'image/image 8.jpg', 'Underpass Tunnel Night Starburst Wall Luminaires & Ceiling Lighting', '7', '2026-11-28 16:52:19'),
('29', '1', 'image/image 9.jpg', 'Cable Installation & Dual-Arm Pole Erection with Boom Crane Truck', '8', '2026-11-28 16:52:19'),
('30', '1', 'image/image 10.jpg', 'Technician Wiring Light Pole over Jolshiri Underpass Bridge (বাংলাদেশ সেনাবাহিনী)', '9', '2026-11-28 16:52:19'),
('31', '1', 'image/image 11.jpg', 'Light Installation with Aerial Bucket Lift (PT160 ISOLI) on Arch Bridge', '10', '2026-11-28 16:52:19'),
('32', '1', 'image/image 12.jpg', 'Boundary Wall & Architectural Railing Light Pole Installation (300ft Road)', '11', '2026-11-28 16:52:19'),
('33', '1', 'image/image 18.jpg', 'Electric Lamp at Dusk & High-Tension Electric Cable Laying on Tall Poles', '12', '2026-11-28 16:52:19'),
('34', '1', 'image/image 19.jpg', 'Smart Road Cable Pulling & Military Logistics Oversight for Luminaire Delivery', '13', '2026-11-28 16:52:19'),
('35', '4', 'image/image 1.jpg', 'BAF Base Bashar Tejgaon: BOQ (12-Storied Foundation) Deep Excavation & Rebar Works', '14', '2026-11-28 16:52:19'),
('36', '7', 'image/image 17.jpg', '33/11kV Substation: High-Voltage Transformers, Energypac Control Panel & Generator', '15', '2026-11-28 16:52:19'),
('37', '20', 'image/image 13.jpg', 'Arboriculture & Tree Plantation along Expressway by CEO & Project Team', '16', '2026-11-28 16:52:19'),
('38', '20', 'image/image 14.jpg', 'Roadside Tree Saplings Planted along 300 Feet Purbachal Median & Embankment', '17', '2026-11-28 16:52:19'),
('39', '20', 'image/image 15.jpg', 'Arboriculture Inauguration & Tree Plantation Ceremony at Purbachal Project', '18', '2026-11-28 16:52:19'),
('40', '20', 'image/image 16.jpg', '3D Architectural Masterplan: Landscaped Roundabout, Canal Bridge & Flower Median', '19', '2026-11-28 16:52:19'),
('41', '20', 'image/image 20.jpg', 'Cable Laying & Ground Earthing Resistance Testing (00.80Ω) at 300 Feet Road', '20', '2026-11-28 16:52:19'),
('42', '20', 'image/image 21.jpg', 'Electric Cable Laying & Canal Bank Trenching under Bangladesh Army Supervision', '21', '2026-11-28 16:52:19'),
('43', '2', 'image/image 22.jpg', 'BNS Sher-E-Bangla: Advanced Hospital ICU, Laboratory & Dialysis Machinery Supply', '22', '2026-11-28 16:52:19'),
('44', '2', 'image/image 23.jpg', 'BNS Sher-E-Bangla: Patient Monitors, CT Scanner, Wheelchairs & Emergency Equipment', '23', '2026-11-28 16:52:19'),
('45', '15', 'image/image 24.jpg', 'Taragonj 10 Bed Hospital (Rangpur) & Borhanuddin 10 Bed Hospital (Bhola)', '24', '2026-11-28 16:52:19'),
('46', '14', 'image/image 25.jpg', 'Madargonj 10 Bed MCWC Hospital Complex & Officers Quarters, Pirgonj, Rangpur', '25', '2026-11-28 16:52:19'),
('47', '14', 'image/image 26.jpg', 'Madargonj MCWC Utilities: Rooftop Solar Array, Kohler Generator, Water Plant & Substation', '26', '2026-11-28 16:52:19'),
('48', '16', 'image/image 27.jpg', 'Oishi Arcadia, Wari: 12-Storied Luxury Residential Tower Masterplan', '27', '2026-11-28 16:52:19'),
('49', '17', 'image/image 28.jpg', 'Oishi Green Florida, Jatrabari: 9-Storied Modern Eco-Conscious Residential Building', '28', '2026-11-28 16:52:19'),
('50', '8', 'image/image 29.jpg', 'Sinha Textile Mills: Heavy Pre-Engineered Steel Frame & Workshop with SENKA Crane', '29', '2026-11-28 16:52:19'),
('51', '8', 'image/image 30.jpg', 'Steel Structure Portfolio: Fakir Fashion (110k Sft), Fakhruddin (88k Sft), Esquire Knit, Euro Footwear', '30', '2026-11-28 16:52:19'),
('52', '8', 'image/image 31.jpg', 'Steel Structure Buildings: Otobi Savar/Narayanganj Units, Pioneer Sweaters, NZ Textile, Paragon Group', '31', '2026-11-28 16:52:19'),
('53', '18', 'image/image 32.jpg', 'Envoy Spinning Mills (190,980 Sft), Energypac G-2 (27,000 Sft) & Envoy BBT Bridge', '32', '2026-11-28 16:52:19'),
('54', '19', 'image/image 33.jpg', 'Comilla EPZ Textile Mills: 3-Story Modular Container Office & Logistics Warehouse', '33', '2026-11-28 16:52:19'),
('55', '19', 'image/image 34.jpg', 'Adamjee EPZ Narayanganj: Pre-Engineered Industrial Warehouse & Multi-Bay Facility', '34', '2026-11-28 16:52:19'),
('56', '13', 'image/image 35.jpg', 'Heavy Structural Steel Supply: Industrial I-Beams Yard Stock & Cross-Sections', '35', '2026-11-28 16:52:19'),
('57', '13', 'image/image 36.jpg', 'Heavy Structural Steel Supply: Mill-Certified H-Beams (DIN Standard Specifications)', '36', '2026-11-28 16:52:19'),
('58', '13', 'image/image 37.jpg', 'Construction Materials Supply: High-Grade Deformed Steel Rebar & Structural MS Angles', '37', '2026-11-28 16:52:19'),
('59', '13', 'image/image 38.jpg', 'Industrial Raw Materials Supply: Hot-Rolled Heavy Steel Plates & Cold-Rolled Metal Coils', '38', '2026-11-28 16:52:19'),
('60', '13', 'image/image 39.jpg', 'PEB Materials Supply: Corrugated Color-Coated Roofing Sheets (PPGI) & MS Color Coils', '39', '2026-11-28 16:52:19'),
('61', '13', 'image/image 40.jpg', 'Aggregate Materials Supply: High-Grade Crushed Granite Stone Chips, Ballast & River Gravel', '40', '2026-11-28 16:52:19'),
('62', '13', 'image/image 41.jpg', 'Aggregate Materials Supply: Multi-Grade Construction Chips, Silica & Quartz Pebbles', '41', '2026-11-28 16:52:19'),
('63', '13', 'image/image 42.jpg', 'Construction Materials Supply: Coarse High-FM Sylhet Sand Stockpiles', '42', '2026-11-28 16:52:19');

-- --------------------------------------------------------
-- Table structure for table `projects`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `status_type` enum('completed','ongoing') NOT NULL DEFAULT 'completed',
  `category` varchar(100) NOT NULL DEFAULT 'Building & Civil Construction',
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `short_description` text NOT NULL,
  `full_description` longtext DEFAULT NULL,
  `highlights` text DEFAULT NULL,
  `client_name` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `completion_year` varchar(20) DEFAULT NULL,
  `contract_value` varchar(120) DEFAULT NULL,
  `project_duration` varchar(120) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots_directive` varchar(100) DEFAULT 'index, follow',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_projects_status_sort` (`status_type`,`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `projects`

INSERT INTO `projects` (`id`, `status_type`, `category`, `title`, `slug`, `thumbnail_path`, `short_description`, `full_description`, `highlights`, `client_name`, `location`, `completion_year`, `contract_value`, `project_duration`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `robots_directive`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'completed', 'Highway & Road Lighting', '12.30 KM Purbachal Link Road (Kuril to Kanchan) 100\' Khal Highway Lighting & Underpass', 'purbachal-link-road-lighting', 'image/image 2.jpg', 'Supply, fitting and fixing of electric lamps for both sides of the 12.30 KM road (Kuril to Kanchan) under excavation and development of 100\' wide khal along both sides of Purbachal link road project.', 'Complete highway illumination project covering 12.30 km of dual carriageway from Kuril Flyover to Kanchan Bridge, including poles, underground cabling, feeder pillars, and high-efficiency LED luminaires.', '12.30 KM Expressway Lighting\nUnderpass & Tunnel Illumination\nArchitectural Bridge Sconces\nDual-Arm Decorative Pole Erection\nSmart Road Underground Cabling', 'RAJUK / Bangladesh Army', 'Kuril to Kanchan, Purbachal, Dhaka', '2023', 'Multi-Phase Infrastructure CA', '24 Months', 'Purbachal Link Road Lighting Project | M/S Oishi Enterprise', 'Supply and installation of 12.30 km road lighting along Purbachal Link Road from Kuril to Kanchan.', NULL, NULL, NULL, NULL, 'index, follow', '1', '1', '2026-11-26 16:03:33', '2026-11-28 16:52:19'),
('2', 'completed', 'Specialist Supply', 'Medical & Diagnostic Healthcare Equipment Supply - BNS Sher-E-Bangla, Patuakhali', 'bns-sher-e-bangla-hospital-equipment', 'image/image 23.jpg', 'Supply, testing, commissioning, and institutional delivery of specialized medical equipment, ICU machinery, dialysis units, and diagnostic devices for BNS Sher-E-Bangla Naval Base Hospital.', 'Turnkey medical equipment supply, installation, calibration, and staff orientation for the 50-bed BNS Sher-E-Bangla naval hospital in Patuakhali.', 'ICU & Dialysis Medical Machinery\nDigital CT Scanner & Ultrasound Probes\nPatient Vital Monitors & Defibrillators\nHospital Beds, Wheelchairs & Oxygen Cylinders\nSpecialized Defense Supply', 'Bangladesh Navy', 'BNS Sher-E-Bangla, Patuakhali', '2023', 'Classified Defense Tender', '12 Months', 'BNS Sher-E-Bangla Hospital Equipment | M/S Oishi Enterprise', 'Supply and installation of specialized hospital equipment for the 50-bed facility at BNS Sher-E-Bangla, Patuakhali.', NULL, NULL, NULL, NULL, 'index, follow', '2', '1', '2026-11-26 16:03:33', '2026-11-28 16:52:19'),
('3', 'completed', 'Electrical & Electromechanical', 'Purbachal New Town internal roads', 'purbachal-new-town-internal-roads', 'assets/images/highway.jpg', 'Construction of internal roads and surface drains in part of Sector 15.', 'Civil engineering works including subgrade preparation, bituminous carpeting, and reinforced concrete surface drainage networks in Sector 15 of Purbachal New Town.', 'High-efficiency LED highway lighting poles installed|Underground armored power cabling & feeder pillars|Automated dusk-to-dawn lighting control panels|Full compliance with RAJUK & BPDB safety standards', 'RAJUK', 'Sector 15, Purbachal', '2023', NULL, '2022 – 2023', 'Purbachal New Town Internal Roads | M/S Oishi Enterprise', 'Construction of internal roads and surface drainage infrastructure in Sector 15, Purbachal New Town.', NULL, NULL, NULL, NULL, 'index, follow', '3', '1', '2026-11-26 16:03:33', '2026-11-27 01:32:33'),
('4', 'ongoing', 'Civil & Building Construction', 'Construction of BOQ (12-Storied Foundation / 150\' Height) Officers Mess - BAF Base Bashar', 'baf-base-bashar-officers-mess', 'image/image 1.jpg', 'Construction of BOQ (12-storied 1 foundation / 150 feet height) 1x basement including internal and external services after demolition of old BOQ in Officers Mess Area at BAF Base Bashar, Tejgaon (1st Phase of 4 Phases).', 'Multi-story RCC frame structure, architectural masonry, electromechanical services, and interior finishing for Bangladesh Air Force Base Bashar officers’ accommodation and mess.', '12-Storied Heavy Structural Foundation\n1x Full Underground Basement\nCivil Structural Concrete & Steel Rebar\nInternal & External MEP Services\nCA NO. CE AIR/249, 250, 251 OF 2022-2023', 'Bangladesh Air Force (BAF)', 'BAF Base Bashar, Tejgaon, Dhaka', '2023', 'CA NO. CE AIR/249, 250, 251 OF 2022-2023', '18 Months', 'BAF Base Bashar Officers Mess | M/S Oishi Enterprise', 'Ongoing construction of BAF Base Bashar officers accommodation and mess facilities in Tejgaon, Dhaka.', NULL, NULL, NULL, NULL, 'index, follow', '1', '1', '2026-11-26 16:03:33', '2026-11-28 16:52:19'),
('5', 'ongoing', 'Building & Civil Construction', 'Jolshiri Abashon site development', 'jolshiri-abashon-site-development', 'assets/images/site-development.png', 'Sand filling for Project 2 at Jolshiri Abashon.', 'Large-scale hydraulic sand filling, compaction, and embankment stabilization works for Project 2 residential sectors at Jolshiri Abashon.', NULL, 'Bangladesh Army / Jolshiri Abashon', 'Jolshiri Abashon, Narayanganj', 'Ongoing', NULL, NULL, 'Jolshiri Abashon Site Development | M/S Oishi Enterprise', 'Ongoing site development and sand filling works for Project 2 at Jolshiri Abashon.', NULL, NULL, NULL, NULL, 'index, follow', '2', '1', '2026-11-26 16:03:33', '2026-11-26 16:03:33'),
('6', 'ongoing', 'Building & Civil Construction', 'Cumilla Cantonment water treatment', 'cumilla-cantonment-water-treatment', 'assets/images/iron-removal.jpg', 'Supply and installation of an iron removal plant with ancillary works.', 'Design, supply, erection, and commissioning of an industrial-capacity iron removal water treatment plant with pump house and distribution piping at Cumilla Cantonment.', NULL, 'Bangladesh Army', 'Cumilla Cantonment', 'Ongoing', NULL, NULL, 'Cumilla Cantonment Water Treatment | M/S Oishi Enterprise', 'Supply and installation of an iron removal plant with ancillary works at Cumilla Cantonment.', NULL, NULL, NULL, NULL, 'index, follow', '3', '1', '2026-11-26 16:03:33', '2026-11-26 16:03:33'),
('7', 'completed', 'Electrical Substation & Power', '33/11kV Substation & Power Distribution Project - 300 Feet Purbachal', '33-11kv-substation-power-distribution', 'image/image 17.jpg', 'High-voltage substation equipment installation, power transformers, Energypac HT/LT distribution control panels, standby FSBC generators, and high-tension underground power distribution.', 'Executed under our ABC Electrical Contractor Licence (C20230008455), delivering complete 33/11kV transformer bays, switchgear panels, earthing grids, and underground HT/LT power distribution.', '33/11kV Power Transformers\nEnergypac Distribution Switchgear Panels\nSoundproof Standby Generators\nSubstation Civil Foundation & Yard\nEarthing Pit & Ground Resistance Testing (00.80Ω)', 'BPDB / RAJUK / 300 Feet Project', 'Purbachal 300 Feet Expressway, Dhaka', '2023', 'Major Electromechanical Package', '14 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '4', '1', '2026-11-27 01:32:33', '2026-11-28 16:52:19'),
('8', 'completed', 'Steel Structure & Industrial', 'Sinha Textile Mills - Pre-Engineered Steel Structure Industrial Complex', 'caab-steel-hangar-workshop', 'image/image 29.jpg', 'Turnkey engineering, fabrication and erection of heavy pre-engineered steel buildings (PEB), multi-tier industrial skeleton framing, overhead SENKA crane runway beams, and factory workshops.', 'Turnkey steel structure fabrication, crane-assisted erection, insulated roofing, and heavy-duty industrial flooring delivered under CAAB A-Unlimited Civil & E/M enlistment standards.', 'Heavy Multi-Tier Steel Skeleton Framing\nPre-Engineered Building (PEB) Engineering\nSENKA Overhead Traveling Crane Beam System\nHeavy Workshop & Production Floors\nRoof Truss & Industrial Sheeting', 'Sinha Textile Mills Ltd.', 'Narayanganj / Gazipur Industrial Zone', '2022', 'Industrial PEB Contract', '16 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '5', '1', '2026-11-27 01:32:33', '2026-11-28 16:52:19'),
('9', 'completed', 'Infrastructure & Roads', 'Cantonment Access Road, Drainage & Culvert Upgrade', 'cantonment-access-road-drainage', 'assets/images/highway.jpg', 'Bituminous carpeting, RCC box culverts, and roadside storm drainage network.', 'Upgraded critical institutional road corridors using company-owned vibratory rollers, excavators, and asphalt paving teams for durable all-weather heavy vehicle movement.', 'Dense bituminous carpeting & sub-base compaction|RCC box culverts & retaining edge kerbs|Integrated storm water drainage & road markings|Completed ahead of schedule with zero traffic disruption', 'Military Engineer Services (MES)', 'Dhaka Cantonment', '2024', NULL, '2023 – 2024', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '6', '1', '2026-11-27 01:32:33', '2026-11-27 01:32:33'),
('10', 'completed', 'Water Supply & Treatment', 'Deep Tube Well & Iron Removal Water Treatment Plant', 'deep-tube-well-iron-removal-plant', 'assets/images/iron-removal.jpg', 'Installation of high-capacity deep tube well, iron removal filtration plant, and overhead distribution.', 'Designed and commissioned an institutional potable water treatment system featuring automated aeration, multi-media iron removal filters, and pressurized distribution piping.', 'High-yield deep tube well drilling & submersible pump|Multi-stage iron removal & filtration plant|Overhead reservoir & pressurized supply lines|Lab-verified potable water quality compliance', 'LGED / Institutional Complex', 'Gazipur', '2023', NULL, '2022 – 2023', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '7', '1', '2026-11-27 01:32:33', '2026-11-27 01:32:33'),
('11', 'ongoing', 'River Protection & Embankment', 'Mongla Port Embankment & Riverbank Revetment Works', 'mongla-port-riverbank-revetment', 'assets/images/road.jpg', 'CC block revetment, geo-textile filter placement, and flood protection embankment strengthening.', 'Ongoing hydraulic erosion-control project protecting port access corridors through precision geo-bag dumping, interlocking CC block pitching, and slope stabilization.', 'Interlocking CC block revetment & slope pitching|Geo-textile & geo-bag erosion protection|Hydraulic & tidal zone construction supervision|Mongla Port Authority technical compliance', 'Mongla Port Authority', 'Khulna / Mongla', 'Ongoing', NULL, '2025 – Ongoing', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '8', '1', '2026-11-27 01:32:33', '2026-11-27 01:32:33'),
('12', 'completed', 'Land Development & Earthworks', 'Cantonment Site Development & Hydraulic Land Filling', 'cantonment-site-development-earthworks', 'assets/images/site-development.png', 'Large-scale earthwork excavation, hydraulic sand filling, laser leveling, and soil compaction.', 'Prepared multi-acre institutional development plots using our own fleet of dredgers, bulldozers, excavators, and dump trucks to achieve engineered bearing capacity.', 'Bulk hydraulic sand filling & earthwork grading|Geotechnical compaction & Proctor density testing|Perimeter drainage & boundary embankment|Executed with 100% company-owned heavy machinery', 'Bangladesh Army / Defense Works', 'Savar & Dhaka', '2024', NULL, '2023 – 2024', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '9', '1', '2026-11-27 01:32:33', '2026-11-27 01:32:33'),
('13', 'completed', 'Specialist Supply', 'Heavy Structural Steel, Stone Chips & Construction Materials Supply', 'dgdp-technical-material-supply', 'image/image 35.jpg', 'All kinds of import and local purchase supply of structural steel I-beams, H-beams, deformed rebar rods, MS angles, stone chips, Sylhet sand, and color-coated PEB roofing sheets.', 'Executed under DGDP (Groups 1–12) and NSSD Dhaka enlistments, ensuring timely customs clearance, quality testing, and warehouse delivery across defense depots.', 'Heavy Structural I-Beams & H-Beams\nDeformed TMT Steel Rebar & MS Angles\nHeavy Steel Plates & Hot-Rolled Coils\nCorrugated Color Roofing Sheets (PPGI)\nSylhet Coarse Sand & Graded Stone Chips', 'DGDP / Bangladesh Navy / MES / Institutional Contractors', 'Dhaka, Chittagong & Nationwide Deliveries', 'Ongoing', 'Framework Supply Contracts', 'Annual Framework', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '10', '1', '2026-11-27 01:32:33', '2026-11-28 16:52:19'),
('14', 'completed', 'Civil & Building Construction', 'Madargonj 10 Bed MCWC Healthcare Complex, Pirgonj, Rangpur', 'madargonj-10-bed-mcwc-hospital-complex', 'image/image 25.jpg', 'Construction of modern multi-storied 10-bed Mother & Child Welfare Center (MCWC) hospital building, entry gate, residential staff quarters, and complete MEP utility infrastructure in Rangpur.', NULL, 'Multi-Storied Modern Hospital Building\nStaff & Officers Residential Quarters\nRooftop Solar Photovoltaic Power Array\nKohler Commercial Standby Generator\nDeep Tube Well & Water Filtration Plant\nTransformer Substation & Carrier AC Systems', 'Ministry of Health and Family Welfare', 'Mitipur, Pirgonj, Rangpur', '2023', 'Government Healthcare Package', '18 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '14', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('15', 'completed', 'Civil & Building Construction', 'Taragonj 10 Bed Hospital (Rangpur) & Borhanuddin 10 Bed Hospital (Bhola)', 'taragonj-borhanuddin-10-bed-hospitals', 'image/image 24.jpg', 'Civil construction of two 10-bed Mother & Child Welfare Center (MCWC) government hospital complexes including main wards, administrative wings, boundary walls, and entrance gates.', NULL, 'Taragonj 10 Bed MCWC Hospital (Rangpur)\nBorhanuddin 10 Bed MCWC Hospital (Bhola)\nFull Civil & Reinforced Concrete Works\nBoundary Walls & Architectural Gates\nSanitary, Plumbing & Electrical Services', 'Ministry of Health and Family Welfare / LGED', 'Taragonj (Rangpur) & Borhanuddin (Bhola)', '2022', 'Health Infrastructure CA', '16 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '15', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('16', 'completed', 'Civil & Building Construction', 'Oishi Arcadia - 12-Storied Luxury Residential Complex, Wari', 'oishi-arcadia-wari-residential-complex', 'image/image 27.jpg', 'Architectural design, structural engineering and construction of a 12-storied contemporary residential apartment building featuring modern stone cladding, vertical greenery, and secured basement parking.', NULL, '12-Storied Luxury Residential Tower\nModern Architectural Terraces & Balconies\nStone Accent & Vertical Landscaping Facade\nBasement Vehicle Parking & Standby Power\nPrime Wari Urban Location', 'Oishi Real Estate & Private Landowners', 'Plot 12A, Wari, Dhaka', '2023', 'Commercial Real Estate Development', '24 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '16', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('17', 'completed', 'Civil & Building Construction', 'Oishi Green Florida - 9-Storied Modern Residential Tower, Jatrabari', 'oishi-green-florida-jatrabari', 'image/image 28.jpg', 'Development and construction of 9-storied eco-conscious residential building with modern glass facades, rooftop gardens, spacious apartments, and secured entry plaza.', NULL, '9-Storied Modern Apartment Tower\nRooftop Garden & Green Community Space\nLarge Glass Windows & Natural Ventilation\nSecured Ground Floor Entry & Parking\nTurnkey Civil & Finishing Works', 'Oishi Real Estate Development', 'Jatrabari, Dhaka', '2022', 'Residential Housing Project', '20 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '17', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('18', 'completed', 'Steel Structure & Industrial', 'Envoy Group & Energypac Industrial Complexes (1,90,980 Sft), Valuka & Tejgaon', 'envoy-group-spinning-mills-and-denim', 'image/image 32.jpg', 'Multi-facility industrial construction including Envoy Spinning Mills (1,90,980 Sft), Envoy Rope Denim (33,277 Sft), Envoy BBT Bridge, Energypac G-2 (27,000 Sft Tejgaon), and Energypac Power Generation (44,945 Sft Faridpur).', NULL, 'Envoy Spinning Mills: 1,90,980 Sft (Valuka)\nEnergypac Power Generation: 44,945 Sft (Faridpur)\nEnvoy Rope Denim: 33,277 Sft (Valuka)\nEnergypac G-2 Commercial Facility: 27,000 Sft (Tejgaon)\nEnvoy Overhead Enclosed BBT Utility Bridge', 'Envoy Group / Energypac Power Generation', 'Valuka, Faridpur & Tejgaon, Dhaka', '2021', 'Major Industrial PEB Portfolio', '30 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '18', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('19', 'completed', 'Steel Structure & Industrial', 'Comilla EPZ & Adamjee EPZ Industrial Warehouses and Modular Facilities', 'comilla-epz-adamjee-epz-industrial-warehouses', 'image/image 34.jpg', 'Construction of large pre-engineered storage warehouses, multi-bay rolling shutter loading bays, and 3-storied modular site container office complexes across Comilla and Adamjee Export Processing Zones.', NULL, 'Comilla EPZ Textile Mills Mega Warehouse\n3-Story Modular Container Office Complex\nAdamjee EPZ Multi-Bay Logistics Warehouses\nIndustrial Rolling Shutter Loading Docks\nHeavy-Duty Concrete Aprons & Pavements', 'BEPZA / Export Processing Zone Tenants', 'Comilla EPZ & Adamjee EPZ, Narayanganj', '2022', 'EPZ Infrastructure Contract', '18 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '19', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19'),
('20', 'completed', 'Infrastructure & Roads', 'Purbachal 300 Feet Smart Road Cable Laying, Electric Pits & Arboriculture', 'purbachal-smart-road-cable-laying-and-earthworks', 'image/image 20.jpg', 'Comprehensive infrastructure development along Purbachal 300 Feet Road including underground electrical cable trenching under Bangladesh Army supervision, cast-in-situ concrete electric pits, and arboriculture tree plantation.', NULL, 'Underground High-Tension Cable Trenching\nArmy Engineering Supervision Collaboration\nCast-in-Situ Reinforced Electric Pits\nDigital Earthing Resistance Testing (00.80Ω)\nArboriculture Expressway Tree Plantation', 'Bangladesh Army / RAJUK', 'Purbachal 300 Feet Smart Road, Dhaka', '2023', 'Smart Infrastructure Package', '18 Months', NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', '20', '1', '2026-11-28 16:52:19', '2026-11-28 16:52:19');

-- --------------------------------------------------------
-- Table structure for table `resources`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `resources`;
CREATE TABLE `resources` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `doc_type` enum('license','enlistment','certificate','work_order','profile') NOT NULL DEFAULT 'license',
  `title` varchar(200) NOT NULL,
  `authority` varchar(180) NOT NULL,
  `reference_no` varchar(120) DEFAULT NULL,
  `issue_date` varchar(60) DEFAULT NULL,
  `expiry_date` varchar(60) DEFAULT NULL,
  `valid_until` varchar(80) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `resources`

INSERT INTO `resources` (`id`, `doc_type`, `title`, `authority`, `reference_no`, `issue_date`, `expiry_date`, `valid_until`, `summary`, `file_path`, `sort_order`, `is_active`, `is_public`, `created_at`, `updated_at`) VALUES
('1', 'enlistment', 'CAAB A-Unlimited Enlistment (Civil & E/M)', 'Civil Aviation Authority of Bangladesh (CAAB)', 'Class A-Unltd (Civil & E/M)', 'Verified', 'Active', 'Active', 'Approved 1st Class unlimited category contractor for civil buildings, runways, steel hangars, and electromechanical airport works.', NULL, '1', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('2', 'enlistment', 'MES Class B Contractor Enlistment', 'Military Engineer Services (MES)', 'Index: E in C/B-199', 'Verified', 'Active', 'Active', 'Enlisted defense contractor executing cantonment buildings, roads, drainage, and specialized military infrastructure.', NULL, '2', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('3', 'enlistment', 'DGDP Defense Procurement Enlistment', 'Directorate General of Defence Purchase (DGDP)', 'Groups 1 – 12', 'Verified', 'Active', 'Active', 'Authorized supplier and indentor across DGDP Groups 1 to 12 for medical, technical, engineering, and general defense stores.', NULL, '3', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('4', 'enlistment', 'Bangladesh Navy & Mongla Port Enlistment', 'NSSD Dhaka & Mongla Port Authority', 'Approved Supplier & Contractor', 'Verified', 'Active', 'Active', 'Enlisted for naval hospital medical equipment supply, port civil works, and riverbank embankment protection.', NULL, '4', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('5', 'license', 'Electricity Licensing Board ABC Category Licence', 'Electricity Licensing Board, Bangladesh', 'Licence No: C20230008455', '2023', 'Active (ABC Cat.)', 'Active', 'Licensed for high-voltage 33/11kV substations, transformers, switchgear, and expressway lighting installations.', NULL, '5', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('6', 'license', 'Dhaka Cantonment Board Trade Licence', 'Dhaka Cantonment Board', 'Registered Trade Licence', 'Verified', '2026–2027', '2026–2027', 'Registered 1st Class Government Contractor, Importer, Indentor & Local Purchase Supplier headquartered in Dhaka Cantonment.', NULL, '6', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('7', 'license', 'NBR Tax & VAT Registration (TIN / BIN)', 'National Board of Revenue (NBR)', 'TIN: 255414804170 | BIN: 002361795-0301', 'Verified', 'Active', 'Active', 'Full corporate income tax and VAT compliance for government and institutional tenders.', NULL, '7', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('8', 'license', 'Import & Export Registration (IRC / ERC) & BIAA', 'CCI&E / Bangladesh Indenting Agents Assoc.', 'IRC, ERC & BIAA Member', 'Verified', 'Active', 'Active', 'Authorized international importer and indenting partner for medical, industrial, and electromechanical equipment.', NULL, '8', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('9', 'certificate', '5-Year Construction Turnover & Financial Solvency', 'Audited Financial & Bank Certification', '103,37,69,185.00 TK (2022–2026)', '2022–2026', 'Audited', 'Verified', 'Verified 5-year construction turnover averaging 20,67,53,837.00 TK annually with sound banking credit facilities.', NULL, '9', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('10', 'work_order', 'Work Orders, NOAs & Completion Certificates', 'MES, CAAB, RAJUK, BPDB, LGED, Navy', 'Verified Portfolio Archive', 'Verified', 'Ongoing & Completed', 'Ongoing & Completed', 'Certified Notices of Award (NOA), work orders, payment certificates, and satisfactory completion records.', NULL, '10', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('11', 'profile', 'M/S Oishi Enterprise Corporate Profile Book', 'M/S Oishi Enterprise', 'Profile Book-6 (144 Pages)', '2026 Edition', 'Current', '2026 Edition', 'Complete corporate profile including enlistments, turnover, machinery fleet, manpower, and completed project records.', 'Profile Book-6.pdf', '11', '1', '1', '2026-11-27 01:47:12', '2026-11-27 01:57:41'),
('16', 'work_order', 'Confidential Defense NOA & Bank Solvency Pack (Internal Archive)', 'MES / DGDP / Scheduled Bank', 'CMS-PRIVATE-ARCHIVE', '2026', 'Internal Only', 'Confidential', 'Stored privately in the CMS for tender reference; hidden from public visitors per Document Display Standards.', NULL, '99', '1', '0', '2026-11-27 01:57:41', '2026-11-27 01:57:41');

-- --------------------------------------------------------
-- Table structure for table `seo_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `site_title_suffix` varchar(150) NOT NULL DEFAULT 'M/S Oishi Enterprise',
  `default_meta_title` varchar(255) NOT NULL,
  `default_meta_description` text DEFAULT NULL,
  `default_meta_keywords` text DEFAULT NULL,
  `canonical_base_url` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `twitter_card` varchar(50) NOT NULL DEFAULT 'summary_large_image',
  `robots_directive` varchar(100) NOT NULL DEFAULT 'index, follow',
  `robots_txt_content` text DEFAULT NULL,
  `google_verification` varchar(255) DEFAULT NULL,
  `google_analytics_id` varchar(100) DEFAULT NULL,
  `schema_org_type` varchar(100) NOT NULL DEFAULT 'Organization',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `seo_settings`

INSERT INTO `seo_settings` (`id`, `site_title_suffix`, `default_meta_title`, `default_meta_description`, `default_meta_keywords`, `canonical_base_url`, `og_image`, `twitter_card`, `robots_directive`, `robots_txt_content`, `google_verification`, `google_analytics_id`, `schema_org_type`, `updated_at`) VALUES
('1', 'M/S Oishi Enterprise', 'M/S Oishi Enterprise | Infrastructure & Engineering in Bangladesh', 'Explore civil construction, electrical infrastructure and specialist supply projects from M/S Oishi Enterprise in Bangladesh.', 'Oishi Enterprise, civil construction Bangladesh, electrical substations, road lighting, solar power, government contractor Dhaka', '', 'assets/images/building-restored.jpg', 'summary_large_image', 'index, follow', 'User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /config/\nDisallow: /core/\n', '', '', 'Organization', '2026-11-26 15:47:12');

-- --------------------------------------------------------
-- Table structure for table `services`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `icon_key` varchar(50) NOT NULL DEFAULT 'office',
  `title` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `category_group` varchar(100) NOT NULL DEFAULT 'Civil & Infrastructure',
  `short_description` text NOT NULL,
  `full_description` text DEFAULT NULL,
  `deliverables` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots_directive` varchar(100) DEFAULT 'index, follow',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_services_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `services`

INSERT INTO `services` (`id`, `icon_key`, `title`, `slug`, `category_group`, `short_description`, `full_description`, `deliverables`, `image_path`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `robots_directive`, `sort_order`, `is_active`) VALUES
('9', 'office', 'Civil & Building Construction', 'civil-building-construction', 'Civil & Infrastructure', 'Residential, commercial, institutional and government buildings; structural and ancillary works.', 'We execute multi-storied residential, commercial, defense, and government institutional buildings with strict adherence to PWD, LGED, MES, and CAAB structural standards—covering RCC foundations, piling, finishing, and ancillary infrastructure.', 'Multi-storied RCC & institutional building construction|Deep piling, foundation & structural framing|Architectural finishing, MEP integration & QA/QC testing|Turnkey defense & government facility handover', 'image/image 25.jpg', 'Civil & Building Construction | M/S Oishi Enterprise', '1st Class Government Contractor for residential, commercial, institutional, and defense building construction in Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '1', '1'),
('10', 'layers', 'Steel Structure & Industrial Construction', 'steel-structure-industrial-construction', 'Civil & Infrastructure', 'Steel sheds, industrial structures, fabrication, erection and warehouse-related works.', 'End-to-end pre-engineered steel buildings (PEB), heavy industrial sheds, aircraft hangars, and logistics warehouses engineered for high load capacity, rapid erection, and long-term structural durability.', 'Pre-engineered steel buildings (PEB) & industrial sheds|Structural steel fabrication, welding & precision erection|Industrial flooring, roofing & cladding systems|Warehouse, depot & workshop civil-steel integration', 'image/image 29.jpg', 'Steel Structure & Industrial Construction | M/S Oishi Enterprise', 'Pre-engineered steel structures, industrial sheds, fabrication, and warehouse construction across Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '2', '1'),
('11', 'truck', 'Road & Infrastructure Development', 'road-infrastructure-development', 'Civil & Infrastructure', 'Roads, drainage, infrastructure development, earthworks and site development.', 'Comprehensive highway, cantonment road, bridge, culvert, and storm drainage engineering delivered with our company-owned fleet of excavators, rollers, pavers, and dump trucks.', 'Bituminous carpeting, RCC roads & expressway corridors|Bridges, box culverts & retaining wall structures|Urban storm drainage & roadside kerb networks|Heavy compaction, sub-base & earthwork grading', 'image/image 6.jpg', 'Road & Infrastructure Development | M/S Oishi Enterprise', 'Roads, bridges, drainage, and public infrastructure development by M/S Oishi Enterprise.', NULL, NULL, NULL, NULL, 'index, follow', '3', '1'),
('12', 'shield', 'River Protection & Flood Control', 'river-protection-flood-control', 'Civil & Infrastructure', 'Riverbank protection, revetment, embankment and erosion-control works.', 'Specialized hydraulic and geotechnical protection works including CC block revetment, geo-bag dumping, embankment strengthening, and river erosion control for vulnerable waterways and port zones.', 'CC block & geo-textile riverbank revetment|Flood control embankments & slope stabilization|Dredging support & erosion-control engineering|Port, jetty & coastal protection infrastructure', 'image/image 48.jpg', 'River Protection & Flood Control | M/S Oishi Enterprise', 'Riverbank protection, revetment, embankment, and flood erosion-control engineering in Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '4', '1'),
('13', 'energy', 'Electrical & Electromechanical Works', 'electrical-electromechanical-works', 'Electromechanical & Energy', 'Electrical installations, substations, transformers, power distribution and lighting.', 'Licensed ABC Category (C20230008455) electrical and electromechanical contractor delivering 33/11kV substations, HT/LT distribution lines, expressway LED road lighting, and Horizontal Directional Drilling (HDD) underground cabling.', '33/11kV substation, transformer & switchgear installation|Expressway & cantonment LED road lighting (Purbachal 300ft)|Horizontal Directional Drilling (HDD) underground utility routing|HT/LT overhead & underground power distribution networks', 'image/image 17.jpg', 'Electrical & Electromechanical Works | M/S Oishi Enterprise', 'ABC-licensed 33/11kV substations, road lighting, HDD utility drilling, and electromechanical works.', NULL, NULL, NULL, NULL, 'index, follow', '5', '1'),
('14', 'solar', 'Solar Energy Solutions', 'solar-energy-solutions', 'Electromechanical & Energy', 'Solar power systems and related electrical installations.', 'Clean, resilient on-grid and off-grid solar photovoltaic power plants, rooftop institutional arrays, and solar street lighting engineered for government complexes, defense bases, and industrial facilities.', 'Institutional & industrial rooftop solar PV systems|On-grid net-metered & hybrid battery storage plants|Solar-powered street & perimeter security lighting|Inverter, earthing & lightning protection integration', 'image/image 26.jpg', 'Solar Energy Solutions | M/S Oishi Enterprise', 'Solar power systems, rooftop PV arrays, and renewable electrical installations in Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '6', '1'),
('15', 'pipe', 'Water Supply & Treatment', 'water-supply-treatment', 'Electromechanical & Energy', 'Deep tube wells, water supply systems, iron removal plants, pumping and water infrastructure.', 'Turnkey potable water infrastructure including deep tube wells, high-capacity iron removal and water treatment plants, overhead reservoirs, and pressurized distribution pipelines.', 'Deep tube well drilling & submersible pumping stations|Iron removal & municipal water treatment plants|Overhead water tanks & pressurized pipe networks|Water quality testing & electromechanical automation', 'assets/images/iron-removal.jpg', 'Water Supply & Treatment | M/S Oishi Enterprise', 'Deep tube wells, iron removal plants, pumping stations, and water supply infrastructure.', NULL, NULL, NULL, NULL, 'index, follow', '7', '1'),
('16', 'hard-hat', 'Land Development & Earthworks', 'land-development-earthworks', 'Civil & Infrastructure', 'Land filling, excavation, site preparation, leveling and development.', 'Large-scale land reclamation, hydraulic sand filling, bulk excavation, soil compaction, and precision site leveling backed by company-owned dredgers, bulldozers, and excavators.', 'Hydraulic sand filling & bulk land reclamation|Deep excavation, trenching & earth-moving operations|Precision laser leveling & geotechnical compaction|Industrial, housing & cantonment plot preparation', 'assets/images/site-development.png', 'Land Development & Earthworks | M/S Oishi Enterprise', 'Land filling, excavation, site preparation, and earthworks with company-owned heavy machinery.', NULL, NULL, NULL, NULL, 'index, follow', '8', '1'),
('17', 'medical', 'Medical Equipment Supply', 'medical-equipment-supply', 'Supply, Medical & Environment', 'Procurement, supply, installation and institutional delivery of medical equipment.', 'Approved importer and institutional supplier (DGDP, IRC/ERC) providing diagnostic, surgical, ICU, and laboratory medical equipment with installation, calibration, and warranty support.', 'Direct import & institutional medical equipment procurement|Diagnostic, ICU, OT & laboratory equipment supply|On-site installation, commissioning & staff orientation|After-sales calibration & maintenance support', 'assets/images/hospital.jpg', 'Medical Equipment Supply | M/S Oishi Enterprise', 'Procurement, import, installation, and institutional delivery of medical equipment in Bangladesh.', NULL, NULL, NULL, NULL, 'index, follow', '9', '1'),
('18', 'briefcase', 'Construction Materials & General Supply', 'construction-materials-general-supply', 'Supply, Medical & Environment', 'Construction materials, industrial items, equipment and institutional supplies.', '1st Class Government Supplier & Indentor (DGDP Groups 1–12, NSSD Dhaka, Mongla Port) delivering certified construction materials, industrial machinery, electrical spares, and institutional goods.', 'Certified stone chips, steel rebar, cement & bitumen supply|DGDP & defense group-wise general & technical stores|Industrial spare parts, safety gear & heavy tools|Timely nationwide logistics & warehouse dispatch', 'assets/images/building.jpg', 'Construction Materials & General Supply | M/S Oishi Enterprise', 'Government & institutional supply of construction materials, industrial items, and technical equipment.', NULL, NULL, NULL, NULL, 'index, follow', '10', '1'),
('19', 'tree', 'Landscaping & Arboriculture', 'landscaping-arboriculture', 'Supply, Medical & Environment', 'Tree plantation, landscaping, greenery and site beautification.', 'Ecological site beautification, highway median plantation, institutional parks, turfing, and long-term arboriculture maintenance tailored to Bangladesh\'s climate and urban corridors.', 'Highway median & avenue tree plantation|Institutional parks, lawns & landscape architecture|Slope turfing & green-belt environmental buffers|Irrigation planning & seasonal arboriculture care', 'assets/images/night-road-restored.jpg', 'Landscaping & Arboriculture | M/S Oishi Enterprise', 'Tree plantation, urban landscaping, greenery, and site beautification services.', NULL, NULL, NULL, NULL, 'index, follow', '11', '1'),
('20', 'award', 'Renovation & Maintenance', 'renovation-maintenance', 'Civil & Infrastructure', 'Building renovation, maintenance, repair and improvement works.', 'Scheduled and emergency civil, waterproofing, structural retrofitting, electrical rewiring, and interior modernization for active government offices, hospitals, and defense facilities.', 'Structural repair, waterproofing & facade restoration|Interior remodeling & modern office fit-outs|Electrical, plumbing & HVAC system upgrades|Annual maintenance contracts (AMC) for institutions', 'assets/images/building-hero.jpg', 'Renovation & Maintenance | M/S Oishi Enterprise', 'Building renovation, structural repair, waterproofing, and institutional maintenance works.', NULL, NULL, NULL, NULL, 'index, follow', '12', '1');

-- --------------------------------------------------------
-- Table structure for table `site_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=1177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `site_settings`

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
('1', 'company_name', 'M/S Oishi Enterprise', '2026-11-26 15:47:12'),
('2', 'tagline', 'Government contractor and supplier in Bangladesh.', '2026-11-26 15:47:12'),
('3', 'founding_year', '2002', '2026-11-26 15:47:12'),
('4', 'logo_path', 'assets/images/logo.png', '2026-11-26 15:47:12'),
('5', 'favicon_path', 'assets/images/favicon.svg', '2026-11-27 17:39:43'),
('6', 'office_address', 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh.', '2026-11-28 15:49:11'),
('7', 'phone', '01712-942593, 01913-038272, 01686-907759, 01822-211372', '2026-11-28 15:49:11'),
('8', 'email', 'oishi.ent2014@gmail.com, oishi.ent2008@yahoo.com', '2026-11-28 15:49:11'),
('9', 'footer_about', 'Government contractor and supplier in Bangladesh.', '2026-11-26 15:47:12'),
('10', 'hero_kicker', 'Engineering & construction', '2026-11-28 12:14:55'),
('11', 'hero_title', 'Building\r\nInfrastructure.', '2026-11-28 12:14:55'),
('12', 'hero_title_em', 'Powering Progress.', '2026-11-28 12:14:55'),
('13', 'hero_intro', 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.', '2026-11-28 12:14:55'),
('14', 'hero_btn1_text', 'Explore projects', '2026-11-26 15:47:12'),
('15', 'hero_btn1_url', '/projects', '2026-11-26 15:47:12'),
('16', 'hero_btn2_text', 'Our capabilities', '2026-11-26 15:47:12'),
('17', 'hero_btn2_url', '/services', '2026-11-26 15:47:12'),
('18', 'slider_interval_ms', '6500', '2026-11-26 15:47:12'),
('19', 'clients_heading', 'Organizations we\'ve\nworked with', '2026-11-26 15:47:12'),
('20', 'ceo_heading', 'A Message From The Founder & CEO', '2026-11-27 23:15:36'),
('21', 'ceo_quote', 'We proudly contribute to the nation\'s growth through reliable, efficient, and quality-driven solutions.', '2026-11-27 23:15:36'),
('22', 'ceo_bio', 'As a trusted and locally owned contractor in Bangladesh, we specialize in engineering construction, real estate development, electro-mechanical projects, import and supply, and arboriculture. With a skilled workforce, strong local expertise, and a commitment to quality and innovation.', '2026-11-27 23:15:36'),
('23', 'ceo_name', 'Md. Hossen (Mijan)', '2026-11-26 15:47:12'),
('24', 'ceo_title', 'Founder & CEO, M/S Oishi Enterprise', '2026-11-26 15:47:12'),
('25', 'ceo_image', 'assets/images/ceo.jpg', '2026-11-26 15:47:12'),
('26', 'capabilities_title', 'Our capabilities', '2026-11-26 15:47:12'),
('27', 'capabilities_subtitle', 'Excellence in execution', '2026-11-26 15:47:12'),
('28', 'objectives_title', 'Our objectives', '2026-11-26 15:47:12'),
('29', 'objectives_intro', 'We aim to earn lasting partnerships through quality construction. As we enter new markets, we want our work to create local jobs, help industries grow and contribute to Bangladesh’s development.', '2026-11-26 16:02:19'),
('30', 'services_title', 'Scope of works', '2026-11-26 15:47:12'),
('31', 'services_intro', 'We construct buildings, shape landscapes and care for trees. Our teams also install road lighting, substations and solar power systems, drill routes for underground utilities and supply medical equipment.', '2026-11-26 15:47:12'),
('32', 'projects_kicker', 'Project portfolio', '2026-11-26 15:47:12'),
('33', 'projects_title', 'Completed & ongoing works', '2026-11-26 15:47:12'),
('68', 'hero_video_path', 'assets/videos/oishi-video.mp4', '2026-11-27 00:28:11'),
('69', 'footer_logo_path', 'assets/images/logo-footer.png', '2026-11-27 00:28:11'),
('70', 'copyright_text', 'All rights reserved.', '2026-11-27 00:28:11'),
('71', 'developed_by_text', 'COGNOVA IT', '2026-11-27 00:28:11'),
('72', 'facebook_url', 'https://www.facebook.com/sharer/sharer.php?u=https://www.msoishienterprise.com/', '2026-11-28 17:06:24'),
('73', 'linkedin_url', 'https://www.linkedin.com/shareArticle?mini=true&url=https://www.msoishienterprise.com/', '2026-11-28 17:06:24'),
('74', 'twitter_url', 'https://x.com/share?url=https://www.msoishienterprise.com/', '2026-11-28 17:06:24'),
('75', 'instagram_url', '', '2026-11-27 00:28:11'),
('76', 'about_overview_kicker', 'COMPANY OVERVIEW', '2026-11-27 01:09:35'),
('77', 'about_overview_heading', 'Engineering Excellence & Trusted Government Contracting Since 2003', '2026-11-27 01:09:35'),
('78', 'about_overview_text', 'M/S Oishi Enterprise is a 1st Class Government Contractor, Importer, Indentor, and Local Purchase Supplier headquartered in Dhaka Cantonment, Dhaka-1206. Guided by our motto \"Your Dream. Our Commitment.\", we deliver complex civil construction, steel structures, 33/11kV electrical substations, expressway road lighting, solar energy, HDD underground utilities, water treatment plants, and specialist medical and technical supplies across Bangladesh.', '2026-11-27 01:09:35'),
('79', 'about_overview_highlights', 'Registered Office: Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206|Head Office: Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206|5-Year Construction Turnover (2022–2026): 103,37,69,185.00 TK|Enlistments: CAAB (A-Unltd), MES (Class B), DGDP (Groups 1–12), NSSD Dhaka, Mongla Port|Licences: ABC Electrical (C20230008455), NBR TIN 255414804170, BIN 002361795-0301', '2026-11-27 01:09:35'),
('80', 'about_history_kicker', 'OUR JOURNEY', '2026-11-27 01:09:35'),
('81', 'about_history_title', 'Company History & Growth Milestones', '2026-11-27 01:09:35'),
('82', 'about_history_intro', 'From our establishment in Dhaka Cantonment to becoming a multi-sector national infrastructure partner.', '2026-11-27 01:09:35'),
('83', 'about_vision_title', 'Our Vision', '2026-11-27 01:09:35'),
('84', 'about_vision_text', 'To be Bangladesh\'s most trusted and innovative engineering, construction, and specialist supply enterprise—setting benchmarks in quality, safety, and sustainable national infrastructure.', '2026-11-27 01:09:35'),
('85', 'about_mission_title', 'Our Mission', '2026-11-27 01:09:35'),
('86', 'about_mission_text', 'To execute every civil, electromechanical, and supply contract with engineering precision, transparent governance, modern equipment, and unwavering dedication to client satisfaction.', '2026-11-27 01:09:35'),
('87', 'about_values_kicker', 'OPERATING PRINCIPLES', '2026-11-27 01:09:35'),
('88', 'about_values_title', 'Our Core Values', '2026-11-27 01:09:35'),
('89', 'about_values_intro', 'Six foundational principles that guide every tender, engineering drawing, and construction site.', '2026-11-27 01:09:35'),
('90', 'about_why_kicker', 'THE OISHI ADVANTAGE', '2026-11-27 01:09:35'),
('91', 'about_why_title', 'Why Choose Us', '2026-11-27 01:09:35'),
('92', 'about_why_intro', 'Proven institutional credentials, own heavy equipment fleet, and disciplined engineering delivery.', '2026-11-27 01:09:35'),
('93', 'about_team_kicker', 'ORGANIZATIONAL CAPABILITY', '2026-11-27 01:09:35'),
('94', 'about_team_title', 'Our Leadership & Engineering Team', '2026-11-27 01:09:35'),
('95', 'about_team_intro', 'Backed by experienced management, civil & electrical engineers, IT & accounts specialists, and 20+ dedicated site supervisors.', '2026-11-27 01:09:35'),
('96', 'head_office_address', 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh.', '2026-11-28 15:49:11'),
('97', 'registered_office_address', 'Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206, Bangladesh.', '2026-11-28 15:49:11'),
('98', 'business_hours', 'Sunday – Thursday: 9:00 AM – 6:00 PM', '2026-11-27 02:09:02'),
('99', 'google_maps_embed_url', 'https://www.google.com/maps?q=ECB%20Chattar%2C%20Dhaka%20Cantonment%2C%20Dhaka-1206&output=embed', '2026-11-27 02:09:02'),
('100', 'show_palette_widget', '1', '2026-11-28 10:43:08'),
('101', 'hero_display_mode', 'still_slider', '2026-11-28 17:19:39'),
('230', 'hero_text_style_option', '1', '2026-11-28 12:13:46'),
('237', 'hero_opt1_kicker', 'Engineering & construction', '2026-11-28 11:17:18'),
('238', 'hero_opt1_title', 'Building\r\nInfrastructure.', '2026-11-28 11:17:18'),
('239', 'hero_opt1_em', 'Powering Progress.', '2026-11-28 11:17:18'),
('240', 'hero_opt1_intro', 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.', '2026-11-28 11:17:18'),
('241', 'hero_opt2_kicker', '1st Class Govt. Contractor', '2026-11-28 11:17:18'),
('242', 'hero_opt2_title', 'Delivering National\r\nExcellence.', '2026-11-28 11:17:18'),
('243', 'hero_opt2_em', 'Built to Last.', '2026-11-28 11:17:18'),
('244', 'hero_opt2_intro', 'Trusted execution across bridges, government facilities, substations, and turnkey civil infrastructure projects.', '2026-11-28 11:17:18'),
('245', 'hero_opt3_kicker', 'Electromechanical & Solar', '2026-11-28 11:17:18'),
('246', 'hero_opt3_title', 'Energizing Bangladesh\'s\r\nFuture.', '2026-11-28 11:17:18'),
('247', 'hero_opt3_em', 'Smart & Sustainable.', '2026-11-28 11:17:18'),
('248', 'hero_opt3_intro', 'High-voltage substations, road lighting, solar energy systems, and precision utility engineering.', '2026-11-28 11:17:18'),
('249', 'hero_opt4_kicker', 'Turnkey Civil & Supply', '2026-11-28 11:17:18'),
('250', 'hero_opt4_title', 'Precision\r\nEngineering.', '2026-11-28 11:17:18'),
('251', 'hero_opt4_em', 'Trusted Execution.', '2026-11-28 11:43:02'),
('252', 'hero_opt4_intro', 'From structural steel and flood protection to institutional medical & industrial procurement nationwide.', '2026-11-28 11:17:18'),
('253', 'hero_opt5_kicker', '24+ Years of Trust', '2026-11-28 11:17:18'),
('254', 'hero_opt5_title', 'Shaping Skylines.', '2026-11-28 11:17:18'),
('255', 'hero_opt5_em', 'Connecting Communities.', '2026-11-28 11:43:02'),
('256', 'hero_opt5_intro', 'Partnering with defense, public works, and national agencies to build resilient modern infrastructure.', '2026-11-28 11:17:18'),
('1029', 'hero_custom_presets', '[]', '2026-11-28 12:13:46'),
('1032', 'hero_bg_type', 'video', '2026-11-28 12:13:25'),
('1034', 'hero_font_style', 'jakarta', '2026-11-28 12:13:37'),
('1036', 'hero_image_path', '', '2026-11-28 12:13:25'),
('1138', 'website', 'https://www.msoishienterprise.com', '2026-11-28 15:49:11'),
('1139', 'pinterest_url', 'https://www.pinterest.com/pin/create/button/?url=https://www.msoishienterprise.com/&media=https://www.msoishienterprise.com/wp-includes/images/media/default.svg&description=Home+Alternative-energy', '2026-11-28 17:06:24'),
('1140', 'telegram_url', 'https://telegram.me/share/url?url=https://www.msoishienterprise.com/', '2026-11-28 17:06:24');

-- --------------------------------------------------------
-- Table structure for table `sliders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sliders`;
CREATE TABLE `sliders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `hero_kicker` varchar(120) DEFAULT NULL,
  `hero_headline` varchar(200) DEFAULT NULL,
  `hero_accent` varchar(200) DEFAULT NULL,
  `hero_intro` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT '/services',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_sliders_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sliders`

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `hero_kicker`, `hero_headline`, `hero_accent`, `hero_intro`, `image_path`, `link_url`, `sort_order`, `is_active`) VALUES
('5', 'Building Construction', 'Purbachal 12.30 KM Expressway & Interchange Infrastructure', 'ENGINEERING & CONSTRUCTION', 'Building Infrastructure.', 'Powering Progress.', 'Civil construction, highway development, high-rise buildings and modern infrastructure solutions for leading institutions across Bangladesh.', 'image/image 6.jpg', '/projects/purbachal-link-road-lighting', '1', '1'),
('6', 'Road Lighting', '12.30 KM Purbachal Link Road (Kuril to Kanchan) 100ft Khal Illumination', 'HIGHWAY & ROAD LIGHTING', 'Illuminating Highways.', 'Safer Corridors.', 'Complete supply, fitting, and fixing of electric lamps, underpasses, bridges and roundabout illumination for national highway networks.', 'image/image 2.jpg', '/projects/purbachal-link-road-lighting', '2', '1'),
('7', 'Electrical Substations', '33/11kV Substation & Power Distribution Project', 'ELECTRICAL & ELECTROMECHANICAL', 'Substation Engineering.', 'Reliable Power.', 'Turnkey 33/11kV power substations, high-voltage transformer installations, Energypac control panels, and underground cable laying.', 'image/image 17.jpg', '/projects/33-11kv-substation-power-distribution', '3', '1'),
('8', 'Steel Structure', 'Sinha Textile Mills & Heavy Industrial Steel Facilities', 'STEEL STRUCTURE & INDUSTRIAL', 'Industrial Buildings.', 'Engineered Precision.', 'Pre-engineered steel buildings (PEB), heavy factory framing, overhead crane runways, warehouses and industrial facilities nationwide.', 'image/image 29.jpg', '/projects/caab-steel-hangar-workshop', '4', '1'),
('9', 'Specialist Supply', 'Import & Local Purchase Supplier to Defense & Government Institutions', 'SPECIALIST SUPPLY SOLUTIONS', 'Trusted Supply.', 'National Reach.', 'Certified suppliers of heavy structural steel, stone chips, Sylhet sand, and specialized medical diagnostic machinery to Bangladesh Navy and DGDP.', 'image/image 35.jpg', '/projects/dgdp-technical-material-supply', '5', '1');

-- --------------------------------------------------------
-- Table structure for table `team_members`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `designation` varchar(150) NOT NULL,
  `department` varchar(100) NOT NULL DEFAULT 'Management',
  `photo_path` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `team_members`

INSERT INTO `team_members` (`id`, `name`, `designation`, `department`, `photo_path`, `bio`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'Md. Hossen (Mijan)', 'Proprietor, Managing Director & CEO', 'Management', 'assets/images/ceo.jpg', 'Founder & Chief Executive leading civil, electromechanical, and defense supply operations since 2003.', '1', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('2', 'Maj Engr. Monjur Morshed Mannan (Retd)', 'General Manager (GM)', 'Management', NULL, 'Leads corporate operations, defense sector coordination, and strategic project execution.', '2', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('3', 'Engr. Mahabub Alahy Sharkar', 'Assistant General Manager (AGM)', 'Management', NULL, 'Oversees multi-disciplinary engineering delivery, resource planning, and client compliance.', '3', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('4', 'Taposh Kumar Shaha', 'Contract Manager', 'Management', NULL, 'Manages tender documentation, government enlistments, and contract administration.', '4', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('5', 'Engr. Shahbuddin', 'Head of Civil Engineering', 'Civil Engineering', NULL, 'Directs structural construction, building works, and civil infrastructure delivery.', '5', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('6', 'Engr. Shipon Ahmed', 'Project Manager (Civil)', 'Civil Engineering', NULL, 'Coordinates field execution, scheduling, and site engineering teams.', '6', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('7', 'Md. Abdul Mannan', 'Senior Engineer (Bridge & Structure)', 'Civil Engineering', NULL, 'Specializes in bridge, culvert, and heavy structural concrete engineering.', '7', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('8', 'Md. Shahinur Rahman', 'Design Engineer', 'Civil Engineering', NULL, 'Handles structural detailing, CAD drawings, and technical BOQ preparation.', '8', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('9', 'Md. Nizamuddin', 'Quality Control (QC) Engineer', 'Civil Engineering', NULL, 'Enforces material testing, QA/QC inspections, and specification compliance.', '9', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('10', 'Engr. Sabbir Hossain', 'Electrical Engineer', 'Electrical Engineering', NULL, 'Leads 33/11kV substation, road lighting, and power distribution installations.', '10', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('11', 'Engr. Amalius Ripon Murmu', 'Electrical Engineer', 'Electrical Engineering', NULL, 'Supervises electromechanical systems, solar power arrays, and grid integration.', '11', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('12', 'Israquzzaman Rony', 'Head of IT', 'IT & Accounts', NULL, 'Manages enterprise IT infrastructure, digital reporting, and project documentation.', '12', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35'),
('13', 'MD. Firoze Karim', 'Head of Accounts', 'IT & Accounts', NULL, 'Oversees corporate finance, billing, tax/VAT compliance, and audit coordination.', '13', '1', '2026-11-27 01:09:35', '2026-11-27 01:09:35');

-- --------------------------------------------------------
-- Table structure for table `theme_palettes`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `theme_palettes`;
CREATE TABLE `theme_palettes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `primary_color` varchar(20) NOT NULL,
  `accent_color` varchar(20) NOT NULL DEFAULT '#db912d',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `theme_palettes`

INSERT INTO `theme_palettes` (`id`, `name`, `primary_color`, `accent_color`, `sort_order`, `is_active`, `created_at`) VALUES
('1', 'Oishi Wine', '#82132d', '#db912d', '1', '1', '2026-11-27 16:44:06'),
('2', 'Emerald Green', '#0b7d53', '#f59e0b', '2', '1', '2026-11-27 16:44:06'),
('3', 'Royal Blue', '#1565c0', '#f59e0b', '3', '1', '2026-11-27 16:44:06'),
('4', 'Royal Purple', '#6a1b9a', '#fbbf24', '4', '1', '2026-11-27 16:44:06'),
('5', 'Crimson Red', '#c62828', '#f59e0b', '5', '1', '2026-11-27 16:44:06'),
('6', 'Amber Orange', '#ef6c00', '#0f172a', '6', '1', '2026-11-27 16:44:06');

-- --------------------------------------------------------
-- Table structure for table `theme_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `theme_settings`;
CREATE TABLE `theme_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `active_preset` varchar(50) NOT NULL DEFAULT 'oishi-classic',
  `primary_color` varchar(20) NOT NULL DEFAULT '#82132d',
  `primary_hover` varchar(20) NOT NULL DEFAULT '#680e24',
  `primary_dark` varchar(20) NOT NULL DEFAULT '#690f23',
  `dark_color` varchar(20) NOT NULL DEFAULT '#181f24',
  `muted_text_color` varchar(20) NOT NULL DEFAULT '#556067',
  `objectives_hover_start` varchar(20) NOT NULL DEFAULT '#fff3f5',
  `objectives_hover_end` varchar(20) NOT NULL DEFAULT '#fef5e7',
  `scope_hover_start` varchar(20) NOT NULL DEFAULT '#82132d',
  `scope_hover_end` varchar(20) NOT NULL DEFAULT '#3d0614',
  `cta_gradient_start` varchar(20) NOT NULL DEFAULT '#82132d',
  `cta_gradient_end` varchar(20) NOT NULL DEFAULT '#590e21',
  `hero_bg_color` varchar(20) NOT NULL DEFAULT '#122027',
  `hero_text_color` varchar(20) NOT NULL DEFAULT '#ffffff',
  `stats_bg_color` varchar(20) NOT NULL DEFAULT '#18272e',
  `body_bg_color` varchar(20) NOT NULL DEFAULT '#ffffff',
  `footer_bg_color` varchar(20) NOT NULL DEFAULT '#590e21',
  `footer_text_color` varchar(20) NOT NULL DEFAULT '#9fb0bc',
  `paper_bg_color` varchar(20) NOT NULL DEFAULT '#f6f5f2',
  `card_bg_color` varchar(20) NOT NULL DEFAULT '#ffffff',
  `line_color` varchar(20) NOT NULL DEFAULT '#dcdcd8',
  `accent_color` varchar(20) NOT NULL DEFAULT '#db912d',
  `theme_meta_color` varchar(20) NOT NULL DEFAULT '#770f29',
  `header_bg_color` varchar(20) NOT NULL DEFAULT '#ffffff',
  `nav_text_color` varchar(20) NOT NULL DEFAULT '#181f24',
  `nav_active_color` varchar(20) NOT NULL DEFAULT '#82132d',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `theme_settings`

INSERT INTO `theme_settings` (`id`, `active_preset`, `primary_color`, `primary_hover`, `primary_dark`, `dark_color`, `muted_text_color`, `objectives_hover_start`, `objectives_hover_end`, `scope_hover_start`, `scope_hover_end`, `cta_gradient_start`, `cta_gradient_end`, `hero_bg_color`, `hero_text_color`, `stats_bg_color`, `body_bg_color`, `footer_bg_color`, `footer_text_color`, `paper_bg_color`, `card_bg_color`, `line_color`, `accent_color`, `theme_meta_color`, `header_bg_color`, `nav_text_color`, `nav_active_color`, `updated_at`) VALUES
('1', 'oishi-classic', '#82132d', '#680e24', '#690f23', '#181f24', '#556067', '#fff3f5', '#fef5e7', '#82132d', '#3d0614', '#82132d', '#590e21', '#122027', '#ffffff', '#18272e', '#ffffff', '#131d24', '#9fb0bc', '#f6f5f2', '#ffffff', '#dcdcd8', '#db912d', '#770f29', '#ffffff', '#181f24', '#82132d', '2026-11-27 00:28:11');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'admin',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users`

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `last_login_at`, `created_at`, `updated_at`) VALUES
('1', 'Admin', 'admin@oishienterprise.com', '$2y$10$BmXtt2NNH4EGrvfo46p5Wehq/9kWQf5U/EgHQy9/vMeFh4Tv9kf2C', 'admin', '2026-11-28 13:54:29', '2026-11-26 15:47:12', '2026-11-28 13:54:29');

SET FOREIGN_KEY_CHECKS = 1;

-- Schema Management Table
CREATE TABLE IF NOT EXISTS `page_schemas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(80) NOT NULL DEFAULT 'all',
  `page_label` varchar(150) NOT NULL,
  `name` varchar(150) NOT NULL,
  `schema_type` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `structured_data` longtext NOT NULL,
  `meta_properties` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_page_key` (`page_key`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

