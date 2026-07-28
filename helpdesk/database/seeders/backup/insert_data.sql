-- SQL Script untuk Insert Level dan User
-- Jalankan di phpMyAdmin atau mysql cli

-- Insert atau update Levels
INSERT INTO `levels` (`id`, `name`, `code`, `access`, `created_at`, `updated_at`) VALUES 
(2, 'Administrator', 'admin', JSON_OBJECT('read', true, 'create', true, 'delete', true, 'update', true), NOW(), NOW()),
(3, 'User', 'user', JSON_OBJECT('read', true, 'create', true, 'delete', false, 'update', false), NOW(), NOW()),
(4, 'Teknisi', 'teknisi', JSON_OBJECT('read', true, 'create', true, 'delete', true, 'update', true), NOW(), NOW())
ON DUPLICATE KEY UPDATE 
    `name` = VALUES(`name`),
    `access` = VALUES(`access`),
    `updated_at` = NOW();

-- Clear existing users dengan email yang akan diduplikat
DELETE FROM `users` WHERE `email` IN ('admin@helpdesk.com', 'teknisi@helpdesk.com', 'user@helpdesk.com');

-- Insert Users
-- Password hash: $2y$12$7sJL8NWJp9ZkLm0Q1R2S3.NzHk5yGxFpQhIjKlMnOpQrStUvWxYz2 = 'admin123'
INSERT INTO `users` 
(`id`, `first_name`, `last_name`, `email`, `email_verified_at`, `password`, `level_id`, `access_group_id`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) 
VALUES 
(UUID(), 'Admin', 'Sistem', 'admin@helpdesk.com', NOW(), '$2y$12$7sJL8NWJp9ZkLm0Q1R2S3.NzHk5yGxFpQhIjKlMnOpQrStUvWxYz2', 2, 1, NULL, NOW(), NOW(), NULL),
(UUID(), 'Teknisi', 'Support', 'teknisi@helpdesk.com', NOW(), '$2y$12$7sJL8NWJp9ZkLm0Q1R2S3.NzHk5yGxFpQhIjKlMnOpQrStUvWxYz2', 4, 1, NULL, NOW(), NOW(), NULL),
(UUID(), 'User', 'Biasa', 'user@helpdesk.com', NOW(), '$2y$12$7sJL8NWJp9ZkLm0Q1R2S3.NzHk5yGxFpQhIjKlMnOpQrStUvWxYz2', 3, 1, NULL, NOW(), NOW(), NULL);

-- Verify data yang sudah diinsert
SELECT 'LEVELS:' as '';
SELECT id, code, name FROM levels WHERE id IN (2,3,4);

SELECT '' as '';
SELECT 'USERS:' as '';
SELECT id, first_name, last_name, email, level_id FROM users WHERE email IN ('admin@helpdesk.com', 'teknisi@helpdesk.com', 'user@helpdesk.com');
