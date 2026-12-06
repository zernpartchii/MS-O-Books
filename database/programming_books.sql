-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2023 at 06:17 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `programming_books`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `allBooks` ()  BEGIN
	SELECT * FROM `books`;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `bookDetail` (IN `p_bood_id` BIGINT(20) UNSIGNED)  BEGIN
	SELECT * FROM `books` WHERE id = p_bood_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `bookSale` ()  BEGIN
	DECLARE sales double;
    SET sales = (SELECT MIN(price) FROM books);
    SELECT * FROM books WHERE price = sales;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `brandNewBook` ()  BEGIN
	SELECT * FROM `books` WHERE bookType = 'BN';
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `cart` (IN `p_users_id` INT)  BEGIN
	SELECT * FROM `cart` c JOIN books b ON c.book_id=b.id WHERE c.users_id = p_users_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `latestBooks` ()  BEGIN
	SELECT * FROM `books` ORDER BY id DESC LIMIT 3;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `publisher` ()  BEGIN
	SELECT DISTINCT(publisher) FROM `books`;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `secondHandBook` ()  BEGIN
	SELECT * FROM `books` WHERE bookType = 'SH';
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `totalOrder` (IN `p_users_id` INT)  BEGIN
	SELECT SUM(b.price)-COUNT(c.users_id)*30 AS 'Total', SUM(qty) AS 'Qty' FROM `cart` c JOIN books b ON c.book_id=b.id WHERE c.users_id = p_users_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `isbn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bookType` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `publisher` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `isbn`, `title`, `author`, `image`, `description`, `bookType`, `price`, `publisher`, `users_id`, `created_at`, `updated_at`) VALUES
(30, '978-1-1180-2669-4', 'Professional JavaScript for Web Developers, 3rd Edition', 'Nicholas C. Zakas', '1686446296.pro_js.jpg', 'If you want to achieve JavaScript\'s full potential, it is critical to understand its nature, history, and limitations. To that end, this updated version of the bestseller by veteran author and JavaScript guru Nicholas C. Zakas covers JavaScript from its very beginning to the present-day incarnations including the DOM, Ajax, and HTML5. Zakas shows you how to extend this powerful language to meet specific needs and create dynamic user interfaces for the web that blur the line between desktop and internet. By the end of the book, you\'ll have a strong understanding of the significant advances in web development as they relate to JavaScript so that you can apply them to your next website.', 'BN', '1200.00', 'Wrox', 7, '2023-06-10 17:18:16', '2023-06-10 17:18:16'),
(31, '978-1-4571-0402-2', 'Professional ASP.NET 4 in C# and VB', 'Scott Hanselman', '1686446479.pro_asp4.jpg', 'ASP.NET is about making you as productive as possible when building fast and secure web applications. Each release of ASP.NET gets better and removes a lot of the tedious code that you previously needed to put in place, making common ASP.NET tasks easier. With this book, an unparalleled team of authors walks you through the full breadth of ASP.NET and the new and exciting capabilities of ASP.NET 4. The authors also show you how to maximize the abundance of features that ASP.NET offers to make your development process smoother and more efficient.', 'BN', '1100.00', 'Wrox', 7, '2023-06-10 17:21:19', '2023-06-10 17:21:19'),
(32, '978-0-7303-1484-4', 'Doing Good By Doing Good', 'Peter Baines', '1686446565.doing_good.jpg', 'Doing Good by Doing Good shows companies how to improve the bottom line by implementing an engaging, authentic, and business-enhancing program that helps staff and business thrive. International CSR consultant Peter Baines draws upon lessons learnt from the challenges faced in his career as a police officer, forensic investigator, and founder of Hands Across the Water to describe the Australian CSR landscape, and the factors that make up a program that benefits everyone involved. Case studies illustrate the real effect of CSR on both business and society, with clear guidance toward maximizing involvement, engaging all employees, and improving the bottom line. The case studies draw out the companies that are focusing on creating shared value in meeting the challenges of society whilst at the same time bringing strong economic returns. Consumers are now expecting that big businesses with ever-increasing profits give back to the community from which those profits arise. At the same time, shareholders are demanding their share and are happy to see dividends soar. Getting this right is a balancing act, and Doing Good by Doing Good helps companies delineate a plan of action for getting it done.', 'BN', '1000.00', 'Wiley', 7, '2023-06-10 17:22:45', '2023-06-10 17:22:45'),
(33, '978-1-118-94924-5', 'Programmable Logic Controllers', 'Dag H. Hanssen', '1686446611.logic_program.jpg', 'Widely used across industrial and manufacturing automation, Programmable Logic Controllers (PLCs) perform a broad range of electromechanical tasks with multiple input and output arrangements, designed specifically to cope in severe environmental conditions such as automotive and chemical plants.Programmable Logic Controllers: A Practical Approach using CoDeSys is a hands-on guide to rapidly gain proficiency in the development and operation of PLCs based on the IEC 61131-3 standard. Using the freely-available* software tool CoDeSys, which is widely used in industrial design automation projects, the author takes a highly practical approach to PLC design using real-world examples. The design tool, CoDeSys, also features a built in simulator / soft PLC enabling the reader to undertake exercises and test the examples.', 'BN', '1250.00', 'Wiley', 7, '2023-06-10 17:23:31', '2023-06-10 17:23:31'),
(34, '978-1-44937-019-0', 'Learning Web App Development', 'Semmy Purewal', '1686446697.web_app_dev.jpg', 'Grasp the fundamentals of web application development by building a simple database-backed app from scratch, using HTML, JavaScript, and other open source tools. Through hands-on tutorials, this practical guide shows inexperienced web app developers how to create a user interface, write a server, build client-server communication, and use a cloud-based service to deploy the application. Each chapter includes practice problems, full examples, and mental models of the development workflow. Ideal for a college-level course, this book helps you get started with web app development by providing you with a solid grounding in the process.', 'SH', '700.00', 'O\'Reilly Media', 7, '2023-06-10 17:24:57', '2023-06-10 17:24:57'),
(35, '978-1-44937-075-6', 'Beautiful JavaScript', 'Anton Kovalyov', '1686446745.beauty_js.jpg', 'JavaScript is arguably the most polarizing and misunderstood programming language in the world. Many have attempted to replace it as the language of the Web, but JavaScript has survived, evolved, and thrived. Why did a language created in such hurry succeed where others failed? This guide gives you a rare glimpse into JavaScript from people intimately familiar with it. Chapters contributed by domain experts such as Jacob Thornton, Ariya Hidayat, and Sara Chipps show what they love about their favorite language - whether it\'s turning the most feared features into useful tools, or how JavaScript can be used for self-expression.', 'SH', '800.00', 'O\'Reilly Media', 7, '2023-06-10 17:25:45', '2023-06-10 17:25:45'),
(36, '978-1-49192-706-9', 'C# 6.0 in a Nutshell, 6th Edition', 'Joseph Albahari, Ben Albahari', '1686446789.c_sharp_6.jpg', 'When you have questions about C# 6.0 or the .NET CLR and its core Framework assemblies, this bestselling guide has the answers you need. C# has become a language of unusual flexibility and breadth since its premiere in 2000, but this continual growth means there\'s still much more to learn. Organized around concepts and use cases, this thoroughly updated sixth edition provides intermediate and advanced programmers with a concise map of C# and .NET knowledge. Dive in and discover why this Nutshell guide is considered the definitive reference on C#.', 'BN', '1300.00', 'O\'Reilly Media', 7, '2023-06-10 17:26:29', '2023-06-10 17:26:29'),
(37, '978-1-484216-40-8', 'Android Studio New Media Fundamentals', 'Wallace Jackson', '1686446851.android_studio.jpg', 'Android Studio New Media Fundamentals is a new media primer covering concepts central to multimedia production for Android including digital imagery, digital audio, digital video, digital illustration and 3D, using open source software packages such as GIMP, Audacity, Blender, and Inkscape. These professional software packages are used for this book because they are free for commercial use. The book builds on the foundational concepts of raster, vector, and waveform (audio), and gets more advanced as chapters progress, covering what new media assets are best for use with Android Studio as well as key factors regarding the data footprint optimization work process and why new media content and new media data optimization is so important.', 'BN', '1500.00', 'Apress', 7, '2023-06-10 17:27:31', '2023-06-10 17:27:31'),
(38, '978-1-484217-26-9', 'C++ 14 Quick Syntax Reference, 2nd Edition', 'Mikael Olsson', '1686446895.c_14_quick.jpg', 'This updated handy quick C++ 14 guide is a condensed code and syntax reference based on the newly updated C++ 14 release of the popular programming language. It presents the essential C++ syntax in a well-organized format that can be used as a handy reference. You won\'t find any technical jargon, bloated samples, drawn out history lessons, or witty stories in this book. What you will find is a language reference that is concise, to the point and highly accessible. The book is packed with useful information and is a must-have for any C++ programmer. In the C++ 14 Quick Syntax Reference, Second Edition, you will find a concise reference to the C++ 14 language syntax. It has short, simple, and focused code examples. This book includes a well laid out table of contents and a comprehensive index allowing for easy review.', 'BN', '1450.00', 'Apress', 7, '2023-06-10 17:28:15', '2023-06-10 17:28:15'),
(39, '978-0-321-94786-4', 'Learning Mobile App Development', 'Jakob Iversen, Michael Eierman', '1686447005.mobile_app.jpg', 'Now, one book can help you master mobile app development with both market-leading platforms: Apple\'s iOS and Google\'s Android. Perfect for both students and professionals, Learning Mobile App Development is the only tutorial with complete parallel coverage of both iOS and Android. With this guide, you can master either platform, or both - and gain a deeper understanding of the issues associated with developing mobile apps. You\'ll develop an actual working app on both iOS and Android, mastering the entire mobile app development lifecycle, from planning through licensing and distribution. Each tutorial in this book has been carefully designed to support readers with widely varying backgrounds and has been extensively tested in live developer training courses. If you\'re new to iOS, you\'ll also find an easy, practical introduction to Objective-C, Apple\'s native language.', 'SH', '850.00', 'Addison-Wesley', 7, '2023-06-10 17:30:05', '2023-06-10 17:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `book_id`, `qty`, `users_id`, `created_at`, `updated_at`) VALUES
(240, 30, 1, 8, '2023-06-10 20:04:27', '2023-06-10 20:04:27'),
(241, 31, 1, 8, '2023-06-10 20:04:31', '2023-06-10 20:04:31'),
(242, 32, 1, 8, '2023-06-10 20:04:35', '2023-06-10 20:04:35'),
(243, 33, 1, 8, '2023-06-10 20:04:39', '2023-06-10 20:04:39'),
(244, 34, 1, 8, '2023-06-10 20:04:45', '2023-06-10 20:04:45'),
(246, 35, 1, 8, '2023-06-10 20:05:13', '2023-06-10 20:05:13'),
(247, 36, 1, 8, '2023-06-10 20:05:16', '2023-06-10 20:05:16'),
(248, 37, 1, 8, '2023-06-10 20:05:22', '2023-06-10 20:05:22'),
(249, 38, 1, 8, '2023-06-10 20:05:26', '2023-06-10 20:05:26'),
(250, 39, 1, 8, '2023-06-10 20:05:31', '2023-06-10 20:05:31');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_order` decimal(8,2) NOT NULL,
  `item_qty` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `address`, `city`, `zip_code`, `country`, `total_order`, `item_qty`, `users_id`, `created_at`, `updated_at`) VALUES
(7, 'user', 'um tagum', 'tagum city', '8104', 'Philippines', '10850.00', 10, 8, '2023-06-10 20:12:41', '2023-06-10 20:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `phone`, `email`, `password`, `created_at`, `updated_at`) VALUES
(7, 'admin', 'admin', '09876543210', 'admin@gmail.com', '$2y$10$d6FyaNnlP8M2lpelz67ELeYnRNU8vCROIXaMSHfxZPndnfYUe0Yj2', '2023-06-10 14:23:36', '2023-06-10 14:23:36'),
(8, 'user1', 'user1', '09876543211', 'user1@gmail.com', '$2y$10$XbfFtkY1P1jY2F2txAqGQeS4VakdaJohrs6GM7YnaUO11c3zd6mNC', '2023-06-10 17:34:35', '2023-06-10 17:34:35'),
(9, 'user2', 'user2', '09876543212', 'user2@gmail.com', '$2y$10$QgRWjtgx2zSKSpup5IHC6erhCs2aAOHSQ0CcJLn5l2wuWP7Atrjwa', '2023-06-10 17:36:54', '2023-06-10 17:36:54'),
(10, 'user3', 'user3', '09876543213', 'user3@gmail.com', '$2y$10$WT/BkaxzTeH/vm5.R581euP09R0kK8GZ/018mANpGPVOAyzuAA.Xa', '2023-06-10 18:36:43', '2023-06-10 18:36:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_users_id` (`users_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_users_id` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
