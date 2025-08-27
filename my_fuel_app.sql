CREATE DATABASE IF NOT EXISTS my_fuel_app_test
CHARACTER SET utf8mb4 
COLLATE utf8mb4_0900_ai_ci;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;


CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `event` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint UNSIGNED DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `booked_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type` enum('Direct','ForFriend','Other','Online') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `fuel_amount` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) DEFAULT '0.00',
  `payment_method` enum('cash','credit_card','online') COLLATE utf8mb4_unicode_ci DEFAULT 'cash',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `cancellation_date` datetime DEFAULT NULL,
  `completion_date` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `station_id` bigint UNSIGNED NOT NULL,
  `vehicle_qr_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_id` bigint UNSIGNED NOT NULL,
  `fuel_type_id` bigint UNSIGNED NOT NULL,
  `station_daily_info_id` bigint UNSIGNED NOT NULL,
  `period_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fuel_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `price_per_liter` decimal(10,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ر.ي',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fuel_types` (`id`, `name`, `is_active`, `price_per_liter`, `currency`, `created_at`, `updated_at`) VALUES
(1, 'بترول', 1, 3500.00, 'ر.ي', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(2, 'ديزل', 1, 4000.00, 'ر.ي', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(3, 'غاز', 1, 300.00, 'ر.ي', '2025-08-27 19:46:50', '2025-08-27 19:46:50');

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_08_06_180823_create_my_fuel_app_table', 1);

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` datetime DEFAULT NULL,
  `priority` enum('low','medium','high','critical') COLLATE utf8mb4_unicode_ci DEFAULT 'medium',
  `action_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `identifier` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'البريد أو رقم الهاتف',
  `type` enum('email','phone') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `reset_token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'رمز إعادة التعيين',
  `expires_at` timestamp NOT NULL COMMENT 'تاريخ انتهاء الرمز',
  `used_at` timestamp NULL DEFAULT NULL COMMENT 'تاريخ الاستخدام إن تم',
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `periods` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `periods` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'الفترة الصباحية (6 صباحًا - 12 ظهرًا)', 1, '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(2, 'فترة بعد الظهر (12 ظهرًا - 6 مساءً)', 1, '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(3, 'الفترة المسائية (6 مساءً - 12 صباحًا)', 1, '2025-08-27 19:46:50', '2025-08-27 19:46:50');

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'manage-users', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(2, 'manage-stations', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(3, 'manage-vehicles', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(4, 'manage-bookings', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(5, 'set-prices', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(6, 'manage-own-station', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(7, 'confirm-bookings', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(8, 'update-station-info', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(9, 'create-booking', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(10, 'manage-own-vehicles', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(11, 'view-audit-logs', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(12, 'export-data', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(13, 'view-reports', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(14, 'scan-qr-code', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(15, 'fill-fuel', 'web', '2025-08-27 19:46:50', '2025-08-27 19:46:50');

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pricing_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `fuel_type_id` bigint UNSIGNED NOT NULL,
  `price_per_liter` decimal(10,2) NOT NULL,
  `start_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end_date` datetime DEFAULT NULL,
  `setter_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `key`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'مدير النظام', 'مدير النظام مع صلاحيات كاملة', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(2, 'station_manager', 'مدير المحطة', 'يدير محطات الوقود والحجوزات', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(3, 'station_worker', 'عامل محطة', 'مسؤول عن تعبئة الوقود في المحطة', '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(4, 'user', 'مستخدم عادي', 'مستخدم عادي يمكنه حجز الوقود', '2025-08-27 19:46:50', '2025-08-27 19:46:50');

CREATE TABLE `role_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `permission` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority_level` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_permissions` (`id`, `role_id`, `permission`, `description`, `priority_level`) VALUES
(1, 1, 'manage-users', 'يمكنه إدارة جميع المستخدمين (إنشاء، تحديث، حذف)', 1),
(2, 1, 'manage-stations', 'يمكنه إدارة جميع المحطات', 1),
(3, 1, 'manage-vehicles', 'يمكنه إدارة جميع المركبات', 1),
(4, 1, 'manage-bookings', 'يمكنه إدارة جميع الحجوزات', 1),
(5, 1, 'set-prices', 'يمكنه تحديد أسعار الوقود على مستوى النظام', 1),
(6, 1, 'view-audit-logs', 'يمكنه الاطلاع على سجلات التدقيق', 1),
(7, 1, 'export-data', 'يمكنه تصدير البيانات من النظام', 1),
(8, 1, 'view-reports', 'يمكنه عرض التقارير والإحصائيات', 1),
(9, 2, 'manage-own-station', 'يمكنه إدارة المحطة المخصصة له فقط', 2),
(10, 2, 'confirm-bookings', 'يمكنه تأكيد الحجوزات التي تتم في محطته', 2),
(11, 2, 'update-station-info', 'يمكنه تحديث المعلومات اليومية للمحطة (مثل كمية الوقود)', 2),
(12, 2, 'view-reports', 'يمكنه عرض التقارير الخاصة بمحطته', 2),
(13, 3, 'scan-qr-code', 'يمكنه مسح رمز الاستجابة السريع للسيارة للتحقق من الحجز', 3),
(14, 3, 'fill-fuel', 'يمكنه تعبئة الوقود للمركبات بعد التحقق من الحجز', 3),
(15, 4, 'create-booking', 'يمكنه إنشاء حجز وقود', 4),
(16, 4, 'manage-own-vehicles', 'يمكنه إدارة مركباته الخاصة', 4);

CREATE TABLE `stations` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `stations` (`id`, `name`, `location`, `about`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'محطة الأمل', 'مارب، شارع صنعاء', 'محطة وقود حديثة وخدمة ممتازة', NULL, 1, '2025-08-27 19:46:50', '2025-08-27 19:46:50'),
(2, 'محطة السلام', 'مارب، شارع الشيخ عثمان', 'خدمة سريعة وسلسة', NULL, 1, '2025-08-27 19:46:50', '2025-08-27 19:46:50');

CREATE TABLE `station_daily_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `fuel_type_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `station_id` bigint UNSIGNED DEFAULT NULL,
  `max_bookings` int UNSIGNED NOT NULL DEFAULT '0',
  `curr_bookings_total` int UNSIGNED NOT NULL DEFAULT '0',
  `shipped_amount` decimal(10,2) NOT NULL,
  `received_amount` decimal(10,2) NOT NULL,
  `expected_shipment` decimal(10,2) DEFAULT '0.00',
  `info_date` date NOT NULL DEFAULT (curdate()),
  `status` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `station_daily_infos` (`id`, `fuel_type_id`, `station_id`, `max_bookings`, `curr_bookings_total`, `shipped_amount`, `received_amount`, `expected_shipment`, `info_date`, `status`, `is_active`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 500, 0, 50000.00, 50000.00, 0.00, '2025-08-02', '1', 1, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52'),
(2, 2, 1, 300, 0, 30000.00, 30000.00, 0.00, '2025-08-02', '1', 1, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52'),
(3, 1, 2, 450, 0, 45000.00, 45000.00, 0.00, '2025-08-02', '1', 1, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52'),
(4, 3, 2, 250, 0, 25000.00, 25000.00, 0.00, '2025-08-02', '1', 1, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52'),
(5, 1, 1, 150, 0, 5000.00, 4000.00, 0.00, '2025-08-03', '0', 1, 'N/A', '2025-08-27 19:46:52', '2025-08-27 19:46:52'),
(6, 1, 1, 50, 0, 500.00, 500.00, 0.00, '2025-08-10', '1', 1, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52');

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `last_login` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_expires_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `station_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `image`, `name`, `phone_number`, `email`, `email_verified_at`, `password`, `is_active`, `last_login`, `remember_token`, `account_expires_at`, `deleted_at`, `created_at`, `updated_at`, `role_id`, `station_id`) VALUES
(1, NULL, 'معمر العامري', '00967777123777', 'mu@gmail.com', '2025-08-27 19:46:50', '$2y$12$LrOw7xLM4zy135s8w.XSIeNqlyOSwaL4TqQZ9MVbsrSk6osUQ4DbW', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:50', '2025-08-27 19:46:50', 1, NULL),
(2, NULL, 'user1', '00967711711711', 'user1@gmail.com', '2025-08-27 19:46:50', '$2y$12$msn.lu1Pc0zch3U.WVNJGeO.vHecKvpzZ1G68mbFSdFIoT0Mv3gF2', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:50', '2025-08-27 19:46:50', 4, NULL),
(3, NULL, 'معمر 2', '00967733733733', 'm73@gmail.com', '2025-08-27 19:46:50', '$2y$12$1U4YMgQ4sWXmr4RxzcdHLO6Jannyu1lSNpTeUe8J9kqvD.iuSzn4y', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:51', '2025-08-27 19:46:51', 1, NULL),
(4, NULL, 'مدير محطة الأمل', '00967777123122', 'manager1@example.com', '2025-08-27 19:46:51', '$2y$12$kW9cALBdrU9LcEwB1EkB4eB/D0Zaok3fkkA5y6i5iKYDB01DbujVC', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:51', '2025-08-27 19:46:51', 2, 1),
(5, NULL, 'مدير محطة السلام', '00967777123125', 'manager2@example.com', '2025-08-27 19:46:51', '$2y$12$wIfj/BE8qu1lkc.AfQ0gz.gczWhidvYleaNmuI8y1bS1mPPvdPkk.', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:51', '2025-08-27 19:46:51', 2, 2),
(6, NULL, 'عامل محطة الأمل', '00967777123333', 'attendant1@example.com', '2025-08-27 19:46:51', '$2y$12$PJAfzBt9DlaxZG7m/XcoCOjwYBuCKkp/zUiGhp/RpR1SIhxCU1yRm', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 3, 1),
(7, NULL, 'عامل محطة السلام', '00967777123332', 'attendant2@example.com', '2025-08-27 19:46:52', '$2y$12$.SQDs7PnthmC8b4kWFI0S.snPf7c8X0.DKiHEAvaR93LS3aMZZ8iy', 1, NULL, NULL, NULL, NULL, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 3, 2);

CREATE TABLE `user_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `permission` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_vehicles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `vehicle_id` bigint UNSIGNED NOT NULL,
  `vehicle_qr_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_vehicles` (`id`, `user_id`, `vehicle_id`, `vehicle_qr_code`, `link_date`) VALUES
(1, 2, 1, 'QR1', '2025-08-27 19:46:52'),
(2, 2, 2, 'QR2', '2025-08-27 19:46:52'),
(3, 1, 3, 'QR3', '2025-08-27 19:46:52'),
(4, 3, 4, 'QR4', '2025-08-27 19:46:52'),
(5, 4, 5, 'QR5', '2025-08-27 19:46:52');

CREATE TABLE `vehicles` (
  `id` bigint UNSIGNED NOT NULL,
  `qr_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'None',
  `owner_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `engine_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plate_number` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_year` year DEFAULT NULL,
  `color` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_refuel_date` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fuel_type_id` bigint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vehicles` (`id`, `qr_code`, `owner_name`, `type`, `engine_number`, `plate_number`, `owner_phone`, `model_year`, `color`, `last_refuel_date`, `is_active`, `created_at`, `updated_at`, `fuel_type_id`) VALUES
(1, 'QR1', 'أحمد', 'سيارة سيدان', 'ENG12345', '7-12345', '00967777123126', NULL, NULL, NULL, 1, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 1),
(2, 'QR2', 'أحمد', 'سيارة دفع رباعي', 'ENG67890', '4-54321', '00967777123126', NULL, NULL, NULL, 1, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 2),
(3, 'QR3', 'محمد السائق', 'شاحنة', 'ENG09876', '3-98765', '00967777123129', NULL, NULL, NULL, 1, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 3),
(4, 'QR4', 'Ahme', 'hkj', 'fryurfd', '4hfgjfj', '77123321', NULL, NULL, NULL, 1, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 1),
(5, 'QR5', 'احمد الحاج', 'باص', '69988894', '47742', '00967771857723', NULL, NULL, NULL, 1, '2025-08-27 19:46:52', '2025-08-27 19:46:52', 1);

CREATE TABLE `verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `type` enum('email','phone') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'نوع التحقق',
  `identifier` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'البريد أو رقم الهاتف',
  `code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'رمز OTP إن وُجد',
  `token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'رمز تحقق للبريد',
  `channel` enum('sms','email') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sms' COMMENT 'وسيلة التحقق',
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0' COMMENT 'عدد المحاولات',
  `verified_at` timestamp NULL DEFAULT NULL COMMENT 'وقت التحقق',
  `expires_at` timestamp NOT NULL COMMENT 'انتهاء صلاحية الرمز',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'عنوان IP للطلب',
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'معلومات الجهاز أو المتصفح',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_station_id_foreign` (`station_id`),
  ADD KEY `bookings_vehicle_qr_code_foreign` (`vehicle_qr_code`),
  ADD KEY `bookings_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `bookings_fuel_type_id_foreign` (`fuel_type_id`),
  ADD KEY `bookings_station_daily_info_id_foreign` (`station_daily_info_id`),
  ADD KEY `bookings_period_id_foreign` (`period_id`);

ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

ALTER TABLE `fuel_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fuel_types_name_unique` (`name`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `password_reset_requests_reset_token_unique` (`reset_token`),
  ADD KEY `password_reset_requests_identifier_type_index` (`identifier`,`type`);

ALTER TABLE `periods`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

ALTER TABLE `pricing_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pricing_histories_fuel_type_id_foreign` (`fuel_type_id`),
  ADD KEY `pricing_histories_setter_id_foreign` (`setter_id`);

ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_key_unique` (`key`);

ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_unique` (`role_id`,`permission`);

ALTER TABLE `stations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `station_daily_infos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `station_daily_infos_station_id_info_date_fuel_type_id_unique` (`station_id`,`info_date`,`fuel_type_id`),
  ADD KEY `station_daily_infos_fuel_type_id_foreign` (`fuel_type_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_station_id_foreign` (`station_id`);

ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_permissions_user_id_permission_unique` (`user_id`,`permission`);

ALTER TABLE `user_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_vehicles_user_id_vehicle_qr_code_unique` (`user_id`,`vehicle_qr_code`),
  ADD KEY `user_vehicles_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `user_vehicles_vehicle_qr_code_foreign` (`vehicle_qr_code`);

ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_qr_code_unique` (`qr_code`),
  ADD UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  ADD KEY `vehicles_fuel_type_id_foreign` (`fuel_type_id`);

ALTER TABLE `verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `verifications_identifier_type_index` (`identifier`,`type`);


ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `fuel_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `password_reset_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `periods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `pricing_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `role_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `stations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `station_daily_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `user_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `user_vehicles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `vehicles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;


ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_station_daily_info_id_foreign` FOREIGN KEY (`station_daily_info_id`) REFERENCES `station_daily_infos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_vehicle_qr_code_foreign` FOREIGN KEY (`vehicle_qr_code`) REFERENCES `vehicles` (`qr_code`) ON DELETE RESTRICT ON UPDATE RESTRICT;

ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pricing_histories`
  ADD CONSTRAINT `pricing_histories_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `pricing_histories_setter_id_foreign` FOREIGN KEY (`setter_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `station_daily_infos`
  ADD CONSTRAINT `station_daily_infos_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `station_daily_infos_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `users_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_vehicles`
  ADD CONSTRAINT `user_vehicles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_vehicles_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_vehicles_vehicle_qr_code_foreign` FOREIGN KEY (`vehicle_qr_code`) REFERENCES `vehicles` (`qr_code`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

