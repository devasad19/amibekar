-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 01:25 PM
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
-- Database: `amibekar`
--

-- --------------------------------------------------------

--
-- Table structure for table `business_applications`
--

CREATE TABLE `business_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `business_post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `offered_investment` decimal(14,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_applications`
--

INSERT INTO `business_applications` (`id`, `business_post_id`, `user_id`, `message`, `offered_investment`, `status`, `applied_at`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'assalamu alaikum, \r\n\r\nসেবা ক্লিনিক এর শাখা খোলার সুযোগে আমি আগ্রহি। এমন একটা সুযোগ খুজছিলাম। আমি ১লাখ দিতে চাই।', 100000.00, 'accepted', '2026-12-11 00:10:06', '2026-12-11 03:51:33', '2026-12-11 00:10:06', '2026-12-11 03:51:33'),
(2, 3, 2, 'আপনার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন। আমি আছি। আমার খুব দরকার কাজ টা । আপনার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন। আমি আছি। আমার খুব দরকার কাজ টা । \r\n\r\nআপনার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন। আমি আছি। আমার খুব দরকার কাজ টা ।', 40000.00, 'pending', '2026-12-11 00:11:27', NULL, '2026-12-11 00:11:27', '2026-12-11 00:11:27'),
(3, 4, 1, 'ঘরে রেডিমেটঘরে রেডিমেটঘরে রেডিমেটঘরে রেডিমেটঘরে রেডিমেটঘরে রেডিমেটঘরে \r\n\r\nরেডিমেটঘরে রেডিমেটঘরে রেডিমেটঘরে রেডিমেট', 20000.00, 'pending', '2026-12-11 00:49:56', NULL, '2026-12-11 00:49:56', '2026-12-11 00:49:56');

-- --------------------------------------------------------

--
-- Table structure for table `business_posts`
--

CREATE TABLE `business_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `post_type` varchar(30) NOT NULL DEFAULT 'opportunity',
  `title` varchar(200) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` longtext NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `contact_name` varchar(150) DEFAULT NULL,
  `contact_phone` varchar(30) DEFAULT NULL,
  `contact_whatsapp` varchar(30) DEFAULT NULL,
  `contact_email` varchar(150) DEFAULT NULL,
  `investment_min` decimal(14,2) DEFAULT NULL,
  `investment_max` decimal(14,2) DEFAULT NULL,
  `investment_required` tinyint(1) NOT NULL DEFAULT 0,
  `application_deadline` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_posts`
--

INSERT INTO `business_posts` (`id`, `user_id`, `category_id`, `post_type`, `title`, `slug`, `short_description`, `description`, `location`, `contact_name`, `contact_phone`, `contact_whatsapp`, `contact_email`, `investment_min`, `investment_max`, `investment_required`, `application_deadline`, `status`, `views`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 82, 'opportunity', 'প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ', 'pran-er-prodakt-er-bisesh-chare-dilarsip', 'প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ', 'প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর \r\nপ্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রো\r\n\r\nডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ প্রান এর প্রোডাক্ট এর বিশেষ ছাড়ে ডিলারশিপ', 'চেয়ারম্যান মার্কেট, চেচুয়া বাজার।', NULL, NULL, NULL, NULL, 50000.00, 100000.00, 1, '2026-12-22', 'published', 2, '2026-12-10 06:53:38', '2026-12-10 06:53:38', '2026-12-11 06:10:54', NULL),
(2, 1, 87, 'opportunity', 'সেবা ক্লিনিক এর শাখা খোলার সুযোগ', 'seba-klinik-er-sakha-kholar-suzog', 'সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ', 'সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ\r\n সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এ\r\n\r\nর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ সেবা ক্লিনিক এর শাখা খোলার সুযোগ', 'চেচুয়া বাজার', 'Aktaruzzaman', '01710121044', '01710121044', 'mdasad.cse@gmail.com', 2000000.00, 3000000.00, 1, '2026-12-22', 'published', 8, '2026-12-10 06:55:09', '2026-12-10 06:55:09', '2026-12-11 06:10:50', NULL),
(3, 1, 91, 'partnership', 'ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন', 'partnership-bzbsa-pricalnar-jnz-ekjn-dksh-partnar-pryojn', 'আমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন', 'আমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজ নআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন \r\nআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজনআমার অনলাইন ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন', 'চেচুয়া বাজার।', NULL, NULL, NULL, NULL, 30000.00, 100000.00, 1, '2026-12-16', 'published', 8, '2026-12-10 22:48:03', '2026-12-10 22:48:03', '2026-12-11 06:09:57', NULL),
(4, 2, 91, 'partnership', 'ঘরে রেডিমেট জামা কাপর তৈরি', 'partnership-ghre-redimet-jama-kapr-toiri', 'ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি', 'ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈ\r\n\r\nরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি ঘরে রেডিমেট জামা কাপর তৈরি', 'chanpur, gram', NULL, NULL, NULL, NULL, 40000.00, 50000.00, 1, '2026-12-17', 'published', 7, '2026-12-10 23:50:30', '2026-12-10 23:50:30', '2026-12-11 03:43:46', NULL);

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'job',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'তথ্যপ্রযুক্তি', 'job-0', 'তথ্যপ্রযুক্তি বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(2, 1, 'সফটওয়্যার ডেভেলপমেন্ট', 'software-development', 'সফটওয়্যার ডেভেলপমেন্ট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(3, 1, 'ওয়েব ডেভেলপমেন্ট', 'web-development', 'ওয়েব ডেভেলপমেন্ট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(4, 1, 'নেটওয়ার্কিং', 'networking', 'নেটওয়ার্কিং', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(5, 1, 'আইটি সাপোর্ট', 'it-support', 'আইটি সাপোর্ট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(6, NULL, 'শিক্ষা', 'job-1', 'শিক্ষা বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(7, 6, 'শিক্ষকতা', 'teacher', 'শিক্ষকতা', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(8, 6, 'প্রভাষক', 'lecturer', 'প্রভাষক', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(9, 6, 'প্রশিক্ষক', 'trainer', 'প্রশিক্ষক', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(10, NULL, 'চিকিৎসা ও স্বাস্থ্য', 'job-2', 'চিকিৎসা ও স্বাস্থ্য বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(11, 10, 'ডাক্তার', 'doctor', 'ডাক্তার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(12, 10, 'নার্স', 'nurse', 'নার্স', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(13, 10, 'মেডিকেল অ্যাসিস্ট্যান্ট', 'medical-assistant', 'মেডিকেল অ্যাসিস্ট্যান্ট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(14, NULL, 'বিক্রয় ও বিপণন', 'job-3', 'বিক্রয় ও বিপণন বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(15, 14, 'বিক্রয়', 'sales', 'বিক্রয়', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(16, 14, 'মার্কেটিং', 'marketing', 'মার্কেটিং', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(17, 14, 'ডিজিটাল মার্কেটিং', 'digital-marketing', 'ডিজিটাল মার্কেটিং', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(18, NULL, 'হিসাব ও অর্থ', 'job-4', 'হিসাব ও অর্থ বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(19, 18, 'হিসাবরক্ষক', 'accountant', 'হিসাবরক্ষক', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(20, 18, 'ফাইন্যান্স', 'finance', 'ফাইন্যান্স', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(21, 18, 'অডিট', 'audit', 'অডিট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(22, NULL, 'অফিস ও প্রশাসন', 'job-5', 'অফিস ও প্রশাসন বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(23, 22, 'অফিস সহকারী', 'office-assistant', 'অফিস সহকারী', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(24, 22, 'রিসেপশনিস্ট', 'receptionist', 'রিসেপশনিস্ট', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(25, 22, 'মানবসম্পদ ব্যবস্থাপনা', 'hr', 'মানবসম্পদ ব্যবস্থাপনা', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(26, NULL, 'ইঞ্জিনিয়ারিং', 'job-6', 'ইঞ্জিনিয়ারিং বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(27, 26, 'সিভিল ইঞ্জিনিয়ার', 'civil-engineer', 'সিভিল ইঞ্জিনিয়ার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(28, 26, 'ইলেকট্রিক্যাল ইঞ্জিনিয়ার', 'electrical-engineer', 'ইলেকট্রিক্যাল ইঞ্জিনিয়ার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(29, 26, 'মেকানিক্যাল ইঞ্জিনিয়ার', 'mechanical-engineer', 'মেকানিক্যাল ইঞ্জিনিয়ার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(30, NULL, 'উৎপাদন ও কারখানা', 'job-7', 'উৎপাদন ও কারখানা বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(31, 30, 'কারখানা কর্মী', 'factory-worker', 'কারখানা কর্মী', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(32, 30, 'মেশিন অপারেটর', 'machine-operator', 'মেশিন অপারেটর', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(33, 30, 'সুপারভাইজার', 'supervisor', 'সুপারভাইজার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(34, NULL, 'পরিবহন ও ডেলিভারি', 'job-8', 'পরিবহন ও ডেলিভারি বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(35, 34, 'ড্রাইভার', 'driver', 'ড্রাইভার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(36, 34, 'ডেলিভারি কর্মী', 'delivery-man', 'ডেলিভারি কর্মী', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(37, NULL, 'হোটেল ও রেস্টুরেন্ট', 'job-9', 'হোটেল ও রেস্টুরেন্ট বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(38, 37, 'শেফ', 'chef', 'শেফ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(39, 37, 'ওয়েটার', 'waiter', 'ওয়েটার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(40, 37, 'রেস্টুরেন্ট ম্যানেজার', 'restaurant-manager', 'রেস্টুরেন্ট ম্যানেজার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(41, NULL, 'কৃষি ও মৎস্য', 'job-10', 'কৃষি ও মৎস্য বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(42, NULL, 'কৃষি', 'agriculture', 'কৃষি উৎপাদন ও কৃষিভিত্তিক ব্যবসা।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(43, NULL, 'মৎস্য', 'fisheries', 'মাছ চাষ, মৎস্য উৎপাদন ও বিপণন।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(44, NULL, 'নির্মাণ ও কারিগরি', 'job-11', 'নির্মাণ ও কারিগরি বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(45, 44, 'ইলেকট্রিশিয়ান', 'electrician', 'ইলেকট্রিশিয়ান', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(46, 44, 'প্লাম্বার', 'plumber', 'প্লাম্বার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(47, 44, 'রাজমিস্ত্রি', 'mason', 'রাজমিস্ত্রি', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(48, NULL, 'নিরাপত্তা', 'job-12', 'নিরাপত্তা বিভাগ', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(49, 48, 'নিরাপত্তাকর্মী', 'security-guard', 'নিরাপত্তাকর্মী', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(50, 48, 'নিরাপত্তা সুপারভাইজার', 'security-supervisor', 'নিরাপত্তা সুপারভাইজার', 'job', 1, '2026-12-06 07:10:01', '2026-12-06 07:10:01'),
(51, NULL, 'প্রশিক্ষণ ও দক্ষতা উন্নয়ন', 'training', 'বিভিন্ন বিষয়ে প্রশিক্ষণ, কোর্স ও দক্ষতা উন্নয়নের বিভাগ।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(52, 51, 'আইটি ও ডিজিটাল দক্ষতা', 'training-it-digital', 'কম্পিউটার, প্রোগ্রামিং, ওয়েব ডেভেলপমেন্ট ও ডিজিটাল প্রযুক্তি।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(53, 51, 'ফ্রিল্যান্সিং ও অনলাইন আয়', 'training-freelancing', 'ফ্রিল্যান্সিং, রিমোট কাজ ও অনলাইন আয়ের প্রশিক্ষণ।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(54, 51, 'কারিগরি ও ভোকেশনাল', 'training-technical', 'ইলেকট্রিক্যাল, প্লাম্বিং, মেকানিক্যাল ও অন্যান্য কারিগরি প্রশিক্ষণ।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(55, 51, 'ভাষা শিক্ষা', 'training-language', 'ইংরেজি, আরবি, জাপানি, কোরিয়ানসহ বিভিন্ন ভাষার কোর্স।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(56, 51, 'ব্যবসা ও উদ্যোক্তা উন্নয়ন', 'training-business', 'ব্যবসা পরিচালনা, উদ্যোক্তা তৈরি ও ব্যবস্থাপনা প্রশিক্ষণ।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(57, 51, 'কৃষি ও প্রাণিসম্পদ', 'training-agriculture', 'কৃষি, মৎস্য, পশুপালন ও আধুনিক কৃষি প্রযুক্তি।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(58, 51, 'ডিজাইন ও সৃজনশীল কাজ', 'training-design', 'গ্রাফিক ডিজাইন, UI/UX, ভিডিও এডিটিং ও সৃজনশীল দক্ষতা।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(59, 51, 'স্বাস্থ্য ও সেবামূলক প্রশিক্ষণ', 'training-health-service', 'প্রাথমিক স্বাস্থ্যসেবা, পরিচর্যা ও সেবামূলক দক্ষতা।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(60, 51, 'যোগাযোগ ও ব্যক্তিগত দক্ষতা', 'training-soft-skills', 'যোগাযোগ, নেতৃত্ব, সময় ব্যবস্থাপনা ও কর্মক্ষেত্রের দক্ষতা।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(61, 51, 'অন্যান্য প্রশিক্ষণ', 'training-others', 'অন্যান্য পেশাগত ও দক্ষতা উন্নয়নমূলক প্রশিক্ষণ।', 'training', 1, '2026-12-09 22:36:08', '2026-12-09 22:36:08'),
(62, NULL, 'পোশাক ও ফ্যাশন', 'business_product-1', 'পোশাক ও ফ্যাশন সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(63, NULL, 'খাদ্য ও পানীয়', 'business_product-2', 'খাদ্য ও পানীয় সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(64, NULL, 'কৃষি ও কৃষিপণ্য', 'business_product-3', 'কৃষি ও কৃষিপণ্য সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(65, NULL, 'ইলেকট্রনিক্স', 'business_product-4', 'ইলেকট্রনিক্স সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(66, NULL, 'মোবাইল ও কম্পিউটার', 'business_product-5', 'মোবাইল ও কম্পিউটার সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(67, NULL, 'গৃহস্থালি পণ্য', 'business_product-6', 'গৃহস্থালি পণ্য সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(68, NULL, 'স্বাস্থ্য ও সৌন্দর্য', 'business_product-7', 'স্বাস্থ্য ও সৌন্দর্য সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(69, NULL, 'শিক্ষা ও বই', 'business_product-8', 'শিক্ষা ও বই সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(70, NULL, 'নির্মাণ সামগ্রী', 'business_product-9', 'নির্মাণ সামগ্রী সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(71, NULL, 'অন্যান্য পণ্য', 'business_product-10', 'অন্যান্য পণ্য সম্পর্কিত ক্যাটাগরি', 'business_product', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(72, NULL, 'আইটি ও সফটওয়্যার', 'business_service-1', 'আইটি ও সফটওয়্যার সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(73, NULL, 'ডিজিটাল মার্কেটিং', 'business_service-2', 'ডিজিটাল মার্কেটিং সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(74, NULL, 'গ্রাফিক্স ও ডিজাইন', 'business_service-3', 'গ্রাফিক্স ও ডিজাইন সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(75, NULL, 'ওয়েবসাইট ও অ্যাপ ডেভেলপমেন্ট', 'business_service-4', 'ওয়েবসাইট ও অ্যাপ ডেভেলপমেন্ট সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(76, NULL, 'শিক্ষা ও প্রশিক্ষণ', 'business_service-5', 'শিক্ষা ও প্রশিক্ষণ সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(77, NULL, 'পরামর্শ ও কনসালটেন্সি', 'business_service-6', 'পরামর্শ ও কনসালটেন্সি সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(78, NULL, 'মেরামত ও রক্ষণাবেক্ষণ', 'business_service-7', 'মেরামত ও রক্ষণাবেক্ষণ সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(79, NULL, 'পরিবহন ও ডেলিভারি', 'business_service-8', 'পরিবহন ও ডেলিভারি সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(80, NULL, 'স্বাস্থ্য ও ব্যক্তিগত সেবা', 'business_service-9', 'স্বাস্থ্য ও ব্যক্তিগত সেবা সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(81, NULL, 'অন্যান্য সেবা', 'business_service-10', 'অন্যান্য সেবা সম্পর্কিত ক্যাটাগরি', 'business_service', 1, '2026-12-10 06:28:40', '2026-12-10 06:28:40'),
(82, NULL, 'ডিলারশিপ', 'opportunity-dealership', 'ডিলারশিপ সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(83, NULL, 'ডিস্ট্রিবিউটরশিপ', 'opportunity-distributorship', 'ডিস্ট্রিবিউটরশিপ সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(84, NULL, 'রিসেলার', 'opportunity-reseller', 'রিসেলার সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(85, NULL, 'ফ্র্যাঞ্চাইজি', 'opportunity-franchise', 'ফ্র্যাঞ্চাইজি সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(86, NULL, 'পণ্য বিক্রির পার্টনার', 'opportunity-product-selling-partner', 'পণ্য বিক্রির পার্টনার সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(87, NULL, 'নতুন শাখা খোলার সুযোগ', 'opportunity-new-branch', 'নতুন শাখা খোলার সুযোগ সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(88, NULL, 'ব্যবসা সম্প্রসারণের সুযোগ', 'opportunity-business-expansion', 'ব্যবসা সম্প্রসারণের সুযোগ সংক্রান্ত ব্যবসার সুযোগ', 'business_opportunity', 1, '2026-12-10 06:41:51', '2026-12-10 06:41:51'),
(89, NULL, 'বিনিয়োগকারী প্রয়োজন', 'partnership-investor-needed', 'বিনিয়োগকারী প্রয়োজন সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(90, NULL, 'ব্যবসা পরিচালনার পার্টনার প্রয়োজন', 'partnership-business-operator', 'ব্যবসা পরিচালনার পার্টনার প্রয়োজন সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(91, NULL, 'পুঁজি ও দক্ষতার অংশীদার প্রয়োজন', 'partnership-capital-and-skill', 'পুঁজি ও দক্ষতার অংশীদার প্রয়োজন সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(92, NULL, 'উৎপাদক ও বিপণন পার্টনার', 'partnership-producer-marketer', 'উৎপাদক ও বিপণন পার্টনার সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(93, NULL, 'যৌথ উদ্যোগ বা Joint Venture', 'partnership-joint-venture', 'যৌথ উদ্যোগ বা Joint Venture সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(94, NULL, 'ব্যবসায়িক অংশীদার খোঁজা', 'partnership-business-partner', 'ব্যবসায়িক অংশীদার খোঁজা সংক্রান্ত ব্যবসায়িক সহযোগিতা', 'business_partnership', 1, '2026-12-10 22:42:06', '2026-12-10 22:42:06'),
(95, NULL, 'পশুপালন', 'livestock', 'গবাদিপশু, হাঁস-মুরগি ও পশুপালনভিত্তিক ব্যবসা।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(96, NULL, 'খাদ্য ও রেস্টুরেন্ট', 'food-restaurant', 'খাদ্য উৎপাদন, প্রক্রিয়াজাতকরণ ও রেস্টুরেন্ট ব্যবসা।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(97, NULL, 'উৎপাদন ও কারখানা', 'manufacturing', 'শিল্প, উৎপাদন ও কারখানাভিত্তিক উদ্যোগ।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(98, NULL, 'পাইকারি ও খুচরা ব্যবসা', 'wholesale-retail', 'পাইকারি, খুচরা ও বাণিজ্যিক উদ্যোগ।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(99, NULL, 'প্রযুক্তি ও IT', 'technology-it', 'সফটওয়্যার, প্রযুক্তি ও ডিজিটাল সেবা।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(100, NULL, 'পরিবহন ও লজিস্টিকস', 'transport-logistics', 'পরিবহন, ডেলিভারি ও সরবরাহ ব্যবস্থা।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(101, NULL, 'শিক্ষা ও প্রশিক্ষণ', 'education-training', 'শিক্ষা, প্রশিক্ষণ ও দক্ষতা উন্নয়ন।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(102, NULL, 'স্বাস্থ্যসেবা', 'healthcare', 'স্বাস্থ্যসেবা ও স্বাস্থ্যসংশ্লিষ্ট উদ্যোগ।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(103, NULL, 'রিয়েল এস্টেট ও নির্মাণ', 'real-estate-construction', 'জমি, আবাসন ও নির্মাণ খাত।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59'),
(104, NULL, 'অন্যান্য', 'other-investment-sector', 'অন্যান্য বিনিয়োগ খাত।', 'investment_sector', 1, '2026-12-11 07:12:59', '2026-12-11 07:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trainer_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `course_level` varchar(255) NOT NULL DEFAULT 'beginner',
  `course_type` varchar(255) NOT NULL DEFAULT 'recorded',
  `language` varchar(255) NOT NULL DEFAULT 'bn',
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_price` decimal(12,2) DEFAULT NULL,
  `initial_payment_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Minimum amount required at enrollment',
  `thumbnail` varchar(255) DEFAULT NULL,
  `duration_minutes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `trainer_id`, `category_id`, `title`, `slug`, `short_description`, `description`, `course_level`, `course_type`, `language`, `price`, `discount_price`, `initial_payment_amount`, `thumbnail`, `duration_minutes`, `status`, `published_at`, `views`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 53, 'Computer Office Training', 'computer-office-training-4sodg7dg', 'Computer Office full Training', 'Computer Office TrainingC omputer Office TrainingC omputer Office Traini ngComputer Office TrainingComputer Office Training', 'beginner', 'offline', 'bn', 2000.00, 100.00, 0.00, 'courses/thumbnails/VYTEtJRpDImeRgy37eoxwyxCNG5aBIQhsc9vcVm4.png', 30, 'published', NULL, 0, '2026-12-09 22:04:14', '2026-12-09 22:04:14', NULL),
(2, 1, 52, 'Computer Harware Training', 'computer-harware-training-aks4dnhz', 'Computer Harware Training  Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training', 'Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training Computer Harware Training', 'beginner', 'offline', 'bn', 1500.00, NULL, 0.00, 'courses/thumbnails/I4LPXqml5fGGNlZRlSL8xQtN5tmMkOANNTkg2n03.jpg', 30, 'published', NULL, 0, '2026-12-09 22:06:00', '2026-12-09 22:06:01', NULL),
(3, 1, 57, 'কৃষি ও গরু পালন', 'krrishi-oo-gru-paln-1kfof6of', 'কৃষি ও গরু পালন খামার পরিচিতি  কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি', 'কৃষি ও গরু পালন খামার পরিচিতি  কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু\r\n পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি  কৃষি ও গরু পালন খামার \r\n\r\nপরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি কৃষি ও গরু পালন খামার পরিচিতি', 'beginner', 'offline', 'bn', 4000.00, 100.00, 500.00, 'courses/thumbnails/Fn4Lw3x3q99PYvx4BXkhyY97i5ldcooAgaJ5Kff1.jpg', 0, 'published', '2026-12-09 23:54:51', 0, '2026-12-09 23:54:51', '2026-12-09 23:54:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_enrollments`
--

CREATE TABLE `course_enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `payment_status` varchar(255) NOT NULL DEFAULT 'free',
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_enrollments`
--

INSERT INTO `course_enrollments` (`id`, `course_id`, `user_id`, `status`, `payment_status`, `paid_amount`, `total_amount`, `enrolled_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'active', 'partial', 500.00, 3900.00, '2026-12-10 01:08:59', NULL, '2026-12-10 01:08:59', '2026-12-10 03:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `course_lessons`
--

CREATE TABLE `course_lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content_type` varchar(255) NOT NULL DEFAULT 'article',
  `video_url` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `duration_minutes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_preview` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_lessons`
--

INSERT INTO `course_lessons` (`id`, `section_id`, `title`, `content_type`, `video_url`, `content`, `file_path`, `duration_minutes`, `is_preview`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'file open, update save, delete', 'article', NULL, 'fdsf sf', NULL, 30, 0, 0, '2026-12-09 22:04:14', '2026-12-09 22:04:14'),
(3, 3, 'file open, update save, delete', 'article', NULL, 'df', NULL, 30, 0, 0, '2026-12-09 23:05:39', '2026-12-09 23:05:39');

-- --------------------------------------------------------

--
-- Table structure for table `course_lesson_progress`
--

CREATE TABLE `course_lesson_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `watched_seconds` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_payments`
--

CREATE TABLE `course_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `sender_number` varchar(30) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_payments`
--

INSERT INTO `course_payments` (`id`, `enrollment_id`, `course_id`, `user_id`, `payment_method`, `transaction_id`, `sender_number`, `amount`, `status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'bkash', 'FD23DD', '01710121044', 500.00, 'approved', NULL, 1, '2026-12-10 03:20:38', '2026-12-10 01:08:59', '2026-12-10 03:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_sections`
--

INSERT INTO `course_sections` (`id`, `course_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Computer Office Training - Basic part', 'Computer Office Training - Basic part', 0, '2026-12-09 22:04:14', '2026-12-09 22:04:14'),
(3, 2, 'Computer Harware poriciti', 'Computer Harware poricitiComputer Harware poricitiComputer Harware poricitiComputer Harware poricitiComputer Harware poriciti', 0, '2026-12-09 23:05:39', '2026-12-09 23:05:39');

-- --------------------------------------------------------

--
-- Table structure for table `employer_saved_candidates`
--

CREATE TABLE `employer_saved_candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_user_id` bigint(20) UNSIGNED NOT NULL,
  `saved_by` bigint(20) UNSIGNED NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investment_offers`
--

CREATE TABLE `investment_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `investment_min` decimal(14,2) DEFAULT NULL,
  `investment_max` decimal(14,2) NOT NULL,
  `investment_type` varchar(50) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `investment_terms` text DEFAULT NULL,
  `description` longtext NOT NULL,
  `application_deadline` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investment_offers`
--

INSERT INTO `investment_offers` (`id`, `user_id`, `category_id`, `title`, `slug`, `investment_min`, `investment_max`, `investment_type`, `location`, `investment_terms`, `description`, `application_deadline`, `status`, `views`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 42, 'কৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী', 'krrishi-khate-5-lakh-taka-biniyog-krte-agrhee-hglizoaf', 400000.00, 600000.00, 'equity', 'চেচুয়া বাজার।', 'কৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী', 'আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খা\r\n\r\nতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ \r\n\r\nকরতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহীকৃষি খাতে ৫ লাখ টাকা বিনিয়োগ করতে আগ্রহী', '2026-12-16', 'published', 48, '2026-12-11 23:22:39', '2026-12-11 23:22:39', '2026-12-13 03:19:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `investment_proposals`
--

CREATE TABLE `investment_proposals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `investment_offer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `investment_request_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sender_user_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_user_id` bigint(20) UNSIGNED NOT NULL,
  `proposal_type` varchar(30) NOT NULL,
  `proposed_amount` decimal(14,2) DEFAULT NULL,
  `equity_percentage` decimal(5,2) DEFAULT NULL,
  `profit_share_percentage` decimal(5,2) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investment_proposals`
--

INSERT INTO `investment_proposals` (`id`, `investment_offer_id`, `investment_request_id`, `sender_user_id`, `receiver_user_id`, `proposal_type`, `proposed_amount`, `equity_percentage`, `profit_share_percentage`, `message`, `status`, `reviewed_at`, `responded_at`, `created_at`, `updated_at`) VALUES
(2, 1, NULL, 2, 1, 'application', 40000.00, NULL, NULL, 'ব্যবসার পর্যায়: চলমান ব্যবসা\n\nবিনিয়োগের মডেল: লাভের অংশ ভাগাভাগি\n\nবিনিয়োগের অর্থের ব্যবহার:\nবিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন? *বিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন? *বিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন? *বিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন? *বিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন? *\n\nব্যবসার ধারণা: নতুন ব্যবসার ধারণা\n\nব্যবসার বিস্তারিত:\nআপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন\r\n\r\n আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন', 'accepted', '2026-12-12 06:25:36', '2026-12-12 06:25:36', '2026-12-12 05:07:21', '2026-12-12 06:25:36'),
(3, NULL, 4, 1, 2, 'investment_offer', 60000.00, 60.00, 60.00, 'fasd asdf af a আপনার প্রস্তাবটি উদ্যোক্তার কাছে পাঠানো হবে। উদ্যোক্তা প্রস্তাবটি পর্যালোচনা করে গ্রহণ বা প্রত্যাখ্যান করতে পারবেন।', 'pending', NULL, NULL, '2026-12-13 03:27:36', '2026-12-13 03:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `investment_requests`
--

CREATE TABLE `investment_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `business_name` varchar(200) DEFAULT NULL,
  `amount_required` decimal(14,2) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `business_stage` varchar(50) DEFAULT NULL,
  `business_idea_type` varchar(20) DEFAULT NULL,
  `investment_model` varchar(50) DEFAULT NULL,
  `offered_equity_percentage` decimal(5,2) DEFAULT NULL,
  `offered_profit_share` decimal(5,2) DEFAULT NULL,
  `business_description` longtext NOT NULL,
  `fund_usage` text DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investment_requests`
--

INSERT INTO `investment_requests` (`id`, `user_id`, `category_id`, `title`, `slug`, `business_name`, `amount_required`, `location`, `business_stage`, `business_idea_type`, `investment_model`, `offered_equity_percentage`, `offered_profit_share`, `business_description`, `fund_usage`, `application_deadline`, `status`, `views`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 2, NULL, 'বিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করব', 'biniyoger-orth-kothay-ebng-kee-priman-bzbhar-krbenbiniyoger-orth-kothay-ebng-kee-priman-bzbhar-krbenbiniyoger-orth-kothay-ebng-kee-priman-bzbhar-krbenbiniyoger-orth-kothay-ebng-kee-priman-bzbhar-krb', NULL, 40000.00, NULL, 'startup', 'existing', 'partnership', NULL, NULL, 'বিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং\r\n\r\n কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেন', 'বিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেনবিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেন', NULL, 'published', 5, '2026-12-13 01:46:37', '2026-12-13 01:46:37', '2026-12-13 03:26:12', NULL),
(4, 2, NULL, 'ব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসা', 'bzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsar-bistarit-bibrnbzbsa', NULL, 70000.00, NULL, 'idea', 'new', 'equity', NULL, NULL, 'ব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারি\r\n\r\nত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণব্যবসার বিস্তারিত বিবরণ', 'পণ্য, সরঞ্জাম, সব মিলিয়ে', NULL, 'published', 12, '2026-12-13 03:09:09', '2026-12-13 03:09:09', '2026-12-13 03:35:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `posted_by` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `requirements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`requirements`)),
  `benefits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`benefits`)),
  `employment_type` varchar(255) NOT NULL,
  `workplace_type` varchar(255) NOT NULL DEFAULT 'onsite',
  `salary_min` decimal(12,2) DEFAULT NULL,
  `salary_max` decimal(12,2) DEFAULT NULL,
  `salary_period` varchar(255) DEFAULT NULL,
  `salary_negotiable` tinyint(1) NOT NULL DEFAULT 0,
  `vacancies` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `application_deadline` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `education_level` varchar(255) DEFAULT NULL,
  `experience_min_years` tinyint(3) UNSIGNED DEFAULT NULL,
  `experience_max_years` tinyint(3) UNSIGNED DEFAULT NULL,
  `age_min` tinyint(3) UNSIGNED DEFAULT NULL,
  `age_max` tinyint(3) UNSIGNED DEFAULT NULL,
  `gender_preference` varchar(255) NOT NULL DEFAULT 'any',
  `application_method` varchar(255) NOT NULL DEFAULT 'platform',
  `application_email` varchar(255) DEFAULT NULL,
  `application_url` text DEFAULT NULL,
  `application_instructions` text DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(30) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `organization_id`, `posted_by`, `category_id`, `location_id`, `title`, `slug`, `description`, `requirements`, `benefits`, `employment_type`, `workplace_type`, `salary_min`, `salary_max`, `salary_period`, `salary_negotiable`, `vacancies`, `application_deadline`, `status`, `views`, `education_level`, `experience_min_years`, `experience_max_years`, `age_min`, `age_max`, `gender_preference`, `application_method`, `application_email`, `application_url`, `application_instructions`, `contact_person`, `contact_phone`, `published_at`, `approved_at`, `approved_by`, `rejection_reason`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 22, 16, 'অফিস সহকারি', 'ofis-shkari-0rs0wb1c', 'চাকরির বিস্তারিত বিবরণচাকরির বিস্তারিত বিবরণচাকরির বিস্তারিত বিবরণচাকরির বিস্তারিত বিবরণ', '[\"\\u099a\\u09be\\u0995\\u09b0\\u09bf\\u09b0 \\u09ac\\u09bf\\u09b8\\u09cd\\u09a4\\u09be\\u09b0\\u09bf\\u09a4 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\\u099a\\u09be\\u0995\\u09b0\\u09bf\\u09b0 \\u09ac\\u09bf\\u09b8\\u09cd\\u09a4\\u09be\\u09b0\\u09bf\\u09a4 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\"]', '[\"\\u099a\\u09be\\u0995\\u09b0\\u09bf\\u09b0 \\u09ac\\u09bf\\u09b8\\u09cd\\u09a4\\u09be\\u09b0\\u09bf\\u09a4 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\\u099a\\u09be\\u0995\\u09b0\\u09bf\\u09b0 \\u09ac\\u09bf\\u09b8\\u09cd\\u09a4\\u09be\\u09b0\\u09bf\\u09a4 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\\u099a\\u09be\\u0995\\u09b0\\u09bf\\u09b0 \\u09ac\\u09bf\\u09b8\\u09cd\\u09a4\\u09be\\u09b0\\u09bf\\u09a4 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\"]', 'full_time', 'remote', 12.00, 16.00, 'monthly', 0, 1, '2026-12-15', 'published', 13, 'ssc', 2, 5, 21, 25, 'male', 'email', 'mdasad.cse@gmail.com', NULL, 'চাকরির বিস্তারিত বিবরণ', 'Aktaruzzaman Asad', '01710121044', '2026-12-07 10:45:59', '2026-12-07 10:46:07', 1, NULL, '2026-12-06 07:39:02', '2026-12-08 01:05:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `job_id`, `user_id`, `cover_letter`, `resume`, `status`, `applied_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL, 'shortlisted', '2026-12-08 00:49:59', '2026-12-08 00:49:59', '2026-12-08 05:05:57');

-- --------------------------------------------------------

--
-- Table structure for table `job_application_notes`
--

CREATE TABLE `job_application_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_application_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `note` text NOT NULL,
  `is_private` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_application_status_histories`
--

CREATE TABLE `job_application_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_interviews`
--

CREATE TABLE `job_interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_application_id` bigint(20) UNSIGNED NOT NULL,
  `scheduled_by` bigint(20) UNSIGNED DEFAULT NULL,
  `interview_type` varchar(255) NOT NULL DEFAULT 'offline',
  `scheduled_at` datetime NOT NULL,
  `duration_minutes` smallint(5) UNSIGNED DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `meeting_url` varchar(255) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(30) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `parent_id`, `name`, `type`, `slug`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'ঢাকা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(2, NULL, 'ফরিদপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(3, NULL, 'গাজীপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(4, NULL, 'গোপালগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(5, NULL, 'কিশোরগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(6, NULL, 'মাদারীপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(7, NULL, 'মানিকগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(8, NULL, 'মুন্সীগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(9, NULL, 'নারায়ণগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(10, NULL, 'নরসিংদী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(11, NULL, 'রাজবাড়ী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(12, NULL, 'শরীয়তপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(13, NULL, 'টাঙ্গাইল', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(14, NULL, 'চট্টগ্রাম', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(15, NULL, 'কক্সবাজার', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(16, NULL, 'কুমিল্লা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(17, NULL, 'ব্রাহ্মণবাড়িয়া', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(18, NULL, 'চাঁদপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(19, NULL, 'ফেনী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(20, NULL, 'লক্ষ্মীপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(21, NULL, 'নোয়াখালী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(22, NULL, 'রাঙ্গামাটি', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(23, NULL, 'বান্দরবান', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(24, NULL, 'খাগড়াছড়ি', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(25, NULL, 'রাজশাহী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(26, NULL, 'বগুড়া', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(27, NULL, 'জয়পুরহাট', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(28, NULL, 'নওগাঁ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(29, NULL, 'নাটোর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(30, NULL, 'চাঁপাইনবাবগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(31, NULL, 'পাবনা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(32, NULL, 'সিরাজগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(33, NULL, 'খুলনা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(34, NULL, 'বাগেরহাট', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(35, NULL, 'চুয়াডাঙ্গা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(36, NULL, 'যশোর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(37, NULL, 'ঝিনাইদহ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(38, NULL, 'কুষ্টিয়া', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(39, NULL, 'মাগুরা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(40, NULL, 'মেহেরপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(41, NULL, 'নড়াইল', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(42, NULL, 'সাতক্ষীরা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(43, NULL, 'বরিশাল', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(44, NULL, 'ভোলা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(45, NULL, 'ঝালকাঠি', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(46, NULL, 'পটুয়াখালী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(47, NULL, 'পিরোজপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(48, NULL, 'সিলেট', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(49, NULL, 'মৌলভীবাজার', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(50, NULL, 'হবিগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(51, NULL, 'সুনামগঞ্জ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(52, NULL, 'রংপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(53, NULL, 'দিনাজপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(54, NULL, 'গাইবান্ধা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(55, NULL, 'কুড়িগ্রাম', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(56, NULL, 'লালমনিরহাট', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(57, NULL, 'নীলফামারী', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(58, NULL, 'পঞ্চগড়', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(59, NULL, 'ঠাকুরগাঁও', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(60, NULL, 'ময়মনসিংহ', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(61, NULL, 'জামালপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(62, NULL, 'নেত্রকোনা', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45'),
(63, NULL, 'শেরপুর', 'district', NULL, 1, '2026-12-06 07:34:45', '2026-12-06 07:34:45');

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
(2, '2026_12_05_085346_create_amibekar_core_tables', 1),
(3, '0001_01_01_000001_create_cache_table', 2),
(4, '2026_12_05_135510_create_role_profiles_table', 3),
(5, '2026_12_06_065231_create_modules_table', 4),
(6, '2026_12_06_065232_create_role_modules_table', 4),
(7, '2026_12_06_065233_create_role_dashboard_settings_table', 4),
(12, '2026_12_06_105306_add_employer_fields_to_jobs_table', 7),
(15, '2026_12_06_105247_create_job_application_status_histories_table', 8),
(17, '2026_12_06_104927_create_jobs_table', 9),
(18, '2026_12_06_121038_create_job_applications_table', 10),
(19, '2026_12_06_104923_create_organization_users_table', 11),
(20, '2026_12_06_104911_create_organizations_table', 12),
(21, '2026_12_10_034527_create_courses_table', 13),
(22, '2026_12_10_034528_create_course_sections_table', 14),
(23, '2026_12_10_034529_create_course_lessons_table', 15),
(24, '2026_12_10_034530_create_course_enrollments_table', 16),
(25, '2026_12_10_034531_create_course_lesson_progress_table', 17),
(26, '2026_12_10_052905_add_initial_payment_amount_to_courses_table', 18),
(27, '2026_12_10_052944_add_total_amount_to_course_enrollments_table', 19),
(28, '2026_12_10_053005_create_course_payments_table', 20),
(29, '2026_12_10_090138_create_trainer_payment_methods_table', 21),
(30, '2026_12_10_120200_create_products_table', 22),
(31, '2026_12_10_123653_create_business_posts_table', 23),
(32, '2026_12_10_123654_create_business_applications_table', 24),
(33, '2026_12_11_093859_add_contact_fields_to_business_posts_table', 25),
(34, '2026_12_11_125815_create_investment_offers_table', 26),
(35, '2026_12_11_125816_create_investment_requests_table', 27),
(36, '2026_12_11_125817_create_investment_proposals_table', 28),
(37, '2026_12_12_095621_add_business_idea_type_to_investment_requests_table', 29),
(38, '2026_12_13_093401_add_unique_investor_request_proposal_constraint', 30);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `route_key` varchar(255) DEFAULT NULL,
  `page_content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`page_content`)),
  `design_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`design_settings`)),
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `parent_id`, `name`, `slug`, `description`, `icon`, `route_key`, `page_content`, `design_settings`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'চাকরি ব্যবস্থাপনা', 'job-seeker-menu', NULL, '💼', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(2, 1, 'আমার প্রোফাইল', 'profile', 'আমার প্রোফাইল পরিচালনা করুন।', '👤', 'profile', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(3, 1, 'CV তৈরি ও পরিচালনা', 'cv-builder', 'CV তৈরি ও পরিচালনা পরিচালনা করুন।', '📄', 'cv-builder', '{\"intro\":\"CV \\u09a4\\u09c8\\u09b0\\u09bf \\u0993 \\u09aa\\u09b0\\u09bf\\u099a\\u09be\\u09b2\\u09a8\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(4, 1, 'চাকরি খুঁজুন', 'find-jobs', 'চাকরি খুঁজুন পরিচালনা করুন।', '🔎', 'find-jobs', '{\"intro\":\"\\u099a\\u09be\\u0995\\u09b0\\u09bf \\u0996\\u09c1\\u0981\\u099c\\u09c1\\u09a8 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(5, 1, 'আমার আবেদনসমূহ', 'applications', 'আমার আবেদনসমূহ পরিচালনা করুন।', '📨', 'applications', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u0986\\u09ac\\u09c7\\u09a6\\u09a8\\u09b8\\u09ae\\u09c2\\u09b9 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(6, NULL, 'কাজ ব্যবস্থাপনা', 'worker-menu', NULL, '🛠️', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(7, 6, 'আমার প্রোফাইল', 'worker-profile', 'আমার প্রোফাইল পরিচালনা করুন।', '👤', 'worker-profile', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(8, 6, 'কাজ খুঁজুন', 'find-work', 'কাজ খুঁজুন পরিচালনা করুন।', '🔎', 'find-work', '{\"intro\":\"\\u0995\\u09be\\u099c \\u0996\\u09c1\\u0981\\u099c\\u09c1\\u09a8 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(9, 6, 'আমার কাজসমূহ', 'my-work', 'আমার কাজসমূহ পরিচালনা করুন।', '🧰', 'my-work', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u0995\\u09be\\u099c\\u09b8\\u09ae\\u09c2\\u09b9 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(10, 6, 'কাজের আবেদন', 'work-applications', 'কাজের আবেদন পরিচালনা করুন।', '📨', 'work-applications', '{\"intro\":\"\\u0995\\u09be\\u099c\\u09c7\\u09b0 \\u0986\\u09ac\\u09c7\\u09a6\\u09a8 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(11, NULL, 'নিয়োগ ব্যবস্থাপনা', 'employer-menu', NULL, '🏢', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(12, 11, 'প্রতিষ্ঠানের প্রোফাইল', 'employer-profile', 'প্রতিষ্ঠানের প্রোফাইল পরিচালনা করুন।', '🏢', 'employer-profile', '{\"intro\":\"\\u09aa\\u09cd\\u09b0\\u09a4\\u09bf\\u09b7\\u09cd\\u09a0\\u09be\\u09a8\\u09c7\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(13, 11, 'নতুন চাকরি প্রকাশ', 'post-job', 'নতুন চাকরি প্রকাশ পরিচালনা করুন।', '➕', 'post-job', '{\"intro\":\"\\u09a8\\u09a4\\u09c1\\u09a8 \\u099a\\u09be\\u0995\\u09b0\\u09bf \\u09aa\\u09cd\\u09b0\\u0995\\u09be\\u09b6 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(14, 11, 'চাকরি পরিচালনা', 'manage-jobs', 'চাকরি পরিচালনা পরিচালনা করুন।', '💼', 'manage-jobs', '{\"intro\":\"\\u099a\\u09be\\u0995\\u09b0\\u09bf \\u09aa\\u09b0\\u09bf\\u099a\\u09be\\u09b2\\u09a8\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(15, 11, 'আবেদনকারী', 'applicants', 'আবেদনকারী পরিচালনা করুন।', '👥', 'applicants', '{\"intro\":\"\\u0986\\u09ac\\u09c7\\u09a6\\u09a8\\u0995\\u09be\\u09b0\\u09c0 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(16, NULL, 'ব্যবসা ব্যবস্থাপনা', 'entrepreneur-menu', NULL, '🏪', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(17, 16, 'ব্যবসার প্রোফাইল', 'entrepreneur-profile', 'ব্যবসার প্রোফাইল পরিচালনা করুন।', '🏪', 'entrepreneur-profile', '{\"intro\":\"\\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(18, 16, 'আমার পণ্য ও সেবা', 'my-products', 'আমার পণ্য ও সেবা পরিচালনা করুন।', '📦', 'my-products', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09b8\\u09c7\\u09ac\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(19, 16, 'ব্যবসার সুযোগ', 'business-opportunities', 'ব্যবসার সুযোগ পরিচালনা করুন।', '💡', 'business-opportunities', '{\"intro\":\"\\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09b8\\u09c1\\u09af\\u09cb\\u0997 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(20, 16, 'ব্যবসায়িক সহযোগিতা', 'business-partnerships', 'ব্যবসায়িক সহযোগিতা পরিচালনা করুন।', '🤝', 'business-partnerships', '{\"intro\":\"\\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df\\u09bf\\u0995 \\u09b8\\u09b9\\u09af\\u09cb\\u0997\\u09bf\\u09a4\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(21, NULL, 'বিনিয়োগ ব্যবস্থাপনা', 'investor-menu', NULL, '📈', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(22, 21, 'বিনিয়োগকারীর প্রোফাইল', 'investor-profile', 'বিনিয়োগকারীর প্রোফাইল পরিচালনা করুন।', '👤', 'investor-profile', '{\"intro\":\"\\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997\\u0995\\u09be\\u09b0\\u09c0\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(23, 21, 'বিনিয়োগের সুযোগ', 'investment-opportunities', 'বিনিয়োগের সুযোগ পরিচালনা করুন।', '📈', 'investment-opportunities', '{\"intro\":\"\\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997\\u09c7\\u09b0 \\u09b8\\u09c1\\u09af\\u09cb\\u0997 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(24, 21, 'প্রস্তাবসমূহ', 'investment-proposals', 'প্রস্তাবসমূহ পরিচালনা করুন।', '📑', 'investment-proposals', '{\"intro\":\"\\u09aa\\u09cd\\u09b0\\u09b8\\u09cd\\u09a4\\u09be\\u09ac\\u09b8\\u09ae\\u09c2\\u09b9 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(25, 21, 'পার্টনারশিপ', 'investment-partnerships', 'পার্টনারশিপ পরিচালনা করুন।', '🤝', 'investment-partnerships', '{\"intro\":\"\\u09aa\\u09be\\u09b0\\u09cd\\u099f\\u09a8\\u09be\\u09b0\\u09b6\\u09bf\\u09aa \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(26, NULL, 'শিক্ষা ব্যবস্থাপনা', 'learner-menu', NULL, '🎓', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(27, 26, 'শিক্ষার্থীর প্রোফাইল', 'learner-profile', 'শিক্ষার্থীর প্রোফাইল পরিচালনা করুন।', '👤', 'learner-profile', '{\"intro\":\"\\u09b6\\u09bf\\u0995\\u09cd\\u09b7\\u09be\\u09b0\\u09cd\\u09a5\\u09c0\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(28, 26, 'কোর্স খুঁজুন', 'available-courses', 'কোর্স খুঁজুন পরিচালনা করুন।', '📚', 'available-courses', '{\"intro\":\"\\u0995\\u09cb\\u09b0\\u09cd\\u09b8 \\u0996\\u09c1\\u0981\\u099c\\u09c1\\u09a8 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(29, 26, 'আমার শেখা', 'my-learning', 'আমার শেখা পরিচালনা করুন।', '🎓', 'my-learning', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u09b6\\u09c7\\u0996\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(30, 26, 'সার্টিফিকেট', 'certificates', 'সার্টিফিকেট পরিচালনা করুন।', '📜', 'certificates', '{\"intro\":\"\\u09b8\\u09be\\u09b0\\u09cd\\u099f\\u09bf\\u09ab\\u09bf\\u0995\\u09c7\\u099f \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(31, NULL, 'প্রশিক্ষণ ব্যবস্থাপনা', 'trainer-menu', NULL, '👨‍🏫', NULL, NULL, NULL, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(32, 31, 'প্রশিক্ষকের প্রোফাইল', 'trainer-profile', 'প্রশিক্ষকের প্রোফাইল পরিচালনা করুন।', '👤', 'trainer-profile', '{\"intro\":\"\\u09aa\\u09cd\\u09b0\\u09b6\\u09bf\\u0995\\u09cd\\u09b7\\u0995\\u09c7\\u09b0 \\u09aa\\u09cd\\u09b0\\u09cb\\u09ab\\u09be\\u0987\\u09b2 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(33, 31, 'আমার কোর্স', 'my-courses', 'আমার কোর্স পরিচালনা করুন।', '📚', 'my-courses', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8 \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 2, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(34, 31, 'নতুন কোর্স তৈরি', 'create-course', 'নতুন কোর্স তৈরি পরিচালনা করুন।', '➕', 'create-course', '{\"intro\":\"\\u09a8\\u09a4\\u09c1\\u09a8 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8 \\u09a4\\u09c8\\u09b0\\u09bf \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 3, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(35, 31, 'আমার শিক্ষার্থীরা', 'my-students', 'আমার শিক্ষার্থীরা পরিচালনা করুন।', '👥', 'my-students', '{\"intro\":\"\\u0986\\u09ae\\u09be\\u09b0 \\u09b6\\u09bf\\u0995\\u09cd\\u09b7\\u09be\\u09b0\\u09cd\\u09a5\\u09c0\\u09b0\\u09be \\u09b8\\u0982\\u0995\\u09cd\\u09b0\\u09be\\u09a8\\u09cd\\u09a4 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u09c0\\u09df \\u09a4\\u09a5\\u09cd\\u09af \\u0993 \\u0995\\u09be\\u09b0\\u09cd\\u09af\\u0995\\u09cd\\u09b0\\u09ae \\u098f\\u0996\\u09be\\u09a8\\u09c7 \\u09aa\\u09be\\u0993\\u09df\\u09be \\u09af\\u09be\\u09ac\\u09c7\\u0964\",\"cards\":[]}', '{\"variant\":\"default\",\"accent\":\"emerald\"}', 4, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `organization_type` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `verification_status` varchar(255) NOT NULL DEFAULT 'pending',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organizations`
--

INSERT INTO `organizations` (`id`, `name`, `slug`, `organization_type`, `logo`, `description`, `website`, `email`, `phone`, `address`, `location_id`, `verification_status`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'AAJ SothikPath IT', 'aaj-sothikpath-it-1', 'Private Company', 'role-profiles/employer/2auMUxibe3OSTl9JpaF0G69wooTUFq31FQoLaEzQ.jpg', 'fsda fsda f', NULL, 'mdasad.cse@gmail.com', '01710121044', 'fds sfds', NULL, 'pending', 1, '2026-12-06 06:22:23', '2026-12-06 06:22:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `organization_users`
--

CREATE TABLE `organization_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'owner',
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organization_users`
--

INSERT INTO `organization_users` (`id`, `organization_id`, `user_id`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'owner', 'active', '2026-12-06 06:22:23', '2026-12-06 06:27:21');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `item_type` varchar(20) NOT NULL DEFAULT 'product',
  `sku` varchar(80) DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `compare_at_price` decimal(12,2) DEFAULT NULL,
  `pricing_type` varchar(30) NOT NULL DEFAULT 'fixed',
  `unit_label` varchar(50) DEFAULT NULL,
  `track_inventory` tinyint(1) NOT NULL DEFAULT 0,
  `stock_quantity` decimal(12,3) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `image` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `category_id`, `name`, `slug`, `item_type`, `sku`, `short_description`, `description`, `price`, `compare_at_price`, `pricing_type`, `unit_label`, `track_inventory`, `stock_quantity`, `status`, `image`, `published_at`, `views`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 62, 'cloths ecommerce bd', 'cloths-ecommerce-bd', 'product', 'JMDJJ-1541350683', 'cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce', 'bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce \r\n\r\nbd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd cloths ecommerce bd', 199.00, 180.00, 'fixed', 'পিস', 1, 100.000, 'published', 'entrepreneur/products/OjZjU7TDG8vx511nrgla6kZtN1KNkQNSOBVaDiqK.png', '2026-12-10 06:33:42', 0, '2026-12-10 06:33:42', '2026-12-10 06:33:42', NULL),
(2, 1, 63, 'অর্গানিক মধু', 'organik-mdhu', 'product', NULL, 'অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু', 'অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক \r\nমধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানি\r\n\r\nক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক \r\n\r\nমধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু অর্গানিক মধু', 200.00, NULL, 'starting_from', 'পিস', 0, NULL, 'published', 'entrepreneur/products/kfHjfPSIt8lds9gI4UW9LwD9ndHCxmYlri5libl7.jpg', '2026-12-10 22:36:15', 0, '2026-12-10 22:36:15', '2026-12-10 22:36:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'Platform administrator', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(2, 'Job Seeker', 'job-seeker', 'Person looking for employment', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(3, 'Worker', 'worker', 'Person looking for local work', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(4, 'Employer', 'employer', 'Person or organization hiring people', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(5, 'Entrepreneur', 'entrepreneur', 'Business owner or entrepreneur', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(6, 'Investor', 'investor', 'Person interested in investing', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(7, 'Learner', 'learner', 'Person looking for training', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(8, 'Trainer', 'trainer', 'Individual trainer or training provider', 1, '2026-12-05 03:56:42', '2026-12-05 03:56:42'),
(9, 'Seeking Investment', 'seeking-investment', 'Person seeking investment for starting or expanding a business', 1, NULL, '2026-12-11 07:14:27');

-- --------------------------------------------------------

--
-- Table structure for table `role_dashboard_settings`
--

CREATE TABLE `role_dashboard_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `welcome_text` text DEFAULT NULL,
  `widgets` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`widgets`)),
  `design_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`design_settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_dashboard_settings`
--

INSERT INTO `role_dashboard_settings` (`id`, `role_id`, `title`, `subtitle`, `welcome_text`, `widgets`, `design_settings`, `created_at`, `updated_at`) VALUES
(1, 2, 'চাকরিপ্রার্থীর ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(2, 3, 'কর্মীর ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(3, 4, 'নিয়োগদাতার ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(4, 5, 'উদ্যোক্তার ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(5, 6, 'বিনিয়োগকারীর ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(6, 7, 'শিক্ষার্থীর ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(7, 8, 'প্রশিক্ষকের ড্যাশবোর্ড', 'আপনার কার্যক্রম পরিচালনা করুন।', 'Amibekar-এ আপনাকে স্বাগতম।', '[]', '{\"variant\":\"default\",\"columns\":3}', '2026-12-06 01:03:56', '2026-12-06 01:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `role_modules`
--

CREATE TABLE `role_modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_modules`
--

INSERT INTO `role_modules` (`id`, `role_id`, `module_id`, `can_view`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(2, 2, 2, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(3, 2, 3, 1, 2, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(4, 2, 4, 1, 3, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(5, 2, 5, 1, 4, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(6, 3, 6, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(7, 3, 7, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(8, 3, 8, 1, 2, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(9, 3, 9, 1, 3, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(10, 3, 10, 1, 4, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(11, 4, 11, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(12, 4, 12, 1, 1, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(13, 4, 13, 1, 2, '2026-12-06 01:03:55', '2026-12-06 01:03:55'),
(14, 4, 14, 1, 3, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(15, 4, 15, 1, 4, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(16, 5, 16, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(17, 5, 17, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(18, 5, 18, 1, 2, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(19, 5, 19, 1, 3, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(20, 5, 20, 1, 4, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(21, 6, 21, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(22, 6, 22, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(23, 6, 23, 1, 2, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(24, 6, 24, 1, 3, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(25, 6, 25, 1, 4, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(26, 7, 26, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(27, 7, 27, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(28, 7, 28, 1, 2, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(29, 7, 29, 1, 3, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(30, 7, 30, 1, 4, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(31, 8, 31, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(32, 8, 32, 1, 1, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(33, 8, 33, 1, 2, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(34, 8, 34, 1, 3, '2026-12-06 01:03:56', '2026-12-06 01:03:56'),
(35, 8, 35, 1, 4, '2026-12-06 01:03:56', '2026-12-06 01:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `role_profiles`
--

CREATE TABLE `role_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_profiles`
--

INSERT INTO `role_profiles` (`id`, `user_id`, `role_id`, `data`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '{\"work_category\":\"fsd\",\"skills\":\"fs\",\"experience\":\"3f sd\",\"work_location\":\"fsd\",\"expected_payment\":\"600\",\"profession\":\"job\",\"experience_years\":\"3\",\"work_description\":\"valo kaj pari\",\"work_type\":\"Daily\",\"service_area\":\"dulla\",\"availability\":\"Available Now\",\"work_photo\":\"role-profiles\\/worker\\/XmsQjgL8BwCnEM74sFMQk2q2dVi04FMKycaJy0nu.jpg\"}', '2026-12-05 08:02:47', '2026-12-08 07:46:53'),
(2, 1, 8, '{\"expertise\":\"web dev\",\"qualification\":\"bsc\",\"experience_years\":\"4\",\"training_topics\":\"php, laravel\",\"training_mode\":\"Both\",\"training_location\":\"muktagacha\",\"hourly_fee\":\"200\",\"trainer_bio\":\"onek valo kore porabo\",\"portfolio_url\":\"http:\\/\\/localhost\\/phpmyadmin\\/\",\"trainer_photo\":\"role-profiles\\/trainer\\/Ha5O9jAYOl58knkanYY6zyFcT6gfrDJnAWAHQLKY.png\",\"certificate_file\":\"role-profiles\\/trainer\\/W4gkjmFco96TznghoJK8sFhEAzQGHHv9Q3wqpW0i.jpg\"}', '2026-12-05 23:45:44', '2026-12-05 23:45:44'),
(3, 1, 4, '{\"company_name\":\"AAJ SothikPath IT\",\"company_type\":\"Private Company\",\"industry\":\"it\",\"website\":null,\"company_email\":\"mdasad.cse@gmail.com\",\"company_phone\":\"01710121044\",\"company_address\":\"fds sfds\",\"district\":\"sd\",\"employee_count\":\"1-5\",\"contact_person\":\"Aktaruzzaman Asad\",\"designation\":\"fsd\",\"company_description\":\"fsda fsda f\",\"company_logo\":\"role-profiles\\/employer\\/2auMUxibe3OSTl9JpaF0G69wooTUFq31FQoLaEzQ.jpg\",\"trade_license\":\"role-profiles\\/employer\\/SyRmsQGAKGBfMK8RvgyCw9GiohBCL2Lh2Aoj0I6j.jpg\"}', '2026-12-06 03:23:58', '2026-12-06 03:23:58'),
(4, 1, 2, '{\"professional_title\":\"Computer Operator\",\"career_objective\":\"i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator.\",\"education_level\":\"Below SSC\",\"field_of_study\":\"general\",\"institution\":\"dulla\",\"passing_year\":\"2014\",\"experience_level\":\"Entry Level\",\"experience_details\":\"i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator.\",\"skills\":\"i am Computer Operator. i am Computer\",\"preferred_job_type\":\"Full Time\",\"preferred_location\":\"NIJ JILA\",\"expected_salary\":\"20000\",\"portfolio_url\":null,\"linkedin_url\":null,\"cv_file\":\"role-profiles\\/job-seeker\\/GkTQbPxBMMK02lSS8jFTgKxykqurFERBT4EFKQ8L.pdf\",\"cv_phone\":null,\"cv_address\":\"fjgjj gjgj\",\"date_of_birth\":\"2005-02-08\",\"nationality\":\"bd\",\"career_summary\":\"Career Summary\",\"personal_statement\":\"Personal Statement\",\"cv_visibility\":\"private\",\"education\":{\"0\":{\"degree\":\"Below SSC\",\"subject\":\"general\",\"institution\":null,\"result\":\"3.2\",\"passing_year\":\"2016\",\"start_year\":\"2014\"},\"2\":{\"degree\":\"hsc\",\"subject\":\"sceince\",\"institution\":\"dulla\",\"result\":null,\"passing_year\":\"2035\",\"start_year\":\"2047\"}},\"experiences\":[{\"company\":\"bbhk\",\"designation\":\"stft eng\",\"employment_type\":\"Full-time\",\"start_date\":\"2026-12-16\",\"end_date\":\"2026-12-16\",\"currently_working\":\"1\",\"description\":\"i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator. i am Computer Operator.\"}],\"certifications\":[{\"name\":\"ssc\",\"organization\":\"high schll\",\"issue_date\":\"2026-12-23\",\"credential_id\":\"58878\"}],\"special_qualifications\":[{\"title\":\"Special Qualification\",\"description\":\"gjk kgjkk\"}],\"trainings\":[{\"name\":\"\\u09a8\\u09a4\\u09c1\\u09a8 Training\",\"organization\":\"\\u09aa\\u09cd\\u09b0\\u09b6\\u09bf\\u0995\\u09cd\\u09b7\\u09a3 \\u09aa\\u09cd\\u09b0\\u09a4\\u09bf\\u09b7\\u09cd\\u09a0\\u09be\\u09a8\",\"duration\":\"88\",\"year\":\"2014\"}],\"cv_status\":\"draft\"}', '2026-12-07 04:53:39', '2026-12-07 22:51:45'),
(5, 1, 7, '{\"current_education\":\"Below SSC\",\"learning_interests\":\"training all\",\"learning_goal\":\"job\",\"current_skill_level\":\"Beginner\",\"preferred_learning_mode\":\"Offline\",\"available_time\":\"2-4 hours\",\"preferred_language\":\"Bangla\"}', '2026-12-09 22:09:22', '2026-12-09 22:09:22'),
(6, 1, 5, '{\"business_name\":\"online \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\",\"business_category\":\"E-commerce\",\"business_type\":\"Product Based\",\"established_year\":\"2000\",\"business_location\":\"cecuya bazar\",\"products_services\":\"\\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\r\\n\\r\\n\\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\",\"business_description\":\"\\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\r\\n\\r\\n\\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3 \\u09aa\\u09a3\\u09cd\\u09af \\u0993 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09b0 \\u09ac\\u09bf\\u09ac\\u09b0\\u09a3\",\"business_website\":\"https:\\/\\/www.google.com\\/search?\",\"facebook_page\":null,\"business_stage\":\"Starting\",\"team_size\":\"5\",\"funding_need\":\"400000\",\"business_logo\":\"role-profiles\\/entrepreneur\\/9wHSEPvxOKcRjjb0h7JaKYzWRlW20qk1iDX1voWC.jpg\"}', '2026-12-10 04:26:38', '2026-12-10 04:26:38'),
(7, 2, 2, '{\"professional_title\":\"Web Designer\",\"career_objective\":\"Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer\",\"education_level\":\"Diploma\",\"field_of_study\":\"IT\",\"institution\":\"MIST\",\"passing_year\":\"2014\",\"experience_level\":\"1-3 Years\",\"experience_details\":\"Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer\",\"skills\":\"Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer\",\"preferred_job_type\":\"Full Time\",\"preferred_location\":\"Mymensingh\",\"expected_salary\":\"40000\",\"portfolio_url\":\"http:\\/\\/localhost\\/amibekar\\/\",\"linkedin_url\":\"http:\\/\\/localhost\\/amibekar\\/\",\"cv_file\":\"role-profiles\\/job-seeker\\/KJOC6Hf1RCgLsVghL9i5SUBChrepLUxQUFWw5ftQ.pdf\"}', '2026-12-10 22:52:16', '2026-12-10 22:52:16'),
(8, 2, 5, '{\"business_name\":\"\\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf\",\"business_category\":\"Manufacturing\",\"business_type\":\"Product Based\",\"established_year\":\"2024\",\"business_location\":\"gram\",\"products_services\":\"\\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf\",\"business_description\":\"\\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\r\\n\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0\\r\\n \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf \\u0998\\u09b0\\u09c7 \\u09b0\\u09c7\\u09a1\\u09bf\\u09ae\\u09c7\\u099f \\u099c\\u09be\\u09ae\\u09be \\u0995\\u09be\\u09aa\\u09b0 \\u09a4\\u09c8\\u09b0\\u09bf\",\"business_website\":null,\"facebook_page\":\"http:\\/\\/localhost\\/amibekar\\/dashboard\\/roles\",\"business_stage\":\"Planning\",\"team_size\":\"2\",\"funding_need\":\"50000\",\"business_logo\":\"role-profiles\\/entrepreneur\\/M4b32Bra2eGuNHQBKinSh3ECyDqbgMERFKg4FWo6.jpg\"}', '2026-12-10 23:48:48', '2026-12-10 23:48:48'),
(9, 1, 6, '{\"investor_type\":\"Individual Investor\",\"investment_sectors\":\"\\u09ab\\u09be\\u09b0\\u09cd\\u09ae, \\u0995\\u09c3\\u09b7\\u09bf, \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8 \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\",\"minimum_budget\":\"400000\",\"maximum_budget\":\"500000\",\"investment_model\":\"Business Partnership\",\"preferred_location\":\"Mymensingh, Dhaka\",\"investment_horizon\":\"Medium Term\",\"investment_experience\":\"\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df\",\"investment_description\":\"\\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\r\\n\\r\\n \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\r\\n \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\r\\n \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\r\\n\\r\\n \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\\u0986\\u0997\\u09c7 \\u0995\\u09cb\\u09a8\\u09cb \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09ac\\u09be \\u09ac\\u09cd\\u09af\\u09ac\\u09b8\\u09be\\u09df \\u0985\\u0982\\u09b6\\u09c0\\u09a6\\u09be\\u09b0\\u09bf\\u09a4\\u09cd\\u09ac\\u09c7\\u09b0 \\u0985\\u09ad\\u09bf\\u099c\\u09cd\\u099e\\u09a4\\u09be \\u09a5\\u09be\\u0995\\u09b2\\u09c7 \\u09b2\\u09bf\\u0996\\u09c1\\u09a8\",\"profile_photo\":\"role-profiles\\/investor\\/nP2GkeOM8Tf9n3Jp6926SXgPgMyoECYPJqbLXTNi.png\"}', '2026-12-11 06:16:24', '2026-12-11 06:16:24'),
(10, 2, 9, '{\"business_stage\":\"startup\",\"investment_sectors\":\"\\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964\",\"investment_model\":\"profit_share\",\"preferred_location\":\"Mymensingh\",\"business_experience\":\"\\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964\",\"funding_purpose\":\"\\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964\",\"profile_description\":\"\\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964 \\u0985\\u09a8\\u09b2\\u09be\\u0987\\u09a8  \\u0996\\u09be\\u09a4\\u09c7 \\u09ac\\u09bf\\u09a8\\u09bf\\u09df\\u09cb\\u0997 \\u09aa\\u09cd\\u09b0\\u09df\\u09cb\\u099c\\u09a8\\u0964\",\"profile_photo\":\"role-profiles\\/seeking-investment\\/dssG3WYeUhGpiQEC52MuO24Tv8o5BWPDU5cA41Eg.jpg\"}', '2026-12-12 23:50:13', '2026-12-12 23:50:13');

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
('niX4BkvhwasrquSlsqJvpU9OjkxJWEauRhFNfIvS', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiVHBGbTAzSEZSWHdkU3l5Y2RPNHJrSmJENmdVdXpZSVdEYUxzZGVNayI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI1OiJodHRwOi8vbG9jYWxob3N0L2FtaWJla2FyIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI4ZDdjNjY5OTVhOGRiYzhmOWIwYTIxYWRkYTg5YThlM2ZhOGMxNjEwN2NlYTBlZjQ1MTg5ZGI4OWRlMzA0MjhiIjtzOjE0OiJhY3RpdmVfcm9sZV9pZCI7aTo5O30=', 1797164586),
('RQUYvxl4O1PCulluNVeopTy34N7zf0zyPb1vRdwQ', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiOFc5ZmdyYndRRnN2Rk5IZTFjNk53YlhCMHlLVXpZSDZsdmpvbzFOWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9sb2NhbGhvc3QvYW1pYmVrYXIiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjVhMmMwNzE3N2UyNDgyNzM0Y2FiMTRkMGE5M2ZmNzM2NjE1MmI0ZThmNzM1NzEzMDM0NDExNjhmODMzMzM5YmUiO3M6MTQ6ImFjdGl2ZV9yb2xlX2lkIjtpOjU7fQ==', 1797164611);

-- --------------------------------------------------------

--
-- Table structure for table `trainer_payment_methods`
--

CREATE TABLE `trainer_payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `method` varchar(20) NOT NULL,
  `account_number` varchar(30) NOT NULL,
  `account_type` varchar(20) NOT NULL DEFAULT 'personal',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trainer_payment_methods`
--

INSERT INTO `trainer_payment_methods` (`id`, `user_id`, `method`, `account_number`, `account_type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'bkash', '01424457869', 'personal', 1, '2026-12-10 03:06:56', '2026-12-10 03:06:56'),
(2, 1, 'nagad', '01424457800', 'personal', 1, '2026-12-10 03:06:56', '2026-12-10 03:06:56'),
(3, 1, 'rocket', '01424457811', 'personal', 1, '2026-12-10 03:06:56', '2026-12-10 03:06:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Aktaruzzaman', 'mdasad.cse@gmail.com', '+8801710121044', NULL, NULL, '$2y$12$JGaW7xsUkJh66tfdafDZf.vTYGNwcu47lHmbYu8s5tKF50CK53Iqm', NULL, '2026-12-05 04:32:49', '2026-12-05 04:32:49', NULL),
(2, 'Asad Zaman', 'asadcse.zaman@gmail.com', '0124000000', NULL, NULL, '$2y$12$xewyRR57W0qhJ2Su0iA02.tyhPjBuVSlCNm1U8AAVuBEDRcimyOaK', NULL, '2026-12-10 22:50:03', '2026-12-10 22:50:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `headline` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `education` varchar(255) DEFAULT NULL,
  `experience_level` varchar(255) DEFAULT NULL,
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `photo`, `headline`, `bio`, `date_of_birth`, `gender`, `address`, `location_id`, `education`, `experience_level`, `skills`, `website`, `created_at`, `updated_at`) VALUES
(1, 1, 'profiles/3cYqhQBHKs8UDZbEcF2aUSVhNPlSwpkQBjD6cWm2.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[\"business\",\"sales\",\"marketing\",\"market analysis\",\"travel\"]', NULL, '2026-12-05 04:32:49', '2026-12-05 06:56:40'),
(2, 2, 'profiles/KYNLxxAT8jyyGXj9QJ7sjBfgVbwSQM7rKLkULzDw.png', 'Web Designer', 'Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer Web Designer', NULL, 'male', 'Web Designer Web Designer Web Designer Web Designer', 60, 'Computer eng', '1_3_years', '[\"php\",\"database\",\"css\",\"english\",\"vedio editor\"]', 'http://localhost/amibekar/', '2026-12-10 22:50:03', '2026-12-10 22:55:36');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `activated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`, `status`, `activated_at`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'active', '2026-12-10 05:05:14', '2026-12-05 04:32:49', '2026-12-10 05:05:14'),
(2, 1, 2, 'active', '2026-12-07 04:53:39', '2026-12-05 06:45:48', '2026-12-07 04:53:39'),
(3, 1, 3, 'active', '2026-12-08 07:46:53', '2026-12-05 08:02:47', '2026-12-08 07:46:53'),
(4, 1, 8, 'active', '2026-12-05 23:45:44', '2026-12-05 23:45:44', '2026-12-05 23:45:44'),
(5, 1, 4, 'active', '2026-12-06 06:27:21', '2026-12-06 03:23:58', '2026-12-06 06:27:21'),
(6, 1, 7, 'active', '2026-12-09 22:09:22', '2026-12-09 22:09:22', '2026-12-09 22:09:22'),
(7, 2, 2, 'active', '2026-12-10 22:52:16', '2026-12-10 22:50:03', '2026-12-10 22:52:16'),
(8, 2, 5, 'active', '2026-12-10 23:48:48', '2026-12-10 23:48:48', '2026-12-10 23:48:48'),
(9, 1, 6, 'active', '2026-12-11 06:16:24', '2026-12-11 06:16:24', '2026-12-11 06:16:24'),
(10, 2, 9, 'active', '2026-12-12 23:50:13', '2026-12-12 23:50:13', '2026-12-12 23:50:13');

-- --------------------------------------------------------

--
-- Table structure for table `work_applications`
--

CREATE TABLE `work_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_posts`
--

CREATE TABLE `work_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `posted_by` bigint(20) UNSIGNED NOT NULL,
  `organization_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `work_type` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) NOT NULL DEFAULT 'negotiable',
  `payment_amount` decimal(12,2) DEFAULT NULL,
  `workers_needed` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `work_date` date DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_posts`
--

INSERT INTO `work_posts` (`id`, `posted_by`, `organization_id`, `category_id`, `location_id`, `title`, `slug`, `description`, `work_type`, `payment_type`, `payment_amount`, `workers_needed`, `work_date`, `application_deadline`, `contact_phone`, `status`, `views`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, NULL, 33, 'বাড়ির জন্য রাজমিস্ত্রি প্রয়োজন', 'barir-jnz-rajmistri-pryojn-p1u54b', 'বাড়ির জন্য রাজমিস্ত্রি প্রয়োজনবাড়ির জন্য রাজমিস্ত্রি প্রয়োজনবাড়ির জন্য রাজমিস্ত্রি প্রয়োজনবাড়ির জন্য রাজমিস্ত্রি প্রয়োজন', 'daily', 'daily', 600.00, 2, '2026-12-07', '2026-12-09', '+8801710121044', 'published', 0, '2026-12-08 07:48:35', '2026-12-08 07:48:35', NULL),
(2, 1, NULL, NULL, 4, 'বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার', 'barir-jnz-ilektrisiyan-drkar-uutjou', 'বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার বাড়ির জন্য ইলেক্ট্রিসিয়ান দরকার', 'daily', 'daily', 700.00, 2, '2026-12-09', '2026-12-09', '+8801710121044', 'published', 1, '2026-12-08 07:49:53', '2026-12-08 07:50:45', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `business_applications`
--
ALTER TABLE `business_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_application_unique` (`business_post_id`,`user_id`),
  ADD KEY `business_applications_user_id_status_index` (`user_id`,`status`),
  ADD KEY `business_applications_business_post_id_status_index` (`business_post_id`,`status`);

--
-- Indexes for table `business_posts`
--
ALTER TABLE `business_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_posts_slug_unique` (`slug`),
  ADD KEY `business_posts_post_type_status_index` (`post_type`,`status`),
  ADD KEY `business_posts_category_id_status_index` (`category_id`,`status`),
  ADD KEY `business_posts_user_id_post_type_status_index` (`user_id`,`post_type`,`status`),
  ADD KEY `business_posts_status_published_at_index` (`status`,`published_at`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_type_index` (`parent_id`,`type`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_slug_unique` (`slug`),
  ADD KEY `courses_trainer_id_status_index` (`trainer_id`,`status`),
  ADD KEY `courses_category_id_status_index` (`category_id`,`status`);

--
-- Indexes for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_enrollments_course_id_user_id_unique` (`course_id`,`user_id`),
  ADD KEY `course_enrollments_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `course_lessons`
--
ALTER TABLE `course_lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_lessons_section_id_sort_order_index` (`section_id`,`sort_order`);

--
-- Indexes for table `course_lesson_progress`
--
ALTER TABLE `course_lesson_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_lesson_progress_lesson_id_user_id_unique` (`lesson_id`,`user_id`),
  ADD KEY `course_lesson_progress_user_id_foreign` (`user_id`);

--
-- Indexes for table `course_payments`
--
ALTER TABLE `course_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_payments_transaction_id_unique` (`transaction_id`),
  ADD KEY `course_payments_verified_by_foreign` (`verified_by`),
  ADD KEY `course_payments_user_id_status_index` (`user_id`,`status`),
  ADD KEY `course_payments_course_id_status_index` (`course_id`,`status`),
  ADD KEY `course_payments_enrollment_id_status_index` (`enrollment_id`,`status`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_sections_course_id_sort_order_index` (`course_id`,`sort_order`);

--
-- Indexes for table `employer_saved_candidates`
--
ALTER TABLE `employer_saved_candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `investment_offers`
--
ALTER TABLE `investment_offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `investment_offers_slug_unique` (`slug`),
  ADD KEY `investment_offers_user_id_status_index` (`user_id`,`status`),
  ADD KEY `investment_offers_category_id_status_index` (`category_id`,`status`),
  ADD KEY `investment_offers_status_published_at_index` (`status`,`published_at`);

--
-- Indexes for table `investment_proposals`
--
ALTER TABLE `investment_proposals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_investor_request_proposal` (`investment_request_id`,`sender_user_id`,`proposal_type`),
  ADD KEY `investment_proposals_sender_user_id_status_index` (`sender_user_id`,`status`),
  ADD KEY `investment_proposals_receiver_user_id_status_index` (`receiver_user_id`,`status`),
  ADD KEY `investment_proposals_investment_offer_id_status_index` (`investment_offer_id`,`status`),
  ADD KEY `investment_proposals_investment_request_id_status_index` (`investment_request_id`,`status`);

--
-- Indexes for table `investment_requests`
--
ALTER TABLE `investment_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `investment_requests_slug_unique` (`slug`),
  ADD KEY `investment_requests_user_id_status_index` (`user_id`,`status`),
  ADD KEY `investment_requests_category_id_status_index` (`category_id`,`status`),
  ADD KEY `investment_requests_status_published_at_index` (`status`,`published_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jobs_slug_unique` (`slug`),
  ADD KEY `jobs_posted_by_foreign` (`posted_by`),
  ADD KEY `jobs_location_id_foreign` (`location_id`),
  ADD KEY `jobs_approved_by_foreign` (`approved_by`),
  ADD KEY `jobs_organization_id_status_index` (`organization_id`,`status`),
  ADD KEY `jobs_category_id_location_id_index` (`category_id`,`location_id`),
  ADD KEY `jobs_application_deadline_index` (`application_deadline`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_applications_job_id_user_id_unique` (`job_id`,`user_id`),
  ADD KEY `job_applications_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `job_application_notes`
--
ALTER TABLE `job_application_notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_status_histories`
--
ALTER TABLE `job_application_status_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_interviews`
--
ALTER TABLE `job_interviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `locations_parent_id_type_index` (`parent_id`,`type`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `modules_slug_unique` (`slug`),
  ADD KEY `modules_parent_id_is_active_index` (`parent_id`,`is_active`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `organizations_slug_unique` (`slug`),
  ADD KEY `organizations_location_id_foreign` (`location_id`),
  ADD KEY `organizations_verification_status_is_active_index` (`verification_status`,`is_active`);

--
-- Indexes for table `organization_users`
--
ALTER TABLE `organization_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `organization_users_organization_id_user_id_unique` (`organization_id`,`user_id`),
  ADD KEY `organization_users_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_user_id_item_type_status_index` (`user_id`,`item_type`,`status`),
  ADD KEY `products_category_id_status_index` (`category_id`,`status`),
  ADD KEY `products_status_published_at_index` (`status`,`published_at`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `role_dashboard_settings`
--
ALTER TABLE `role_dashboard_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_dashboard_settings_role_id_unique` (`role_id`);

--
-- Indexes for table `role_modules`
--
ALTER TABLE `role_modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_modules_role_id_module_id_unique` (`role_id`,`module_id`),
  ADD KEY `role_modules_module_id_foreign` (`module_id`);

--
-- Indexes for table `role_profiles`
--
ALTER TABLE `role_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_profiles_user_id_role_id_unique` (`user_id`,`role_id`),
  ADD KEY `role_profiles_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `trainer_payment_methods`
--
ALTER TABLE `trainer_payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trainer_payment_method_unique` (`user_id`,`method`),
  ADD KEY `trainer_payment_methods_method_is_active_index` (`method`,`is_active`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_profiles_user_id_unique` (`user_id`),
  ADD KEY `user_profiles_location_id_foreign` (`location_id`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_roles_user_id_role_id_unique` (`user_id`,`role_id`),
  ADD KEY `user_roles_role_id_foreign` (`role_id`);

--
-- Indexes for table `work_applications`
--
ALTER TABLE `work_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `work_applications_work_post_id_user_id_unique` (`work_post_id`,`user_id`),
  ADD KEY `work_applications_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `work_posts`
--
ALTER TABLE `work_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `work_posts_slug_unique` (`slug`),
  ADD KEY `work_posts_posted_by_foreign` (`posted_by`),
  ADD KEY `work_posts_organization_id_foreign` (`organization_id`),
  ADD KEY `work_posts_location_id_foreign` (`location_id`),
  ADD KEY `work_posts_status_work_date_index` (`status`,`work_date`),
  ADD KEY `work_posts_category_id_location_id_index` (`category_id`,`location_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `business_applications`
--
ALTER TABLE `business_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `business_posts`
--
ALTER TABLE `business_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_lessons`
--
ALTER TABLE `course_lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_lesson_progress`
--
ALTER TABLE `course_lesson_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_payments`
--
ALTER TABLE `course_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employer_saved_candidates`
--
ALTER TABLE `employer_saved_candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investment_offers`
--
ALTER TABLE `investment_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `investment_proposals`
--
ALTER TABLE `investment_proposals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `investment_requests`
--
ALTER TABLE `investment_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_application_notes`
--
ALTER TABLE `job_application_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_application_status_histories`
--
ALTER TABLE `job_application_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_interviews`
--
ALTER TABLE `job_interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `organization_users`
--
ALTER TABLE `organization_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `role_dashboard_settings`
--
ALTER TABLE `role_dashboard_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `role_modules`
--
ALTER TABLE `role_modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `role_profiles`
--
ALTER TABLE `role_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `trainer_payment_methods`
--
ALTER TABLE `trainer_payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `work_applications`
--
ALTER TABLE `work_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_posts`
--
ALTER TABLE `work_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `business_applications`
--
ALTER TABLE `business_applications`
  ADD CONSTRAINT `business_applications_business_post_id_foreign` FOREIGN KEY (`business_post_id`) REFERENCES `business_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `business_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `business_posts`
--
ALTER TABLE `business_posts`
  ADD CONSTRAINT `business_posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `business_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_trainer_id_foreign` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD CONSTRAINT `course_enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_lessons`
--
ALTER TABLE `course_lessons`
  ADD CONSTRAINT `course_lessons_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_lesson_progress`
--
ALTER TABLE `course_lesson_progress`
  ADD CONSTRAINT `course_lesson_progress_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_lesson_progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_payments`
--
ALTER TABLE `course_payments`
  ADD CONSTRAINT `course_payments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_payments_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `course_enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investment_offers`
--
ALTER TABLE `investment_offers`
  ADD CONSTRAINT `investment_offers_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `investment_offers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investment_proposals`
--
ALTER TABLE `investment_proposals`
  ADD CONSTRAINT `investment_proposals_investment_offer_id_foreign` FOREIGN KEY (`investment_offer_id`) REFERENCES `investment_offers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investment_proposals_investment_request_id_foreign` FOREIGN KEY (`investment_request_id`) REFERENCES `investment_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investment_proposals_receiver_user_id_foreign` FOREIGN KEY (`receiver_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investment_proposals_sender_user_id_foreign` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investment_requests`
--
ALTER TABLE `investment_requests`
  ADD CONSTRAINT `investment_requests_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `investment_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jobs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jobs_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jobs_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jobs_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_job_id_foreign` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `locations`
--
ALTER TABLE `locations`
  ADD CONSTRAINT `locations_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `modules` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `organizations`
--
ALTER TABLE `organizations`
  ADD CONSTRAINT `organizations_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `organization_users`
--
ALTER TABLE `organization_users`
  ADD CONSTRAINT `organization_users_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `organization_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_dashboard_settings`
--
ALTER TABLE `role_dashboard_settings`
  ADD CONSTRAINT `role_dashboard_settings_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_modules`
--
ALTER TABLE `role_modules`
  ADD CONSTRAINT `role_modules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_modules_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_profiles`
--
ALTER TABLE `role_profiles`
  ADD CONSTRAINT `role_profiles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trainer_payment_methods`
--
ALTER TABLE `trainer_payment_methods`
  ADD CONSTRAINT `trainer_payment_methods_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_applications`
--
ALTER TABLE `work_applications`
  ADD CONSTRAINT `work_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_applications_work_post_id_foreign` FOREIGN KEY (`work_post_id`) REFERENCES `work_posts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_posts`
--
ALTER TABLE `work_posts`
  ADD CONSTRAINT `work_posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_posts_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_posts_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_posts_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
