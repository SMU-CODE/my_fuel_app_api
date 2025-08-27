CREATE DATABASE IF NOT EXISTS my_fuel_app_test 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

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

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `event`, `entity`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'login', 'User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36', '2025-08-25 14:10:16', NULL),
(2, 2, 'login', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36', '2025-08-25 14:10:16', NULL),
(3, 3, 'station_daily_info_updated', 'StationDailyInfo', 1, '{\"remaining_amount\": 50000}', '{\"remaining_amount\": 49980}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36', '2025-08-25 14:10:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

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

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booked_at`, `type`, `status`, `fuel_amount`, `total_price`, `payment_method`, `notes`, `cancellation_date`, `completion_date`, `deleted_at`, `user_id`, `station_id`, `vehicle_qr_code`, `vehicle_id`, `fuel_type_id`, `station_daily_info_id`, `period_id`, `updated_at`, `created_at`) VALUES
(1, '2025-08-25 17:10:16', 'Direct', 'Confirmed', 20.00, 7000.00, 'cash', 'حجز تجريبي مباشر لمحطة الأمل', NULL, '2025-08-25 17:10:16', NULL, 7, 1, 'QR1', 1, 1, 1, 1, NULL, '2025-08-26 19:09:34'),
(2, '2025-08-26 19:09:43', 'Direct', 'Cancelled', 20.00, 70000.00, 'cash', '55555\nسبب الإلغاء: تعبان', '2025-08-26 20:22:47', NULL, NULL, 1, 1, 'QR3', 3, 1, 5, 1, '2025-08-26 20:22:47', '2025-08-26 19:09:43');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fuel_types`
--

CREATE TABLE `fuel_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `price_per_liter` decimal(10,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ر.ي',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fuel_types`
--

INSERT INTO `fuel_types` (`id`, `name`, `is_active`, `price_per_liter`, `currency`, `created_at`, `updated_at`) VALUES
(1, 'بترول', 1, 3500.00, 'ر.ي', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(2, 'ديزل', 1, 4000.00, 'ر.ي', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(3, 'غاز', 1, 300.00, 'ر.ي', '2025-08-25 14:10:14', '2025-08-25 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_07_31_231550_create_my_fuel_app_table', 1),
(2, '2025_08_06_180823_create_my_fuel_app_table', 0),
(3, '2025_08_06_223951_create_cache_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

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

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `read_at`, `priority`, `action_url`, `created_at`, `updated_at`) VALUES
(1, 7, 'تم تأكيد حجزك', 'تم تأكيد حجزك بكمية 20 لتر من البترول في محطة الأمل.', 'booking_status', 0, NULL, 'high', '/bookings/1', '2025-08-25 14:10:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_requests`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `periods`
--

CREATE TABLE `periods` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `periods`
--

INSERT INTO `periods` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'الفترة الصباحية (6 صباحًا - 12 ظهرًا)', 1, '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(2, 'فترة بعد الظهر (12 ظهرًا - 6 مساءً)', 1, '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(3, 'الفترة المسائية (6 مساءً - 12 صباحًا)', 1, '2025-08-25 14:10:14', '2025-08-25 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'manage-users', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(2, 'manage-stations', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(3, 'manage-vehicles', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(4, 'manage-bookings', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(5, 'set-prices', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(6, 'manage-own-station', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(7, 'confirm-bookings', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(8, 'update-station-info', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(9, 'create-booking', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(10, 'manage-own-vehicles', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(11, 'view-audit-logs', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(12, 'export-data', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(13, 'view-reports', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(14, 'scan-qr-code', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(15, 'fill-fuel', 'web', '2025-08-25 14:10:14', '2025-08-25 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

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

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 8, 'auth_token', '13b223a600652425bc7540b06e2b1d380ffdcfb8c3b30c3234b3491b5c1f1607', '[\"*\"]', '2025-08-06 15:08:21', NULL, '2025-08-25 14:10:56', '2025-08-06 15:08:21'),
(3, 'App\\Models\\User', 1, 'auth_token', 'c094751037280a9f57764d4bede6e287ae67b27efcc9b7d007d6e62851110620', '[\"*\"]', '2025-08-26 17:32:03', NULL, '2025-08-25 16:13:05', '2025-08-26 17:32:03'),
(6, 'App\\Models\\User', 1, 'auth_token', '09d32c6f03249bf9c065935807ddb96c7d29cbc44a8d88de591ceb35141ab99b', '[\"*\"]', '2025-08-26 20:28:11', NULL, '2025-08-26 20:19:14', '2025-08-26 20:28:11');

-- --------------------------------------------------------

--
-- Table structure for table `pricing_histories`
--

CREATE TABLE `pricing_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `fuel_type_id` bigint UNSIGNED NOT NULL,
  `price_per_liter` decimal(10,2) NOT NULL,
  `start_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end_date` datetime DEFAULT NULL,
  `setter_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricing_histories`
--

INSERT INTO `pricing_histories` (`id`, `fuel_type_id`, `price_per_liter`, `start_date`, `end_date`, `setter_id`) VALUES
(1, 1, 350.00, '2025-08-25 17:10:16', NULL, 1),
(2, 2, 400.00, '2025-08-25 17:10:16', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `key`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'مدير النظام', 'مدير النظام مع صلاحيات كاملة', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(2, 'station_manager', 'مدير المحطة', 'يدير محطات الوقود والحجوزات', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(3, 'station_worker', 'عامل محطة', 'مسؤول عن تعبئة الوقود في المحطة', '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(4, 'user', 'مستخدم عادي', 'مستخدم عادي يمكنه حجز الوقود', '2025-08-25 14:10:14', '2025-08-25 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `permission` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority_level` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission`, `description`, `priority_level`) VALUES
(1, 1, 'manage-users', 'يمكنه إدارة جميع المستخدمين (إنشاء، تحديث، حذف)', 1),
(2, 1, 'manage-stations', 'يمكنه إدارة جميع المحطات', 1),
(3, 1, 'manage-vehicles', 'يمكنه إدارة جميع المركبات', 1),
(4, 1, 'manage-bookings', 'يمكنه إدارة جميع الحجوزات', 1),
(5, 1, 'set-prices', 'يمكنه تحديد أسعار الوقود على مستوى النظام', 1),
(6, 2, 'manage-own-station', 'يمكنه إدارة المحطة المخصصة له فقط', 2),
(7, 2, 'confirm-bookings', 'يمكنه تأكيد الحجوزات التي تتم في محطته', 2),
(8, 2, 'update-station-info', 'يمكنه تحديث المعلومات اليومية للمحطة (مثل كمية الوقود)', 2),
(9, 3, 'scan-qr-code', 'يمكنه مسح رمز الاستجابة السريع للسيارة للتحقق من الحجز', 3),
(10, 3, 'fill-fuel', 'يمكنه تعبئة الوقود بناءً على الحجز المؤكد', 3),
(11, 4, 'create-booking', 'يمكنه إنشاء حجوزات جديدة لتعبئة الوقود', 4),
(12, 4, 'manage-own-vehicles', 'يمكنه إدارة بيانات مركباته الخاصة (إضافة، تعديل)', 4);

-- --------------------------------------------------------

--
-- Table structure for table `stations`
--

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

--
-- Dumping data for table `stations`
--

INSERT INTO `stations` (`id`, `name`, `location`, `about`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'محطة الأمل', 'صنعاء، شارع الزبيري', 'محطة وقود حديثة وخدمة ممتازة', NULL, 1, '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(2, 'محطة السلام', 'عدن، شارع الشيخ عثمان', 'خدمة سريعة وسلسة', NULL, 1, '2025-08-25 14:10:14', '2025-08-25 14:10:14'),
(3, 'النصيري', 'المجمع', 'عندما يهدأ الغبار سنكتشف إن كان بغلا أو حصان !', 'stations_images/r8Ypp3jAlF94t0RNGpKDmgQIA2WtKlKpwOLTvRLD.png', 1, '2025-08-26 17:20:58', '2025-08-26 17:20:58');

-- --------------------------------------------------------

--
-- Table structure for table `station_daily_infos`
--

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

--
-- Dumping data for table `station_daily_infos`
--

INSERT INTO `station_daily_infos` (`id`, `fuel_type_id`, `station_id`, `max_bookings`, `curr_bookings_total`, `shipped_amount`, `received_amount`, `expected_shipment`, `info_date`, `status`, `is_active`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 500, 0, 50000.00, 50000.00, 0.00, '2025-08-25', '1', 1, NULL, NULL, NULL),
(2, 2, 1, 300, 0, 30000.00, 30000.00, 0.00, '2025-08-25', '1', 1, NULL, NULL, NULL),
(3, 1, 2, 450, 0, 45000.00, 45000.00, 0.00, '2025-08-25', '1', 1, NULL, NULL, NULL),
(4, 3, 2, 250, 0, 25000.00, 25000.00, 0.00, '2025-08-25', '1', 1, NULL, NULL, NULL),
(5, 1, 1, 150, 0, 5000.00, 4000.00, 5000.00, '2025-08-26', '0', 1, 'N/A', '2025-08-26 14:19:45', '2025-08-26 20:19:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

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

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `image`, `name`, `phone_number`, `email`, `email_verified_at`, `password`, `is_active`, `last_login`, `remember_token`, `account_expires_at`, `deleted_at`, `created_at`, `updated_at`, `role_id`, `station_id`) VALUES
(1, NULL, 'معمر العامري', '00967777123777', 'mu@gmail.com', '2025-08-25 14:10:14', '$2y$12$wBzCTZ/Dypy4jDcQO.EnT.rtjfwXx4hfY2eDIC8Ay/uvmiImGdvNi', 1, '2025-08-26 20:19:14', 'rljU4frNUe6o71IO2l4WjAjn06D7Unfq9936d07ifTRfDRBBBObU4TMNTLAB', NULL, NULL, '2025-08-25 14:10:14', '2025-08-26 20:19:14', 1, NULL),
(2, NULL, 'مدير محطة الأمل', '00967777123122', 'manager1@example.com', '2025-08-25 14:10:14', '$2y$12$RWzy7TZHmAnkDmoVOomy2ujFEK2NdfEMSs/ldDuXIIfm72TYcNc8e', 1, '2025-08-26 18:06:40', 'MHNFIOEiDFiN2HjZblHsbsRDGMSc1JFFGlV25QZP5lZ89dhLbPBXxQO2RC7t', NULL, NULL, '2025-08-25 14:10:15', '2025-08-26 18:06:40', 2, 1),
(3, NULL, 'مدير محطة السلام', '00967777123125', 'manager2@example.com', '2025-08-25 14:10:15', '$2y$12$X253GWkQ/sHzo6.TLbbbrOYqU98tlnKIMr0HU720b4fJDq7W7WdHC', 1, NULL, NULL, NULL, NULL, '2025-08-25 14:10:15', '2025-08-25 14:10:15', 2, 2),
(4, NULL, 'علي العامل', '00967777123333', 'attendant1@example.com', '2025-08-25 14:10:15', '$2y$12$gdQZneTu3GUo1Ucd4sK4xuPIjJFvUVvUl1PNeYqxhN8bJy25hvyOa', 1, NULL, NULL, NULL, NULL, '2025-08-25 14:10:15', '2025-08-25 14:10:15', 3, 1),
(5, NULL, 'عثمان العامل', '00967777123332', 'attendant2@example.com', '2025-08-25 14:10:15', '$2y$12$lx1XhGSCA4yvnuyzQqtNEubMT2DUr5QduBCYIqICETP8WugT7Kv9a', 1, NULL, NULL, NULL, NULL, '2025-08-25 14:10:16', '2025-08-25 14:10:16', 3, 2),
(6, NULL, 'أحمد مستخدم', '00967777123441', 'user1@example.com', '2025-08-25 14:10:16', '$2y$12$AfffS16CXR5kmeOtmgAPdeqzCwEqcwQVsdRIoBCJ4H0cOzxVbaK7C', 1, NULL, NULL, NULL, NULL, '2025-08-25 14:10:16', '2025-08-25 14:10:16', 4, NULL),
(7, NULL, 'محمد', '00967777123444', 'user2@example.com', '2025-08-25 14:10:16', '$2y$12$EbzyoUaoP76W87E9tQbl/epNirzA4m.joIjxb6qPDxdnU/M4Ihnpq', 1, NULL, 'KeOkoOkEpj5K0D4TPmTiJtwk32iIPTJXqQXEEInIqmWeoUqDdxSTDgY7UpZf', NULL, NULL, '2025-08-25 14:10:16', '2025-08-25 14:10:16', 4, NULL),
(8, NULL, 'user2', '00967777111123', '00967777111123@temp.com', '2025-08-25 14:10:50', '$2y$12$inOubJxZIn8wo4VovOMgW.88.Bm3x.xsXso4SC9phOH3AbukCiF4W', 1, '2025-08-25 14:10:56', NULL, NULL, NULL, '2025-08-25 14:10:50', '2025-08-25 14:10:56', 4, NULL),
(9, NULL, 'MU_Code', '00967777123120', '00967777123120@temp.com', '2025-08-25 14:35:26', '$2y$12$Gb4SNbFGwZKbDn.JspCT4.Es5DAlOdiEkEltCwxGCmOR2/iDCRbUW', 1, '2025-08-25 14:36:21', NULL, NULL, NULL, '2025-08-25 14:35:27', '2025-08-25 14:36:21', 4, NULL),
(10, NULL, 'وات', '00967771857723', '00967771857723@temp.com', '2025-08-26 18:37:32', '$2y$12$n73NoKy7AcjqW5hjYuqPEuOx4upc3lYehVT7AO9RiTGMPABPOQcEi', 1, '2025-08-26 18:39:16', NULL, NULL, NULL, '2025-08-26 18:37:32', '2025-08-26 20:06:00', 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `permission` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `permission`, `created_at`, `updated_at`) VALUES
(1, 1, 'view-audit-logs', NULL, NULL),
(3, 2, 'view-reports', NULL, NULL),
(9, 1, 'create-booking', NULL, NULL),
(10, 1, 'confirm-bookings', NULL, NULL),
(11, 1, 'manage-vehicles', NULL, NULL),
(12, 1, 'manage-bookings', NULL, NULL),
(13, 1, 'manage-own-station', NULL, NULL),
(14, 1, 'manage-own-vehicles', NULL, NULL),
(15, 1, 'manage-stations', NULL, NULL),
(16, 1, 'fill-fuel', NULL, NULL),
(17, 1, 'scan-qr-code', NULL, NULL),
(18, 1, 'set-prices', NULL, NULL),
(19, 1, 'update-station-info', NULL, NULL),
(20, 1, 'view-reports', NULL, NULL),
(21, 1, 'manage-users', NULL, NULL),
(22, 1, 'export-data', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_vehicles`
--

CREATE TABLE `user_vehicles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `vehicle_id` bigint UNSIGNED NOT NULL,
  `vehicle_qr_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_vehicles`
--

INSERT INTO `user_vehicles` (`id`, `user_id`, `vehicle_id`, `vehicle_qr_code`, `link_date`) VALUES
(1, 7, 1, 'QR1', '2025-08-25 14:10:16'),
(2, 7, 2, 'QR2', '2025-08-25 14:10:16'),
(6, 1, 3, 'QR3', '2025-08-26 15:15:52'),
(11, 10, 4, 'QR4', '2025-08-26 19:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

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

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `qr_code`, `owner_name`, `type`, `engine_number`, `plate_number`, `owner_phone`, `model_year`, `color`, `last_refuel_date`, `is_active`, `created_at`, `updated_at`, `fuel_type_id`) VALUES
(1, 'QR1', 'أحمد ', 'سيارة سيدان', 'ENG12345', '7-12345', '00967777123126', NULL, NULL, NULL, 1, '2025-08-25 14:10:16', '2025-08-25 14:10:16', 1),
(2, 'QR2', 'أحمد ', 'سيارة دفع رباعي', 'ENG67890', '4-54321', '00967777123126', NULL, NULL, NULL, 1, '2025-08-25 14:10:16', '2025-08-25 14:10:16', 2),
(3, 'QR3', 'محمد السائق', 'شاحنة', 'ENG09876', '3-98765', '00967777123129', NULL, NULL, '2025-08-25 21:00:00', 1, '2025-08-25 14:10:16', '2025-08-26 16:09:43', 3),
(4, 'QR4', 'Ahme', 'hkj', 'fryurfd', '4hfgjfj', '77123321', NULL, 'gyfgyf', '2025-08-25 21:00:00', 1, '2025-08-26 18:58:42', '2025-08-26 18:58:42', 1);

-- --------------------------------------------------------

--
-- Table structure for table `verifications`
--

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

--
-- Dumping data for table `verifications`
--

INSERT INTO `verifications` (`id`, `type`, `identifier`, `code`, `token`, `channel`, `attempts`, `verified_at`, `expires_at`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 'phone', '00967777111123', '246465', NULL, 'sms', 0, '2025-08-25 14:10:50', '2025-08-25 14:15:40', '127.0.0.1', '', '2025-08-25 14:10:40', '2025-08-25 14:10:50'),
(2, 'phone', '00967777123120', '103868', NULL, 'sms', 0, '2025-08-25 14:35:26', '2025-08-25 14:39:34', '10.152.178.232', 'Dart/3.7 (dart:io)', '2025-08-25 14:28:27', '2025-08-25 14:35:26'),
(3, 'phone', '00967771857723', '241131', NULL, 'sms', 0, '2025-08-26 18:37:32', '2025-08-26 18:42:11', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 18:37:11', '2025-08-26 18:37:32'),
(4, 'phone', '00967771857723', '527129', NULL, 'sms', 0, '2025-08-26 18:38:43', '2025-08-26 18:43:11', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 18:38:11', '2025-08-26 18:38:43'),
(5, 'phone', '00967777123321', '422218', NULL, 'sms', 0, '2025-08-26 19:03:24', '2025-08-26 19:08:10', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:03:10', '2025-08-26 19:03:24'),
(6, 'phone', '00967777123321', '266161', NULL, 'sms', 0, '2025-08-26 19:25:07', '2025-08-26 19:30:02', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:25:02', '2025-08-26 19:25:07'),
(7, 'phone', '00967777123321', '459783', NULL, 'sms', 0, '2025-08-26 19:40:31', '2025-08-26 19:45:19', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:40:19', '2025-08-26 19:40:31'),
(8, 'phone', '00967777123321', '264196', NULL, 'sms', 0, '2025-08-26 19:43:47', '2025-08-26 19:47:59', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:41:23', '2025-08-26 19:43:47'),
(9, 'phone', '00967777123321', '307210', NULL, 'sms', 0, '2025-08-26 19:48:32', '2025-08-26 19:53:22', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:48:22', '2025-08-26 19:48:32'),
(10, 'phone', '00967771857723', '926033', NULL, 'sms', 0, '2025-08-26 20:06:00', '2025-08-26 20:10:01', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 19:50:40', '2025-08-26 20:06:00'),
(11, 'phone', '00967771857723', '441245', NULL, 'sms', 0, NULL, '2025-08-26 20:12:01', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 20:07:00', '2025-08-26 20:07:01'),
(12, 'phone', '00967777123777', '858743', NULL, 'sms', 0, '2025-08-26 20:17:53', '2025-08-26 20:22:23', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 20:12:35', '2025-08-26 20:17:53'),
(13, 'phone', '00967777123777', '581917', NULL, 'sms', 0, NULL, '2025-08-26 20:23:25', '10.208.133.240', 'Dart/3.7 (dart:io)', '2025-08-26 20:18:25', '2025-08-26 20:18:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_station_id_foreign` (`station_id`),
  ADD KEY `bookings_vehicle_qr_code_foreign` (`vehicle_qr_code`),
  ADD KEY `bookings_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `bookings_fuel_type_id_foreign` (`fuel_type_id`),
  ADD KEY `bookings_station_daily_info_id_foreign` (`station_daily_info_id`),
  ADD KEY `bookings_period_id_foreign` (`period_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `fuel_types`
--
ALTER TABLE `fuel_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fuel_types_name_unique` (`name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `password_reset_requests_reset_token_unique` (`reset_token`),
  ADD KEY `password_reset_requests_identifier_type_index` (`identifier`,`type`);

--
-- Indexes for table `periods`
--
ALTER TABLE `periods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pricing_histories`
--
ALTER TABLE `pricing_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pricing_histories_fuel_type_id_foreign` (`fuel_type_id`),
  ADD KEY `pricing_histories_setter_id_foreign` (`setter_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_key_unique` (`key`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_unique` (`role_id`,`permission`);

--
-- Indexes for table `stations`
--
ALTER TABLE `stations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `station_daily_infos`
--
ALTER TABLE `station_daily_infos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `station_daily_infos_station_id_info_date_fuel_type_id_unique` (`station_id`,`info_date`,`fuel_type_id`),
  ADD KEY `station_daily_infos_fuel_type_id_foreign` (`fuel_type_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_station_id_foreign` (`station_id`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_permissions_user_id_permission_unique` (`user_id`,`permission`);

--
-- Indexes for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_vehicles_user_id_vehicle_qr_code_unique` (`user_id`,`vehicle_qr_code`),
  ADD KEY `user_vehicles_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `user_vehicles_vehicle_qr_code_foreign` (`vehicle_qr_code`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_qr_code_unique` (`qr_code`),
  ADD UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  ADD KEY `vehicles_fuel_type_id_foreign` (`fuel_type_id`);

--
-- Indexes for table `verifications`
--
ALTER TABLE `verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `verifications_identifier_type_index` (`identifier`,`type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fuel_types`
--
ALTER TABLE `fuel_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `periods`
--
ALTER TABLE `periods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pricing_histories`
--
ALTER TABLE `pricing_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stations`
--
ALTER TABLE `stations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `station_daily_infos`
--
ALTER TABLE `station_daily_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `verifications`
--
ALTER TABLE `verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_station_daily_info_id_foreign` FOREIGN KEY (`station_daily_info_id`) REFERENCES `station_daily_infos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `bookings_vehicle_qr_code_foreign` FOREIGN KEY (`vehicle_qr_code`) REFERENCES `vehicles` (`qr_code`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pricing_histories`
--
ALTER TABLE `pricing_histories`
  ADD CONSTRAINT `pricing_histories_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `pricing_histories_setter_id_foreign` FOREIGN KEY (`setter_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `station_daily_infos`
--
ALTER TABLE `station_daily_infos`
  ADD CONSTRAINT `station_daily_infos_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `station_daily_infos_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `users_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  ADD CONSTRAINT `user_vehicles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_vehicles_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_vehicles_vehicle_qr_code_foreign` FOREIGN KEY (`vehicle_qr_code`) REFERENCES `vehicles` (`qr_code`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;
