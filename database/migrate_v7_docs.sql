USE `oishi_enterprise`;

ALTER TABLE `resources`
  ADD COLUMN `issue_date` VARCHAR(60) NULL AFTER `reference_no`,
  ADD COLUMN `expiry_date` VARCHAR(60) NULL AFTER `issue_date`,
  ADD COLUMN `is_public` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_active`;

UPDATE `resources` SET `issue_date` = 'Verified', `expiry_date` = `valid_until` WHERE `issue_date` IS NULL;
UPDATE `resources` SET `issue_date` = '2023', `expiry_date` = 'Active (ABC Cat.)' WHERE `reference_no` LIKE '%C20230008455%';
UPDATE `resources` SET `issue_date` = '2026 Edition', `expiry_date` = 'Current' WHERE `doc_type` = 'profile';
UPDATE `resources` SET `issue_date` = '2022–2026', `expiry_date` = 'Audited' WHERE `reference_no` LIKE '%103,37,69,185%';

-- Sample confidential CMS-only document (kept private in CMS, hidden from public /resources)
INSERT INTO `resources` (`doc_type`, `title`, `authority`, `reference_no`, `issue_date`, `expiry_date`, `valid_until`, `summary`, `file_path`, `sort_order`, `is_active`, `is_public`)
SELECT 'work_order', 'Confidential Defense NOA & Bank Solvency Pack (Internal Archive)', 'MES / DGDP / Scheduled Bank', 'CMS-PRIVATE-ARCHIVE', '2026', 'Internal Only', 'Confidential', 'Stored privately in the CMS for tender reference; hidden from public visitors per Document Display Standards.', NULL, 99, 1, 0
WHERE NOT EXISTS (SELECT 1 FROM `resources` WHERE `reference_no` = 'CMS-PRIVATE-ARCHIVE');
