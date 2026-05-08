-- Mise à jour table consultations (idempotent : OK si les colonnes existent déjà)
-- Ensuite vous pouvez exécuter seed_consultations_cese_cg.sql
USE espace_citoyen;

ALTER TABLE consultations
    MODIFY title VARCHAR(500) NOT NULL,
    MODIFY image_url VARCHAR(512);

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'consultations' AND COLUMN_NAME = 'status') > 0,
    'SELECT ''status : OK'' AS message',
    'ALTER TABLE consultations ADD COLUMN `status` VARCHAR(20) NOT NULL DEFAULT ''open'' AFTER `image_url`'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'consultations' AND COLUMN_NAME = 'theme_slug') > 0,
    'SELECT ''theme_slug : OK'' AS message',
    'ALTER TABLE consultations ADD COLUMN `theme_slug` VARCHAR(64) NOT NULL DEFAULT '''' AFTER `status`'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'consultations' AND COLUMN_NAME = 'appreciations') > 0,
    'SELECT ''appreciations : OK'' AS message',
    'ALTER TABLE consultations ADD COLUMN `appreciations` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `theme_slug`'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
