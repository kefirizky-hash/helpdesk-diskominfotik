-- Script untuk insert level dan user secara manual jika seeder tidak bisa dijalankan

-- Insert Levels
INSERT INTO `levels` (`name`, `code`, `access`, `created_at`, `updated_at`) VALUES 
('Root User', 'root', '{"read":true,"create":true,"delete":true,"update":true}', NOW(), NOW()),
('Administrator', 'admin', '{"read":true,"create":true,"delete":true,"update":true}', NOW(), NOW()),
('User', 'user', '{"read":true,"create":true,"delete":false,"update":false}', NOW(), NOW()),
('Teknisi', 'teknisi', '{"read":true,"create":true,"delete":true,"update":true}', NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- Insert Users (pastikan access_groups table sudah ada dengan id 1)
-- Change password hash sesuai kebutuhan atau gunakan login untuk set password
INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `level_id`, `access_group_id`, `created_at`, `updated_at`) VALUES 
('550e8400-e29b-41d4-a716-446655440001', 'Admin', 'Sistem', 'admin@helpdesk.com', '$2y$12$sJL/mLDNW4pQ8Y8Z9q8Z9u8W8X8Y9Z0B1C2D3E4F5G6H7I8J9K0L1M', 2, 1, NOW(), NOW()),
('550e8400-e29b-41d4-a716-446655440002', 'Teknisi', 'Support', 'teknisi@helpdesk.com', '$2y$12$sJL/mLDNW4pQ8Y8Z9q8Z9u8W8X8Y9Z0B1C2D3E4F5G6H7I8J9K0L1M', 4, 1, NOW(), NOW()),
('550e8400-e29b-41d4-a716-446655440003', 'User', 'Biasa', 'user@helpdesk.com', '$2y$12$sJL/mLDNW4pQ8Y8Z9q8Z9u8W8X8Y9Z0B1C2D3E4F5G6H7I8J9K0L1M', 3, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();
