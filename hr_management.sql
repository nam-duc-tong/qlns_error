-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 04:02 AM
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
-- Database: `hr_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` enum('present','absent','late','half_day') DEFAULT 'present',
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `status`, `check_in`, `check_out`, `notes`) VALUES
(7, 115, '2026-06-22', 'present', '05:19:24', NULL, NULL),
(8, 116, '2026-06-22', 'present', '05:28:21', NULL, NULL),
(9, 117, '2026-06-22', 'present', '06:11:19', NULL, NULL),
(10, 118, '2026-06-22', 'present', '06:21:50', NULL, NULL),
(11, 119, '2026-06-22', 'present', '06:23:06', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Phòng Hành Chính Nhân Sự', 'Phòng Hành Chính Nhân Sự', '2026-06-20 08:09:17'),
(2, 'Phòng Kỹ Thuật', 'Phòng Kỹ Thuật', '2026-06-20 08:09:17'),
(3, 'Phòng Kế Toán', 'Phòng Kế Toán', '2026-06-20 08:09:17'),
(4, 'Phòng Marketing', 'Phòng Marketing', '2026-06-20 08:09:17'),
(5, 'Phòng Khúc Xạ', 'Phòng Khúc Xạ', '2026-06-20 08:09:17'),
(6, 'Phòng Xét Nghiệm', 'Phòng Xét Nghiệm', '2026-06-20 08:09:17');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `employee_code` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `gender` enum('male','female','other') DEFAULT 'male',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `salary` decimal(12,2) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `status` enum('active','inactive','on_leave') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_code`, `fullname`, `gender`, `email`, `phone`, `address`, `department_id`, `position`, `salary`, `hire_date`, `status`, `created_at`) VALUES
(1, '\0\0\0\0\0\030', 'Tran Huu Cuong', 'male', '\0\0\0\0\0\030@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(2, '\0\0\0\0\0\02', 'Pham Van Liem', 'male', 'pham.liem@gmail.com', '02293666667', 'Ninh Giang', 1, 'Nhân viên', 5000000.00, '2026-06-16', 'inactive', '2026-06-16 09:09:22'),
(3, '\0\0\0\0\0\03', 'Lai Viet Bach', 'male', '3@company.com', '', '', NULL, 'Nhân viên', 0.00, '2026-06-16', 'inactive', '2026-06-16 09:09:22'),
(4, '\0\0\0\0\04', 'Tran Thi Nhan', 'male', '\0\0\0\0\04@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(5, '\0\0\0\0\0\05', 'Pham Thi Hong Nhung', 'male', '\0\0\0\0\0\05@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(6, '\0\0\0\0\0\06', 'Tong Thi Minh Phuong', 'male', '\0\0\0\0\0\06@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(7, '\0\0\0\0\0\011', 'Nguyen Thuy Duong', 'male', '\0\0\0\0\0\011@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(8, '\0\0\0\0\0\013', 'Pham Dinh Quang', 'male', '\0\0\0\0\0\013@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(9, '\0\0\0\0\0\014', 'Tran Viet Phuong', 'male', '\0\0\0\0\0\014@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(10, '\0\0\0\0\0\018', 'Hoang Thi Lam', 'male', '\0\0\0\0\0\018@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(11, '\0\0\0\0\07', 'Le Thi Phuong', 'male', '\0\0\0\0\07@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(12, '\0\0\0\0\0\08', 'Dinh Thi Vy', 'male', '\0\0\0\0\0\08@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(13, '\0\0\0\0\0\010', 'Nguyen Van Khoi', 'male', '\0\0\0\0\0\010@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(14, '\0\0\0\0\0\015', 'Tran Thi Nham', 'male', '\0\0\0\0\0\015@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(15, '\0\0\0\0\0\016', 'Tran Thi Hoai', 'male', '\0\0\0\0\0\016@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(16, '\0\0\0\0\0\028', 'Bui Thi Thu Hang', 'male', '\0\0\0\0\0\028@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(17, '\0\0\0\0\0\029', 'Pham Truc Quynh', 'male', '\0\0\0\0\0\029@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(18, '\0\0\0\0\021', 'Tran Thi Quynh Nhu', 'male', '\0\0\0\0\021@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(19, '\0\0\0\0\0\022', 'Nguyen Thi Sinh', 'male', '\0\0\0\0\0\022@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(20, '\0\0\0\0\023', 'Dam Thi Huong', 'male', '\0\0\0\0\023@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(21, '\0\0\0\0\0\024', 'Dinh Thi Bich', 'male', '\0\0\0\0\0\024@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(22, '\0\0\0\0\0\025', 'Trinh Thi Hong Men', 'male', '\0\0\0\0\0\025@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(23, '\0\0\0\0\0\026', 'Vu Thi Phuong Tuyet', 'male', '\0\0\0\0\0\026@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(24, '\0\0\0\0\027', 'Nguyen Thi Le Quynh', 'male', '\0\0\0\0\027@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(25, '\0\0\0\0\0\031', 'Nguyen Van Thanh', 'male', '\0\0\0\0\0\031@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(26, '\0\0\0\0\0\033', 'Vu Thi Duong', 'male', '\0\0\0\0\0\033@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(27, '\0\0\0\0\034', 'Hoang Thi Bich Hong', 'male', '\0\0\0\0\034@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(28, '\0\0\0\0\040', 'Vu Thi Thuc', 'male', '\0\0\0\0\040@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(29, '\0\0\0\0\0\035', 'Pham Van An', 'male', '\0\0\0\0\0\035@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(30, '\0\0\0\0\0\036', 'Ho Thi Mai', 'male', '\0\0\0\0\0\036@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(31, '\0\0\0\0\0\046', 'Ninh Kieu Anh', 'male', '\0\0\0\0\0\046@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(32, '\0\0\0\0\0\045', 'Ngo Thi Tuoi', 'male', '\0\0\0\0\0\045@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(33, '\0\0\0\0\0\037', 'Tran Ba Kien', 'male', '\0\0\0\0\0\037@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(34, '\0\0\0\0\0\038', 'Pham Xuan Dong', 'male', '\0\0\0\0\0\038@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(35, '\0\0\0\0\0\039', 'Tran Son Tung', 'male', '\0\0\0\0\0\039@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(36, '\0\0\0\0\0\041', 'Vu Thi Phuong', 'male', '\0\0\0\0\0\041@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(37, '\0\0\0\0\0\042', 'Le Quang Vinh', 'male', '\0\0\0\0\0\042@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(38, '\0\0\0\0\0\043', 'Vu Du Doan', 'male', '\0\0\0\0\0\043@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(39, '\0\0\0\0\0\061', 'Loi', 'male', '\0\0\0\0\0\061@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(40, '\0\0\0\0\0\068', 'Phan Thi Quyen', 'male', '\0\0\0\0\0\068@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(41, '\0\0\0\0\0\069', 'Pham Ngoc Ki Nam', 'male', '\0\0\0\0\0\069@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(42, '\0\0\0\0\070', 'Bui Thi Huyen', 'male', '\0\0\0\0\070@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(43, '\0\0\0\0\0\071', '71', 'male', '\0\0\0\0\0\071@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(44, '\0\0\0\0\0\0100', '100', 'male', '\0\0\0\0\0\0100@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(45, '\0\0\0\0\0\0101', '101', 'male', '\0\0\0\0\0\0101@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(46, '\0\0\0\0\0102', 'Pham Viet Hue', 'male', '\0\0\0\0\0102@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(47, '\0\0\0\0\0\0106', '106', 'male', '\0\0\0\0\0\0106@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(48, '\0\0\0\0\0107', 'Dao Thi Xuan', 'male', '\0\0\0\0\0107@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(49, '\0\0\0\0\0\0104', '??o Th? Huy?n Trang', 'male', '\0\0\0\0\0\0104@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(50, '\0\0\0\0\0\0103', 'Tran Hien', 'male', '\0\0\0\0\0\0103@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(51, '\0\0\0\0\0\0116', 'Khuong Phi Hung', 'male', '\0\0\0\0\0\0116@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(52, '\0\0\0\0\0111', 'Nguyen Thi Huyen Trang', 'male', '\0\0\0\0\0111@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(53, '\0\0\0\0\0112', 'Le Thi Ngoc Anh', 'male', '\0\0\0\0\0112@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(54, '\0\0\0\0\0113', 'Nguyen Thi Kieu Oanh', 'male', '\0\0\0\0\0113@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(55, '\0\0\0\0\0\0114', 'Nguyen Thi Linh', 'male', '\0\0\0\0\0\0114@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(56, '\0\0\0\0\0\0115', 'Tran Van Nguyen', 'male', '\0\0\0\0\0\0115@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(57, '\0\0\0\0\0\0117', 'Tran Khanh Toan', 'male', '\0\0\0\0\0\0117@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(58, '\0\0\0\0\0118', 'Nguyen Van Man', 'male', '\0\0\0\0\0118@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(59, '\0\0\0\0\0121', 'Mai Thu Phuong', 'male', '\0\0\0\0\0121@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(60, '\0\0\0\0\0120', 'Pham Thi Huyen Trang', 'male', '\0\0\0\0\0120@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(61, '\0\0\0\0\0\0130', 'Nguyen Thi Ngoc Anh', 'male', '\0\0\0\0\0\0130@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(62, '\0\0\0\0\0131', 'Hoang Ngoc Minh', 'male', '\0\0\0\0\0131@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(63, '\0\0\0\0\0132', 'Le Van Am', 'male', '\0\0\0\0\0132@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(64, '\0\0\0\0\0\0134', 'Nguyen Thi Luyen', 'male', '\0\0\0\0\0\0134@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(65, '\0\0\0\0\0\0110', 'Tran Van Nguyen', 'male', '\0\0\0\0\0\0110@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(66, '\0\0\0\0\0\091', 'Bui Xuan Huong', 'male', '\0\0\0\0\0\091@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(67, '\0\0\0\0\0\092', 'Nguyen Thi Minh Chiem', 'male', '\0\0\0\0\0\092@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(68, '\0\0\0\0\0\093', 'Le Ngoc Ha', 'male', '\0\0\0\0\0\093@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(69, '\0\0\0\0\0\094', 'Tran The Thai', 'male', '\0\0\0\0\0\094@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(70, '\0\0\0\0\0\095', 'Vu Thi Hong Tham', 'male', '\0\0\0\0\0\095@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(71, '\0\0\0\0\0141', 'Dinh Thi Thu Ha', 'male', '\0\0\0\0\0141@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(72, '\0\0\0\0\0\0142', 'Nguyen Phuong Anh', 'male', '\0\0\0\0\0\0142@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(73, '\0\0\0\0\0\0167', 'Phan Quoc Vuong', 'male', '\0\0\0\0\0\0167@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(74, '\0\0\0\0\096', 'Bui Phu Quy', 'male', '\0\0\0\0\096@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(75, '\0\0\0\0\097', 'Trinh Thi Phuong', 'male', '\0\0\0\0\097@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(76, '\0\0\0\0\098', 'Nguyen Khanh Hang', 'male', '\0\0\0\0\098@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(77, '\0\0\0\0\0\099', 'Nguyen Thi Mai', 'male', '\0\0\0\0\0\099@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(78, '\0\0\0\0\0164', 'Nguyen Thi Lan Huong', 'male', '\0\0\0\0\0164@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(79, '\0\0\0\0\0\0163', 'Nguyen Canh Tuan', 'male', '163@company.com', '', '', NULL, 'Nhân viên', 0.00, '2026-06-16', 'inactive', '2026-06-16 09:09:22'),
(80, '\0\0\0\0\0\0160', 'Trinh The Son', 'male', '\0\0\0\0\0\0160@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(81, '\0\0\0\0\0\0161', 'Ho Duc Loc', 'male', '\0\0\0\0\0\0161@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(82, '\0\0\0\0\0\0162', 'Ton Quang Anh', 'male', '\0\0\0\0\0\0162@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(83, '\0\0\0\0\0\0146', 'Pham Thi Dieu Huyen', 'male', '\0\0\0\0\0\0146@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(84, '\0\0\0\0\0147', 'Bui Thi Thu Hai', 'male', '\0\0\0\0\0147@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(85, '\0\0\0\0\0140', 'Nguyen Thi Thu Hien', 'male', '\0\0\0\0\0140@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(86, '\0\0\0\0\0\0145', 'Dao Ngoc Viet', 'male', '\0\0\0\0\0\0145@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(87, '\0\0\0\0\0\0149', 'Nguyen Van A', 'male', '\0\0\0\0\0\0149@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(88, '\0\0\0\0\0175', 'Nguy?n Th? V?n Anh', 'male', '\0\0\0\0\0175@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(89, '\0\0\0\0\0176', 'Bui Thi Thu Huyen', 'male', '\0\0\0\0\0176@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(90, '\0\0\0\0\0177', 'Nguyen Thi Lam', 'male', '\0\0\0\0\0177@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(91, '\0\0\0\0\0\0178', 'Trinh Thi Huyen', 'male', '\0\0\0\0\0\0178@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(92, '\0\0\0\0\0241', 'Tran Manh Cuong', 'male', '\0\0\0\0\0241@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(93, '\0\0\0\0\0\0240', 'Dinh Thi Thu Thuong', 'male', '\0\0\0\0\0\0240@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(96, '\0\0\0\0\0240', 'Tong Duc Nam', 'male', '\0\0\0\0\0240@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(97, '\0\0\0\0\0239', 'namtest', 'male', '\0\0\0\0\0239@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(99, '\0\0\0\0\0210', 'Ph?m Thu Huong', 'male', '\0\0\0\0\0210@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(100, '\0\0\0\0\0\0241', 'Dam Ha Giang', 'male', '\0\0\0\0\0\0241@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(102, '\0\0\0\0\01\01', 'Huong', 'male', '\0\0\0\0\01\01@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(103, '\0\0\0\0\09\01', 'Dunmm', 'male', '\0\0\0\0\09\01@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(105, '\0\0\0\0\012', 'Ha', 'male', '\0\0\0\0\012@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(106, '\0\0\0\0\0\017', 'Bien', 'male', '\0\0\0\0\0\017@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(107, '\0\0\0\0\019', 'Chilang', 'male', '\0\0\0\0\019@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(108, '\0\0\0\0\020', 'duyencskh', 'male', '\0\0\0\0\020@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(109, '\0\0\0\0\032', 'Ngakt', 'male', '\0\0\0\0\032@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(110, '\0\0\0\0\044', 'Vi', 'male', '\0\0\0\0\044@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(111, '\0\0\0\0\047', 'Huongmkt', 'male', '\0\0\0\0\047@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(112, '\0\0\0\0\048', 'Tuyenbaove', 'male', '\0\0\0\0\048@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(113, '\0\0\0\0\049', 'Lethiphuong', 'male', '\0\0\0\0\049@company.com', NULL, NULL, NULL, 'Nhân viên', NULL, '2026-06-16', 'active', '2026-06-16 09:09:22'),
(115, '12', 'NV_12', 'male', '12@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(116, '98', 'NV_98', 'male', '98@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(117, '7', 'NV_7', 'male', '7@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(118, '99', 'NV_99', 'male', '99@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(119, '175', 'NV_175', 'male', '175@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(120, '96', 'NV_96', 'male', '96@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(121, '134', 'NV_134', 'male', '134@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(122, '121', 'NV_121', 'male', '121@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(123, '21', 'NV_21', 'male', '21@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(124, '27', 'NV_27', 'male', '27@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(125, '92', 'NV_92', 'male', '92@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(126, '178', 'NV_178', 'male', '178@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(127, '111', 'NV_111', 'male', '111@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(128, '102', 'NV_102', 'male', '102@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(129, '32', 'NV_32', 'male', '32@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(130, '2411120', 'NV_2411120', 'male', '2411120@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(131, '2409113', 'NV_2409113', 'male', '2409113@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(132, '142', 'NV_142', 'male', '142@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(133, '113', 'NV_113', 'male', '113@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(134, '26', 'NV_26', 'male', '26@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(135, '107', 'NV_107', 'male', '107@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(136, '40', 'NV_40', 'male', '40@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(137, '2409112', 'NV_2409112', 'male', '2409112@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(138, '106', 'NV_106', 'male', '106@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(139, '141', 'NV_141', 'male', '141@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(140, '210', 'NV_210', 'male', '210@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(141, '164', 'NV_164', 'male', '164@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(142, '23', 'NV_23', 'male', '23@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(143, '33', 'NV_33', 'male', '33@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(144, '15', 'NV_15', 'male', '15@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(145, '2409111', 'NV_2409111', 'male', '2409111@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(146, '147', 'NV_147', 'male', '147@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(147, '34', 'NV_34', 'male', '34@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(148, '177', 'NV_177', 'male', '177@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(149, '176', 'NV_176', 'male', '176@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(150, '95', 'NV_95', 'male', '95@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(151, '17', 'NV_17', 'male', '17@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(152, '130', 'NV_130', 'male', '130@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(153, '5', 'NV_5', 'male', '5@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(154, '18', 'NV_18', 'male', '18@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(155, '16', 'NV_16', 'male', '16@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42'),
(156, '101', 'NV_101', 'male', '101@company.com', NULL, NULL, 1, 'Nhân viên', NULL, '2026-06-22', 'active', '2026-06-22 08:23:42');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `leave_type` enum('annual','sick','unpaid','other') DEFAULT 'annual',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(50) DEFAULT 'text'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`) VALUES
(1, 'company_name', 'Công ty TNHH ABC', 'text'),
(2, 'company_address', '123 Đường ABC, Quận 1, TP.HCM', 'text'),
(3, 'company_phone', '(028) 1234 5678', 'text'),
(4, 'company_email', 'contact@company.com', 'text'),
(5, 'working_hours', '8:00-17:00', 'text');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','manager','user') DEFAULT 'user',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `role`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@example.com', 'admin', NULL, '2026-06-15 01:29:12'),
(2, 'nam', '54e193277215c92570bc9659bd48ff40', 'Tống Đức Nam', 'nam2382000@gmail.com', 'admin', NULL, '2026-06-15 02:45:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`employee_id`,`date`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leaves_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
