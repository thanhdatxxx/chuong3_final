-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 10:56 AM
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
-- Database: `finalchuong3`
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
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `slug`, `price`, `description`, `image_path`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Lập trình PHP cơ bản', 'lap-trinh-php-co-ban', 1200000.00, 'Học viên làm quen cú pháp, biến, hàm và luồng xử lý cơ bản bằng ví dụ dễ hiểu.', 'courses/xYMYvPCoHgpYalifFNyfs41glLtoCjFaTvVm5K1k.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:33:06', NULL),
(2, 'Xây dựng website với Laravel', 'xay-dung-website-voi-laravel', 2500000.00, 'Khóa học tập trung vào route, controller, view và cách tổ chức ứng dụng theo mô hình MVC.', 'courses/N3qJRVvWLwrBxkUedcKq1D1vnaBS0BnyxQhQGs3n.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:35:14', NULL),
(3, 'Thiết kế giao diện quản trị', 'thiet-ke-giao-dien-quan-tri', 1800000.00, 'Học cách dựng giao diện quản trị sáng, gọn và dễ theo dõi cho người dùng.', 'courses/du5q6nH2pyCqje7MoXgqwGR4lCJMWTooq88a6hgK.jpg', 'draft', '2026-04-07 00:13:44', '2026-04-07 01:35:59', NULL),
(4, 'Cơ sở dữ liệu MySQL thực hành', 'co-so-du-lieu-mysql-thuc-hanh', 1500000.00, 'Nội dung giúp hiểu cách thiết kế bảng, khóa ngoại và truy vấn dữ liệu hiệu quả.', 'courses/xW5EuifNjtlgpcA1KyOjVLdOeslDnhRGseINY03X.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:36:30', NULL),
(5, 'Quản lý dự án phần mềm', 'quan-ly-du-an-phan-mem', 2200000.00, 'Khóa học hướng dẫn cách chia việc, theo dõi tiến độ và kiểm soát phạm vi dự án.', 'courses/Ee94gqNPIOI4kZIh00ho7SSQqeZNUCMXXMZsCt9o.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:37:50', NULL),
(6, 'Thực hành API RESTful', 'thuc-hanh-api-restful', 2700000.00, 'Học viên sẽ tạo API, trả dữ liệu JSON và xử lý phản hồi chuẩn cho ứng dụng web.', 'courses/kUFVjD7OiBDG5qLSJsjUAZPc778ZyKpCIkFX2PPP.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:38:32', NULL),
(7, 'Kiểm thử ứng dụng web', 'kiem-thu-ung-dung-web', 1600000.00, 'Chuyên đề giới thiệu cách kiểm thử chức năng, tìm lỗi và xác nhận kết quả mong đợi.', 'courses/YTT1ZlW5vrjacxzgRUTMadWeT9pReRyalQkG4xUV.webp', 'draft', '2026-04-07 00:13:44', '2026-04-07 01:39:01', NULL),
(8, 'Bảo mật ứng dụng web', 'bao-mat-ung-dung-web', 2400000.00, 'Nội dung tập trung vào xác thực, phân quyền và các nguyên tắc bảo vệ dữ liệu quan trọng.', 'courses/vLNQxnTGzT1USgXmbOhmcdg7Q8WZN8pGIQODE89a.webp', 'published', '2026-04-07 00:13:44', '2026-04-07 01:39:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `course_id`, `student_id`, `amount`, `enrolled_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1200000.00, '2026-03-24 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(2, 2, 2, 2500000.00, '2026-03-18 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(3, 3, 3, 1800000.00, '2026-03-12 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(4, 4, 4, 1500000.00, '2026-03-10 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(5, 5, 5, 2200000.00, '2026-03-08 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(6, 6, 6, 2700000.00, '2026-03-05 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(7, 7, 7, 1600000.00, '2026-03-02 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(8, 8, 8, 2400000.00, '2026-02-28 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(9, 1, 9, 1200000.00, '2026-02-24 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(10, 2, 10, 2500000.00, '2026-02-20 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(11, 4, 11, 1500000.00, '2026-02-18 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(12, 5, 12, 2200000.00, '2026-02-15 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(13, 6, 13, 2700000.00, '2026-02-12 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(14, 8, 14, 2400000.00, '2026-02-10 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(15, 1, 15, 1200000.00, '2026-02-08 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(16, 2, 16, 2500000.00, '2026-02-06 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(17, 4, 17, 1500000.00, '2026-02-04 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(18, 5, 18, 2200000.00, '2026-02-02 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(19, 6, 19, 2700000.00, '2026-01-30 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(20, 8, 20, 2400000.00, '2026-01-28 00:13:44', '2026-04-07 00:13:44', '2026-04-07 00:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `title`, `content`, `video_url`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Giới thiệu tổng quan', 'Bài học giới thiệu mục tiêu của khóa học và các phần sẽ triển khai trong hệ thống.', 'https://www.bing.com/videos/riverview/relatedvideo?q=L%e1%ba%adp+tr%c3%acnh+PHP+c%c6%a1+b%e1%ba%a3n+Gi%e1%bb%9bi+thi%e1%bb%87u+t%e1%bb%95ng+quan&&mid=5F8891F4EB59978B09045F8891F4EB59978B0904&FORM=VCGVRP', 1, '2026-04-07 00:13:44', '2026-04-07 01:49:56'),
(2, 1, 'Cài đặt môi trường làm việc', 'Học viên chuẩn bị công cụ, trình soạn thảo và môi trường chạy dự án trước khi bắt đầu.', 'https://www.bing.com/videos/riverview/relatedvideo?q=L%e1%ba%adp+tr%c3%acnh+PHP+c%c6%a1+b%e1%ba%a3n+C%c3%a0i+%c4%91%e1%ba%b7t+m%c3%b4i+tr%c6%b0%e1%bb%9dng+l%c3%a0m+vi%e1%bb%87c&&mid=2B19BFE01BEFA613B0152B19BFE01BEFA613B015&FORM=VRDGAR', 2, '2026-04-07 00:13:44', '2026-04-07 01:50:32'),
(3, 2, 'Tạo cấu trúc dự án', 'Bài học hướng dẫn cách khởi tạo dự án và sắp xếp thư mục theo chuẩn dễ bảo trì.', 'https://www.bing.com/videos/riverview/relatedvideo?q=X%c3%a2y+d%e1%bb%b1ng+website+v%e1%bb%9bi+Laravel+%09+T%e1%ba%a1o+c%e1%ba%a5u+tr%c3%bac+d%e1%bb%b1+%c3%a1n&&mid=9ACD316B132B6247FBD49ACD316B132B6247FBD4&FORM=VRDGAR', 1, '2026-04-07 00:13:44', '2026-04-07 01:47:56'),
(4, 2, 'Xây dựng route và controller', 'Nội dung tập trung vào việc kết nối đường dẫn, controller và giao diện hiển thị.', 'https://www.bing.com/videos/riverview/relatedvideo?q=X%c3%a2y+d%e1%bb%b1ng+website+v%e1%bb%9bi+Laravel+X%c3%a2y+d%e1%bb%b1ng+route+v%c3%a0+controller&&mid=8873C09BB9C412A5B34A8873C09BB9C412A5B34A&mmscn=mtsc&aps=704&FORM=VMSOVR', 2, '2026-04-07 00:13:44', '2026-04-07 01:51:24'),
(5, 3, 'Thiết kế giao diện danh sách', 'Bài học mô tả cách dựng danh sách dữ liệu có bố cục trắng, rõ và dễ đọc.', 'https://www.bing.com/videos/riverview/relatedvideo?q=Thi%e1%ba%bft+k%e1%ba%bf+giao+di%e1%bb%87n+qu%e1%ba%a3n+tr%e1%bb%8b+Thi%e1%ba%bft+k%e1%ba%bf+giao+di%e1%bb%87n+danh+s%c3%a1ch&&mid=53FD9695CB995C13CCF653FD9695CB995C13CCF6&FORM=VCGVRP', 1, '2026-04-07 00:13:44', '2026-04-07 01:52:01'),
(6, 3, 'Tạo biểu mẫu thêm mới', 'Học viên xây dựng form nhập liệu với nhãn, nút và thông báo tiếng Việt.', 'https://video.example.com/ui-02', 2, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(7, 4, 'Tối ưu quan hệ dữ liệu', 'Phần này giúp hiểu cách liên kết bảng và truy vấn dữ liệu hiệu quả hơn.', 'https://www.bing.com/videos/riverview/relatedvideo?q=C%c6%a1+s%e1%bb%9f+d%e1%bb%af+li%e1%bb%87u+MySQL+th%e1%bb%b1c+h%c3%a0nh+T%e1%bb%91i+%c6%b0u+quan+h%e1%bb%87+d%e1%bb%af+li%e1%bb%87u&&mid=485E61044538126E3916485E61044538126E3916&FORM=VRDGAR', 1, '2026-04-07 00:13:44', '2026-04-07 01:53:55'),
(8, 4, 'Phân trang danh sách', 'Bài học trình bày cách chia dữ liệu thành nhiều trang để dễ theo dõi hơn.', 'https://www.bing.com/videos/riverview/relatedvideo?q=C%c6%a1+s%e1%bb%9f+d%e1%bb%af+li%e1%bb%87u+MySQL+th%e1%bb%b1c+h%c3%a0nh+%09+Ph%c3%a2n+trang+danh+s%c3%a1ch&&mid=485E61044538126E3916485E61044538126E3916&FORM=VRDGAR', 2, '2026-04-07 00:13:44', '2026-04-07 01:54:20'),
(9, 5, 'Quản lý học viên', 'Nội dung minh họa quy trình lưu trữ, cập nhật và tra cứu thông tin học viên.', 'https://video.example.com/project-01', 1, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(10, 5, 'Ghi danh và thanh toán', 'Học viên xem cách ghi danh khóa học và ghi nhận học phí vào hệ thống.', 'https://video.example.com/project-02', 2, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(11, 6, 'Tạo API lấy dữ liệu', 'Bài học hướng dẫn xây dựng endpoint trả dữ liệu JSON cho ứng dụng khác sử dụng.', 'https://video.example.com/api-01', 1, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(12, 6, 'Xử lý phản hồi và lỗi', 'Nội dung tập trung vào cách trả thông báo rõ ràng khi request thành công hoặc thất bại.', 'https://video.example.com/api-02', 2, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(13, 7, 'Kiểm thử chức năng', 'Bài học giới thiệu cách kiểm thử các luồng chính để phát hiện lỗi sớm.', 'https://video.example.com/test-01', 1, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(14, 7, 'Báo cáo và sửa lỗi', 'Học viên ghi nhận kết quả kiểm thử và sửa lỗi theo từng bước rõ ràng.', 'https://video.example.com/test-02', 2, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(15, 8, 'Tải tệp và ảnh minh họa', 'Nội dung hướng dẫn xử lý hình ảnh, tệp tải lên và hiển thị trong giao diện.', 'https://video.example.com/security-01', 1, '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(16, 8, 'Hoàn thiện bảo mật', 'Bài học chốt lại các nguyên tắc xác thực, phân quyền và bảo vệ dữ liệu.', 'https://video.example.com/security-02', 2, '2026-04-07 00:13:44', '2026-04-07 00:13:44');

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '2026_04_07_000500_create_sessions_table', 2);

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
('KI1dOPiRoVmnUMlNtU4FImirivniaTnAFWM2DayY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQTA2TnJsMUt5Snp6WjJWeUdlOGVzUll0QzcwODZvVUJoanFKN0JvdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1775552120);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Nguyễn Văn An', 'nguyen-van-an@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(2, 'Trần Thị Mai', 'tran-thi-mai@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(3, 'Lê Hoàng Nam', 'le-hoang-nam@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(4, 'Phạm Ngọc Anh', 'pham-ngoc-anh@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(5, 'Hoàng Minh Khoa', 'hoang-minh-khoa@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(6, 'Võ Thu Hà', 'vo-thu-ha@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(7, 'Đặng Quốc Bảo', 'dang-quoc-bao@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(8, 'Bùi Thanh Tùng', 'bui-thanh-tung@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(9, 'Ngô Mỹ Linh', 'ngo-my-linh@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(10, 'Đỗ Gia Huy', 'do-gia-huy@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(11, 'Phan Thảo Nguyên', 'phan-thao-nguyen@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(12, 'Huỳnh Tuấn Kiệt', 'huynh-tuan-kiet@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(13, 'Lý Bảo Trâm', 'ly-bao-tram@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(14, 'Nguyễn Thanh Tâm', 'nguyen-thanh-tam@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(15, 'Trịnh Quốc Khánh', 'trinh-quoc-khanh@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(16, 'Cao Minh Châu', 'cao-minh-chau@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(17, 'Vũ Đức Long', 'vu-duc-long@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(18, 'Dương Khánh Vy', 'duong-khanh-vy@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(19, 'Tạ Quốc Hưng', 'ta-quoc-hung@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44'),
(20, 'Lâm Phương Nhi', 'lam-phuong-nhi@example.com', '2026-04-07 00:13:44', '2026-04-07 00:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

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
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_slug_unique` (`slug`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enrollments_course_id_student_id_unique` (`course_id`,`student_id`),
  ADD KEY `enrollments_course_id_foreign` (`course_id`),
  ADD KEY `enrollments_student_id_foreign` (`student_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lessons_course_id_foreign` (`course_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `lessons_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
