-- Migration v9: SEO Schema Management (JSON-LD Structured Data)
CREATE TABLE IF NOT EXISTS `page_schemas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(80) NOT NULL DEFAULT 'all',
  `page_label` VARCHAR(150) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `schema_type` VARCHAR(80) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `structured_data` LONGTEXT NOT NULL,
  `meta_properties` LONGTEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_page_key` (`page_key`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
