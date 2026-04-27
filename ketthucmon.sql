-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 27, 2026 at 05:26 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ketthucmon`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `views` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `image`, `summary`, `content`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Cách Bảo Quản Hạt Dinh Dưỡng Ngày Tết Luôn Giòn Ngon', 'cach-bao-quan-hat-dinh-duong-ngay-tet-luon-gion-ngon', 'https://images.unsplash.com/photo-1621939514649-280e2ee25f60?auto=format&fit=crop&q=80', 'Hạt macca, hạnh nhân, hạt điều... làm sao để giữ được độ giòn và hương vị thơm ngon trong suốt những ngày Tết nồm ẩm?', '<p>Khi hậu miền Bắc dịp Tết thường có độ ẩm cao, khiến các loại hạt dễ bị ỉu. Để bảo quản tốt nhất, bạn nên sử dụng các hũ thủy tinh kín khí có nắp đậy.</p><p>Ngoài ra, có thể rang sơ lại hạt bằng nồi chiên không dầu ở nhiệt độ thấp trong 3-5 phút trước khi bày ra đãi khách để hạt luôn thơm ngon nhất.</p>', 0, '2026-04-26 08:59:24', '2026-04-26 08:59:24'),
(2, 'Văn Hóa Tặng Quà Tết Của Người Việt Xưa Và Nay', 'van-hoa-tang-qua-tet-cua-nguoi-viet-xua-va-nay', 'https://product.hstatic.net/200000017614/product/y-nghia-phong-tuc-tang-qua-tet-golden-gift-viet-nam-1_a82bccd544c14415b09eacd2ee385529.jpg', 'Món quà Tết không chỉ là vật chất mà còn gói ghém cả tấm lòng người tặng. Cùng nhìn lại nét đẹp văn hóa này qua dòng chảy thời gian.', '<p>Nếu ngày xưa quà Tết thường là cặp bánh chưng, cây giò hay buồng cau nải chuối thì ngày nay, quà Tết đã trở nên đa dạng và cầu kỳ hơn rất nhiều.</p><p>Tuy hình thức có thay đổi, nhưng giá trị cốt lõi về sự tri ân, lòng hiếu thảo và mong ước kết nối tình thân vẫn còn nguyên vẹn trong mỗi món quà trao đi</p>', 0, '2026-04-26 09:00:25', '2026-04-26 09:00:25'),
(3, 'Gợi Ý 5 Set Quà Tặng Doanh Nghiệp Sang Trọng Dưới 1 Triệu Đồng', 'goi-y-5-set-qua-tang-doanh-nghiep-sang-trong-duoi-1-trieu-dong', 'https://winecellar.vn/wp-content/uploads/2024/11/giai-phap-qua-tang-doanh-nghiep-voi-ngan-sach-1-trieu-dong.jpg', 'Bạn đang băn khoăn tìm kiếm quà tặng cho đối tác với ngân sách hợp lý nhưng vẫn đảm bảo sự sang trọng? Khám phá ngay 5 gợi ý tuyệt vời từ TOTA.', '<p>Việc cân đối ngân sách quà tặng cuối năm luôn là bài toán khó với nhiều doanh nghiệp. Tuy nhiên, tại TOTA Gifts Collection, chúng tôi tin rằng sự tinh tế không nhất thiết phải đi kèm với mức giá đắt đỏ.</p><p>Các set quà được thiết kế bao bì hộp cứng cao cấp, ép kim logo doanh nghiệp kết hợp với các sản phẩm nhập khẩu chất lượng sẽ giúp bạn ghi điểm tuyệt đối.</p>', 1, '2026-04-26 09:01:12', '2026-04-26 20:01:19'),
(4, 'Xu Hướng Quà Tết 2025: Sức Khỏe Lên Ngôi', 'xu-huong-qua-tet-2025-suc-khoe-len-ngoi', 'https://product.hstatic.net/200000055918/product/phong-tuc-co-truyen-ngay-tet_a47c355cb1c54a8c965cdc3ab580ce7f.jpg', 'Tết 2025 đánh dấu sự lên ngôi của các set quà tặng sức khỏe. Hạt dinh dưỡng, trà thảo mộc và các sản phẩm organic đang được săn đón hơn bao giờ hết.', '<p>Sau những biến động của thời cuộc, người tiêu dùng ngày càng quan tâm hơn đến sức khỏe. Chính vì vậy, xu hướng quà Tết 2025 đã có sự chuyển dịch rõ rệt từ các sản phẩm bánh kẹo công nghiệp sang các loại hạt dinh dưỡng, trái cây sấy dẻo ít đường và các loại trà thượng hạng.</p><h3>Tại sao nên chọn quà tặng sức khỏe?</h3><p>Đó không chỉ là món quà vật chất mà còn là lời chúc \"An Khang Thịnh Vượng\" thiết thực nhất gửi đến người nhận.</p>', 2, '2026-04-26 09:02:01', '2026-04-26 20:01:08');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Set Quà Thịnh Vượng', 'Set quà thịnh vượng cao cấp', 'categories/1777217631.jpg', 'set-qua-thinh-vuong', 'active', '2026-04-26 08:33:52', '2026-04-26 08:33:52'),
(2, 'Hộp Quà Sơn Mài', 'Quà tặng truyền thống cao cấp', 'categories/1777217758.jpg', 'hop-qua-son-mai', 'active', '2026-04-26 08:35:58', '2026-04-26 08:35:58'),
(3, 'Rượu Vang Nhập', 'Vang thượng hạng từ Ý và Pháp', 'categories/1777217817.jpg', 'ruou-vang-nhap', 'active', '2026-04-26 08:36:57', '2026-04-26 08:36:57'),
(4, 'Bánh Kẹo Cao Cấp', 'Hương vị  bánh kẹo Tết ngọt ngào', 'categories/1777217940.jpg', 'banh-keo-cao-cap', 'active', '2026-04-26 08:39:00', '2026-04-26 08:39:00');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `reply` text COLLATE utf8mb4_unicode_ci,
  `replied_at` timestamp NULL DEFAULT NULL,
  `status` enum('new','read','replied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `phone`, `email`, `message`, `reply`, `replied_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Demo test', '0123456789', 'vohoangnam2006.vn@gmail.com', 'demo test', 'test thôi', '2026-04-26 22:06:57', 'replied', '2026-04-26 21:58:50', '2026-04-26 22:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('fixed','percentage') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `value` double NOT NULL,
  `min_order_value` double NOT NULL DEFAULT '0',
  `max_discount` double DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `used_count` int NOT NULL DEFAULT '0',
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_order_value`, `max_discount`, `quantity`, `used_count`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'FREE', 'percentage', 100, 0, NULL, 5, 1, NULL, NULL, 'active', '2026-04-26 08:55:53', '2026-04-26 20:11:15');

-- --------------------------------------------------------

--
-- Table structure for table `deposits`
--

CREATE TABLE `deposits` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deposit_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,0) NOT NULL,
  `transfer_content` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','completed','cancelled','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sepay_transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sepay_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actual_amount` decimal(15,0) DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ip_blocked`
--

CREATE TABLE `ip_blocked` (
  `id` bigint UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_20_030502_create_blogs_table', 1),
(5, '2026_04_20_030503_create_categories_table', 1),
(6, '2026_04_20_030503_create_contacts_table', 1),
(7, '2026_04_20_030504_create_deposits_table', 1),
(8, '2026_04_20_030505_create_ip_blocked_table', 1),
(9, '2026_04_20_030506_create_orders_table', 1),
(10, '2026_04_20_030507_create_products_table', 1),
(11, '2026_04_20_030507_create_reviews_table', 1),
(12, '2026_04_20_030508_create_sepay_webhook_logs_table', 1),
(13, '2026_04_20_030509_create_settings_table', 1),
(14, '2026_04_20_030510_create_user_addresses_table', 1),
(15, '2026_04_20_072854_add_extra_columns_to_settings_table', 1),
(16, '2026_04_20_082208_make_user_addresses_location_fields_nullable_table', 1),
(17, '2026_04_20_120104_add_shipping_fee_to_orders_table', 1),
(18, '2026_04_20_152954_create_wishlists_table', 1),
(19, '2026_04_20_160654_create_coupons_table', 1),
(20, '2026_04_21_092000_drop_location_columns_from_user_addresses_table', 1),
(21, '2026_04_27_050235_add_reply_to_contacts_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `items` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(15,0) NOT NULL,
  `coupon_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` double NOT NULL DEFAULT '0',
  `shipping_fee` decimal(15,0) NOT NULL DEFAULT '0',
  `status` enum('pending','paid','processing','shipping','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `fullname`, `phone`, `email`, `address`, `note`, `payment_method`, `items`, `total`, `coupon_code`, `discount_amount`, `shipping_fee`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DH20260427MED0K', 1, 'Hoàng Nam Võ', '0918037752', 'vohoangnam2006.vn@gmail.com', 'abcxyz', NULL, 'cod', '[{\"id\":4,\"name\":\"Gi\\u1ecf Qu\\u00e0 C\\u00e1t T\\u01b0\\u1eddng\",\"price\":500000,\"quantity\":1,\"image\":\"http:\\/\\/ketthucmon.test\\/storage\\/products\\/ptXt7qiqTLb1f8MilQtrTcaDqs8jRr3WHcpp7SUy.jpg\",\"slug\":\"gio-qua-cat-tuong\"}]', 0, 'FREE', 500000, 0, 'pending', '2026-04-26 20:11:15', '2026-04-26 20:11:15'),
(2, 'DH20260427EHFO3', 1, 'Demo', '0123456789', 'vohoangnam2006.vn@gmail.com', '99 tô hiến thành, đà nẵng, việt nam', NULL, 'cod', '[{\"id\":3,\"name\":\"Set Qu\\u00e0 Nh\\u01b0 \\u00dd\",\"price\":1899000,\"quantity\":2,\"image\":\"http:\\/\\/ketthucmon.test\\/storage\\/products\\/zIl9H7xD7qMVI3WQG4bgmEmWMzsSTwiyGqh5OkJY.png\",\"slug\":\"set-qua-nhu-y\"}]', 3798000, NULL, 0, 0, 'completed', '2026-04-26 21:48:47', '2026-04-26 22:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('vohoangnam2006.vn@gmail.com', '$2y$12$xcQORGlqOlxJBdBSVRMJiuG9EZl2koQz8QlC4Eba93ltB.XOMDfkm', '2026-04-26 09:06:10');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double NOT NULL DEFAULT '0',
  `quantity` int NOT NULL DEFAULT '0',
  `old_price` double NOT NULL DEFAULT '0',
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `quantity`, `old_price`, `image`, `category_id`, `description`, `content`, `status`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Rượu Vang Nhập', 2000000, 10, 3000000, 'products/F5ac6Ea24Csz01lRY9mQ9cvnHahjOABK8YqJU6h7.jpg', 3, 'Rượu vang nhập cao cấp từ Ý và Pháp', '<p>Rượu vang nhập cao cấp từ Ý và Pháp</p>', 'active', 'ruou-vang-nhap', '2026-04-26 08:43:08', '2026-04-26 09:39:53'),
(2, 'Hộp Quà Đoàn Viên', 850000, 5, 900000, 'products/8OUGIKkyeiVJDe51VjwwmkLyWt0MBUkQ7fdllQxi.jpg\nproducts/SIEthklQLwFWozvJ6whhsi9YrRBsUDlykyHM5yci.jpg', 2, 'Món quà ấm áp dành tặng gia đình trong đêm giao thừa.', '<p>Món quà ấm áp dành tặng gia đình trong đêm giao thừa.</p>', 'active', 'hop-qua-doan-vien', '2026-04-26 08:48:46', '2026-04-26 08:48:46'),
(3, 'Set Quà Như Ý', 1899000, 1, 3000000, 'products/zIl9H7xD7qMVI3WQG4bgmEmWMzsSTwiyGqh5OkJY.png', 1, 'Rượu ngoại và socola cao cấp, thiết kế hiện đại sang trọng.', '<p>Rượu ngoại và socola cao cấp, thiết kế hiện đại sang trọng.</p>', 'active', 'set-qua-nhu-y', '2026-04-26 08:50:33', '2026-04-26 21:48:47'),
(4, 'Giỏ Quà Cát Tường', 500000, 1, 1000000, 'products/ptXt7qiqTLb1f8MilQtrTcaDqs8jRr3WHcpp7SUy.jpg', 4, 'Sự kết hợp tinh tế giữa trà ô long và các loại mứt kẹo nghệ thuật.', '<p>Sự kết hợp tinh tế giữa trà ô long và các loại mứt kẹo nghệ thuật.</p>', 'active', 'gio-qua-cat-tuong', '2026-04-26 08:52:12', '2026-04-26 20:11:15');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint NOT NULL DEFAULT '5',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `edit_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `order_id`, `rating`, `comment`, `edit_count`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 2, 5, 'sản phẩm tuyệt vời', 0, '2026-04-26 22:17:13', '2026-04-26 22:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `sepay_webhook_logs`
--

CREATE TABLE `sepay_webhook_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(15,0) DEFAULT NULL,
  `content` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `processed` tinyint(1) NOT NULL DEFAULT '0',
  `result` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('qk9XBYzJu242y9gbhvn3sosEGGfjGV5XHqXAMLE6', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJTNWx0Uk9aYUxEWG9aWTFSVTBDT2g5OXREY04xMXhwT0oxcDNwYkdSIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wva2V0dGh1Y21vbi50ZXN0XC9wcm9kdWN0XC9zZXQtcXVhLW5odS15Iiwicm91dGUiOiJwcm9kdWN0LmRldGFpbCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwiY2FydCI6eyI0Ijp7ImlkIjo0LCJuYW1lIjoiR2lcdTFlY2YgUXVcdTAwZTAgQ1x1MDBlMXQgVFx1MDFiMFx1MWVkZG5nIiwicXVhbnRpdHkiOjEsInByaWNlIjo1MDAwMDAsImltYWdlIjoiaHR0cDpcL1wva2V0dGh1Y21vbi50ZXN0XC9zdG9yYWdlXC9wcm9kdWN0c1wvcHRYdDdxaXFUTGIxZjhNaWxRdHJUY2FEcXM4alJyM1dIY3BwN1NVeS5qcGciLCJzbHVnIjoiZ2lvLXF1YS1jYXQtdHVvbmcifX0sImNvdXBvbiI6eyJjb2RlIjoiRlJFRSIsImRpc2NvdW50Ijo1MDAwMDAsImlkIjoxfX0=', 1777267042);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `base_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `baotri` int NOT NULL DEFAULT '0',
  `site_gmail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_pass` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_brand` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_copyright` text COLLATE utf8mb4_unicode_ci,
  `site_instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_zalo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_email_contact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_address` text COLLATE utf8mb4_unicode_ci,
  `site_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_des` text COLLATE utf8mb4_unicode_ci,
  `site_key` text COLLATE utf8mb4_unicode_ci,
  `site_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_script` text COLLATE utf8mb4_unicode_ci,
  `header_script` text COLLATE utf8mb4_unicode_ci,
  `google_analytics` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_image` text COLLATE utf8mb4_unicode_ci,
  `sepay_api_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `sepay_env` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sandbox',
  `bank_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `bank_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `bank_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `bank_owner` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `payment_prefix` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'QUATET NAP',
  `min_deposit` bigint NOT NULL DEFAULT '10000',
  `max_deposit` bigint NOT NULL DEFAULT '50000000',
  `turnstile_site_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `turnstile_secret_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `turnstile_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `smtp_host` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smtp.gmail.com',
  `smtp_port` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '587',
  `smtp_secure` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tls',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `site_music` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_fee` bigint NOT NULL DEFAULT '30000',
  `min_free_shipping` bigint NOT NULL DEFAULT '500000'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `base_url`, `baotri`, `site_gmail`, `site_pass`, `site_name`, `site_author`, `site_brand`, `site_copyright`, `site_instagram`, `site_zalo`, `site_facebook`, `site_email_contact`, `site_address`, `site_phone`, `site_des`, `site_key`, `site_logo`, `site_favicon`, `site_icon`, `footer_script`, `header_script`, `google_analytics`, `site_image`, `sepay_api_key`, `sepay_env`, `bank_name`, `bank_code`, `bank_number`, `bank_owner`, `payment_prefix`, `min_deposit`, `max_deposit`, `turnstile_site_key`, `turnstile_secret_key`, `turnstile_enabled`, `smtp_host`, `smtp_port`, `smtp_secure`, `created_at`, `updated_at`, `site_music`, `shipping_fee`, `min_free_shipping`) VALUES
(1, NULL, 0, 'vohoangnam2006.vn@gmail.com', 'cizzpnihrglhecrh', 'TOTA - Chuyên cung cấp giỏ hàng, đồ tết uy tín số 1 vn', 'TEAM', 'TOTA', 'Qua Tet. All rights reserved.', 'https://instagram.com/phidoivox', 'https://m.me/phidoivox', 'https://fb.com/h.namdev26', 'vohoangnam2006.vn@gmail.com', '99 Tô Hiến Thành', '0918037752', 'TOTA - Chuyên cung cấp giỏ hàng, đồ tết uy tín số 1 vn', 'Keywords', 'https://img.freepik.com/vector-cao-cap/mau-vector-logo-chu-t-bieu-tuong-t-logotype-thiet-ke-logo-t-don-gian-toi-gian-va-thanh-lich-sang-trong_754537-5509.jpg', 'https://img.freepik.com/vector-cao-cap/mau-vector-logo-chu-t-bieu-tuong-t-logotype-thiet-ke-logo-t-don-gian-toi-gian-va-thanh-lich-sang-trong_754537-5509.jpg', 'https://img.freepik.com/vector-cao-cap/mau-vector-logo-chu-t-bieu-tuong-t-logotype-thiet-ke-logo-t-don-gian-toi-gian-va-thanh-lich-sang-trong_754537-5509.jpg', '<script>\r\n    // Add simple entrance animations\r\n    document.addEventListener(\'DOMContentLoaded\', () => {\r\n        const observer = new IntersectionObserver((entries) => {\r\n            entries.forEach(entry => {\r\n                if (entry.isIntersecting) {\r\n                    entry.target.classList.add(\'opacity-100\', \'translate-y-0\');\r\n                    entry.target.classList.remove(\'opacity-0\', \'translate-y-10\');\r\n                }\r\n            });\r\n        }, { threshold: 0.1 });\r\n\r\n        document.querySelectorAll(\'.group\').forEach(el => {\r\n            el.classList.add(\'transition-all\', \'duration-700\', \'opacity-0\', \'translate-y-10\');\r\n            observer.observe(el);\r\n        });\r\n    });\r\n</script>\r\n<script>\r\n\r\n    const LIFE_PER_TICK = 900 / 60;\r\n    const MAX_FLAKES = Math.min(75, screen.width / 1280 * 5);\r\n    const flakes = [];\r\n    const period = [\r\n        n => 5 * (Math.sin(n)),\r\n        n => 8 * (Math.cos(n)),\r\n        n => 5 * (Math.sin(n) * Math.cos(2 * n)),\r\n        n => 2 * (Math.sin(0.25 * n) - Math.cos(0.75 * n) + 1),\r\n        n => 5 * (Math.sin(0.75 * n) + Math.cos(0.25 * n) - 1)\r\n    ];\r\n\r\n    const cssString = `.snowfall-container {\r\n    display: block;\r\n    height: 100vh;\r\n    left: 0;\r\n    margin: 0;\r\n    padding: 0;\r\n    -webkit-perspective-origin: top center;\r\n            perspective-origin: top center;\r\n    -webkit-perspective: 150px;\r\n            perspective: 150px;\r\n    pointer-events: none;\r\n    position: fixed;\r\n    top: 0;\r\n    -webkit-transform-style: preserve-3d;\r\n            transform-style: preserve-3d;\r\n    width: 100%;\r\n    z-index: 99999; }\r\n\r\n  .snowflake {\r\n    pointer-events: none;\r\n    color: #ddf;\r\n    display: block;\r\n    font-size: 24px;\r\n    left: -12px;\r\n    line-height: 24px;\r\n    position: absolute;\r\n    top: -12px;\r\n    -webkit-transform-origin: center;\r\n            transform-origin: center; }`;\r\n\r\n    function ready(fn) {\r\n        if (document.attachEvent ? document.readyState === \'complete\' : document.readyState !== \'loading\') {\r\n            fn();\r\n        } else {\r\n            document.addEventListener(\'DOMContentLoaded\', fn);\r\n        }\r\n    }\r\n\r\n    function resetFlake(flake) {\r\n        let x = flake.dataset.origX = (Math.random() * 100);\r\n        let y = flake.dataset.origY = 0;\r\n        let z = flake.dataset.origZ = (Math.random() < 0.1) ? (Math.ceil(Math.random() * 100) + 25) : 0;\r\n        let life = flake.dataset.life = (Math.ceil(Math.random() * 4000) + 6000);\r\n        flake.dataset.origLife = life;\r\n        flake.style.transform = `translate3d(${x}vw, ${y}vh, ${z}px)`;\r\n        flake.style.opacity = 1.0;\r\n        flake.dataset.periodFunction = Math.floor(Math.random() * period.length);\r\n\r\n        if (Math.random() < 0.001) {\r\n            flake.innerText = fun[Math.floor(Math.random() * fun.length)];\r\n        }\r\n    }\r\n\r\n    function updatePositions() {\r\n\r\n        flakes.forEach((flake) => {\r\n            let origLife = parseFloat(flake.dataset.origLife)\r\n            let curLife = parseFloat(flake.dataset.life);\r\n            let dt = (origLife - curLife) / origLife;\r\n\r\n            if (dt <= 1.0) {\r\n                let p = period[parseInt(flake.dataset.periodFunction)];\r\n                let x = p(dt * 2 * Math.PI) + parseFloat(flake.dataset.origX);\r\n                let y = 100 * dt;\r\n                let z = parseFloat(flake.dataset.origZ);\r\n                flake.style.transform = `translate3d(${x}vw, ${y}vh, ${z}px)`;\r\n                if (dt >= 0.5) {\r\n                    flake.style.opacity = (1.0 - ((dt - 0.5) * 2));\r\n                }\r\n                curLife -= LIFE_PER_TICK;\r\n                flake.dataset.life = curLife;\r\n            } else {\r\n                resetFlake(flake);\r\n            }\r\n        });\r\n        window.requestAnimationFrame(updatePositions);\r\n    }\r\n\r\n    function appendSnow() {\r\n        let styles = document.createElement(\'style\');\r\n        styles.innerText = cssString;\r\n        document.querySelector(\'head\').appendChild(styles);\r\n        let field = document.createElement(\'div\');\r\n        field.classList.add(\'snowfall-container\');\r\n        field.setAttribute(\'aria-hidden\', \'true\');\r\n        field.setAttribute(\'role\', \'presentation\');\r\n        document.body.appendChild(field);\r\n        let i = 0;\r\n        const addFlake = () => {\r\n            let flake = document.createElement(\'span\');\r\n            flake.classList.add(\'snowflake\');\r\n            flake.setAttribute(\'aria-hidden\', \'true\');\r\n            flake.setAttribute(\'role\', \'presentation\');\r\n            flake.innerHTML =\r\n                \"<img style=\'width:30px;height:30px;\' src=\'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAEtGlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjEwMCIKICAgZXhpZjpQaXhlbFlEaW1lbnNpb249IjEwMCIKICAgZXhpZjpDb2xvclNwYWNlPSIxIgogICB0aWZmOkltYWdlV2lkdGg9IjEwMCIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMTAwIgogICB0aWZmOlJlc29sdXRpb25Vbml0PSIyIgogICB0aWZmOlhSZXNvbHV0aW9uPSI3Mi8xIgogICB0aWZmOllSZXNvbHV0aW9uPSI3Mi8xIgogICBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIgogICBwaG90b3Nob3A6SUNDUHJvZmlsZT0ic1JHQiBJRUM2MTk2Ni0yLjEiCiAgIHhtcDpNb2RpZnlEYXRlPSIyMDIzLTAxLTA2VDIxOjI0OjU0KzA3OjAwIgogICB4bXA6TWV0YWRhdGFEYXRlPSIyMDIzLTAxLTA2VDIxOjI0OjU0KzA3OjAwIj4KICAgPHhtcE1NOkhpc3Rvcnk+CiAgICA8cmRmOlNlcT4KICAgICA8cmRmOmxpCiAgICAgIHN0RXZ0OmFjdGlvbj0icHJvZHVjZWQiCiAgICAgIHN0RXZ0OnNvZnR3YXJlQWdlbnQ9IkFmZmluaXR5IFBob3RvIDEuMTAuNCIKICAgICAgc3RFdnQ6d2hlbj0iMjAyMy0wMS0wNlQyMToyNDo1NCswNzowMCIvPgogICAgPC9yZGY6U2VxPgogICA8L3htcE1NOkhpc3Rvcnk+CiAgPC9yZGY6RGVzY3JpcHRpb24+CiA8L3JkZjpSREY+CjwveDp4bXBtZXRhPgo8P3hwYWNrZXQgZW5kPSJyIj8+QcQCYAAAAYJpQ0NQc1JHQiBJRUM2MTk2Ni0yLjEAACiRdZG5S0NBEIe/xCPiFVELC4sgURsjGiFoY5GgUVCLJIJXkzxzCDke7yWI2Aq2AQXRxqvQv0BbwVoQFEUQW60VbVSe8xIhQcwsO/vtb2eG3VmwhpJKSq8egFQ6qwX8Xsfc/ILD9oyFWppppTes6Op0cDxERfu4k2ixG5dZq3Lcv9awHNUVsNQJjyqqlhWeEJ5azaombwu3K4nwsvCpcJ8mFxS+NfVIkV9Mjhf5y2QtFPCBtUXYES/jSBkrCS0lLC/HmUrmlN/7mC9pjKZng7J2yexEJ4AfLw4mGcOHh0FGxHtw4aZfdlTIHyjkz5CRXEW8yhoaK8RJkKVP1JxUj8oaEz0qI8ma2f+/fdVjQ+5i9UYv1DwZxls32LbgO28Yn4eG8X0EVY9wkS7lZw5g+F30fElz7oN9A84uS1pkB843oeNBDWvhglQl0xqLwesJNM1D2zXULxZ79nvO8T2E1uWrrmB3D3ok3r70A0GMZ9V8qBEaAAAACXBIWXMAAAsTAAALEwEAmpwYAAAgAElEQVR4nO19ebglVXXvb+29q+rUme65c/e9t/t2NzTNIAIiyKACjqgYNSrE4clLjEmconlOSTRRMyiavOfwNIN5GlQ0QjQmDog4IIgMgggIytRz9+3hzmesYe+93h+76pxzm0aayea9j/V99Z06depU7dq/vea1dwFP0BP0BD1BT9AT9PCIDncDDpWIKG8rAWBm5sPZnseKHveAEBGVy2UxMDAgfN8nIQS01qjX65aZudFosNbaHu52Plr0uAbE932amJhQxWLRk1IqIhLETCQEW2uNNsYAMM1m087Pz9soiqwx5v9pznncAuJ5nti4caMSQgS+5xUICAB4BBCYGUTaMqfMnBprtWXWxhjT6XTMzMyMTdP0YMAw4OTdb/ZpDp0el4AopWjDhg2e7/uFQKkiCVm+4gPJ3w8U+RxrEWmD+Z376Vvv/4q6dPNeajA4BpCwtam2VjOgtdbWGGOJCNZaBgBrLadpyrOzszaKIvt4BOZxBwgR0fj4uBoZHg58zysJooGP/p55wVlPsv8TDIm8CxlgRtqJ6d69i/SDf/yuvPTHv6Q5Zk4AJBYwzGwBMDEzEzGYrdbaGGYdx7Heu3evbrVajyv987gDZGRkRI6OjvqB75c8IarVMo1++wPJf/kS42A4IACgf2wzYC3iRodu2bNAP7nhHnHDF64S97UTaACWAa4VgRefYmqX/kTMdGIbpcZEcRzHO3bsSOM4ftyA8rgCxPM8sX79ei8sFEJPyopUYvg/35d8ZLzGz+vnjO5H/zHCCpAsI25FdHcnxt6iT2PFgI8WhIJhLO6Ypb//o38Qn99fN41mqxVt3bo1fbyIL3m4G5ATEdGaNWtUMQwDT8oiCVG78Dn2hLNPsP+DGAIEdDcARG5zX+6/kYAKfBovhTjC97CKCAoECIFwsIxnHzWJ279zi9yupDTGWttutx8XXCIOdwMAB8batWtVsVj0lecVIGR50xRG3/ji9GIC5P06XOQbgSSBBLobDti6x2T2SQRYhala8GwhRElKGdRqNdXneB5WelwAMjAwICuVilfwvFARVQg08MELkzeTgITgrCMPtrHbBHW3nHOIHFAgBgl23MQCNi3AxGWMBJUXnrTWGxVEhUKh4I2NjanD1wM9OuyA+L4vx8bGlBKiIKQsg6n6lfdGb9swYV8B4qxz+YAt6/ScM/LjAoDMwcEKbrJEsKzAxgOsgiJv+KKXj3xUCBEqKb1arSY8zzvsXHJYdYjv+2J6etorhmFBSVkmEgOXfTB694YJfm02yB3lHUvZl/x7/htRT3fkuqVvYxCYBdgqgCXACrA+AuGvPXZ1+Msr72xuBlHaaDTMAziUvzE6bBxCRJTFp5SQMiQS5c+8O3rt9Gr7aguGFQTu1xeUiS7BbqP8Ez3RteJ8d5wJYGSfwgLS9q4hmI6bCC4QRIEg8latWiUOty45bHJTCEHDw8PSkzKQQOE5p+i1x22wb7QAgQSIJCAEAAaxBdig64R0xzD1jvV1I4PAxNk+g4WLtkBaMFuQNe56llHwsQlEgRLC8zxP+r5v4jg+bFxyWDgk5w4ppRJEHoiK73h18pdCocIkACkB5YG9EjgYAAdVsF8ClA9IsZJrqI9jiB0QZJ2o6ttyriBpAKUBqQFh4CtaffxkOEhESkopS6XSYeWQwyayfN8nJaUiIXylqFCt4AQGAMFgIcDSA7wCUBgAl1YB5UlwaRwIBwDfd9pP8koR1ie6uCuu0ANNWEAatwnjgAOLN50z+Hwi8qUQ0vf9w2roHK6bU7lcFiCSBPh/8fro6UJyuV/2O30gAVUABTWgvBqoTgOVNUB5lQPG8zKrCl2OyU3d3p2yTTAo1yHSAEI7gATjqNXyAhApQaQqlcph1SOHTYdIKUmQM1RPOFo/h/M+IAZDA5RvFhACpEKQCoGgBqQVIAqBaAFIGoCJAWuzgCODQX2gUE/nCAbYOu6Q+adGoZROA+QJIiGlJM/zKEmSw6JHDguHKKUgpaTMlZPVEm9wvzAYTgcwYjB3wLYDIHYdLBUQDADhBFCaAkqrgXAI8IuAkmCBbHPiCkCX2yjXI2T7RJcF/BgibBcvONtOgEgKIUhK+f8eh+RsXSwWSQiBNE0RxzFwCPluay25kQwHiWAF4QavIwasBpsWoBWsLkCoAmALIOEBKgRopOd/CAGOCUAbMAa9q2TmV78IEwzAAsYCXgLyDYSXgMlm1h2RUofPaX/Id65UKiIIAjEwMCAD3xdSKcHMJIhgrLXGGE6SxDSbTdtut22r1bofQNa63BABDMscJdgbBLyJBKF3JoM5BXQdSCVYKkB4ABFIFgEZAN6gA0UEgPDAYh6cNMHGAMyAJfeZO5Q5CQsoA8g2IAyYTHzZVf4+ZkvGmMMa+D1kQDzPo8HBQTk2NuYrIXyS0heAT4DyFITW4CwppIuFQlopl1OtddrudHSz2dQLCwsr8t3syELA7Nonb6pVcVZP9nMGDIM5BtJlWCEgum640ylQISA9QBSyz4xj4gZgLEgwYIFcP/XcFQa81AFDFmnKc4TAELMlIm61WocNkUMCREoppqenVTEMQyVluRSIygtO4enXPMv83ugAzvEUj4KQtmPcu2cRP7jkB/LrN90l9803ZDPw/ahaqUSjo6PJ7t279fLysiYiJEliA9+3QgjzPy8uXP6vH47fQaQIbMFsQLlIYwbbCEgXYYWEkAFIBmBDIOEDJAFvwIkykhlgDM5AgaTetchxIAkGyDjLixjtNraBrbZE5sGKJIiIhBCU7SPnJmbmPFX8SOjXAkJEtGrVKjk4OOj7nhcqKatnHovpv32d/pLvYRUTBIhhnWnphSGO3VDkY99/oX6LZW42I9z62W97f3vZj9R9Uoj2uunpTpwkMTOnaZoyM2swJ3dvV0upMfu9oDAOWJCNwaxBbMFMcMO8A5glwBRhUwLZKqCKIBE6USbLoCDjICaANZC0wf19lOkcJseJ+alzy+LnADSsNWmaWqzMR+b6UgwPD9PQ0JAAIKSURETkCl/AWmuzsLBgl5aWHpHMe8DgYrValZOTk97Q4GDoK1WRQg7++e/Y577pReZLUqEGcnYMZ77DAQE9EgJBEPD06U8yr3rN8/Tzj5nmpatv9fYrKYXv++RGK5MvpQSR9+JnyaOqA+VjSAVZyMQAsC6KC8b22xRqq7XrK7aZUwd3MxLuPxSApJ/ZjhawLRci6QtAchYJ7uZPAPOpf/Pfd88OsS/ROpqfn0/zZBURiZGRETkxMeGtWrXKq1arQeB5QTY4C55Soee+e77nqXKlIgYGBoiIEEXRowdIuVyWa9asKZTDsKykGhyq0Pgfnmuf8bIz7CdIwO+a9ivyFNzN4JHoNzUhfJ9H10/hvN85F09fv8abvfpmzPueImIQE0hKoXbMiM3PO2fw5cKreJBeZq4aEBmYBLj7ygImnxwhamjMbTUoj9oVI4EgMpHlgWQBgAbrOshGDsReJrGXJyFGvUk//cA/BF9k5laaplGqtWm1WhgbG1Pj4+NqcHDQL/h+wVOq6ElZElKWhBBlT8nyn/0389Q/fIl9/unHoXbjnXLBWiGUUlQslVAsFlGv1x8ys9xPZFWrVTk1NVUoBEHltI2Y+otX6veNDPC5JBCAMzs/63g+CBhdL7s//E0EEoRSxT/phc8Z/PwpZwx988vfiD7xpct2bIGgFJbNDbfx/v0L4fcnpqq/BWiwUCDNYMMgESPepTB3t0J5MsFN/5rinHcuozJBuOpjM9hw5iqsf8YaEDFABWd1yaJT+mkdgHZNIwDoZWqtRfOy73ofAbgjhEi0MWZsbIzK5bIfBIGnpPQlUUBCFAgUvuM18QlPPdqePVTlEz1FqwOP1sASNk4wvvlhe+sPfyb+9m8ukTcLIVqiXI7Wr18f79+/XzcajUNOD6/gkGKxSFNTU17oeWUh5fDn32q+OFjms4iguqHvPvbvzz1Q9jsdJLvnOsLZ/ywkygPVTU972vRvP+XkycUf/mjPjkQbECDu3WbuOvd5614svVKBhHRAQ0OqBO17PCzf62P85AR2TmHPLRarTtFobrXYfuUc1j93CCRcQwgMtm1AL4NNA070IcscMoSz5MxNd8gPXfTZwtVM1Gy2WgkAeEr5vu+HnlJFSVQphmLwzRekp3zwD+OLTtpk3zpQwcmeR5NS0gBnwTICwZe0atMUv/yMY9G4/CZ5L0BQnodSqUSe51Ecx2ztg+OyApDh4WGvWqmESqnap36f/9u6MT4f5PISlAHhMnSZ+ShyYFYmiA6WanVtt2AbgXUDRMafmqo9+/wLjjt767bW9dt3NKKZfUnypOPG69PrRp4J4ZLgDuAUxVIMvUVhaGMDfkUhusfH0EkxfCGgtwGrziqChHBtsSlY18HpHKAbTt8QQwinkwA2N9/hfeQdHyn9u9a6abROlJRUKpc9MBellBXfo4HzzjIbP/r2+MOnHGfe5ns0ARCY3QamLEXjREP2qGK8xmf91mlm3fd/rm7oxMRKSvJ9n6oDA4jjGA8WkukCUi6Xxfj4eKHgeeVVg2LV219kPkMCXpcjsLLDSbjr9nOIAylrncijrv3A5H5GCqRLYNOA73uj577w6NdFMV132+2zS1f+YPfWF5y7fvXAQOnI2762E2mHUJsK4Q21Ua4vwl9ahDqxAHF3Ad5UgnSLQKkoUTlRAaQANmDTButFcLIfxHEGhgsuEjEu/U74lvd/sngFw7YZlGbDyRdEJSJRPe4IO/nZv25/7Hmnm/cUAqx1KRf3MJwDwNSnQqnrdhKAUoBNLz9Tv+iyH3vftAYklRJSSqpWqwjDkJeXlx+QVaTrVKL169f7oe+XhZBDn/hd80fjNZye37Eb4si5JB8OeStyrsmLCXKLJvuN78dBDCILsi0w1zG3OcaZZ60570nHDy5/9/t7t1x3w96f/9Z5R541srZaveXjP8f4iePwKwpiMoK8ZxF2UwnlyjJ8GcMfJZQ6TYgjS64tnIB1AxzvAUwTFKUQCiDJMIYbH/hU+dWXfCP4hYXtgMgQCQFC4CmvEgQ8+PVPNf/+gnOTPy8WsI6t6CvMoy4oefLSWXjZQMzGfS6elcTAa56lX/nKZ9iTA0X33bZVNgURpFIspXxA51MSEW3YsMErhWFZKVV7+el8/EtPtRdxDvtB9UFPf+RFB/1FBYTe+Sz6/3tAoE8w4s0Wy1vquPvS3XJihE5//vmjdMlle2/9xS8Xrz7vJUecK7bvC/Z8bw8qGwfhDwOImkBkYNcG8Ha2wdMK3o552CNqQC4S03nANEBkoJY0uCIws09c+aYPVt92zIz/5tTiZ/sSbpBLjoWbNvDYP32w/p43vzr6q1IRm8BC5smUPB8PUF+WmPo6H13+cM+dI8OQgsKCjw0nH2lf9coz7RHf/Zm6JtHSSKVsvV4/aKW+rFarcnRkpOApVf3Qa/iFF5yJ/yWULMGpxgP0AnU7P1fetKLD+zmg73+ir/Hdsh43tNSgRnV9iolTJGhnnWp75k54zoXV4NOfXbzxlp/PXXn+u097RmVuWzkcSCDGSmDVhtzZhJ0sQCymsMM+5O4OzPoKXNCwBTZNEFmIVgpOZPvau7z/9ft/PvCZdgPt547TB1YHVLm5QT99/jOTtR9+Z/NNr3tp54MDFTqJQD4bkTmjK7kC+RjKer4LQq//c3T6DiI/S4Qejn7RKfaIS66S35NSmmKpZBqNhj1Q0cuJiQkvLBaLf/EKOuUFTxEXS98vQ3mZo8UuNNAd1X06o48ruiU56IHRS7HmSj+X4/lQyomcdaYSFI4glBb20tjy3HGnvdhXn7kkufE7V+664hVvPebU0i+vG+SJGrgIyJk6zEQAkTAQSNBCAjsZgmEA2wHBKXG5pYlbZgc//faLwv9gcLKhguJZq+l3/TV87x/9ydJpL31u9IFalU8iyMApa5HF0DJ9kacc+X4GZo8j+vRH93n7nzE/nwgFDxvXj+GWq34hd4LIaK3NgRWTQilFAhDHrcXJ5AcKQQgKSkChDPghIGUvFdodAStv2BWixL3D3D9KnKmZ10+JbqrVnc15Ysl2oE8bBApMT94/8zsf/7P6y+bm28kX/2vPp8ym9UbcvRVQEnZ1CNnUsKMehGGgogCdAhwBZMFk0Wza7QwVfe2a8IcgmFCRes9J8mOjo/Ce+/vzr1i/Vr+aJBVsBkIW0nTtQV/UmQ8YP7xyh7pVFyulD/UqWwDZlQx02ib7VgKVfCmD0dFRr1gsrshJCWOMZWbzrVvEVVYFEQUlICyDwjIorID8EM4n6KaP+v7NPeXd3xg4ruhV6uSAAGmH8KsrAuy8VSGNs6fNKxEsgdlAP7UKrPLpzHjuD9/12saZX/jynnt2FirXIhAQs8sOkHkNGwiQIHBJuYxhVuCQpNzafPHy5XNp4Uc/uM7MFgsI3vtGfs764+VTjvy9BVCRYCFhIcCZWZ8DkAc085HihFa25QOpOw7zwGJvA/f+3i1j7UoXRhBgfSmkCgkReJ7nDQ8Py/6UsYzjmAZqNXHXThEPDoZ3PumYgZciKANeABYCsFn5DUy3QSRxfwcw54a+vLhTFX2lnAQIj1Egwr7vF3HfNQEqWEZhnVx5IQnYMR8oShzHzWdQSf7yon+xl7/idYXnBfuXCmZUId5lIUcFBHuAYXCBYBXDaNavf2f1tX9w0vwfX7F36HO3b1HL//7Pyx894cjwtfLoBYIHAKInjkBu2olQrvH9nNEfdKCe4s5NXRCc48/Uj2HXqun6bH06R4JKLzvFnviVn8jL2cJIpYxSyjSbTQYAqbVGpVKB53m44c5kXsO78aknj7+UvNDdk40DA7YHSqbdaAUY/aZtbzStLIJ2T+gPW4yekmB8vUGZWvDvmAe1EvBg4Mp8mNzIrUrwgKKnDHSeWQzsjhu2yKtPOpWfJZYMbrpkEPVZgqgINGYEwjGDlIB7t9H3v3BZePUbXha/+ns7Sld87K/rnx5kscmETEzaNYSdz9Kuh0iSYQQDYxCyChLK6e8s/J8/Wn+RZJ86z7ihB2zXg+4lXrrX6F6NgUBh8ryn8MRXrhU/BEhLpczCwoLNxiKQpqkthCErKe1td3UW986ba575zOnzhCCvd7kMFDLoL7c50DOnPsssB4Jz88QyxJ1LoPkYpAA5JcATPux0CVAC3o4WqKXBBQlWGauFBFSFPHY0fVprCdv3JOKusCOPH5sSGF2VApKQzvkIJhPUY1v/o3cN/NXrjpjduO40f/Lpz0tfXWjxEPsSxtfucSmATYuYubGIX1ym4A9NY3jjWpA34PIrTACngDUQbPsKYQ5U4TkQIjOLhftq+2HoWWtZ5MgBY4lKAY71Ja68+T4xy4C21tpOp8MSAJIkQRzHtlgqGamkvW9rq1GpFX91/PGjLwSxACyIDQiOW/LQd+6Fd62qnFG6sjb7MS86kAReVXBJo9kI8t465ELsRM6QB7O2CAQCspFCRhakBKxHQEBY2h/IcaYTI8bWxuagsvbUYrUQLUGUUlQqRaShxt1b7a1PHmR17vTSK8OnFI/3SQSiTdC1EBA+iAogWcPuzzPaOxSOesXRmHr6ESBZBSh0D2ATwMYgk4DY9sQWHwAGKANYZqD0OqSbNc44hxiZfsz1pDt3wyhPzdfpR/ftpZaQUi8uLnI3dJIkCWutbaFQsFIp89ObZmfPOnudGhktnQRAOJGlsyGQVwj2eLoHRAYQE8AKbKXbl9zlFC4p8HgBdroEriiIyELuiyFnHeeYmgJXJKRhKCPBQiIY0yiUE1qdxkfrycK26vzucRsOwXiEjleD8YjvuTW56VkvFS9Ve+RkMjiKYr0Ju3qVS2RRCEIIFUv4UQGrX30MilNDAHkgSBAbsI0B0wZ0G2RiEGzPreiWseQPrHobpMvJ5KOya3Tl5lsfh5h8nxAorDtmCstf/jGuT9JULy4umhXBxSiKuN1u22q1aiVb+/Vvbb/9aU+bTMZXVU4hsOyFrrkLTM8h5G74BEyA9sGpD+gMFJArdhYuX241QSgAgQTXFOx4AB4NAEGQLQtRNwADkRXY9cMqBoeKwLBAGqYYaNrxhdVrcb0OMVUtYUuskZbXUzFYPmZ0rFJQ4RSKsg3URoHqGMAKIk6gojZQGofaOASSefCDARsDugWkdXBaB+um4xLbAyTnEIIARFZwIX2APPcduaWTgWI5M8h6vgwsAYbAWYoVTMmuefrif/yUfhUnSbq4uGjvl6BK05SXlpZsdXDQSCnNNy7f/qtjjhnfN71u6CwI4XhT5LrCZsq+Nz+DQID2YKMQSApAGoCNAiCw7Ts+7v52AXd9v4A7rgiw7z6J9RtbPVHAAHwBLkvwoIKtCPj7UgyvNRBpC3K3BQ8fg3/t1PA0vRcbh0IkXglWGUSigkZzGYXUYODIk9G++U7s2L8Wg2t9yL33ghTBDKwBk4ZJEwgyrojbJoDpZNHhJbBeBnQbME4adONWDNfhQjldIwNABCDhg4WXVcRkEWoml9XMJTdnOsgCbITWmppLLbr2E9+Wv/vhr9NNxpgoTdODAwK4Mp3l5WVbGxy0ksh8/6rdW0dGq3cd+6Tx87oZOmKXHmXtAoW5CLMK3CkBnRI4Dh0gVoJYoFRiDI0RBgeBsiJ4KWFiqgVaTCGXUohFDdHQEE0L0WTIiGErErrISASDowQy0XjyEGG5OAKfEgR+FX5QQ7uzB5HQGGgbyMXt8I88HSMTbYhdv4Sd3ABT8DF/Rx0//sgSRo5JEVRdBTzbGGw6gG5k3NECbOSsrD6pTEQZZxQAWQDJEFAFcAaKK7JQjoM4N4nZOchdU5pw+1a6+NUf99/xhR/Rf9y1i/cZYzpxksQ7d+7UWmt+wJy6MYYbjYYtVypGKmV+ct2ePYVC4eYTT5p8CYiITASYDoRNQNBdqw9WgpMC0C6DoxDQCrACsBIi9OAPKpSnFEaOFVh1vAAXy+ByCbZchCkXYYoB0oKHOCBEijF3c4jt1xUwWGsDgUTDD6Akw1cCyh8ASQ+eP4ZAR6ikGiEnuG17BauaM1CDAnb1CGA7iO8Gtn21hU3nJ6itd/l6WJ2Jq46LgdmO+25zZzAb3SKfHhG4AnCvBKiSA0UWXMpYeCDKfBnqBeTdVAoHClsyH7jUe+/uBd7P4LphbnWiKNq1a1fa6XR6Zu8Dkdaa4zi2xWLRSCnNTT/bP7+4ZK4549TRFwtd90g3ANtx7El5epdgoQDtg1LfgcGUfTpgYGTfpwAbgtECOgUSw4iNQWQ0Eq2BsQjhuhiixKAC45bWICKhIVQKyAhKJZCW4EUEHymkKmKp7mHypBJAdcjOMgQTOne0MPr8FkprM1Fkc0CSTGzFbstETTeIKITrpi5XlACvCKh8CwBZAIQPCJmd7+KADlB2zjUDnQSbP/p1dTEzLxlrm0maRjMzM2mz2eyWWz7olLYkSbjVapliqWQ9Ke2v7llqTE8Wdh0xET+LkmVJJgKIu2F2qxjwXGUgE4G0AkzOJQJJx6KzbNBYMNh1n8aebQYj4RxkXIeMm/CTNgKdoKIsKj6B9odobC4ikIzSOOO29hAK0PApRkloKMuwzQbE7BLaqojbF5qY902jtm/n7UG5M8Sh9rRswZuOIUPbjW+4WJtxnWVT53tk7nYeZssLJ0gGGRhlkFcGvHIGTAmQISADkPQyi0v05Bz3JhuRNZhbpqsuu1ZcaaxtxEnS2b9/f7q0tGT6+/uQ5hhqraG1NqFzHvnqa+dnXngmVg/4zWNhE+Ri0xlTjtkpd1IsgbUEGwFrgaX75rGwrYmlPSlasxrNWYPakTFaAaFTIaTjQLCGQEMELgPeKo2wwljeXEC8m3HS8DJqJaCoPKTGg9YJAr+M+bgOs3Mf4vIIvnY53v+Rz/iXzDXl9aeeHJ8liQv9fkEeo3KixCLz2JzeoDzyIUCkQDLIKiRLIK8M8ioODFUCsop8Er5T9pQJKs44kA1grQPFGFx1O33ix3fSfcaYdieK4pmZGXNgXx/ypM84jpGmqS0Wi1ZKwZd9N77pgmdFJwcBT0IwrIBLIWoFahfAzSK4FcAkEjYRSFMg0RZU9uCP+wjWKhQHNQY2JQiOTjC8MUVphFEoZsooBqgNiFmGH1uUxy1oUIACwg3tGu7reBgNPAxQiCUZYJkCbGMf+62NztdLR59zWgP/dW3h1tFRu7BuSp+OPKiwInrbi9L2UhjOoXW1Xn4mqhwYjkMyQGRphahyV2UHgNWA1SBjQFaDjAasQatjr//Wz+St2tr23NxcerDFCh7SdITl5WU7s2dPkmjdMNbOvegd4esXW7jGCqRMSK1BCuMsxjRhxB1CpyHQaDHqUYqlpINFbqPuN1DcuBdrX7wf0+fUMTBi0din0NwmIO6MoH7ahvxVAlpmmDGFZLKAe34wCFMYRjI0ijO8Ds6oAP7yPFgWcP1CEVs64zh29QjOkzOF4gvS1d6IHPnihzqXbb23vHPPPnFtf8Q2D5n3Ij5Z3K2bZRJgkk4nkA8SmZ7wSq68SIbOBxGqC4ZzhnPvz2ZGgc040N2rGnKBmbW11tbr9QOD5NmAeBg0NDSkJlavLvieV6yUZPnodXp0qSHCOEX5H/+y+U+K5WTaLCBp+kg6EtYyKmMdDE61oQoGQjFsJLDt8zW0OkC7AzQbwBFnLGP62TG4JF2YBQSCB0IFwihQ0kFaBzr1eczfW8TqpwoUxo7H1p8lqE4NYM+19+JJ56ZIq4w4biT33i2+eez6I56x2PJ2DlVvPUF6UHmovz/U4awq9Jw3dkBAhCBZBryai3WpAUCVnbVFWUkbZ8aBToC07cpX4zaQtoCo5b4nHegkmb3gI/Kcbft5f6fTaWzZsiXJylZX0MOap97pdKyQ0ijPM0li9b5Fr7OwhKTehP7Gj7yrOqnZetRR7SePTrYLw2uaGF3fQnk4hvJtFsYmsCGU12gMrNcYOjrF5Bkxhk62oKLI0qgWAG0AABP8SURBVKYSZDyoJQsZJUBxAm01CrF3F1gw1KDArusLGH3KKlTGJ+HBw9j6OmhkEjKNQH4oa7Xk2MXGbGf5riDYeokYHDo6hl+y2Sjs6YvuqMx1DKTzKUQAEoUMmGLXzM2nRcCmYBODkg6QtNwWOxCQtB1AOgJ0ai6/md74zRvpHmNMW2udzs7O6oP17SOZsAMiYuV5zMZCSEljw7bwsfe0Lpye0M8OfNS6OtTSCl5kECgAvAkNj3oDlQGwJoglDdlKQZ4Arz4OqK6Hthb+lusRS40ZY3FUNUH5qSGgfHhhFV7ZAo0q2FsNas5CheNg66NSWRoRx+7k0COeu7kcTZ+7HHYDn9yfcOsLnWPl79TzSrpKG9YCOgbiFjhpO18m7QBJ9pnGQBpBp+nSt2+kP/6by+R11pqONibZsWPH/ZT5IwJkYGBADgwMeJ5SIQGloUE1+OF32t8+cVP0LklcylVj3vZc3zGvBCZ7ZsAStt7gY+tPPZz19P3wxkvgiWnw0CYIbwzMAvKeK5FGdexRNYzY/UDBRzByBBiZyQoBeGMgOQiIMkgMQ/kSzArWSDIbmmiO1MMkZQTeyufhPGXIffzSdejYTY+wGmxTwEQg0oCxYB0BaQvcWQLSNijtZKIrBkxq55bsD/7uq/Jvr/oF7WRrm6nW0fLysv5163M9ZECKxaJcvXq1HxYKoSSqPucZxXV/8nvqT8dq0fNhbabD8qhw/sR90iDP0mWIJcsCv7yshMUZgU3P7MA7YS24shrwxyHkkGviL66ETZexMHIkxL4tGJJwc80LIdi2ANsEbADyhwHy3cwqUYMgDx4LsBWwVsHqJrZsb+Oo9QZSZpNDmXscwOh61QCDrQaZFEACUASQBJssr2KsE0dxC9AtcFQH0ghW66TZ4l987xb6h7/7qrrRMjetNa1U60690UhmZmb0r6vAfkiA+L4v1q5dq4IgKEghqq962chxb/3vpYs9ao7AaLjpHmrlQ+VA5FySP7gFoh0edl9eRClkHPs2jcJoDaQGQKIMQuDs+Fu+C44X0DzyTMQLOzDRXgY2CmBWwta2A7YENvOozxTQWhzA5Ek+WA6hsygQDlUhlIUXMKwlGE0wKbBzdxvTU7bLrHkuvKvwbdZA0gBHIJbuHJOCKABDOEDSOFPaTcDEqDfTu973Ofmun95NOxncZOa2MSZKtI4XFxfTvXv3/lowHjIgtVpNBr7ve1KW10+Xxv/4D9Zeoni5xqkLi3BeGs8C3J3Byd1gm0spOO7gtoCoS6z/7y3IsgDJEC5BqZwXbWPgnjuB+W2ITj0fcXMJ5bn9CKsW7EvQxLFgux3gBMSEzd9LsPvWGBOfPAN3fGcfbvm3u/GaS86D8iuQysL3GQgtWBs0lw327Y8wPopunoP6/UQmNxjyIWXZ+RY6BkMBLJzjpxOwToA0Amxq//nb4r033o0tsKZhmduptXGapun27dt1p9N5QL3xsAApFotyeHhYSaIQQOWznzr101I2apxkfW5dw5FHJ7opTuSub49DwKDQInhS7EITLCFYZKHqLOC3dw6473ak57wSSRJheaaBfZe3cPrbPIg5DUxXwUkHgAGEBc9JbDyjBOhFlMqMqY0VqDBwZqzQkF4Mz4tQLHTAOkZzOcUcDEaG83b25S1yfcLW6SfLYKNBiADIHhcZ4zar8fUf0+u/ejXdyeBGam07juNodnbWNJtN/VDmvB8yIKVSiXzPUyRE8PKXHrGhXPJOQOysDTYWMA4QtoyVXEk9DukDJ5sK6AroGW7EIautasbA7XdCP/M5SHSC5mwH931hOzacQ2ASaOwIUVr18yymmSBdBsKogiOeFcEmi1i4fj/WnzaV3V45nwIelJRgTyH0JVCUaDYMrLYYHVXZlGzqtTcDxnGrztLXuQSgbn4uTXn2y9+Tb/rH/5K3stVNDbSiKEr27t2r6/X6IXHFQwaEiKhWqwkCPCIKL3zNUW+AjRVMCtapU3QmC9R1i5SyB+zmnroavesdExHIusJrIM1+EcCWfbBPOwHapuhEDSz9ZD9WT0VYf2aM+S0+fvrtEl5wct1dJSaYPYQNr6pDeAKmFaBIjDVnrXJBw7y0h122TwkAHoECATIC7bbF7t0aYyMKnsrT0AzmLB7XNYOdPMuOcTMSd9y7Q3ztT//R+/pSC3VrTSsxphNFUTIzM6Mf7hqOhzoLl4QQgoiklMIbHvKfBt0AmwRsUhcrMRpuBq1dIaq6dbLZgdyiJ84ynmAA2k0pZO1EzIZRGLKI2y10moRqZQnjv9WE8IC5nxVw/PPirqdNHuCvS7PLWHCziQ2vXQMVdpwFBgWyifOmWYNgoQS7Jw8IAgJRzNi9K0UYShQLBCUIxlpeWFI/10bskwJta1GPE5rfNy92/PBmecd3b1R7AY7Y2tgwR9qYqNlsptu3b8/XC35YdEiACCGglBJCCOV50hewAbMBTOLsbu3KZpi7CgRd07YPDzep0IFABBeIIwAsADKZvCdYIugkQtLW0HWNVWe1ICQjrSvQXg+Tr2h3xUoXGHZ1lVJGELUlQAdwoToFtglg2mATOUvJGkgBBEpAgKEEI1CENAUadYZlC2ZQu62H3vW/yx/YvyD3kaAmESKbrZwNNtq6lbTTOI7Tffv2mUaj8YhXHTgkQMIwzGpYIKQkj2AVjAZbm4GSgvt9D0Z3sr5DgnsKk3rVlYDrUMoTz2y6ClOnFkmcYHRqGVJZWJbgBQ+Tp6RgI5xVuiLm4eQ6Fdz8EFCQge/1LdMRgU2CvBBOCIInAOm5T6vYrbqcdWmtjHWfelfnT8//s9IbAWrGcdwSUqbaGKO1tvmKFXNzc/Z+ZewPkx4UECKiIAhARIIAJQgemKVL7OhMkeueV5tbVP2UdboriM/i39zzUdza+pwBZ8CGwdqCtUDgaWdOW4JaZaBGLKB7lfnU1VGZQLQMMjGAZhay8VyYw3ayrGACGOOsWksQTBAE5ygS9Wk5d8XJEZxSLJBsR1anxsRxux3v3buXoyji7moUjyIdUvhduSlZgkFSCVKCoJz1YbOMG7tQgs1TtZRFTbNRy8jWCuOuU8h5FZHNlKftv56BYAOJ1DFdTMCyAO9W4IbsclvOWPmsprwgjXQKpE03AzddztZLaWW5c9deMgSYrL3WKXwpJJQQUILcpyR4kryL/zJ6g/KUCMMQlUrFttttba19RLriAfv6UE4KgoAIkETwzj57aorYeNa6bBiM7fofXasqs2l7s62odxh5hiiPufYf4kykWUgwPAJ2bVVotxnDDYWBqgCFOnPmegpqBT8yu3UVOXZmK6msYlBnm3FAdD1zZDrsAMOw7xZTo/zbxuiL0iSlmT17HlZHHyodCoeQ53lCCKEAUq+/8Jg3cC6udP6AOXe4Uefqs90+GQJlRR45V/RvfRX+Gfc40aaIoaSFsIxOZODFAnmleffcA7iknxvJGpBJAB2DMmUOY7LfDvwvMo5GX8ln7zcpMLxmlD12EvwAefzo0oNyiBACvu8TAHnC8cPV8dHgLG433APaNBMB6Jq6DLjlGZDVNQnK1kbMr5gNvZ5bsiLomF8ls4+gBMMTjCCRgO4ZDSv+R/3A5pFb9Hqe+3b7On7FrXNQV8xNA5iZ6y36STtGytbaR2OBmV9HDwpIGIYEQBCRWDVeLEO7OD900vM/uiOXugVmIn9U2UOqZxT1OYz9fQD0eijnHssIUoLQtLKStQ/QFf/POza/Z257O78OlFnmzq6glWOjCyjAmYk+3xA3n/fuwtst2xREttFoHF5A+kYEhQWpnJnbcaCkMdgw8uWAuiIDQN/c4fzv/U/do3wwd5kj27HsQkmWUeioTO5noFjHebkWyv9K2T36Qeg9SHbtrt6g3NjruwJ6oGdV+8029sIxCv8m3m91qEUODGaOY63ZaHDSAacdF+m0mRgw6MrnFTrhgNhP//S1FQvrrugsZGA4FeUnnpvsA3b3ySw1d6+V8v7+Vhf6wMwB690njxqsvIa7JhvCRA1nMEERkZBCiHK5/Oj0/APQgwISRZHjEiKzZetyHSZ2qcu0A9KZxWKp10EH+iA51+Ry21KfAsUBAPSWruCsEMFagm+Eq/zPKus5B72rmHPTOY8/uQpzNsJt1n3vTbzPuYnyvSw1m+31geJJDH/tL6J3EuBLKWUQBA+pUueh0oNenJk5jmNjrdX33Fdf3rWz/nXoDpBEWZbTKdF82nBvsl1fpx/EOjo4p6ALEmcK2DorBxRkcxvzImimHqcc8MmGwNpZe64Ozt2HV3Bp3l5k4qtvKPVZXmyBqWGc/8JT7ZgQQhWLxcd0Xd9DAqTT6VhjbWqZoze/766Pm3arw7mpe6DpuuLPB4ByPzGF+4malZzD2LdIt6RMsxRYkOoFJu9n9lpXyeLCKoTuOlL58QO5E9n/u9aUO7RyxlR2XYYYHuCKAGS+vN9jRYfEfvV63WpjUgDR3nm93Fxu3peP+nzErqAuV6ArPu7X2X2W2QqAQGAmvdQUt/3nT/z3vvWT5b9iD4uiwCA/m9HbvV8OqkD3NRQss43A1s225axNuV7q3g89TqEDBwdW7HOjLQwT0WO9YukheeqtVovjONa+5yVEor19t/3+cWvp+L65n45ys/FAS6o/G9d/cv6dAGPRSQ3mZ5fopv/zHe/zV9wkdzOYmLkgitym0AI+54XlPZEDAUI+vUy4TN6Kml33nYH+6p/+YEG3uXkMtHss4yBrYTfPUCvL4TymHHJIgDAzLy0tmUIQJFKIzhv+t3fJVR9KXxVKXtU7qf8fGSh9He5MWwKYWTPaqaaFegdb9i7SHT+8VV1/6Y/lZmsRwy2JHBmjUyIhiajSFrxlOOQTETBYcjfb6MIcBDdzKZvrJyUAt1w5WQOGRl7Sw/2TZ/KWCqzgCuJspdEVvgzxXJ1SZstEBxXOjxodcgp3cXGRh4aG0sDzIpLU+v1Pqgsvfmv6b77C0AoWBzI8qLefgcMAfrZZ/vOf/Iv3b0mKFgMxsU0BpAyrHVZIrLVporX1lfIECbp7nq5au87+NpRT7O6KDmmGcBOFSboJM5CAEoANsnBJAlAKzjV81yt0bWODHrt09RKtcJkIEOvH2N81i8d8keVDBsRaaxcWFozv+3FBiObmvWI/gPh+YPTvE5yuyBafuX2H+PS7P+ddHKe8xMyd/D22AIwxxgIwqdam0WjYkZERJikNAf5Fl6przj4l3ecpjKPv0i4omGdXsrSrkHCcQmBSIOGBTQLSEcDaJdGs7UVWxEHanmPG3UOcaqSW+fCHTvqpXq/b0dHRxFjbkZKWl1u4drSKVzLD0MHqhLNRaC06d8+If33HZ9X/aXTsgnVVfEmSptoYYxuNBltrbRRF6HQ6nC9FHgSBrlWrUaOjGvfN0MXHruP3dCtaQA5o7v9Et8DCvaWtfw0GAUYC4gTgPH8DlzqmvtP62t4FhZFu3YcmAPtYvzXhIRVbW2u50+mgVCqREsL++/Xq6rk6feOj/+l9LjG4ed0oJgo+VqHv0VoJ7nvLv3iv++cr5Q+j2CwY5ma70+nMLywkO3fuTBcXF2273bbtdtsmSdJdJ77ZbKLZbPJArQYpJX3zOu+uc081pWqJT0S+RF1uYXVdu956UXlRN9DbJ4hueKWbGry/RdX7DoAYfNcu8aEvXY0bEq079Xr9MX1/7kOuftdaIwxDK6Q0AJm7ZsRiK+L2TZvl7i9do644aQPPjVR4oxSodBK6612fV3/w8220i5mXEmOacRxHu3fvvt9UroNRhg0XwtAKEuayq7wbx2q4edUgj2TePUtwCJvb0m5+H9EB1ny/E4jcSnNgWMPp3DLdsmOOrlFEaaAwRJnkYEa81MJ3Xv4ReZFlbnaiKN61a9dBq9YfLXpYJlz2Sgeanp5WnucpTykl3eL8AYQoCMB/+3l2w8e+Je5l5sgyt1OtO/Pz88mhlFMeeK+JiQk5MDDg+55XkEQhCRECVBSE0jf+Kvqb0UGcTSREPjkT0u/NiO0WUrOrAbDG5XGyEqZ/uYL+5LM/FDczKCJmEygWF55jp6sl9v79OvmrbfuxZIxpRXHc3rN3b3IoA+mR0COyqTObnAYGBmhiYkIJITwphBLO3AEDVhuTJkmSbt++Xcdx/LBGV5bXF2vWrMkHgK+EKBBRCBKVT78lueCpm+x7iIQAZystSPcKi644y0VUX7Uh6xRf/Qn+4O++Ln8MNi3OipHYeafOyMjKQXfv3p00Go3HFAzgEQLST0opCoKAarWaLJVKQghBxhg7OztrO52OfTRekS2EoDAMxfDwsCyXy8pTypdCFKUQlZecYY98+8v0x4sBjswKZEBCZctfyJ7eyLiEjYFJdf3cD8qn15tmLjamZa3VNl+WiYittbbZbNrZ2Vnzm3rF92PidVJPoz7o23YeLlWrVTE8PKxKxaLvK1UQQpRWD9HQW16in3n2k+z7lcTgCmUvPAACjbbdXPHtBlhDu+fsP73sw+JDqbX1VqvV2bNnj3GVLK5b0jRlrfVj9gwHo8fy1auP6UPEccxLS0vGMhuhlJFC6GYsOlfdKrZ85Rr15TXDfLuvsEiANhrL9Ya57dbN/Lk3fBIfO/dEU4hTe+tfXyo+unOelzpRFG3evDlN09RqrTlNU07T9FF5H8hDpcc0LvObIt/3aWRkRGWzujwlZUBEPgEeiPJJiwwim5XumMwpjZM0jbZt25Ye6nSBx5r+vwAkJymlmJycFEEQKN/3pZRSEnPuiLiQo7VMgDVuBTeTTRl4XIAB/H8GSE6ZWS6GhobI931SSiGKIs7fJNfpdJCFan6j+uEJggPncL8B+gl6gp6gJ+gJeoJ+E/R/ARCgLJ2rzMCEAAAAAElFTkSuQmCC\'/>\";\r\n            resetFlake(flake);\r\n            flakes.push(flake);\r\n            field.appendChild(flake);\r\n            if (i++ <= MAX_FLAKES) {\r\n                setTimeout(addFlake, Math.ceil(Math.random() * 300) + 100);\r\n            }\r\n        };\r\n        addFlake();\r\n        updatePositions();\r\n    }\r\n    ready(appendSnow);\r\n</script>', '', '', '', '', 'sandbox', '', '', '', '', 'QUATET NAP', 10000, 50000000, '1x00000000000000000000AA', '1x0000000000000000000000000000000AA', 1, 'smtp.gmail.com', '587', 'tls', '2026-04-26 08:01:58', '2026-04-26 20:40:32', NULL, 30000, 500000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `money` int NOT NULL DEFAULT '0',
  `level` int NOT NULL DEFAULT '0',
  `active` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'true',
  `ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ban` int NOT NULL DEFAULT '0',
  `lydo_ban` text COLLATE utf8mb4_unicode_ci,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `money`, `level`, `active`, `ip`, `ban`, `lydo_ban`, `token`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'vohoangnam2006.vn@gmail.com', NULL, '$2y$12$snPjbiiaxqLaVspABDUEveoLmlEG7caq7QboDnUTirK.7N3HFWfKm', 10000000, 9, 'true', '127.0.0.1', 0, NULL, NULL, NULL, '2026-04-26 08:01:58', '2026-04-26 09:04:11');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2026-04-26 08:53:03', '2026-04-26 08:53:03'),
(2, 1, 2, '2026-04-26 08:53:05', '2026-04-26 08:53:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `deposits`
--
ALTER TABLE `deposits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `deposits_deposit_code_unique` (`deposit_code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `ip_blocked`
--
ALTER TABLE `ip_blocked`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_blocked_ip_address_unique` (`ip_address`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sepay_webhook_logs`
--
ALTER TABLE `sepay_webhook_logs`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `deposits`
--
ALTER TABLE `deposits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ip_blocked`
--
ALTER TABLE `ip_blocked`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sepay_webhook_logs`
--
ALTER TABLE `sepay_webhook_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
