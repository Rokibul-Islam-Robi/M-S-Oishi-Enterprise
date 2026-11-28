USE `oishi_enterprise`;

CREATE TABLE IF NOT EXISTS `team_members` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `designation` VARCHAR(150) NOT NULL,
  `department` VARCHAR(100) NOT NULL DEFAULT 'Management',
  `photo_path` VARCHAR(255) NULL,
  `bio` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `about_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `section_type` ENUM('history','core_value','why_choose') NOT NULL,
  `icon_key` VARCHAR(60) NOT NULL DEFAULT 'shield',
  `badge_text` VARCHAR(80) NULL,
  `title` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Team Members (from Profile Book-6.pdf)
INSERT INTO `team_members` (`name`, `designation`, `department`, `photo_path`, `bio`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'Md. Hossen (Mijan)' AS name, 'Proprietor, Managing Director & CEO' AS designation, 'Management' AS department, 'assets/images/ceo.jpg' AS photo_path, 'Founder & Chief Executive leading civil, electromechanical, and defense supply operations since 2003.' AS bio, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Maj Engr. Monjur Morshed Mannan (Retd)', 'General Manager (GM)', 'Management', NULL, 'Leads corporate operations, defense sector coordination, and strategic project execution.', 2, 1
  UNION ALL SELECT 'Engr. Mahabub Alahy Sharkar', 'Assistant General Manager (AGM)', 'Management', NULL, 'Oversees multi-disciplinary engineering delivery, resource planning, and client compliance.', 3, 1
  UNION ALL SELECT 'Taposh Kumar Shaha', 'Contract Manager', 'Management', NULL, 'Manages tender documentation, government enlistments, and contract administration.', 4, 1
  UNION ALL SELECT 'Engr. Shahbuddin', 'Head of Civil Engineering', 'Civil Engineering', NULL, 'Directs structural construction, building works, and civil infrastructure delivery.', 5, 1
  UNION ALL SELECT 'Engr. Shipon Ahmed', 'Project Manager (Civil)', 'Civil Engineering', NULL, 'Coordinates field execution, scheduling, and site engineering teams.', 6, 1
  UNION ALL SELECT 'Md. Abdul Mannan', 'Senior Engineer (Bridge & Structure)', 'Civil Engineering', NULL, 'Specializes in bridge, culvert, and heavy structural concrete engineering.', 7, 1
  UNION ALL SELECT 'Md. Shahinur Rahman', 'Design Engineer', 'Civil Engineering', NULL, 'Handles structural detailing, CAD drawings, and technical BOQ preparation.', 8, 1
  UNION ALL SELECT 'Md. Nizamuddin', 'Quality Control (QC) Engineer', 'Civil Engineering', NULL, 'Enforces material testing, QA/QC inspections, and specification compliance.', 9, 1
  UNION ALL SELECT 'Engr. Sabbir Hossain', 'Electrical Engineer', 'Electrical Engineering', NULL, 'Leads 33/11kV substation, road lighting, and power distribution installations.', 10, 1
  UNION ALL SELECT 'Engr. Amalius Ripon Murmu', 'Electrical Engineer', 'Electrical Engineering', NULL, 'Supervises electromechanical systems, solar power arrays, and grid integration.', 11, 1
  UNION ALL SELECT 'Israquzzaman Rony', 'Head of IT', 'IT & Accounts', NULL, 'Manages enterprise IT infrastructure, digital reporting, and project documentation.', 12, 1
  UNION ALL SELECT 'MD. Firoze Karim', 'Head of Accounts', 'IT & Accounts', NULL, 'Oversees corporate finance, billing, tax/VAT compliance, and audit coordination.', 13, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `team_members` LIMIT 1);

-- Seed About Items (History, Core Values, Why Choose Us)
INSERT INTO `about_items` (`section_type`, `icon_key`, `badge_text`, `title`, `description`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'history' AS section_type, 'calendar' AS icon_key, '2003' AS badge_text, 'Foundation & Government Contracting' AS title, 'Established M/S Oishi Enterprise in Dhaka Cantonment as a 1st Class Government Contractor, Importer, Indentor, and Local Purchase Supplier.' AS description, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'history', 'layers', '2008 – 2015', 'National Infrastructure & Defense Civil Works', 'Expanded operations into multi-storied buildings, bridges, culverts, roads, and specialized civil works for defense and public sector institutions.', 2, 1
  UNION ALL SELECT 'history', 'energy', '2016 – 2022', 'Electromechanical, Road Lighting & Solar Expansion', 'Scaled into 33/11kV substations, Purbachal expressway road lighting, Horizontal Directional Drilling (HDD), water treatment, and solar power systems.', 3, 1
  UNION ALL SELECT 'history', 'trending', '2023 – 2026', '103+ Crore TK Turnover & Multi-Sector Leadership', 'Achieved 103,37,69,185.00 TK 5-year construction turnover with top-tier enlistments across CAAB (A-Unltd), MES (Class B), DGDP, Bangladesh Navy, and Mongla Port.', 4, 1

  UNION ALL SELECT 'core_value', 'shield', '01', 'Integrity', 'Transparent tendering, ethical procurement, and strict compliance with government and institutional regulations.', 1, 1
  UNION ALL SELECT 'core_value', 'award', '02', 'Quality', 'Uncompromising engineering standards, certified materials, and rigorous QA/QC supervision at every site.', 2, 1
  UNION ALL SELECT 'core_value', 'check', '03', 'Commitment', 'Delivering on "Your Dream. Our Commitment." with timely execution and dependable after-handover support.', 3, 1
  UNION ALL SELECT 'core_value', 'hard-hat', '04', 'Safety', 'Zero-compromise occupational safety protocols for our engineers, site supervisors, and public infrastructure users.', 4, 1
  UNION ALL SELECT 'core_value', 'briefcase', '05', 'Professionalism', 'Multidisciplinary engineering teams, structured project management, and disciplined site governance.', 5, 1
  UNION ALL SELECT 'core_value', 'layers', '06', 'Accountability', 'Full ownership of project timelines, budgets, technical specifications, and environmental stewardship.', 6, 1

  UNION ALL SELECT 'why_choose', 'calendar', '24+ Years', 'Verified Experience', 'Over two decades of proven execution since 2003 across civil, electrical, road lighting, and government supply contracts.', 1, 1
  UNION ALL SELECT 'why_choose', 'layers', '1st Class', 'Project Execution Capability', 'Enlisted with CAAB (A-Unltd Civil & E/M), MES (Class B), DGDP (Groups 1–12), Bangladesh Navy (NSSD), and Mongla Port.', 2, 1
  UNION ALL SELECT 'why_choose', 'award', 'QA / QC', 'Quality Approach', 'Dedicated QC engineering, modern testing practices, and strict adherence to PWD, LGED, and defense specifications.', 3, 1
  UNION ALL SELECT 'why_choose', 'truck', 'Own Fleet', 'Technical Resources & Fleet', 'Equipped with company-owned excavators, bulldozers, dredgers, cranes, rollers, dump trucks, and HDD machinery.', 4, 1
  UNION ALL SELECT 'why_choose', 'check', 'Trusted', 'Client Commitment', 'Long-standing trust from Bangladesh Army, Air Force, Navy, BGB, BPDB, Fire Service, and public sector agencies.', 5, 1
  UNION ALL SELECT 'why_choose', 'trending', '103.38 Cr', 'Financial Solvency', 'Strong 5-year construction turnover (103,37,69,185.00 TK) backed by sound banking credit facilities and ABC Electrical Licence.', 6, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `about_items` LIMIT 1);

-- Seed About Page Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('about_overview_kicker', 'COMPANY OVERVIEW'),
('about_overview_heading', 'Engineering Excellence & Trusted Government Contracting Since 2003'),
('about_overview_text', 'M/S Oishi Enterprise is a 1st Class Government Contractor, Importer, Indentor, and Local Purchase Supplier headquartered in Dhaka Cantonment, Dhaka-1206. Guided by our motto "Your Dream. Our Commitment.", we deliver complex civil construction, steel structures, 33/11kV electrical substations, expressway road lighting, solar energy, HDD underground utilities, water treatment plants, and specialist medical and technical supplies across Bangladesh.'),
('about_overview_highlights', 'Registered Office: Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206|Head Office: Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206|5-Year Construction Turnover (2022–2026): 103,37,69,185.00 TK|Enlistments: CAAB (A-Unltd), MES (Class B), DGDP (Groups 1–12), NSSD Dhaka, Mongla Port|Licences: ABC Electrical (C20230008455), NBR TIN 255414804170, BIN 002361795-0301'),
('about_history_kicker', 'OUR JOURNEY'),
('about_history_title', 'Company History & Growth Milestones'),
('about_history_intro', 'From our establishment in Dhaka Cantonment to becoming a multi-sector national infrastructure partner.'),
('about_vision_title', 'Our Vision'),
('about_vision_text', 'To be Bangladesh''s most trusted and innovative engineering, construction, and specialist supply enterprise—setting benchmarks in quality, safety, and sustainable national infrastructure.'),
('about_mission_title', 'Our Mission'),
('about_mission_text', 'To execute every civil, electromechanical, and supply contract with engineering precision, transparent governance, modern equipment, and unwavering dedication to client satisfaction.'),
('about_values_kicker', 'OPERATING PRINCIPLES'),
('about_values_title', 'Our Core Values'),
('about_values_intro', 'Six foundational principles that guide every tender, engineering drawing, and construction site.'),
('about_why_kicker', 'THE OISHI ADVANTAGE'),
('about_why_title', 'Why Choose Us'),
('about_why_intro', 'Proven institutional credentials, own heavy equipment fleet, and disciplined engineering delivery.'),
('about_team_kicker', 'ORGANIZATIONAL CAPABILITY'),
('about_team_title', 'Our Leadership & Engineering Team'),
('about_team_intro', 'Backed by experienced management, civil & electrical engineers, IT & accounts specialists, and 20+ dedicated site supervisors.')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
