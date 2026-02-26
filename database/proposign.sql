-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 05, 2025 at 08:09 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `proposign`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Vodcaster', 'vodcaster', 'Vodcaster videos.', 'uploads/category/category-1736852927.png', 1, '2024-12-15 05:56:31', '2025-01-14 05:08:47'),
(2, 'Laravel', 'laravel', 'Laravel website and web application development videos.', 'uploads/category/category-1736852907.png', 1, '2024-12-15 05:57:47', '2025-01-14 05:08:27'),
(4, 'Training', 'training', 'Flutter is a popular open-source UI software development kit (SDK) by Google, enabling developers to create natively compiled applications for mobile, web, and desktop from a single codebase. This training program is designed to provide participants with a comprehensive understanding of Flutter, from basic concepts to advanced techniques', 'uploads/category/category-1736852883.png', 1, '2025-01-06 01:37:53', '2025-01-14 05:08:03'),
(5, 'Flutter', 'flutter', 'Flutter mobile application development videos.', 'uploads/category/category-1736852927.png', 1, '2025-01-25 05:56:31', '2025-01-25 05:08:47'),
(7, 'Travel', 'travel', NULL, 'uploads/category/category-1736852309.png', 1, '2025-01-14 04:58:29', '2025-01-14 04:58:29');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` tinyint(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `user_id`, `email`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Adept It', 19, 'adeptit1@gmail.com', 'sfas', 'sadas', 0, '2025-01-16 04:55:11', '2025-01-16 04:55:11');

-- --------------------------------------------------------

--
-- Table structure for table `content_playlist`
--

CREATE TABLE `content_playlist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `playlist_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content_playlist`
--

INSERT INTO `content_playlist` (`id`, `content_id`, `playlist_id`, `status`, `created_at`, `updated_at`) VALUES
(19, 3, 8, 1, '2024-12-28 23:52:44', '2024-12-28 23:52:44');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_01_12_173356_create_permission_tables', 1),
(7, '2024_12_11_065643_vodcast_content', 2),
(8, '2024_12_12_045334_create_categories_table', 3),
(9, '2024_12_11_065643_playlist', 4),
(10, '2024_12_11_065643_view_playlist', 5);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 12),
(2, 'App\\Models\\User', 18),
(2, 'App\\Models\\User', 19),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Home', 'home', 1, '2025-02-02 08:34:01', '2025-02-02 08:34:01'),
(2, 'Categories', 'categories', 1, '2025-02-02 08:34:01', '2025-02-02 08:34:01'),
(3, 'Contact', 'contact', 1, '2025-02-02 08:34:01', '2025-02-02 08:34:01');

-- --------------------------------------------------------

--
-- Table structure for table `page_sections`
--

CREATE TABLE `page_sections` (
  `id` int(20) NOT NULL,
  `page_id` int(20) NOT NULL,
  `title` varchar(500) NOT NULL,
  `identity` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `page_sections`
--

INSERT INTO `page_sections` (`id`, `page_id`, `title`, `identity`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Banner', 'banner', 1, '2025-02-03 05:15:16', '2025-02-03 05:15:16'),
(2, 1, 'Section One', 'section_one', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(3, 1, 'Section Two', 'section_two', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(4, 1, 'Section Three', 'section_three', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(5, 1, 'Section Four', 'section_four', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(6, 1, 'Section Five', 'section_five', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(7, 1, 'Section Six', 'section_six', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(8, 1, 'Section Seven', 'section_seven', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(9, 1, 'Section Eight', 'section_eight', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(10, 2, 'Banner', 'banner', 1, '2025-02-03 05:15:16', '2025-02-03 05:15:16'),
(11, 2, 'Section Four', 'section_four', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(12, 2, 'Section Eight', 'section_eight', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(13, 3, 'Section One', 'section_one', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33'),
(15, 3, 'Section Eight', 'section_eight', 1, '2025-02-03 05:44:33', '2025-02-03 05:44:33');

-- --------------------------------------------------------

--
-- Table structure for table `page_section_fields`
--

CREATE TABLE `page_section_fields` (
  `id` int(20) NOT NULL,
  `page_section_id` int(20) NOT NULL,
  `field_name` varchar(500) NOT NULL,
  `identity` varchar(255) NOT NULL,
  `field_type` varchar(255) NOT NULL DEFAULT 'text',
  `value` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `page_section_fields`
--

INSERT INTO `page_section_fields` (`id`, `page_section_id`, `field_name`, `identity`, `field_type`, `value`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Video Banner', 'video', 'video', 'uploads/app/1738648624_river.mp4', 1, '2025-02-03 05:16:07', '2025-02-03 23:57:04'),
(2, 1, 'Title', 'title', 'text', 'Vodcast', 1, '2025-02-03 05:16:07', '2025-02-03 04:08:47'),
(3, 1, 'Button Link', 'button_link', 'button_link', 'home', 1, '2025-02-03 05:19:10', '2025-02-03 04:08:47'),
(4, 2, 'Title', 'title', 'text', 'How customers use video', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(7, 2, 'Sub Title', 'sub_title', 'text', 'Use cases', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(8, 3, 'Title', 'title', 'text', 'Title Customize', 1, '2025-02-03 05:45:17', '2025-02-04 02:40:02'),
(9, 3, 'Sub Title', 'sub_title', 'text', 'Discover 6 topics', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(10, 4, 'Title', 'title', 'text', 'Our Categories', 1, '2025-02-03 05:45:17', '2025-02-04 02:40:02'),
(11, 4, 'Sub Title', 'sub_title', 'text', 'Discover 6 topics', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(12, 5, 'Title', 'title', 'text', 'Trending Classes', 1, '2025-02-03 05:45:17', '2025-02-04 02:40:02'),
(13, 5, 'Sub Title', 'sub_title', 'text', 'Vodcaster\'s', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(14, 6, 'Title', 'title', 'text', 'Listen to the most recent Vodcast.', 1, '2025-02-03 05:45:17', '2025-02-04 02:58:36'),
(15, 6, 'Sub Title', 'sub_title', 'text', 'Click on the music symbol and enjoy the Vodcast.', 1, '2025-02-03 05:45:17', '2025-02-04 02:58:36'),
(16, 7, 'Title', 'title', 'text', 'Top Views: Video Vodcast Highlight', 1, '2025-02-03 05:45:17', '2025-02-04 03:07:29'),
(17, 7, 'Sub Title', 'sub_title', 'text', 'Discover the Latest Trends in Engaging Video Content', 1, '2025-02-03 05:45:17', '2025-02-04 03:07:29'),
(18, 8, 'Title', 'title', 'text', 'Most Populer: Video Vodcast Highlight', 1, '2025-02-03 05:45:17', '2025-02-04 03:08:10'),
(19, 8, 'Sub Title', 'sub_title', 'text', 'Discover the Latest Trends in Engaging Video Content', 1, '2025-02-03 05:45:17', '2025-02-04 03:07:29'),
(20, 9, 'Title', 'title', 'text', 'Stay Up to Date', 1, '2025-02-03 05:45:17', '2025-02-04 02:58:36'),
(21, 9, 'Sub Title', 'sub_title', 'text', 'Subscribe to our newsletter to receive our weekly feed.', 1, '2025-02-03 05:45:17', '2025-02-04 03:07:29'),
(22, 10, 'Video Banner', 'video', 'video', 'uploads/app/1738660545_river.mp4', 1, '2025-02-03 05:16:07', '2025-02-04 03:15:45'),
(23, 10, 'Title', 'title', 'text', 'Categories', 1, '2025-02-03 05:16:07', '2025-02-04 03:15:45'),
(24, 11, 'Title', 'title', 'text', 'Trending Classes', 1, '2025-02-03 05:45:17', '2025-02-04 02:40:02'),
(25, 11, 'Sub Title', 'sub_title', 'text', 'Vodcaster\'s', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(26, 12, 'Title', 'title', 'text', 'Stay Up to Date', 1, '2025-02-03 05:45:17', '2025-02-04 04:14:28'),
(27, 12, 'Sub Title', 'sub_title', 'text', 'Subscribe to our newsletter to receive our weekly feed.', 1, '2025-02-03 05:45:17', '2025-02-04 03:07:29'),
(28, 13, 'Title', 'title', 'text', 'Get in touch with us', 1, '2025-02-03 05:45:17', '2025-02-04 04:08:52'),
(29, 13, 'Sub Title', 'sub_title', 'text', 'Need any help?', 1, '2025-02-03 05:45:17', '2025-02-04 02:32:56'),
(30, 15, 'Title', 'title', 'text', 'Stay Up to Date', 1, '2025-02-03 05:45:17', '2025-02-04 04:15:27'),
(31, 15, 'Sub Title', 'sub_title', 'text', 'Subscribe to our newsletter to receive our weekly feed.', 1, '2025-02-03 05:45:17', '2025-02-04 04:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `define` tinyint(1) DEFAULT NULL COMMENT ' 	1 = admin, 2 = vodcaster, 3 = user 	',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `define`, `created_at`, `updated_at`) VALUES
(1, 'user-list', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(2, 'user-create', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(3, 'user-edit', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(4, 'user-delete', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(5, 'role-create', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(6, 'role-edit', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(7, 'role-list', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(8, 'role-delete', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(9, 'permission-list', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(10, 'permission-create', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(11, 'permission-edit', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(12, 'permission-delete', 'web', 1, '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(13, 'content-list', 'web', 2, '2024-12-10 02:35:56', '2024-12-10 02:35:56'),
(14, 'content-create', 'web', 2, '2024-12-11 23:17:53', '2024-12-11 23:17:53'),
(15, 'content-edit', 'web', 2, '2024-12-19 02:39:35', '2024-12-19 02:39:35'),
(16, 'content-delete', 'web', 2, '2024-12-19 06:06:43', '2024-12-19 06:06:43'),
(17, 'content-playlist-list', 'web', 2, '2024-12-22 06:12:47', '2024-12-22 06:12:47'),
(18, 'content-playlist-create', 'web', 2, '2024-12-23 03:30:16', '2024-12-23 03:30:16'),
(19, 'content-playlist-edit', 'web', 2, '2024-12-24 02:19:20', '2024-12-24 02:19:20'),
(20, 'content-playlist-delete', 'web', 2, '2024-12-24 06:06:43', '2024-12-24 06:06:43'),
(21, 'youtube-playlist-list', 'web', 2, '2024-12-29 03:34:12', '2024-12-29 03:34:12'),
(22, 'youtube-playlist-create', 'web', 2, '2024-12-29 03:34:33', '2024-12-29 03:34:33'),
(23, 'youtube-playlist-edit', 'web', 2, '2024-12-31 03:05:56', '2024-12-31 03:05:56'),
(24, 'youtube-playlist-delete', 'web', 2, '2024-12-31 23:52:13', '2024-12-31 23:52:13'),
(25, 'view-playlist', 'web', 3, '2025-01-01 03:18:24', '2025-01-01 03:18:24'),
(26, 'view-playlist-create', 'web', 3, '2025-01-05 00:42:17', '2025-01-05 00:42:17'),
(27, 'view-playlist-edit', 'web', 3, '2025-01-05 00:43:06', '2025-01-05 00:43:06'),
(28, 'view-playlist-delete', 'web', 3, '2025-01-05 01:59:40', '2025-01-05 01:59:40'),
(29, 'category-list', 'web', 1, '2025-01-05 23:26:17', '2025-01-05 23:26:17'),
(30, 'category-create', 'web', 1, '2025-01-05 23:43:42', '2025-01-05 23:43:42'),
(31, 'category-edit', 'web', 1, '2025-01-05 23:43:58', '2025-01-05 23:43:58'),
(32, 'category-delete', 'web', 1, '2025-01-05 23:44:11', '2025-01-05 23:44:11'),
(33, 'request-list', 'web', 1, '2025-01-08 00:49:18', '2025-01-08 00:49:18'),
(34, 'request-edit', 'web', 1, '2025-01-08 03:37:26', '2025-01-08 03:37:26'),
(35, 'page-control', 'web', 1, '2025-02-04 00:33:28', '2025-02-04 00:33:28'),
(36, 'page-update', 'web', 1, '2025-02-04 00:33:47', '2025-02-04 00:33:47');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `playlists`
--

CREATE TABLE `playlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = public, 1 = private, 2 = draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `playlists`
--

INSERT INTO `playlists` (`id`, `name`, `description`, `thumbnail`, `user_id`, `is_public`, `created_at`, `updated_at`) VALUES
(8, 'New playlist', 'null', 'uploads/contents/thumbnail/thumbnail-1735107535.png', 3, 1, '2024-12-25 00:18:55', '2024-12-28 23:52:30'),
(9, 'Like', 'test', 'uploads/contents/thumbnail/thumbnail-1736317081.png', 4, 0, '2025-01-08 00:18:01', '2025-01-08 00:18:01');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(20) NOT NULL,
  `approve_user_id` int(20) UNSIGNED NOT NULL DEFAULT 1,
  `requested_user_id` int(20) UNSIGNED NOT NULL,
  `request_type` int(1) NOT NULL DEFAULT 0,
  `request_step` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = re-request, 1 = pending, 2 = approved, 3 = declined',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `approve_user_id`, `requested_user_id`, `request_type`, `request_step`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 0, 4, 2, '2025-01-06 06:15:06', '2025-01-23 00:11:22'),
(5, 1, 3, 0, 1, 2, '2025-01-23 00:15:07', '2025-01-23 00:15:25');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(2, 'User', 'web', '2024-12-03 04:37:53', '2024-12-03 04:37:53'),
(3, 'Vodcaster', 'web', '2025-01-05 04:55:11', '2025-01-05 04:55:11');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 3),
(14, 3),
(15, 3),
(16, 3),
(17, 3),
(18, 3),
(19, 3),
(20, 3),
(21, 3),
(22, 3),
(23, 3),
(24, 3),
(25, 2),
(25, 3),
(26, 2),
(26, 3),
(27, 2),
(27, 3),
(28, 2),
(28, 3),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(20) NOT NULL,
  `name` varchar(500) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name`, `value`, `created_at`, `updated_at`) VALUES
(1, 'proposal-logo', 'uploads/proposal/proposal-logo-1731235463.png', '2024-11-10 01:49:25', '2024-11-10 04:44:23'),
(2, 'app-logo', 'uploads/app/logo-1738479126.png', '2024-11-10 02:59:14', '2025-02-02 00:52:06'),
(3, 'app-name', 'TRI Vodcaster', '2024-11-10 09:26:16', '2024-11-10 09:26:16'),
(4, 'app-favicon', 'uploads/app/favicon-1738479155.png', '2025-02-02 00:52:35', '2025-02-02 00:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=TA/TP',
  `trending` tinyint(1) DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `uid`, `email`, `mobile_number`, `email_verified_at`, `password`, `role_id`, `trending`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super', 'Admin', 'abdd-!ud', 'admin@gmail.com', '01761273082', NULL, '$2y$10$jW3tCfPiSRMWO5RN9Ognjuib1s1/KAyMcvaFZLEly.DW1R1ukXWZ6', 1, 0, 1, NULL, '2024-12-03 04:37:53', '2025-02-02 00:52:35'),
(3, 'Vodcaster', 'User', 'vodcaster-user', 'vodcaster@gmail.com', '01611273082', '2024-12-10 09:12:26', '$2y$10$jW3tCfPiSRMWO5RN9Ognjuib1s1/KAyMcvaFZLEly.DW1R1ukXWZ6', 3, 0, 1, NULL, '2024-12-03 04:37:53', '2025-01-25 05:32:19'),
(4, 'Normal', 'User', 'normal-user', 'user@gmail.com', '01761273082', '2025-01-05 12:37:15', '$2y$10$jW3tCfPiSRMWO5RN9Ognjuib1s1/KAyMcvaFZLEly.DW1R1ukXWZ6', 3, 1, 1, NULL, '2025-01-05 06:32:31', '2025-01-25 00:32:29'),
(18, 'User', 'One', 'eyJpdiI6IjlEcy96Z292VkEzKzBwZisyNHlkTGc9PSIsInZhbHVlIjoiZjQrK3U1NXhOaFM1RFIvVFZteWEydz09IiwibWFjIjoiMzZjYzU1MWRjODJiNDY4NTFmYmFiNDJmZGFjOWNmMTMwMmVlMjNiYTRiNzNhM2FlZTJmOGRhNDkzMjZjNTNkNyIsInRhZyI6IiJ9', 'userone@gmail.com', '01761273082', NULL, '$2y$10$481PdzP6a..PuLDPQr8J8OG6vy2jDBNF6k0P3i2MEqe1.r14MRVsq', 2, 0, 1, NULL, '2025-01-09 01:08:50', '2025-01-24 23:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `profile_image` varchar(500) DEFAULT NULL,
  `vodcaster_image` varchar(500) DEFAULT NULL,
  `youtube_id` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`id`, `user_id`, `profile_image`, `vodcaster_image`, `youtube_id`, `description`, `created_at`, `updated_at`) VALUES
(13, 4, 'uploads/user/4-1737441773.png', 'uploads/user/4-1737441811.png', 'WTUCPceDk0w', '<p>Join us as we delve into the success story of Safe Trac Solutions and their remarkable growth with the help of Solent Mentoring Services. In this candid interview, our client discusses the hurdles they overcame and the significant impact our mentoring had on their business. See how Solent Mentoring Services can elevate your company from expert guidance to tailored strategies. Don&#39;t miss out&mdash;like, comment, and subscribe for more inspiring client success stories!</p>', '2025-01-21 00:41:51', '2025-01-21 10:43:46'),
(14, 3, 'uploads/user/3-1737612837.png', 'uploads/user/3-1737612838.png', '93RsE93nWhc', '<p>মহা হু/মকি/তে পৃথিবী Content Creator: Barna Tarana | Rifat Bhuiyan | Jasmin Jahan অন্ধকার সমুদ্রের বুকে ভেসে থাকা দৈত্যের মতো বিশ্বের বৃহত্তম আইসবার্গটি ধীরে ধীরে এগিয়ে আসছে। অ্যান্টার্কটিকার বরফের বিশাল ভূমি থেকে ছুটে আসা এই বরফখণ্ডটি আজ বিশ্বব্যাপী বিজ্ঞানীদের উদ্বেগ বাড়াচ্ছে। এর গন্তব্য একটি দূরবর্তী ব্রিটিশ দ্বীপ &ndash; সাউথ জর্জিয়া। #Ice_Burg #newsupdate #news #international_news #banglanews #news #Barnatarana #TurnToThink #banglanews #news #ekattortv #banglanews #news #ekattortv SUBSCRIBE | https://goo.gl/sNmTXy for latest news updates, sports news, ekattor shongjog, ekattor khelajog, banglar uddogta, daily bangla news, live bangla news, bangladeshi news, বাংলা নিউজ, বাংলা সংবাদ, সর্বশেষ সংবাদ, from Ekattor TV. ============ *Follow us on* ============ Facebook: https://www.facebook.com/ekattor.tv YouTube Channel: https://www.youtube.com/user/CH71TV Website: https://www.ekattor.tv Twitter: https://twitter.com/ekattortv E-mail: ekattor.online@gmail.com ＬＩＫＥ | ＣＯＭＭＥＮＴ | ＳＨＡＲＥ | ＳＵＢＳＣＲＩＢＥ Ekattor is the First TWO-WAY News and Current Affairs Television of Bangladesh with cutting-edge technology as well as excellence in contents. It&#39;s the First Full HD television of Bangladesh and pioneer in many other aspects of television industry of Bangladesh as well as South Asia region. The television marked its signature in broadcast journalism around the country and abroad. ====================== *WARNING ANTI PIRACY* ====================== This Content Is Original and Copyright Belongs To Ekattor Media Limited. Any Unauthorised Use, Reproduction, Redistribution Or Re-upload Is Strictly Prohibited Of This Material. Legal Action Will Be Taken Against Those Who Violate The Copyright and Usage Policy.</p>', '2025-01-23 00:13:58', '2025-01-25 05:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `video_playlists`
--

CREATE TABLE `video_playlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `view_playlist_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_playlists`
--

INSERT INTO `video_playlists` (`id`, `content_id`, `view_playlist_id`, `created_at`, `updated_at`) VALUES
(2, 1, 2, '2024-12-25 09:56:44', '2024-12-25 09:56:44'),
(16, 3, 2, '2025-01-12 03:47:40', '2025-01-12 03:47:40'),
(17, 3, 12, '2025-01-12 04:07:55', '2025-01-12 04:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `view_playlists`
--

CREATE TABLE `view_playlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `view_playlists`
--

INSERT INTO `view_playlists` (`id`, `name`, `description`, `thumbnail`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'My Playlist', 'No description', NULL, 3, '2024-12-25 09:54:01', '2024-12-25 09:54:01'),
(2, 'Favorite', 'No description favorite', NULL, 3, '2025-01-02 09:54:01', '2025-01-02 09:54:01'),
(3, 'Like', NULL, NULL, 3, '2025-01-02 05:34:47', '2025-01-05 02:10:48'),
(12, 'My List', NULL, NULL, 4, '2025-01-06 04:47:46', '2025-01-06 04:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `vodcast_content`
--

CREATE TABLE `vodcast_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `c_type` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = video, 1 = playlist',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int(10) UNSIGNED DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `likes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` int(3) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vodcast_content`
--

INSERT INTO `vodcast_content` (`id`, `category_id`, `c_type`, `title`, `description`, `youtube_id`, `thumbnail_url`, `duration`, `views`, `likes`, `is_public`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 0, 'How To Make ( 24X24 ) Pixel LED Board || Diwali Decoration Light ||  Pixel LED Rainbow Chakri Board', 'Welcome back to Tech Evolution! In today’s video, we\'re diving into an exciting DIY project: creating your very own 24x24 Pixel LED Rainbow Chakri Board using 2812 Pixel LEDs, plywood, and a 5V SMPS.\r\n\r\n🎨 What You’ll Learn:\r\n\r\nA step-by-step guide to assembling the LED board.\r\nTips on wiring and connecting the 2812 Pixel LEDs.\r\nHow to design vibrant rainbow patterns using the Rainbow Controller 24/24.\r\nEssential safety precautions when working with electronics.\r\n\r\n🔧 Materials Required:\r\n\r\n24x24 Pixel LED Matrix (2812)\r\nPlywood board\r\n5V SMPS (Switch Mode Power Supply)\r\nRainbow Controller 24/24\r\nBasic tools for assembly\r\n\r\n🌈 Who Is This For? This tutorial is perfect for beginners and tech enthusiasts alike. Whether you’re looking to enhance your tech skills or create eye-catching decor, this project is sure to impress!\r\n\r\n👍 Don’t Forget: If you enjoy this project, give us a thumbs up, and hit that subscribe button for more engaging tech tutorials! Share your creations with us in the comments below or tag us on social media using #TechEvolution.\r\n\r\nLet’s get started on transforming your ideas into reality!', 'Qz8RoC6YhGQ', 'https://i.ytimg.com/vi/Qz8RoC6YhGQ/maxresdefault.jpg', NULL, 29, 4, 0, 3, 1, '2024-12-15 04:23:37', '2025-02-02 03:03:33'),
(3, 5, 0, 'How to Install Flutter on Mac | Android Studio | Xcode Simulator ( M1/ M2/ M3) (2024)', 'How to Install Flutter on Mac | Android Studio | Xcode Simulator (M1/M2/M3)\n MacBook (M1 | M2 | M3 | MacBook Pro | MacBook Air) \nReady to embark on cross-platform mobile app development with Flutter on your Mac powered by an M1, M2, or M3 chip? Flutter offers a fast and expressive framework for building native apps for iOS and Android from a single codebase. In this comprehensive tutorial, tailored specifically for MacOS users, we\'ll guide you through the process of installing Flutter on your Mac, setting up Android Studio, and configuring the Xcode Simulator, empowering you to kickstart your mobile app development journey with ease.\n\nFollow these step-by-step instructions to install Flutter on your Mac and set up Android Studio and the Xcode Simulator:\n\n1. **Download Flutter SDK:**\n   - Open your web browser on your Mac and navigate to the official Flutter website at flutter.dev.\n   - Click on \"Get Started\" and follow the instructions to download the Flutter SDK for MacOS.\n\n2. **Extract Flutter SDK:**\n   - Once the download is complete, locate the downloaded Flutter SDK zip file in your Downloads folder or the location specified by your browser\'s settings.\n   - Extract the contents of the zip file to a directory of your choice on your Mac.\n\n3. **Set Up Flutter Environment:**\n   - Open a terminal window on your Mac and navigate to the directory where you extracted the Flutter SDK.\n   - Run the following command to add the Flutter binary to your PATH environment variable:\n     ```\n     export PATH=\"$PATH:`pwd`/flutter/bin\"\n     ```\n   - You can optionally add this command to your shell configuration file (e.g., `.bashrc`, `.zshrc`) to make it permanent.\n\n4. **Install Android Studio:**\n   - Download and install Android Studio from the official website at developer.android.com/studio.\n   - Follow the on-screen instructions to complete the installation process.\n   - Launch Android Studio and follow the initial setup wizard to install necessary components and set up your Android development environment.\n\n5. **Install Xcode:**\n   - If you haven\'t already installed Xcode on your Mac, you can download it for free from the Mac App Store.\n   - Open the App Store, search for \"Xcode,\" and click on the \"Get\" button to download and install Xcode on your Mac.\n\n6. **Configure Xcode Simulator:**\n   - Launch Xcode and open the \"Preferences\" window by clicking on \"Xcode\" in the menu bar and selecting \"Preferences.\"\n   - Go to the \"Components\" tab and install the Xcode Command Line Tools if prompted.\n   - Open a terminal window and run the following command to install additional Xcode command line tools:\n     ```\n     sudo xcode-select --switch /Applications/Xcode.app/Contents/Developer\n     ```\n   - Open Android Studio, go to \"Preferences\" - \"Tools\" - \"Flutter\" - \"SDK Location,\" and set the path to the directory where you extracted the Flutter SDK.\n\n7. **Run Flutter Doctor:**\n   - Open a terminal window and run the following command to check if Flutter is installed correctly and to identify any additional setup steps needed:\n     ```\n     flutter doctor\n     ```\n   - Follow the instructions provided by the Flutter doctor to resolve any issues or missing dependencies.\n\n8. **Create and Run a Flutter Project:**\n   - Open a terminal window and navigate to the directory where you want to create your Flutter project.\n   - Run the following command to create a new Flutter project:\n     ```\n     flutter create my_app\n     ```\n   - Once the project is created, navigate to its directory and run the following command to launch the app on the Android emulator or connected device:\n     ```\n     flutter run\n     ```\n\nBy following these steps, you can install Flutter on your Mac, set up Android Studio, and configure the Xcode Simulator, enabling you to develop and test cross-platform mobile apps with ease. Whether you\'re a beginner exploring mobile app development or an experienced developer building production-ready applications, Flutter provides a versatile and efficient framework for creating beautiful and performant mobile experiences.\n\nFor more tutorials, mobile app development tips, and tech insights, subscribe to our channel and stay tuned for future videos!\n\n#Flutter #MobileAppDevelopment #MacOS #AndroidStudio #Xcode #CrossPlatformDevelopment #M1Chip #M2Chip #M3Chip #TechTutorial #Programming #AppDevelopment #iOSDevelopment #AndroidDevelopment #DevelopmentTools #TechHowTo #FlutterInstallation #AndroidEmulator #XcodeSimulator #FlutterSetup #FlutterDoctor #FlutterProject #FlutterRun #FlutterSDK #FlutterEnvironment #MobileDevelopmentOnMac', 'KdO9B_CZmzo', 'https://i.ytimg.com/vi/KdO9B_CZmzo/maxresdefault.jpg', NULL, 37, 5, 0, 3, 1, '2024-12-19 06:12:43', '2025-01-25 02:43:41'),
(5, 2, 1, 'Mix - Bangla song playlist', 'bangla songs playlist', 'RDQMjJbyoC3cDMI', 'https://i.ytimg.com/vi/RWnFowWtT78/maxresdefault.jpg', NULL, 4, 2, 0, 3, 1, '2024-12-30 23:41:31', '2025-01-15 04:12:09'),
(8, 2, 1, 'TOP 50 | Bengali Movie Hit Songs | SVF Music', 'Enjoy the popular latest Bengali movie songs of your choice! Hear your favourite track once more, presented all in a single melodic playlist.\r\n------------------------------------------------------------------------------\r\nEnjoy and stay connected with us!!\r\n\r\nSubscribe Us :\r\nhttps://www.youtube.com/svfmusic\r\n\r\nLike us on Facebook\r\nhttp://www.facebook.com/svfmusic\r\n\r\nFollow us on\r\nhttp://www.twitter.com/svfmusic', 'PLzxTmXYDR-xXzzlHxQk0AeUxunUwOYdkg', 'https://i.ytimg.com/vi/1f18irP--O8/maxresdefault.jpg', NULL, 5, 0, 0, 3, 1, '2025-01-01 00:29:38', '2025-01-24 22:32:11'),
(9, 4, 1, 'Golden Moments', 'শিল্পী: রিংকু\r\nসুরকার ও গীতিকার: এনায়েত আব্বাস || Enayet Abbas \r\nগানের কথা: একদিন মাটির ভিতরে হবে ঘর || Ekdin Matir Vitore Hobe Ghor\r\n\r\n=======\r\n\r\nএকুশে টিভি দেশের প্রথম জনপ্রিয় স্যাটেলাইট টিভি স্টেশন। একুশে টিভিতে প্রচারিত হয় জনপ্রিয় শিল্পীদের কণ্ঠে জনপ্রিয় গান। এছাড়াও জনপ্রিয় নাটক, সিনেমা, টেলিফিল্ম, মেগা ধারাবাহিক নাটক, প্যাকেজ নাটক ইত্যাদি প্রচারিত হয়। \r\nএকুশের নতুন-পুরনো সব প্যাকেজ ও খণ্ড নাটক দেখতে সাবস্ক্রাইব করুন আমাদের চ্যানেল https://goo.gl/FzXE2k\r\n\r\nEnjoy our all serial and single drama. Please do like comments and share to enjoy with your friends and family. But don\'t copy and re-upload our any program.\r\n\r\nChannel Introduction======\r\nEkushey Television (ETV) (Bengali: একুশে টেলিভিশন) is a private satellite television channel in Bangladesh. It broadcasts from Kawran Bazar, Dhaka. \r\n\r\nEkushey Television is the first Bangladeshi private television channel to broadcast national and international news in Bangladesh.Its official transmission began on 14 April 2000. In 2011, Ekushey became the first Bangladeshi channel to live stream all its content online to viewers around the globe, through its official website(http://ekushey-tv.com/). The channel is considered the most popular TV channel in Bangladesh due to its news and other innovative programs. \r\n\r\nচ্যানেল পরিচিতি: একুশে টেলিভিশন বাংলাদেশের প্রথম বেসরকারি টেলিভিশন স্টেশন। \r\n২০০০ সালের ১৪ই এপ্রিল এটি সম্প্রচার কার্যক্রম শুরু করে। টিভি চ্যানেলটির খবরে নতুনত্ব ও অভিনবত্ব থাকার কারণে দর্শকদের কাছে বিপুল জনপ্রিয়তা লাভ করে। দেশ বিদেশের সর্বশেষ খবর, নাটক, সিনেমা, ডকুমেন্টারিসহ নানা খবর ও বিনোদনমূলক অনুষ্ঠান প্রচারিত হয় একুশে টেলিভিশনে।\r\n\r\nCopyright//কপিরাইট========\r\nAll uploaded video is copyrighted to Ekushey Television Ltd (Etv).Also we have some third party content with proper authorization. \r\n\r\nSome contents are used for educational purpose under fair use. Copyright Disclaimer under Section 107 of the Copyright Act 1976, allowance is made for \"fair use\" for purposes such as criticism, comment, news reporting, teaching, scholarship, and research. Fair use is a use permitted by copyright statute that might otherwise be infringing. Non-profit, educational or personal use tips the balance in favor of fair use. ‍\r\n\r\nYou can share, Comment, like on our video, Also if you wish you can embed our video on your website. But Please don\'t copying or duplicating the content. Any unauthorized re uploaded, copying and publishing is strongly prohibited.\r\n\r\nআমাদের ভিডিও আপনাদের ভাল লাগলে কমেন্ট ও লাইকের মাধ্যমে জানান। আর বন্ধুদের মাঝে আমাদের ভিডিও যতখুশি শেয়ার করতে পারেন। কিন্তু পুন: আপলোড করবেন না। একুশে টিভির চ্যানেলে আপলোডকৃত সকল কনটেন্টের মালিকানা একুশে টেলিভিশন লিমিটেড। যথাযথ অনুমতি ব্যতিত আমাদের ভিডিওয়ের বেআইনি ব্যবহার দণ্ডনীয়।', 'PLNZ6DACh2I29dD42K9HR1HVJbLHLe-GkV', 'https://i.ytimg.com/vi/FuwUTe_QZyg/maxresdefault.jpg', NULL, 10, 3, 0, 4, 1, '2025-01-14 00:27:45', '2025-01-15 05:38:13'),
(10, 1, 0, 'Success Story: Safe Trac Solutions Excels with Solent Mentoring Services', '<p>Join us as we delve into the success story of Safe Trac Solutions and their remarkable growth with the help of Solent Mentoring Services. In this candid interview, our client discusses the hurdles they overcame and the significant impact our mentoring had on their business. See how Solent Mentoring Services can elevate your company from expert guidance to tailored strategies. Don&#39;t miss out&mdash;like, comment, and subscribe for more inspiring client success stories!</p>', 'WTUCPceDk0w', 'https://i.ytimg.com/vi/WTUCPceDk0w/maxresdefault.jpg', NULL, 4, 0, 1, 3, 0, '2025-01-25 03:07:35', '2025-01-25 05:32:19'),
(11, 1, 0, 'মহা হু/মকি/তে পৃথিবী | Iceberg  | Ekattor TV', '<p>মহা হু/মকি/তে পৃথিবী Content Creator: Barna Tarana | Rifat Bhuiyan | Jasmin Jahan অন্ধকার সমুদ্রের বুকে ভেসে থাকা দৈত্যের মতো বিশ্বের বৃহত্তম আইসবার্গটি ধীরে ধীরে এগিয়ে আসছে। অ্যান্টার্কটিকার বরফের বিশাল ভূমি থেকে ছুটে আসা এই বরফখণ্ডটি আজ বিশ্বব্যাপী বিজ্ঞানীদের উদ্বেগ বাড়াচ্ছে। এর গন্তব্য একটি দূরবর্তী ব্রিটিশ দ্বীপ &ndash; সাউথ জর্জিয়া। #Ice_Burg #newsupdate #news #international_news #banglanews #news #Barnatarana #TurnToThink #banglanews #news #ekattortv #banglanews #news #ekattortv SUBSCRIBE | https://goo.gl/sNmTXy for latest news updates, sports news, ekattor shongjog, ekattor khelajog, banglar uddogta, daily bangla news, live bangla news, bangladeshi news, বাংলা নিউজ, বাংলা সংবাদ, সর্বশেষ সংবাদ, from Ekattor TV. ============ *Follow us on* ============ Facebook: https://www.facebook.com/ekattor.tv YouTube Channel: https://www.youtube.com/user/CH71TV Website: https://www.ekattor.tv Twitter: https://twitter.com/ekattortv E-mail: ekattor.online@gmail.com ＬＩＫＥ | ＣＯＭＭＥＮＴ | ＳＨＡＲＥ | ＳＵＢＳＣＲＩＢＥ Ekattor is the First TWO-WAY News and Current Affairs Television of Bangladesh with cutting-edge technology as well as excellence in contents. It&#39;s the First Full HD television of Bangladesh and pioneer in many other aspects of television industry of Bangladesh as well as South Asia region. The television marked its signature in broadcast journalism around the country and abroad. ====================== *WARNING ANTI PIRACY* ====================== This Content Is Original and Copyright Belongs To Ekattor Media Limited. Any Unauthorised Use, Reproduction, Redistribution Or Re-upload Is Strictly Prohibited Of This Material. Legal Action Will Be Taken Against Those Who Violate The Copyright and Usage Policy.</p>', '93RsE93nWhc', 'https://i.ytimg.com/vi/93RsE93nWhc/maxresdefault.jpg', NULL, 0, 0, 1, 3, 1, '2025-01-25 05:32:31', '2025-01-25 06:18:15');

-- --------------------------------------------------------

--
-- Table structure for table `youtube_playlist_content`
--

CREATE TABLE `youtube_playlist_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `vodcast_content_id` bigint(20) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int(10) UNSIGNED DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `likes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` int(3) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `youtube_playlist_content`
--

INSERT INTO `youtube_playlist_content` (`id`, `category_id`, `vodcast_content_id`, `title`, `description`, `youtube_id`, `thumbnail_url`, `duration`, `views`, `likes`, `is_public`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 'How To Make ( 24X24 ) Pixel LED Board || Diwali Decoration Light ||  Pixel LED Rainbow Chakri Board', 'Welcome back to Tech Evolution! In today’s video, we\'re diving into an exciting DIY project: creating your very own 24x24 Pixel LED Rainbow Chakri Board using 2812 Pixel LEDs, plywood, and a 5V SMPS.\r\n\r\n🎨 What You’ll Learn:\r\n\r\nA step-by-step guide to assembling the LED board.\r\nTips on wiring and connecting the 2812 Pixel LEDs.\r\nHow to design vibrant rainbow patterns using the Rainbow Controller 24/24.\r\nEssential safety precautions when working with electronics.\r\n\r\n🔧 Materials Required:\r\n\r\n24x24 Pixel LED Matrix (2812)\r\nPlywood board\r\n5V SMPS (Switch Mode Power Supply)\r\nRainbow Controller 24/24\r\nBasic tools for assembly\r\n\r\n🌈 Who Is This For? This tutorial is perfect for beginners and tech enthusiasts alike. Whether you’re looking to enhance your tech skills or create eye-catching decor, this project is sure to impress!\r\n\r\n👍 Don’t Forget: If you enjoy this project, give us a thumbs up, and hit that subscribe button for more engaging tech tutorials! Share your creations with us in the comments below or tag us on social media using #TechEvolution.\r\n\r\nLet’s get started on transforming your ideas into reality!', 'Qz8RoC6YhGQ', 'https://i.ytimg.com/vi/Qz8RoC6YhGQ/maxresdefault.jpg', NULL, 5, 2, 0, 3, 1, '2024-12-15 04:23:37', '2024-12-22 06:04:10'),
(3, 1, 0, 'How to Install Flutter on Mac | Android Studio | Xcode Simulator ( M1/ M2/ M3) (2024)', 'How to Install Flutter on Mac | Android Studio | Xcode Simulator (M1/M2/M3)\n MacBook (M1 | M2 | M3 | MacBook Pro | MacBook Air) \nReady to embark on cross-platform mobile app development with Flutter on your Mac powered by an M1, M2, or M3 chip? Flutter offers a fast and expressive framework for building native apps for iOS and Android from a single codebase. In this comprehensive tutorial, tailored specifically for MacOS users, we\'ll guide you through the process of installing Flutter on your Mac, setting up Android Studio, and configuring the Xcode Simulator, empowering you to kickstart your mobile app development journey with ease.\n\nFollow these step-by-step instructions to install Flutter on your Mac and set up Android Studio and the Xcode Simulator:\n\n1. **Download Flutter SDK:**\n   - Open your web browser on your Mac and navigate to the official Flutter website at flutter.dev.\n   - Click on \"Get Started\" and follow the instructions to download the Flutter SDK for MacOS.\n\n2. **Extract Flutter SDK:**\n   - Once the download is complete, locate the downloaded Flutter SDK zip file in your Downloads folder or the location specified by your browser\'s settings.\n   - Extract the contents of the zip file to a directory of your choice on your Mac.\n\n3. **Set Up Flutter Environment:**\n   - Open a terminal window on your Mac and navigate to the directory where you extracted the Flutter SDK.\n   - Run the following command to add the Flutter binary to your PATH environment variable:\n     ```\n     export PATH=\"$PATH:`pwd`/flutter/bin\"\n     ```\n   - You can optionally add this command to your shell configuration file (e.g., `.bashrc`, `.zshrc`) to make it permanent.\n\n4. **Install Android Studio:**\n   - Download and install Android Studio from the official website at developer.android.com/studio.\n   - Follow the on-screen instructions to complete the installation process.\n   - Launch Android Studio and follow the initial setup wizard to install necessary components and set up your Android development environment.\n\n5. **Install Xcode:**\n   - If you haven\'t already installed Xcode on your Mac, you can download it for free from the Mac App Store.\n   - Open the App Store, search for \"Xcode,\" and click on the \"Get\" button to download and install Xcode on your Mac.\n\n6. **Configure Xcode Simulator:**\n   - Launch Xcode and open the \"Preferences\" window by clicking on \"Xcode\" in the menu bar and selecting \"Preferences.\"\n   - Go to the \"Components\" tab and install the Xcode Command Line Tools if prompted.\n   - Open a terminal window and run the following command to install additional Xcode command line tools:\n     ```\n     sudo xcode-select --switch /Applications/Xcode.app/Contents/Developer\n     ```\n   - Open Android Studio, go to \"Preferences\" - \"Tools\" - \"Flutter\" - \"SDK Location,\" and set the path to the directory where you extracted the Flutter SDK.\n\n7. **Run Flutter Doctor:**\n   - Open a terminal window and run the following command to check if Flutter is installed correctly and to identify any additional setup steps needed:\n     ```\n     flutter doctor\n     ```\n   - Follow the instructions provided by the Flutter doctor to resolve any issues or missing dependencies.\n\n8. **Create and Run a Flutter Project:**\n   - Open a terminal window and navigate to the directory where you want to create your Flutter project.\n   - Run the following command to create a new Flutter project:\n     ```\n     flutter create my_app\n     ```\n   - Once the project is created, navigate to its directory and run the following command to launch the app on the Android emulator or connected device:\n     ```\n     flutter run\n     ```\n\nBy following these steps, you can install Flutter on your Mac, set up Android Studio, and configure the Xcode Simulator, enabling you to develop and test cross-platform mobile apps with ease. Whether you\'re a beginner exploring mobile app development or an experienced developer building production-ready applications, Flutter provides a versatile and efficient framework for creating beautiful and performant mobile experiences.\n\nFor more tutorials, mobile app development tips, and tech insights, subscribe to our channel and stay tuned for future videos!\n\n#Flutter #MobileAppDevelopment #MacOS #AndroidStudio #Xcode #CrossPlatformDevelopment #M1Chip #M2Chip #M3Chip #TechTutorial #Programming #AppDevelopment #iOSDevelopment #AndroidDevelopment #DevelopmentTools #TechHowTo #FlutterInstallation #AndroidEmulator #XcodeSimulator #FlutterSetup #FlutterDoctor #FlutterProject #FlutterRun #FlutterSDK #FlutterEnvironment #MobileDevelopmentOnMac', 'KdO9B_CZmzo', 'https://i.ytimg.com/vi/KdO9B_CZmzo/maxresdefault.jpg', NULL, 0, 0, 0, 3, 1, '2024-12-19 06:12:43', '2024-12-19 06:12:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_playlist`
--
ALTER TABLE `content_playlist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_section_fields`
--
ALTER TABLE `page_section_fields`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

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
-- Indexes for table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `playlists_user_id_foreign` (`user_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approve_user_id` (`approve_user_id`),
  ADD KEY `requested_user_id` (`requested_user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_playlists`
--
ALTER TABLE `video_playlists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `view_playlists`
--
ALTER TABLE `view_playlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `view_playlists_user_id_foreign` (`user_id`);

--
-- Indexes for table `vodcast_content`
--
ALTER TABLE `vodcast_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vodcast_content_youtube_id_unique` (`youtube_id`),
  ADD KEY `vodcast_content_category_id_foreign` (`category_id`),
  ADD KEY `vodcast_content_user_id_foreign` (`user_id`) USING BTREE;

--
-- Indexes for table `youtube_playlist_content`
--
ALTER TABLE `youtube_playlist_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `youtube_playlist_content_youtube_id_unique` (`youtube_id`),
  ADD KEY `youtube_playlist_content_category_id_foreign` (`category_id`),
  ADD KEY `youtube_playlist_content_user_id_foreign` (`user_id`) USING BTREE,
  ADD KEY `youtube_playlist_content_vodcast_content_id_foreign` (`vodcast_content_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `content_playlist`
--
ALTER TABLE `content_playlist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `page_section_fields`
--
ALTER TABLE `page_section_fields`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `video_playlists`
--
ALTER TABLE `video_playlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `view_playlists`
--
ALTER TABLE `view_playlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vodcast_content`
--
ALTER TABLE `vodcast_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `youtube_playlist_content`
--
ALTER TABLE `youtube_playlist_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `playlists`
--
ALTER TABLE `playlists`
  ADD CONSTRAINT `playlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `view_playlists`
--
ALTER TABLE `view_playlists`
  ADD CONSTRAINT `view_playlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vodcast_content`
--
ALTER TABLE `vodcast_content`
  ADD CONSTRAINT `vodcast_content_uploader_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `youtube_playlist_content`
--
ALTER TABLE `youtube_playlist_content`
  ADD CONSTRAINT `youtube_playlist_content_uploader_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
