USE `oishi_enterprise`;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('hero_display_mode', 'split_slider')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
