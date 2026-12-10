-- phpMyAdmin SQL Dump
-- Database: `library_db`

CREATE DATABASE IF NOT EXISTS `library_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `library_db`;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `book_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `category` varchar(150) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `year_published` int(4) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `category`, `publisher`, `year_published`, `quantity`) VALUES
(1, 'The Hobbit', 'J.R.R. Tolkien', 'High / Epic Fantasy', 'Allen & Unwin', 1937, 50),
(2, 'The Fellowship of the Ring', 'J.R.R. Tolkien', 'High / Epic Fantasy', 'George Allen & Unwin', 1954, 50),
(3, 'The Lion, the Witch and the Wardrobe', 'C.S. Lewis', 'Portal / Children''s Fantasy', 'Geoffrey Bles', 1950, 100),
(4, 'A Wizard of Earthsea', 'Ursula K. Le Guin', 'High / Young Adult Fantasy', 'Parnassus Press', 1968, 70),
(5, 'A Game of Thrones', 'George R.R. Martin', 'Dark / Epic Fantasy', 'Bantam Spectra', 1996, 56),
(6, 'Frankenstein', 'Mary Shelley', 'Gothic / Sci-Fi Horror', 'Lackington, Hughes, Harding, Mavor & Jones', 1980, 40),
(7, 'Foundation', 'Isaac Asimov', 'Space Opera / Galactic Empire', 'Gnome Press', 1951, 200),
(8, 'Fahrenheit 451', 'Ray Bradbury', 'Dystopian Sci-Fi', 'Ballantine Books', 1953, 500),
(9, 'Dune', 'Frank Herbert', 'Epic Space Opera / Hard Sci-Fi', 'Chilton Books', 1965, 450),
(10, 'Do Androids Dream of Electric Sheep?', 'Philip K. Dick', 'Cyberpunk / Dystopian Sci-Fi', 'Doubleday', 1968, 60);
