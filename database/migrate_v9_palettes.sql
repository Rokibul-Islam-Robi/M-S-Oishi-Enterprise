USE `oishi_enterprise`;

CREATE TABLE IF NOT EXISTS `theme_palettes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `primary_color` VARCHAR(20) NOT NULL,
  `accent_color` VARCHAR(20) NOT NULL DEFAULT '#db912d',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `theme_palettes` (`name`, `primary_color`, `accent_color`, `sort_order`, `is_active`)
SELECT * FROM (
  SELECT 'Oishi Wine' AS name, '#82132d' AS primary_color, '#db912d' AS accent_color, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Emerald Green', '#0b7d53', '#f59e0b', 2, 1
  UNION ALL SELECT 'Royal Blue', '#1565c0', '#f59e0b', 3, 1
  UNION ALL SELECT 'Royal Purple', '#6a1b9a', '#fbbf24', 4, 1
  UNION ALL SELECT 'Crimson Red', '#c62828', '#f59e0b', 5, 1
  UNION ALL SELECT 'Amber Orange', '#ef6c00', '#0f172a', 6, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `theme_palettes` LIMIT 1);

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('show_palette_widget', '1')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
