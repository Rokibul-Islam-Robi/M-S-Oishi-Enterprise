USE `oishi_enterprise`;

ALTER TABLE `projects`
  ADD COLUMN `category` VARCHAR(100) NOT NULL DEFAULT 'Building & Civil Construction' AFTER `status_type`,
  ADD COLUMN `contract_value` VARCHAR(120) NULL AFTER `completion_year`,
  ADD COLUMN `project_duration` VARCHAR(120) NULL AFTER `contract_value`,
  ADD COLUMN `highlights` TEXT NULL AFTER `full_description`;

CREATE TABLE IF NOT EXISTS `project_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `project_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(200) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_proj_img` (`project_id`, `sort_order`),
  CONSTRAINT `fk_proj_img_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update existing 3 projects with category, duration, and highlights
UPDATE `projects` SET
  `category` = 'Electrical & Electromechanical',
  `project_duration` = '2022 – 2023',
  `highlights` = 'High-efficiency LED highway lighting poles installed|Underground armored power cabling & feeder pillars|Automated dusk-to-dawn lighting control panels|Full compliance with RAJUK & BPDB safety standards'
WHERE `slug` LIKE '%purbachal%';

UPDATE `projects` SET
  `category` = 'Building & Civil Construction',
  `project_duration` = '2024 – Ongoing',
  `highlights` = 'Multi-storied RCC structural construction|MES & Bangladesh Air Force architectural standards|Integrated MEP, HVAC & fire protection systems|Dedicated QA/QC supervision at every slab & pour'
WHERE `slug` LIKE '%bashar%';

UPDATE `projects` SET
  `category` = 'Medical Equipment Supply',
  `project_duration` = '2021 – 2022',
  `highlights` = 'Turnkey procurement & import of diagnostic & ICU units|On-site installation, calibration & commissioning|Clinical operator training for naval medical staff|DGDP & NSSD Dhaka compliance & warranty support'
WHERE `slug` LIKE '%sher-e-bangla%' OR `slug` LIKE '%bns%';

-- Seed additional verified projects across remaining categories (Profile Book-6.pdf)
INSERT INTO `projects` (`status_type`, `category`, `title`, `slug`, `thumbnail_path`, `short_description`, `full_description`, `highlights`, `client_name`, `location`, `completion_year`, `project_duration`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'completed' AS status_type, 'Electrical & Electromechanical' AS category, '33/11kV Substation & Power Distribution Network' AS title, '33-11kv-substation-power-distribution' AS slug, 'assets/images/power-restored.jpg' AS thumbnail_path,
    'Design, supply, installation, and commissioning of 33/11kV electrical substation and HT/LT distribution lines.' AS short_description,
    'Executed under our ABC Electrical Contractor Licence (C20230008455), delivering complete 33/11kV transformer bays, switchgear panels, earthing grids, and underground HT/LT power distribution.' AS full_description,
    '33/11kV power transformer & vacuum circuit breaker installation|HT/LT armored underground cabling via HDD|Substation protection relay testing & commissioning|Full compliance with BPDB & Electricity Licensing Board' AS highlights,
    'BPDB / Public Infrastructure' AS client_name, 'Dhaka Division' AS location, '2024' AS completion_year, '2023 – 2024' AS project_duration, 4 AS sort_order, 1 AS is_active
  UNION ALL
  SELECT 'completed', 'Steel Structure', 'CAAB Pre-Engineered Steel Hangar & Workshop Facility', 'caab-steel-hangar-workshop', 'assets/images/construction.jpg',
    'Fabrication and erection of heavy pre-engineered steel structure hangar and maintenance workshop.',
    'Turnkey steel structure fabrication, crane-assisted erection, insulated roofing, and heavy-duty industrial flooring delivered under CAAB A-Unlimited Civil & E/M enlistment standards.' ,
    'Heavy structural steel fabrication & high-bay erection|Industrial epoxy-finished concrete floor slab|Thermal-insulated cladding & storm drainage integration|CAAB A-Unlimited quality & safety inspection passed',
    'Civil Aviation Authority of Bangladesh (CAAB)', 'Dhaka', '2023', '2022 – 2023', 5, 1
  UNION ALL
  SELECT 'completed', 'Infrastructure & Roads', 'Cantonment Access Road, Drainage & Culvert Upgrade', 'cantonment-access-road-drainage', 'assets/images/highway.jpg',
    'Bituminous carpeting, RCC box culverts, and roadside storm drainage network.',
    'Upgraded critical institutional road corridors using company-owned vibratory rollers, excavators, and asphalt paving teams for durable all-weather heavy vehicle movement.' ,
    'Dense bituminous carpeting & sub-base compaction|RCC box culverts & retaining edge kerbs|Integrated storm water drainage & road markings|Completed ahead of schedule with zero traffic disruption',
    'Military Engineer Services (MES)', 'Dhaka Cantonment', '2024', '2023 – 2024', 6, 1
  UNION ALL
  SELECT 'completed', 'Water Supply & Treatment', 'Deep Tube Well & Iron Removal Water Treatment Plant', 'deep-tube-well-iron-removal-plant', 'assets/images/iron-removal.jpg',
    'Installation of high-capacity deep tube well, iron removal filtration plant, and overhead distribution.',
    'Designed and commissioned an institutional potable water treatment system featuring automated aeration, multi-media iron removal filters, and pressurized distribution piping.' ,
    'High-yield deep tube well drilling & submersible pump|Multi-stage iron removal & filtration plant|Overhead reservoir & pressurized supply lines|Lab-verified potable water quality compliance',
    'LGED / Institutional Complex', 'Gazipur', '2023', '2022 – 2023', 7, 1
  UNION ALL
  SELECT 'ongoing', 'River Protection & Embankment', 'Mongla Port Embankment & Riverbank Revetment Works', 'mongla-port-riverbank-revetment', 'assets/images/road.jpg',
    'CC block revetment, geo-textile filter placement, and flood protection embankment strengthening.',
    'Ongoing hydraulic erosion-control project protecting port access corridors through precision geo-bag dumping, interlocking CC block pitching, and slope stabilization.' ,
    'Interlocking CC block revetment & slope pitching|Geo-textile & geo-bag erosion protection|Hydraulic & tidal zone construction supervision|Mongla Port Authority technical compliance',
    'Mongla Port Authority', 'Khulna / Mongla', 'Ongoing', '2025 – Ongoing', 8, 1
  UNION ALL
  SELECT 'completed', 'Land Development & Earthworks', 'Cantonment Site Development & Hydraulic Land Filling', 'cantonment-site-development-earthworks', 'assets/images/site-development.png',
    'Large-scale earthwork excavation, hydraulic sand filling, laser leveling, and soil compaction.',
    'Prepared multi-acre institutional development plots using our own fleet of dredgers, bulldozers, excavators, and dump trucks to achieve engineered bearing capacity.' ,
    'Bulk hydraulic sand filling & earthwork grading|Geotechnical compaction & Proctor density testing|Perimeter drainage & boundary embankment|Executed with 100% company-owned heavy machinery',
    'Bangladesh Army / Defense Works', 'Savar & Dhaka', '2024', '2023 – 2024', 9, 1
  UNION ALL
  SELECT 'completed', 'General Supply & Procurement', 'DGDP Group-Wise Technical & Construction Material Supply', 'dgdp-technical-material-supply', 'assets/images/building.jpg',
    'Scheduled procurement and delivery of certified industrial stores, steel, and defense general supplies.',
    'Executed under DGDP (Groups 1–12) and NSSD Dhaka enlistments, ensuring timely customs clearance, quality testing, and warehouse delivery across defense depots.' ,
    'DGDP Groups 1–12 certified institutional supply|Batch-tested construction & industrial materials|On-time customs clearance & nationwide logistics|Zero-defect acceptance by inspection authorities',
    'DGDP / Bangladesh Navy (NSSD)', 'Dhaka & Chattogram', '2025', '2024 – 2025', 10, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `projects` WHERE `slug` = tmp.`slug`);

-- Seed gallery images for projects if empty
INSERT INTO `project_images` (`project_id`, `image_path`, `caption`, `sort_order`)
SELECT p.id, p.thumbnail_path, CONCAT(p.title, ' — Primary View'), 1
FROM `projects` p
WHERE p.thumbnail_path IS NOT NULL AND p.thumbnail_path <> ''
  AND NOT EXISTS (SELECT 1 FROM `project_images` pi WHERE pi.project_id = p.id);

INSERT INTO `project_images` (`project_id`, `image_path`, `caption`, `sort_order`)
SELECT p.id, 'assets/images/building-hero.jpg', 'Site Engineering & Structural Progress', 2
FROM `projects` p
WHERE p.category = 'Building & Civil Construction'
  AND NOT EXISTS (SELECT 1 FROM `project_images` pi WHERE pi.project_id = p.id AND pi.sort_order = 2);

INSERT INTO `project_images` (`project_id`, `image_path`, `caption`, `sort_order`)
SELECT p.id, 'assets/images/night-road-hero.jpg', 'Night Illumination & Commissioning Test', 2
FROM `projects` p
WHERE p.category = 'Electrical & Electromechanical'
  AND NOT EXISTS (SELECT 1 FROM `project_images` pi WHERE pi.project_id = p.id AND pi.sort_order = 2);
