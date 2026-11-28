-- v11: Per-Page & Per-Section Rich SEO + Social Open Graph Columns
ALTER TABLE core_pages_seo
  ADD COLUMN og_title VARCHAR(255) NULL AFTER og_image,
  ADD COLUMN og_description TEXT NULL AFTER og_title;

ALTER TABLE pages
  ADD COLUMN og_title VARCHAR(255) NULL AFTER og_image,
  ADD COLUMN og_description TEXT NULL AFTER og_title,
  ADD COLUMN robots_directive VARCHAR(100) NULL DEFAULT 'index, follow' AFTER no_index;

ALTER TABLE projects
  ADD COLUMN og_title VARCHAR(255) NULL AFTER meta_keywords,
  ADD COLUMN og_description TEXT NULL AFTER og_title,
  ADD COLUMN og_image VARCHAR(255) NULL AFTER og_description,
  ADD COLUMN robots_directive VARCHAR(100) NULL DEFAULT 'index, follow' AFTER og_image;

ALTER TABLE services
  ADD COLUMN meta_keywords TEXT NULL AFTER meta_description,
  ADD COLUMN og_title VARCHAR(255) NULL AFTER meta_keywords,
  ADD COLUMN og_description TEXT NULL AFTER og_title,
  ADD COLUMN og_image VARCHAR(255) NULL AFTER og_description,
  ADD COLUMN robots_directive VARCHAR(100) NULL DEFAULT 'index, follow' AFTER og_image;
