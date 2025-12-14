-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 06:04 PM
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
-- Database: `imenikdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `kontakti`
--

CREATE TABLE `kontakti` (
  `kontakt_id` int(10) UNSIGNED NOT NULL,
  `ime` varchar(32) NOT NULL,
  `prezime` varchar(32) NOT NULL,
  `broj_telefona` int(32) NOT NULL,
  `email` varchar(128) NOT NULL,
  `adresa` varchar(128) NOT NULL,
  `datum_kreiranja` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontakti`
--

INSERT INTO `kontakti` (`kontakt_id`, `ime`, `prezime`, `broj_telefona`, `email`, `adresa`, `datum_kreiranja`) VALUES
(1, 'Predrag', 'Damjanovic', 5455455, 'predragdamjanovic16@gmail.com', 'Cara Dusana Nemanjica 4, Kragujevac', '2025-11-18 10:03:19'),
(3, 'Branislav', 'Damjanovic', 643534322, 'bdamjanovic@gmail.com', 'Cara Dusana Nemanjica br4', '2025-11-18 16:35:29'),
(5, 'Anastasija', 'Damjanovic', 643534466, 'adamjanovic@gmail.com', 'Cara Dusana Nemanjica br4', '2025-11-18 16:37:52'),
(6, 'Milica', 'Milosevic', 406040540, 'mm@gmail.com', 'Dragoljuba Filipovica br 15', '2025-11-19 16:06:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kontakti`
--
ALTER TABLE `kontakti`
  ADD PRIMARY KEY (`kontakt_id`),
  ADD UNIQUE KEY `uq_kontakti_email` (`email`),
  ADD UNIQUE KEY `uq_kontatki_broj_telefona` (`broj_telefona`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kontakti`
--
ALTER TABLE `kontakti`
  MODIFY `kontakt_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
