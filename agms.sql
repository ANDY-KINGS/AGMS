-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 01:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `agms`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `national_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `phone`, `email`, `address`, `national_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'John Kamau', '0712345678', 'john.kamau@email.com', '123 Kimathi Street, Nairobi', '12345678', '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(2, 'Mary Wanjiku', '0723456789', 'mary.wanjiku@email.com', '456 Moi Avenue, Nairobi', '23456789', '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(3, 'Peter Ochieng', '0734567890', 'peter.ochieng@email.com', '789 Kenyatta Avenue, Nairobi', '34567890', '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(4, 'Grace Achieng', '0745678901', 'grace.achieng@email.com', '321 Uhuru Highway, Nairobi', '45678901', '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(5, 'James Mwangi', '0756789012', 'james.mwangi@email.com', '654 Haile Selassie Avenue, Nairobi', '56789012', '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '0001_01_01_000003_add_role_to_users_table', 1),
(5, '2024_01_01_000001_create_customers_table', 1),
(6, '2024_01_01_000002_create_vehicles_table', 1),
(7, '2024_01_01_000003_create_services_table', 1),
(8, '2024_01_01_000004_create_service_checklists_table', 1),
(9, '2024_01_01_000005_create_repairs_table', 1),
(10, '2024_01_01_000006_create_parts_table', 1),
(11, '2024_01_01_000007_create_payments_table', 1),
(12, '2024_01_01_000008_add_costs_to_service_checklists_table', 1),
(13, '2026_03_10_125241_add_mpesa_fields_to_payments_table', 1),
(14, '2026_03_12_000001_extend_payments_for_new_flow', 2);

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `part_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`id`, `service_id`, `part_name`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(2, 1, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(3, 1, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(4, 2, 'Engine Oil', 5, 800.00, 4000.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(5, 2, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(6, 2, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(7, 3, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(8, 3, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(9, 3, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(10, 5, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(11, 5, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(12, 5, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(13, 6, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(14, 6, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(15, 6, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(16, 7, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(17, 7, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(18, 7, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(19, 9, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(20, 9, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(21, 9, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(22, 10, 'Engine Oil', 4, 800.00, 3200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(23, 10, 'Oil Filter', 1, 500.00, 500.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(24, 10, 'Air Filter', 1, 1200.00, 1200.00, '2026-03-11 09:22:34', '2026-03-11 09:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` enum('Cash','M-Pesa') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `mpesa_checkout_request_id` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `merchant_request_id` varchar(255) DEFAULT NULL,
  `mpesa_response` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `mpesa_receipt_number` varchar(255) DEFAULT NULL,
  `mpesa_transaction_code` varchar(255) DEFAULT NULL,
  `status` enum('Unpaid','Partial','Paid','Pending','Failed') NOT NULL DEFAULT 'Unpaid',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `service_id`, `user_id`, `payment_method`, `amount`, `mpesa_checkout_request_id`, `phone_number`, `merchant_request_id`, `mpesa_response`, `paid_at`, `mpesa_receipt_number`, `mpesa_transaction_code`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'M-Pesa', 16927.00, NULL, NULL, NULL, NULL, NULL, NULL, 'QK7H8J9K1L', 'Paid', 'Full payment received', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(2, 2, 2, 'Cash', 17837.00, NULL, NULL, NULL, NULL, NULL, NULL, 'QK7H8J9K1L', 'Paid', 'Full payment received', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(3, 5, 2, 'Cash', 12204.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Paid', 'Full payment received', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(4, 6, 2, 'M-Pesa', 13570.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Paid', 'Full payment received', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(5, 7, 2, 'M-Pesa', 15616.00, NULL, NULL, NULL, NULL, NULL, NULL, 'QK7H8J9K1L', 'Paid', 'Full payment received', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(6, 10, 2, 'Cash', 15675.00, NULL, NULL, NULL, NULL, NULL, NULL, 'QK7H8J9K1L', 'Paid', 'Full payment received', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(7, 11, 3, 'M-Pesa', 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Partial', NULL, '2026-03-11 09:28:32', '2026-03-12 09:31:40'),
(8, 11, 3, 'M-Pesa', 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Partial', NULL, '2026-03-11 09:32:00', '2026-03-12 09:31:40'),
(9, 11, 3, 'M-Pesa', 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Partial', NULL, '2026-03-11 09:40:35', '2026-03-12 09:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosis` text NOT NULL,
  `repair_action` text NOT NULL,
  `labor_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `additional_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `repairs`
--

INSERT INTO `repairs` (`id`, `service_id`, `diagnosis`, `repair_action`, `labor_cost`, `additional_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'General inspection and maintenance', 'Performed standard service procedures', 4077.00, 'Service completed satisfactorily', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(2, 2, 'General inspection and maintenance', 'Performed standard service procedures', 3787.00, 'Service completed satisfactorily', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(3, 3, 'General inspection and maintenance', 'Performed standard service procedures', 4352.00, 'Service completed satisfactorily', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(4, 5, 'General inspection and maintenance', 'Performed standard service procedures', 2254.00, 'Service completed satisfactorily', '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(5, 6, 'General inspection and maintenance', 'Performed standard service procedures', 2020.00, 'Service completed satisfactorily', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(6, 7, 'General inspection and maintenance', 'Performed standard service procedures', 2366.00, 'Service completed satisfactorily', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(7, 9, 'General inspection and maintenance', 'Performed standard service procedures', 3541.00, 'Service completed satisfactorily', '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(8, 10, 'General inspection and maintenance', 'Performed standard service procedures', 2125.00, 'Service completed satisfactorily', '2026-03-11 09:22:34', '2026-03-11 09:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_type` enum('Regular','Full') NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `driver_phone` varchar(255) NOT NULL,
  `driver_email` varchar(255) DEFAULT NULL,
  `current_mileage` int(11) NOT NULL,
  `next_service_date` date NOT NULL,
  `next_service_mileage` int(11) NOT NULL,
  `status` enum('Open','In Progress','Completed','Closed') NOT NULL DEFAULT 'Open',
  `service_bay_number` int(11) DEFAULT NULL,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `service_notes` text DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `vehicle_id`, `user_id`, `service_type`, `driver_name`, `driver_phone`, `driver_email`, `current_mileage`, `next_service_date`, `next_service_mileage`, `status`, `service_bay_number`, `total_cost`, `total_paid`, `service_notes`, `closed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Regular', 'John Kamau', '0712345678', 'john.kamau@email.com', 45000, '2026-06-09', 50000, 'Closed', 1, 16927.00, 16927.00, 'Regular maintenance completed', NULL, '2026-02-09 09:22:33', '2026-03-11 09:22:33'),
(2, 2, 2, 'Full', 'Peter Ochieng', '0734567890', NULL, 78000, '2026-09-07', 88000, 'Completed', 2, 17837.00, 17837.00, 'Full service with brake pad replacement', NULL, '2026-02-24 09:22:33', '2026-03-11 09:22:33'),
(3, 3, 3, 'Regular', 'Mary Wanjiku', '0723456789', 'mary.wanjiku@email.com', 32000, '2026-06-09', 37000, 'In Progress', 1, 18202.00, 0.00, 'Oil change in progress', NULL, '2026-03-09 09:22:33', '2026-03-11 09:22:33'),
(4, 4, 2, 'Full', 'Grace Achieng', '0745678901', NULL, 56000, '2026-09-07', 66000, 'Open', 3, 8150.00, 0.00, 'Customer reported engine noise', NULL, '2026-03-10 09:22:33', '2026-03-11 09:22:33'),
(5, 5, 3, 'Regular', 'James Mwangi', '0756789012', 'james.mwangi@email.com', 92000, '2026-06-09', 97000, 'Closed', 2, 12204.00, 12204.00, 'Routine checkup', NULL, '2026-01-25 09:22:33', '2026-03-11 09:22:34'),
(6, 6, 2, 'Regular', 'Peter Ochieng', '0734567890', NULL, 41000, '2026-06-09', 46000, 'Completed', 1, 13570.00, 13570.00, 'Tire rotation and balancing', NULL, '2026-03-04 09:22:33', '2026-03-11 09:22:34'),
(7, 7, 3, 'Full', 'Grace Achieng', '0745678901', NULL, 125000, '2026-09-07', 135000, 'Closed', 2, 15616.00, 15616.00, 'Major service with timing belt replacement', NULL, '2026-01-10 09:22:33', '2026-03-11 09:22:34'),
(8, 8, 2, 'Regular', 'James Mwangi', '0756789012', 'james.mwangi@email.com', 67000, '2026-06-09', 72000, 'Open', 3, 6050.00, 0.00, 'Waiting for parts', NULL, '2026-03-08 09:22:33', '2026-03-11 09:22:34'),
(9, 9, 3, 'Regular', 'Mary Wanjiku', '0723456789', 'mary.wanjiku@email.com', 89000, '2026-06-09', 94000, 'In Progress', 1, 15691.00, 0.00, 'Brake system overhaul', NULL, '2026-03-10 09:22:33', '2026-03-11 09:22:34'),
(10, 10, 2, 'Full', 'John Kamau', '0712345678', 'john.kamau@email.com', 156000, '2026-09-07', 166000, 'Closed', 4, 15675.00, 15675.00, 'Complete overhaul', NULL, '2025-12-11 09:22:33', '2026-03-11 09:22:34'),
(11, 1, 3, 'Regular', 'john kamau', '0798654321', 'kamau@gmail.com', 45000, '2026-06-09', 50000, 'Open', 5674, 200.00, 3.00, NULL, NULL, '2026-03-11 09:27:40', '2026-03-12 09:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `service_checklists`
--

CREATE TABLE `service_checklists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `change_oil_filter` tinyint(1) NOT NULL DEFAULT 0,
  `change_oil_filter_notes` text DEFAULT NULL,
  `change_oil_filter_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `check_fluids` tinyint(1) NOT NULL DEFAULT 0,
  `check_fluids_notes` text DEFAULT NULL,
  `check_fluids_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `check_tires` tinyint(1) NOT NULL DEFAULT 0,
  `check_tires_notes` text DEFAULT NULL,
  `check_tires_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `belts_hoses` tinyint(1) NOT NULL DEFAULT 0,
  `belts_hoses_notes` text DEFAULT NULL,
  `belts_hoses_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `lubricate_chassis` tinyint(1) NOT NULL DEFAULT 0,
  `lubricate_chassis_notes` text DEFAULT NULL,
  `lubricate_chassis_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `brakes_bearings` tinyint(1) NOT NULL DEFAULT 0,
  `brakes_bearings_notes` text DEFAULT NULL,
  `brakes_bearings_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `battery` tinyint(1) NOT NULL DEFAULT 0,
  `battery_notes` text DEFAULT NULL,
  `battery_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `exhaust` tinyint(1) NOT NULL DEFAULT 0,
  `exhaust_notes` text DEFAULT NULL,
  `exhaust_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cooling_system` tinyint(1) NOT NULL DEFAULT 0,
  `cooling_system_notes` text DEFAULT NULL,
  `cooling_system_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transmission_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `transmission_fluid_notes` text DEFAULT NULL,
  `transmission_fluid_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `lights` tinyint(1) NOT NULL DEFAULT 0,
  `lights_notes` text DEFAULT NULL,
  `lights_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `wipers` tinyint(1) NOT NULL DEFAULT 0,
  `wipers_notes` text DEFAULT NULL,
  `wipers_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `washer_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `washer_fluid_notes` text DEFAULT NULL,
  `washer_fluid_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shock_absorbers` tinyint(1) NOT NULL DEFAULT 0,
  `shock_absorbers_notes` text DEFAULT NULL,
  `shock_absorbers_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `replace_plugs` tinyint(1) NOT NULL DEFAULT 0,
  `replace_plugs_notes` text DEFAULT NULL,
  `replace_plugs_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `change_air_filter` tinyint(1) NOT NULL DEFAULT 0,
  `change_air_filter_notes` text DEFAULT NULL,
  `change_air_filter_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `check_brake_fluid` tinyint(1) NOT NULL DEFAULT 0,
  `check_brake_fluid_notes` text DEFAULT NULL,
  `check_brake_fluid_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `additional_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_checklists`
--

INSERT INTO `service_checklists` (`id`, `service_id`, `change_oil_filter`, `change_oil_filter_notes`, `change_oil_filter_cost`, `check_fluids`, `check_fluids_notes`, `check_fluids_cost`, `check_tires`, `check_tires_notes`, `check_tires_cost`, `belts_hoses`, `belts_hoses_notes`, `belts_hoses_cost`, `lubricate_chassis`, `lubricate_chassis_notes`, `lubricate_chassis_cost`, `brakes_bearings`, `brakes_bearings_notes`, `brakes_bearings_cost`, `battery`, `battery_notes`, `battery_cost`, `exhaust`, `exhaust_notes`, `exhaust_cost`, `cooling_system`, `cooling_system_notes`, `cooling_system_cost`, `transmission_fluid`, `transmission_fluid_notes`, `transmission_fluid_cost`, `lights`, `lights_notes`, `lights_cost`, `wipers`, `wipers_notes`, `wipers_cost`, `washer_fluid`, `washer_fluid_notes`, `washer_fluid_cost`, `shock_absorbers`, `shock_absorbers_notes`, `shock_absorbers_cost`, `replace_plugs`, `replace_plugs_notes`, `replace_plugs_cost`, `change_air_filter`, `change_air_filter_notes`, `change_air_filter_cost`, `check_brake_fluid`, `check_brake_fluid_notes`, `check_brake_fluid_cost`, `additional_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(2, 2, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(3, 3, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(4, 4, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(5, 5, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(6, 6, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(7, 7, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, NULL, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(8, 8, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(9, 9, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, 0, NULL, 0.00, NULL, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(10, 10, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 0, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, 1, NULL, 0.00, NULL, '2026-03-11 09:22:34', '2026-03-11 09:22:34'),
(11, 11, 0, NULL, 1500.00, 0, NULL, 500.00, 0, NULL, 400.00, 0, NULL, 600.00, 0, NULL, 350.00, 0, NULL, 1200.00, 0, NULL, 500.00, 0, NULL, 800.00, 0, NULL, 700.00, 0, NULL, 900.00, 0, NULL, 300.00, 0, NULL, 400.00, 1, NULL, 200.00, 0, NULL, 1000.00, 0, NULL, 1500.00, 0, NULL, 800.00, 0, NULL, 600.00, NULL, '2026-03-11 09:27:40', '2026-03-11 09:28:08');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@agms.com', 'admin', NULL, '$2y$12$AYbxwcWhjutMryjGtfB3Puj2oA4M.CFod9nFtAg1mg.4Jwmay4pyi', NULL, '2026-03-11 09:22:32', '2026-03-11 09:22:32'),
(2, 'Staff Member', 'staff@agms.com', 'staff', NULL, '$2y$12$adDtzGo1k62XpwCEFj3wD.GWGLlUvfkV6HE8c/57z6c.I2bJtpw3y', NULL, '2026-03-11 09:22:32', '2026-03-11 09:22:32'),
(3, 'John Mechanic', 'john@agms.com', 'staff', NULL, '$2y$12$gKQjaEGwnOLSQ6ufcmlAnOmotrodMoZWJQM8rVr.jTy8mhvPrjrmC', NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33'),
(4, 'Jane Receptionist', 'jane@agms.com', 'staff', NULL, '$2y$12$KMAZDRRjV6J3jvEo1MIohOa9oxvRkKktvj7DAMAZmUcWAW/EqwZkO', NULL, '2026-03-11 09:22:33', '2026-03-11 09:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `registration_number` varchar(255) NOT NULL,
  `make` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `category` enum('Car','Van','Mini Truck','Truck','Trailer') NOT NULL,
  `chassis_number` varchar(255) DEFAULT NULL,
  `current_mileage` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `customer_id`, `registration_number`, `make`, `model`, `category`, `chassis_number`, `current_mileage`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'KAB 123A', 'Toyota', 'Corolla', 'Car', 'JTDBU4EE3B9123456', 45000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(2, 1, 'KBC 456B', 'Toyota', 'Hilux', 'Truck', 'MR0HA8CD300123456', 78000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(3, 2, 'KCD 789C', 'Nissan', 'X-Trail', 'Car', 'SJNBFAP11U0123456', 32000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(4, 3, 'KDE 012D', 'Mazda', 'CX-5', 'Car', 'JM3KE4DY9G0123456', 56000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(5, 3, 'KEF 345E', 'Isuzu', 'D-Max', 'Mini Truck', 'MPATFS85HJD123456', 92000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(6, 4, 'KFG 678F', 'Subaru', 'Forester', 'Car', 'JF2SJAEC3FH123456', 41000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(7, 4, 'KGH 901G', 'Toyota', 'Hiace', 'Van', 'JTFSX22P300123456', 125000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(8, 5, 'KHI 234H', 'Mitsubishi', 'L200', 'Truck', 'MMAKYD801CH123456', 67000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(9, 5, 'KIJ 567I', 'Volkswagen', 'Transporter', 'Van', 'WV2ZZZ7HZJH123456', 89000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL),
(10, 2, 'KJK 890J', 'Mercedes-Benz', 'Actros', 'Trailer', 'WDB9340331L123456', 156000, '2026-03-11 09:22:33', '2026-03-11 09:22:33', NULL);

--
-- Indexes for dumped tables
--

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
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_phone_unique` (`phone`),
  ADD UNIQUE KEY `customers_national_id_unique` (`national_id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD KEY `customers_full_name_index` (`full_name`),
  ADD KEY `customers_phone_index` (`phone`),
  ADD KEY `customers_national_id_index` (`national_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parts_service_id_index` (`service_id`),
  ADD KEY `parts_part_name_index` (`part_name`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_service_id_index` (`service_id`),
  ADD KEY `payments_user_id_index` (`user_id`),
  ADD KEY `payments_payment_method_index` (`payment_method`),
  ADD KEY `payments_status_index` (`status`),
  ADD KEY `payments_created_at_index` (`created_at`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `repairs_service_id_index` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_vehicle_id_index` (`vehicle_id`),
  ADD KEY `services_user_id_index` (`user_id`),
  ADD KEY `services_service_type_index` (`service_type`),
  ADD KEY `services_status_index` (`status`),
  ADD KEY `services_next_service_date_index` (`next_service_date`),
  ADD KEY `services_created_at_index` (`created_at`);

--
-- Indexes for table `service_checklists`
--
ALTER TABLE `service_checklists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_checklists_service_id_index` (`service_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_registration_number_unique` (`registration_number`),
  ADD KEY `vehicles_registration_number_index` (`registration_number`),
  ADD KEY `vehicles_make_index` (`make`),
  ADD KEY `vehicles_model_index` (`model`),
  ADD KEY `vehicles_category_index` (`category`),
  ADD KEY `vehicles_customer_id_index` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `service_checklists`
--
ALTER TABLE `service_checklists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `parts`
--
ALTER TABLE `parts`
  ADD CONSTRAINT `parts_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `repairs`
--
ALTER TABLE `repairs`
  ADD CONSTRAINT `repairs_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `services_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_checklists`
--
ALTER TABLE `service_checklists`
  ADD CONSTRAINT `service_checklists_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
