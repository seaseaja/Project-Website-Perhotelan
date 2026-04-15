-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2025 at 11:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `ballrooms`
--

CREATE TABLE `ballrooms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `size_sqm` int(11) DEFAULT NULL,
  `max_guests` int(11) DEFAULT NULL,
  `amenities` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ballrooms`
--

INSERT INTO `ballrooms` (`id`, `name`, `description`, `price_per_night`, `size_sqm`, `max_guests`, `amenities`, `image`) VALUES
(1, 'Ballroom Produk Launch', 'Ballroom modern untuk acara peluncuran produk', 199.00, 500, 300, '[{\"AC\": true}, {\"WiFi\": true}, {\"Projector\": true}]', 'ballroom produk launch.jpeg'),
(2, 'Ballroom Formal', 'Ballroom elegan untuk acara formal', 182.00, 800, 500, '[{\"AC\": true}, {\"Mini Bar\": true}, {\"Sound System\": true}]', 'ballroom formal.jpeg'),
(3, 'Ballroom Event Discuss', 'Ballroom interaktif untuk diskusi dan seminar', 78.00, 300, 200, '[{\"AC\": true}, {\"Whiteboard\": true}, {\"Coffee Break Area\": true}]', 'Ballroom event discuss.jpeg'),
(4, 'Ballroom Dancing', 'Ballroom luas untuk pesta dansa', 450.00, 600, 400, '[{\"AC\": true}, {\"Dance Floor\": true}, {\"Lighting Setup\": true}]', 'Ballroom dancing.jpeg'),
(5, 'Ballroom Concert', 'Ballroom besar untuk konser musik', 578.00, 1000, 800, '[{\"AC\": true}, {\"Stage\": true}, {\"Professional Sound System\": true}]', 'ballroom konser.jpeg'),
(6, 'Ballroom Birthday', 'Ballroom ramah anak untuk ulang tahun', 640.00, 400, 150, '[{\"AC\": true}, {\"Child-Friendly Decor\": true}, {\"Cake Station\": true}]', 'ballroom birthday.jpeg'),
(7, 'Ballroom Wedding', 'Ballroom mewah untuk pernikahan', 340.00, 700, 600, '[{\"AC\": true}, {\"Wedding Backdrop\": true}, {\"Floral Decor\": true}]', 'ballroom wedding.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `ballroom_id` int(11) DEFAULT NULL,
  `dining_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in`, `check_out`, `total_price`, `special_requests`, `booking_date`, `ballroom_id`, `dining_id`, `payment_method`) VALUES
(1, 1, 1, '2025-06-03', '2025-06-30', 5572.00, '', '2025-06-03 14:20:49', NULL, NULL, NULL),
(2, 1, 1, '2025-06-03', '2025-06-30', 5572.00, '', '2025-06-03 14:23:50', NULL, NULL, NULL),
(3, 1, 1, '2025-06-03', '2025-06-30', 5572.00, '', '2025-06-03 14:24:25', NULL, NULL, NULL),
(4, 1, 1, '2025-06-03', '2025-06-24', 4378.00, '', '2025-06-03 14:25:19', NULL, NULL, NULL),
(5, 1, 2, '2025-06-04', '2025-06-14', 3289.00, '', '2025-06-03 14:27:30', NULL, NULL, NULL),
(6, 1, 3, '2025-06-04', '2025-06-07', 2396.00, '', '2025-06-04 05:22:51', NULL, NULL, NULL),
(7, 1, NULL, '2025-06-05', '2025-06-07', 2280.00, NULL, '2025-06-04 05:53:20', 2, NULL, 'Visa'),
(8, 1, NULL, '2025-06-05', '2025-06-07', 2634.00, NULL, '2025-06-04 06:00:38', 5, NULL, 'PayPal'),
(9, 1, NULL, '2025-06-05', '2025-06-14', 8900.00, NULL, '2025-06-04 06:08:09', 1, NULL, 'Bank Transfer'),
(10, 1, NULL, NULL, NULL, 700.00, NULL, '2025-06-04 17:00:00', NULL, 1, 'Bank Transfer');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dining_options`
--

CREATE TABLE `dining_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dining_options`
--

INSERT INTO `dining_options` (`id`, `nama`, `kategori`, `harga`, `deskripsi`, `gambar`, `created_at`) VALUES
(1, 'Fine Dining Experience', 'fine_dining', 350.00, 'Pengalaman makan malam premium di restoran bintang lima.', 'Fine Dinning.jpeg', '2025-05-27 14:09:50'),
(2, 'Casual Lunch', 'casual_dining', 20.00, 'Makan siang santai dengan suasana nyaman.', 'Casual Lunch.jpeg', '2025-05-27 14:09:50'),
(3, 'Banquet Hall', 'banquet', 1500.00, 'Paket banquet untuk acara', 'Banquet Hall.jpeg', '2025-05-27 14:09:50'),
(4, 'Romantic Dinner for Two', 'romantic_dinner', 280.00, 'Dinner romantis dengan dekorasi bunga dan lilin.', 'Romantic Dinner.jpeg ', '2025-05-27 14:09:50'),
(5, 'Candlelight Dinner', 'candlelight_dinner', 250.00, 'Paket makan malam redup dengan musik violin live.', 'Candle light.jpeg', '2025-05-27 14:09:50'),
(6, 'Nature Picnic Dinner', 'nature_dinner', 120.00, 'Nikmati makan malam di tengah alam bebas.', 'Nature Dinning.jpeg', '2025-05-27 14:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_hotel`
--

CREATE TABLE `fasilitas_hotel` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `jenis` enum('internal','external') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas_hotel`
--

INSERT INTO `fasilitas_hotel` (`id`, `nama`, `gambar`, `jenis`, `created_at`) VALUES
(1, 'Water Heater', 'Water Heater.jpeg', 'internal', '2025-05-27 14:45:43'),
(2, 'Free WiFi', 'Free Wifi.jpeg', 'internal', '2025-05-27 14:45:43'),
(3, 'Wardrobe', 'Wardrobe.jpeg', 'internal', '2025-05-27 14:45:43'),
(4, 'Ketel Kopi', 'Ketel Coffe.jpeg', 'internal', '2025-05-27 14:45:43'),
(5, 'Receptionist 24 Jam', 'Recepcionist.jpeg', 'internal', '2025-05-27 14:45:43'),
(6, 'Room Service', 'Room Service.jpeg', 'internal', '2025-05-27 14:45:43'),
(7, 'Polyester Bean Bag pada Balkon', 'Bean bag.jpeg', 'internal', '2025-05-27 14:45:43'),
(8, 'CCTV', 'CCTV.jpeg', 'internal', '2025-05-27 14:45:43'),
(9, 'Kartu Akses', 'Kartu akses.jpeg', 'internal', '2025-05-27 14:45:43'),
(10, 'Smart Room Control', 'Smart room control.jpeg', 'internal', '2025-05-27 14:45:43'),
(11, 'Laundry', 'laundry.jpeg', 'internal', '2025-05-27 14:45:43'),
(12, 'Akses Penyandang Disabilitas', 'akses disabilitas.jpeg', 'internal', '2025-05-27 14:45:43'),
(13, 'Fitness GYMM ROOM', 'Fitness GYM.jpeg', 'external', '2025-05-27 14:45:43'),
(14, 'Mini Bar', 'MiniBar.jpeg', 'external', '2025-05-27 14:46:09'),
(15, 'Cafe', 'Cafe.jpeg', 'external', '2025-05-27 14:46:09'),
(16, 'Restaurant', 'Restaurant.jpeg', 'external', '2025-05-27 14:46:09'),
(17, 'Kolam Renang', 'Kolam Renang.jpeg', 'external', '2025-05-27 14:46:09'),
(18, 'Lapangan Tenis', 'Lapangan Tennis.jpeg', 'external', '2025-05-27 14:46:09'),
(19, 'Pilates Room', 'Pilates.jpeg', 'external', '2025-05-27 14:46:09'),
(20, 'Lapangan Basket', 'Lapangan Basket.jpeg', 'external', '2025-05-27 14:46:09'),
(21, 'Lapangan Futsal', 'Lapangan Futsal.jpeg', 'external', '2025-05-27 14:46:09'),
(22, 'Golf Course', 'Lapangan Golf.jpeg', 'external', '2025-05-27 14:46:09'),
(23, 'Riding Arena / Lapangan Kuda', 'Lapangan Kuda.jpeg', 'external', '2025-05-27 14:46:09'),
(24, 'Spa & Pemandian Air Panas', 'Pemandian air Panas.jpeg', 'external', '2025-05-27 14:46:09'),
(27, 'Kids Club + Play Area', 'Kids area play.jpeg', 'external', '2025-05-27 14:46:09'),
(28, 'Hewan Peliharaan Bebas Bermain', 'hewan main.jpeg', 'external', '2025-05-27 14:46:09'),
(29, 'Basement ', 'Basement.jpeg', 'external', '2025-05-27 14:46:09'),
(32, 'Mini Mushola - Ibadah Umat Islam', 'Mini Musholla.jpeg', 'external', '2025-05-27 14:46:09');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_type` enum('room','ballroom') NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorite_rooms`
--

CREATE TABLE `favorite_rooms` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorite_rooms`
--

INSERT INTO `favorite_rooms` (`id`, `user_id`, `room_id`, `created_at`) VALUES
(62, 1, 1, '2025-06-05 15:42:42'),
(64, 1, 2, '2025-06-05 15:42:43'),
(67, 1, 3, '2025-06-05 15:42:53');

-- --------------------------------------------------------

--
-- Table structure for table `guests`
--

CREATE TABLE `guests` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guests`
--

INSERT INTO `guests` (`id`, `full_name`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'Chelsea Arlyn', 'saitouayummu@gmail.com', '(+62) 857 1960 4058', '', '2025-06-03 14:24:25'),
(2, 'seaathermie', 'seaathermie@gmail.com', '+6285767283345', '', '2025-06-03 14:27:30'),
(3, 'unsea', 'unseaamore@gmail.com', '+6285767283345', NULL, '2025-06-03 17:46:58'),
(4, 'megan', 'Megan1474@derekmailbox.com', '+6285767283345', '', '2025-06-04 05:22:51'),
(5, 'akari', 'akarifamilyvous@gmail.com', '+6285767283345', NULL, '2025-06-04 05:26:15'),
(6, 'wina', 'winandrini@gmail.com', '(+62) 857 1960 4058', NULL, '2025-06-04 05:46:55'),
(7, 'lany', 'lanyofficialconcert@gmail.com', '(+62) 857 1960 4058', NULL, '2025-06-04 06:00:38'),
(8, 'pavany', 'pavavaynn@gmail.com', '(+62) 857 1960 4058', NULL, '2025-06-04 06:08:09'),
(9, 'serren', 'serrendesmainture@gmail.com', '+6285767283345', NULL, '2025-06-04 06:40:03');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `read_time_minutes` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('booking','event','promo','system') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 'booking', 'Booking Successful!', 'Your Deluxe Room booking for June 15-20, 2023 has been confirmed.', 0, '2025-06-01 10:22:30'),
(2, 1, 'event', 'Event Booking Confirmed!', 'Your reservation for the Sunset Yoga session on June 16, 2023 is confirmed.', 0, '2025-06-01 10:22:30'),
(3, 1, 'promo', 'Pilates Package', 'Join our weekend pilates sessions for free when you book 3+ nights!', 0, '2025-06-01 10:26:31'),
(4, 1, 'promo', 'Access', 'Complimentary tennis court booking for all guests this month.', 0, '2025-06-01 10:26:31'),
(5, 1, 'promo', 'Selamat Datang!', 'Hai [Nama], Selamat datang di Grand Hotel! Nikmati berbagai promo eksklusif selama Anda menginap.', 0, '2025-06-01 11:19:39'),
(6, 1, 'event', 'Yoga Pagi Hari Ini', 'Jangan lewatkan sesi Yoga Gratis di taman hotel pukul 07:00 pagi ini!', 0, '2025-06-01 11:19:39'),
(7, 1, 'booking', 'Booking Berhasil!', 'Pemesanan kamar Deluxe Anda untuk 3 malam telah berhasil. Kami tunggu kedatangan Anda!', 0, '2025-06-01 11:19:39'),
(8, 1, 'promo', 'Weekend Deal Spesial', 'Dapatkan diskon 20% untuk semua fasilitas hotel saat weekend (Sabtu-Minggu). Klaim voucher WEEKEND20 sekarang!', 0, '2025-06-01 11:19:39'),
(9, 1, '', 'Gratis Sarapan!', 'Selama bulan Juni, nikmati sarapan GRATIS untuk semua jenis kamar.', 0, '2025-06-01 11:19:39');

-- --------------------------------------------------------

--
-- Table structure for table `revenue`
--

CREATE TABLE `revenue` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `size_sqm` int(11) DEFAULT NULL,
  `max_guests` int(11) DEFAULT NULL,
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `description`, `price_per_night`, `size_sqm`, `max_guests`, `amenities`, `image`) VALUES
(1, 'Deluxe Room', 'Spacious room with a king-size bed, work desk, and stunning city views.', 199.00, 35, 2, '[\"Free WiFi\"]', 'deluxe.jpg'),
(2, 'Executive Suite', 'Luxurious suite with separate living area, premium amenities.', 299.00, 60, 3, '[\"Free WiFi\", \"Breakfast\"]', 'executive.jpg'),
(3, 'Presidential Suite', 'Most exclusive accommodation with private dining and spa bathroom.', 599.00, 120, 4, '[\"Free WiFi\", \"Breakfast\", \"Private Jacuzzi\"]', 'presidential.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `room_status_logs`
--

CREATE TABLE `room_status_logs` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `status` enum('clean','dirty','maintenance','occupied','available') NOT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `special_offers`
--

CREATE TABLE `special_offers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `color` varchar(20) DEFAULT 'blue',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `published_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tourist_attractions`
--

CREATE TABLE `tourist_attractions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tourist_attractions`
--

INSERT INTO `tourist_attractions` (`id`, `name`, `description`, `latitude`, `longitude`, `image_url`) VALUES
(1, 'Tanah Lot Temple', 'Iconic sea temple with stunning sunset views.', -8.34333300, 115.15416700, 'tanah lot.jpeg'),
(2, 'Ubud Palace', 'Traditional Balinese royal palace and cultural center.', -8.50921300, 115.26248900, 'ubud palace.jpeg'),
(3, 'Kuta Beach', 'Popular beach for surfing, sunsets, and nightlife.', -8.77999900, 115.15416700, 'kuta beach.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `foto_user` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `foto_user`, `created_at`) VALUES
(1, 'Chelsea Arlyn', 'saitouayummu@gmail.com', '$2y$10$Xbeq1dKwkARyNfmw6cBv8OrZCMnXNi4TtRS0u9IyjD/uiNfFdv7QC', '+6285719783244', 'uploads/1748392781_c05fcbb7-c3cb-4467-a1d4-6bbfc7b64b5c.jpeg', '2025-05-27 12:54:41'),
(2, 'Nicholas Jhonson', 'jhonsoncye@gmail.com', '$2y$10$e8xld2epZWRmPqXfIeZVKuKjEc7zl9AmLAI5sivGASSMwLu4XurvG', NULL, 'uploads/default_user.png', '2025-05-30 11:00:06'),
(3, 'Nicholas Jhonson', 'NicholasJhonson@gmail.com', '$2y$10$/Kz4cK6Jo71Ud7gYNiP.vu9iDmphbXvYfnY0wkyA2c4KISQnmCMMu', NULL, 'uploads/default_user.png', '2025-06-05 13:08:13'),
(4, 'livia winata', 'liviawinata@gmail.com', '$2y$10$4N9uaIJcERs.ol982FByPu9VLAZE5xTWpfwk358BYc2xH7g9dKdFG', NULL, 'uploads/default_user.png', '2025-06-05 13:13:35'),
(5, 'raina ascac', 'rainaascac@gmail.com', '$2y$10$7S41.Go1hTaxxsV1Zl5YsOAjRFAet3CWzzDaOXUS5MzZZ7HY3P15G', NULL, 'uploads/default_user.png', '2025-06-06 09:26:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_vouchers`
--

CREATE TABLE `user_vouchers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `voucher_id` int(11) NOT NULL,
  `claimed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_vouchers`
--

INSERT INTO `user_vouchers` (`id`, `user_id`, `voucher_id`, `claimed_at`) VALUES
(2, 1, 1052031, '2025-06-03 15:44:14'),
(3, 1, 1052036, '2025-06-03 15:44:23'),
(4, 1, 1052033, '2025-06-05 13:21:17'),
(5, 1, 1052038, '2025-06-05 13:42:24');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('fixed','percent') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) NOT NULL DEFAULT 0.00,
  `valid_from` datetime NOT NULL,
  `valid_to` datetime NOT NULL,
  `is_free_shipping` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `description` text NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `type`, `discount_value`, `min_order`, `valid_from`, `valid_to`, `is_free_shipping`, `is_active`, `description`, `name`) VALUES
(1052031, 'PILATES_CLASS', 'fixed', 10000.00, 50000.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Diskon Rp10.000 untuk kelas pilates premium', 'Pilates Class'),
(1052032, 'GOLF', 'percent', 20.00, 100000.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Diskon 20% untuk 2 jam bermain golf', 'Golf Session'),
(1052033, 'RESTAURANT', 'fixed', 20000.00, 50000.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 1, 1, 'Gratis ongkir untuk pesanan minimal Rp50.000', 'Restoran Omakase'),
(1052034, 'EARLY_BIRD', 'percent', 15.00, 0.00, '2025-06-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Diskon 15% jika booking kamar sebelum pukul 10 pagi', 'Early Bird Offer'),
(1052035, 'WEEKEND_DEAL', 'fixed', 50000.00, 0.00, '2025-06-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Diskon Rp 50.000 untuk semua kamar (Jumat - Minggu)', 'Weekend Deal'),
(1052036, 'WELCOME_BACK', 'fixed', 0.00, 0.00, '2025-06-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Gratis makan pagi untuk member setia', 'Welcome Back'),
(1052037, 'ANNIVERSARY_GIFT', 'fixed', 100000.00, 0.00, '2025-06-01 00:00:00', '2025-12-31 23:59:59', 0, 1, 'Hadiah spesial ulang tahun, potongan Rp 100.000', 'Anniversary Gift'),
(1052038, 'SERVICE_FREE_SHIPPING', 'fixed', 0.00, 0.00, '2025-06-01 00:00:00', '2025-12-31 23:59:59', 1, 1, 'Gratis ongkir untuk semua layanan room service', 'Free Shipping Promo');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ballrooms`
--
ALTER TABLE `ballrooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `fk_ballroom` (`ballroom_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dining_options`
--
ALTER TABLE `dining_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`item_type`,`item_id`);

--
-- Indexes for table `favorite_rooms`
--
ALTER TABLE `favorite_rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite_room` (`user_id`,`room_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `revenue`
--
ALTER TABLE `revenue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_status_logs`
--
ALTER TABLE `room_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `special_offers`
--
ALTER TABLE `special_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tourist_attractions`
--
ALTER TABLE `tourist_attractions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `full_name` (`full_name`),
  ADD KEY `foto_user` (`foto_user`),
  ADD KEY `password` (`password`,`phone`);

--
-- Indexes for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `voucher_id` (`voucher_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ballrooms`
--
ALTER TABLE `ballrooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dining_options`
--
ALTER TABLE `dining_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorite_rooms`
--
ALTER TABLE `favorite_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `guests`
--
ALTER TABLE `guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `revenue`
--
ALTER TABLE `revenue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `room_status_logs`
--
ALTER TABLE `room_status_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `special_offers`
--
ALTER TABLE `special_offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tourist_attractions`
--
ALTER TABLE `tourist_attractions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1052039;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `fk_ballroom` FOREIGN KEY (`ballroom_id`) REFERENCES `ballrooms` (`id`);

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorite_rooms`
--
ALTER TABLE `favorite_rooms`
  ADD CONSTRAINT `favorite_rooms_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorite_rooms_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `room_status_logs`
--
ALTER TABLE `room_status_logs`
  ADD CONSTRAINT `room_status_logs_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD CONSTRAINT `user_vouchers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_vouchers_ibfk_2` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
