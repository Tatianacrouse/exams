-- Script de création de la base de données et des tables pour GeScope Maintenance

-- Création de la base de données
DROP DATABASE IF EXISTS gescope_maintenance;
CREATE DATABASE gescope_maintenance 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Utilisation de la base de données
USE gescope_maintenance;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS `user` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(180) NOT NULL UNIQUE,
    `roles` JSON NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des clients
CREATE TABLE IF NOT EXISTS `client` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(180),
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT,
    `company` VARCHAR(255),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des interventions
CREATE TABLE IF NOT EXISTS `intervention` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `reference` VARCHAR(20) NOT NULL UNIQUE,
    `client_id` INT NOT NULL,
    `technician_id` INT,
    `status` ENUM('en_attente', 'planifiee', 'en_cours', 'terminee', 'annulee') DEFAULT 'en_attente',
    `scheduled_date` DATETIME NOT NULL,
    `start_date` DATETIME,
    `end_date` DATETIME,
    `description` TEXT NOT NULL,
    `diagnostic` TEXT,
    `solution` TEXT,
    `created_by` INT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_id`) REFERENCES `client`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`technician_id`) REFERENCES `user`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commentaires d'intervention
CREATE TABLE IF NOT EXISTS `intervention_comment` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `intervention_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `content` TEXT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`intervention_id`) REFERENCES `intervention`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des pièces détachées
CREATE TABLE IF NOT EXISTS `part` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `reference` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `price` DECIMAL(10, 2) NOT NULL,
    `stock_quantity` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison entre interventions et pièces détachées
CREATE TABLE IF NOT EXISTS `intervention_part` (
    `intervention_id` INT NOT NULL,
    `part_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (`intervention_id`, `part_id`),
    FOREIGN KEY (`intervention_id`) REFERENCES `intervention`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`part_id`) REFERENCES `part`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des documents
CREATE TABLE IF NOT EXISTS `document` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `intervention_id` INT NOT NULL,
    `file_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(100) NOT NULL,
    `file_size` INT NOT NULL,
    `description` TEXT,
    `uploaded_by` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`intervention_id`) REFERENCES `intervention`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`uploaded_by`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Création d'un utilisateur administrateur par défaut (mot de passe: admin123)
INSERT INTO `user` (`email`, `roles`, `password`, `first_name`, `last_name`, `phone`, `is_active`) 
VALUES ('admin@gescope.com', '["ROLE_ADMIN"]', '$2y$13$2X3X7z8Q1X8y9z0a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v', 'Admin', 'GESCOPE', '+33123456789', 1);

-- Message de confirmation
SELECT 'Base de données et tables créées avec succès !' AS Message;
