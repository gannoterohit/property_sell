-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 12:23 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rent`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `description` varchar(255) NOT NULL,
  `route_name` varchar(255) DEFAULT NULL,
  `method` varchar(10) NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `actor_id`, `action`, `description`, `route_name`, `method`, `subject_type`, `subject_id`, `ip_address`, `user_agent`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'post:admin.data-maintenance.backup', 'Post action on data maintenance backup', 'admin.data-maintenance.backup', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":[]}', '2026-12-07 04:29:03', '2026-12-07 04:29:03'),
(2, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#4F46E5\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\"}}', '2026-12-07 04:45:02', '2026-12-07 04:45:02'),
(3, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#4F46E5\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\"}}', '2026-12-07 04:45:03', '2026-12-07 04:45:03'),
(4, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#4F46E5\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\"}}', '2026-12-07 04:45:03', '2026-12-07 04:45:03'),
(5, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#4F46E5\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\"}}', '2026-12-07 04:45:04', '2026-12-07 04:45:04'),
(6, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"general\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#4F46E5\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(7, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#e9781c\",\"secondary_color\":\"#10B981\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(8, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#e9781c\",\"secondary_color\":\"#484847\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:38:43', '2026-12-07 05:38:43'),
(9, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#e9781c\",\"secondary_color\":\"#030303\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:50:01', '2026-12-07 05:50:01'),
(10, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#e9781c\",\"secondary_color\":\"#0f172a\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:56:46', '2026-12-07 05:56:46'),
(11, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#e9781c\",\"secondary_color\":\"#252525\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-07 05:57:42', '2026-12-07 05:57:42'),
(12, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 03:34:04', '2026-12-16 03:34:04'),
(13, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 03:38:40', '2026-12-16 03:38:40'),
(14, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"contact_unlock_enabled\":\"1\",\"subscription_enabled\":\"1\",\"payments_enabled\":\"1\",\"owner_panel_enabled\":\"0\",\"owner_module_enabled\":\"1\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"1\",\"mobile_api_enabled\":\"1\"}}', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(15, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"contact_unlock_enabled\":\"1\",\"subscription_enabled\":\"1\",\"payments_enabled\":\"1\",\"owner_panel_enabled\":\"0\",\"owner_module_enabled\":\"0\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"1\",\"mobile_api_enabled\":\"1\"}}', '2026-12-16 04:17:08', '2026-12-16 04:17:08'),
(16, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"contact_unlock_enabled\":\"1\",\"subscription_enabled\":\"1\",\"payments_enabled\":\"1\",\"owner_panel_enabled\":\"0\",\"owner_module_enabled\":\"0\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"0\",\"mobile_api_enabled\":\"1\"}}', '2026-12-16 04:18:13', '2026-12-16 04:18:13'),
(17, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 04:39:52', '2026-12-16 04:39:52'),
(18, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 04:39:52', '2026-12-16 04:39:52'),
(19, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 04:39:54', '2026-12-16 04:39:54'),
(20, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"referral\",\"module_rent_enabled\":\"1\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null,\"mail_host\":\"smtp.gmail.com\",\"mail_port\":\"587\",\"mail_username\":null}}', '2026-12-16 04:39:57', '2026-12-16 04:39:57'),
(21, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"module_rent_enabled\":\"0\",\"module_sell_enabled\":\"0\",\"module_colonies_enabled\":\"0\",\"auto_approve_listings\":\"0\",\"dual_approval_enabled\":\"0\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"owner_module_enabled\":\"0\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"0\",\"broker_verification_enabled\":\"0\",\"payments_enabled\":\"1\"}}', '2026-12-16 05:15:04', '2026-12-16 05:15:04'),
(22, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"0\",\"module_colonies_enabled\":\"0\",\"auto_approve_listings\":\"0\",\"dual_approval_enabled\":\"0\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"owner_module_enabled\":\"0\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"0\",\"broker_verification_enabled\":\"0\",\"payments_enabled\":\"1\"}}', '2026-12-16 05:15:41', '2026-12-16 05:15:41'),
(23, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"auto_approve_listings\":\"1\",\"dual_approval_enabled\":\"1\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"owner_module_enabled\":\"1\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"1\",\"broker_verification_enabled\":\"1\",\"payments_enabled\":\"1\"}}', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(24, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"1\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"owner_module_enabled\":\"1\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"1\",\"broker_verification_enabled\":\"1\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"auto_approve_listings\":\"1\",\"dual_approval_enabled\":\"1\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"payments_enabled\":\"1\"}}', '2026-12-16 05:32:50', '2026-12-16 05:32:50'),
(25, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\",\"maintenance_title\":\"Website is currently under maintenance\",\"maintenance_reopening_at\":null,\"maintenance_message\":\"We are improving your experience and will be back soon.\",\"owner_module_enabled\":\"1\",\"user_panel_enabled\":\"1\",\"broker_module_enabled\":\"1\",\"broker_verification_enabled\":\"1\",\"module_rent_enabled\":\"1\",\"module_sell_enabled\":\"1\",\"module_colonies_enabled\":\"1\",\"auto_approve_listings\":\"1\",\"dual_approval_enabled\":\"1\",\"registration_enabled\":\"1\",\"login_enabled\":\"1\",\"guest_access_enabled\":\"1\",\"new_listings_enabled\":\"1\",\"property_listing_enabled\":\"1\",\"property_enquiry_enabled\":\"1\",\"payments_enabled\":\"1\"}}', '2026-12-16 05:33:10', '2026-12-16 05:33:10'),
(26, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-16 05:38:39', '2026-12-16 05:38:39'),
(27, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"1\"}}', '2026-12-16 05:38:40', '2026-12-16 05:38:40'),
(28, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-16 05:38:41', '2026-12-16 05:38:41'),
(29, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"1\"}}', '2026-12-16 05:38:44', '2026-12-16 05:38:44'),
(30, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"maintenance_mode\":\"0\"}}', '2026-12-16 05:38:45', '2026-12-16 05:38:45'),
(31, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"1\"}}', '2026-12-16 05:38:48', '2026-12-16 05:38:48'),
(32, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-16 05:38:49', '2026-12-16 05:38:49'),
(33, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"1\"}}', '2026-12-16 05:38:50', '2026-12-16 05:38:50'),
(34, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-16 05:38:51', '2026-12-16 05:38:51'),
(35, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"new_listings_enabled\":\"0\"}}', '2026-12-16 05:38:55', '2026-12-16 05:38:55'),
(36, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"new_listings_enabled\":\"1\"}}', '2026-12-16 05:38:56', '2026-12-16 05:38:56'),
(37, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"1\"}}', '2026-12-16 06:14:20', '2026-12-16 06:14:20'),
(38, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_verification_enabled\":\"0\"}}', '2026-12-16 06:14:32', '2026-12-16 06:14:32'),
(39, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_verification_enabled\":\"1\"}}', '2026-12-16 06:14:32', '2026-12-16 06:14:32'),
(40, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"owner_module_enabled\":\"0\"}}', '2026-12-16 06:23:18', '2026-12-16 06:23:18'),
(41, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-16 06:23:32', '2026-12-16 06:23:32'),
(42, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"owner_module_enabled\":\"1\"}}', '2026-12-16 06:31:53', '2026-12-16 06:31:53'),
(43, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"1\"}}', '2026-12-16 06:31:54', '2026-12-16 06:31:54'),
(44, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"0\"}}', '2026-12-16 06:37:19', '2026-12-16 06:37:19'),
(45, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"0\"}}', '2026-12-16 07:17:52', '2026-12-16 07:17:52'),
(46, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"1\"}}', '2026-12-16 07:18:26', '2026-12-16 07:18:26'),
(47, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"1\"}}', '2026-12-16 07:18:27', '2026-12-16 07:18:27'),
(48, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"0\"}}', '2026-12-16 07:18:45', '2026-12-16 07:18:45'),
(49, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"0\"}}', '2026-12-16 07:21:30', '2026-12-16 07:21:30'),
(50, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_rent_enabled\":\"0\"}}', '2026-12-16 07:30:56', '2026-12-16 07:30:56'),
(51, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_rent_enabled\":\"1\"}}', '2026-12-16 07:35:03', '2026-12-16 07:35:03'),
(52, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"1\"}}', '2026-12-16 07:35:18', '2026-12-16 07:35:18'),
(53, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"1\"}}', '2026-12-16 07:36:27', '2026-12-16 07:36:27'),
(54, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-16 07:59:34', '2026-12-16 07:59:34'),
(55, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"promo_enabled\":\"0\"}}', '2026-12-16 07:59:34', '2026-12-16 07:59:34'),
(56, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"wallet_enabled\":\"0\"}}', '2026-12-16 07:59:36', '2026-12-16 07:59:36'),
(57, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 02:08:10', '2026-12-17 02:08:10'),
(58, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 02:08:14', '2026-12-17 02:08:14'),
(59, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 02:09:17', '2026-12-17 02:09:17'),
(60, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 02:09:18', '2026-12-17 02:09:18'),
(61, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 02:22:16', '2026-12-17 02:22:16'),
(62, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 02:22:17', '2026-12-17 02:22:17'),
(63, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 02:22:20', '2026-12-17 02:22:20'),
(64, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 02:22:20', '2026-12-17 02:22:20'),
(65, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 02:22:21', '2026-12-17 02:22:21'),
(66, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 02:23:09', '2026-12-17 02:23:09'),
(67, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 03:24:50', '2026-12-17 03:24:50'),
(68, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 03:24:50', '2026-12-17 03:24:50'),
(69, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 03:24:51', '2026-12-17 03:24:51'),
(70, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 03:24:52', '2026-12-17 03:24:52'),
(71, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"1\"}}', '2026-12-17 03:24:53', '2026-12-17 03:24:53'),
(72, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"referral_enabled\":\"0\"}}', '2026-12-17 03:24:54', '2026-12-17 03:24:54'),
(73, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-18 01:08:48', '2026-12-18 01:08:48'),
(74, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-18 01:14:48', '2026-12-18 01:14:48'),
(75, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-18 01:16:01', '2026-12-18 01:16:01'),
(76, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"mail\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#E9781C\",\"secondary_color\":\"#101828\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(77, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"broker_module_enabled\":\"0\"}}', '2026-12-21 04:47:38', '2026-12-21 04:47:38'),
(78, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"0\"}}', '2026-12-21 04:47:40', '2026-12-21 04:47:40'),
(79, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"0\"}}', '2026-12-21 04:47:41', '2026-12-21 04:47:41'),
(80, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"owner_module_enabled\":\"0\"}}', '2026-12-21 04:48:48', '2026-12-21 04:48:48'),
(81, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_sell_enabled\":\"1\"}}', '2026-12-21 04:48:49', '2026-12-21 04:48:49'),
(82, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"module_colonies_enabled\":\"1\"}}', '2026-12-21 04:48:51', '2026-12-21 04:48:51'),
(83, 1, 'post:admin.maintenance.update', 'Post action on maintenance update', 'admin.maintenance.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"colony_owner_module_enabled\":\"0\"}}', '2026-12-21 05:03:31', '2026-12-21 05:03:31'),
(84, 1, 'put:admin.rooms.update', 'Put action on rooms update', 'admin.rooms.update', 'PUT', 'App\\Models\\Room', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"owner_id\":\"1\",\"purpose\":\"rent\",\"title\":\"Safe & Clean Boys PG Room in Shahpura\",\"property_type_id\":\"2\",\"property_category_id\":\"4\",\"description\":\"Modern boys PG \\/ co-living room in Shahpura Sector A, Bhopal. Includes bed with mattress, study table, wardrobe, high-speed WiFi, RO drinking water, and daily housekeeping. Great option for students and IT professionals.\",\"city\":\"Bhopal\",\"state\":\"Madhya Pradesh\",\"country\":\"India\",\"address\":\"Sector A, Shahpura, Near Shahpura Lake, Bhopal\",\"latitude\":\"23.1999000\",\"longitude\":\"77.4239000\",\"landmarks\":[\"Shahpura Lake - 600m\",\"Bansal Hospital - 1.4km\",\"E-7 Arera Market - 1km\"],\"area_sqft\":\"180.00\",\"carpet_area\":null,\"super_builtup_area\":null,\"furnishing_type\":\"1\",\"bathrooms\":\"1\",\"balconies\":\"1\",\"facing\":null}}', '2026-12-21 05:49:31', '2026-12-21 05:49:31'),
(85, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#F5F2EA\",\"secondary_color\":\"#26332F\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:05:05', '2026-12-24 01:05:05'),
(86, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#26332F\",\"secondary_color\":\"#F5F2EA\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:07:00', '2026-12-24 01:07:00'),
(87, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#183B32\",\"secondary_color\":\"#B99A62\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:07:57', '2026-12-24 01:07:57'),
(88, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"172B4D\",\"secondary_color\":\"#C5A46D\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:10:06', '2026-12-24 01:10:06'),
(89, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#642C3B\",\"secondary_color\":\"#C7A879\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:11:38', '2026-12-24 01:11:38'),
(90, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#642C3B\",\"secondary_color\":\"#C7A879\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:13:54', '2026-12-24 01:13:54');
INSERT INTO `admin_activity_logs` (`id`, `actor_id`, `action`, `description`, `route_name`, `method`, `subject_type`, `subject_id`, `ip_address`, `user_agent`, `metadata`, `created_at`, `updated_at`) VALUES
(91, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#642C3B\",\"secondary_color\":\"#BB7049\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:14:37', '2026-12-24 01:14:37'),
(92, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"RoomRental\",\"primary_color\":\"#164B50\",\"secondary_color\":\"#BB7049\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null,\"linkedin_url\":null}}', '2026-12-24 01:14:52', '2026-12-24 01:14:52'),
(93, 1, 'post:admin.settings.update', 'Post action on settings update', 'admin.settings.update', 'POST', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"input\":{\"_active_tab\":\"appearance\",\"listing_fee\":\"199\",\"featured_fee\":\"99\",\"unlock_fee\":\"49\",\"broker_per_listing_charge\":\"199\",\"broker_featured_charge\":\"99\",\"broker_lead_charge\":\"49\",\"broker_free_listing_limit\":\"0\",\"website_name\":\"ApnaNest\",\"primary_color\":\"#14181F\",\"secondary_color\":\"#C8A45D\",\"theme_bg_primary\":\"#FAF9F6\",\"admin_access_key\":\"[REDACTED]\",\"contact_phone\":null,\"contact_email\":null,\"company_address\":null,\"business_hours\":null,\"facebook_url\":null,\"twitter_url\":null,\"instagram_url\":null}}', '2026-12-24 04:52:27', '2026-12-24 04:52:27');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_histories`
--

CREATE TABLE `admin_login_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'success',
  `failure_reason` varchar(255) DEFAULT NULL,
  `logout_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_login_histories`
--

INSERT INTO `admin_login_histories` (`id`, `user_id`, `email`, `ip_address`, `user_agent`, `status`, `failure_reason`, `logout_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'failed', 'Account not found', NULL, '2026-12-07 04:11:45', '2026-12-07 04:11:45'),
(2, NULL, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'failed', 'Account not found', NULL, '2026-12-07 04:12:08', '2026-12-07 04:12:08'),
(3, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-07 04:14:33', '2026-12-07 04:14:33'),
(4, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'failed', 'Invalid password', NULL, '2026-12-16 03:33:08', '2026-12-16 03:33:08'),
(5, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'failed', 'Invalid password', NULL, '2026-12-16 03:33:14', '2026-12-16 03:33:14'),
(6, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-16 03:33:21', '2026-12-16 03:33:21'),
(7, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-17 01:15:45', '2026-12-17 01:15:45'),
(8, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-18 00:06:04', '2026-12-18 00:06:04'),
(9, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'failed', 'Invalid password', NULL, '2026-12-18 05:22:32', '2026-12-18 05:22:32'),
(10, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-18 05:22:36', '2026-12-18 05:22:36'),
(11, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-18 23:45:03', '2026-12-18 23:45:03'),
(12, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-21 04:36:48', '2026-12-21 04:36:48'),
(13, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-21 23:20:50', '2026-12-21 23:20:50'),
(14, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-23 04:22:28', '2026-12-23 04:22:28'),
(15, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'failed', 'Invalid password', NULL, '2026-12-23 23:58:51', '2026-12-23 23:58:51'),
(16, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-23 23:59:06', '2026-12-23 23:59:06'),
(17, 1, 'rohitgannote9009@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'success', NULL, NULL, '2026-12-24 04:43:16', '2026-12-24 04:43:16');

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fa-bell',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `type`, `title`, `message`, `link`, `icon`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 'new_user_registration', 'New Colony_owner Registered: rohit', 'New user \'rohit\' (gannoterohit@gmail.com) registered as Colony_owner on ApnaNest.', 'http://localhost/rent/admin/members', 'fa-user-plus', 0, NULL, '2026-12-19 03:50:52', '2026-12-19 03:50:52');

-- --------------------------------------------------------

--
-- Table structure for table `admin_roles`
--

CREATE TABLE `admin_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`permissions`)),
  `is_system` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_roles`
--

INSERT INTO `admin_roles` (`id`, `name`, `slug`, `description`, `permissions`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super_admin', 'Full administrative access across entire platform and settings', '[\"*\"]', 1, '2026-12-07 04:10:45', '2026-12-07 04:10:45');

-- --------------------------------------------------------

--
-- Table structure for table `admin_settings_histories`
--

CREATE TABLE `admin_settings_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `old_value` longtext DEFAULT NULL,
  `new_value` longtext DEFAULT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_settings_histories`
--

INSERT INTO `admin_settings_histories` (`id`, `setting_key`, `old_value`, `new_value`, `changed_by`, `ip_address`, `user_agent`, `reason`, `created_at`, `updated_at`) VALUES
(1, 'wallet_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 04:45:02', '2026-12-07 04:45:02'),
(2, 'wallet_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 04:45:03', '2026-12-07 04:45:03'),
(3, 'wallet_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 04:45:03', '2026-12-07 04:45:03'),
(4, 'wallet_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 04:45:04', '2026-12-07 04:45:04'),
(5, 'module_rent_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(6, 'listing_fee', '', '199', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(7, 'featured_fee', '', '99', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(8, 'unlock_fee', '', '49', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(9, 'listing_fee_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(10, 'unlock_fee_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(11, 'module_sell_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(12, 'module_colonies_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(13, 'auto_approve_listings', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(14, 'dual_approval_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(15, 'website_name', '', 'RoomRental', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(16, 'primary_color', '', '#e9781c', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(17, 'secondary_color', '', '#10B981', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(18, 'secondary_color', '#10B981', '#484847', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:38:43', '2026-12-07 05:38:43'),
(19, 'secondary_color', '#484847', '#030303', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:50:01', '2026-12-07 05:50:01'),
(20, 'secondary_color', '#030303', '#0f172a', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:56:46', '2026-12-07 05:56:46'),
(21, 'secondary_color', '#0f172a', '#252525', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-07 05:57:42', '2026-12-07 05:57:42'),
(22, 'primary_color', '#e9781c', '#E9781C', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 03:34:03', '2026-12-16 03:34:03'),
(23, 'secondary_color', '#252525', '#101828', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 03:34:03', '2026-12-16 03:34:03'),
(24, 'default_hero_image', '', 'banners/E1Sum9cnfZtVlEa3KA1OmcC3pnKwpEUagmUBsTDD.png', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 03:38:40', '2026-12-16 03:38:40'),
(25, 'maintenance_title', '', 'Website is currently under maintenance', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(26, 'maintenance_message', '', 'We are improving your experience and will be back soon.', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(27, 'maintenance_mode', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(28, 'registration_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(29, 'login_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(30, 'guest_access_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(31, 'new_listings_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(32, 'property_listing_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(33, 'property_enquiry_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(34, 'contact_unlock_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(35, 'subscription_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(36, 'payments_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(37, 'owner_panel_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(38, 'owner_module_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(39, 'user_panel_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(40, 'mobile_api_enabled', '', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(41, 'owner_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 04:17:08', '2026-12-16 04:17:08'),
(42, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 04:39:52', '2026-12-16 04:39:52'),
(43, 'wallet_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 04:39:52', '2026-12-16 04:39:52'),
(44, 'promo_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-16 04:39:54', '2026-12-16 04:39:54'),
(45, 'module_rent_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:15:03', '2026-12-16 05:15:03'),
(46, 'module_rent_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:15:41', '2026-12-16 05:15:41'),
(47, 'owner_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(48, 'module_sell_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(49, 'module_colonies_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(50, 'auto_approve_listings', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(51, 'dual_approval_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(52, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(53, 'wallet_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(54, 'promo_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:20:53', '2026-12-16 05:20:53'),
(55, 'maintenance_mode', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:32:50', '2026-12-16 05:32:50'),
(56, 'maintenance_mode', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:33:10', '2026-12-16 05:33:10'),
(57, 'broker_module_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:39', '2026-12-16 05:38:39'),
(58, 'broker_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:40', '2026-12-16 05:38:40'),
(59, 'broker_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:41', '2026-12-16 05:38:41'),
(60, 'maintenance_mode', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:44', '2026-12-16 05:38:44'),
(61, 'maintenance_mode', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:45', '2026-12-16 05:38:45'),
(62, 'broker_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:48', '2026-12-16 05:38:48'),
(63, 'broker_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:49', '2026-12-16 05:38:49'),
(64, 'broker_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:50', '2026-12-16 05:38:50'),
(65, 'broker_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:51', '2026-12-16 05:38:51'),
(66, 'new_listings_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:55', '2026-12-16 05:38:55'),
(67, 'new_listings_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 05:38:56', '2026-12-16 05:38:56'),
(68, 'broker_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:14:20', '2026-12-16 06:14:20'),
(69, 'owner_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:23:18', '2026-12-16 06:23:18'),
(70, 'broker_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:23:32', '2026-12-16 06:23:32'),
(71, 'owner_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:31:53', '2026-12-16 06:31:53'),
(72, 'broker_module_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:31:54', '2026-12-16 06:31:54'),
(73, 'module_colonies_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 06:37:19', '2026-12-16 06:37:19'),
(74, 'module_sell_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:17:52', '2026-12-16 07:17:52'),
(75, 'module_sell_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:18:26', '2026-12-16 07:18:26'),
(76, 'module_colonies_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:18:27', '2026-12-16 07:18:27'),
(77, 'module_colonies_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:18:45', '2026-12-16 07:18:45'),
(78, 'module_sell_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:21:30', '2026-12-16 07:21:30'),
(79, 'module_rent_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:30:56', '2026-12-16 07:30:56'),
(80, 'module_rent_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:35:03', '2026-12-16 07:35:03'),
(81, 'module_sell_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:35:18', '2026-12-16 07:35:18'),
(82, 'module_colonies_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:36:27', '2026-12-16 07:36:27'),
(83, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:59:34', '2026-12-16 07:59:34'),
(84, 'promo_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:59:34', '2026-12-16 07:59:34'),
(85, 'wallet_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-16 07:59:36', '2026-12-16 07:59:36'),
(86, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:08:10', '2026-12-17 02:08:10'),
(87, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:08:14', '2026-12-17 02:08:14'),
(88, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:09:17', '2026-12-17 02:09:17'),
(89, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:09:18', '2026-12-17 02:09:18'),
(90, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:22:16', '2026-12-17 02:22:16'),
(91, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:22:17', '2026-12-17 02:22:17'),
(92, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:22:20', '2026-12-17 02:22:20'),
(93, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:22:20', '2026-12-17 02:22:20'),
(94, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:22:21', '2026-12-17 02:22:21'),
(95, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 02:23:09', '2026-12-17 02:23:09'),
(96, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:50', '2026-12-17 03:24:50'),
(97, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:50', '2026-12-17 03:24:50'),
(98, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:51', '2026-12-17 03:24:51'),
(99, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:52', '2026-12-17 03:24:52'),
(100, 'referral_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:53', '2026-12-17 03:24:53'),
(101, 'referral_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-17 03:24:54', '2026-12-17 03:24:54'),
(102, 'registration_image', '', 'uploads/hztKZaTwG7lW98IjfH4MnJpFoyyzfAnn4VHMXRG7.png', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-18 01:08:48', '2026-12-18 01:08:48'),
(103, 'registration_image', 'uploads/hztKZaTwG7lW98IjfH4MnJpFoyyzfAnn4VHMXRG7.png', 'uploads/SzoTJQycqpasNURTULVtyOoexxKRPsBwtQg9I078.png', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-18 01:14:48', '2026-12-18 01:14:48'),
(104, 'auth_modal_image', '', 'uploads/iCSSeQzEI9cp1hesZdhBUs7SLyMwqRtX4mlfi60t.png', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-18 01:16:01', '2026-12-18 01:16:01'),
(105, 'mail_host', '', 'smtp.gmail.com', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(106, 'mail_port', '', '587', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(107, 'mail_username', '', 'gannoterohit@gmail.com', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(108, 'mail_password', '[CONFIDENTIAL]', '[CONFIDENTIAL]', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(109, 'broker_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:47:38', '2026-12-21 04:47:38'),
(110, 'module_colonies_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:47:40', '2026-12-21 04:47:40'),
(111, 'module_sell_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:47:41', '2026-12-21 04:47:41'),
(112, 'owner_module_enabled', '1', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:48:48', '2026-12-21 04:48:48'),
(113, 'module_sell_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:48:49', '2026-12-21 04:48:49'),
(114, 'module_colonies_enabled', '0', '1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 04:48:51', '2026-12-21 04:48:51'),
(115, 'colony_owner_module_enabled', '', '0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated from Admin Panel', '2026-12-21 05:03:31', '2026-12-21 05:03:31'),
(116, 'module_colonies_enabled', '1', '0', NULL, '127.0.0.1', 'Symfony', 'Disable Colonies module for rent-only launch', '2026-12-21 05:31:24', '2026-12-21 05:31:24'),
(117, 'module_sell_enabled', '1', '0', NULL, '127.0.0.1', 'Symfony', 'Disable Sell module for rent-only launch', '2026-12-21 05:31:24', '2026-12-21 05:31:24'),
(118, 'primary_color', '#E9781C', '#F5F2EA', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:05:05', '2026-12-24 01:05:05'),
(119, 'secondary_color', '#101828', '#26332F', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:05:05', '2026-12-24 01:05:05'),
(120, 'primary_color', '#F5F2EA', '#26332F', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:07:00', '2026-12-24 01:07:00'),
(121, 'secondary_color', '#26332F', '#F5F2EA', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:07:00', '2026-12-24 01:07:00'),
(122, 'primary_color', '#26332F', '#183B32', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:07:57', '2026-12-24 01:07:57'),
(123, 'secondary_color', '#F5F2EA', '#B99A62', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:07:57', '2026-12-24 01:07:57'),
(124, 'primary_color', '#183B32', '#642C3B', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:11:38', '2026-12-24 01:11:38'),
(125, 'secondary_color', '#B99A62', '#C7A879', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:11:38', '2026-12-24 01:11:38'),
(126, 'default_hero_image', 'banners/E1Sum9cnfZtVlEa3KA1OmcC3pnKwpEUagmUBsTDD.png', 'default_hero/default_hero_fTjHzL09g0NiyBG2o9v8g3fisLw8rIeLIXRdJHme.webp', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:13:54', '2026-12-24 01:13:54'),
(127, 'secondary_color', '#C7A879', '#BB7049', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:14:37', '2026-12-24 01:14:37'),
(128, 'primary_color', '#642C3B', '#164B50', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 01:14:52', '2026-12-24 01:14:52'),
(129, 'primary_color', '#164B50', '#172B4D', NULL, '127.0.0.1', 'Symfony', 'Global brand color: Midnight Navy', '2026-12-24 01:19:53', '2026-12-24 01:19:53'),
(130, 'secondary_color', '#BB7049', '#C5A46D', NULL, '127.0.0.1', 'Symfony', 'Global accent color: Antique Gold', '2026-12-24 01:19:53', '2026-12-24 01:19:53'),
(131, 'primary_color', '#172B4D', '#14181F', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(132, 'secondary_color', '#C5A46D', '#C8A45D', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(133, 'theme_bg_primary', '', '#FAF9F6', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(134, 'theme_surface_secondary', '', '#FFFFFF', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(135, 'theme_dark_secondary', '', '#1E242D', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(136, 'theme_accent_hover', '', '#B5914B', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(137, 'theme_text_primary', '', '#14181F', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(138, 'theme_text_secondary', '', '#5A626E', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(139, 'theme_text_on_dark', '', '#FAF9F6', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(140, 'theme_border_subtle', '', '#E6E2D8', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(141, 'theme_status_verified_text', '', '#2F6F4E', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(142, 'theme_status_verified_bg', '', '#EBF5EF', NULL, '127.0.0.1', 'Symfony', 'Apply Default Luxury Gold palette', '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(143, 'default_hero_image', 'default_hero/default_hero_fTjHzL09g0NiyBG2o9v8g3fisLw8rIeLIXRdJHme.webp', 'default_hero/apnanest_luxury_hero_1920x600.webp', NULL, '127.0.0.1', 'Symfony', 'Set luxury 1920x600 default hero banner matching theme', '2026-12-24 01:55:59', '2026-12-24 01:55:59'),
(144, 'cookie_consent_enabled', '', '1', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(145, 'cookie_banner_heading', '', 'Your Privacy & Cookie Preferences', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(146, 'cookie_banner_description', '', 'We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(147, 'cookie_accept_text', '', 'Accept All', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(148, 'cookie_reject_text', '', 'Reject Non-Essential', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(149, 'cookie_customize_text', '', 'Customize Preferences', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(150, 'cookie_save_text', '', 'Save My Preferences', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(151, 'cookie_policy_url', '', '/cookie-policy', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(152, 'cookie_consent_days', '', '180', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(153, 'cookie_policy_version', '', '1.0', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(154, 'cookie_policy_updated_at', '', '2026-12-24', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(155, 'cookie_policy_intro', '', 'This Cookie Policy explains how RoomRental uses cookies and similar browser storage technologies when you visit our website, browse rental or sale listings, or interact with our services.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(156, 'faq_content', '', '[{\"question\":\"How do I schedule a property visit?\",\"answer\":\"Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.\"},{\"question\":\"Are utilities included in the monthly rent?\",\"answer\":\"Utility inclusion varies by property. Check the property description and amenities section or confirm during your visit.\"},{\"question\":\"Should I pay advance money before visiting?\",\"answer\":\"Never pay any token money, visit charges, or deposit before ph', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(157, 'home_hero_trust_items', '', '100% Verified Properties\nZero Hidden Fees\nDirect Owner Contact', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(158, 'home_budget_title', '', 'Shop by your monthly budget', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(159, 'home_budget_subtitle', '', 'Find properties in your ideal price tier', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(160, 'home_hiw_title', '', 'How it works in 3 simple steps', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(161, 'home_faq_title', '', 'Frequently asked questions', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(162, 'home_cta_title', '', 'Ready to find your next home', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(163, 'home_cta_subtitle', '', 'Discover curated living spaces on RoomRental with honest details, real photos, and direct enquiries.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(164, 'home_cta_primary_text', '', 'Explore Rentals', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(165, 'home_cta_secondary_text', '', 'Explore on Map', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(166, 'home_why_enabled', '', '1', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(167, 'home_why_title', '', 'Built for stress-free moving', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(168, 'home_why_subtitle', '', 'Transparent, direct, and verified renting without broker spam.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(169, 'faq_content', '[{\"question\":\"How do I schedule a property visit?\",\"answer\":\"Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.\"},{\"question\":\"Are utilities included in the monthly rent?\",\"answer\":\"Utility inclusion varies by property. Check the property description and amenities section or confirm during your visit.\"},{\"question\":\"Should I pay advance money before visiting?\",\"answer\":\"Never pay any token money, visit charges, or deposit before ph', '[{\"question\":\"How do I schedule a property visit?\",\"answer\":\"Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.\"},{\"question\":\"Are utilities included in the monthly rent?\",\"answer\":\"Utility inclusion varies by property. Check the property description and amenities section or confirm electricity and water terms during your visit.\"},{\"question\":\"Should I pay advance money before visiting?\",\"answer\":\"Never pay any token money, visit c', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(170, 'hiw_hero_eyebrow', '', 'Simple & Transparent Renting', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(171, 'hiw_hero_title', '', 'How RoomRental Works', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(172, 'hiw_hero_highlight', '', 'For Verified Rentals', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(173, 'hiw_hero_description', '', 'Discover verified rooms, PGs, and flats with clear pricing, real photos, and direct enquiries — zero brokerage hassle.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(174, 'hiw_primary_button_label', '', 'Browse Rentals', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(175, 'hiw_secondary_button_label', '', 'Explore on Map', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(176, 'hiw_seeker_eyebrow', '', 'For Tenants & Students', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(177, 'hiw_seeker_title', '', 'Find & Move Into Your Next Home in 3 Steps', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(178, 'hiw_seeker_description', '', 'Filter by city, locality, and monthly budget, inspect in person, and finalize directly with peace of mind.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(179, 'hiw_owner_eyebrow', '', 'For Property Owners', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(180, 'hiw_owner_title', '', 'List & Rent Out Your Property Smoothly', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(181, 'hiw_owner_description', '', 'Submit accurate property details and real photos to reach genuine tenants without spam calls.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(182, 'hiw_owner_button_label', '', 'Contact Team', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(183, 'hiw_safety_title', '', 'Your Safety Comes First', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(184, 'hiw_safety_description', '', 'Always inspect properties physically during daylight hours, pay only via traceable UPI/bank transfer after verification, and sign a clear written rental agreement.', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(185, 'hiw_safety_button_label', '', 'Read Safety Tips', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(186, 'auth_modal_image', 'uploads/iCSSeQzEI9cp1hesZdhBUs7SLyMwqRtX4mlfi60t.png', 'settings/apnanest_login_900x1100.jpg', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:45:15', '2026-12-24 04:45:15'),
(187, 'website_name', 'RoomRental', 'ApnaNest', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'Updated business settings', '2026-12-24 04:52:27', '2026-12-24 04:52:27'),
(188, 'registration_image', 'uploads/SzoTJQycqpasNURTULVtyOoexxKRPsBwtQg9I078.png', 'settings/apnanest_register_900x1100.jpg', NULL, '127.0.0.1', 'Symfony', 'Updated from Admin Panel', '2026-12-24 04:52:31', '2026-12-24 04:52:31');

-- --------------------------------------------------------

--
-- Table structure for table `admin_tasks`
--

CREATE TABLE `admin_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `task_type` varchar(255) NOT NULL DEFAULT 'general',
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `due_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `analytics_events`
--

CREATE TABLE `analytics_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_name` varchar(60) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(120) DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT 'INR',
  `url` varchar(1000) DEFAULT NULL,
  `referrer` varchar(1000) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `analytics_events`
--

INSERT INTO `analytics_events` (`id`, `event_name`, `user_id`, `session_id`, `room_id`, `payment_id`, `city`, `amount`, `currency`, `url`, `referrer`, `ip_address`, `user_agent`, `payload`, `created_at`, `updated_at`) VALUES
(1, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:37:40', '2026-12-07 03:37:40'),
(2, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7291395&lng=75.89558&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-07 03:37:44', '2026-12-07 03:37:44'),
(3, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=sell', 'http://localhost/rent/?lat=22.7291395&lng=75.89558&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:38:44', '2026-12-07 03:38:44'),
(4, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/rooms?purpose=sell', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:38:46', '2026-12-07 03:38:46'),
(5, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:38:49', '2026-12-07 03:38:49'),
(6, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:38:53', '2026-12-07 03:38:53'),
(7, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:22', '2026-12-07 03:39:22'),
(8, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=sell', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:31', '2026-12-07 03:39:31'),
(9, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/rooms?purpose=sell', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:32', '2026-12-07 03:39:32'),
(10, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:33', '2026-12-07 03:39:33'),
(11, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:36', '2026-12-07 03:39:36'),
(12, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:37', '2026-12-07 03:39:37'),
(13, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:39', '2026-12-07 03:39:39'),
(14, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:41', '2026-12-07 03:39:41'),
(15, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:48', '2026-12-07 03:39:48'),
(16, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:50', '2026-12-07 03:39:50'),
(17, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:39:51', '2026-12-07 03:39:51'),
(18, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:25', '2026-12-07 03:42:25'),
(19, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:30', '2026-12-07 03:42:30'),
(20, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies?project_type=plotted_development', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:37', '2026-12-07 03:42:37'),
(21, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies?project_type=built_houses', 'http://localhost/rent/colonies?project_type=plotted_development', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:37', '2026-12-07 03:42:37'),
(22, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies?project_type=multistorey_apartments', 'http://localhost/rent/colonies?project_type=built_houses', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:38', '2026-12-07 03:42:38'),
(23, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies?project_type=mixed_township', 'http://localhost/rent/colonies?project_type=multistorey_apartments', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:39', '2026-12-07 03:42:39'),
(24, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies?project_type=mixed_township', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:42:47', '2026-12-07 03:42:47'),
(25, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies?project_type=mixed_township', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:00', '2026-12-07 03:48:00'),
(26, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:29', '2026-12-07 03:48:29'),
(27, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:31', '2026-12-07 03:48:31'),
(28, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:34', '2026-12-07 03:48:34'),
(29, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:35', '2026-12-07 03:48:35'),
(30, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/map-search', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:39', '2026-12-07 03:48:39'),
(31, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:47', '2026-12-07 03:48:47'),
(32, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:48:48', '2026-12-07 03:48:48'),
(33, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 03:51:26', '2026-12-07 03:51:26'),
(34, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:01:08', '2026-12-07 04:01:08'),
(35, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:01:12', '2026-12-07 04:01:12'),
(36, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:01:15', '2026-12-07 04:01:15'),
(37, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:01:17', '2026-12-07 04:01:17'),
(38, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:29', '2026-12-07 04:05:29'),
(39, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:40', '2026-12-07 04:05:40'),
(40, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:44', '2026-12-07 04:05:44'),
(41, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:47', '2026-12-07 04:05:47'),
(42, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:55', '2026-12-07 04:05:55'),
(43, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:05:58', '2026-12-07 04:05:58'),
(44, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 04:06:11', '2026-12-07 04:06:11'),
(45, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:00:01', '2026-12-07 05:00:01'),
(46, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:00:02', '2026-12-07 05:00:02'),
(47, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:00:31', '2026-12-07 05:00:31'),
(48, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:00:34', '2026-12-07 05:00:34'),
(49, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:03:38', '2026-12-07 05:03:38'),
(50, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:04:32', '2026-12-07 05:04:32'),
(51, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:04:34', '2026-12-07 05:04:34'),
(52, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:07:21', '2026-12-07 05:07:21'),
(53, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:07:25', '2026-12-07 05:07:25'),
(54, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:10:47', '2026-12-07 05:10:47'),
(55, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:11:15', '2026-12-07 05:11:15'),
(56, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:14:49', '2026-12-07 05:14:49'),
(57, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:16:08', '2026-12-07 05:16:08'),
(58, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:01', '2026-12-07 05:27:01'),
(59, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:09', '2026-12-07 05:27:09'),
(60, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:10', '2026-12-07 05:27:10'),
(61, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:12', '2026-12-07 05:27:12'),
(62, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:17', '2026-12-07 05:27:17'),
(63, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:18', '2026-12-07 05:27:18'),
(64, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/rooms?city=Indore', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-07 05:27:29', '2026-12-07 05:27:29'),
(65, 'Search', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/rooms?city=Indore', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"search_string\":\"Indore\",\"city\":\"Indore\",\"content_type\":\"room\"}', '2026-12-07 05:27:29', '2026-12-07 05:27:29'),
(66, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms?city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:32', '2026-12-07 05:27:32'),
(67, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/rooms?lat=22.729002075646346&lng=75.895691862113&city=Indore', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-07 05:27:47', '2026-12-07 05:27:47'),
(68, 'Search', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/rooms?lat=22.729002075646346&lng=75.895691862113&city=Indore', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"search_string\":\"Indore\",\"city\":\"Indore\",\"content_type\":\"room\"}', '2026-12-07 05:27:47', '2026-12-07 05:27:47'),
(69, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/rooms?lat=22.729002075646346&lng=75.895691862113&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:54', '2026-12-07 05:27:54'),
(70, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:54', '2026-12-07 05:27:54'),
(71, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:27:55', '2026-12-07 05:27:55'),
(72, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/map-search', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:28:00', '2026-12-07 05:28:00'),
(73, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:29:04', '2026-12-07 05:29:04'),
(74, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:30:43', '2026-12-07 05:30:43'),
(75, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:31:03', '2026-12-07 05:31:03'),
(76, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:37:03', '2026-12-07 05:37:03'),
(77, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:37:08', '2026-12-07 05:37:08'),
(78, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/agencies', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:37:12', '2026-12-07 05:37:12'),
(79, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:37:20', '2026-12-07 05:37:20'),
(80, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:37:57', '2026-12-07 05:37:57'),
(81, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:38:03', '2026-12-07 05:38:03'),
(82, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:38:49', '2026-12-07 05:38:49'),
(83, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:38:58', '2026-12-07 05:38:58'),
(84, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:39:23', '2026-12-07 05:39:23'),
(85, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:39:25', '2026-12-07 05:39:25'),
(86, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:40:12', '2026-12-07 05:40:12'),
(87, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 05:40:19', '2026-12-07 05:40:19'),
(88, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:40:58', '2026-12-07 05:40:58'),
(89, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:43:35', '2026-12-07 05:43:35'),
(90, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:43:38', '2026-12-07 05:43:38'),
(91, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:46:37', '2026-12-07 05:46:37'),
(92, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:47:06', '2026-12-07 05:47:06'),
(93, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:47:08', '2026-12-07 05:47:08'),
(94, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:47:11', '2026-12-07 05:47:11'),
(95, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:47:17', '2026-12-07 05:47:17'),
(96, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:50:07', '2026-12-07 05:50:07'),
(97, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:50:22', '2026-12-07 05:50:22'),
(98, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:50:45', '2026-12-07 05:50:45'),
(99, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:51:12', '2026-12-07 05:51:12'),
(100, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:51:22', '2026-12-07 05:51:22'),
(101, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:51:50', '2026-12-07 05:51:50'),
(102, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:53:56', '2026-12-07 05:53:56'),
(103, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:54:03', '2026-12-07 05:54:03'),
(104, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:54:13', '2026-12-07 05:54:13'),
(105, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:58:10', '2026-12-07 05:58:10'),
(106, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:58:15', '2026-12-07 05:58:15'),
(107, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 05:58:22', '2026-12-07 05:58:22'),
(108, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:58:31', '2026-12-07 05:58:31'),
(109, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 05:58:37', '2026-12-07 05:58:37'),
(110, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:00:34', '2026-12-07 06:00:34'),
(111, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:18:39', '2026-12-07 06:18:39'),
(112, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:20:28', '2026-12-07 06:20:28'),
(113, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:20:41', '2026-12-07 06:20:41'),
(114, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:20:53', '2026-12-07 06:20:53'),
(115, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:22:24', '2026-12-07 06:22:24'),
(116, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:22:28', '2026-12-07 06:22:28'),
(117, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', '{\"city\":null}', '2026-12-07 06:22:44', '2026-12-07 06:22:44'),
(118, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:23:50', '2026-12-07 06:23:50'),
(119, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:23:53', '2026-12-07 06:23:53'),
(120, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:24:25', '2026-12-07 06:24:25'),
(121, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:24:36', '2026-12-07 06:24:36'),
(122, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:24:57', '2026-12-07 06:24:57'),
(123, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:25:46', '2026-12-07 06:25:46'),
(124, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:37:37', '2026-12-07 06:37:37'),
(125, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 06:38:07', '2026-12-07 06:38:07'),
(126, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:13:18', '2026-12-07 07:13:18'),
(127, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:13:45', '2026-12-07 07:13:45'),
(128, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:13:46', '2026-12-07 07:13:46'),
(129, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:13:47', '2026-12-07 07:13:47'),
(130, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:13:48', '2026-12-07 07:13:48'),
(131, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:15:37', '2026-12-07 07:15:37'),
(132, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:15:40', '2026-12-07 07:15:40'),
(133, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:15:43', '2026-12-07 07:15:43'),
(134, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/rooms', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-07 07:15:46', '2026-12-07 07:15:46'),
(135, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 07:16:26', '2026-12-07 07:16:26'),
(136, 'PageView', NULL, 'cjaUTLC41dGQMoNkI4nLeMpVXQn68WwFNSJqoLeG', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.58 Mobile Safari/537.36', '{\"city\":null}', '2026-12-07 07:17:21', '2026-12-07 07:17:21'),
(137, 'PageView', NULL, '9N0Tk9wksTfGgsbp6cutUeqgm5vaEyjh4PWJmIrI', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 03:18:33', '2026-12-16 03:18:33'),
(138, 'PageView', NULL, '9N0Tk9wksTfGgsbp6cutUeqgm5vaEyjh4PWJmIrI', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 03:18:33', '2026-12-16 03:18:33');
INSERT INTO `analytics_events` (`id`, `event_name`, `user_id`, `session_id`, `room_id`, `payment_id`, `city`, `amount`, `currency`, `url`, `referrer`, `ip_address`, `user_agent`, `payload`, `created_at`, `updated_at`) VALUES
(139, 'PageView', NULL, '9N0Tk9wksTfGgsbp6cutUeqgm5vaEyjh4PWJmIrI', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 03:18:55', '2026-12-16 03:18:55'),
(140, 'PageView', NULL, '9N0Tk9wksTfGgsbp6cutUeqgm5vaEyjh4PWJmIrI', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=rent', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 03:19:02', '2026-12-16 03:19:02'),
(141, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 03:58:36', '2026-12-16 03:58:36'),
(142, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 03:58:43', '2026-12-16 03:58:43'),
(143, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 03:59:34', '2026-12-16 03:59:34'),
(144, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 03:59:55', '2026-12-16 03:59:55'),
(145, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:00:28', '2026-12-16 04:00:28'),
(146, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:04:32', '2026-12-16 04:04:32'),
(147, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:05:11', '2026-12-16 04:05:11'),
(148, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 04:06:03', '2026-12-16 04:06:03'),
(149, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:06:07', '2026-12-16 04:06:07'),
(150, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 04:06:08', '2026-12-16 04:06:08'),
(151, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:06:11', '2026-12-16 04:06:11'),
(152, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:06:53', '2026-12-16 04:06:53'),
(153, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:13:44', '2026-12-16 04:13:44'),
(154, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:13:48', '2026-12-16 04:13:48'),
(155, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:17:34', '2026-12-16 04:17:34'),
(156, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:17:35', '2026-12-16 04:17:35'),
(157, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:17:37', '2026-12-16 04:17:37'),
(158, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:17:41', '2026-12-16 04:17:41'),
(159, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:18:16', '2026-12-16 04:18:16'),
(160, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:18:21', '2026-12-16 04:18:21'),
(161, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 04:21:23', '2026-12-16 04:21:23'),
(162, 'PageView', NULL, 'ClPEYUjhxEc2WU2xi4YeHaNbFGUWM9L1mgAbUOji', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-16 04:21:29', '2026-12-16 04:21:29'),
(163, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:29:59', '2026-12-16 04:29:59'),
(164, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:30:00', '2026-12-16 04:30:00'),
(165, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:36:09', '2026-12-16 04:36:09'),
(166, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:38:47', '2026-12-16 04:38:47'),
(167, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 04:40:36', '2026-12-16 04:40:36'),
(168, 'PageView', NULL, '04C9GZ1tTYi4EHPwqV6y6Fsb9FnrjmuYUZC2Aw53', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login#broker', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 04:50:15', '2026-12-16 04:50:15'),
(169, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:14:24', '2026-12-16 05:14:24'),
(170, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:14:53', '2026-12-16 05:14:53'),
(171, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:10', '2026-12-16 05:15:10'),
(172, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:14', '2026-12-16 05:15:14'),
(173, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:15', '2026-12-16 05:15:15'),
(174, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:16', '2026-12-16 05:15:16'),
(175, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:26', '2026-12-16 05:15:26'),
(176, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:44', '2026-12-16 05:15:44'),
(177, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=rent', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:15:50', '2026-12-16 05:15:50'),
(178, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:32:20', '2026-12-16 05:32:20'),
(179, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:32:25', '2026-12-16 05:32:25'),
(180, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:32:28', '2026-12-16 05:32:28'),
(181, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:32:30', '2026-12-16 05:32:30'),
(182, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:32:35', '2026-12-16 05:32:35'),
(183, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:33:16', '2026-12-16 05:33:16'),
(184, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:39:07', '2026-12-16 05:39:07'),
(185, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:39:16', '2026-12-16 05:39:16'),
(186, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:45:48', '2026-12-16 05:45:48'),
(187, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:51:15', '2026-12-16 05:51:15'),
(188, 'PageView', NULL, 'Bvfe6NPVz5Xdy8KEOySaJ33A085JFLa6Q4hhahw0', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-16 05:56:40', '2026-12-16 05:56:40'),
(189, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 05:58:30', '2026-12-16 05:58:30'),
(190, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:23:28', '2026-12-16 06:23:28'),
(191, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:23:33', '2026-12-16 06:23:33'),
(192, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:23:58', '2026-12-16 06:23:58'),
(193, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:31:38', '2026-12-16 06:31:38'),
(194, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:31:43', '2026-12-16 06:31:43'),
(195, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 06:31:46', '2026-12-16 06:31:46'),
(196, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:22:19', '2026-12-16 07:22:19'),
(197, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:22:24', '2026-12-16 07:22:24'),
(198, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:30:51', '2026-12-16 07:30:51'),
(199, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:30:58', '2026-12-16 07:30:58'),
(200, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:33:51', '2026-12-16 07:33:51'),
(201, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:33:58', '2026-12-16 07:33:58'),
(202, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:34:09', '2026-12-16 07:34:09'),
(203, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=owner', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:34:35', '2026-12-16 07:34:35'),
(204, 'PageView', NULL, 'wTC4J3XauWc0U6msXfpNTJZpTzREHy6hN7VQIJjK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-16 07:35:25', '2026-12-16 07:35:25'),
(205, 'PageView', NULL, 'Sz9NyFB9HYKePDS7Z91GZnxvghBQalvy76DOG9Ge', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 04:17:58', '2026-12-17 04:17:58'),
(206, 'PageView', NULL, 'Sz9NyFB9HYKePDS7Z91GZnxvghBQalvy76DOG9Ge', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 04:23:47', '2026-12-17 04:23:47'),
(207, 'PageView', NULL, 'Sz9NyFB9HYKePDS7Z91GZnxvghBQalvy76DOG9Ge', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 04:23:47', '2026-12-17 04:23:47'),
(208, 'PageView', NULL, 'Sz9NyFB9HYKePDS7Z91GZnxvghBQalvy76DOG9Ge', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 04:27:24', '2026-12-17 04:27:24'),
(209, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:32:24', '2026-12-17 04:32:24'),
(210, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:32:27', '2026-12-17 04:32:27'),
(211, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:35:57', '2026-12-17 04:35:57'),
(212, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/contact-us', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:03', '2026-12-17 04:36:03'),
(213, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/blog', 'http://localhost/rent/contact-us', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:07', '2026-12-17 04:36:07'),
(214, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/blog', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:08', '2026-12-17 04:36:08'),
(215, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:16', '2026-12-17 04:36:16'),
(216, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:19', '2026-12-17 04:36:19'),
(217, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/register?role=broker', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:24', '2026-12-17 04:36:24'),
(218, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:27', '2026-12-17 04:36:27'),
(219, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/agencies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:35', '2026-12-17 04:36:35'),
(220, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/agencies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:36:54', '2026-12-17 04:36:54'),
(221, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:37:00', '2026-12-17 04:37:00'),
(222, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:38:35', '2026-12-17 04:38:35'),
(223, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:40:25', '2026-12-17 04:40:25'),
(224, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/agencies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:40:42', '2026-12-17 04:40:42'),
(225, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-17 04:40:44', '2026-12-17 04:40:44'),
(226, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-17 04:42:33', '2026-12-17 04:42:33'),
(227, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:42:35', '2026-12-17 04:42:35'),
(228, 'PageView', NULL, 'lpuOjkDNq0xBw5xLRHzwj79iGB3DxxUqiwru7WmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/agencies', 'http://localhost/rent/colonies', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-17 04:42:41', '2026-12-17 04:42:41'),
(229, 'PageView', NULL, 'GJ0RBSnc5am8iGpCy5NcU3P6XOs8W469EO5ARwa7', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 06:30:27', '2026-12-17 06:30:27'),
(230, 'PageView', NULL, 'GJ0RBSnc5am8iGpCy5NcU3P6XOs8W469EO5ARwa7', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 06:30:40', '2026-12-17 06:30:40'),
(231, 'PageView', NULL, 'GJ0RBSnc5am8iGpCy5NcU3P6XOs8W469EO5ARwa7', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/colonies', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', '{\"city\":null}', '2026-12-17 06:40:22', '2026-12-17 06:40:22'),
(232, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 00:07:42', '2026-12-18 00:07:42'),
(233, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, 'Bhopal', NULL, 'INR', 'http://localhost/rent/?lat=23.2696&lng=77.3882&city=Bhopal', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Bhopal\"}', '2026-12-18 00:07:43', '2026-12-18 00:07:43'),
(234, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?lat=23.2696&lng=77.3882&city=Bhopal', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 00:07:44', '2026-12-18 00:07:44'),
(235, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 00:17:02', '2026-12-18 00:17:02'),
(236, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 00:38:07', '2026-12-18 00:38:07'),
(237, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 00:40:43', '2026-12-18 00:40:43'),
(238, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:11:43', '2026-12-18 01:11:43'),
(239, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:14:54', '2026-12-18 01:14:54'),
(240, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:15:42', '2026-12-18 01:15:42'),
(241, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:16:08', '2026-12-18 01:16:08'),
(242, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:17:43', '2026-12-18 01:17:43'),
(243, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:17:53', '2026-12-18 01:17:53'),
(244, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:18:40', '2026-12-18 01:18:40'),
(245, 'PageView', NULL, 'GzMZj58HlMjvgsyc9I0ILrC3PMuTI5iMY2gsjGfo', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:19:01', '2026-12-18 01:19:01'),
(246, 'PageView', NULL, 'sOjKu1iqqsP1jqvmTKirJBnVmxwA460CxHnvkZMT', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:19:09', '2026-12-18 01:19:09'),
(247, 'PageView', NULL, 'xpMpru2pLB8PAKx9AQrBPS47dogOOROCd3YranRX', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:20:18', '2026-12-18 01:20:18'),
(248, 'PageView', NULL, 'keuIcDk2azxcdWpwzCm4vj4o2cSaqRUe88XMy2mf', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:21:16', '2026-12-18 01:21:16'),
(249, 'PageView', NULL, 'nzeZZXhrjpqjdujjDvkBembzpb78RxHufDN7MdeD', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register?fresh=2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:21:29', '2026-12-18 01:21:29'),
(250, 'PageView', NULL, 'bYCUgLRd8DiCZim5pmhzYlRubIVsqZqrSaXC4ykA', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register?fresh=3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:21:41', '2026-12-18 01:21:41'),
(251, 'PageView', NULL, 'hadBqaJZWI87G1espuEEDlUzd5Hi1QHppVIw1Pqj', NULL, NULL, NULL, NULL, 'INR', 'http://127.0.0.1:8012/register?fresh=5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:24:22', '2026-12-18 01:24:22'),
(252, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:30:35', '2026-12-18 01:30:35'),
(253, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:49:57', '2026-12-18 01:49:57'),
(254, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:50:05', '2026-12-18 01:50:05'),
(255, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/rooms?purpose=sell', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:51:07', '2026-12-18 01:51:07'),
(256, 'PageView', NULL, 'NqAT9R18GWlvPeI6cWpS3GghR9bJi3aiesRkMlWK', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/rooms?purpose=sell', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 01:51:31', '2026-12-18 01:51:31'),
(257, 'PageView', NULL, 'yAAM2Wftn1kKdNRARJeDrQ2BQeC2iHTJioldG1cF', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=colony_owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:13:52', '2026-12-18 05:13:52'),
(258, 'PageView', NULL, 'yAAM2Wftn1kKdNRARJeDrQ2BQeC2iHTJioldG1cF', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:14:01', '2026-12-18 05:14:01'),
(259, 'PageView', NULL, 'yAAM2Wftn1kKdNRARJeDrQ2BQeC2iHTJioldG1cF', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:14:06', '2026-12-18 05:14:06'),
(260, 'PageView', NULL, 'yAAM2Wftn1kKdNRARJeDrQ2BQeC2iHTJioldG1cF', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=broker', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:14:20', '2026-12-18 05:14:20'),
(261, 'PageView', NULL, '80nvmUEZd4fuezKUZpiFHBAXbPwK5MflbTbpCs9v', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login#appearance', 'http://localhost/rent/admin/settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:21:53', '2026-12-18 05:21:53'),
(262, 'PageView', NULL, '80nvmUEZd4fuezKUZpiFHBAXbPwK5MflbTbpCs9v', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register?role=owner', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:21:58', '2026-12-18 05:21:58'),
(263, 'PageView', NULL, '80nvmUEZd4fuezKUZpiFHBAXbPwK5MflbTbpCs9v', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/register?role=owner', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:22:01', '2026-12-18 05:22:01'),
(264, 'PageView', NULL, '80nvmUEZd4fuezKUZpiFHBAXbPwK5MflbTbpCs9v', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login#appearance', 'http://localhost/rent/admin/settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-18 05:22:04', '2026-12-18 05:22:04'),
(265, 'PageView', NULL, '80nvmUEZd4fuezKUZpiFHBAXbPwK5MflbTbpCs9v', NULL, NULL, 'Bhopal', NULL, 'INR', 'http://localhost/rent/?lat=23.2696&lng=77.3882&city=Bhopal', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Bhopal\"}', '2026-12-18 05:22:05', '2026-12-18 05:22:05'),
(266, 'PageView', NULL, 'ykZOzkaRaUmAvmV8ciJRoKIRltZAgr9J5LOstAoM', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 03:48:35', '2026-12-19 03:48:35'),
(267, 'PageView', NULL, 'ykZOzkaRaUmAvmV8ciJRoKIRltZAgr9J5LOstAoM', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-19 03:48:36', '2026-12-19 03:48:36'),
(268, 'PageView', NULL, 'ykZOzkaRaUmAvmV8ciJRoKIRltZAgr9J5LOstAoM', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 03:48:37', '2026-12-19 03:48:37'),
(269, 'PageView', NULL, 'yz9ts55PHgFVZF300NikDkLWOIRF65YQTXxOMsmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 05:06:36', '2026-12-19 05:06:36'),
(270, 'PageView', NULL, 'yz9ts55PHgFVZF300NikDkLWOIRF65YQTXxOMsmP', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-19 05:06:39', '2026-12-19 05:06:39'),
(271, 'PageView', NULL, 'yz9ts55PHgFVZF300NikDkLWOIRF65YQTXxOMsmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/register', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 05:06:42', '2026-12-19 05:06:42'),
(272, 'PageView', NULL, 'yz9ts55PHgFVZF300NikDkLWOIRF65YQTXxOMsmP', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/register', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 05:06:44', '2026-12-19 05:06:44'),
(273, 'PageView', NULL, 'zPlpPdnOirwosKkudtzPe3lW3Ld1S5bC5w4KjnuO', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-19 05:11:06', '2026-12-19 05:11:06'),
(274, 'PageView', NULL, 'zPlpPdnOirwosKkudtzPe3lW3Ld1S5bC5w4KjnuO', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7002&lng=75.9078&city=Indore', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-19 05:11:11', '2026-12-19 05:11:11'),
(275, 'PageView', NULL, 'qX7w06PJU3I9fIXkLxxQlDb14ZW3wTltm5sO3T8f', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-22 04:30:08', '2026-12-22 04:30:08'),
(276, 'PageView', NULL, 'qX7w06PJU3I9fIXkLxxQlDb14ZW3wTltm5sO3T8f', NULL, NULL, 'Bhopal', NULL, 'INR', 'http://localhost/rent/?lat=23.2757&lng=77.3388&city=Bhopal', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Bhopal\"}', '2026-12-22 04:30:09', '2026-12-22 04:30:09'),
(277, 'PageView', NULL, 'UVS5SiZCUEMHjPLMhT1VJXVceEwlJGZwNYEMpW0a', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/', 'http://localhost/rent/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-24 04:41:50', '2026-12-24 04:41:50');
INSERT INTO `analytics_events` (`id`, `event_name`, `user_id`, `session_id`, `room_id`, `payment_id`, `city`, `amount`, `currency`, `url`, `referrer`, `ip_address`, `user_agent`, `payload`, `created_at`, `updated_at`) VALUES
(278, 'PageView', NULL, 'UVS5SiZCUEMHjPLMhT1VJXVceEwlJGZwNYEMpW0a', NULL, NULL, NULL, NULL, 'INR', 'http://localhost/rent/?auth=login', 'http://localhost/rent/admin/how-it-works', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":null}', '2026-12-24 04:42:33', '2026-12-24 04:42:33'),
(279, 'PageView', NULL, 'UVS5SiZCUEMHjPLMhT1VJXVceEwlJGZwNYEMpW0a', NULL, NULL, 'Indore', NULL, 'INR', 'http://localhost/rent/?lat=22.7483&lng=75.8718&city=Indore', 'http://localhost/rent/?auth=login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '{\"city\":\"Indore\"}', '2026-12-24 04:42:34', '2026-12-24 04:42:34');

-- --------------------------------------------------------

--
-- Table structure for table `area_reviews`
--

CREATE TABLE `area_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `city` varchar(255) NOT NULL,
  `area` varchar(255) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `review` text NOT NULL,
  `status` enum('pending','approved') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `image`, `meta_title`, `meta_description`, `meta_keywords`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Complete Guide to Finding a Safe Room for Rent in Bhopal', 'complete-guide-to-finding-a-safe-room-for-rent-in-bhopal', '<p>Finding the right rental room in Bhopal starts with narrowing down your daily commute, monthly budget, and essential amenities. Whether you are a student, IT professional, or relocating with family, checking a few practical details early saves both time and money.</p>\n<h2>1. Pick the Right Locality First</h2>\n<p>Shortlist neighborhoods close to your college, coaching center, or workplace. Popular areas such as MP Nagar, Arera Colony, Kolar Road, Shahpura, and Indrapuri each offer different rental price points and connectivity options.</p>\n<h2>2. Inspect Before Paying Anything</h2>\n<p>Always visit the property in person before paying a token amount or security deposit. Verify water supply timings, ventilation, mobile network strength, backup power, and natural lighting.</p>\n<ul>\n<li>Check locks, windows, and entry security at night.</li>\n<li>Confirm electricity and water bill calculations in writing.</li>\n<li>Ask clearly about notice period and deposit refund terms.</li>\n</ul>\n<h2>3. Prefer Verified Direct Listings</h2>\n<p>Choosing verified listings helps you connect directly with genuine owners, compare real photographs, and avoid surprise brokerage charges.</p>', 'blogs/blog-01.jpg', 'Safe Room for Rent in Bhopal – Complete Guide', 'Learn how to find a verified, budget-friendly room or PG in Bhopal with zero brokerage and practical inspection tips.', 'room for rent bhopal, safe pg bhopal, zero brokerage rooms', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(2, 'MP Nagar vs Arera Colony: Best Area to Live in Bhopal', 'mp-nagar-vs-arera-colony-best-area-to-live-in-bhopal', '<p>MP Nagar and Arera Colony are two of the most sought-after residential pockets in Bhopal, yet they suit very different lifestyles and budgets.</p>\n<h2>MP Nagar: Best for Commute &amp; Coaching</h2>\n<p>MP Nagar is ideal for students and office-goers who want quick access to DB City Mall, Rani Kamalapati Railway Station, coaching hubs, and city buses. Single rooms and PGs are widely available at competitive monthly rents.</p>\n<h2>Arera Colony: Best for Quiet Family Living</h2>\n<p>Arera Colony offers wider tree-lined streets, parks, hospitals, and well-maintained 1BHK to 3BHK flats. It is a great choice if you prefer a calmer neighborhood and longer-term stays.</p>\n<h2>Quick Comparison</h2>\n<ul>\n<li><strong>Budget:</strong> MP Nagar offers more economy single rooms; Arera Colony leans mid-to-premium flats.</li>\n<li><strong>Lifestyle:</strong> Bustling commercial access vs peaceful residential streets.</li>\n</ul>', 'blogs/blog-02.jpg', 'MP Nagar vs Arera Colony – Best Area in Bhopal', 'Compare rent prices, connectivity, markets, and lifestyle between MP Nagar and Arera Colony in Bhopal.', 'mp nagar room rent, arera colony flat rent, best area bhopal', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(3, '10 Essential Questions to Ask a Landlord Before Renting', '10-essential-questions-to-ask-a-landlord-before-renting', '<p>A quick five-minute conversation before moving in can prevent months of avoidable stress. Keep this checklist handy during your next property visit.</p>\n<h2>Financial Clarity</h2>\n<ul>\n<li>Is maintenance included in the monthly rent?</li>\n<li>How is electricity billed — separate sub-meter or fixed unit rate?</li>\n<li>What is the exact security deposit refund timeline?</li>\n</ul>\n<h2>House Rules &amp; Repairs</h2>\n<ul>\n<li>Are visitors, pets, or late-night entries allowed?</li>\n<li>Who handles plumbing, electrical, or appliance repairs?</li>\n<li>What is the minimum lock-in period and notice period?</li>\n</ul>\n<p>Always record agreed answers inside a written rental agreement before handing over your deposit.</p>', 'blogs/blog-03.jpg', '10 Questions to Ask Before Renting a Room or Flat', 'Avoid hidden charges and disputes by asking these 10 practical questions before signing any rental agreement.', 'questions to ask landlord, rental checklist india, tenant tips', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(4, 'Security Deposit Rules Every Tenant Should Know', 'security-deposit-rules-every-tenant-should-know', '<p>Security deposits protect landlords against unpaid bills or accidental damage, while clear documentation protects tenants when moving out.</p>\n<h2>Document Condition on Day One</h2>\n<p>Take clear, dated photographs of walls, flooring, bathroom fittings, kitchen cabinets, and appliances before shifting your luggage. Share them on email or chat so both sides have the same reference.</p>\n<h2>Standard Refund Practices</h2>\n<ul>\n<li>Normal wear and tear (such as minor paint fading) should not result in unfair deductions.</li>\n<li>Pay deposits via traceable bank transfer or UPI — avoid unreceipted cash.</li>\n<li>Serve written notice on time to ensure smooth settlement at handover.</li>\n</ul>', 'blogs/blog-04.jpg', 'Security Deposit Rules for Tenants in India', 'Understand standard deposit amounts, move-in photo checklists, and how to get your full rental deposit back smoothly.', 'security deposit refund, rental agreement deposit, tenant guide', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(5, 'Single Room vs PG vs 1BHK: Which Rental Suits You Best?', 'single-room-vs-pg-vs-1bhk-which-rental-suits-you-best', '<p>Choosing between a single room, paying guest (PG) stay, and a 1BHK flat depends on how much privacy, cooking freedom, and flexibility you need.</p>\n<h2>PG Accommodation</h2>\n<p>Best for short-term stays and newcomers. Meals, Wi-Fi, and housekeeping are often bundled into one predictable monthly bill.</p>\n<h2>Single Room / Room Set</h2>\n<p>A balanced option offering privacy and low rent. Ideal if you prefer managing your own meals and schedule without paying for extra bedrooms.</p>\n<h2>1BHK Flat</h2>\n<p>Best for working professionals, couples, or anyone working from home who wants a dedicated kitchen, living area, and full independence.</p>', 'blogs/blog-05.jpg', 'Single Room vs PG vs 1BHK – How to Choose', 'Compare privacy, monthly food costs, furnishing, and flexibility across single rooms, PGs, and 1BHK flats.', 'single room vs pg, 1bhk rent tips, student accommodation', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(6, 'How to Save Money on Your Monthly Rent Without Compromising Safety', 'how-to-save-money-on-your-monthly-rent-without-compromising-safety', '<p>Rent is typically the largest monthly expense for students and young professionals. A few smart choices can reduce costs significantly while keeping safety intact.</p>\n<ul>\n<li><strong>Look 1–2 km outside peak hubs:</strong> Streets slightly away from main commercial squares often cost 15–25% less.</li>\n<li><strong>Skip unnecessary brokerage:</strong> Connect directly with owners whenever possible.</li>\n<li><strong>Choose semi-furnished if staying long-term:</strong> Renting unfurnished or semi-furnished saves thousands over a 12-month lease.</li>\n<li><strong>Compare total cost:</strong> Always add electricity, Wi-Fi, water, and commute fare before deciding.</li>\n</ul>', 'blogs/blog-06.jpg', 'Smart Ways to Save on Monthly Rent', 'Practical tips to lower your rental housing expenses including choosing nearby localities, shared stays, and direct owner listings.', 'save money on rent, budget rooms bhopal, zero brokerage', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(7, 'Rental Agreement Checklist: Clauses You Must Read Carefully', 'rental-agreement-checklist-clauses-you-must-read-carefully', '<p>A clear rental agreement protects both tenant and owner from misunderstandings. Never sign in a hurry without checking these core sections.</p>\n<h2>Key Clauses to Verify</h2>\n<ul>\n<li><strong>Rent &amp; Due Date:</strong> Monthly rent, payment method, and late fee rules.</li>\n<li><strong>Annual Escalation:</strong> Standard annual increase percentage upon renewal.</li>\n<li><strong>Lock-in &amp; Notice Period:</strong> Usually 1 month\'s written notice for residential stays.</li>\n<li><strong>Inventory List:</strong> Exact count of fans, lights, AC, geyser, beds, or wardrobes provided.</li>\n</ul>\n<p>Keep a signed copy accessible for address proof and future reference.</p>', 'blogs/blog-07.jpg', 'Rental Agreement Checklist for Tenants & Owners', 'Review the most important clauses in an Indian rental agreement including lock-in period, rent escalation, and maintenance duties.', 'rental agreement checklist, lease agreement india, tenant rights', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(8, 'Best Family-Friendly Neighborhoods to Rent a 2BHK in Bhopal', 'best-family-friendly-neighborhoods-to-rent-a-2bhk-in-bhopal', '<p>Families searching for a 2BHK flat usually prioritize schools, hospitals, daily markets, parking, and peaceful surroundings over nightlife.</p>\n<h2>Top Picks for Families</h2>\n<ul>\n<li><strong>Kolar Road:</strong> Affordable gated societies, wide roads, and expanding schools and supermarkets.</li>\n<li><strong>Shahpura:</strong> Close to Shahpura Lake, Bansal Hospital, and clean walking parks.</li>\n<li><strong>Arera Colony:</strong> Established residential charm with reliable civic infrastructure.</li>\n</ul>\n<p>Check dedicated car parking, lift backup, and society maintenance rules during your visit.</p>', 'blogs/blog-08.jpg', 'Best Family Neighborhoods for 2BHK Rent in Bhopal', 'Explore Kolar Road, Shahpura, Arera Colony, and nearby residential areas ideal for families looking for spacious 2BHK flats.', '2bhk flat bhopal, family apartments bhopal, kolar road rent', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(9, 'Smart Interior Tips to Make a Rented Room Feel Like Home', 'smart-interior-tips-to-make-a-rented-room-feel-like-home', '<p>You do not need expensive renovations or wall drilling to make a rented room feel warm, calm, and organized.</p>\n<h2>Deposit-Safe Upgrades</h2>\n<ul>\n<li><strong>Warm Lighting:</strong> Replace harsh white bulbs with warm table or floor lamps for a cozy evening vibe.</li>\n<li><strong>Indoor Plants:</strong> Low-maintenance greens like snake plants or pothos instantly brighten compact spaces.</li>\n<li><strong>Removable Hooks:</strong> Hang curtains, fairy lights, or lightweight frames without damaging paint.</li>\n<li><strong>Vertical Storage:</strong> Use slim racks or under-bed bins to keep floors uncluttered.</li>\n</ul>', 'blogs/blog-09.jpg', 'Budget Decor Tips for Rented Rooms & Flats', 'Easy, landlord-friendly ways to personalize your rented room with lighting, plants, storage, and rugs without losing your deposit.', 'rented room decor, apartment interior tips, budget home ideas', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26'),
(10, 'Moving Day Checklist: Shift Into Your New Rental Stress-Free', 'moving-day-checklist-shift-into-your-new-rental-stress-free', '<p>A little planning turns moving day from chaotic to effortless. Follow this simple sequence to settle into your new home smoothly.</p>\n<h2>Before Moving Day</h2>\n<ul>\n<li>Pack one \"first-night box\" with chargers, toiletries, bedsheet, snacks, and documents.</li>\n<li>Confirm lift timings and entry permission with the building guard.</li>\n</ul>\n<h2>On Arrival</h2>\n<ul>\n<li>Note down opening electricity meter readings with a photo.</li>\n<li>Test all taps, switches, locks, and Wi-Fi connections right away.</li>\n<li>Update your delivery and bank addresses once settled.</li>\n</ul>', 'blogs/blog-10.jpg', 'Moving Day Checklist for Renters', 'Step-by-step shifting checklist covering packing essentials, utility readings, key handover, and address updates.', 'moving checklist india, shifting house tips, new apartment guide', 1, '2026-12-24 04:17:26', '2026-12-24 04:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `total_amount` int(11) NOT NULL,
  `admin_commission` int(11) NOT NULL,
  `service_charge` int(11) NOT NULL,
  `owner_payout` int(11) NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_commissions`
--

CREATE TABLE `broker_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deal_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deal_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `commission_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','approved','paid','cancelled') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_deals`
--

CREATE TABLE `broker_deals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `deal_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `commission_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_lead_charges`
--

CREATE TABLE `broker_lead_charges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `charge_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','waived','refunded') NOT NULL DEFAULT 'pending',
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_listing_credits`
--

CREATE TABLE `broker_listing_credits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `credits_remaining` int(11) NOT NULL DEFAULT 0,
  `credits_purchased` int(11) NOT NULL DEFAULT 0,
  `source` varchar(255) NOT NULL DEFAULT 'purchase',
  `type` varchar(255) NOT NULL DEFAULT 'listing',
  `expires_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_payments`
--

CREATE TABLE `broker_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'INR',
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `method` varchar(255) DEFAULT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_plans`
--

CREATE TABLE `broker_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'monthly',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_listings` int(11) DEFAULT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `is_featured_included` tinyint(1) NOT NULL DEFAULT 0,
  `features` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_rankings`
--

CREATE TABLE `broker_rankings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_deals` int(11) NOT NULL DEFAULT 0,
  `total_deal_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_reviews` int(11) NOT NULL DEFAULT 0,
  `average_rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `response_time_minutes` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `badges` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`badges`)),
  `calculated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_requirements`
--

CREATE TABLE `broker_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `purpose` enum('rent','buy') NOT NULL DEFAULT 'rent',
  `property_type` varchar(100) NOT NULL DEFAULT '2bhk',
  `city` varchar(100) NOT NULL,
  `locality` varchar(255) NOT NULL,
  `budget_min` bigint(20) UNSIGNED DEFAULT NULL,
  `budget_max` bigint(20) UNSIGNED NOT NULL,
  `tenant_type` varchar(100) DEFAULT NULL,
  `possession_timeline` enum('immediate','within_15_days','within_month','flexible') NOT NULL DEFAULT 'immediate',
  `commission_split` varchar(50) NOT NULL DEFAULT '50_50',
  `description` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `status` enum('open','fulfilled','closed') NOT NULL DEFAULT 'open',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_reviews`
--

CREATE TABLE `broker_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_settings`
--

CREATE TABLE `broker_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `group` varchar(255) NOT NULL DEFAULT 'broker',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `broker_settings`
--

INSERT INTO `broker_settings` (`id`, `key`, `value`, `type`, `group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'broker_module_enabled', '0', 'text', 'broker', NULL, '2026-12-16 04:10:09', '2026-12-21 04:47:38'),
(2, 'broker_verification_enabled', '1', 'text', 'broker', NULL, '2026-12-16 04:10:09', '2026-12-16 06:14:32'),
(3, 'broker_listing_charges_enabled', '0', 'text', 'broker', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(4, 'broker_featured_enabled', '0', 'text', 'broker', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(5, 'broker_future_brokerage_enabled', '0', 'text', 'broker', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09');

-- --------------------------------------------------------

--
-- Table structure for table `broker_subscriptions`
--

CREATE TABLE `broker_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `starts_at` timestamp NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','expired','cancelled','pending') NOT NULL DEFAULT 'pending',
  `max_listings` int(11) NOT NULL DEFAULT 0,
  `listings_used` int(11) NOT NULL DEFAULT 0,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_id` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_transactions`
--

CREATE TABLE `broker_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'INR',
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broker_wallets`
--

CREATE TABLE `broker_wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `broker_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `frozen_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_earned` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_withdrawn` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bank_details` text DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1798109999),
('rent-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1798109999;', 1798109999),
('rent-cache-active_furnishing_option_ids', 'a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}', 1798110988),
('rent-cache-active_property_type_ids', 'a:9:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;i:7;i:8;i:8;i:9;}', 1798110988),
('rent-cache-active_room_type_option_ids', 'a:0:{}', 1798110988),
('rent-cache-active_tenant_option_ids', 'a:6:{i:0;i:4;i:1;i:5;i:2;i:6;i:3;i:7;i:4;i:8;i:5;i:9;}', 1798110988),
('rent-cache-broker_settings.all', 'a:5:{s:21:\"broker_module_enabled\";s:1:\"0\";s:27:\"broker_verification_enabled\";s:1:\"1\";s:30:\"broker_listing_charges_enabled\";s:1:\"0\";s:23:\"broker_featured_enabled\";s:1:\"0\";s:31:\"broker_future_brokerage_enabled\";s:1:\"0\";}', 1798111381),
('rent-cache-cities.selector.active', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:15:\"App\\Models\\City\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"cities\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:13:{s:2:\"id\";i:1;s:4:\"name\";s:6:\"Indore\";s:4:\"slug\";s:6:\"indore\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:9:\"image_url\";N;s:11:\"hero_images\";N;s:9:\"is_active\";i:1;s:10:\"is_default\";i:1;s:8:\"latitude\";s:10:\"22.7196000\";s:9:\"longitude\";s:10:\"75.8577000\";s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:22\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:22\";}s:11:\"\0*\0original\";a:13:{s:2:\"id\";i:1;s:4:\"name\";s:6:\"Indore\";s:4:\"slug\";s:6:\"indore\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:9:\"image_url\";N;s:11:\"hero_images\";N;s:9:\"is_active\";i:1;s:10:\"is_default\";i:1;s:8:\"latitude\";s:10:\"22.7196000\";s:9:\"longitude\";s:10:\"75.8577000\";s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:22\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:22\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:5:{s:11:\"hero_images\";s:5:\"array\";s:9:\"is_active\";s:7:\"boolean\";s:10:\"is_default\";s:7:\"boolean\";s:8:\"latitude\";s:9:\"decimal:7\";s:9:\"longitude\";s:9:\"decimal:7\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:5:\"state\";i:3;s:9:\"image_url\";i:4;s:11:\"hero_images\";i:5;s:9:\"is_active\";i:6;s:10:\"is_default\";i:7;s:8:\"latitude\";i:8;s:9:\"longitude\";i:9;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:15:\"App\\Models\\City\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"cities\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:13:{s:2:\"id\";i:2;s:4:\"name\";s:6:\"Bhopal\";s:4:\"slug\";s:6:\"bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:9:\"image_url\";N;s:11:\"hero_images\";N;s:9:\"is_active\";i:1;s:10:\"is_default\";i:0;s:8:\"latitude\";s:10:\"23.2599000\";s:9:\"longitude\";s:10:\"77.4126000\";s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-21 11:01:22\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:24\";}s:11:\"\0*\0original\";a:13:{s:2:\"id\";i:2;s:4:\"name\";s:6:\"Bhopal\";s:4:\"slug\";s:6:\"bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:9:\"image_url\";N;s:11:\"hero_images\";N;s:9:\"is_active\";i:1;s:10:\"is_default\";i:0;s:8:\"latitude\";s:10:\"23.2599000\";s:9:\"longitude\";s:10:\"77.4126000\";s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-21 11:01:22\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:24\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:5:{s:11:\"hero_images\";s:5:\"array\";s:9:\"is_active\";s:7:\"boolean\";s:10:\"is_default\";s:7:\"boolean\";s:8:\"latitude\";s:9:\"decimal:7\";s:9:\"longitude\";s:9:\"decimal:7\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:10:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:5:\"state\";i:3;s:9:\"image_url\";i:4;s:11:\"hero_images\";i:5;s:9:\"is_active\";i:6;s:10:\"is_default\";i:7;s:8:\"latitude\";i:8;s:9:\"longitude\";i:9;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111765),
('rent-cache-city.landmarks.calc:9bdd58984cdce3fce045d615394577b9', 'a:15:{i:0;s:15:\"MP Nagar Zone 1\";i:1;s:12:\"DB City Mall\";i:2;s:23:\"Rani Kamalapati Station\";i:3;s:12:\"Arera Colony\";i:4;s:16:\"10 Number Market\";i:5;s:13:\"Bittan Market\";i:6;s:10:\"Kolar Road\";i:7;s:18:\"Sarvadharam Colony\";i:8;s:12:\"AIIMS Bhopal\";i:9;s:18:\"Indrapuri Sector C\";i:10;s:11:\"BHEL Gate 2\";i:11;s:11:\"Raisen Road\";i:12;s:8:\"Shahpura\";i:13;s:13:\"Shahpura Lake\";i:14;s:15:\"Bansal Hospital\";}', 1798130973),
('rent-cache-cms.published_slugs', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:9:{s:14:\"privacy-policy\";i:0;s:20:\"terms-and-conditions\";i:1;s:13:\"refund-policy\";i:2;s:10:\"disclaimer\";i:3;s:18:\"listing-guidelines\";i:4;s:8:\"about-us\";i:5;s:11:\"safety-tips\";i:6;s:12:\"rental-guide\";i:7;s:11:\"help-center\";i:8;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111353),
('rent-cache-cookie_management.public_config', 'a:12:{s:7:\"enabled\";b:1;s:7:\"heading\";s:33:\"Your Privacy & Cookie Preferences\";s:11:\"description\";s:163:\"We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.\";s:11:\"accept_text\";s:10:\"Accept All\";s:11:\"reject_text\";s:20:\"Reject Non-Essential\";s:14:\"customize_text\";s:21:\"Customize Preferences\";s:9:\"save_text\";s:19:\"Save My Preferences\";s:10:\"policy_url\";s:35:\"http://localhost/rent/cookie-policy\";s:12:\"consent_days\";i:180;s:14:\"policy_version\";s:3:\"1.0\";s:17:\"policy_updated_at\";s:10:\"2026-12-24\";s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:5:{i:0;O:25:\"App\\Models\\CookieCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"cookie_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:1;s:3:\"key\";s:9:\"essential\";s:4:\"name\";s:17:\"Essential Cookies\";s:11:\"description\";s:153:\"Strictly necessary for core website security, authentication sessions, CSRF protection, and storing your cookie consent choice. These cannot be disabled.\";s:12:\"is_essential\";i:1;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:1;s:3:\"key\";s:9:\"essential\";s:4:\"name\";s:17:\"Essential Cookies\";s:11:\"description\";s:153:\"Strictly necessary for core website security, authentication sessions, CSRF protection, and storing your cookie consent choice. These cannot be disabled.\";s:12:\"is_essential\";i:1;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:12:\"is_essential\";s:7:\"boolean\";s:10:\"is_enabled\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:13:\"activeCookies\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:1;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:12:\"rent-session\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:77:\"Maintains your authenticated session and browsing state across page requests.\";s:8:\"duration\";s:17:\"Session / 120 min\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:1;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:12:\"rent-session\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:77:\"Maintains your authenticated session and browsing state across page requests.\";s:8:\"duration\";s:17:\"Session / 120 min\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:2;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:10:\"XSRF-TOKEN\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:82:\"Protects forms and API requests against Cross-Site Request Forgery (CSRF) attacks.\";s:8:\"duration\";s:7:\"Session\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:2;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:10:\"XSRF-TOKEN\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:82:\"Protects forms and API requests against Cross-Site Request Forgery (CSRF) attacks.\";s:8:\"duration\";s:7:\"Session\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:3;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:23:\"apnanest_cookie_consent\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:82:\"Stores your selected cookie preferences, policy version, and expiration timestamp.\";s:8:\"duration\";s:8:\"180 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:3;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:3;s:18:\"cookie_category_id\";i:1;s:4:\"name\";s:23:\"apnanest_cookie_consent\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:82:\"Stores your selected cookie preferences, policy version, and expiration timestamp.\";s:8:\"duration\";s:8:\"180 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:3;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:3:\"key\";i:1;s:4:\"name\";i:2;s:11:\"description\";i:3;s:12:\"is_essential\";i:4;s:10:\"is_enabled\";i:5;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\CookieCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"cookie_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:2;s:3:\"key\";s:10:\"functional\";s:4:\"name\";s:18:\"Functional Cookies\";s:11:\"description\";s:114:\"Enables enhanced functionality and personalization such as remembering your selected city and display preferences.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:2;s:3:\"key\";s:10:\"functional\";s:4:\"name\";s:18:\"Functional Cookies\";s:11:\"description\";s:114:\"Enables enhanced functionality and personalization such as remembering your selected city and display preferences.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:12:\"is_essential\";s:7:\"boolean\";s:10:\"is_enabled\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:13:\"activeCookies\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:4;s:18:\"cookie_category_id\";i:2;s:4:\"name\";s:9:\"user_city\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:71:\"Remembers your selected operational city for relevant property results.\";s:8:\"duration\";s:17:\"Session / 30 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:4;s:18:\"cookie_category_id\";i:2;s:4:\"name\";s:9:\"user_city\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:71:\"Remembers your selected operational city for relevant property results.\";s:8:\"duration\";s:17:\"Session / 30 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:5;s:18:\"cookie_category_id\";i:2;s:4:\"name\";s:21:\"apnanest_recent_rooms\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:85:\"Stores recently viewed properties in your browser local storage for quick revisiting.\";s:8:\"duration\";s:28:\"Persistent (browser storage)\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:5;s:18:\"cookie_category_id\";i:2;s:4:\"name\";s:21:\"apnanest_recent_rooms\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:85:\"Stores recently viewed properties in your browser local storage for quick revisiting.\";s:8:\"duration\";s:28:\"Persistent (browser storage)\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:3:\"key\";i:1;s:4:\"name\";i:2;s:11:\"description\";i:3;s:12:\"is_essential\";i:4;s:10:\"is_enabled\";i:5;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\CookieCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"cookie_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:3;s:3:\"key\";s:9:\"analytics\";s:4:\"name\";s:17:\"Analytics Cookies\";s:11:\"description\";s:140:\"Helps us understand how visitors discover listings, use search filters, and interact with pages so we can improve performance and usability.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:3;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:3;s:3:\"key\";s:9:\"analytics\";s:4:\"name\";s:17:\"Analytics Cookies\";s:11:\"description\";s:140:\"Helps us understand how visitors discover listings, use search filters, and interact with pages so we can improve performance and usability.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:3;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:12:\"is_essential\";s:7:\"boolean\";s:10:\"is_enabled\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:13:\"activeCookies\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:6;s:18:\"cookie_category_id\";i:3;s:4:\"name\";s:3:\"_ga\";s:8:\"provider\";s:22:\"Google Analytics (GA4)\";s:7:\"purpose\";s:75:\"Distinguishes unique visitors to measure aggregated site traffic and usage.\";s:8:\"duration\";s:13:\"Up to 2 years\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:6;s:18:\"cookie_category_id\";i:3;s:4:\"name\";s:3:\"_ga\";s:8:\"provider\";s:22:\"Google Analytics (GA4)\";s:7:\"purpose\";s:75:\"Distinguishes unique visitors to measure aggregated site traffic and usage.\";s:8:\"duration\";s:13:\"Up to 2 years\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:7;s:18:\"cookie_category_id\";i:3;s:4:\"name\";s:5:\"_ga_*\";s:8:\"provider\";s:22:\"Google Analytics (GA4)\";s:7:\"purpose\";s:84:\"Persists session state for Google Analytics 4 reporting (loaded only after consent).\";s:8:\"duration\";s:13:\"Up to 2 years\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:7;s:18:\"cookie_category_id\";i:3;s:4:\"name\";s:5:\"_ga_*\";s:8:\"provider\";s:22:\"Google Analytics (GA4)\";s:7:\"purpose\";s:84:\"Persists session state for Google Analytics 4 reporting (loaded only after consent).\";s:8:\"duration\";s:13:\"Up to 2 years\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:3:\"key\";i:1;s:4:\"name\";i:2;s:11:\"description\";i:3;s:12:\"is_essential\";i:4;s:10:\"is_enabled\";i:5;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:25:\"App\\Models\\CookieCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"cookie_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:4;s:3:\"key\";s:9:\"marketing\";s:4:\"name\";s:17:\"Marketing Cookies\";s:11:\"description\";s:114:\"Used to measure advertising campaign conversions and display relevant promotions only when you explicitly consent.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:4;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:4;s:3:\"key\";s:9:\"marketing\";s:4:\"name\";s:17:\"Marketing Cookies\";s:11:\"description\";s:114:\"Used to measure advertising campaign conversions and display relevant promotions only when you explicitly consent.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:4;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:12:\"is_essential\";s:7:\"boolean\";s:10:\"is_enabled\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:13:\"activeCookies\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:8;s:18:\"cookie_category_id\";i:4;s:4:\"name\";s:4:\"_fbp\";s:8:\"provider\";s:10:\"Meta Pixel\";s:7:\"purpose\";s:85:\"Measures ad delivery and conversion events (loaded only if configured and consented).\";s:8:\"duration\";s:7:\"90 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:8;s:18:\"cookie_category_id\";i:4;s:4:\"name\";s:4:\"_fbp\";s:8:\"provider\";s:10:\"Meta Pixel\";s:7:\"purpose\";s:85:\"Measures ad delivery and conversion events (loaded only if configured and consented).\";s:8:\"duration\";s:7:\"90 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:9;s:18:\"cookie_category_id\";i:4;s:4:\"name\";s:7:\"_gcl_au\";s:8:\"provider\";s:10:\"Google Ads\";s:7:\"purpose\";s:87:\"Stores ad conversion attribution information (loaded only if configured and consented).\";s:8:\"duration\";s:7:\"90 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:9;s:18:\"cookie_category_id\";i:4;s:4:\"name\";s:7:\"_gcl_au\";s:8:\"provider\";s:10:\"Google Ads\";s:7:\"purpose\";s:87:\"Stores ad conversion attribution information (loaded only if configured and consented).\";s:8:\"duration\";s:7:\"90 days\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:2;s:10:\"created_at\";s:19:\"2026-12-24 08:47:07\";s:10:\"updated_at\";s:19:\"2026-12-24 08:47:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:3:\"key\";i:1;s:4:\"name\";i:2;s:11:\"description\";i:3;s:12:\"is_essential\";i:4;s:10:\"is_enabled\";i:5;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:25:\"App\\Models\\CookieCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"cookie_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:5;s:3:\"key\";s:11:\"performance\";s:4:\"name\";s:19:\"Performance Cookies\";s:11:\"description\";s:106:\"Measures page load speed, error rates, and reliability so we can keep the marketplace fast and responsive.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:5;s:10:\"created_at\";s:19:\"2026-12-24 09:10:48\";s:10:\"updated_at\";s:19:\"2026-12-24 09:10:48\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:5;s:3:\"key\";s:11:\"performance\";s:4:\"name\";s:19:\"Performance Cookies\";s:11:\"description\";s:106:\"Measures page load speed, error rates, and reliability so we can keep the marketplace fast and responsive.\";s:12:\"is_essential\";i:0;s:10:\"is_enabled\";i:1;s:10:\"sort_order\";i:5;s:10:\"created_at\";s:19:\"2026-12-24 09:10:48\";s:10:\"updated_at\";s:19:\"2026-12-24 09:10:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:12:\"is_essential\";s:7:\"boolean\";s:10:\"is_enabled\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:13:\"activeCookies\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:22:\"App\\Models\\CookieEntry\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"cookie_entries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:10;s:18:\"cookie_category_id\";i:5;s:4:\"name\";s:21:\"apnanest_perf_metrics\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:72:\"Optional client-side timing metric flag for Core Web Vitals diagnostics.\";s:8:\"duration\";s:7:\"Session\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:10:48\";s:10:\"updated_at\";s:19:\"2026-12-24 09:10:48\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:10;s:18:\"cookie_category_id\";i:5;s:4:\"name\";s:21:\"apnanest_perf_metrics\";s:8:\"provider\";s:10:\"RoomRental\";s:7:\"purpose\";s:72:\"Optional client-side timing metric flag for Core Web Vitals diagnostics.\";s:8:\"duration\";s:7:\"Session\";s:9:\"is_active\";i:1;s:10:\"sort_order\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:10:48\";s:10:\"updated_at\";s:19:\"2026-12-24 09:10:48\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:18:\"cookie_category_id\";i:1;s:4:\"name\";i:2;s:8:\"provider\";i:3;s:7:\"purpose\";i:4;s:8:\"duration\";i:5;s:9:\"is_active\";i:6;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:3:\"key\";i:1;s:4:\"name\";i:2;s:11:\"description\";i:3;s:12:\"is_essential\";i:4;s:10:\"is_enabled\";i:5;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}', 1798111014),
('rent-cache-home.featured_colonies.9bdd58984cdce3fce045d615394577b9', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567),
('rent-cache-home.featured_colonies.bc43f7e60bccbed2408a5abf46870ea5', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111314),
('rent-cache-home.hero_room.9bdd58984cdce3fce045d615394577b9', 'O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}', 1798110567),
('rent-cache-home.hero_room.bc43f7e60bccbed2408a5abf46870ea5', 'N;', 1798111351);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-home.hiw_items', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{s:12:\"hero_feature\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:4;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:17:\"Verified Listings\";s:11:\"description\";s:81:\"Every rental listing is reviewed for accurate pricing, locality, and real photos.\";s:4:\"icon\";s:16:\"fa-shield-halved\";s:5:\"badge\";s:8:\"Verified\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:4;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:17:\"Verified Listings\";s:11:\"description\";s:81:\"Every rental listing is reviewed for accurate pricing, locality, and real photos.\";s:4:\"icon\";s:16:\"fa-shield-halved\";s:5:\"badge\";s:8:\"Verified\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:5;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:14:\"Zero Brokerage\";s:11:\"description\";s:72:\"Connect directly with owners and skip unnecessary middlemen commissions.\";s:4:\"icon\";s:18:\"fa-handshake-slash\";s:5:\"badge\";s:6:\"Direct\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:5;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:14:\"Zero Brokerage\";s:11:\"description\";s:72:\"Connect directly with owners and skip unnecessary middlemen commissions.\";s:4:\"icon\";s:18:\"fa-handshake-slash\";s:5:\"badge\";s:6:\"Direct\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:6;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:13:\"Clear Pricing\";s:11:\"description\";s:73:\"Monthly rent, security deposit, furnishing, and amenities listed upfront.\";s:4:\"icon\";s:20:\"fa-indian-rupee-sign\";s:5:\"badge\";s:11:\"Transparent\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:6;s:5:\"group\";s:12:\"hero_feature\";s:5:\"title\";s:13:\"Clear Pricing\";s:11:\"description\";s:73:\"Monthly rent, security deposit, furnishing, and amenities listed upfront.\";s:4:\"icon\";s:20:\"fa-indian-rupee-sign\";s:5:\"badge\";s:11:\"Transparent\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:9:\"owner_cta\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:10;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:20:\"Quick Listing Review\";s:11:\"description\";s:56:\"Properties go live promptly after basic accuracy checks.\";s:4:\"icon\";s:7:\"fa-bolt\";s:5:\"badge\";s:4:\"Fast\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:10;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:20:\"Quick Listing Review\";s:11:\"description\";s:56:\"Properties go live promptly after basic accuracy checks.\";s:4:\"icon\";s:7:\"fa-bolt\";s:5:\"badge\";s:4:\"Fast\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:11;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:17:\"Privacy Protected\";s:11:\"description\";s:56:\"Contact details are revealed only to verified enquiries.\";s:4:\"icon\";s:7:\"fa-lock\";s:5:\"badge\";s:7:\"Private\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:11;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:17:\"Privacy Protected\";s:11:\"description\";s:56:\"Contact details are revealed only to verified enquiries.\";s:4:\"icon\";s:7:\"fa-lock\";s:5:\"badge\";s:7:\"Private\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:12;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:22:\"Zero Commission Delays\";s:11:\"description\";s:52:\"Deal directly with tenants on your own rental terms.\";s:4:\"icon\";s:15:\"fa-phone-volume\";s:5:\"badge\";s:6:\"Direct\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:12;s:5:\"group\";s:9:\"owner_cta\";s:5:\"title\";s:22:\"Zero Commission Delays\";s:11:\"description\";s:52:\"Deal directly with tenants on your own rental terms.\";s:4:\"icon\";s:15:\"fa-phone-volume\";s:5:\"badge\";s:6:\"Direct\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:10:\"owner_step\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:7;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:23:\"Submit Property Details\";s:11:\"description\";s:77:\"Add clear photos, rent, deposit, furnishing, and locality details in minutes.\";s:4:\"icon\";s:19:\"fa-file-circle-plus\";s:5:\"badge\";s:2:\"01\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:7;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:23:\"Submit Property Details\";s:11:\"description\";s:77:\"Add clear photos, rent, deposit, furnishing, and locality details in minutes.\";s:4:\"icon\";s:19:\"fa-file-circle-plus\";s:5:\"badge\";s:2:\"01\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:8;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:18:\"Quick Verification\";s:11:\"description\";s:77:\"Our team reviews your listing to ensure quality and build trust with tenants.\";s:4:\"icon\";s:15:\"fa-circle-check\";s:5:\"badge\";s:2:\"02\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:8;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:18:\"Quick Verification\";s:11:\"description\";s:77:\"Our team reviews your listing to ensure quality and build trust with tenants.\";s:4:\"icon\";s:15:\"fa-circle-check\";s:5:\"badge\";s:2:\"02\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:9;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:21:\"Get Genuine Enquiries\";s:11:\"description\";s:86:\"Coordinate visits directly with serious students, families, and working professionals.\";s:4:\"icon\";s:11:\"fa-comments\";s:5:\"badge\";s:2:\"03\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:9;s:5:\"group\";s:10:\"owner_step\";s:5:\"title\";s:21:\"Get Genuine Enquiries\";s:11:\"description\";s:86:\"Coordinate visits directly with serious students, families, and working professionals.\";s:4:\"icon\";s:11:\"fa-comments\";s:5:\"badge\";s:2:\"03\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:52:28\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:11:\"seeker_step\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:1;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:20:\"Browse Curated Homes\";s:11:\"description\";s:80:\"Explore verified rooms, PGs, and flats matching your city, locality, and budget.\";s:4:\"icon\";s:19:\"fa-magnifying-glass\";s:5:\"badge\";s:2:\"01\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:1;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:20:\"Browse Curated Homes\";s:11:\"description\";s:80:\"Explore verified rooms, PGs, and flats matching your city, locality, and budget.\";s:4:\"icon\";s:19:\"fa-magnifying-glass\";s:5:\"badge\";s:2:\"01\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:2;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:19:\"Inspect & Shortlist\";s:11:\"description\";s:80:\"Compare real photos, amenities, and commute distances before scheduling a visit.\";s:4:\"icon\";s:13:\"fa-list-check\";s:5:\"badge\";s:2:\"02\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:2;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:19:\"Inspect & Shortlist\";s:11:\"description\";s:80:\"Compare real photos, amenities, and commute distances before scheduling a visit.\";s:4:\"icon\";s:13:\"fa-list-check\";s:5:\"badge\";s:2:\"02\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\HowItWorksItem\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:18:\"how_it_works_items\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:3;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:19:\"Move in Stress-Free\";s:11:\"description\";s:85:\"Connect directly, verify the agreement terms, and move in safely with no hidden fees.\";s:4:\"icon\";s:6:\"fa-key\";s:5:\"badge\";s:2:\"03\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:3;s:5:\"group\";s:11:\"seeker_step\";s:5:\"title\";s:19:\"Move in Stress-Free\";s:11:\"description\";s:85:\"Connect directly, verify the agreement terms, and move in safely with no hidden fees.\";s:4:\"icon\";s:6:\"fa-key\";s:5:\"badge\";s:2:\"03\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:52:28\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:5:\"group\";i:1;s:5:\"title\";i:2;s:11:\"description\";i:3;s:4:\"icon\";i:4;s:5:\"badge\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111765),
('rent-cache-home.home_features', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:22:\"App\\Models\\HomeFeature\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:13:\"home_features\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:1;s:5:\"title\";s:13:\"100% Verified\";s:11:\"description\";s:41:\"Ground-checked listings with real photos.\";s:4:\"icon\";s:16:\"fa-shield-halved\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:1;s:5:\"title\";s:13:\"100% Verified\";s:11:\"description\";s:41:\"Ground-checked listings with real photos.\";s:4:\"icon\";s:16:\"fa-shield-halved\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:5:\"title\";i:1;s:11:\"description\";i:2;s:4:\"icon\";i:3;s:10:\"sort_order\";i:4;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:22:\"App\\Models\\HomeFeature\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:13:\"home_features\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:2;s:5:\"title\";s:14:\"Zero Brokerage\";s:11:\"description\";s:38:\"Connect directly and skip commissions.\";s:4:\"icon\";s:18:\"fa-handshake-slash\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:2;s:5:\"title\";s:14:\"Zero Brokerage\";s:11:\"description\";s:38:\"Connect directly and skip commissions.\";s:4:\"icon\";s:18:\"fa-handshake-slash\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:5:\"title\";i:1;s:11:\"description\";i:2;s:4:\"icon\";i:3;s:10:\"sort_order\";i:4;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:22:\"App\\Models\\HomeFeature\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:13:\"home_features\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:3;s:5:\"title\";s:14:\"Private & Safe\";s:11:\"description\";s:39:\"Verified contacts with zero spam calls.\";s:4:\"icon\";s:7:\"fa-lock\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:3;s:5:\"title\";s:14:\"Private & Safe\";s:11:\"description\";s:39:\"Verified contacts with zero spam calls.\";s:4:\"icon\";s:7:\"fa-lock\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:5:\"title\";i:1;s:11:\"description\";i:2;s:4:\"icon\";i:3;s:10:\"sort_order\";i:4;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:22:\"App\\Models\\HomeFeature\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:13:\"home_features\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:4;s:5:\"title\";s:13:\"Local Support\";s:11:\"description\";s:36:\"Dedicated help whenever you need it.\";s:4:\"icon\";s:10:\"fa-headset\";s:10:\"sort_order\";i:4;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:4;s:5:\"title\";s:13:\"Local Support\";s:11:\"description\";s:36:\"Dedicated help whenever you need it.\";s:4:\"icon\";s:10:\"fa-headset\";s:10:\"sort_order\";i:4;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:42:14\";s:10:\"updated_at\";s:19:\"2026-12-24 09:42:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:5:\"title\";i:1;s:11:\"description\";i:2;s:4:\"icon\";i:3;s:10:\"sort_order\";i:4;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111313),
('rent-cache-home.latest_blogs', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:15:\"App\\Models\\Blog\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"blogs\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:1;s:5:\"title\";s:56:\"Complete Guide to Finding a Safe Room for Rent in Bhopal\";s:4:\"slug\";s:56:\"complete-guide-to-finding-a-safe-room-for-rent-in-bhopal\";s:7:\"content\";s:1183:\"<p>Finding the right rental room in Bhopal starts with narrowing down your daily commute, monthly budget, and essential amenities. Whether you are a student, IT professional, or relocating with family, checking a few practical details early saves both time and money.</p>\n<h2>1. Pick the Right Locality First</h2>\n<p>Shortlist neighborhoods close to your college, coaching center, or workplace. Popular areas such as MP Nagar, Arera Colony, Kolar Road, Shahpura, and Indrapuri each offer different rental price points and connectivity options.</p>\n<h2>2. Inspect Before Paying Anything</h2>\n<p>Always visit the property in person before paying a token amount or security deposit. Verify water supply timings, ventilation, mobile network strength, backup power, and natural lighting.</p>\n<ul>\n<li>Check locks, windows, and entry security at night.</li>\n<li>Confirm electricity and water bill calculations in writing.</li>\n<li>Ask clearly about notice period and deposit refund terms.</li>\n</ul>\n<h2>3. Prefer Verified Direct Listings</h2>\n<p>Choosing verified listings helps you connect directly with genuine owners, compare real photographs, and avoid surprise brokerage charges.</p>\";s:5:\"image\";s:17:\"blogs/blog-01.jpg\";s:10:\"meta_title\";s:47:\"Safe Room for Rent in Bhopal – Complete Guide\";s:16:\"meta_description\";s:117:\"Learn how to find a verified, budget-friendly room or PG in Bhopal with zero brokerage and practical inspection tips.\";s:13:\"meta_keywords\";s:58:\"room for rent bhopal, safe pg bhopal, zero brokerage rooms\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:1;s:5:\"title\";s:56:\"Complete Guide to Finding a Safe Room for Rent in Bhopal\";s:4:\"slug\";s:56:\"complete-guide-to-finding-a-safe-room-for-rent-in-bhopal\";s:7:\"content\";s:1183:\"<p>Finding the right rental room in Bhopal starts with narrowing down your daily commute, monthly budget, and essential amenities. Whether you are a student, IT professional, or relocating with family, checking a few practical details early saves both time and money.</p>\n<h2>1. Pick the Right Locality First</h2>\n<p>Shortlist neighborhoods close to your college, coaching center, or workplace. Popular areas such as MP Nagar, Arera Colony, Kolar Road, Shahpura, and Indrapuri each offer different rental price points and connectivity options.</p>\n<h2>2. Inspect Before Paying Anything</h2>\n<p>Always visit the property in person before paying a token amount or security deposit. Verify water supply timings, ventilation, mobile network strength, backup power, and natural lighting.</p>\n<ul>\n<li>Check locks, windows, and entry security at night.</li>\n<li>Confirm electricity and water bill calculations in writing.</li>\n<li>Ask clearly about notice period and deposit refund terms.</li>\n</ul>\n<h2>3. Prefer Verified Direct Listings</h2>\n<p>Choosing verified listings helps you connect directly with genuine owners, compare real photographs, and avoid surprise brokerage charges.</p>\";s:5:\"image\";s:17:\"blogs/blog-01.jpg\";s:10:\"meta_title\";s:47:\"Safe Room for Rent in Bhopal – Complete Guide\";s:16:\"meta_description\";s:117:\"Learn how to find a verified, budget-friendly room or PG in Bhopal with zero brokerage and practical inspection tips.\";s:13:\"meta_keywords\";s:58:\"room for rent bhopal, safe pg bhopal, zero brokerage rooms\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:12:\"is_published\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:5:\"title\";i:1;s:4:\"slug\";i:2;s:7:\"content\";i:3;s:5:\"image\";i:4;s:10:\"meta_title\";i:5;s:16:\"meta_description\";i:6;s:13:\"meta_keywords\";i:7;s:12:\"is_published\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:15:\"App\\Models\\Blog\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"blogs\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:2;s:5:\"title\";s:53:\"MP Nagar vs Arera Colony: Best Area to Live in Bhopal\";s:4:\"slug\";s:52:\"mp-nagar-vs-arera-colony-best-area-to-live-in-bhopal\";s:7:\"content\";s:925:\"<p>MP Nagar and Arera Colony are two of the most sought-after residential pockets in Bhopal, yet they suit very different lifestyles and budgets.</p>\n<h2>MP Nagar: Best for Commute &amp; Coaching</h2>\n<p>MP Nagar is ideal for students and office-goers who want quick access to DB City Mall, Rani Kamalapati Railway Station, coaching hubs, and city buses. Single rooms and PGs are widely available at competitive monthly rents.</p>\n<h2>Arera Colony: Best for Quiet Family Living</h2>\n<p>Arera Colony offers wider tree-lined streets, parks, hospitals, and well-maintained 1BHK to 3BHK flats. It is a great choice if you prefer a calmer neighborhood and longer-term stays.</p>\n<h2>Quick Comparison</h2>\n<ul>\n<li><strong>Budget:</strong> MP Nagar offers more economy single rooms; Arera Colony leans mid-to-premium flats.</li>\n<li><strong>Lifestyle:</strong> Bustling commercial access vs peaceful residential streets.</li>\n</ul>\";s:5:\"image\";s:17:\"blogs/blog-02.jpg\";s:10:\"meta_title\";s:48:\"MP Nagar vs Arera Colony – Best Area in Bhopal\";s:16:\"meta_description\";s:102:\"Compare rent prices, connectivity, markets, and lifestyle between MP Nagar and Arera Colony in Bhopal.\";s:13:\"meta_keywords\";s:60:\"mp nagar room rent, arera colony flat rent, best area bhopal\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:2;s:5:\"title\";s:53:\"MP Nagar vs Arera Colony: Best Area to Live in Bhopal\";s:4:\"slug\";s:52:\"mp-nagar-vs-arera-colony-best-area-to-live-in-bhopal\";s:7:\"content\";s:925:\"<p>MP Nagar and Arera Colony are two of the most sought-after residential pockets in Bhopal, yet they suit very different lifestyles and budgets.</p>\n<h2>MP Nagar: Best for Commute &amp; Coaching</h2>\n<p>MP Nagar is ideal for students and office-goers who want quick access to DB City Mall, Rani Kamalapati Railway Station, coaching hubs, and city buses. Single rooms and PGs are widely available at competitive monthly rents.</p>\n<h2>Arera Colony: Best for Quiet Family Living</h2>\n<p>Arera Colony offers wider tree-lined streets, parks, hospitals, and well-maintained 1BHK to 3BHK flats. It is a great choice if you prefer a calmer neighborhood and longer-term stays.</p>\n<h2>Quick Comparison</h2>\n<ul>\n<li><strong>Budget:</strong> MP Nagar offers more economy single rooms; Arera Colony leans mid-to-premium flats.</li>\n<li><strong>Lifestyle:</strong> Bustling commercial access vs peaceful residential streets.</li>\n</ul>\";s:5:\"image\";s:17:\"blogs/blog-02.jpg\";s:10:\"meta_title\";s:48:\"MP Nagar vs Arera Colony – Best Area in Bhopal\";s:16:\"meta_description\";s:102:\"Compare rent prices, connectivity, markets, and lifestyle between MP Nagar and Arera Colony in Bhopal.\";s:13:\"meta_keywords\";s:60:\"mp nagar room rent, arera colony flat rent, best area bhopal\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:12:\"is_published\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:5:\"title\";i:1;s:4:\"slug\";i:2;s:7:\"content\";i:3;s:5:\"image\";i:4;s:10:\"meta_title\";i:5;s:16:\"meta_description\";i:6;s:13:\"meta_keywords\";i:7;s:12:\"is_published\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:15:\"App\\Models\\Blog\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"blogs\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:3;s:5:\"title\";s:55:\"10 Essential Questions to Ask a Landlord Before Renting\";s:4:\"slug\";s:55:\"10-essential-questions-to-ask-a-landlord-before-renting\";s:7:\"content\";s:724:\"<p>A quick five-minute conversation before moving in can prevent months of avoidable stress. Keep this checklist handy during your next property visit.</p>\n<h2>Financial Clarity</h2>\n<ul>\n<li>Is maintenance included in the monthly rent?</li>\n<li>How is electricity billed — separate sub-meter or fixed unit rate?</li>\n<li>What is the exact security deposit refund timeline?</li>\n</ul>\n<h2>House Rules &amp; Repairs</h2>\n<ul>\n<li>Are visitors, pets, or late-night entries allowed?</li>\n<li>Who handles plumbing, electrical, or appliance repairs?</li>\n<li>What is the minimum lock-in period and notice period?</li>\n</ul>\n<p>Always record agreed answers inside a written rental agreement before handing over your deposit.</p>\";s:5:\"image\";s:17:\"blogs/blog-03.jpg\";s:10:\"meta_title\";s:49:\"10 Questions to Ask Before Renting a Room or Flat\";s:16:\"meta_description\";s:109:\"Avoid hidden charges and disputes by asking these 10 practical questions before signing any rental agreement.\";s:13:\"meta_keywords\";s:62:\"questions to ask landlord, rental checklist india, tenant tips\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:3;s:5:\"title\";s:55:\"10 Essential Questions to Ask a Landlord Before Renting\";s:4:\"slug\";s:55:\"10-essential-questions-to-ask-a-landlord-before-renting\";s:7:\"content\";s:724:\"<p>A quick five-minute conversation before moving in can prevent months of avoidable stress. Keep this checklist handy during your next property visit.</p>\n<h2>Financial Clarity</h2>\n<ul>\n<li>Is maintenance included in the monthly rent?</li>\n<li>How is electricity billed — separate sub-meter or fixed unit rate?</li>\n<li>What is the exact security deposit refund timeline?</li>\n</ul>\n<h2>House Rules &amp; Repairs</h2>\n<ul>\n<li>Are visitors, pets, or late-night entries allowed?</li>\n<li>Who handles plumbing, electrical, or appliance repairs?</li>\n<li>What is the minimum lock-in period and notice period?</li>\n</ul>\n<p>Always record agreed answers inside a written rental agreement before handing over your deposit.</p>\";s:5:\"image\";s:17:\"blogs/blog-03.jpg\";s:10:\"meta_title\";s:49:\"10 Questions to Ask Before Renting a Room or Flat\";s:16:\"meta_description\";s:109:\"Avoid hidden charges and disputes by asking these 10 practical questions before signing any rental agreement.\";s:13:\"meta_keywords\";s:62:\"questions to ask landlord, rental checklist india, tenant tips\";s:12:\"is_published\";i:1;s:10:\"created_at\";s:19:\"2026-12-24 09:47:26\";s:10:\"updated_at\";s:19:\"2026-12-24 09:47:26\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:12:\"is_published\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:5:\"title\";i:1;s:4:\"slug\";i:2;s:7:\"content\";i:3;s:5:\"image\";i:4;s:10:\"meta_title\";i:5;s:16:\"meta_description\";i:6;s:13:\"meta_keywords\";i:7;s:12:\"is_published\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111313),
('rent-cache-home.other_rooms.5adb9a4682cd7655cc5ccced92e5a2af', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111313);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-home.other_rooms.95c53fb123ef636b006c509afc05ef96', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:5:{i:0;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Rohit\";s:6:\"avatar\";N;}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Rohit\";s:6:\"avatar\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:16:{s:10:\"deleted_at\";s:8:\"datetime\";s:17:\"email_verified_at\";s:8:\"datetime\";s:10:\"is_blocked\";s:7:\"boolean\";s:14:\"wallet_balance\";s:9:\"decimal:2\";s:15:\"is_staff_active\";s:7:\"boolean\";s:19:\"last_admin_login_at\";s:8:\"datetime\";s:15:\"force_logout_at\";s:8:\"datetime\";s:11:\"verified_at\";s:8:\"datetime\";s:18:\"broker_verified_at\";s:8:\"datetime\";s:16:\"is_broker_active\";s:7:\"boolean\";s:18:\"broker_approved_at\";s:8:\"datetime\";s:30:\"broker_subscription_expires_at\";s:8:\"datetime\";s:18:\"is_featured_agency\";s:7:\"boolean\";s:26:\"featured_agency_expires_at\";s:8:\"datetime\";s:13:\"broker_rating\";s:5:\"float\";s:20:\"broker_reviews_count\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:46:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:17:\"email_verified_at\";i:3;s:6:\"avatar\";i:4;s:8:\"password\";i:5;s:5:\"phone\";i:6;s:4:\"city\";i:7;s:4:\"role\";i:8;s:13:\"admin_role_id\";i:9;s:15:\"is_staff_active\";i:10;s:19:\"last_admin_login_at\";i:11;s:14:\"wallet_balance\";i:12;s:12:\"free_unlocks\";i:13;s:11:\"is_verified\";i:14;s:19:\"verification_status\";i:15;s:11:\"verified_at\";i:16;s:10:\"is_blocked\";i:17;s:12:\"block_reason\";i:18;s:11:\"admin_notes\";i:19;s:13:\"referral_code\";i:20;s:14:\"referred_by_id\";i:21;s:9:\"fcm_token\";i:22;s:14:\"web_push_token\";i:23;s:8:\"provider\";i:24;s:11:\"provider_id\";i:25;s:11:\"agency_name\";i:26;s:14:\"agency_address\";i:27;s:10:\"agency_gst\";i:28;s:14:\"broker_license\";i:29;s:26:\"broker_verification_status\";i:30;s:18:\"broker_verified_at\";i:31;s:16:\"is_broker_active\";i:32;s:18:\"broker_approved_at\";i:33;s:22:\"broker_rejected_reason\";i:34;s:21:\"broker_total_listings\";i:35;s:22:\"broker_active_listings\";i:36;s:24:\"broker_featured_listings\";i:37;s:30:\"broker_subscription_expires_at\";i:38;s:34:\"broker_subscription_listings_limit\";i:39;s:33:\"broker_subscription_listings_used\";i:40;s:18:\"is_featured_agency\";i:41;s:26:\"featured_agency_expires_at\";i:42;s:13:\"broker_rating\";i:43;s:20:\"broker_reviews_count\";i:44;s:4:\"team\";i:45;s:15:\"force_logout_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}s:6:\"broker\";N;s:12:\"propertyType\";O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:1;s:16:\"property_type_id\";i:1;s:4:\"name\";s:11:\"Single Room\";s:4:\"slug\";s:11:\"single-room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:1;s:16:\"property_type_id\";i:1;s:4:\"name\";s:11:\"Single Room\";s:4:\"slug\";s:11:\"single-room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:1;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:2;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Fully Furnished 1BHK Flat in Arera Colony\";s:4:\"slug\";s:41:\"fully-furnished-1bhk-flat-in-arera-colony\";s:11:\"description\";s:218:\"Clean and bright 1BHK apartment available for rent in E-4 Arera Colony, Bhopal. Comes with bed, wardrobe, modular kitchen setup, AC, geyser, and dedicated two-wheeler parking. Safe gated lane close to 10 Number Market.\";s:9:\"landmarks\";s:51:\"[\"Arera Colony\",\"10 Number Market\",\"Bittan Market\"]\";s:4:\"rent\";i:13500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:27000;s:9:\"area_sqft\";s:6:\"580.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:48:\"E-4, Arera Colony, Near 10 Number Market, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.21560000\";s:9:\"longitude\";s:11:\"77.43040000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\",\"rooms\\/qfY2xw5L8PTxy2SJpOAbG7SksnNqFWSZewkPfdXy.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:115:\"[\"High-speed WiFi\",\"Air Conditioner\",\"Car & Bike Parking\",\"24hr Water Supply\",\"Power Backup\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:8;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:2;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Fully Furnished 1BHK Flat in Arera Colony\";s:4:\"slug\";s:41:\"fully-furnished-1bhk-flat-in-arera-colony\";s:11:\"description\";s:218:\"Clean and bright 1BHK apartment available for rent in E-4 Arera Colony, Bhopal. Comes with bed, wardrobe, modular kitchen setup, AC, geyser, and dedicated two-wheeler parking. Safe gated lane close to 10 Number Market.\";s:9:\"landmarks\";s:51:\"[\"Arera Colony\",\"10 Number Market\",\"Bittan Market\"]\";s:4:\"rent\";i:13500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:27000;s:9:\"area_sqft\";s:6:\"580.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:48:\"E-4, Arera Colony, Near 10 Number Market, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.21560000\";s:9:\"longitude\";s:11:\"77.43040000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\",\"rooms\\/qfY2xw5L8PTxy2SJpOAbG7SksnNqFWSZewkPfdXy.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:115:\"[\"High-speed WiFi\",\"Air Conditioner\",\"Car & Bike Parking\",\"24hr Water Supply\",\"Power Backup\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:8;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:4:\"user\";r:147;s:6:\"broker\";N;s:12:\"propertyType\";O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"1BHK\";s:4:\"slug\";s:4:\"1bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"1BHK\";s:4:\"slug\";s:4:\"1bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:2;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:3;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:42:\"Comfortable 2BHK Family Flat in Kolar Road\";s:4:\"slug\";s:42:\"comfortable-2bhk-family-flat-in-kolar-road\";s:11:\"description\";s:243:\"Airy 2BHK flat with spacious balcony on Kolar Road, Bhopal. Perfect for families looking for a quiet residential society with lift, CCTV, covered parking, and reliable water supply. Schools, supermarkets, and hospitals within walking distance.\";s:9:\"landmarks\";s:50:\"[\"Kolar Road\",\"Sarvadharam Colony\",\"AIIMS Bhopal\"]\";s:4:\"rent\";i:15000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:30000;s:9:\"area_sqft\";s:6:\"950.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:38:\"Sarvadharam Colony, Kolar Road, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.17310000\";s:9:\"longitude\";s:11:\"77.42090000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\",\"rooms\\/XyhP3LQ3DM07yk1SIRS7yUKNl1wLyTT2Ck6aMy9G.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:124:\"[\"Lift \\/ Elevator\",\"Car & Bike Parking\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Park \\/ Green Area\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:9;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:3;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:42:\"Comfortable 2BHK Family Flat in Kolar Road\";s:4:\"slug\";s:42:\"comfortable-2bhk-family-flat-in-kolar-road\";s:11:\"description\";s:243:\"Airy 2BHK flat with spacious balcony on Kolar Road, Bhopal. Perfect for families looking for a quiet residential society with lift, CCTV, covered parking, and reliable water supply. Schools, supermarkets, and hospitals within walking distance.\";s:9:\"landmarks\";s:50:\"[\"Kolar Road\",\"Sarvadharam Colony\",\"AIIMS Bhopal\"]\";s:4:\"rent\";i:15000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:30000;s:9:\"area_sqft\";s:6:\"950.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:38:\"Sarvadharam Colony, Kolar Road, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.17310000\";s:9:\"longitude\";s:11:\"77.42090000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\",\"rooms\\/XyhP3LQ3DM07yk1SIRS7yUKNl1wLyTT2Ck6aMy9G.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:124:\"[\"Lift \\/ Elevator\",\"Car & Bike Parking\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Park \\/ Green Area\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:9;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:4:\"user\";r:147;s:6:\"broker\";N;s:12:\"propertyType\";r:567;s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:9;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"2BHK\";s:4:\"slug\";s:4:\"2bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:9;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"2BHK\";s:4:\"slug\";s:4:\"2bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:3;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:4;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:44:\"Independent Room Set near Indrapuri Sector C\";s:4:\"slug\";s:44:\"independent-room-set-near-indrapuri-sector-c\";s:11:\"description\";s:215:\"Affordable 1 room + kitchen set in Indrapuri Sector C, Bhopal. Suitable for college students and job holders. Separate entrance, tiled flooring, inverter backup, and easy connectivity to BHEL, LNCT, and Raisen Road.\";s:9:\"landmarks\";s:50:\"[\"Indrapuri Sector C\",\"BHEL Gate 2\",\"Raisen Road\"]\";s:4:\"rent\";i:5500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:5500;s:9:\"area_sqft\";s:6:\"300.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:45:\"Sector C, Indrapuri, Near BHEL Gate 2, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.25120000\";s:9:\"longitude\";s:11:\"77.46600000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\",\"rooms\\/S30oJls3tGgiPI20mSafYZpwgyy6UTiuZObh9dmb.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:3;s:16:\"tenant_option_id\";i:4;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:57:\"[\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:3;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:4;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:44:\"Independent Room Set near Indrapuri Sector C\";s:4:\"slug\";s:44:\"independent-room-set-near-indrapuri-sector-c\";s:11:\"description\";s:215:\"Affordable 1 room + kitchen set in Indrapuri Sector C, Bhopal. Suitable for college students and job holders. Separate entrance, tiled flooring, inverter backup, and easy connectivity to BHEL, LNCT, and Raisen Road.\";s:9:\"landmarks\";s:50:\"[\"Indrapuri Sector C\",\"BHEL Gate 2\",\"Raisen Road\"]\";s:4:\"rent\";i:5500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:5500;s:9:\"area_sqft\";s:6:\"300.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:45:\"Sector C, Indrapuri, Near BHEL Gate 2, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.25120000\";s:9:\"longitude\";s:11:\"77.46600000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\",\"rooms\\/S30oJls3tGgiPI20mSafYZpwgyy6UTiuZObh9dmb.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:3;s:16:\"tenant_option_id\";i:4;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:57:\"[\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:3;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:4:\"user\";r:147;s:6:\"broker\";N;s:12:\"propertyType\";r:257;s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:16:\"property_type_id\";i:1;s:4:\"name\";s:8:\"Room Set\";s:4:\"slug\";s:8:\"room-set\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:16:\"property_type_id\";i:1;s:4:\"name\";s:8:\"Room Set\";s:4:\"slug\";s:8:\"room-set\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:4;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:5;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:37:\"Safe & Clean Boys PG Room in Shahpura\";s:4:\"slug\";s:35:\"safe-clean-boys-pg-room-in-shahpura\";s:11:\"description\";s:220:\"Modern boys PG / co-living room in Shahpura Sector A, Bhopal. Includes bed with mattress, study table, wardrobe, high-speed WiFi, RO drinking water, and daily housekeeping. Great option for students and IT professionals.\";s:9:\"landmarks\";s:46:\"[\"Shahpura\",\"Shahpura Lake\",\"Bansal Hospital\"]\";s:4:\"rent\";i:7000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:7000;s:9:\"area_sqft\";s:6:\"180.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:46:\"Sector A, Shahpura, Near Shahpura Lake, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.19990000\";s:9:\"longitude\";s:11:\"77.42390000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg\",\"rooms\\/nsV0xYbUtev0wbJ1HmeWEMG886T0oXRG8Rb9d0TP.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:8;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:109:\"[\"High-speed WiFi\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Fire Safety\"]\";s:8:\"features\";s:176:\"{\"super_builtup_area\":null,\"carpet_area\":null,\"facing\":null,\"bathrooms\":\"1\",\"balconies\":\"1\",\"floor_no\":\"1\",\"total_floors\":\"5\",\"available_from\":null,\"brokerage_type\":\"standard\"}\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:2;s:20:\"property_category_id\";i:4;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:5;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:37:\"Safe & Clean Boys PG Room in Shahpura\";s:4:\"slug\";s:35:\"safe-clean-boys-pg-room-in-shahpura\";s:11:\"description\";s:220:\"Modern boys PG / co-living room in Shahpura Sector A, Bhopal. Includes bed with mattress, study table, wardrobe, high-speed WiFi, RO drinking water, and daily housekeeping. Great option for students and IT professionals.\";s:9:\"landmarks\";s:46:\"[\"Shahpura\",\"Shahpura Lake\",\"Bansal Hospital\"]\";s:4:\"rent\";i:7000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:7000;s:9:\"area_sqft\";s:6:\"180.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:46:\"Sector A, Shahpura, Near Shahpura Lake, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.19990000\";s:9:\"longitude\";s:11:\"77.42390000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg\",\"rooms\\/nsV0xYbUtev0wbJ1HmeWEMG886T0oXRG8Rb9d0TP.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:8;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:109:\"[\"High-speed WiFi\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Fire Safety\"]\";s:8:\"features\";s:176:\"{\"super_builtup_area\":null,\"carpet_area\":null,\"facing\":null,\"bathrooms\":\"1\",\"balconies\":\"1\",\"floor_no\":\"1\",\"total_floors\":\"5\",\"available_from\":null,\"brokerage_type\":\"standard\"}\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:2;s:20:\"property_category_id\";i:4;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:4:\"user\";r:147;s:6:\"broker\";N;s:12:\"propertyType\";O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:2;s:4:\"name\";s:2:\"PG\";s:4:\"slug\";s:2:\"pg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:2;s:4:\"name\";s:2:\"PG\";s:4:\"slug\";s:2:\"pg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:4;s:16:\"property_type_id\";i:2;s:4:\"name\";s:7:\"Boys PG\";s:4:\"slug\";s:7:\"boys-pg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:4;s:16:\"property_type_id\";i:2;s:4:\"name\";s:7:\"Boys PG\";s:4:\"slug\";s:7:\"boys-pg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-home.popular_localities.9bdd58984cdce3fce045d615394577b9', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:5:{i:0;O:8:\"stdClass\":4:{s:4:\"name\";s:15:\"MP Nagar Zone 1\";s:5:\"total\";i:1;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:15:\"mp-nagar-zone-1\";}i:1;O:8:\"stdClass\":4:{s:4:\"name\";s:12:\"Arera Colony\";s:5:\"total\";i:1;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:12:\"arera-colony\";}i:2;O:8:\"stdClass\":4:{s:4:\"name\";s:10:\"Kolar Road\";s:5:\"total\";i:1;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:10:\"kolar-road\";}i:3;O:8:\"stdClass\":4:{s:4:\"name\";s:18:\"Indrapuri Sector C\";s:5:\"total\";i:1;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:18:\"indrapuri-sector-c\";}i:4;O:8:\"stdClass\":4:{s:4:\"name\";s:8:\"Shahpura\";s:5:\"total\";i:1;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:8:\"shahpura\";}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111767),
('rent-cache-home.popular_localities.bc43f7e60bccbed2408a5abf46870ea5', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:8:\"stdClass\":4:{s:4:\"name\";s:6:\"Bhopal\";s:5:\"total\";i:5;s:4:\"type\";s:12:\"Verified Hub\";s:4:\"slug\";s:6:\"bhopal\";}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798112513),
('rent-cache-home.property_categories.9bdd58984cdce3fce045d615394577b9', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:5:{i:0;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:20:\"property_category_id\";i:1;s:5:\"total\";i:1;s:5:\"label\";s:11:\"Single Room\";s:16:\"property_type_id\";i:1;s:4:\"icon\";s:15:\"fas fa-building\";}s:11:\"\0*\0original\";a:2:{s:20:\"property_category_id\";i:1;s:5:\"total\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:1;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:20:\"property_category_id\";i:3;s:5:\"total\";i:1;s:5:\"label\";s:8:\"Room Set\";s:16:\"property_type_id\";i:1;s:4:\"icon\";s:15:\"fas fa-building\";}s:11:\"\0*\0original\";a:2:{s:20:\"property_category_id\";i:3;s:5:\"total\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:2;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:20:\"property_category_id\";i:4;s:5:\"total\";i:1;s:5:\"label\";s:7:\"Boys PG\";s:16:\"property_type_id\";i:2;s:4:\"icon\";s:15:\"fas fa-building\";}s:11:\"\0*\0original\";a:2:{s:20:\"property_category_id\";i:4;s:5:\"total\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:3;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:20:\"property_category_id\";i:8;s:5:\"total\";i:1;s:5:\"label\";s:4:\"1BHK\";s:16:\"property_type_id\";i:3;s:4:\"icon\";s:15:\"fas fa-building\";}s:11:\"\0*\0original\";a:2:{s:20:\"property_category_id\";i:8;s:5:\"total\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:4;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:20:\"property_category_id\";i:9;s:5:\"total\";i:1;s:5:\"label\";s:4:\"2BHK\";s:16:\"property_type_id\";i:3;s:4:\"icon\";s:15:\"fas fa-building\";}s:11:\"\0*\0original\";a:2:{s:20:\"property_category_id\";i:9;s:5:\"total\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567),
('rent-cache-home.property_categories.bc43f7e60bccbed2408a5abf46870ea5', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111313),
('rent-cache-home.rent_rooms.5adb9a4682cd7655cc5ccced92e5a2af', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111314);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-home.rent_rooms.95c53fb123ef636b006c509afc05ef96', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:1;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Spacious Single Room near MP Nagar Zone 1\";s:4:\"slug\";s:41:\"spacious-single-room-near-mp-nagar-zone-1\";s:11:\"description\";s:261:\"Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.\";s:9:\"landmarks\";s:60:\"[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]\";s:4:\"rent\";i:6500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:6500;s:9:\"area_sqft\";s:6:\"220.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:56:\"Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.23320000\";s:9:\"longitude\";s:11:\"77.43440000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:6;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:95:\"[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:1;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:5:{s:4:\"user\";O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Rohit\";s:6:\"avatar\";N;}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Rohit\";s:6:\"avatar\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:16:{s:10:\"deleted_at\";s:8:\"datetime\";s:17:\"email_verified_at\";s:8:\"datetime\";s:10:\"is_blocked\";s:7:\"boolean\";s:14:\"wallet_balance\";s:9:\"decimal:2\";s:15:\"is_staff_active\";s:7:\"boolean\";s:19:\"last_admin_login_at\";s:8:\"datetime\";s:15:\"force_logout_at\";s:8:\"datetime\";s:11:\"verified_at\";s:8:\"datetime\";s:18:\"broker_verified_at\";s:8:\"datetime\";s:16:\"is_broker_active\";s:7:\"boolean\";s:18:\"broker_approved_at\";s:8:\"datetime\";s:30:\"broker_subscription_expires_at\";s:8:\"datetime\";s:18:\"is_featured_agency\";s:7:\"boolean\";s:26:\"featured_agency_expires_at\";s:8:\"datetime\";s:13:\"broker_rating\";s:5:\"float\";s:20:\"broker_reviews_count\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:46:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:17:\"email_verified_at\";i:3;s:6:\"avatar\";i:4;s:8:\"password\";i:5;s:5:\"phone\";i:6;s:4:\"city\";i:7;s:4:\"role\";i:8;s:13:\"admin_role_id\";i:9;s:15:\"is_staff_active\";i:10;s:19:\"last_admin_login_at\";i:11;s:14:\"wallet_balance\";i:12;s:12:\"free_unlocks\";i:13;s:11:\"is_verified\";i:14;s:19:\"verification_status\";i:15;s:11:\"verified_at\";i:16;s:10:\"is_blocked\";i:17;s:12:\"block_reason\";i:18;s:11:\"admin_notes\";i:19;s:13:\"referral_code\";i:20;s:14:\"referred_by_id\";i:21;s:9:\"fcm_token\";i:22;s:14:\"web_push_token\";i:23;s:8:\"provider\";i:24;s:11:\"provider_id\";i:25;s:11:\"agency_name\";i:26;s:14:\"agency_address\";i:27;s:10:\"agency_gst\";i:28;s:14:\"broker_license\";i:29;s:26:\"broker_verification_status\";i:30;s:18:\"broker_verified_at\";i:31;s:16:\"is_broker_active\";i:32;s:18:\"broker_approved_at\";i:33;s:22:\"broker_rejected_reason\";i:34;s:21:\"broker_total_listings\";i:35;s:22:\"broker_active_listings\";i:36;s:24:\"broker_featured_listings\";i:37;s:30:\"broker_subscription_expires_at\";i:38;s:34:\"broker_subscription_listings_limit\";i:39;s:33:\"broker_subscription_listings_used\";i:40;s:18:\"is_featured_agency\";i:41;s:26:\"featured_agency_expires_at\";i:42;s:13:\"broker_rating\";i:43;s:20:\"broker_reviews_count\";i:44;s:4:\"team\";i:45;s:15:\"force_logout_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}s:12:\"propertyType\";O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:1;s:16:\"property_type_id\";i:1;s:4:\"name\";s:11:\"Single Room\";s:4:\"slug\";s:11:\"single-room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:1;s:16:\"property_type_id\";i:1;s:4:\"name\";s:11:\"Single Room\";s:4:\"slug\";s:11:\"single-room\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"furnishingOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:2;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:14:\"semi_furnished\";s:5:\"label\";s:14:\"Semi Furnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:2;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:14:\"semi_furnished\";s:5:\"label\";s:14:\"Semi Furnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"tenantOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:6;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:8:\"bachelor\";s:5:\"label\";s:8:\"Bachelor\";s:4:\"icon\";N;s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:6;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:8:\"bachelor\";s:5:\"label\";s:8:\"Bachelor\";s:4:\"icon\";N;s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:1;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:2;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Fully Furnished 1BHK Flat in Arera Colony\";s:4:\"slug\";s:41:\"fully-furnished-1bhk-flat-in-arera-colony\";s:11:\"description\";s:218:\"Clean and bright 1BHK apartment available for rent in E-4 Arera Colony, Bhopal. Comes with bed, wardrobe, modular kitchen setup, AC, geyser, and dedicated two-wheeler parking. Safe gated lane close to 10 Number Market.\";s:9:\"landmarks\";s:51:\"[\"Arera Colony\",\"10 Number Market\",\"Bittan Market\"]\";s:4:\"rent\";i:13500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:27000;s:9:\"area_sqft\";s:6:\"580.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:48:\"E-4, Arera Colony, Near 10 Number Market, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.21560000\";s:9:\"longitude\";s:11:\"77.43040000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\",\"rooms\\/qfY2xw5L8PTxy2SJpOAbG7SksnNqFWSZewkPfdXy.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:115:\"[\"High-speed WiFi\",\"Air Conditioner\",\"Car & Bike Parking\",\"24hr Water Supply\",\"Power Backup\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:8;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:2;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:41:\"Fully Furnished 1BHK Flat in Arera Colony\";s:4:\"slug\";s:41:\"fully-furnished-1bhk-flat-in-arera-colony\";s:11:\"description\";s:218:\"Clean and bright 1BHK apartment available for rent in E-4 Arera Colony, Bhopal. Comes with bed, wardrobe, modular kitchen setup, AC, geyser, and dedicated two-wheeler parking. Safe gated lane close to 10 Number Market.\";s:9:\"landmarks\";s:51:\"[\"Arera Colony\",\"10 Number Market\",\"Bittan Market\"]\";s:4:\"rent\";i:13500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:27000;s:9:\"area_sqft\";s:6:\"580.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:48:\"E-4, Arera Colony, Near 10 Number Market, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.21560000\";s:9:\"longitude\";s:11:\"77.43040000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\",\"rooms\\/qfY2xw5L8PTxy2SJpOAbG7SksnNqFWSZewkPfdXy.jpg\"]\";s:11:\"is_featured\";i:1;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:1;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:115:\"[\"High-speed WiFi\",\"Air Conditioner\",\"Car & Bike Parking\",\"24hr Water Supply\",\"Power Backup\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:8;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:5:{s:4:\"user\";r:147;s:12:\"propertyType\";O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"1BHK\";s:4:\"slug\";s:4:\"1bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"1BHK\";s:4:\"slug\";s:4:\"1bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"furnishingOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:1;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:15:\"fully_furnished\";s:5:\"label\";s:15:\"Fully Furnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:1;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:15:\"fully_furnished\";s:5:\"label\";s:15:\"Fully Furnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"tenantOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:5;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:6:\"family\";s:5:\"label\";s:6:\"Family\";s:4:\"icon\";N;s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:5;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:6:\"family\";s:5:\"label\";s:6:\"Family\";s:4:\"icon\";N;s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:2;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:3;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:42:\"Comfortable 2BHK Family Flat in Kolar Road\";s:4:\"slug\";s:42:\"comfortable-2bhk-family-flat-in-kolar-road\";s:11:\"description\";s:243:\"Airy 2BHK flat with spacious balcony on Kolar Road, Bhopal. Perfect for families looking for a quiet residential society with lift, CCTV, covered parking, and reliable water supply. Schools, supermarkets, and hospitals within walking distance.\";s:9:\"landmarks\";s:50:\"[\"Kolar Road\",\"Sarvadharam Colony\",\"AIIMS Bhopal\"]\";s:4:\"rent\";i:15000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:30000;s:9:\"area_sqft\";s:6:\"950.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:38:\"Sarvadharam Colony, Kolar Road, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.17310000\";s:9:\"longitude\";s:11:\"77.42090000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\",\"rooms\\/XyhP3LQ3DM07yk1SIRS7yUKNl1wLyTT2Ck6aMy9G.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:124:\"[\"Lift \\/ Elevator\",\"Car & Bike Parking\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Park \\/ Green Area\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:9;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:3;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:42:\"Comfortable 2BHK Family Flat in Kolar Road\";s:4:\"slug\";s:42:\"comfortable-2bhk-family-flat-in-kolar-road\";s:11:\"description\";s:243:\"Airy 2BHK flat with spacious balcony on Kolar Road, Bhopal. Perfect for families looking for a quiet residential society with lift, CCTV, covered parking, and reliable water supply. Schools, supermarkets, and hospitals within walking distance.\";s:9:\"landmarks\";s:50:\"[\"Kolar Road\",\"Sarvadharam Colony\",\"AIIMS Bhopal\"]\";s:4:\"rent\";i:15000;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:30000;s:9:\"area_sqft\";s:6:\"950.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:38:\"Sarvadharam Colony, Kolar Road, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.17310000\";s:9:\"longitude\";s:11:\"77.42090000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\",\"rooms\\/XyhP3LQ3DM07yk1SIRS7yUKNl1wLyTT2Ck6aMy9G.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:2;s:16:\"tenant_option_id\";i:5;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:124:\"[\"Lift \\/ Elevator\",\"Car & Bike Parking\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Park \\/ Green Area\",\"24x7 Security Guard\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:3;s:20:\"property_category_id\";i:9;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:5:{s:4:\"user\";r:147;s:12:\"propertyType\";r:687;s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:9;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"2BHK\";s:4:\"slug\";s:4:\"2bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:9;s:16:\"property_type_id\";i:3;s:4:\"name\";s:4:\"2BHK\";s:4:\"slug\";s:4:\"2bhk\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"furnishingOption\";r:361;s:12:\"tenantOption\";r:853;}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}i:3;O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:53:{s:2:\"id\";i:4;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:44:\"Independent Room Set near Indrapuri Sector C\";s:4:\"slug\";s:44:\"independent-room-set-near-indrapuri-sector-c\";s:11:\"description\";s:215:\"Affordable 1 room + kitchen set in Indrapuri Sector C, Bhopal. Suitable for college students and job holders. Separate entrance, tiled flooring, inverter backup, and easy connectivity to BHEL, LNCT, and Raisen Road.\";s:9:\"landmarks\";s:50:\"[\"Indrapuri Sector C\",\"BHEL Gate 2\",\"Raisen Road\"]\";s:4:\"rent\";i:5500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:5500;s:9:\"area_sqft\";s:6:\"300.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:45:\"Sector C, Indrapuri, Near BHEL Gate 2, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.25120000\";s:9:\"longitude\";s:11:\"77.46600000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\",\"rooms\\/S30oJls3tGgiPI20mSafYZpwgyy6UTiuZObh9dmb.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:3;s:16:\"tenant_option_id\";i:4;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:57:\"[\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:3;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:11:\"\0*\0original\";a:53:{s:2:\"id\";i:4;s:7:\"user_id\";i:1;s:9:\"colony_id\";N;s:5:\"title\";s:44:\"Independent Room Set near Indrapuri Sector C\";s:4:\"slug\";s:44:\"independent-room-set-near-indrapuri-sector-c\";s:11:\"description\";s:215:\"Affordable 1 room + kitchen set in Indrapuri Sector C, Bhopal. Suitable for college students and job holders. Separate entrance, tiled flooring, inverter backup, and easy connectivity to BHEL, LNCT, and Raisen Road.\";s:9:\"landmarks\";s:50:\"[\"Indrapuri Sector C\",\"BHEL Gate 2\",\"Raisen Road\"]\";s:4:\"rent\";i:5500;s:7:\"purpose\";s:4:\"rent\";s:5:\"price\";N;s:17:\"possession_status\";N;s:14:\"ownership_type\";N;s:7:\"deposit\";i:5500;s:9:\"area_sqft\";s:6:\"300.00\";s:4:\"city\";s:6:\"Bhopal\";s:5:\"state\";s:14:\"Madhya Pradesh\";s:7:\"country\";s:5:\"India\";s:7:\"address\";s:45:\"Sector C, Indrapuri, Near BHEL Gate 2, Bhopal\";s:18:\"hide_exact_address\";i:0;s:8:\"latitude\";s:11:\"23.25120000\";s:9:\"longitude\";s:11:\"77.46600000\";s:9:\"video_url\";N;s:5:\"video\";N;s:5:\"photo\";s:50:\"rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\";s:6:\"photos\";s:109:\"[\"rooms\\/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\",\"rooms\\/S30oJls3tGgiPI20mSafYZpwgyy6UTiuZObh9dmb.jpg\"]\";s:11:\"is_featured\";i:0;s:16:\"listing_fee_paid\";i:1;s:20:\"furnishing_option_id\";i:3;s:16:\"tenant_option_id\";i:4;s:19:\"room_type_option_id\";N;s:9:\"amenities\";s:57:\"[\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\"]\";s:8:\"features\";s:2:\"[]\";s:18:\"listing_payment_id\";N;s:6:\"status\";s:6:\"active\";s:16:\"property_type_id\";i:1;s:20:\"property_category_id\";i:3;s:12:\"listing_type\";s:5:\"owner\";s:10:\"broker_fee\";i:0;s:14:\"listing_status\";s:8:\"approved\";s:11:\"verified_by\";N;s:11:\"verified_at\";N;s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-12-21 11:04:42\";s:12:\"published_at\";s:19:\"2026-12-21 11:04:42\";s:17:\"moderation_status\";s:8:\"approved\";s:15:\"moderation_note\";N;s:10:\"expires_at\";N;s:14:\"listing_reason\";N;s:10:\"created_at\";s:19:\"2026-12-21 11:04:42\";s:10:\"updated_at\";s:19:\"2026-12-24 06:19:43\";s:9:\"broker_id\";N;s:9:\"listed_by\";s:5:\"admin\";s:10:\"deleted_at\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:5:{s:4:\"user\";r:147;s:12:\"propertyType\";r:256;s:16:\"propertyCategory\";O:27:\"App\\Models\\PropertyCategory\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:19:\"property_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:16:\"property_type_id\";i:1;s:4:\"name\";s:8:\"Room Set\";s:4:\"slug\";s:8:\"room-set\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:16:\"property_type_id\";i:1;s:4:\"name\";s:8:\"Room Set\";s:4:\"slug\";s:8:\"room-set\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:16:\"property_type_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:16:\"furnishingOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:3;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:11:\"unfurnished\";s:5:\"label\";s:11:\"Unfurnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:3;s:5:\"group\";s:15:\"furnishing_type\";s:3:\"key\";s:11:\"unfurnished\";s:5:\"label\";s:11:\"Unfurnished\";s:4:\"icon\";N;s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"tenantOption\";O:21:\"App\\Models\\RoomOption\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"room_options\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:9:{s:2:\"id\";i:4;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:6:\"anyone\";s:5:\"label\";s:6:\"Anyone\";s:4:\"icon\";N;s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:4;s:5:\"group\";s:11:\"tenant_type\";s:3:\"key\";s:6:\"anyone\";s:5:\"label\";s:6:\"Anyone\";s:4:\"icon\";N;s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-12-21 11:01:23\";s:10:\"updated_at\";s:19:\"2026-12-21 11:01:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:5:\"group\";i:1;s:3:\"key\";i:2;s:5:\"label\";i:3;s:4:\"icon\";i:4;s:10:\"sort_order\";i:5;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-home.sell_rooms.5adb9a4682cd7655cc5ccced92e5a2af', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111314),
('rent-cache-home.sell_rooms.95c53fb123ef636b006c509afc05ef96', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567),
('rent-cache-home.stats.total_areas.9bdd58984cdce3fce045d615394577b9', 'i:1;', 1798113567),
('rent-cache-home.stats.total_areas.bc43f7e60bccbed2408a5abf46870ea5', 'i:0;', 1798111765),
('rent-cache-home.stats.total_owners', 'i:1;', 1798111765),
('rent-cache-home.stats.total_rooms', 'i:5;', 1798111765),
('rent-cache-home.stats.total_users', 'i:0;', 1798111765),
('rent-cache-home.testimonials', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111313),
('rent-cache-home.top_agencies.9bdd58984cdce3fce045d615394577b9', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:52:{s:2:\"id\";i:4;s:4:\"name\";s:11:\"Demo Broker\";s:11:\"agency_name\";s:18:\"Demo Realty Agency\";s:14:\"agency_address\";N;s:10:\"agency_gst\";N;s:14:\"broker_license\";N;s:5:\"email\";s:25:\"broker.demo@apnanest.test\";s:6:\"avatar\";N;s:17:\"email_verified_at\";s:19:\"2026-12-19 10:35:51\";s:8:\"password\";s:60:\"$2y$12$h2Ysu/jXYlo6U.bgXRcmS.aw3MsaAGjTC/tOUrfaZPEY9x9oX7.UG\";s:8:\"provider\";N;s:11:\"provider_id\";N;s:5:\"phone\";s:10:\"9800000002\";s:4:\"city\";N;s:4:\"role\";s:6:\"broker\";s:13:\"admin_role_id\";N;s:4:\"team\";N;s:15:\"is_staff_active\";i:1;s:19:\"last_admin_login_at\";N;s:15:\"force_logout_at\";N;s:13:\"referral_code\";s:8:\"2RXJKD5L\";s:14:\"referred_by_id\";N;s:14:\"wallet_balance\";s:4:\"0.00\";s:12:\"free_unlocks\";i:0;s:11:\"is_verified\";i:1;s:19:\"verification_status\";s:8:\"verified\";s:26:\"broker_verification_status\";s:8:\"approved\";s:18:\"broker_verified_at\";s:19:\"2026-12-19 10:35:51\";s:11:\"verified_at\";s:19:\"2026-12-19 10:35:51\";s:16:\"is_broker_active\";i:1;s:18:\"is_featured_agency\";i:0;s:26:\"featured_agency_expires_at\";N;s:13:\"broker_rating\";s:4:\"5.00\";s:20:\"broker_reviews_count\";i:0;s:18:\"broker_approved_at\";s:19:\"2026-12-19 10:35:51\";s:22:\"broker_rejected_reason\";N;s:21:\"broker_total_listings\";i:0;s:22:\"broker_active_listings\";i:0;s:24:\"broker_featured_listings\";i:0;s:30:\"broker_subscription_expires_at\";N;s:34:\"broker_subscription_listings_limit\";i:0;s:33:\"broker_subscription_listings_used\";i:0;s:10:\"is_blocked\";i:0;s:12:\"block_reason\";N;s:11:\"admin_notes\";N;s:9:\"fcm_token\";N;s:14:\"web_push_token\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"updated_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"deleted_at\";N;s:18:\"active_rooms_count\";i:0;}s:11:\"\0*\0original\";a:52:{s:2:\"id\";i:4;s:4:\"name\";s:11:\"Demo Broker\";s:11:\"agency_name\";s:18:\"Demo Realty Agency\";s:14:\"agency_address\";N;s:10:\"agency_gst\";N;s:14:\"broker_license\";N;s:5:\"email\";s:25:\"broker.demo@apnanest.test\";s:6:\"avatar\";N;s:17:\"email_verified_at\";s:19:\"2026-12-19 10:35:51\";s:8:\"password\";s:60:\"$2y$12$h2Ysu/jXYlo6U.bgXRcmS.aw3MsaAGjTC/tOUrfaZPEY9x9oX7.UG\";s:8:\"provider\";N;s:11:\"provider_id\";N;s:5:\"phone\";s:10:\"9800000002\";s:4:\"city\";N;s:4:\"role\";s:6:\"broker\";s:13:\"admin_role_id\";N;s:4:\"team\";N;s:15:\"is_staff_active\";i:1;s:19:\"last_admin_login_at\";N;s:15:\"force_logout_at\";N;s:13:\"referral_code\";s:8:\"2RXJKD5L\";s:14:\"referred_by_id\";N;s:14:\"wallet_balance\";s:4:\"0.00\";s:12:\"free_unlocks\";i:0;s:11:\"is_verified\";i:1;s:19:\"verification_status\";s:8:\"verified\";s:26:\"broker_verification_status\";s:8:\"approved\";s:18:\"broker_verified_at\";s:19:\"2026-12-19 10:35:51\";s:11:\"verified_at\";s:19:\"2026-12-19 10:35:51\";s:16:\"is_broker_active\";i:1;s:18:\"is_featured_agency\";i:0;s:26:\"featured_agency_expires_at\";N;s:13:\"broker_rating\";s:4:\"5.00\";s:20:\"broker_reviews_count\";i:0;s:18:\"broker_approved_at\";s:19:\"2026-12-19 10:35:51\";s:22:\"broker_rejected_reason\";N;s:21:\"broker_total_listings\";i:0;s:22:\"broker_active_listings\";i:0;s:24:\"broker_featured_listings\";i:0;s:30:\"broker_subscription_expires_at\";N;s:34:\"broker_subscription_listings_limit\";i:0;s:33:\"broker_subscription_listings_used\";i:0;s:10:\"is_blocked\";i:0;s:12:\"block_reason\";N;s:11:\"admin_notes\";N;s:9:\"fcm_token\";N;s:14:\"web_push_token\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"updated_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"deleted_at\";N;s:18:\"active_rooms_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:16:{s:10:\"deleted_at\";s:8:\"datetime\";s:17:\"email_verified_at\";s:8:\"datetime\";s:10:\"is_blocked\";s:7:\"boolean\";s:14:\"wallet_balance\";s:9:\"decimal:2\";s:15:\"is_staff_active\";s:7:\"boolean\";s:19:\"last_admin_login_at\";s:8:\"datetime\";s:15:\"force_logout_at\";s:8:\"datetime\";s:11:\"verified_at\";s:8:\"datetime\";s:18:\"broker_verified_at\";s:8:\"datetime\";s:16:\"is_broker_active\";s:7:\"boolean\";s:18:\"broker_approved_at\";s:8:\"datetime\";s:30:\"broker_subscription_expires_at\";s:8:\"datetime\";s:18:\"is_featured_agency\";s:7:\"boolean\";s:26:\"featured_agency_expires_at\";s:8:\"datetime\";s:13:\"broker_rating\";s:5:\"float\";s:20:\"broker_reviews_count\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"rooms\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:46:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:17:\"email_verified_at\";i:3;s:6:\"avatar\";i:4;s:8:\"password\";i:5;s:5:\"phone\";i:6;s:4:\"city\";i:7;s:4:\"role\";i:8;s:13:\"admin_role_id\";i:9;s:15:\"is_staff_active\";i:10;s:19:\"last_admin_login_at\";i:11;s:14:\"wallet_balance\";i:12;s:12:\"free_unlocks\";i:13;s:11:\"is_verified\";i:14;s:19:\"verification_status\";i:15;s:11:\"verified_at\";i:16;s:10:\"is_blocked\";i:17;s:12:\"block_reason\";i:18;s:11:\"admin_notes\";i:19;s:13:\"referral_code\";i:20;s:14:\"referred_by_id\";i:21;s:9:\"fcm_token\";i:22;s:14:\"web_push_token\";i:23;s:8:\"provider\";i:24;s:11:\"provider_id\";i:25;s:11:\"agency_name\";i:26;s:14:\"agency_address\";i:27;s:10:\"agency_gst\";i:28;s:14:\"broker_license\";i:29;s:26:\"broker_verification_status\";i:30;s:18:\"broker_verified_at\";i:31;s:16:\"is_broker_active\";i:32;s:18:\"broker_approved_at\";i:33;s:22:\"broker_rejected_reason\";i:34;s:21:\"broker_total_listings\";i:35;s:22:\"broker_active_listings\";i:36;s:24:\"broker_featured_listings\";i:37;s:30:\"broker_subscription_expires_at\";i:38;s:34:\"broker_subscription_listings_limit\";i:39;s:33:\"broker_subscription_listings_used\";i:40;s:18:\"is_featured_agency\";i:41;s:26:\"featured_agency_expires_at\";i:42;s:13:\"broker_rating\";i:43;s:20:\"broker_reviews_count\";i:44;s:4:\"team\";i:45;s:15:\"force_logout_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798110567),
('rent-cache-home.top_agencies.bc43f7e60bccbed2408a5abf46870ea5', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:15:\"App\\Models\\User\":37:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:52:{s:2:\"id\";i:4;s:4:\"name\";s:11:\"Demo Broker\";s:11:\"agency_name\";s:18:\"Demo Realty Agency\";s:14:\"agency_address\";N;s:10:\"agency_gst\";N;s:14:\"broker_license\";N;s:5:\"email\";s:25:\"broker.demo@apnanest.test\";s:6:\"avatar\";N;s:17:\"email_verified_at\";s:19:\"2026-12-19 10:35:51\";s:8:\"password\";s:60:\"$2y$12$h2Ysu/jXYlo6U.bgXRcmS.aw3MsaAGjTC/tOUrfaZPEY9x9oX7.UG\";s:8:\"provider\";N;s:11:\"provider_id\";N;s:5:\"phone\";s:10:\"9800000002\";s:4:\"city\";N;s:4:\"role\";s:6:\"broker\";s:13:\"admin_role_id\";N;s:4:\"team\";N;s:15:\"is_staff_active\";i:1;s:19:\"last_admin_login_at\";N;s:15:\"force_logout_at\";N;s:13:\"referral_code\";s:8:\"2RXJKD5L\";s:14:\"referred_by_id\";N;s:14:\"wallet_balance\";s:4:\"0.00\";s:12:\"free_unlocks\";i:0;s:11:\"is_verified\";i:1;s:19:\"verification_status\";s:8:\"verified\";s:26:\"broker_verification_status\";s:8:\"approved\";s:18:\"broker_verified_at\";s:19:\"2026-12-19 10:35:51\";s:11:\"verified_at\";s:19:\"2026-12-19 10:35:51\";s:16:\"is_broker_active\";i:1;s:18:\"is_featured_agency\";i:0;s:26:\"featured_agency_expires_at\";N;s:13:\"broker_rating\";s:4:\"5.00\";s:20:\"broker_reviews_count\";i:0;s:18:\"broker_approved_at\";s:19:\"2026-12-19 10:35:51\";s:22:\"broker_rejected_reason\";N;s:21:\"broker_total_listings\";i:0;s:22:\"broker_active_listings\";i:0;s:24:\"broker_featured_listings\";i:0;s:30:\"broker_subscription_expires_at\";N;s:34:\"broker_subscription_listings_limit\";i:0;s:33:\"broker_subscription_listings_used\";i:0;s:10:\"is_blocked\";i:0;s:12:\"block_reason\";N;s:11:\"admin_notes\";N;s:9:\"fcm_token\";N;s:14:\"web_push_token\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"updated_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"deleted_at\";N;s:18:\"active_rooms_count\";i:0;}s:11:\"\0*\0original\";a:52:{s:2:\"id\";i:4;s:4:\"name\";s:11:\"Demo Broker\";s:11:\"agency_name\";s:18:\"Demo Realty Agency\";s:14:\"agency_address\";N;s:10:\"agency_gst\";N;s:14:\"broker_license\";N;s:5:\"email\";s:25:\"broker.demo@apnanest.test\";s:6:\"avatar\";N;s:17:\"email_verified_at\";s:19:\"2026-12-19 10:35:51\";s:8:\"password\";s:60:\"$2y$12$h2Ysu/jXYlo6U.bgXRcmS.aw3MsaAGjTC/tOUrfaZPEY9x9oX7.UG\";s:8:\"provider\";N;s:11:\"provider_id\";N;s:5:\"phone\";s:10:\"9800000002\";s:4:\"city\";N;s:4:\"role\";s:6:\"broker\";s:13:\"admin_role_id\";N;s:4:\"team\";N;s:15:\"is_staff_active\";i:1;s:19:\"last_admin_login_at\";N;s:15:\"force_logout_at\";N;s:13:\"referral_code\";s:8:\"2RXJKD5L\";s:14:\"referred_by_id\";N;s:14:\"wallet_balance\";s:4:\"0.00\";s:12:\"free_unlocks\";i:0;s:11:\"is_verified\";i:1;s:19:\"verification_status\";s:8:\"verified\";s:26:\"broker_verification_status\";s:8:\"approved\";s:18:\"broker_verified_at\";s:19:\"2026-12-19 10:35:51\";s:11:\"verified_at\";s:19:\"2026-12-19 10:35:51\";s:16:\"is_broker_active\";i:1;s:18:\"is_featured_agency\";i:0;s:26:\"featured_agency_expires_at\";N;s:13:\"broker_rating\";s:4:\"5.00\";s:20:\"broker_reviews_count\";i:0;s:18:\"broker_approved_at\";s:19:\"2026-12-19 10:35:51\";s:22:\"broker_rejected_reason\";N;s:21:\"broker_total_listings\";i:0;s:22:\"broker_active_listings\";i:0;s:24:\"broker_featured_listings\";i:0;s:30:\"broker_subscription_expires_at\";N;s:34:\"broker_subscription_listings_limit\";i:0;s:33:\"broker_subscription_listings_used\";i:0;s:10:\"is_blocked\";i:0;s:12:\"block_reason\";N;s:11:\"admin_notes\";N;s:9:\"fcm_token\";N;s:14:\"web_push_token\";N;s:14:\"remember_token\";N;s:10:\"created_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"updated_at\";s:19:\"2026-12-19 10:35:52\";s:10:\"deleted_at\";N;s:18:\"active_rooms_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:16:{s:10:\"deleted_at\";s:8:\"datetime\";s:17:\"email_verified_at\";s:8:\"datetime\";s:10:\"is_blocked\";s:7:\"boolean\";s:14:\"wallet_balance\";s:9:\"decimal:2\";s:15:\"is_staff_active\";s:7:\"boolean\";s:19:\"last_admin_login_at\";s:8:\"datetime\";s:15:\"force_logout_at\";s:8:\"datetime\";s:11:\"verified_at\";s:8:\"datetime\";s:18:\"broker_verified_at\";s:8:\"datetime\";s:16:\"is_broker_active\";s:7:\"boolean\";s:18:\"broker_approved_at\";s:8:\"datetime\";s:30:\"broker_subscription_expires_at\";s:8:\"datetime\";s:18:\"is_featured_agency\";s:7:\"boolean\";s:26:\"featured_agency_expires_at\";s:8:\"datetime\";s:13:\"broker_rating\";s:5:\"float\";s:20:\"broker_reviews_count\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"rooms\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:2:{i:0;s:8:\"password\";i:1;s:14:\"remember_token\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:46:{i:0;s:4:\"name\";i:1;s:5:\"email\";i:2;s:17:\"email_verified_at\";i:3;s:6:\"avatar\";i:4;s:8:\"password\";i:5;s:5:\"phone\";i:6;s:4:\"city\";i:7;s:4:\"role\";i:8;s:13:\"admin_role_id\";i:9;s:15:\"is_staff_active\";i:10;s:19:\"last_admin_login_at\";i:11;s:14:\"wallet_balance\";i:12;s:12:\"free_unlocks\";i:13;s:11:\"is_verified\";i:14;s:19:\"verification_status\";i:15;s:11:\"verified_at\";i:16;s:10:\"is_blocked\";i:17;s:12:\"block_reason\";i:18;s:11:\"admin_notes\";i:19;s:13:\"referral_code\";i:20;s:14:\"referred_by_id\";i:21;s:9:\"fcm_token\";i:22;s:14:\"web_push_token\";i:23;s:8:\"provider\";i:24;s:11:\"provider_id\";i:25;s:11:\"agency_name\";i:26;s:14:\"agency_address\";i:27;s:10:\"agency_gst\";i:28;s:14:\"broker_license\";i:29;s:26:\"broker_verification_status\";i:30;s:18:\"broker_verified_at\";i:31;s:16:\"is_broker_active\";i:32;s:18:\"broker_approved_at\";i:33;s:22:\"broker_rejected_reason\";i:34;s:21:\"broker_total_listings\";i:35;s:22:\"broker_active_listings\";i:36;s:24:\"broker_featured_listings\";i:37;s:30:\"broker_subscription_expires_at\";i:38;s:34:\"broker_subscription_listings_limit\";i:39;s:33:\"broker_subscription_listings_used\";i:40;s:18:\"is_featured_agency\";i:41;s:26:\"featured_agency_expires_at\";i:42;s:13:\"broker_rating\";i:43;s:20:\"broker_reviews_count\";i:44;s:4:\"team\";i:45;s:15:\"force_logout_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:19:\"\0*\0authPasswordName\";s:8:\"password\";s:20:\"\0*\0rememberTokenName\";s:14:\"remember_token\";s:14:\"\0*\0accessToken\";N;s:16:\"\0*\0forceDeleting\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111314),
('rent-cache-popular_localities_bhopal', 'a:10:{i:0;s:15:\"MP Nagar Zone 1\";i:1;s:12:\"DB City Mall\";i:2;s:23:\"Rani Kamalapati Station\";i:3;s:12:\"Arera Colony\";i:4;s:16:\"10 Number Market\";i:5;s:13:\"Bittan Market\";i:6;s:10:\"Kolar Road\";i:7;s:18:\"Sarvadharam Colony\";i:8;s:12:\"AIIMS Bhopal\";i:9;s:18:\"Indrapuri Sector C\";}', 1798111169),
('rent-cache-popular_localities_indore', 'a:0:{}', 1798112514),
('rent-cache-property-types.active', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:9:{i:0;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Flat\";s:4:\"slug\";s:4:\"flat\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:4;s:4:\"name\";s:5:\"House\";s:4:\"slug\";s:5:\"house\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:4;s:4:\"name\";s:5:\"House\";s:4:\"slug\";s:5:\"house\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:6;s:4:\"name\";s:6:\"Office\";s:4:\"slug\";s:6:\"office\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:6;s:4:\"name\";s:6:\"Office\";s:4:\"slug\";s:6:\"office\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:2;s:4:\"name\";s:2:\"PG\";s:4:\"slug\";s:2:\"pg\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:2;s:4:\"name\";s:2:\"PG\";s:4:\"slug\";s:2:\"pg\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:9;s:4:\"name\";s:11:\"Plot / Land\";s:4:\"slug\";s:9:\"plot-land\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:9;s:4:\"name\";s:11:\"Plot / Land\";s:4:\"slug\";s:9:\"plot-land\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:1;s:4:\"name\";s:4:\"Room\";s:4:\"slug\";s:4:\"room\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:5;s:4:\"name\";s:4:\"Shop\";s:4:\"slug\";s:4:\"shop\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:5;s:4:\"name\";s:4:\"Shop\";s:4:\"slug\";s:4:\"shop\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:7;s:4:\"name\";s:8:\"Showroom\";s:4:\"slug\";s:8:\"showroom\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:7;s:4:\"name\";s:8:\"Showroom\";s:4:\"slug\";s:8:\"showroom\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:23:\"App\\Models\\PropertyType\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:14:\"property_types\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:3:{s:2:\"id\";i:8;s:4:\"name\";s:9:\"Warehouse\";s:4:\"slug\";s:9:\"warehouse\";}s:11:\"\0*\0original\";a:3:{s:2:\"id\";i:8;s:4:\"name\";s:9:\"Warehouse\";s:4:\"slug\";s:9:\"warehouse\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1798111765),
('rent-cache-public_property_category_ids', 'a:32:{i:0;i:3;i:1;i:2;i:2;i:1;i:3;i:4;i:4;i:6;i:5;i:5;i:6;i:8;i:7;i:7;i:8;i:9;i:9;i:10;i:10;i:11;i:11;i:14;i:12;i:12;i:13;i:13;i:14;i:17;i:15;i:18;i:16;i:16;i:17;i:19;i:18;i:15;i:19;i:21;i:20;i:22;i:21;i:20;i:22;i:23;i:23;i:25;i:24;i:24;i:25;i:27;i:26;i:28;i:27;i:26;i:28;i:31;i:29;i:30;i:30;i:32;i:31;i:29;}', 1798110988),
('rent-cache-rooms.filter-stats:9bdd58984cdce3fce045d615394577b9', 'a:6:{s:20:\"property_type_counts\";a:3:{i:1;i:2;i:2;i:1;i:3;i:2;}s:24:\"property_category_counts\";a:5:{i:1;i:1;i:3;i:1;i:4;i:1;i:8;i:1;i:9;i:1;}s:11:\"rent_bounds\";O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:8:\"min_rent\";i:5500;s:8:\"max_rent\";i:15000;}s:11:\"\0*\0original\";a:2:{s:8:\"min_rent\";i:5500;s:8:\"max_rent\";i:15000;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}s:12:\"price_bounds\";O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:9:\"min_price\";N;s:9:\"max_price\";N;}s:11:\"\0*\0original\";a:2:{s:9:\"min_price\";N;s:9:\"max_price\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}s:18:\"tenant_type_counts\";a:4:{i:4;i:1;i:5;i:2;i:6;i:1;i:8;i:1;}s:17:\"furnishing_counts\";a:3:{i:1;i:2;i:2;i:2;i:3;i:1;}}', 1798109668),
('rent-cache-rooms.filter-stats:bc43f7e60bccbed2408a5abf46870ea5', 'a:6:{s:20:\"property_type_counts\";a:0:{}s:24:\"property_category_counts\";a:0:{}s:11:\"rent_bounds\";O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:8:\"min_rent\";N;s:8:\"max_rent\";N;}s:11:\"\0*\0original\";a:2:{s:8:\"min_rent\";N;s:8:\"max_rent\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}s:12:\"price_bounds\";O:15:\"App\\Models\\Room\":34:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"rooms\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:9:\"min_price\";N;s:9:\"max_price\";N;}s:11:\"\0*\0original\";a:2:{s:9:\"min_price\";N;s:9:\"max_price\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:13:{s:11:\"is_featured\";s:7:\"boolean\";s:16:\"listing_fee_paid\";s:7:\"boolean\";s:18:\"hide_exact_address\";s:7:\"boolean\";s:9:\"area_sqft\";s:9:\"decimal:2\";s:5:\"price\";s:7:\"integer\";s:6:\"photos\";s:5:\"array\";s:9:\"amenities\";s:5:\"array\";s:9:\"landmarks\";s:5:\"array\";s:8:\"features\";s:5:\"array\";s:10:\"expires_at\";s:8:\"datetime\";s:11:\"approved_at\";s:8:\"datetime\";s:12:\"published_at\";s:8:\"datetime\";s:10:\"deleted_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:48:{i:0;s:4:\"slug\";i:1;s:7:\"user_id\";i:2;s:5:\"title\";i:3;s:11:\"description\";i:4;s:4:\"type\";i:5;s:16:\"property_type_id\";i:6;s:20:\"property_category_id\";i:7;s:19:\"room_type_option_id\";i:8;s:20:\"furnishing_option_id\";i:9;s:16:\"tenant_option_id\";i:10;s:9:\"amenities\";i:11;s:7:\"purpose\";i:12;s:4:\"rent\";i:13;s:5:\"price\";i:14;s:7:\"deposit\";i:15;s:9:\"area_sqft\";i:16;s:17:\"possession_status\";i:17;s:14:\"ownership_type\";i:18;s:4:\"city\";i:19;s:5:\"state\";i:20;s:7:\"country\";i:21;s:7:\"address\";i:22;s:18:\"hide_exact_address\";i:23;s:8:\"latitude\";i:24;s:9:\"longitude\";i:25;s:17:\"availability_from\";i:26;s:6:\"status\";i:27;s:14:\"listing_status\";i:28;s:9:\"video_url\";i:29;s:5:\"video\";i:30;s:5:\"photo\";i:31;s:6:\"photos\";i:32;s:9:\"landmarks\";i:33;s:11:\"is_featured\";i:34;s:16:\"listing_fee_paid\";i:35;s:18:\"listing_payment_id\";i:36;s:12:\"listing_type\";i:37;s:9:\"listed_by\";i:38;s:10:\"broker_fee\";i:39;s:9:\"broker_id\";i:40;s:9:\"colony_id\";i:41;s:10:\"expires_at\";i:42;s:17:\"moderation_status\";i:43;s:15:\"moderation_note\";i:44;s:8:\"features\";i:45;s:11:\"approved_by\";i:46;s:11:\"approved_at\";i:47;s:12:\"published_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}s:16:\"\0*\0forceDeleting\";b:0;}s:18:\"tenant_type_counts\";a:0:{}s:17:\"furnishing_counts\";a:0:{}}', 1798111014),
('rent-cache-rooms.top-localities:9bdd58984cdce3fce045d615394577b9', 'a:8:{i:0;s:15:\"MP Nagar Zone 1\";i:1;s:12:\"DB City Mall\";i:2;s:23:\"Rani Kamalapati Station\";i:3;s:12:\"Arera Colony\";i:4;s:16:\"10 Number Market\";i:5;s:13:\"Bittan Market\";i:6;s:10:\"Kolar Road\";i:7;s:18:\"Sarvadharam Colony\";}', 1798109968),
('rent-cache-rooms.top-localities:bc43f7e60bccbed2408a5abf46870ea5', 'a:0:{}', 1798111314),
('rent-cache-settings.all', 'a:100:{s:16:\"referral_enabled\";s:1:\"0\";s:14:\"wallet_enabled\";s:1:\"0\";s:13:\"promo_enabled\";s:1:\"0\";s:19:\"module_rent_enabled\";s:1:\"1\";s:11:\"listing_fee\";s:3:\"199\";s:12:\"featured_fee\";s:2:\"99\";s:10:\"unlock_fee\";s:2:\"49\";s:19:\"listing_fee_enabled\";s:1:\"0\";s:18:\"unlock_fee_enabled\";s:1:\"0\";s:19:\"module_sell_enabled\";s:1:\"0\";s:23:\"module_colonies_enabled\";s:1:\"0\";s:21:\"dual_approval_enabled\";s:1:\"1\";s:12:\"website_name\";s:8:\"ApnaNest\";s:13:\"contact_phone\";N;s:13:\"contact_email\";N;s:15:\"company_address\";N;s:14:\"business_hours\";N;s:13:\"primary_color\";s:7:\"#14181F\";s:15:\"secondary_color\";s:7:\"#C8A45D\";s:12:\"facebook_url\";N;s:11:\"twitter_url\";N;s:13:\"instagram_url\";N;s:12:\"linkedin_url\";N;s:18:\"default_hero_image\";s:47:\"default_hero/apnanest_luxury_hero_1920x600.webp\";s:17:\"maintenance_title\";s:38:\"Website is currently under maintenance\";s:19:\"maintenance_message\";s:55:\"We are improving your experience and will be back soon.\";s:24:\"maintenance_reopening_at\";N;s:16:\"maintenance_mode\";s:1:\"0\";s:20:\"registration_enabled\";s:1:\"1\";s:13:\"login_enabled\";s:1:\"1\";s:20:\"guest_access_enabled\";s:1:\"1\";s:20:\"new_listings_enabled\";s:1:\"1\";s:24:\"property_listing_enabled\";s:1:\"1\";s:24:\"property_enquiry_enabled\";s:1:\"1\";s:22:\"contact_unlock_enabled\";s:1:\"1\";s:20:\"subscription_enabled\";s:1:\"1\";s:16:\"payments_enabled\";s:1:\"1\";s:19:\"owner_panel_enabled\";s:1:\"0\";s:20:\"owner_module_enabled\";s:1:\"0\";s:18:\"user_panel_enabled\";s:1:\"1\";s:18:\"mobile_api_enabled\";s:1:\"1\";s:21:\"broker_module_enabled\";s:1:\"0\";s:18:\"registration_image\";s:39:\"settings/apnanest_register_900x1100.jpg\";s:16:\"auth_modal_image\";s:36:\"settings/apnanest_login_900x1100.jpg\";s:9:\"mail_host\";s:14:\"smtp.gmail.com\";s:9:\"mail_port\";s:3:\"587\";s:13:\"mail_username\";s:22:\"gannoterohit@gmail.com\";s:13:\"mail_password\";s:16:\"givgjruxpthlehjy\";s:27:\"colony_owner_module_enabled\";s:1:\"0\";s:16:\"theme_bg_primary\";s:7:\"#FAF9F6\";s:23:\"theme_surface_secondary\";s:7:\"#FFFFFF\";s:20:\"theme_dark_secondary\";s:7:\"#1E242D\";s:18:\"theme_accent_hover\";s:7:\"#B5914B\";s:18:\"theme_text_primary\";s:7:\"#14181F\";s:20:\"theme_text_secondary\";s:7:\"#5A626E\";s:18:\"theme_text_on_dark\";s:7:\"#FAF9F6\";s:19:\"theme_border_subtle\";s:7:\"#E6E2D8\";s:26:\"theme_status_verified_text\";s:7:\"#2F6F4E\";s:24:\"theme_status_verified_bg\";s:7:\"#EBF5EF\";s:22:\"cookie_consent_enabled\";s:1:\"1\";s:21:\"cookie_banner_heading\";s:33:\"Your Privacy & Cookie Preferences\";s:25:\"cookie_banner_description\";s:163:\"We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.\";s:18:\"cookie_accept_text\";s:10:\"Accept All\";s:18:\"cookie_reject_text\";s:20:\"Reject Non-Essential\";s:21:\"cookie_customize_text\";s:21:\"Customize Preferences\";s:16:\"cookie_save_text\";s:19:\"Save My Preferences\";s:17:\"cookie_policy_url\";s:14:\"/cookie-policy\";s:19:\"cookie_consent_days\";s:3:\"180\";s:21:\"cookie_policy_version\";s:3:\"1.0\";s:24:\"cookie_policy_updated_at\";s:10:\"2026-12-24\";s:19:\"cookie_policy_intro\";s:187:\"This Cookie Policy explains how RoomRental uses cookies and similar browser storage technologies when you visit our website, browse rental or sale listings, or interact with our services.\";s:11:\"faq_content\";s:2198:\"[{\"question\":\"How do I schedule a property visit?\",\"answer\":\"Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.\"},{\"question\":\"Are utilities included in the monthly rent?\",\"answer\":\"Utility inclusion varies by property. Check the property description and amenities section or confirm electricity and water terms during your visit.\"},{\"question\":\"Should I pay advance money before visiting?\",\"answer\":\"Never pay any token money, visit charges, gate pass fees, or security deposit before physically inspecting the property.\"},{\"question\":\"How is property verification handled?\",\"answer\":\"Listings go through manual moderation for accurate rent, deposit, location, photos, and availability before appearing live on the platform.\"},{\"question\":\"Do I have to pay brokerage on direct listings?\",\"answer\":\"No. Verified direct listings let you connect directly with property owners or our team with zero hidden brokerage charges.\"},{\"question\":\"What documents do I need for a rental agreement?\",\"answer\":\"Usually a valid government photo ID (Aadhaar\\/PAN\\/Passport), passport-size photos, and college or employment proof if requested by the landlord.\"},{\"question\":\"How much security deposit is usually required?\",\"answer\":\"For single rooms and PGs, deposits are commonly equal to 1 month of rent. For 1BHK\\/2BHK flats, deposits typically range between 1 and 2 months of rent.\"},{\"question\":\"What if a listing looks outdated or already rented?\",\"answer\":\"Use the Report Listing button on the property detail page or contact our support team so we can quickly verify and update its availability.\"},{\"question\":\"How does contact unlock work if a payment fails?\",\"answer\":\"If an amount is debited due to a network error without unlocking the contact, it is auto-reversed by your bank or payment gateway within 5\\u20137 business days. You can also share your transaction ID with support.\"},{\"question\":\"What is the typical notice period before vacating?\",\"answer\":\"Most residential rentals require 30 days written notice before moving out to ensure a smooth deposit settlement. Always confirm the exact notice period in your rental agreement.\"}]\";s:21:\"home_hero_trust_items\";s:62:\"100% Verified Properties\nZero Hidden Fees\nDirect Owner Contact\";s:17:\"home_budget_title\";s:27:\"Shop by your monthly budget\";s:20:\"home_budget_subtitle\";s:40:\"Find properties in your ideal price tier\";s:14:\"home_hiw_title\";s:30:\"How it works in 3 simple steps\";s:14:\"home_faq_title\";s:26:\"Frequently asked questions\";s:14:\"home_cta_title\";s:28:\"Ready to find your next home\";s:17:\"home_cta_subtitle\";s:100:\"Discover curated living spaces on RoomRental with honest details, real photos, and direct enquiries.\";s:21:\"home_cta_primary_text\";s:15:\"Explore Rentals\";s:23:\"home_cta_secondary_text\";s:14:\"Explore on Map\";s:16:\"home_why_enabled\";s:1:\"1\";s:14:\"home_why_title\";s:28:\"Built for stress-free moving\";s:17:\"home_why_subtitle\";s:62:\"Transparent, direct, and verified renting without broker spam.\";s:16:\"hiw_hero_eyebrow\";s:28:\"Simple & Transparent Renting\";s:14:\"hiw_hero_title\";s:20:\"How RoomRental Works\";s:18:\"hiw_hero_highlight\";s:20:\"For Verified Rentals\";s:20:\"hiw_hero_description\";s:120:\"Discover verified rooms, PGs, and flats with clear pricing, real photos, and direct enquiries — zero brokerage hassle.\";s:24:\"hiw_primary_button_label\";s:14:\"Browse Rentals\";s:26:\"hiw_secondary_button_label\";s:14:\"Explore on Map\";s:18:\"hiw_seeker_eyebrow\";s:22:\"For Tenants & Students\";s:16:\"hiw_seeker_title\";s:42:\"Find & Move Into Your Next Home in 3 Steps\";s:22:\"hiw_seeker_description\";s:106:\"Filter by city, locality, and monthly budget, inspect in person, and finalize directly with peace of mind.\";s:17:\"hiw_owner_eyebrow\";s:19:\"For Property Owners\";s:15:\"hiw_owner_title\";s:38:\"List & Rent Out Your Property Smoothly\";s:21:\"hiw_owner_description\";s:93:\"Submit accurate property details and real photos to reach genuine tenants without spam calls.\";s:22:\"hiw_owner_button_label\";s:12:\"Contact Team\";s:16:\"hiw_safety_title\";s:23:\"Your Safety Comes First\";s:22:\"hiw_safety_description\";s:163:\"Always inspect properties physically during daylight hours, pay only via traceable UPI/bank transfer after verification, and sign a clear written rental agreement.\";s:23:\"hiw_safety_button_label\";s:16:\"Read Safety Tips\";}', 1798111352);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('rent-cache-site.sitemap.xml', 's:7810:\"<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\"\n        xmlns:image=\"http://www.google.com/schemas/sitemap-image/1.1\">\n  <url>\n    <loc>http://localhost/rent</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>daily</changefreq>\n    <priority>1.0</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>daily</changefreq>\n    <priority>0.9</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/sitemap</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.4</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/contact-us</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/cookie-policy</loc>\n    <lastmod>2026-12-24T00:00:00+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.4</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/privacy-policy</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/about-us</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/terms-and-conditions</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/safety-tips</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/refund-policy</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/rental-guide</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/disclaimer</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/help-center</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/page/listing-guidelines</loc>\n    <lastmod>2026-12-24T09:50:33+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.5</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/indore</loc>\n    <lastmod>2026-12-21T11:01:22+00:00</lastmod>\n    <changefreq>daily</changefreq>\n    <priority>0.8</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/bhopal</loc>\n    <lastmod>2026-12-21T11:01:24+00:00</lastmod>\n    <changefreq>daily</changefreq>\n    <priority>0.8</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.7</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/complete-guide-to-finding-a-safe-room-for-rent-in-bhopal</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/mp-nagar-vs-arera-colony-best-area-to-live-in-bhopal</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/10-essential-questions-to-ask-a-landlord-before-renting</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/security-deposit-rules-every-tenant-should-know</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/single-room-vs-pg-vs-1bhk-which-rental-suits-you-best</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/how-to-save-money-on-your-monthly-rent-without-compromising-safety</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/rental-agreement-checklist-clauses-you-must-read-carefully</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/best-family-friendly-neighborhoods-to-rent-a-2bhk-in-bhopal</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/smart-interior-tips-to-make-a-rented-room-feel-like-home</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/blog/moving-day-checklist-shift-into-your-new-rental-stress-free</loc>\n    <lastmod>2026-12-24T09:47:26+00:00</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms/spacious-single-room-near-mp-nagar-zone-1</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n    <image:image>\n      <image:loc>http://localhost/rent/public/storage/rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg</image:loc>\n      <image:title>Spacious Single Room near MP Nagar Zone 1</image:title>\n    </image:image>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms/fully-furnished-1bhk-flat-in-arera-colony</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n    <image:image>\n      <image:loc>http://localhost/rent/public/storage/rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg</image:loc>\n      <image:title>Fully Furnished 1BHK Flat in Arera Colony</image:title>\n    </image:image>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms/comfortable-2bhk-family-flat-in-kolar-road</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n    <image:image>\n      <image:loc>http://localhost/rent/public/storage/rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg</image:loc>\n      <image:title>Comfortable 2BHK Family Flat in Kolar Road</image:title>\n    </image:image>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms/independent-room-set-near-indrapuri-sector-c</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n    <image:image>\n      <image:loc>http://localhost/rent/public/storage/rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg</image:loc>\n      <image:title>Independent Room Set near Indrapuri Sector C</image:title>\n    </image:image>\n  </url>\n  <url>\n    <loc>http://localhost/rent/rooms/safe-clean-boys-pg-room-in-shahpura</loc>\n    <lastmod>2026-12-24T06:19:43+00:00</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n    <image:image>\n      <image:loc>http://localhost/rent/public/storage/rooms/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg</image:loc>\n      <image:title>Safe &amp; Clean Boys PG Room in Shahpura</image:title>\n    </image:image>\n  </url>\n</urlset>\n\";', 1798114316);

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
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `hero_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`hero_images`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `slug`, `state`, `image_url`, `hero_images`, `is_active`, `is_default`, `latitude`, `longitude`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Indore', 'indore', 'Madhya Pradesh', NULL, NULL, 1, 1, 22.7196000, 75.8577000, 1, '2026-12-21 05:31:22', '2026-12-21 05:31:22'),
(2, 'Bhopal', 'bhopal', 'Madhya Pradesh', NULL, NULL, 1, 0, 23.2599000, 77.4126000, 2, '2026-12-21 05:31:22', '2026-12-21 05:31:24'),
(3, 'Mumbai', 'mumbai', 'Maharashtra', NULL, NULL, 0, 0, 19.0760000, 72.8777000, 3, '2026-12-21 05:31:22', '2026-12-21 05:31:22'),
(4, 'Pune', 'pune', 'Maharashtra', NULL, NULL, 0, 0, 18.5204000, 73.8567000, 4, '2026-12-21 05:31:22', '2026-12-21 05:31:22'),
(5, 'Delhi', 'delhi', 'Delhi', NULL, NULL, 0, 0, 28.7041000, 77.1025000, 5, '2026-12-21 05:31:22', '2026-12-21 05:31:22'),
(6, 'Bangalore', 'bangalore', 'Karnataka', NULL, NULL, 0, 0, 12.9716000, 77.5946000, 6, '2026-12-21 05:31:22', '2026-12-21 05:31:22'),
(7, 'Hyderabad', 'hyderabad', 'Telangana', NULL, NULL, 0, 0, 17.3850000, 78.4867000, 7, '2026-12-21 05:31:22', '2026-12-21 05:31:22');

-- --------------------------------------------------------

--
-- Table structure for table `city_alerts`
--

CREATE TABLE `city_alerts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `city` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `template` varchar(255) NOT NULL DEFAULT 'default',
  `category` varchar(50) NOT NULL DEFAULT 'legal',
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `title`, `slug`, `content`, `seo_title`, `meta_description`, `status`, `sort_order`, `template`, `category`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'Privacy Policy', 'privacy-policy', '<p>At <strong>RoomRental</strong>, we respect your privacy and are committed to safeguarding personal information shared while browsing verified rooms, PGs, flats, or managing listings.</p>\n<h2>1. Information We Collect</h2>\n<ul>\n    <li><strong>Account Details:</strong> Name, email address, and phone number when you register, sign in, or submit an enquiry.</li>\n    <li><strong>Property &amp; Search Preferences:</strong> Selected city, saved favourites, filters, and recently viewed listings.</li>\n    <li><strong>Transaction Records:</strong> Payment status and invoice references when using paid platform features (card/UPI credentials are handled securely by the payment gateway).</li>\n    <li><strong>Essential &amp; Optional Cookies:</strong> Technical cookies for login/CSRF security, plus optional cookies only with your explicit consent.</li>\n</ul>\n<h2>2. How We Use Your Information</h2>\n<ul>\n    <li>To display relevant verified rental listings in your chosen city.</li>\n    <li>To connect seekers directly with property hosts and process contact unlocks or enquiries.</li>\n    <li>To prevent fraud, duplicate spam submissions, and unauthorized access.</li>\n    <li>To provide customer support and essential service updates.</li>\n</ul>\n<h2>3. Data Protection &amp; Sharing</h2>\n<p>We do not sell your personal contact information to third-party telemarketers. Contact details are shared only when you explicitly unlock a listing, submit an enquiry, or when required by law.</p>\n<h2>4. Your Choices &amp; Rights</h2>\n<p>You can update your profile, delete saved items, manage optional cookies anytime from <strong>Cookie Settings</strong> in the footer, or request account assistance through our Contact Us page.</p>\n<h2>5. Policy Updates</h2>\n<p>We may update this Privacy Policy periodically as platform features evolve. Continued use of RoomRental after updates indicates acceptance of the revised policy.</p>', 'Privacy Policy | RoomRental', 'Read how RoomRental collects, uses, protects, and manages your personal information when browsing or listing properties.', 'published', 1, 'default', 'legal', 1, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(2, 'Terms & Conditions', 'terms-and-conditions', '<p>Welcome to <strong>RoomRental</strong>. By accessing or using our website and services, you agree to comply with these Terms &amp; Conditions.</p>\n<h2>1. Platform Role</h2>\n<p>RoomRental provides a digital discovery platform connecting property seekers with verified listings and property representatives. Unless explicitly stated otherwise, RoomRental is not a party to rental agreements executed between users and property owners.</p>\n<h2>2. User Accounts &amp; Conduct</h2>\n<ul>\n    <li>You must provide accurate information when creating an account or submitting enquiries.</li>\n    <li>You are responsible for maintaining the confidentiality of your login credentials.</li>\n    <li>Fraudulent listings, harassment, scraping, or misuse of contact information will result in immediate account suspension.</li>\n</ul>\n<h2>3. Listing Accuracy &amp; Verification</h2>\n<p>While listings undergo moderation checks before going live, availability, rent amounts, and house rules can change. Always inspect any property physically and confirm terms in a written agreement before paying any deposit or token amount.</p>\n<h2>4. Payments &amp; Fees</h2>\n<p>Any applicable listing fee, subscription plan, or contact unlock fee is clearly displayed before checkout and processed via secure payment gateways.</p>\n<h2>5. Limitation of Liability</h2>\n<p>RoomRental is not liable for indirect losses, disputes between tenants and landlords, or unauthorized offline payments made prior to physical inspection.</p>\n<h2>6. Contact</h2>\n<p>For questions regarding these terms, reach out through our Contact Us page.</p>', 'Terms & Conditions | RoomRental', 'Terms governing use of RoomRental, property listings, enquiries, contact unlocks, and account responsibilities.', 'published', 2, 'default', 'legal', 1, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(3, 'Refund & Cancellation Policy', 'refund-policy', '<p>This Refund &amp; Cancellation Policy outlines how RoomRental handles payments made for optional digital services such as contact unlocks, featured listings, or subscription plans.</p>\n<h2>1. Contact Unlock &amp; Digital Services</h2>\n<p>Once a verified owner/property contact is successfully unlocked and revealed, the service is considered delivered and is generally non-refundable.</p>\n<h2>2. Failed or Duplicate Payments</h2>\n<ul>\n    <li>If an amount is debited from your bank/UPI account due to a network error without unlocking the service, it is typically auto-reversed by your bank or payment gateway within 5–7 business days.</li>\n    <li>For duplicate successful charges on the same item, contact support with your transaction ID for manual review and refund processing.</li>\n</ul>\n<h2>3. How to Request Support</h2>\n<p>Email your registered email address, payment ID, and issue summary through our Contact Us page. Our support team reviews eligible refund claims within 2–3 business days.</p>', 'Refund & Cancellation Policy | RoomRental', 'Understand refund eligibility, failed payment handling, and cancellation terms for paid services on RoomRental.', 'published', 3, 'default', 'legal', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(4, 'Disclaimer', 'disclaimer', '<p>All property details, monthly rent figures, deposit terms, floor areas, amenities, and photographs published on <strong>RoomRental</strong> are provided for informational purposes only.</p>\n<h2>Independent Verification</h2>\n<p>Prospective tenants and buyers are strongly advised to independently verify property ownership documents, exact measurements, utility charges, local regulations, and physical condition before entering into any financial commitment or rental agreement.</p>\n<h2>No Offline Payment Endorsement</h2>\n<p>RoomRental never asks users to pay visit charges, gate passes, or token advances before visiting a property in person.</p>\n<h2>External Links</h2>\n<p>Pages may occasionally link to external map services or reference websites. RoomRental does not control or guarantee the accuracy of third-party sites.</p>', 'Disclaimer | RoomRental', 'Important legal disclaimer regarding property information, pricing, images, and third-party links on RoomRental.', 'published', 4, 'default', 'legal', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(5, 'Listing Guidelines', 'listing-guidelines', '<p>To keep <strong>RoomRental</strong> trustworthy and spam-free, every submitted property listing must follow these quality guidelines before approval.</p>\n<h2>Required Standards</h2>\n<ul>\n    <li><strong>Genuine Photos:</strong> Upload clear, recent images of the actual property — watermarked or misleading stock photos are rejected.</li>\n    <li><strong>Honest Pricing:</strong> Mention accurate monthly rent, security deposit, and maintenance charges transparently.</li>\n    <li><strong>Exact Location:</strong> Select the correct city and primary locality/landmark.</li>\n    <li><strong>No Duplicate Posts:</strong> Do not post identical properties repeatedly to manipulate search results.</li>\n</ul>\n<p>Listings that violate these guidelines may be paused, rejected with feedback, or removed permanently.</p>', 'Listing Guidelines | RoomRental', 'Quality, accuracy, and photography guidelines for posting verified rental listings on RoomRental.', 'published', 5, 'default', 'legal', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(6, 'About Us', 'about-us', '<p><strong>RoomRental</strong> was built with a simple goal: making the search for a clean, safe, and fairly priced rental home straightforward and transparent.</p>\n<h2>What Makes Us Different</h2>\n<ul>\n    <li><strong>Curated &amp; Moderated Listings:</strong> Every listing is reviewed for accurate pricing, locality, and clear photos before going live.</li>\n    <li><strong>Transparent Pricing:</strong> Clear monthly rent, deposit, furnishing status, and amenities upfront — no guesswork.</li>\n    <li><strong>Privacy First:</strong> Simple, honest contact workflows with zero spam calls and clear cookie controls.</li>\n</ul>\n<h2>Who We Serve</h2>\n<p>Whether you are a college student moving to a new city, a working professional searching near your office, or a family looking for a comfortable flat, RoomRental helps you shortlist smarter and move in with confidence.</p>', 'About Us | RoomRental', 'Learn about RoomRental\'s mission to make finding verified rooms, PGs, and flats simple, transparent, and hassle-free.', 'published', 1, 'default', 'guides', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(7, 'Safety Tips', 'safety-tips', '<p>Your safety comes first. Follow these practical tips every time you search for a room, PG, or apartment online.</p>\n<h2>Golden Rules for Safe Renting</h2>\n<ul>\n    <li><strong>Never Pay Before Visiting:</strong> Do not transfer token money, \"visit card fees\", or security deposits before inspecting the property in person.</li>\n    <li><strong>Meet in Daytime:</strong> Schedule initial visits during daylight hours and inform a friend or family member of the location.</li>\n    <li><strong>Verify Identity &amp; Agreement:</strong> Confirm the landlord\'s identity and sign a written rental agreement mentioning exact rent, deposit, and notice terms.</li>\n    <li><strong>Use Traceable Payments:</strong> Prefer bank transfers or UPI with clear remarks instead of cash without receipts.</li>\n    <li><strong>Report Suspicious Listings:</strong> Use the <em>Report Listing</em> button immediately if anything looks misleading or unsafe.</li>\n</ul>', 'Safety Tips for Tenants | RoomRental', 'Essential safety advice to avoid rental scams, advance token fraud, and unverified listings when renting a room or flat.', 'published', 2, 'default', 'guides', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(8, 'Tenant Rental Guide', 'rental-guide', '<p>Relocating or upgrading your stay? Use this step-by-step guide to make your rental search smooth from day one.</p>\n<h2>Step 1: Set Your Real Monthly Budget</h2>\n<p>Plan for monthly rent plus electricity, Wi-Fi, water, maintenance, and daily commute costs so there are no surprises after moving in.</p>\n<h2>Step 2: Shortlist by Locality &amp; Needs</h2>\n<p>Use city, locality, budget, and furnishing filters on RoomRental to compare realistic options near your workplace or college.</p>\n<h2>Step 3: Inspect &amp; Compare</h2>\n<p>Check ventilation, water pressure, mobile signal, safety locks, parking, and nearby grocery/medical shops.</p>\n<h2>Step 4: Sign Clearly &amp; Move In</h2>\n<p>Take move-in photos of the room condition, note electricity meter readings, and keep a signed copy of your rental agreement safely.</p>', 'Tenant Rental Guide | RoomRental', 'Step-by-step guide to budgeting, inspecting, finalizing agreements, and moving into your next rental property.', 'published', 3, 'default', 'guides', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33'),
(9, 'Help Center', 'help-center', '<p>Need help using <strong>RoomRental</strong>? Browse quick answers below or reach out to our support team directly.</p>\n<h2>Common Topics</h2>\n<ul>\n    <li><strong>Finding a Property:</strong> Use the homepage search bar or filters on the listings page to narrow results by city, type, and monthly budget.</li>\n    <li><strong>Reporting a Listing:</strong> Open the property detail page and click <em>Report</em> to flag incorrect details or availability issues.</li>\n    <li><strong>Account &amp; Privacy:</strong> Update your account details from your profile dashboard, or customize cookies anytime via <em>Cookie Settings</em> in the footer.</li>\n    <li><strong>Payment Queries:</strong> Share your transaction ID and registered email if a payment is stuck or duplicated.</li>\n</ul>\n<h2>Still Need Assistance?</h2>\n<p>Contact our team through our Contact Us page. We are happy to assist you.</p>', 'Help Center & Support | RoomRental', 'Get quick answers on searching listings, reporting issues, managing your account, and contacting RoomRental support.', 'published', 4, 'default', 'guides', 0, '2026-12-24 04:20:33', '2026-12-24 04:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `colonies`
--

CREATE TABLE `colonies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `project_type` varchar(50) NOT NULL DEFAULT 'plotted_development',
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `locality` varchar(150) DEFAULT NULL,
  `sub_locality` varchar(150) DEFAULT NULL,
  `gated_campus` tinyint(1) NOT NULL DEFAULT 1,
  `pincode` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `landmark` varchar(190) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `google_map_embed_url` text DEFAULT NULL,
  `total_area` varchar(100) DEFAULT NULL,
  `total_units` int(10) UNSIGNED DEFAULT NULL,
  `available_units` int(10) UNSIGNED DEFAULT NULL,
  `road_width_ft` int(10) UNSIGNED DEFAULT NULL,
  `road_type` varchar(50) DEFAULT NULL,
  `internal_road_width_ft` int(10) UNSIGNED DEFAULT NULL,
  `water_supply` varchar(120) DEFAULT NULL,
  `electricity_type` varchar(80) DEFAULT NULL,
  `drainage_type` varchar(80) DEFAULT NULL,
  `maintenance_charges` varchar(100) DEFAULT NULL,
  `plot_min_size` decimal(10,2) DEFAULT NULL,
  `plot_max_size` decimal(10,2) DEFAULT NULL,
  `price_starting_from` decimal(15,2) DEFAULT NULL,
  `price_max` decimal(15,2) DEFAULT NULL,
  `price_prefix` varchar(50) DEFAULT NULL,
  `rate_per_sqft` decimal(10,2) DEFAULT NULL,
  `possession_status` varchar(50) NOT NULL DEFAULT 'ready_to_move',
  `possession_date` varchar(100) DEFAULT NULL,
  `launch_year` smallint(5) UNSIGNED DEFAULT NULL,
  `rera_number` varchar(100) DEFAULT NULL,
  `rera_approved` tinyint(1) NOT NULL DEFAULT 0,
  `tncp_approved` tinyint(1) NOT NULL DEFAULT 0,
  `bank_approved` tinyint(1) NOT NULL DEFAULT 0,
  `approved_banks` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `master_layout_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `floor_plan_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`floor_plan_images`)),
  `video_url` varchar(255) DEFAULT NULL,
  `brochure_file` varchar(255) DEFAULT NULL,
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `highlights` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`highlights`)),
  `unit_configurations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`unit_configurations`)),
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `nearby_places` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`nearby_places`)),
  `developer_name` varchar(150) DEFAULT NULL,
  `developer_logo` varchar(255) DEFAULT NULL,
  `developer_phone` varchar(30) DEFAULT NULL,
  `developer_whatsapp` varchar(30) DEFAULT NULL,
  `developer_email` varchar(150) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending_verification',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_status` varchar(255) NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `leads_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `colony_enquiries`
--

CREATE TABLE `colony_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `colony_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `intent` varchar(50) NOT NULL DEFAULT 'brochure_download',
  `preferred_unit` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `source` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `against_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `evidence_path` varchar(255) DEFAULT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'medium',
  `due_at` timestamp NULL DEFAULT NULL,
  `escalated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'submitted',
  `resolution` text DEFAULT NULL,
  `resolution_category` varchar(255) DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `reopened_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_activities`
--

CREATE TABLE `complaint_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `status_from` varchar(30) DEFAULT NULL,
  `status_to` varchar(30) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_replies`
--

CREATE TABLE `complaint_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cookie_categories`
--

CREATE TABLE `cookie_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(64) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `is_essential` tinyint(1) NOT NULL DEFAULT 0,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cookie_categories`
--

INSERT INTO `cookie_categories` (`id`, `key`, `name`, `description`, `is_essential`, `is_enabled`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'essential', 'Essential Cookies', 'Strictly necessary for core website security, authentication sessions, CSRF protection, and storing your cookie consent choice. These cannot be disabled.', 1, 1, 1, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(2, 'functional', 'Functional Cookies', 'Enables enhanced functionality and personalization such as remembering your selected city and display preferences.', 0, 1, 2, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(3, 'analytics', 'Analytics Cookies', 'Helps us understand how visitors discover listings, use search filters, and interact with pages so we can improve performance and usability.', 0, 1, 3, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(4, 'marketing', 'Marketing Cookies', 'Used to measure advertising campaign conversions and display relevant promotions only when you explicitly consent.', 0, 1, 4, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(5, 'performance', 'Performance Cookies', 'Measures page load speed, error rates, and reliability so we can keep the marketplace fast and responsive.', 0, 1, 5, '2026-12-24 03:40:48', '2026-12-24 03:40:48');

-- --------------------------------------------------------

--
-- Table structure for table `cookie_consent_logs`
--

CREATE TABLE `cookie_consent_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `consent_id` varchar(64) NOT NULL,
  `status` varchar(32) NOT NULL,
  `categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`categories`)),
  `policy_version` varchar(32) NOT NULL,
  `consented_at` timestamp NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cookie_consent_logs`
--

INSERT INTO `cookie_consent_logs` (`id`, `consent_id`, `status`, `categories`, `policy_version`, `consented_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'a573d6f8-7a15-4278-964b-689c890ea021', 'accepted_all', '{\"essential\":true,\"functional\":true,\"analytics\":true,\"marketing\":true,\"performance\":true}', '1.0', '2026-12-24 04:19:00', '2027-06-22 04:19:00', '2026-12-24 04:19:00', '2026-12-24 04:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `cookie_entries`
--

CREATE TABLE `cookie_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cookie_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `provider` varchar(120) DEFAULT NULL,
  `purpose` text NOT NULL,
  `duration` varchar(80) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cookie_entries`
--

INSERT INTO `cookie_entries` (`id`, `cookie_category_id`, `name`, `provider`, `purpose`, `duration`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'rent-session', 'RoomRental', 'Maintains your authenticated session and browsing state across page requests.', 'Session / 120 min', 1, 1, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(2, 1, 'XSRF-TOKEN', 'RoomRental', 'Protects forms and API requests against Cross-Site Request Forgery (CSRF) attacks.', 'Session', 1, 2, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(3, 1, 'apnanest_cookie_consent', 'RoomRental', 'Stores your selected cookie preferences, policy version, and expiration timestamp.', '180 days', 1, 3, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(4, 2, 'user_city', 'RoomRental', 'Remembers your selected operational city for relevant property results.', 'Session / 30 days', 1, 1, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(5, 2, 'apnanest_recent_rooms', 'RoomRental', 'Stores recently viewed properties in your browser local storage for quick revisiting.', 'Persistent (browser storage)', 1, 2, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(6, 3, '_ga', 'Google Analytics (GA4)', 'Distinguishes unique visitors to measure aggregated site traffic and usage.', 'Up to 2 years', 1, 1, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(7, 3, '_ga_*', 'Google Analytics (GA4)', 'Persists session state for Google Analytics 4 reporting (loaded only after consent).', 'Up to 2 years', 1, 2, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(8, 4, '_fbp', 'Meta Pixel', 'Measures ad delivery and conversion events (loaded only if configured and consented).', '90 days', 1, 1, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(9, 4, '_gcl_au', 'Google Ads', 'Stores ad conversion attribution information (loaded only if configured and consented).', '90 days', 1, 2, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(10, 5, 'apnanest_perf_metrics', 'RoomRental', 'Optional client-side timing metric flag for Core Web Vitals diagnostics.', 'Session', 1, 1, '2026-12-24 03:40:48', '2026-12-24 03:40:48');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usages`
--

CREATE TABLE `coupon_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `offer_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `used_in_type` varchar(255) DEFAULT NULL COMMENT 'payment, unlock, broker_payment',
  `used_in_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID of the payment/unlock record',
  `original_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `final_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unlocked` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `enquiry_type` varchar(50) NOT NULL DEFAULT 'contact_unlock',
  `preferred_date` date DEFAULT NULL,
  `preferred_time_slot` varchar(50) DEFAULT NULL,
  `offer_amount` bigint(20) UNSIGNED DEFAULT NULL,
  `need_home_loan` tinyint(1) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `unlocked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `guest_phone` varchar(30) DEFAULT NULL,
  `guest_email` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `home_features`
--

CREATE TABLE `home_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'fa-circle-check',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_features`
--

INSERT INTO `home_features` (`id`, `title`, `description`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '100% Verified', 'Ground-checked listings with real photos.', 'fa-shield-halved', 1, 1, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(2, 'Zero Brokerage', 'Connect directly and skip commissions.', 'fa-handshake-slash', 2, 1, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(3, 'Private & Safe', 'Verified contacts with zero spam calls.', 'fa-lock', 3, 1, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(4, 'Local Support', 'Dedicated help whenever you need it.', 'fa-headset', 4, 1, '2026-12-24 04:12:14', '2026-12-24 04:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `how_it_works_items`
--

CREATE TABLE `how_it_works_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'fa-circle-check',
  `badge` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `how_it_works_items`
--

INSERT INTO `how_it_works_items` (`id`, `group`, `title`, `description`, `icon`, `badge`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'seeker_step', 'Browse Curated Homes', 'Explore verified rooms, PGs, and flats matching your city, locality, and budget.', 'fa-magnifying-glass', '01', 1, 1, '2026-12-24 04:12:14', '2026-12-24 04:22:28'),
(2, 'seeker_step', 'Inspect & Shortlist', 'Compare real photos, amenities, and commute distances before scheduling a visit.', 'fa-list-check', '02', 2, 1, '2026-12-24 04:12:14', '2026-12-24 04:22:28'),
(3, 'seeker_step', 'Move in Stress-Free', 'Connect directly, verify the agreement terms, and move in safely with no hidden fees.', 'fa-key', '03', 3, 1, '2026-12-24 04:12:14', '2026-12-24 04:22:28'),
(4, 'hero_feature', 'Verified Listings', 'Every rental listing is reviewed for accurate pricing, locality, and real photos.', 'fa-shield-halved', 'Verified', 1, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(5, 'hero_feature', 'Zero Brokerage', 'Connect directly with owners and skip unnecessary middlemen commissions.', 'fa-handshake-slash', 'Direct', 2, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(6, 'hero_feature', 'Clear Pricing', 'Monthly rent, security deposit, furnishing, and amenities listed upfront.', 'fa-indian-rupee-sign', 'Transparent', 3, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(7, 'owner_step', 'Submit Property Details', 'Add clear photos, rent, deposit, furnishing, and locality details in minutes.', 'fa-file-circle-plus', '01', 1, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(8, 'owner_step', 'Quick Verification', 'Our team reviews your listing to ensure quality and build trust with tenants.', 'fa-circle-check', '02', 2, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(9, 'owner_step', 'Get Genuine Enquiries', 'Coordinate visits directly with serious students, families, and working professionals.', 'fa-comments', '03', 3, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(10, 'owner_cta', 'Quick Listing Review', 'Properties go live promptly after basic accuracy checks.', 'fa-bolt', 'Fast', 1, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(11, 'owner_cta', 'Privacy Protected', 'Contact details are revealed only to verified enquiries.', 'fa-lock', 'Private', 2, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(12, 'owner_cta', 'Zero Commission Delays', 'Deal directly with tenants on your own rental terms.', 'fa-phone-volume', 'Direct', 3, 1, '2026-12-24 04:22:28', '2026-12-24 04:22:28');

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"a928130c-51c6-437e-ae3b-efd41f50f95d\",\"displayName\":\"App\\\\Mail\\\\BrandedMessageMail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Mail\\\\SendQueuedMailable\",\"command\":\"O:34:\\\"Illuminate\\\\Mail\\\\SendQueuedMailable\\\":17:{s:8:\\\"mailable\\\";O:27:\\\"App\\\\Mail\\\\BrandedMessageMail\\\":12:{s:11:\\\"mailSubject\\\";s:25:\\\"Welcome to ApnaNest! 🎉\\\";s:7:\\\"heading\\\";s:26:\\\"Welcome to ApnaNest, rohit\\\";s:8:\\\"bodyText\\\";s:143:\\\"Thank you for joining ApnaNest — your trusted real estate & property listing platform. We are thrilled to have you onboard as a Colony_owner!\\\";s:7:\\\"eyebrow\\\";s:15:\\\"Account Created\\\";s:10:\\\"actionText\\\";s:18:\\\"Go to My Dashboard\\\";s:9:\\\"actionUrl\\\";s:44:\\\"http:\\/\\/localhost\\/rent\\/colony-owner\\/dashboard\\\";s:7:\\\"details\\\";a:4:{s:12:\\\"Account Name\\\";s:5:\\\"rohit\\\";s:5:\\\"Email\\\";s:22:\\\"gannoterohit@gmail.com\\\";s:4:\\\"Role\\\";s:12:\\\"Colony_owner\\\";s:6:\\\"Status\\\";s:6:\\\"Active\\\";}s:4:\\\"tone\\\";s:7:\\\"primary\\\";s:6:\\\"notice\\\";s:88:\\\"Need help getting started? Contact our support team anytime from your account dashboard.\\\";s:8:\\\"imageUrl\\\";N;s:2:\\\"to\\\";a:1:{i:0;a:2:{s:4:\\\"name\\\";N;s:7:\\\"address\\\";s:22:\\\"gannoterohit@gmail.com\\\";}}s:6:\\\"mailer\\\";s:4:\\\"smtp\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"maxExceptions\\\";N;s:17:\\\"shouldBeEncrypted\\\";b:0;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;s:3:\\\"job\\\";N;}\",\"batchId\":null},\"createdAt\":1797672052,\"delay\":null}', 0, NULL, 1797672052, 1797672052);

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
(4, '2025_11_05_170424_create_plans_table', 1),
(5, '2025_11_05_170425_create_rooms_table', 1),
(6, '2025_11_05_170426_create_payments_table', 1),
(7, '2025_11_05_170428_create_bookings_table', 1),
(8, '2025_11_05_170429_create_subscriptions_table', 1),
(9, '2025_11_05_170430_create_enquiries_table', 1),
(10, '2025_11_05_170431_create_settings_table', 1),
(11, '2025_11_05_175728_create_payouts_table', 1),
(12, '2025_11_07_174602_add_featured_and_listing_fee_to_rooms_table', 1),
(13, '2025_11_07_190831_add_latitude_longitude_to_rooms_table', 1),
(14, '2025_11_07_195038_add_multiple_photos_and_video_to_rooms_table', 1),
(15, '2025_11_08_061555_add_booked_status_to_rooms_table', 1),
(16, '2025_11_08_065843_add_contacts_limit_to_plans_table', 1),
(17, '2025_11_08_074229_add_listing_payment_id_to_rooms_table', 1),
(18, '2025_12_12_214747_create_otps_table', 1),
(19, '2025_12_12_221331_create_personal_access_tokens_table', 1),
(20, '2025_12_14_083001_add_coloum_listing_status_to_room_table', 1),
(21, '2025_12_14_113026_create_rejection_reasons_table', 1),
(22, '2025_12_14_113116_create_room_rejection_reason_table', 1),
(23, '2025_12_17_163211_create_search_logs_table', 1),
(24, '2025_12_17_172631_create_subscribers_table', 1),
(25, '2025_12_17_175311_add_details_to_rooms_table', 1),
(26, '2025_12_17_182039_add_state_to_rooms_table', 1),
(27, '2025_12_17_191732_add_country_to_rooms_table', 1),
(28, '2025_12_17_192620_ensure_columns_exist', 1),
(29, '2025_12_17_222000_recreate_search_logs_table', 1),
(30, '2025_12_17_223000_create_blogs_table', 1),
(31, '2025_12_18_180121_add_referral_fields_to_users_table', 1),
(32, '2025_12_18_181212_add_landmarks_to_rooms_table', 1),
(33, '2025_12_18_181230_create_wishlists_table', 1),
(34, '2025_12_18_181231_create_area_reviews_table', 1),
(35, '2025_12_18_183151_create_city_alerts_table', 1),
(36, '2025_12_19_181548_add_avatar_to_users_table', 1),
(37, '2025_12_21_092503_add_is_blocked_to_users_table', 1),
(38, '2025_12_21_094543_add_wallet_balance_to_users_table', 1),
(39, '2025_12_21_095500_add_is_active_to_plans_table', 1),
(40, '2025_12_21_104741_create_offers_table', 1),
(41, '2025_12_21_114200_add_extra_columns_to_offers_table', 1),
(42, '2025_12_21_122755_add_slug_to_rooms_table', 1),
(43, '2025_12_29_172039_add_deleted_at_to_users_table', 1),
(44, '2026_03_23_093000_add_broker_fields_to_rooms_table', 1),
(45, '2026_06_07_000001_add_production_indexes', 1),
(46, '2026_06_07_000002_create_contact_messages_table', 1),
(47, '2026_07_08_000001_create_room_options_table', 1),
(48, '2026_07_08_000002_add_room_option_ids_to_rooms_table', 1),
(49, '2026_07_13_000001_drop_room_type_columns_from_rooms_table', 1),
(50, '2026_07_17_000001_harden_payments_and_subscription_usage', 1),
(51, '2026_07_18_000001_create_complaints_tables', 1),
(52, '2026_07_18_000003_create_complaint_activities_table', 1),
(53, '2026_07_19_000001_create_admin_roles_and_activity_logs', 1),
(54, '2026_07_19_000002_add_admin_operational_workflows', 1),
(55, '2026_07_19_000003_seed_room_rejection_reasons', 1),
(56, '2026_07_20_170131_add_free_unlocks_to_users_table', 1),
(57, '2026_07_20_170223_add_feature_flags_to_settings_table', 1),
(58, '2026_07_24_000001_create_cities_table', 1),
(59, '2026_07_24_000002_create_analytics_events_table', 1),
(60, '2026_07_24_000003_expand_settings_value_to_longtext', 1),
(61, '2026_07_24_000004_create_cms_pages_table', 1),
(62, '2026_07_30_000001_remove_legacy_commission_settings', 1),
(63, '2026_08_02_000001_encrypt_sensitive_settings', 1),
(64, '2026_08_02_000002_sanitize_existing_rich_content', 1),
(65, '2026_08_02_000003_seed_amenity_room_options', 1),
(66, '2026_08_02_000004_add_practical_room_options', 1),
(67, '2026_08_02_000005_create_admin_notifications_table', 1),
(68, '2026_08_03_070932_create_user_notifications_table', 1),
(69, '2026_08_03_072603_add_fcm_tokens_to_users_table', 1),
(70, '2026_08_03_073918_add_image_to_user_notifications_table', 1),
(71, '2026_08_03_085619_add_phone_and_identifier_to_otps_table', 1),
(72, '2026_08_04_000001_add_image_url_to_cities_table', 1),
(73, '2026_08_04_000002_create_property_types_table', 1),
(74, '2026_08_04_000003_create_property_categories_table', 1),
(75, '2026_08_04_000004_add_property_catalog_ids_to_rooms_table', 1),
(76, '2026_08_04_000005_add_area_sqft_to_rooms_table', 1),
(77, '2026_08_06_000001_backfill_legacy_rooms_property_catalog', 1),
(78, '2026_08_08_000010_create_home_features_table', 1),
(79, '2026_08_08_000011_create_testimonials_table', 1),
(80, '2026_08_08_000012_update_how_it_works_cms_content', 1),
(81, '2026_08_08_000013_create_how_it_works_items_table', 1),
(82, '2026_08_10_000001_add_owner_cta_defaults', 1),
(83, '2026_08_13_070345_add_socialite_columns_to_users_table', 1),
(84, '2026_08_13_072707_seed_social_login_settings', 1),
(85, '2026_08_22_000001_add_broker_fields_to_users_table', 1),
(86, '2026_08_22_000002_add_broker_id_to_rooms_table', 1),
(87, '2026_08_22_000003_create_broker_settings_table', 1),
(88, '2026_08_22_000004_create_broker_plans_table', 1),
(89, '2026_08_22_000005_create_broker_subscriptions_table', 1),
(90, '2026_08_22_000006_create_broker_listing_credits_table', 1),
(91, '2026_08_22_000007_create_broker_payments_table', 1),
(92, '2026_08_22_000008_create_broker_transactions_table', 1),
(93, '2026_08_22_000009_create_broker_wallets_table', 1),
(94, '2026_08_22_000010_create_broker_commissions_table', 1),
(95, '2026_08_22_000011_create_broker_reviews_table', 1),
(96, '2026_08_22_000012_create_broker_rankings_table', 1),
(97, '2026_08_22_000013_create_broker_deals_table', 1),
(98, '2026_08_22_000014_create_broker_lead_charges_table', 1),
(99, '2026_08_24_074853_add_broker_to_plans_type_enum_in_plans_table', 1),
(100, '2026_08_24_075000_remove_broker_from_plans_type_enum', 1),
(101, '2026_08_24_101437_add_broker_back_to_plans_type_enum', 1),
(102, '2026_08_31_000001_add_performance_indexes', 1),
(103, '2026_09_01_000001_add_hero_images_to_cities_table', 1),
(104, '2026_09_01_100001_upgrade_offers_to_coupon_engine', 1),
(105, '2026_09_03_050000_create_room_drafts_table', 1),
(106, '2026_09_04_000001_add_idempotency_key_to_payments_table', 1),
(107, '2026_09_04_000001_fix_cms_pages_is_system', 1),
(108, '2026_09_04_000002_make_subscription_end_date_nullable', 1),
(109, '2026_09_04_000003_create_razorpay_webhook_events_table', 1),
(110, '2026_09_04_000004_add_broker_listing_payment_type', 1),
(111, '2026_09_07_000001_add_followup_status_to_enquiries_table', 1),
(112, '2026_09_07_000002_add_city_to_users_table', 1),
(113, '2026_09_08_000003_add_featured_and_ratings_to_users_table', 1),
(114, '2026_09_08_190356_add_purpose_and_sale_fields_to_rooms_table', 1),
(115, '2026_09_09_182241_add_extended_market_fields_to_rooms_table', 1),
(116, '2026_09_09_183837_make_rent_nullable_on_rooms_table', 1),
(117, '2026_09_17_073943_add_price_and_search_composite_indexes_to_rooms_table', 1),
(118, '2026_09_17_091500_add_hide_exact_address_to_rooms_table', 1),
(119, '2026_09_17_092000_create_broker_requirements_table', 1),
(120, '2026_09_17_120741_create_colonies_table', 1),
(121, '2026_09_17_120741_create_colony_enquiries_table', 1),
(122, '2026_09_17_120742_add_colony_id_to_rooms_table', 1),
(123, '2026_09_17_123000_make_colonies_columns_flexible', 1),
(124, '2026_09_17_123500_add_rera_approved_to_colonies_table', 1),
(125, '2026_09_17_124000_add_status_and_notes_to_colony_enquiries', 1),
(126, '2026_09_17_173353_add_developer_logo_to_colonies_table', 1),
(127, '2026_09_18_065743_add_icon_to_room_options_table', 1),
(128, '2026_09_18_095056_create_colony_brokers_table', 1),
(129, '2026_09_18_095118_add_broker_id_to_colony_enquiries_table', 1),
(130, '2026_09_24_000001_add_category_to_cms_pages_table', 1),
(131, '2026_10_05_000001_upgrade_colonies_table_production_architecture', 1),
(132, '2026_10_07_000001_make_email_nullable_on_users_table', 1),
(133, '2026_10_07_000002_upgrade_rent_and_sell_production_system', 1),
(134, '2026_10_08_061438_add_deleted_at_to_rooms_table', 1),
(135, '2026_10_08_133001_create_staff_assignments_table', 1),
(136, '2026_10_08_133002_create_admin_settings_histories_table', 1),
(137, '2026_10_08_133003_create_admin_tasks_table', 1),
(138, '2026_10_08_133004_create_admin_login_histories_table', 1),
(139, '2026_10_08_133005_add_dual_approval_and_staff_scope_columns', 1),
(140, '2026_12_16_000001_remove_auto_approve_listings_setting', 2),
(141, '2026_12_17_000001_remove_legacy_wallet_points_from_users_table', 3),
(142, '2026_12_18_000001_allow_guest_property_enquiries', 4),
(143, '2026_12_18_120000_remove_broker_colony_associations', 5),
(144, '2026_12_18_121000_clear_colony_links_from_broker_listings', 6),
(145, '2026_12_18_130000_add_rejection_reason_to_colonies_table', 7),
(146, '2026_12_18_131000_backfill_legacy_approved_colony_verification', 8),
(147, '2026_12_19_150000_set_colonies_status_default_pending_verification', 9),
(148, '2026_12_24_000001_add_admin_to_rooms_listed_by_enum', 10),
(149, '2026_12_24_000002_drop_redundant_duplicate_indexes', 10),
(150, '2026_12_24_000003_create_cookie_management_tables', 11);

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `discount_type` enum('percentage','flat') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_cap` decimal(10,2) DEFAULT NULL COMMENT 'Max discount for percentage type',
  `min_order_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_uses` int(10) UNSIGNED DEFAULT NULL COMMENT 'Null = unlimited',
  `uses_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `per_user_limit` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `applicable_for` enum('all','owner_plans','user_plans','broker_plans','unlocks') NOT NULL DEFAULT 'all',
  `show_as_banner` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Show promo code as a top announcement banner',
  `description` text NOT NULL,
  `target_audience` enum('user','owner','both') NOT NULL DEFAULT 'both',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `identifier` varchar(255) DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otps`
--

INSERT INTO `otps` (`id`, `email`, `phone`, `identifier`, `code`, `expires_at`, `used`, `created_at`, `updated_at`) VALUES
(2, 'gannoterohit@gmail.com', NULL, 'gannoterohit@gmail.com', '$2y$12$6GlgtE4XPwSdmqANRG9nT.pnum.kKZ.MysXjp09LtGyRFIzcq4/32', '2026-12-19 04:00:28', 1, '2026-12-19 03:50:28', '2026-12-19 03:50:52'),
(3, 'owner.demo@apnanest.test', NULL, 'owner.demo@apnanest.test', '$2y$12$MPYuojh7oSFxcyWSSNJV9u7LT0RkFrE9AK2O9xteM8hegx5zGnZtm', '2026-12-19 05:17:05', 1, '2026-12-19 05:07:05', '2026-12-19 05:07:40'),
(4, 'broker.demo@apnanest.test', NULL, 'broker.demo@apnanest.test', '$2y$12$lrqybYcZGISkw0fbOf0UGOvGucN9QD7R.gKqHW.qCK4jq7xJicKCS', '2026-12-19 05:21:16', 1, '2026-12-19 05:11:16', '2026-12-19 05:11:32');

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
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('listing','broker_listing','subscription','booking','unlock','featured') NOT NULL DEFAULT 'booking',
  `amount` int(11) NOT NULL,
  `gateway` varchar(255) NOT NULL DEFAULT 'razorpay',
  `gateway_order_id` varchar(255) DEFAULT NULL,
  `idempotency_key` varchar(100) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `reference_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payouts`
--

CREATE TABLE `payouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `status` enum('pending','processed','failed') NOT NULL DEFAULT 'pending',
  `release_date` date DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `listing_limit` int(11) DEFAULT NULL,
  `contacts_limit` int(11) NOT NULL DEFAULT 0,
  `type` enum('owner','user','broker') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `benefits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`benefits`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_categories`
--

CREATE TABLE `property_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_categories`
--

INSERT INTO `property_categories` (`id`, `property_type_id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Single Room', 'single-room', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(2, 1, 'Shared Room', 'shared-room', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(3, 1, 'Room Set', 'room-set', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(4, 2, 'Boys PG', 'boys-pg', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(5, 2, 'Girls PG', 'girls-pg', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(6, 2, 'Co-Living', 'co-living', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(7, 3, '1RK', '1rk', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(8, 3, '1BHK', '1bhk', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(9, 3, '2BHK', '2bhk', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(10, 3, '3BHK', '3bhk', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(11, 3, '4BHK', '4bhk', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(12, 4, 'Independent House', 'independent-house', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(13, 4, 'Villa', 'villa', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(14, 4, 'Duplex', 'duplex', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(15, 5, 'Road Facing', 'road-facing', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(16, 5, 'Inside Market', 'inside-market', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(17, 5, 'Corner Shop', 'corner-shop', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(18, 5, 'Food Shop', 'food-shop', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(19, 5, 'Main Street', 'main-street', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(20, 6, 'Private Office', 'private-office', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(21, 6, 'Coworking', 'coworking', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(22, 6, 'Furnished Office', 'furnished-office', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(23, 6, 'Unfurnished Office', 'unfurnished-office', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(24, 7, 'Retail Showroom', 'retail-showroom', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(25, 7, 'Commercial Showroom', 'commercial-showroom', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(26, 8, 'Warehouse', 'warehouse', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(27, 8, 'Godown', 'godown', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(28, 8, 'Industrial Shed', 'industrial-shed', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(29, 9, 'Residential Plot', 'residential-plot', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(30, 9, 'Commercial Land', 'commercial-land', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(31, 9, 'Agricultural / Farm Land', 'agricultural-farm-land', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(32, 9, 'Industrial Plot', 'industrial-plot', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23');

-- --------------------------------------------------------

--
-- Table structure for table `property_types`
--

CREATE TABLE `property_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_types`
--

INSERT INTO `property_types` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Room', 'room', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(2, 'PG', 'pg', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(3, 'Flat', 'flat', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(4, 'House', 'house', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(5, 'Shop', 'shop', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(6, 'Office', 'office', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(7, 'Showroom', 'showroom', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(8, 'Warehouse', 'warehouse', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(9, 'Plot / Land', 'plot-land', 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23');

-- --------------------------------------------------------

--
-- Table structure for table `razorpay_webhook_events`
--

CREATE TABLE `razorpay_webhook_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` varchar(100) NOT NULL,
  `event` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rejection_reasons`
--

CREATE TABLE `rejection_reasons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reason` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `colony_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `landmarks` text DEFAULT NULL,
  `rent` int(11) DEFAULT 0,
  `purpose` enum('rent','sell') NOT NULL DEFAULT 'rent',
  `price` bigint(20) UNSIGNED DEFAULT NULL,
  `possession_status` enum('ready_to_move','under_construction') DEFAULT NULL,
  `ownership_type` varchar(100) DEFAULT NULL,
  `deposit` int(11) DEFAULT NULL,
  `area_sqft` decimal(10,2) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `hide_exact_address` tinyint(1) NOT NULL DEFAULT 0,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`photos`)),
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `listing_fee_paid` tinyint(1) NOT NULL DEFAULT 0,
  `furnishing_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tenant_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_type_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `listing_payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `property_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `property_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `listing_type` varchar(255) NOT NULL DEFAULT 'owner',
  `broker_fee` int(11) NOT NULL DEFAULT 0,
  `listing_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `moderation_status` varchar(255) NOT NULL DEFAULT 'normal',
  `moderation_note` text DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `listing_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `broker_id` bigint(20) UNSIGNED DEFAULT NULL,
  `listed_by` enum('owner','broker','admin') NOT NULL DEFAULT 'owner',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `user_id`, `colony_id`, `title`, `slug`, `description`, `landmarks`, `rent`, `purpose`, `price`, `possession_status`, `ownership_type`, `deposit`, `area_sqft`, `city`, `state`, `country`, `address`, `hide_exact_address`, `latitude`, `longitude`, `video_url`, `video`, `photo`, `photos`, `is_featured`, `listing_fee_paid`, `furnishing_option_id`, `tenant_option_id`, `room_type_option_id`, `amenities`, `features`, `listing_payment_id`, `status`, `property_type_id`, `property_category_id`, `listing_type`, `broker_fee`, `listing_status`, `verified_by`, `verified_at`, `approved_by`, `approved_at`, `published_at`, `moderation_status`, `moderation_note`, `expires_at`, `listing_reason`, `created_at`, `updated_at`, `broker_id`, `listed_by`, `deleted_at`) VALUES
(1, 1, NULL, 'Spacious Single Room near MP Nagar Zone 1', 'spacious-single-room-near-mp-nagar-zone-1', 'Well-ventilated single room on the 1st floor in MP Nagar Zone 1, Bhopal. Ideal for working professionals and students preparing near coaching hubs. Attached western washroom, RO water, and peaceful neighborhood with easy access to DB Mall and Habibganj station.', '[\"MP Nagar Zone 1\",\"DB City Mall\",\"Rani Kamalapati Station\"]', 6500, 'rent', NULL, NULL, NULL, 6500, 220.00, 'Bhopal', 'Madhya Pradesh', 'India', 'Zone 1, Maharana Pratap Nagar, Near DB City Mall, Bhopal', 0, 23.23320000, 77.43440000, NULL, NULL, 'rooms/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg', '[\"rooms\\/LRBVzt8n00ExYTtwBhp84hc2duXf8UELhm4hMZmb.jpg\",\"rooms\\/5KMAxREqiQpswejc2RN49cwnpGIqMUmJLkELZ4XB.jpg\"]', 1, 1, 2, 6, NULL, '[\"High-speed WiFi\",\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\"]', '[]', NULL, 'active', 1, 1, 'owner', 0, 'approved', NULL, NULL, 1, '2026-12-21 05:34:42', '2026-12-21 05:34:42', 'approved', NULL, NULL, NULL, '2026-12-21 05:34:42', '2026-12-24 00:49:43', NULL, 'admin', NULL),
(2, 1, NULL, 'Fully Furnished 1BHK Flat in Arera Colony', 'fully-furnished-1bhk-flat-in-arera-colony', 'Clean and bright 1BHK apartment available for rent in E-4 Arera Colony, Bhopal. Comes with bed, wardrobe, modular kitchen setup, AC, geyser, and dedicated two-wheeler parking. Safe gated lane close to 10 Number Market.', '[\"Arera Colony\",\"10 Number Market\",\"Bittan Market\"]', 13500, 'rent', NULL, NULL, NULL, 27000, 580.00, 'Bhopal', 'Madhya Pradesh', 'India', 'E-4, Arera Colony, Near 10 Number Market, Bhopal', 0, 23.21560000, 77.43040000, NULL, NULL, 'rooms/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg', '[\"rooms\\/2yq6tHF2E7ajt9M5Mlw5rcV9l7jW7ZI9elt8bm5v.jpg\",\"rooms\\/qfY2xw5L8PTxy2SJpOAbG7SksnNqFWSZewkPfdXy.jpg\"]', 1, 1, 1, 5, NULL, '[\"High-speed WiFi\",\"Air Conditioner\",\"Car & Bike Parking\",\"24hr Water Supply\",\"Power Backup\",\"24x7 Security Guard\"]', '[]', NULL, 'active', 3, 8, 'owner', 0, 'approved', NULL, NULL, 1, '2026-12-21 05:34:42', '2026-12-21 05:34:42', 'approved', NULL, NULL, NULL, '2026-12-21 05:34:42', '2026-12-24 00:49:43', NULL, 'admin', NULL),
(3, 1, NULL, 'Comfortable 2BHK Family Flat in Kolar Road', 'comfortable-2bhk-family-flat-in-kolar-road', 'Airy 2BHK flat with spacious balcony on Kolar Road, Bhopal. Perfect for families looking for a quiet residential society with lift, CCTV, covered parking, and reliable water supply. Schools, supermarkets, and hospitals within walking distance.', '[\"Kolar Road\",\"Sarvadharam Colony\",\"AIIMS Bhopal\"]', 15000, 'rent', NULL, NULL, NULL, 30000, 950.00, 'Bhopal', 'Madhya Pradesh', 'India', 'Sarvadharam Colony, Kolar Road, Bhopal', 0, 23.17310000, 77.42090000, NULL, NULL, 'rooms/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg', '[\"rooms\\/1ajOmexs7yHTvbkXDu0fwVqTwf7mVKwGRc0oWuqO.jpg\",\"rooms\\/XyhP3LQ3DM07yk1SIRS7yUKNl1wLyTT2Ck6aMy9G.jpg\"]', 0, 1, 2, 5, NULL, '[\"Lift \\/ Elevator\",\"Car & Bike Parking\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Park \\/ Green Area\",\"24x7 Security Guard\"]', '[]', NULL, 'active', 3, 9, 'owner', 0, 'approved', NULL, NULL, 1, '2026-12-21 05:34:42', '2026-12-21 05:34:42', 'approved', NULL, NULL, NULL, '2026-12-21 05:34:42', '2026-12-24 00:49:43', NULL, 'admin', NULL),
(4, 1, NULL, 'Independent Room Set near Indrapuri Sector C', 'independent-room-set-near-indrapuri-sector-c', 'Affordable 1 room + kitchen set in Indrapuri Sector C, Bhopal. Suitable for college students and job holders. Separate entrance, tiled flooring, inverter backup, and easy connectivity to BHEL, LNCT, and Raisen Road.', '[\"Indrapuri Sector C\",\"BHEL Gate 2\",\"Raisen Road\"]', 5500, 'rent', NULL, NULL, NULL, 5500, 300.00, 'Bhopal', 'Madhya Pradesh', 'India', 'Sector C, Indrapuri, Near BHEL Gate 2, Bhopal', 0, 23.25120000, 77.46600000, NULL, NULL, 'rooms/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg', '[\"rooms\\/7MMrbHMTC8Sk4z1ldk2hPC4Gk9cE7FDlkdUbozjq.jpg\",\"rooms\\/S30oJls3tGgiPI20mSafYZpwgyy6UTiuZObh9dmb.jpg\"]', 0, 1, 3, 4, NULL, '[\"24hr Water Supply\",\"Car & Bike Parking\",\"Power Backup\"]', '[]', NULL, 'active', 1, 3, 'owner', 0, 'approved', NULL, NULL, 1, '2026-12-21 05:34:42', '2026-12-21 05:34:42', 'approved', NULL, NULL, NULL, '2026-12-21 05:34:42', '2026-12-24 00:49:43', NULL, 'admin', NULL),
(5, 1, NULL, 'Safe & Clean Boys PG Room in Shahpura', 'safe-clean-boys-pg-room-in-shahpura', 'Modern boys PG / co-living room in Shahpura Sector A, Bhopal. Includes bed with mattress, study table, wardrobe, high-speed WiFi, RO drinking water, and daily housekeeping. Great option for students and IT professionals.', '[\"Shahpura\",\"Shahpura Lake\",\"Bansal Hospital\"]', 7000, 'rent', NULL, NULL, NULL, 7000, 180.00, 'Bhopal', 'Madhya Pradesh', 'India', 'Sector A, Shahpura, Near Shahpura Lake, Bhopal', 0, 23.19990000, 77.42390000, NULL, NULL, 'rooms/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg', '[\"rooms\\/axiKbevIAKmMrFXnrwFaEKv7rdsTqCEi4nb5WYeG.jpg\",\"rooms\\/nsV0xYbUtev0wbJ1HmeWEMG886T0oXRG8Rb9d0TP.jpg\"]', 0, 1, 1, 8, NULL, '[\"High-speed WiFi\",\"Car & Bike Parking\",\"Power Backup\",\"CCTV Surveillance\",\"24hr Water Supply\",\"Fire Safety\"]', '{\"super_builtup_area\":null,\"carpet_area\":null,\"facing\":null,\"bathrooms\":\"1\",\"balconies\":\"1\",\"floor_no\":\"1\",\"total_floors\":\"5\",\"available_from\":null,\"brokerage_type\":\"standard\"}', NULL, 'active', 2, 4, 'owner', 0, 'approved', NULL, NULL, 1, '2026-12-21 05:34:42', '2026-12-21 05:34:42', 'approved', NULL, NULL, NULL, '2026-12-21 05:34:42', '2026-12-24 00:49:43', NULL, 'admin', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `room_drafts`
--

CREATE TABLE `room_drafts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `step` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`photos`)),
  `video_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `last_saved_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_options`
--

CREATE TABLE `room_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_options`
--

INSERT INTO `room_options` (`id`, `group`, `key`, `label`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'furnishing_type', 'fully_furnished', 'Fully Furnished', NULL, 1, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(2, 'furnishing_type', 'semi_furnished', 'Semi Furnished', NULL, 2, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(3, 'furnishing_type', 'unfurnished', 'Unfurnished', NULL, 3, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(4, 'tenant_type', 'anyone', 'Anyone', NULL, 1, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(5, 'tenant_type', 'family', 'Family', NULL, 2, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(6, 'tenant_type', 'bachelor', 'Bachelor', NULL, 3, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(7, 'tenant_type', 'girls', 'Girls Only', NULL, 4, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(8, 'tenant_type', 'boys', 'Boys Only', NULL, 5, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(9, 'tenant_type', 'company_lease', 'Company Lease', NULL, 6, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(10, 'amenity', 'wifi', 'High-speed WiFi', NULL, 1, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(11, 'amenity', 'parking', 'Car & Bike Parking', NULL, 2, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(12, 'amenity', 'ac', 'Air Conditioner', NULL, 3, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(13, 'amenity', 'power_backup', 'Power Backup', NULL, 4, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(14, 'amenity', 'lift', 'Lift / Elevator', NULL, 5, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(15, 'amenity', 'security', '24x7 Security Guard', NULL, 6, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(16, 'amenity', 'cctv', 'CCTV Surveillance', NULL, 7, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(17, 'amenity', 'water_supply', '24hr Water Supply', NULL, 8, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(18, 'amenity', 'gym', 'Fitness Gym', NULL, 9, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(19, 'amenity', 'swimming_pool', 'Swimming Pool', NULL, 10, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(20, 'amenity', 'club_house', 'Club House', NULL, 11, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(21, 'amenity', 'park', 'Park / Green Area', NULL, 12, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(22, 'amenity', 'fire_safety', 'Fire Safety', NULL, 13, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23'),
(23, 'amenity', 'gas_pipeline', 'Piped Gas (PNG)', NULL, 14, 1, '2026-12-21 05:31:23', '2026-12-21 05:31:23');

-- --------------------------------------------------------

--
-- Table structure for table `room_rejection_reason`
--

CREATE TABLE `room_rejection_reason` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `rejection_reason_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `search_logs`
--

CREATE TABLE `search_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `search_term` varchar(255) DEFAULT NULL,
  `filters` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`filters`)),
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `search_logs`
--

INSERT INTO `search_logs` (`id`, `city`, `search_term`, `filters`, `user_id`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 03:38:43', '2026-12-07 03:38:43'),
(2, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 04:05:39', '2026-12-07 04:05:39'),
(3, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 05:26:58', '2026-12-07 05:26:58'),
(4, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 05:37:03', '2026-12-07 05:37:03'),
(5, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 05:43:35', '2026-12-07 05:43:35'),
(6, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 05:50:07', '2026-12-07 05:50:07'),
(7, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 05:58:10', '2026-12-07 05:58:10'),
(8, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 06:20:27', '2026-12-07 06:20:27'),
(9, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-07 06:37:35', '2026-12-07 06:37:35'),
(10, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-16 03:18:54', '2026-12-16 03:18:54'),
(11, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-16 03:48:30', '2026-12-16 03:48:30'),
(12, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-16 04:05:24', '2026-12-16 04:05:24'),
(13, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-16 05:15:49', '2026-12-16 05:15:49'),
(14, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-17 04:15:02', '2026-12-17 04:15:02'),
(15, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-17 04:30:00', '2026-12-17 04:30:00'),
(16, 'Bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-18 01:51:06', '2026-12-18 01:51:06'),
(17, 'Bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-21 04:48:56', '2026-12-21 04:48:56'),
(18, 'Bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-21 05:05:12', '2026-12-21 05:05:12'),
(19, 'Bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-21 05:56:14', '2026-12-21 05:56:14'),
(20, 'Bhopal', 'Bhopal', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-21 06:21:15', '2026-12-21 06:21:15'),
(21, 'Bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":\"3\",\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-21 23:23:04', '2026-12-21 23:23:04'),
(22, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-23 23:59:30', '2026-12-23 23:59:30'),
(23, 'bhopal', 'bhopal', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-24 00:14:56', '2026-12-24 00:14:56'),
(24, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 00:48:34', '2026-12-24 00:48:34'),
(25, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 00:54:55', '2026-12-24 00:54:55'),
(26, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 01:07:28', '2026-12-24 01:07:28'),
(27, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 01:18:01', '2026-12-24 01:18:01'),
(28, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 01:37:34', '2026-12-24 01:37:34'),
(29, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 01:42:45', '2026-12-24 01:42:45'),
(30, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 01:56:39', '2026-12-24 01:56:39'),
(31, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 02:01:55', '2026-12-24 02:01:55'),
(32, 'Bhopal', 'Bhopal', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-24 02:09:31', '2026-12-24 02:09:31'),
(33, 'Indore', 'Indore', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-24 03:46:25', '2026-12-24 03:46:25'),
(34, 'bhopal', 'bhopal', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-24 04:15:08', '2026-12-24 04:15:08'),
(35, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 04:27:43', '2026-12-24 04:27:43'),
(36, 'bhopal', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', 1, '::1', '2026-12-24 04:36:23', '2026-12-24 04:36:23'),
(37, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-24 04:46:59', '2026-12-24 04:46:59'),
(38, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-24 05:00:13', '2026-12-24 05:00:13'),
(39, 'Indore', 'Auto-Detected', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":true}', NULL, '::1', '2026-12-24 05:12:18', '2026-12-24 05:12:18'),
(40, 'bhopal', 'bhopal', '{\"min_rent\":null,\"max_rent\":null,\"property_type_id\":null,\"property_category_id\":null,\"min_area_sqft\":null,\"max_area_sqft\":null,\"is_auto_detected\":false}', 1, '::1', '2026-12-24 05:19:28', '2026-12-24 05:19:28');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('154zOZGnEjDwgOOGoNCMmdPsZNeHT2vfS6OVCVfS', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUWY3ZUtXeWphcFNFZkZkR0lGNENtSGE0NWY0ZEgydWxXZG5VWHhsTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798102341),
('1SsNseFqQRPcroiUbkmT4p1uY2PS5FtjJGsUvBvo', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWJBUndUZks3ejJoajdZQU9hRmpCcHlpWVhiYWswUm9rbHB4MjJQNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3NhZmV0eS10aXBzIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105836),
('2DEICctpZRUSulXjgRzSr7uQSFLlInDctHOQms9G', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2ZWSnFXRFhCcGRpUU94ZmtJSHZUckhtSmZDVndqUjQwUWVBSEpHNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798103472),
('3ZqdwHYFHHJZlz7vNUiDBCNGFdlL3tgLWvPrRTwr', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmMwcFhQUENqSWswQWdQRUFzUzFSbTU1anlEYmRsNUhUbzQ0ejVuYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106969),
('4Y9dZ5JPlMNqNiTnjInPdhoJXSF07aJVmlRmvcJd', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoickRnS2h2RXVjaEM4dk1vcnFWa2l4Zm1pZmFaRmdDZWtWR1FNSXVwYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9mYXEiO3M6NToicm91dGUiO3M6OToicGFnZXMuZmFxIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105950),
('5zCXfjjwWKlgpFgJ3x2hwtRAb3L56C2NI9KBcRIZ', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZTBFVDNtNk1BMlFZSVVzYmQ3dDlPR0xNS2kxdVhzaUdqWFVrYklBbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3Rlcm1zLWFuZC1jb25kaXRpb25zIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105835),
('75cUVzWy1TQ53KWKrL4hfl2dgO5vEpg9SMHSekV9', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia2pLdHo1R25DRmE5aW1iZTYyT01wU0lhWExiMGVyc0pWdzU5OVl0UCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798107754),
('AUDDGAQq76UZuvG1FOO9G8isnxJOLPt0VlsM99Ol', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTDk4Sm56YVoxa2pESHNLWGFvOEpFbGp0bXpoRjFkWjdBcDhiMUFkYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9tYXAtc2VhcmNoIjtzOjU6InJvdXRlIjtzOjk6InJvb21zLm1hcCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798107087),
('AWGMWLxTtM8Aj8T77QTeJiR1q6OM1DnyRXE0KClv', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWUySG93aVcxTVBRY09rdlFkZzBtd0hGWTVoRlhLcVIwbGJOSDZTayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3ByaXZhY3ktcG9saWN5IjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105835),
('B2FIWWW0kuDxFFobaNNlIh4iWFEX0tGEgxOXn4zA', NULL, '::1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVGZPYllJTm5wVEhRemd5c2poY2hIN044ZFM4ZGxMZUhjMm5jUzRtaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL2Nvb2tpZS1wb2xpY3kiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110751),
('b7XDeuWBYlEdekfZVtJTkXDOVYSxmJPHEdOe7kqO', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTEwc2VzU2h1bGpQRWZ4YWhJRU1WUlJoekVoeURJM283WjZCVFZKRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9mYXEiO3M6NToicm91dGUiO3M6OToicGFnZXMuZmFxIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110715),
('BHRMRhh4inAc1hCoMACEqMAPAw8cK2SKIVb8YTl6', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2JqZ2pkZ2RBYkxmYm12dVVUYUJEa2tuZU9VTjNCUUw4enF6N2s5eiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106809),
('D9oBwcyCz4WunRJ0vJF1SR6DN92qPMa2Z8Hsnffc', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieUFtbGdYaldpaDFEQUdOOUJCRG1ndVFsZG9hSHZmWUlDaGVnWWhidSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3NhZmV0eS10aXBzIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110717),
('dseYmfoh7k5YdjL22jaokkgxnvTzBBHrreAQD1Ig', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWUZIUW81czlTalAyMWc2SVVIVlkyb3M1WEpNQzdWZ0N1a2tkMVNNcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110751),
('Ec7HUEikzRp8zmNqjpuEPRpwYk3vu1XlhvSHBGfE', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXJTRllGWGt2OXRWbXNKZTlwUzdjUXFybWtuUUVQV0NvbWxsRmtoMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9jb29raWUtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJjb29raWUtcG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798102349),
('GTzp6zcI4aoTodOa2USrFjJBRltEQMmOROVe6uHH', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNnk3dEhHZlQzYVdWWXpTTW9HMnVxMUx2ODJYVzhxVnRLZVpLRTN2biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798107318),
('GU7UMeBSvhCBoPRbsec82dJZKyBAqEZEvYC9QQ9r', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiekMzSzRSWDZQa2hSSVl3ZGNTNzVySGJ1WnFiMHUwUk9xMGtVbWpLUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9jb29raWUtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJjb29raWUtcG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110716),
('h3qc0umlkacuWwTb5QigZSrYOZGphfHgEgfJ6Z4i', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0FXNlp4MnhkZmhXMWVwb2VqYnVqS1ZOTGlZTlJ6V2dhc1FDZ0Q3YiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105338),
('hjcXwxXwHaTeEczIEfgx90KeBK2RX0x2AVaYLXF6', NULL, '::1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaHhyYXhGR3FhTm1wZFNTcmo5QVFHNXlkUllnMjE2V05DUE8xbGkxdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL2Nvb2tpZS1wb2xpY3kiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110808),
('HjH75azG08Ems8xUQdd7NJ9tH8QCUm6ZJP6iL36W', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDNnOExhMlkzN2RRNFlxVWYwODdheVg5eGMza2lIYklxdWVuaGRKaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798108522),
('hkI4gd9o34DdCYOUk2JZWtfS5cZJofl34Ont6j3J', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclZueFU4czNXTjh0M2VBUUEzQ3NSdndLbnpmWXZnMEZ2QUxPQzVTbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ibG9nIjtzOjU6InJvdXRlIjtzOjExOiJibG9ncy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106808),
('hNMKxkBluH9G487ioQ4GRAH4mMXW01PbI2Ar0iPy', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWUJoVVFqbjJ5WEpOVm1LWVJldksxM21oeG51ZUFIa3YwQWZDbmw3ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110717),
('hTzgYwDoy6DPNvZgHAT8bINC9PVRObrvnCSIF9GN', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWI2Q1pUODRaSkVTdXV6S1p2eXJOVVRjNmZMZjQwdnV5eTVyTUlZZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106172),
('Hub4RTWCTq3YocaE2GzceIBphfwwzs78bniOVzHc', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidVFFb1k4cXlIYlk1bE5Bd0lZWTlSa0luQk9HdVNTN2FiNVlQSlNRTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105352),
('iKK6t4Foln7Awe0iq1fuQlzoFY7iCWPyA239FTxj', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVmRaZmdwYUkwc2h6enJzQng2NFZvNU1wbHdmUllpUHVsdVIydFpDViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798103601),
('ilawR9tmrCap9ulxfKXWMtkyR9ShpF1cj92ZxIFn', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRG9Uc2JvdUtVMUdQYnQ3M3RHbko4VnpNUHp1YUlFWDBkWGpNZ2U4WCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovL2xvY2FsaG9zdC9yZW50L2FkbWluL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vbG9jYWxob3N0L3JlbnQvYWRtaW4vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE1OiJhZG1pbi5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798110718),
('jcdXRQyM24MIYpxCsgXY5aCcmlthoTh2U3h0ZHPZ', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0tVRTRsZXpkQTJsYXJFN3pOVU5EYnRhSjg0Q0xlWWR1VEdlR0J6ZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110716),
('jf0fif60eTqwXDyxrDfw9Bh7BW9mJ2trXNLBU3de', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGFwamhHNXc3Zlcyb2t1bWJmbmVwUVBvYWhraFZtOFNFUHhyZDVJdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106934),
('JhvWs8y0eJ2VmMJvzSzh7mlQUNXlQ6LRvq57eRph', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidlRUYVBZamwyUTIwUkpvWW43R05VN3lSYVhjQ0hORVR0WkhXWTZIbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105493),
('kD3hKblFQCiIoRMRdQ4LCuhHMMA6xFCSoDH4ssjk', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienBGYVhlU1Q3dTJsTEZycEFUYzZ0a3MwMFRXWldNVWw1U0tHd0tDRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105659),
('LrbpIZMjaM7uXSNqsLeRxuyTf4KoJeeb3vmUpvfp', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHpwTVRZZmxQSUUxVERyV2FlTzRveUEwRFF2OUx5Q1lzbEZBZU1DYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3Rlcm1zLWFuZC1jb25kaXRpb25zIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110717),
('mDdmkEOWA52ylaZw8nuM9mrHwPYO47KvZlJgbYRY', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclJudjh4eGw4YlluWm1WN3dtR2ZYTlVyNVA5amwxUzJHMExkTVpncSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798108048),
('Moak6oUFDvMEzcPRKSTnwxLjE1Lgos8J4LzhJEC2', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczl4WUpGZVN1S0Y1a0UzbXY4M0xvV1lvWU1CTXYwVmZCVGx5eWs0cSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ibG9nIjtzOjU6InJvdXRlIjtzOjExOiJibG9ncy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106585),
('Nvrel34Ebk0ITUGIpzcUzdYyLYuvxlWA9LgZKVqr', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidnBrazNTT3ZuaDJuWUpPTlBZWlpORnc5NERHWDdEZllUNnptV2ZkcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9jb250YWN0LXVzIjtzOjU6InJvdXRlIjtzOjEzOiJwYWdlcy5jb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110716),
('O7D0yIyKM8NwNJ65f7NN9U9CfSpf4TI7YVvRBWtl', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY1A2QzVjVHhHdFduT0xZZEZXVkpFSWhwbnhzWUYxbktoTnZtVVY4RCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL3ByaXZhY3ktcG9saWN5IjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110717),
('OM3Z3dIYenuC3SAB8mPhrMVScVMVRha8KM4itfAX', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWld5VVdwNjc1SThqSmNSOGY2c3BhN2Z2VjU5djJMd25kandTdFFVVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105837),
('pA3nFt5Fa1YZBtUfewpb6QIVcFEHX2qGIJeMWAM1', NULL, '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiWnZNazl1b1RFWXRSN3BVMHJEZEl0VFE1WVV3ejdYYUtHZVRyRmlJViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODM6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ibG9nL2NvbXBsZXRlLWd1aWRlLXRvLWZpbmRpbmctYS1zYWZlLXJvb20tZm9yLXJlbnQtaW4tYmhvcGFsIjtzOjU6InJvdXRlIjtzOjEwOiJibG9ncy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJ1c2VyX2NpdHkiO3M6NjoiSW5kb3JlIjtzOjg6InVzZXJfbGF0IjtzOjc6IjIyLjc0ODMiO3M6ODoidXNlcl9sbmciO3M6NzoiNzUuODcxOCI7czoxNzoibG9jYXRpb25fdmVyaWZpZWQiO2I6MTt9', 1798108970),
('pG6Eqy63ZH8L0ifWBxrKl5IilXDO7oJmywb61hQv', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidnNSNHZHWnp5WkJuOG1BNUM5N3Z6aUU0ckxmdEFBNWV2U1JicEl1RiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798103810),
('PQzKB0OVd7Ipsvv6Gc27hah11xNpLcTUvz6AFDCI', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiblFrc3NiQ0RFd3o2dmdNT09td1N0VWIxd2R1VDhlVDlpZHVtdUJjYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798102992),
('pYufwu9Zcc4cQoF3x9k56fzwCYllkqge7Ne6EGUP', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMENLbk9nVnBzVmZTRmo4ZVpWeEh5djh4d1ZuU3ZvVGtPbEhxNTZGVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9jb29raWUtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJjb29raWUtcG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798103473),
('qedOWDbX4FAEWiTC3F1TrUaaRB57WT20Bnr399nb', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclp5bnlPT0dnU2RkaXlPN3RoamMzVDlsU3ZSMzdFQTNmNEtlZGxuNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yb29tcz9wdXJwb3NlPXJlbnQiO3M6NToicm91dGUiO3M6MTE6InJvb21zLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798108523),
('Qhl9jqNg02QN0cdTCW3dG6hArL7cuD1Q26ImCoJD', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmZhZE8yR1ViUzBVbk9CbWRScmtPTUQ5MkFiV0lDODZERVBMMTYxTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL2Nvb2tpZS1wb2xpY3kiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110718),
('QJjhaUbOETj2mZ4xlL5asfgItkz5box42UODFTHA', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVk3UnR6TWhBd2N3dEJxWVBUNTBIT3BnNWNjWWxKNFdrYUF4VlZ1aiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL2Fib3V0LXVzIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798105835),
('qlkXsJx6rBnxtcbCMp7EQuffAlKfG4g52Wr3Aemq', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkxSSTVESnhCTzdZNWxIUm01RHlucmhHWWdGbHNnWWNPbHFSazlNVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9jb29raWUtcG9saWN5IjtzOjU6InJvdXRlIjtzOjEzOiJjb29raWUtcG9saWN5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798102993),
('RFaYVoVOjJO0u4jy1FCpck80XLGXHNCTql6knTUv', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia1N6VmdhZnlDeVg0eWVOZkl1dlAxVTZOQTg4aEo0aVY4cW9kM0pHcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798103472),
('RGqlV9qLFVLjPxP4lGqqgaQTL2MuLsuCKECBCXyf', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUtvQUx3WlBzc29jOE5hZ2ltdFBjczVjekxveUY0a1E4a1pERVlldyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110715),
('ri3OnYIEp1jb6sL4mRBYrcnY2XIEZUpx0r961Ar1', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZlRqSkx2aUlnVWNRMHFTSTJKdHVGNE45cXZacW1uY0FWZzF2Q1dVUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106808),
('rLobMhmfDM11MIW547C1mgPoisguHGRh8LlRTKjO', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWUzbk1BNFdnU0VMRW9ZeUl4c2x6VmFVcWhBdERDdldnSTBBeWRENyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yb29tcz9wdXJwb3NlPXJlbnQiO3M6NToicm91dGUiO3M6MTE6InJvb21zLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110714),
('S8jbmOoLovtOM1PYHRn691ABO1P82E2P1lgo1idC', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXNwS2FTbkhpdXFvcHpSbzE1alhSdUU0cFRmRElYSmk4VUwxYWJqOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9wYWdlL2Fib3V0LXVzIjtzOjU6InJvdXRlIjtzOjEwOiJwYWdlcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110717),
('sB2YTlDZGNwrMb7Nw9L2SHcXUtH4KsdvzbB9ZqEV', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamMyN0JNZ1YzRkltTDZ4NHBmTkplT2lkS0ZTdHRzVmY3M1J0V3hVNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110714),
('t5HeTJnTgNpM8PdxilHaP6Lh7BaqEwuyN9rVxMHL', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWc2OXN6YmpQdEtRbjFpT3hlZzNGcDNZZzhkbGliU01Bd29WMkpuTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106314),
('t8hLoqj5EgD35FIGSvIHJKFVoJFZGJY6P2kJ631W', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT2wxNXNQSms1VFZQTTloWlNObGJlY3E2bEtLYlQxc3duek9HaUhQZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798105951),
('tE41DP4QNRmpJdCVRe1SfVMduKjeHNeBbR10UwnX', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHpIVXJPTEl3N0Rlc25iMVBPVWRPcFBWYlBzSUs0UGNjV1JCUDE3NCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ibG9nIjtzOjU6InJvdXRlIjtzOjExOiJibG9ncy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798105658),
('tmxEVFxLcEQH634mPuxTJ4ZHCCSW2ds34I6p1Ua8', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiekVGYzRZa0RBemxGOUVyb08yVFRFTFd1TjhpbVBvS3Jsc0FLVzBDaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yb29tcy9zcGFjaW91cy1zaW5nbGUtcm9vbS1uZWFyLW1wLW5hZ2FyLXpvbmUtMSI7czo1OiJyb3V0ZSI7czoxMDoicm9vbXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110714),
('UvHzkeyipdF9EUqKqCMtjjlEZzDPKDGuk4cjv8Yt', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWtodmUxVjRFcVFwSHdsZ3JLa2F2TDk0WkJ2d0J4SzEzck9mWTZQMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106474),
('VMcPjWLfGkvYxGzZVQHaqHpVcCf1cX46jCdfu1EC', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiSmtlcGhoc3pqQXJnSUw4YnlOeVl4SGxxc0lrcGhpVjFaYVFqcUZzZiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czozOiJ1cmwiO2E6MDp7fXM6OToidXNlcl9jaXR5IjtzOjY6ImJob3BhbCI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMWVjMTE0MDY1NWQxYmIyYzliYzAwMTJmZjNhYjQ3ZDFkNjMwYzg0MTkyMjM5ZDJhMTM0OTFlY2ZhMTZhYTdkMSI7czoxODoiYWRtaW5fbG9nZ2VkX2luX2F0IjtpOjE3OTgxMDcxOTY7fQ==', 1798109967),
('vNaa22I15ZU7x5YgONYfbzKBlhNZ2iifQKWLSk4E', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNXlWbHVRTks2SDlmVHVjdjA5dWxrSEZYcVV2dTBhYThST3FiaURhNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9mYXEiO3M6NToicm91dGUiO3M6OToicGFnZXMuZmFxIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106081),
('vr9mrfpBT5wxjl09WYT2X3ggOvka5MOeGe9UEBuk', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWZWN0JnUXdKUTV4QXdLTjNOVXA5MnZuVlExZUtQa2JONGdISXRUVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106081),
('vSkuU4my09xzAKi9JbXlPJNJe4NuLSd8xrCvjciN', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0NjVkx1R1hiaDUxODZ1dkpsNlRVa1RiS0cyVU8ybEFIZGtvTVVWMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106809),
('VuZ2RlKhbxGifHPHwQR3lY4ZEBOUgRBkiggWzsIp', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjFBd05MUjhnMlE3RFV1Y1VQMXA3aXRLdHVQNGttcENlMWQzUG5wbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110716),
('vzI15WoBNBSajp2vQTqYzXaNzyWXeAwSqlm4P8Hv', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWtTVEdMTDVyZ0MyUnhOTkJKYk5qRGRkWTZqc3gwdUpDM0l3bzlrOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9tYXAtc2VhcmNoIjtzOjU6InJvdXRlIjtzOjk6InJvb21zLm1hcCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110714),
('W9RKVaUHd3Eh0k4WVRGjBbDg5Y5pm7gsqCR8djM9', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia1VaTXlEaGVNbUcwTllNcUJMVjg5NG55N2t6Nkw0UllWUXNMZG5XViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106896),
('wF5iXMIWLe14DUvrMyz3iBXzrkEPERkdOfqyzeYs', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3NwRlNlSmV2NDR6SEJnbzRqQzBXNkFHdjJLcldCdWV6WEdhRkptVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798103472),
('wVevlITid4kYQwBPzAtXToT5A646yus0b5wb9vgz', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjZ1YjlIc1M2d2RpR1EwclN4eHYzZEdyR1dqSk54NEExQlM1Qmg0WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110751),
('wYnpwTcSUTyjKW7PG9ZmpcyZaX3ZTfh5Oy8Q4J0v', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY1ZnZTFYSVpVSGRiSTB6Z29uUTlWUXRRUmxIOEJta2tzTHNETFp1RCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9zaXRlbWFwIjtzOjU6InJvdXRlIjtzOjE2OiJzZW8uaHRtbC1zaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798110716),
('YFPBXIgspA1aps4CbExpaGNxM0HCdeYmc56VPaoa', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibExTZW9qMkdoZ0FCQ3VLT2dyU3J0Q0xkYmNTUFRvYklkUDhoOTltQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798106315),
('YIL1RClbffrlVQ9j5OxlUXOOqof6x5BYXzLjAskv', NULL, '::1', 'curl/8.13.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSVhqS0wzNjlaaDZtWVdnazFjc1c3bzd5N0RVdm5rb2RNeWdRS0czWSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovL2xvY2FsaG9zdC9yZW50L2FkbWluL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vbG9jYWxob3N0L3JlbnQvYWRtaW4vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE1OiJhZG1pbi5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798110751),
('YvMgRbPqHch5CsYHcK1EBie1My6fMFxzK5dOp3yG', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFc1ZDF6TENaeTdlZ0xDSml4QVBtMVBkdG1acG52Z3laT1BWSDE1eSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ibG9nIjtzOjU6InJvdXRlIjtzOjExOiJibG9ncy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798110715),
('ZFLhKiaHhIQj0tEnEDArYScUyfHjxsYxPTJQpbnf', NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclBUNXc2SWJBNExUQVhaTFJGS1Jqd1hza1ZPaDRkWlI5QTZkRE9paSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvcmVudC9ob3ctaXQtd29ya3MiO3M6NToicm91dGUiO3M6MTg6InBhZ2VzLmhvdy1pdC13b3JrcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798106474);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'referral_enabled', '0', 'boolean', 'business', 'Enable Referral System (1 to enable, 0 to disable)', NULL, '2026-12-17 03:24:54'),
(2, 'wallet_enabled', '0', 'boolean', 'business', 'Enable Wallet System', NULL, '2026-12-16 07:59:36'),
(3, 'promo_enabled', '0', 'boolean', 'business', 'Enable Promo Codes', NULL, '2026-12-16 07:59:34'),
(4, 'module_rent_enabled', '1', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-16 07:35:03'),
(5, 'listing_fee', '199', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(6, 'featured_fee', '99', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(7, 'unlock_fee', '49', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(8, 'listing_fee_enabled', '0', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(9, 'unlock_fee_enabled', '0', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-07 05:11:10'),
(10, 'module_sell_enabled', '0', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-21 05:31:24'),
(11, 'module_colonies_enabled', '0', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-21 05:31:24'),
(13, 'dual_approval_enabled', '1', 'text', 'general', NULL, '2026-12-07 05:11:10', '2026-12-16 05:20:53'),
(14, 'website_name', 'ApnaNest', 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-24 04:52:27'),
(15, 'contact_phone', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(16, 'contact_email', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(17, 'company_address', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(18, 'business_hours', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(19, 'primary_color', '#14181F', 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-24 01:32:25'),
(20, 'secondary_color', '#C8A45D', 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-24 01:32:25'),
(21, 'facebook_url', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(22, 'twitter_url', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(23, 'instagram_url', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(24, 'linkedin_url', NULL, 'text', 'general', NULL, '2026-12-07 05:37:46', '2026-12-07 05:37:46'),
(25, 'default_hero_image', 'default_hero/apnanest_luxury_hero_1920x600.webp', 'text', 'general', NULL, '2026-12-16 03:38:40', '2026-12-24 01:55:59'),
(26, 'maintenance_title', 'Website is currently under maintenance', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(27, 'maintenance_message', 'We are improving your experience and will be back soon.', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(28, 'maintenance_reopening_at', NULL, 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(29, 'maintenance_mode', '0', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 05:38:45'),
(30, 'registration_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(31, 'login_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(32, 'guest_access_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(33, 'new_listings_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 05:38:56'),
(34, 'property_listing_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(35, 'property_enquiry_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(36, 'contact_unlock_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(37, 'subscription_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(38, 'payments_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(39, 'owner_panel_enabled', '0', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(40, 'owner_module_enabled', '0', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-21 04:48:48'),
(41, 'user_panel_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(42, 'mobile_api_enabled', '1', 'text', 'general', NULL, '2026-12-16 04:10:09', '2026-12-16 04:10:09'),
(43, 'broker_module_enabled', '0', 'text', 'general', NULL, '2026-12-16 05:38:39', '2026-12-21 04:47:38'),
(44, 'registration_image', 'settings/apnanest_register_900x1100.jpg', 'text', 'general', NULL, '2026-12-18 01:08:48', '2026-12-24 04:52:31'),
(45, 'auth_modal_image', 'settings/apnanest_login_900x1100.jpg', 'text', 'general', NULL, '2026-12-18 01:16:01', '2026-12-24 04:45:15'),
(46, 'mail_host', 'smtp.gmail.com', 'text', 'general', NULL, '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(47, 'mail_port', '587', 'text', 'general', NULL, '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(48, 'mail_username', 'gannoterohit@gmail.com', 'text', 'general', NULL, '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(49, 'mail_password', 'eyJpdiI6IkdFK0lRb2NkbFlaOWI3eUx3QkJzcnc9PSIsInZhbHVlIjoiK2lxbmZqSVE5YmE4NEpCU0l0T25zc1RFeXJVeElPSkV2Y3FmVlc5dTF4dz0iLCJtYWMiOiI2OGE0MjM2ZDIyMGY1ZWQ4OTNkZTFmNGFiNTQzZjBlYWY3OTdiZjE1ZmNiNmU0Y2Q0MGJiYjg4NzdhM2ZkMWQ2IiwidGFnIjoiIn0=', 'text', 'general', NULL, '2026-12-19 03:50:24', '2026-12-19 03:50:24'),
(50, 'colony_owner_module_enabled', '0', 'text', 'general', NULL, '2026-12-21 05:03:31', '2026-12-21 05:03:31'),
(51, 'theme_bg_primary', '#FAF9F6', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(52, 'theme_surface_secondary', '#FFFFFF', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(53, 'theme_dark_secondary', '#1E242D', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(54, 'theme_accent_hover', '#B5914B', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(55, 'theme_text_primary', '#14181F', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(56, 'theme_text_secondary', '#5A626E', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(57, 'theme_text_on_dark', '#FAF9F6', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(58, 'theme_border_subtle', '#E6E2D8', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(59, 'theme_status_verified_text', '#2F6F4E', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(60, 'theme_status_verified_bg', '#EBF5EF', 'text', 'general', NULL, '2026-12-24 01:32:25', '2026-12-24 01:32:25'),
(61, 'cookie_consent_enabled', '1', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(62, 'cookie_banner_heading', 'Your Privacy & Cookie Preferences', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(63, 'cookie_banner_description', 'We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(64, 'cookie_accept_text', 'Accept All', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(65, 'cookie_reject_text', 'Reject Non-Essential', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(66, 'cookie_customize_text', 'Customize Preferences', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(67, 'cookie_save_text', 'Save My Preferences', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(68, 'cookie_policy_url', '/cookie-policy', 'text', 'general', NULL, '2026-12-24 03:17:06', '2026-12-24 03:17:06'),
(69, 'cookie_consent_days', '180', 'text', 'general', NULL, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(70, 'cookie_policy_version', '1.0', 'text', 'general', NULL, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(71, 'cookie_policy_updated_at', '2026-12-24', 'text', 'general', NULL, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(72, 'cookie_policy_intro', 'This Cookie Policy explains how RoomRental uses cookies and similar browser storage technologies when you visit our website, browse rental or sale listings, or interact with our services.', 'text', 'general', NULL, '2026-12-24 03:17:07', '2026-12-24 03:17:07'),
(73, 'faq_content', '[{\"question\":\"How do I schedule a property visit?\",\"answer\":\"Open any listing, unlock or send a direct enquiry, and coordinate your preferred visit time directly with the host.\"},{\"question\":\"Are utilities included in the monthly rent?\",\"answer\":\"Utility inclusion varies by property. Check the property description and amenities section or confirm electricity and water terms during your visit.\"},{\"question\":\"Should I pay advance money before visiting?\",\"answer\":\"Never pay any token money, visit charges, gate pass fees, or security deposit before physically inspecting the property.\"},{\"question\":\"How is property verification handled?\",\"answer\":\"Listings go through manual moderation for accurate rent, deposit, location, photos, and availability before appearing live on the platform.\"},{\"question\":\"Do I have to pay brokerage on direct listings?\",\"answer\":\"No. Verified direct listings let you connect directly with property owners or our team with zero hidden brokerage charges.\"},{\"question\":\"What documents do I need for a rental agreement?\",\"answer\":\"Usually a valid government photo ID (Aadhaar\\/PAN\\/Passport), passport-size photos, and college or employment proof if requested by the landlord.\"},{\"question\":\"How much security deposit is usually required?\",\"answer\":\"For single rooms and PGs, deposits are commonly equal to 1 month of rent. For 1BHK\\/2BHK flats, deposits typically range between 1 and 2 months of rent.\"},{\"question\":\"What if a listing looks outdated or already rented?\",\"answer\":\"Use the Report Listing button on the property detail page or contact our support team so we can quickly verify and update its availability.\"},{\"question\":\"How does contact unlock work if a payment fails?\",\"answer\":\"If an amount is debited due to a network error without unlocking the contact, it is auto-reversed by your bank or payment gateway within 5\\u20137 business days. You can also share your transaction ID with support.\"},{\"question\":\"What is the typical notice period before vacating?\",\"answer\":\"Most residential rentals require 30 days written notice before moving out to ensure a smooth deposit settlement. Always confirm the exact notice period in your rental agreement.\"}]', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:22:28'),
(74, 'home_hero_trust_items', '100% Verified Properties\nZero Hidden Fees\nDirect Owner Contact', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(75, 'home_budget_title', 'Shop by your monthly budget', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(76, 'home_budget_subtitle', 'Find properties in your ideal price tier', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(77, 'home_hiw_title', 'How it works in 3 simple steps', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(78, 'home_faq_title', 'Frequently asked questions', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(79, 'home_cta_title', 'Ready to find your next home', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(80, 'home_cta_subtitle', 'Discover curated living spaces on RoomRental with honest details, real photos, and direct enquiries.', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(81, 'home_cta_primary_text', 'Explore Rentals', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(82, 'home_cta_secondary_text', 'Explore on Map', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(83, 'home_why_enabled', '1', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(84, 'home_why_title', 'Built for stress-free moving', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(85, 'home_why_subtitle', 'Transparent, direct, and verified renting without broker spam.', 'text', 'general', NULL, '2026-12-24 04:12:14', '2026-12-24 04:12:14'),
(86, 'hiw_hero_eyebrow', 'Simple & Transparent Renting', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(87, 'hiw_hero_title', 'How RoomRental Works', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(88, 'hiw_hero_highlight', 'For Verified Rentals', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(89, 'hiw_hero_description', 'Discover verified rooms, PGs, and flats with clear pricing, real photos, and direct enquiries — zero brokerage hassle.', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(90, 'hiw_primary_button_label', 'Browse Rentals', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(91, 'hiw_secondary_button_label', 'Explore on Map', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(92, 'hiw_seeker_eyebrow', 'For Tenants & Students', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(93, 'hiw_seeker_title', 'Find & Move Into Your Next Home in 3 Steps', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(94, 'hiw_seeker_description', 'Filter by city, locality, and monthly budget, inspect in person, and finalize directly with peace of mind.', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(95, 'hiw_owner_eyebrow', 'For Property Owners', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(96, 'hiw_owner_title', 'List & Rent Out Your Property Smoothly', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(97, 'hiw_owner_description', 'Submit accurate property details and real photos to reach genuine tenants without spam calls.', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(98, 'hiw_owner_button_label', 'Contact Team', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(99, 'hiw_safety_title', 'Your Safety Comes First', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(100, 'hiw_safety_description', 'Always inspect properties physically during daylight hours, pay only via traceable UPI/bank transfer after verification, and sign a clear written rental agreement.', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28'),
(101, 'hiw_safety_button_label', 'Read Safety Tips', 'text', 'general', NULL, '2026-12-24 04:22:28', '2026-12-24 04:22:28');

-- --------------------------------------------------------

--
-- Table structure for table `social_accounts`
--

CREATE TABLE `social_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `provider_id` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_assignments`
--

CREATE TABLE `staff_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `scope_type` varchar(255) NOT NULL,
  `scope_value` varchar(255) NOT NULL,
  `scope_label` varchar(255) DEFAULT NULL,
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('pending','active','expired') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_usages`
--

CREATE TABLE `subscription_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `usage_type` enum('listing','contact') NOT NULL,
  `used_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `avatar` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `agency_name` varchar(255) DEFAULT NULL,
  `agency_address` varchar(255) DEFAULT NULL,
  `agency_gst` varchar(255) DEFAULT NULL,
  `broker_license` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `admin_role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `team` varchar(255) DEFAULT NULL,
  `is_staff_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_admin_login_at` timestamp NULL DEFAULT NULL,
  `force_logout_at` timestamp NULL DEFAULT NULL,
  `referral_code` varchar(255) DEFAULT NULL,
  `referred_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `wallet_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `free_unlocks` int(11) NOT NULL DEFAULT 0,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_status` varchar(255) NOT NULL DEFAULT 'pending',
  `broker_verification_status` enum('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `broker_verified_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `is_broker_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured_agency` tinyint(1) NOT NULL DEFAULT 0,
  `featured_agency_expires_at` timestamp NULL DEFAULT NULL,
  `broker_rating` decimal(3,2) NOT NULL DEFAULT 5.00,
  `broker_reviews_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `broker_approved_at` timestamp NULL DEFAULT NULL,
  `broker_rejected_reason` text DEFAULT NULL,
  `broker_total_listings` int(11) NOT NULL DEFAULT 0,
  `broker_active_listings` int(11) NOT NULL DEFAULT 0,
  `broker_featured_listings` int(11) NOT NULL DEFAULT 0,
  `broker_subscription_expires_at` timestamp NULL DEFAULT NULL,
  `broker_subscription_listings_limit` int(11) NOT NULL DEFAULT 0,
  `broker_subscription_listings_used` int(11) NOT NULL DEFAULT 0,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `block_reason` varchar(255) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `web_push_token` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `agency_name`, `agency_address`, `agency_gst`, `broker_license`, `email`, `avatar`, `email_verified_at`, `password`, `provider`, `provider_id`, `phone`, `city`, `role`, `admin_role_id`, `team`, `is_staff_active`, `last_admin_login_at`, `force_logout_at`, `referral_code`, `referred_by_id`, `wallet_balance`, `free_unlocks`, `is_verified`, `verification_status`, `broker_verification_status`, `broker_verified_at`, `verified_at`, `is_broker_active`, `is_featured_agency`, `featured_agency_expires_at`, `broker_rating`, `broker_reviews_count`, `broker_approved_at`, `broker_rejected_reason`, `broker_total_listings`, `broker_active_listings`, `broker_featured_listings`, `broker_subscription_expires_at`, `broker_subscription_listings_limit`, `broker_subscription_listings_used`, `is_blocked`, `block_reason`, `admin_notes`, `fcm_token`, `web_push_token`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Rohit', NULL, NULL, NULL, NULL, 'rohitgannote9009@gmail.com', NULL, '2026-12-07 04:13:45', '$2y$12$C0OzPR7eiGJoonBGoofUZ.TbZkecciZE5mhp1dfxgts7gIpWyH/7y', NULL, NULL, NULL, NULL, 'admin', 1, NULL, 1, '2026-12-24 04:43:16', NULL, 'JR64OYMB', NULL, 0.00, 0, 1, 'verified', 'pending', NULL, '2026-12-07 04:13:45', 0, 0, NULL, 5.00, 0, NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-07 04:13:45', '2026-12-24 04:43:16', NULL),
(2, 'rohit', NULL, NULL, NULL, NULL, 'gannoterohit@gmail.com', NULL, '2026-12-19 03:50:52', '$2y$12$41SgduLtZEhB5gSuxZSMwuP3vYmen.gM3O4B1w8PVJvmoHS6D.q0W', NULL, NULL, '900775909', NULL, 'colony_owner', NULL, NULL, 1, NULL, NULL, 'GHLBD94R', NULL, 0.00, 0, 0, 'pending', 'pending', NULL, NULL, 0, 0, NULL, 5.00, 0, NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-19 03:50:52', '2026-12-19 03:50:52', NULL),
(3, 'Demo Property Owner', NULL, NULL, NULL, NULL, 'owner.demo@apnanest.test', NULL, '2026-12-19 05:05:51', '$2y$12$/8rEDqy0euoEr.4EDhZJcuUFz8eeZqt1mxaE2nOUHxrKVs40GW5oa', NULL, NULL, '9800000001', NULL, 'owner', NULL, NULL, 1, NULL, NULL, 'CP0AGUEV', NULL, 0.00, 0, 1, 'verified', 'pending', NULL, '2026-12-19 05:05:51', 0, 0, NULL, 5.00, 0, NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-19 05:05:52', '2026-12-19 05:05:52', NULL),
(4, 'Demo Broker', 'Demo Realty Agency', NULL, NULL, NULL, 'broker.demo@apnanest.test', NULL, '2026-12-19 05:05:51', '$2y$12$h2Ysu/jXYlo6U.bgXRcmS.aw3MsaAGjTC/tOUrfaZPEY9x9oX7.UG', NULL, NULL, '9800000002', NULL, 'broker', NULL, NULL, 1, NULL, NULL, '2RXJKD5L', NULL, 0.00, 0, 1, 'verified', 'approved', '2026-12-19 05:05:51', '2026-12-19 05:05:51', 1, 0, NULL, 5.00, 0, '2026-12-19 05:05:51', NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-19 05:05:52', '2026-12-19 05:05:52', NULL),
(5, 'Demo Colony Owner', NULL, NULL, NULL, NULL, 'colony.demo@apnanest.test', NULL, '2026-12-19 05:05:52', '$2y$12$BWKuCqJSzErv/QqZkzqOte72KCnIE2XEKwsmhN5XKe9X8Kyxfvy4a', NULL, NULL, '9800000003', NULL, 'colony_owner', NULL, NULL, 1, NULL, NULL, 'URRN5USS', NULL, 0.00, 0, 1, 'verified', 'pending', NULL, '2026-12-19 05:05:52', 0, 0, NULL, 5.00, 0, NULL, NULL, 0, 0, 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-19 05:05:52', '2026-12-19 05:05:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'fa-bell',
  `image` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_notifications`
--

INSERT INTO `user_notifications` (`id`, `user_id`, `type`, `title`, `message`, `link`, `icon`, `image`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'welcome', 'Welcome to ApnaNest, rohit! 🎉', 'Thank you for registering on ApnaNest. Explore verified properties or list your own spaces easily.', 'http://localhost/rent/colony-owner/dashboard', 'fa-user-check', NULL, 0, NULL, '2026-12-19 03:50:52', '2026-12-19 03:50:52');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_activity_logs_actor_id_created_at_index` (`actor_id`,`created_at`),
  ADD KEY `admin_activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `admin_activity_logs_route_name_index` (`route_name`);

--
-- Indexes for table `admin_login_histories`
--
ALTER TABLE `admin_login_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_login_histories_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `admin_login_histories_status_created_at_index` (`status`,`created_at`),
  ADD KEY `admin_login_histories_email_index` (`email`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_notifications_is_read_created_at_index` (`is_read`,`created_at`);

--
-- Indexes for table `admin_roles`
--
ALTER TABLE `admin_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_roles_slug_unique` (`slug`);

--
-- Indexes for table `admin_settings_histories`
--
ALTER TABLE `admin_settings_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_settings_histories_changed_by_foreign` (`changed_by`),
  ADD KEY `admin_settings_histories_setting_key_created_at_index` (`setting_key`,`created_at`),
  ADD KEY `admin_settings_histories_setting_key_index` (`setting_key`);

--
-- Indexes for table `admin_tasks`
--
ALTER TABLE `admin_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_tasks_assigned_by_foreign` (`assigned_by`),
  ADD KEY `admin_tasks_assigned_to_status_index` (`assigned_to`,`status`),
  ADD KEY `admin_tasks_subject_type_subject_id_index` (`subject_type`,`subject_id`);

--
-- Indexes for table `analytics_events`
--
ALTER TABLE `analytics_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `analytics_events_user_id_foreign` (`user_id`),
  ADD KEY `analytics_events_payment_id_foreign` (`payment_id`),
  ADD KEY `analytics_events_event_name_created_at_index` (`event_name`,`created_at`),
  ADD KEY `analytics_events_city_created_at_index` (`city`,`created_at`),
  ADD KEY `analytics_events_room_id_event_name_index` (`room_id`,`event_name`),
  ADD KEY `analytics_events_event_name_index` (`event_name`),
  ADD KEY `analytics_events_session_id_index` (`session_id`),
  ADD KEY `analytics_events_city_index` (`city`);

--
-- Indexes for table `area_reviews`
--
ALTER TABLE `area_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `area_reviews_user_id_foreign` (`user_id`),
  ADD KEY `area_reviews_city_index` (`city`),
  ADD KEY `area_reviews_area_index` (`area`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_room_id_foreign` (`room_id`),
  ADD KEY `bookings_payment_id_foreign` (`payment_id`);

--
-- Indexes for table `broker_commissions`
--
ALTER TABLE `broker_commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_commissions_broker_id_foreign` (`broker_id`),
  ADD KEY `broker_commissions_room_id_foreign` (`room_id`);

--
-- Indexes for table `broker_deals`
--
ALTER TABLE `broker_deals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_deals_broker_id_foreign` (`broker_id`),
  ADD KEY `broker_deals_room_id_foreign` (`room_id`),
  ADD KEY `broker_deals_user_id_foreign` (`user_id`);

--
-- Indexes for table `broker_lead_charges`
--
ALTER TABLE `broker_lead_charges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_lead_charges_broker_id_foreign` (`broker_id`),
  ADD KEY `broker_lead_charges_room_id_foreign` (`room_id`),
  ADD KEY `broker_lead_charges_user_id_foreign` (`user_id`),
  ADD KEY `broker_lead_charges_payment_id_foreign` (`payment_id`);

--
-- Indexes for table `broker_listing_credits`
--
ALTER TABLE `broker_listing_credits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_credits_broker` (`broker_id`,`credits_remaining`,`expires_at`);

--
-- Indexes for table `broker_payments`
--
ALTER TABLE `broker_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_payments_broker_id_foreign` (`broker_id`),
  ADD KEY `broker_payments_plan_id_foreign` (`plan_id`),
  ADD KEY `broker_payments_room_id_foreign` (`room_id`);

--
-- Indexes for table `broker_plans`
--
ALTER TABLE `broker_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `broker_plans_slug_unique` (`slug`);

--
-- Indexes for table `broker_rankings`
--
ALTER TABLE `broker_rankings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `broker_rankings_broker_id_unique` (`broker_id`);

--
-- Indexes for table `broker_requirements`
--
ALTER TABLE `broker_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_broker_req_status_city_purpose` (`status`,`city`,`purpose`),
  ADD KEY `idx_broker_req_user` (`user_id`);

--
-- Indexes for table `broker_reviews`
--
ALTER TABLE `broker_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `broker_reviews_broker_id_user_id_room_id_unique` (`broker_id`,`user_id`,`room_id`),
  ADD KEY `broker_reviews_user_id_foreign` (`user_id`),
  ADD KEY `broker_reviews_room_id_foreign` (`room_id`);

--
-- Indexes for table `broker_settings`
--
ALTER TABLE `broker_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `broker_settings_key_unique` (`key`);

--
-- Indexes for table `broker_subscriptions`
--
ALTER TABLE `broker_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_subscriptions_broker_id_foreign` (`broker_id`),
  ADD KEY `broker_subscriptions_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `broker_transactions`
--
ALTER TABLE `broker_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_transactions_broker_id_foreign` (`broker_id`);

--
-- Indexes for table `broker_wallets`
--
ALTER TABLE `broker_wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `broker_wallets_broker_id_foreign` (`broker_id`);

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
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cities_name_unique` (`name`),
  ADD UNIQUE KEY `cities_slug_unique` (`slug`);

--
-- Indexes for table `city_alerts`
--
ALTER TABLE `city_alerts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `city_alerts_user_id_city_unique` (`user_id`,`city`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cms_pages_slug_unique` (`slug`),
  ADD KEY `cms_pages_status_index` (`status`),
  ADD KEY `cms_pages_sort_order_index` (`sort_order`);

--
-- Indexes for table `colonies`
--
ALTER TABLE `colonies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `colonies_slug_unique` (`slug`),
  ADD KEY `colonies_user_id_foreign` (`user_id`),
  ADD KEY `colonies_city_status_index` (`city`,`status`),
  ADD KEY `colonies_is_featured_index` (`is_featured`),
  ADD KEY `colonies_city_id_foreign` (`city_id`),
  ADD KEY `colonies_verified_by_foreign` (`verified_by`),
  ADD KEY `colonies_approved_by_foreign` (`approved_by`),
  ADD KEY `colonies_verification_status_index` (`verification_status`);

--
-- Indexes for table `colony_enquiries`
--
ALTER TABLE `colony_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `colony_enquiries_user_id_foreign` (`user_id`),
  ADD KEY `colony_enquiries_colony_id_created_at_index` (`colony_id`,`created_at`),
  ADD KEY `colony_enquiries_broker_id_created_at_index` (`created_at`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `complaints_ticket_number_unique` (`ticket_number`),
  ADD KEY `complaints_user_id_foreign` (`user_id`),
  ADD KEY `complaints_room_id_foreign` (`room_id`),
  ADD KEY `complaints_against_user_id_foreign` (`against_user_id`),
  ADD KEY `complaints_assigned_to_foreign` (`assigned_to`),
  ADD KEY `complaints_status_priority_index` (`status`,`priority`),
  ADD KEY `complaints_due_at_index` (`due_at`);

--
-- Indexes for table `complaint_activities`
--
ALTER TABLE `complaint_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_activities_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_activities_actor_id_foreign` (`actor_id`);

--
-- Indexes for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_replies_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_replies_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cookie_categories`
--
ALTER TABLE `cookie_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cookie_categories_key_unique` (`key`);

--
-- Indexes for table `cookie_consent_logs`
--
ALTER TABLE `cookie_consent_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cookie_consent_logs_consent_id_index` (`consent_id`),
  ADD KEY `cookie_consent_logs_status_index` (`status`),
  ADD KEY `cookie_consent_logs_policy_version_index` (`policy_version`),
  ADD KEY `cookie_consent_logs_expires_at_index` (`expires_at`);

--
-- Indexes for table `cookie_entries`
--
ALTER TABLE `cookie_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cookie_entries_cookie_category_id_foreign` (`cookie_category_id`);

--
-- Indexes for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coupon_usages_user_id_foreign` (`user_id`),
  ADD KEY `coupon_usages_offer_id_user_id_index` (`offer_id`,`user_id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enquiries_user_room_unique` (`user_id`,`room_id`),
  ADD KEY `enquiries_payment_id_foreign` (`payment_id`),
  ADD KEY `idx_enquiries_room_unlocked` (`room_id`,`unlocked`),
  ADD KEY `enquiries_enquiry_type_index` (`enquiry_type`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `home_features`
--
ALTER TABLE `home_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `how_it_works_items`
--
ALTER TABLE `how_it_works_items`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `offers_code_unique` (`code`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `payments_gateway_order_id_unique` (`gateway_order_id`),
  ADD UNIQUE KEY `payments_idempotency_key_unique` (`idempotency_key`),
  ADD KEY `payments_user_status_idx` (`user_id`,`status`),
  ADD KEY `payments_transaction_id_idx` (`transaction_id`),
  ADD KEY `idx_payments_status_type` (`status`,`type`,`created_at`),
  ADD KEY `idx_payments_reference` (`reference_id`,`type`);

--
-- Indexes for table `payouts`
--
ALTER TABLE `payouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payouts_owner_id_foreign` (`owner_id`),
  ADD KEY `payouts_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_categories`
--
ALTER TABLE `property_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `property_categories_property_type_id_slug_unique` (`property_type_id`,`slug`);

--
-- Indexes for table `property_types`
--
ALTER TABLE `property_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `property_types_slug_unique` (`slug`);

--
-- Indexes for table `razorpay_webhook_events`
--
ALTER TABLE `razorpay_webhook_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `razorpay_webhook_events_event_id_unique` (`event_id`);

--
-- Indexes for table `rejection_reasons`
--
ALTER TABLE `rejection_reasons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rooms_slug_unique` (`slug`),
  ADD KEY `rooms_city_status_listing_idx` (`city`,`status`,`listing_status`),
  ADD KEY `rooms_featured_created_idx` (`is_featured`,`created_at`),
  ADD KEY `rooms_rent_idx` (`rent`),
  ADD KEY `rooms_room_type_option_id_foreign` (`room_type_option_id`),
  ADD KEY `rooms_moderation_status_index` (`moderation_status`),
  ADD KEY `rooms_expires_at_index` (`expires_at`),
  ADD KEY `rooms_broker_id_foreign` (`broker_id`),
  ADD KEY `idx_rooms_public_listing` (`status`,`listing_status`,`listing_fee_paid`,`city`),
  ADD KEY `idx_rooms_property_type` (`property_type_id`,`status`,`listing_status`),
  ADD KEY `idx_rooms_property_category` (`property_category_id`,`status`,`listing_status`),
  ADD KEY `idx_rooms_tenant_type` (`tenant_option_id`,`status`,`listing_status`),
  ADD KEY `idx_rooms_furnishing` (`furnishing_option_id`,`status`,`listing_status`),
  ADD KEY `idx_rooms_user_status` (`user_id`,`status`),
  ADD KEY `idx_rooms_created_at` (`created_at`),
  ADD KEY `idx_rooms_purpose_status_city` (`purpose`,`status`,`city`),
  ADD KEY `idx_rooms_price` (`price`),
  ADD KEY `idx_rooms_purpose_price` (`purpose`,`price`),
  ADD KEY `idx_rooms_city_purpose_rent` (`city`,`purpose`,`rent`),
  ADD KEY `rooms_colony_id_foreign` (`colony_id`),
  ADD KEY `rooms_verified_by_foreign` (`verified_by`),
  ADD KEY `rooms_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `room_drafts`
--
ALTER TABLE `room_drafts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_drafts_user_id_is_published_index` (`user_id`,`is_published`),
  ADD KEY `room_drafts_expires_at_index` (`expires_at`);

--
-- Indexes for table `room_options`
--
ALTER TABLE `room_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_options_key_unique` (`key`);

--
-- Indexes for table `room_rejection_reason`
--
ALTER TABLE `room_rejection_reason`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_rejection_reason_room_id_foreign` (`room_id`),
  ADD KEY `room_rejection_reason_rejection_reason_id_foreign` (`rejection_reason_id`);

--
-- Indexes for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `search_logs_city_index` (`city`),
  ADD KEY `search_logs_created_at_index` (`created_at`),
  ADD KEY `idx_search_logs_ip_time` (`ip_address`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `social_accounts`
--
ALTER TABLE `social_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `social_accounts_provider_provider_id_unique` (`provider`,`provider_id`),
  ADD KEY `social_accounts_user_id_foreign` (`user_id`);

--
-- Indexes for table `staff_assignments`
--
ALTER TABLE `staff_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_assignments_assigned_by_foreign` (`assigned_by`),
  ADD KEY `staff_assignments_user_id_scope_type_index` (`user_id`,`scope_type`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_plan_id_foreign` (`plan_id`),
  ADD KEY `subscriptions_payment_id_foreign` (`payment_id`),
  ADD KEY `idx_subscriptions_user_status` (`user_id`,`status`,`end_date`);

--
-- Indexes for table `subscription_usages`
--
ALTER TABLE `subscription_usages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscription_usage_unique` (`subscription_id`,`usage_type`,`room_id`),
  ADD KEY `subscription_usages_room_id_foreign` (`room_id`),
  ADD KEY `subscription_usages_user_id_usage_type_index` (`user_id`,`usage_type`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_referral_code_unique` (`referral_code`),
  ADD KEY `users_referred_by_id_index` (`referred_by_id`),
  ADD KEY `users_admin_role_id_foreign` (`admin_role_id`),
  ADD KEY `users_verification_status_index` (`verification_status`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_user_id_is_read_index` (`user_id`,`is_read`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_user_id_room_id_unique` (`user_id`,`room_id`),
  ADD KEY `wishlists_room_id_foreign` (`room_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `admin_login_histories`
--
ALTER TABLE `admin_login_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_roles`
--
ALTER TABLE `admin_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `admin_settings_histories`
--
ALTER TABLE `admin_settings_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `admin_tasks`
--
ALTER TABLE `admin_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `analytics_events`
--
ALTER TABLE `analytics_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT for table `area_reviews`
--
ALTER TABLE `area_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_commissions`
--
ALTER TABLE `broker_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_deals`
--
ALTER TABLE `broker_deals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_lead_charges`
--
ALTER TABLE `broker_lead_charges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_listing_credits`
--
ALTER TABLE `broker_listing_credits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_payments`
--
ALTER TABLE `broker_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_plans`
--
ALTER TABLE `broker_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_rankings`
--
ALTER TABLE `broker_rankings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_requirements`
--
ALTER TABLE `broker_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_reviews`
--
ALTER TABLE `broker_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_settings`
--
ALTER TABLE `broker_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `broker_subscriptions`
--
ALTER TABLE `broker_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_transactions`
--
ALTER TABLE `broker_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broker_wallets`
--
ALTER TABLE `broker_wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `city_alerts`
--
ALTER TABLE `city_alerts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `colonies`
--
ALTER TABLE `colonies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `colony_enquiries`
--
ALTER TABLE `colony_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaint_activities`
--
ALTER TABLE `complaint_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cookie_categories`
--
ALTER TABLE `cookie_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cookie_consent_logs`
--
ALTER TABLE `cookie_consent_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cookie_entries`
--
ALTER TABLE `cookie_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_features`
--
ALTER TABLE `home_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `how_it_works_items`
--
ALTER TABLE `how_it_works_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payouts`
--
ALTER TABLE `payouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `property_categories`
--
ALTER TABLE `property_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `property_types`
--
ALTER TABLE `property_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `razorpay_webhook_events`
--
ALTER TABLE `razorpay_webhook_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rejection_reasons`
--
ALTER TABLE `rejection_reasons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `room_drafts`
--
ALTER TABLE `room_drafts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_options`
--
ALTER TABLE `room_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `room_rejection_reason`
--
ALTER TABLE `room_rejection_reason`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `search_logs`
--
ALTER TABLE `search_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `social_accounts`
--
ALTER TABLE `social_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_assignments`
--
ALTER TABLE `staff_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscription_usages`
--
ALTER TABLE `subscription_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD CONSTRAINT `admin_activity_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_login_histories`
--
ALTER TABLE `admin_login_histories`
  ADD CONSTRAINT `admin_login_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_settings_histories`
--
ALTER TABLE `admin_settings_histories`
  ADD CONSTRAINT `admin_settings_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_tasks`
--
ALTER TABLE `admin_tasks`
  ADD CONSTRAINT `admin_tasks_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admin_tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `analytics_events`
--
ALTER TABLE `analytics_events`
  ADD CONSTRAINT `analytics_events_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `analytics_events_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `analytics_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `area_reviews`
--
ALTER TABLE `area_reviews`
  ADD CONSTRAINT `area_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_commissions`
--
ALTER TABLE `broker_commissions`
  ADD CONSTRAINT `broker_commissions_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_commissions_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `broker_deals`
--
ALTER TABLE `broker_deals`
  ADD CONSTRAINT `broker_deals_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_deals_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_deals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_lead_charges`
--
ALTER TABLE `broker_lead_charges`
  ADD CONSTRAINT `broker_lead_charges_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_lead_charges_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `broker_payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `broker_lead_charges_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_lead_charges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_listing_credits`
--
ALTER TABLE `broker_listing_credits`
  ADD CONSTRAINT `broker_listing_credits_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_payments`
--
ALTER TABLE `broker_payments`
  ADD CONSTRAINT `broker_payments_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_payments_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `broker_plans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `broker_payments_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `broker_rankings`
--
ALTER TABLE `broker_rankings`
  ADD CONSTRAINT `broker_rankings_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_requirements`
--
ALTER TABLE `broker_requirements`
  ADD CONSTRAINT `broker_requirements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_reviews`
--
ALTER TABLE `broker_reviews`
  ADD CONSTRAINT `broker_reviews_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_reviews_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `broker_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_subscriptions`
--
ALTER TABLE `broker_subscriptions`
  ADD CONSTRAINT `broker_subscriptions_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `broker_subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `broker_plans` (`id`);

--
-- Constraints for table `broker_transactions`
--
ALTER TABLE `broker_transactions`
  ADD CONSTRAINT `broker_transactions_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `broker_wallets`
--
ALTER TABLE `broker_wallets`
  ADD CONSTRAINT `broker_wallets_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `city_alerts`
--
ALTER TABLE `city_alerts`
  ADD CONSTRAINT `city_alerts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `colonies`
--
ALTER TABLE `colonies`
  ADD CONSTRAINT `colonies_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `colonies_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `colonies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `colonies_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `colony_enquiries`
--
ALTER TABLE `colony_enquiries`
  ADD CONSTRAINT `colony_enquiries_colony_id_foreign` FOREIGN KEY (`colony_id`) REFERENCES `colonies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `colony_enquiries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_against_user_id_foreign` FOREIGN KEY (`against_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaints_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_activities`
--
ALTER TABLE `complaint_activities`
  ADD CONSTRAINT `complaint_activities_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaint_activities_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  ADD CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cookie_entries`
--
ALTER TABLE `cookie_entries`
  ADD CONSTRAINT `cookie_entries_cookie_category_id_foreign` FOREIGN KEY (`cookie_category_id`) REFERENCES `cookie_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  ADD CONSTRAINT `coupon_usages_offer_id_foreign` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `enquiries_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `enquiries_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enquiries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payouts`
--
ALTER TABLE `payouts`
  ADD CONSTRAINT `payouts_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payouts_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `property_categories`
--
ALTER TABLE `property_categories`
  ADD CONSTRAINT `property_categories_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_colony_id_foreign` FOREIGN KEY (`colony_id`) REFERENCES `colonies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_furnishing_option_id_foreign` FOREIGN KEY (`furnishing_option_id`) REFERENCES `room_options` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_property_category_id_foreign` FOREIGN KEY (`property_category_id`) REFERENCES `property_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_room_type_option_id_foreign` FOREIGN KEY (`room_type_option_id`) REFERENCES `room_options` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_tenant_option_id_foreign` FOREIGN KEY (`tenant_option_id`) REFERENCES `room_options` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rooms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rooms_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `room_drafts`
--
ALTER TABLE `room_drafts`
  ADD CONSTRAINT `room_drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_rejection_reason`
--
ALTER TABLE `room_rejection_reason`
  ADD CONSTRAINT `room_rejection_reason_rejection_reason_id_foreign` FOREIGN KEY (`rejection_reason_id`) REFERENCES `rejection_reasons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_rejection_reason_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `social_accounts`
--
ALTER TABLE `social_accounts`
  ADD CONSTRAINT `social_accounts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_assignments`
--
ALTER TABLE `staff_assignments`
  ADD CONSTRAINT `staff_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `staff_assignments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscription_usages`
--
ALTER TABLE `subscription_usages`
  ADD CONSTRAINT `subscription_usages_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscription_usages_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscription_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_admin_role_id_foreign` FOREIGN KEY (`admin_role_id`) REFERENCES `admin_roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_referred_by_id_foreign` FOREIGN KEY (`referred_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
