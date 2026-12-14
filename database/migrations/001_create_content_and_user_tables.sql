-- Migration: Create content and user tables and seed initial data
-- Database: munlite_cms

CREATE TABLE IF NOT EXISTS `user` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `content` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `details` TEXT NOT NULL,
    `type` VARCHAR(50) NOT NULL DEFAULT 'news',
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_content_type` (`type`),
    KEY `idx_content_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (`name`, `email`) VALUES
    ('Admin User', 'admin@munlite.test'),
    ('Editor User', 'editor@munlite.test');

INSERT INTO `content` (`title`, `details`, `type`, `status`) VALUES
    ('Breaking: Major Tech Announcement', 'Leading tech companies announce groundbreaking partnership.', 'news', 1),
    ('Market Update: Stocks Rally', 'Stock markets reach new highs amid positive economic data.', 'news', 1),
    ('Sports: Championship Finals', 'Teams compete for the championship title this weekend.', 'news', 1),
    ('Health: New Research Findings', 'Scientists discover breakthrough in medical research.', 'news', 1),
    ('Weather: Storm Warning', 'Heavy rainfall expected in coastal regions.', 'news', 1),
    ('Politics: Election Results', 'Voters elect new representatives in historic turnout.', 'news', 0),
    ('Entertainment: Award Show Highlights', 'Stars gather for annual entertainment awards ceremony.', 'news', 1),
    ('Travel: New Destination Opens', 'Exotic travel destination welcomes first tourists.', 'news', 1),
    ('Technology: AI Breakthrough', 'New AI model demonstrates unprecedented capabilities.', 'news', 0),
    ('Business: Company Expansion', 'Major corporation announces global expansion plans.', 'news', 1),
    ('Science: Space Mission Launch', 'NASA launches historic mission to Mars.', 'news', 1),
    ('Education: Scholarship Program', 'New scholarships available for students nationwide.', 'news', 1),
    ('Environment: Climate Initiative', 'World leaders commit to new environmental protections.', 'news', 1),
    ('Fashion: Seasonal Trends', 'Designers reveal latest fashion collections.', 'news', 1),
    ('Food: Restaurant Awards', 'Top chefs recognized for culinary excellence.', 'news', 1);
