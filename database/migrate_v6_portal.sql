USE `oishi_enterprise`;

CREATE TABLE IF NOT EXISTS `resources` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `doc_type` ENUM('license','enlistment','certificate','work_order','profile') NOT NULL DEFAULT 'license',
  `title` VARCHAR(200) NOT NULL,
  `authority` VARCHAR(180) NOT NULL,
  `reference_no` VARCHAR(120) NULL,
  `valid_until` VARCHAR(80) NULL,
  `summary` TEXT NULL,
  `file_path` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `equipment` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` ENUM('Construction Equipment','Machinery','Tools & Testing','Safety Equipment','Office Equipment') NOT NULL DEFAULT 'Construction Equipment',
  `name` VARCHAR(180) NOT NULL,
  `specs` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `image_path` VARCHAR(255) NULL,
  `quantity_note` VARCHAR(80) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `news_posts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL UNIQUE,
  `category` VARCHAR(100) NOT NULL DEFAULT 'Company Update',
  `published_date` DATE NOT NULL,
  `summary` TEXT NOT NULL,
  `content` LONGTEXT NULL,
  `image_path` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `clients`
  ADD COLUMN `sector` VARCHAR(100) NOT NULL DEFAULT 'Government & Infrastructure' AFTER `website_url`,
  ADD COLUMN `linked_project_slug` VARCHAR(220) NULL AFTER `sector`;

UPDATE `clients` SET `sector` = 'Defense & Armed Forces', `linked_project_slug` = 'baf-base-bashar-officers-mess' WHERE `name` LIKE '%Air Force%' OR `name` LIKE '%BAF%';
UPDATE `clients` SET `sector` = 'Defense & Armed Forces', `linked_project_slug` = 'bns-sher-e-bangla-hospital-equipment' WHERE `name` LIKE '%Navy%';
UPDATE `clients` SET `sector` = 'Defense & Armed Forces', `linked_project_slug` = 'cantonment-site-development-earthworks' WHERE `name` LIKE '%Army%' OR `name` LIKE '%Border Guard%' OR `name` LIKE '%Ansar%';
UPDATE `clients` SET `sector` = 'Power, Ports & Institutions', `linked_project_slug` = '33-11kv-substation-power-distribution' WHERE `name` LIKE '%BPDB%' OR `name` LIKE '%CAAB%';
UPDATE `clients` SET `sector` = 'Government & Infrastructure', `linked_project_slug` = 'deep-tube-well-iron-removal-plant' WHERE `name` LIKE '%LGED%' OR `name` LIKE '%PWD%' OR `name` LIKE '%Fire%';

-- Seed Resources from Profile Book-6.pdf
INSERT INTO `resources` (`doc_type`, `title`, `authority`, `reference_no`, `valid_until`, `summary`, `file_path`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'enlistment' AS doc_type, 'CAAB A-Unlimited Enlistment (Civil & E/M)' AS title, 'Civil Aviation Authority of Bangladesh (CAAB)' AS authority, 'Class A-Unltd (Civil & E/M)' AS reference_no, 'Active' AS valid_until, 'Approved 1st Class unlimited category contractor for civil buildings, runways, steel hangars, and electromechanical airport works.' AS summary, NULL AS file_path, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'enlistment', 'MES Class B Contractor Enlistment', 'Military Engineer Services (MES)', 'Index: E in C/B-199', 'Active', 'Enlisted defense contractor executing cantonment buildings, roads, drainage, and specialized military infrastructure.', NULL, 2, 1
  UNION ALL SELECT 'enlistment', 'DGDP Defense Procurement Enlistment', 'Directorate General of Defence Purchase (DGDP)', 'Groups 1 – 12', 'Active', 'Authorized supplier and indentor across DGDP Groups 1 to 12 for medical, technical, engineering, and general defense stores.', NULL, 3, 1
  UNION ALL SELECT 'enlistment', 'Bangladesh Navy & Mongla Port Enlistment', 'NSSD Dhaka & Mongla Port Authority', 'Approved Supplier & Contractor', 'Active', 'Enlisted for naval hospital medical equipment supply, port civil works, and riverbank embankment protection.', NULL, 4, 1
  UNION ALL SELECT 'license', 'Electricity Licensing Board ABC Category Licence', 'Electricity Licensing Board, Bangladesh', 'Licence No: C20230008455', 'Active', 'Licensed for high-voltage 33/11kV substations, transformers, switchgear, and expressway lighting installations.', NULL, 5, 1
  UNION ALL SELECT 'license', 'Dhaka Cantonment Board Trade Licence', 'Dhaka Cantonment Board', 'Registered Trade Licence', '2026–2027', 'Registered 1st Class Government Contractor, Importer, Indentor & Local Purchase Supplier headquartered in Dhaka Cantonment.', NULL, 6, 1
  UNION ALL SELECT 'license', 'NBR Tax & VAT Registration (TIN / BIN)', 'National Board of Revenue (NBR)', 'TIN: 255414804170 | BIN: 002361795-0301', 'Active', 'Full corporate income tax and VAT compliance for government and institutional tenders.', NULL, 7, 1
  UNION ALL SELECT 'license', 'Import & Export Registration (IRC / ERC) & BIAA', 'CCI&E / Bangladesh Indenting Agents Assoc.', 'IRC, ERC & BIAA Member', 'Active', 'Authorized international importer and indenting partner for medical, industrial, and electromechanical equipment.', NULL, 8, 1
  UNION ALL SELECT 'certificate', '5-Year Construction Turnover & Financial Solvency', 'Audited Financial & Bank Certification', '103,37,69,185.00 TK (2022–2026)', 'Verified', 'Verified 5-year construction turnover averaging 20,67,53,837.00 TK annually with sound banking credit facilities.', NULL, 9, 1
  UNION ALL SELECT 'work_order', 'Work Orders, NOAs & Completion Certificates', 'MES, CAAB, RAJUK, BPDB, LGED, Navy', 'Verified Portfolio Archive', 'Ongoing & Completed', 'Certified Notices of Award (NOA), work orders, payment certificates, and satisfactory completion records.', NULL, 10, 1
  UNION ALL SELECT 'profile', 'M/S Oishi Enterprise Corporate Profile Book', 'M/S Oishi Enterprise', 'Profile Book-6 (144 Pages)', '2026 Edition', 'Complete corporate profile including enlistments, turnover, machinery fleet, manpower, and completed project records.', 'Profile Book-6.pdf', 11, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `resources` LIMIT 1);

-- Seed Equipment & Machinery
INSERT INTO `equipment` (`category`, `name`, `specs`, `description`, `image_path`, `quantity_note`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'Construction Equipment' AS category, 'Hydraulic Excavators & Backhoe Loaders' AS name, '20-Ton Class | Deep Trenching & Earthmoving' AS specs, 'Company-owned hydraulic excavators deployed for foundation excavation, road grading, and canal/riverbank earthworks.' AS description, 'assets/images/site-development.png' AS image_path, 'Company Fleet' AS quantity_note, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Construction Equipment', 'Heavy Bulldozers & Motor Graders', 'Precision Laser Leveling & Land Reclamation', 'High-torque bulldozers for bulk land filling, cantonment site preparation, and sub-base compaction.', 'assets/images/highway.jpg', 'Company Fleet', 2, 1
  UNION ALL SELECT 'Construction Equipment', 'Hydraulic Dredgers & Dump Trucks', 'Riverbank Protection & Sand Filling', 'Dredging units and heavy-duty dump trucks supporting hydraulic sand filling and embankment construction.', 'assets/images/road.jpg', 'Company Fleet', 3, 1
  UNION ALL SELECT 'Machinery', 'Horizontal Directional Drilling (HDD) Rigs', 'Trenchless Underground Utility Routing', 'Trenchless HDD machinery for installing underground power cables, fiber ducts, and water pipelines without road disruption.', 'assets/images/night-road-restored.jpg', 'Specialized Unit', 4, 1
  UNION ALL SELECT 'Machinery', 'Mobile Cranes & Vibratory Road Rollers', 'Steel Erection & Asphalt Compaction', 'Tower/mobile cranes for PEB steel structure erection and tandem vibratory rollers for expressway paving.', 'assets/images/construction.jpg', 'Company Fleet', 5, 1
  UNION ALL SELECT 'Tools & Testing', 'Substation Testing & Concrete QA/QC Gear', '33/11kV Megger, Relay Testers & Cube Crushers', 'Calibrated electrical testing instruments, concrete slump/cube testing apparatus, and digital total-station survey tools.', 'assets/images/power-restored.jpg', 'QA/QC Lab', 6, 1
  UNION ALL SELECT 'Safety Equipment', 'Site PPE, Fall Arrest & Traffic Safety Gear', 'ISO-Compliant Helmets, Harnesses & Barricades', 'Mandatory occupational safety equipment, illuminated highway cones, and high-voltage insulated gear for site teams.', 'assets/images/building-restored.jpg', 'Zero-Incident Protocol', 7, 1
  UNION ALL SELECT 'Office Equipment', 'CAD/BIM Workstations & Enterprise IT Suite', 'Dhaka Cantonment Head Office (Wasi Tower)', 'Engineering design workstations, large-format plotters, and digital project control systems managed by our IT division.', 'assets/images/building.jpg', 'Head Office', 8, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `equipment` LIMIT 1);

-- Seed News & Updates
INSERT INTO `news_posts` (`title`, `slug`, `category`, `published_date`, `summary`, `content`, `image_path`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'M/S Oishi Enterprise Crosses 103.38 Crore TK 5-Year Construction Turnover' AS title, 'crosses-103-crore-5-year-turnover' AS slug, 'Corporate Milestone' AS category, '2026-10-15' AS published_date,
    'Audited 2022–2026 construction turnover reached 103,37,69,185.00 TK across civil, electromechanical, and defense supply works.' AS summary,
    'M/S Oishi Enterprise has achieved a verified 5-year construction turnover of 103,37,69,185.00 TK (averaging 20,67,53,837.00 TK annually), reinforcing our financial solvency and execution capacity for mega-scale national infrastructure tenders.' AS content,
    'assets/images/building-restored.jpg' AS image_path, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'BAF Base Bashar Officers'' Mess Civil & MEP Works Progressing On Schedule', 'baf-base-bashar-progress-update', 'Project Update', '2026-09-22',
    'Structural RCC framing and MEP integration continue at BAF Base Bashar under strict MES and Air Force QA/QC supervision.',
    'Our civil and electrical engineering teams are advancing the multi-storied Officers'' Mess facility at BAF Base Bashar, Tejgaon, Dhaka, maintaining strict compliance with defense structural standards and safety protocols.',
    'assets/images/building-hero.jpg', 2, 1
  UNION ALL SELECT 'Purbachal Link Road Lighting & 33/11kV Power Projects Commissioned', 'purbachal-road-lighting-commissioned', 'Infrastructure', '2026-08-10',
    'High-efficiency LED highway lighting and underground armored cabling completed for safer night-time expressway transit.',
    'Executed with automated dusk-to-dawn control panels and HDD underground ducting, our road lighting and substation installations continue to power vital urban corridors.',
    'assets/images/night-road-restored.jpg', 3, 1
  UNION ALL SELECT 'Electricity Licensing Board ABC Category & CAAB A-Unlimited Active', 'abc-electrical-caab-enlistments-active', 'Compliance & Licences', '2026-07-05',
    'Full compliance maintained across CAAB A-Unlimited (Civil & E/M), MES Class B, DGDP Groups 1–12, and ABC Electrical Licence.',
    'M/S Oishi Enterprise maintains active top-tier government and defense enlistments enabling seamless participation in civil, steel, electrical, solar, water, and medical supply tenders nationwide.',
    'assets/images/power-restored.jpg', 4, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `news_posts` LIMIT 1);

-- Clean Header Navigation (exact 8 links + Get in Touch CTA)
DELETE FROM `menus` WHERE `location` = 'header';
INSERT INTO `menus` (`location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`) VALUES
('header', 'Home', '/', '_self', 0, 1, 1),
('header', 'About Us', '/about', '_self', 0, 2, 1),
('header', 'Services', '/services', '_self', 0, 3, 1),
('header', 'Projects', '/projects', '_self', 0, 4, 1),
('header', 'Resources', '/resources', '_self', 0, 5, 1),
('header', 'Gallery', '/gallery', '_self', 0, 6, 1),
('header', 'News & Updates', '/news', '_self', 0, 7, 1),
('header', 'Contact', '/contact', '_self', 0, 8, 1),
('header', 'Get in Touch', '/contact', '_self', 1, 9, 1);

-- Core Pages SEO for new routes
INSERT IGNORE INTO `core_pages_seo` (`page_key`, `page_label`, `route_path`, `banner_image`, `banner_title`, `banner_subtitle`, `meta_title`, `meta_description`) VALUES
('resources', 'Resources & Credentials', '/resources', 'assets/images/building-restored.jpg', 'Certificates, Licences & Enlistments', 'Verified government enlistments, trade & electrical licences, financial solvency records, and corporate profile.', 'Resources & Credentials | M/S Oishi Enterprise', 'Explore CAAB, MES, DGDP, NSSD, ABC Electrical Licence, and official corporate credentials of M/S Oishi Enterprise.'),
('gallery', 'Project & Equipment Gallery', '/gallery', 'assets/images/construction.jpg', 'Project & Equipment Gallery', 'Visual showcase of completed infrastructure works alongside our company-owned construction machinery and safety gear.', 'Gallery & Equipment | M/S Oishi Enterprise', 'Browse project photographs and construction equipment fleet of M/S Oishi Enterprise.'),
('news', 'News & Updates', '/news', 'assets/images/night-road-restored.jpg', 'News & Project Updates', 'Latest corporate announcements, tender milestones, and ongoing infrastructure progress across Bangladesh.', 'News & Updates | M/S Oishi Enterprise', 'Stay updated on M/S Oishi Enterprise project milestones, enlistments, and corporate announcements.');
