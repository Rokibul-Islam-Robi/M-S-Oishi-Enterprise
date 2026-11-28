USE `oishi_enterprise`;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(100) NOT NULL DEFAULT 'General',
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faqs` (`category`, `question`, `answer`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'Services & Scope' AS category, 'What services and project types does M/S Oishi Enterprise undertake?' AS question,
    'We undertake 12 specialized categories across Civil & Building Construction, Steel Structures, Road & Infrastructure Development, River Protection & Flood Control, 33/11kV Electrical & Road Lighting, Solar Energy Solutions, Water Supply & Treatment, Land Development, Medical Equipment Supply, General Supply & Procurement, Landscaping, and Renovation.' AS answer, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Experience & Enlistments', 'What is your government and institutional work experience?',
    'Operating since 2003, M/S Oishi Enterprise is a 1st Class Government Contractor enlisted with CAAB (A-Unltd Civil & E/M), MES (Class B), DGDP (Groups 1–12), Bangladesh Navy (NSSD Dhaka), and Mongla Port, with a 5-year construction turnover of 103,37,69,185.00 TK (2022–2026).' , 2, 1
  UNION ALL SELECT 'Electrical & Supply', 'Are you licensed for high-voltage electrical and specialized supply contracts?',
    'Yes. We hold an Electricity Licensing Board ABC Category Licence (C20230008455) for 33/11kV substations and highway lighting, along with IRC, ERC, and BIAA registrations for medical equipment and institutional procurement.' , 3, 1
  UNION ALL SELECT 'Project Inquiries', 'How can institutions or partners submit a project inquiry?',
    'You can submit a detailed project inquiry directly through our Contact Us page by specifying your organization, inquiry type, project category/location, estimated budget, and attaching tender or BOQ documents.' , 4, 1
  UNION ALL SELECT 'Quotations & Tenders', 'How do we request a formal quotation or tender proposal?',
    'Select "Project Inquiry" or "Supply & Procurement" in our Request a Project Inquiry form on the Contact page, or reach our Head Office at Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment during business hours (Sun–Thu, 9:00 AM – 6:00 PM).' , 5, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `faqs` LIMIT 1);

ALTER TABLE `news_posts`
  ADD COLUMN `related_project_slug` VARCHAR(220) NULL AFTER `image_path`;

UPDATE `news_posts` SET `related_project_slug` = 'baf-base-bashar-officers-mess' WHERE `slug` LIKE '%bashar%';
UPDATE `news_posts` SET `related_project_slug` = 'purbachal-link-road-lighting' WHERE `slug` LIKE '%purbachal%';

ALTER TABLE `inquiries`
  ADD COLUMN `organization_designation` VARCHAR(180) NULL AFTER `name`,
  ADD COLUMN `inquiry_type` VARCHAR(80) NOT NULL DEFAULT 'Project Inquiry' AFTER `phone`,
  ADD COLUMN `project_category_location` VARCHAR(180) NULL AFTER `inquiry_type`,
  ADD COLUMN `estimated_budget` VARCHAR(100) NULL AFTER `project_category_location`,
  ADD COLUMN `attachment_path` VARCHAR(255) NULL AFTER `message`;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('head_office_address', 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206'),
('registered_office_address', 'Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206'),
('business_hours', 'Sunday – Thursday: 9:00 AM – 6:00 PM'),
('google_maps_embed_url', 'https://www.google.com/maps?q=ECB%20Chattar%2C%20Dhaka%20Cantonment%2C%20Dhaka-1206&output=embed')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

INSERT IGNORE INTO `core_pages_seo` (`page_key`, `page_label`, `route_path`, `banner_image`, `banner_title`, `banner_subtitle`, `meta_title`, `meta_description`) VALUES
('faq', 'Frequently Asked Questions', '/faq', 'assets/images/building-restored.jpg', 'Frequently Asked Questions', 'Clear answers on our engineering services, government enlistments, project inquiries, and tender quotations.', 'FAQ | M/S Oishi Enterprise', 'Frequently asked questions about M/S Oishi Enterprise civil, electrical, and supply services.');

INSERT IGNORE INTO `pages` (`title`, `slug`, `hero_subtitle`, `content`, `meta_title`, `meta_description`, `is_active`) VALUES
(
  'Privacy Policy',
  'privacy-policy',
  'How M/S Oishi Enterprise collects, handles, and protects contact-form inquiries, uploaded tender documents, and browsing data.',
  "M/S Oishi Enterprise respects your privacy and is committed to protecting personal and institutional information submitted through our website.\n\n1. Information We Collect\nWhen you submit a Project Inquiry or contact form, we collect your name, organization/designation, email address, phone number, project details, and any optional tender, BOQ, or supporting documents you choose to attach.\n\n2. Use of Submitted Data & Uploads\nSubmitted information and uploaded attachments are used strictly to evaluate project scope, prepare engineering quotations, and communicate regarding tenders or partnerships. Files are stored securely and are never sold or shared with unauthorized third parties.\n\n3. Cookies & Analytics\nWe use essential session cookies for security (such as CSRF protection) and basic site operation. No intrusive tracking profiles are created.\n\n4. Data Retention & Contact\nYou may request updates or deletion of your inquiry records at any time by contacting our Head Office at Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206 or emailing oishi.ent2014@gmail.com.",
  'Privacy Policy | M/S Oishi Enterprise',
  'Privacy Policy explaining contact-form data, tender uploads, cookies, and data handling at M/S Oishi Enterprise.',
  1
),
(
  'Terms of Use',
  'terms-of-use',
  'Site content guidelines, usage conditions, disclaimers, and liability terms for M/S Oishi Enterprise.',
  "By accessing and using the M/S Oishi Enterprise website, you agree to comply with the following Terms of Use.\n\n1. Site Content & Intellectual Property\nAll project descriptions, corporate credentials, photographs, and technical profiles published on this website belong to M/S Oishi Enterprise and are provided for informational and institutional evaluation purposes.\n\n2. Usage Conditions\nVisitors may view and download approved corporate materials solely for legitimate business, tender evaluation, or partnership inquiries. Automated scraping, unauthorized reproduction, or misrepresentation of credentials is prohibited.\n\n3. Disclaimers & Verification\nWhile we strive to keep all project, equipment, and enlistment records accurate and current, formal tender submissions and contract terms are governed exclusively by signed official documents and Notices of Award.\n\n4. Limitation of Liability\nM/S Oishi Enterprise shall not be liable for any indirect or consequential damages arising from the use or temporary unavailability of this website.",
  'Terms of Use | M/S Oishi Enterprise',
  'Terms of Use covering site content, usage conditions, disclaimers, and liability for M/S Oishi Enterprise.',
  1
);

INSERT INTO `menus` (`location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`)
SELECT 'footer', 'FAQ', '/faq', '_self', 0, 10, 1
WHERE NOT EXISTS (SELECT 1 FROM `menus` WHERE `location` = 'footer' AND `url` = '/faq');

INSERT INTO `menus` (`location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`)
SELECT 'footer', 'Privacy Policy', '/privacy-policy', '_self', 0, 11, 1
WHERE NOT EXISTS (SELECT 1 FROM `menus` WHERE `location` = 'footer' AND `url` = '/privacy-policy');

INSERT INTO `menus` (`location`, `label`, `url`, `target`, `is_button`, `sort_order`, `is_active`)
SELECT 'footer', 'Terms of Use', '/terms-of-use', '_self', 0, 12, 1
WHERE NOT EXISTS (SELECT 1 FROM `menus` WHERE `location` = 'footer' AND `url` = '/terms-of-use');
