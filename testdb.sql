-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Sep 25, 2025 at 06:49 AM
-- Server version: 8.0.43
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `testdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `year` int NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `copies` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `year`, `isbn`, `copies`, `created_at`) VALUES
(8, 'To Kill a Mockingbird', 'Harper Lee', 1960, '9780061120084', 5, '2025-09-25 05:08:12'),
(9, '1984', 'George Orwell', 1949, '9780451524935', 4, '2025-09-25 05:08:12'),
(10, 'The Great Gatsby', 'F. Scott Fitzgerald', 1925, '9780743273565', 3, '2025-09-25 05:08:12'),
(11, 'Pride and Prejudice', 'Jane Austen', 1813, '9781503290563', 6, '2025-09-25 05:08:12'),
(12, 'The Catcher in the Rye', 'J.D. Salinger', 1951, '9780316769488', 4, '2025-09-25 05:08:12'),
(13, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 1997, '9780590353427', 10, '2025-09-25 05:08:12'),
(14, 'The Hobbit', 'J.R.R. Tolkien', 1937, '9780547928227', 7, '2025-09-25 05:08:12'),
(15, 'Fahrenheit 451', 'Ray Bradbury', 1953, '9781451673319', 5, '2025-09-25 05:08:12'),
(16, 'The Lord of the Rings', 'J.R.R. Tolkien', 1954, '9780544003415', 8, '2025-09-25 05:08:12'),
(17, 'Animal Farm', 'George Orwell', 1945, '9780451526342', 4, '2025-09-25 05:08:12'),
(18, 'The Alchemist', 'Paulo Coelho', 1988, '9780062315007', 6, '2025-09-25 05:08:12'),
(19, 'Moby Dick', 'Herman Melville', 1851, '9781503280786', 3, '2025-09-25 05:08:12'),
(20, 'War and Peace', 'Leo Tolstoy', 1869, '9781400079988', 5, '2025-09-25 05:08:12'),
(21, 'The Odyssey', 'Homer', -800, '9780140268867', 4, '2025-09-25 05:08:12'),
(22, 'Crime and Punishment', 'Fyodor Dostoevsky', 1866, '9780486415871', 5, '2025-09-25 05:08:12'),
(23, 'The Chronicles of Narnia', 'C.S. Lewis', 1956, '9780066238500', 7, '2025-09-25 05:08:12'),
(24, 'Jane Eyre', 'Charlotte Bronte', 1847, '9780141441146', 4, '2025-09-25 05:08:12'),
(26, 'Brave New World', 'Aldous Huxley', 1932, '9780060850524', 11112, '2025-09-25 05:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `borrows`
--

CREATE TABLE `borrows` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `borrowed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `returned_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `borrows`
--

INSERT INTO `borrows` (`id`, `user_id`, `book_id`, `borrowed_at`, `returned_at`) VALUES
(28, 1, 26, '2025-09-25 05:08:52', '2025-09-25 05:08:55'),
(29, 1, 26, '2025-09-25 05:57:23', '2025-09-25 06:06:47'),
(30, 1, 24, '2025-09-25 05:57:25', '2025-09-25 06:06:49'),
(31, 1, 23, '2025-09-25 05:57:26', '2025-09-25 05:58:21'),
(32, 3, 26, '2025-09-25 05:58:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('user','librarian') NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `role`, `created_at`) VALUES
(1, 'Alice', 'user', '2025-09-25 03:13:01'),
(2, 'Bob', 'librarian', '2025-09-25 03:13:01'),
(3, 'Alice', 'user', '2025-09-25 03:13:42'),
(4, 'Bob', 'librarian', '2025-09-25 03:13:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `borrows_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrows_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
