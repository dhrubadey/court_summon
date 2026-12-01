-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 01, 2026 at 04:45 PM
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
-- Database: `summon`
--

-- --------------------------------------------------------

--
-- Table structure for table `summon_details`
--

CREATE TABLE `summon_details` (
  `id` int(11) NOT NULL,
  `case_number` varchar(100) NOT NULL,
  `next_date` varchar(100) NOT NULL,
  `accused_name` varchar(250) NOT NULL,
  `witness_name` varchar(250) NOT NULL,
  `witness_address` varchar(500) NOT NULL,
  `through_ps` varchar(500) NOT NULL,
  `generation_date_time` varchar(250) NOT NULL,
  `order_date` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `summon_details`
--

INSERT INTO `summon_details` (`id`, `case_number`, `next_date`, `accused_name`, `witness_name`, `witness_address`, `through_ps`, `generation_date_time`, `order_date`) VALUES
(1, 'GR Case No. 412/2026', '2026-12-15', 'Rohan Sharma', 'Bikash Baruah', 'House No. 42, \n Borguri, \n Near District Court Road, \n Tinsukia, \n Assam - 786126', 'Tinsukia Sadar P.S.', '01-12-2026 08:29:01 PM', '2026-12-01'),
(2, 'GR Case No. 412/2026', '2026-12-15', 'Rohan Sharma', 'Bikash Baruah', 'House No. 42, \n Borguri, \n Near District Court Road, \n Tinsukia, \n Assam - 786126', 'Tinsukia Sadar P.S.', '01-12-2026 08:33:09 PM', '2026-12-01'),
(3, 'GR Case No. 412/2026', '2026-12-15', 'Rohan Sharma', 'Bikash Baruah', 'House No. 42,\n Borguri,\n Near District Court Road,\n Tinsukia,\n Assam - 786126', 'Tinsukia Sadar P.S.', '01-12-2026 08:39:56 PM', '10-21-6202'),
(4, 'GR Case No. 412/2026', '15-12-2026', 'Rohan Sharma', 'Bikash Baruah', 'House No. 42,\n Borguri,\n Near District Court Road,\n Tinsukia,\n Assam - 786126', 'Tinsukia Sadar P.S.', '01-12-2026 08:45:02 PM', '01-12-2026'),
(5, 'SESSIONS-142/2026', '06-02-2027', 'ROHIT SAH', 'PANKAJ SAH', 'S/O- ADHIRANJAN SAH,\n R/O- PANITOLA,\n PS- TINSUKIA', 'TINSUKIA P.S.', '01-12-2026 08:46:36 PM', '02-12-2026'),
(6, 'SESSIONS-142/2026', '16-02-2027', 'PANKAJ SAH AND OTHERS', 'RAM SAH', 'S/O- ADHIKAR SAH,\n R/O- PANITOLA BORAH GAON,\n PS- TINSUKIA', 'TINSUKIA P.S.', '01-12-2026 08:49:58 PM', '02-01-2026'),
(7, 'PRC 55/2026', '02-02-2027', 'BIKASH BARUAH AND OTHERS', 'RAMESH AGARWAL', 'S/O- SURESH AGARWAL,\n R/O- CHIRWAPATTY,\n PS- TINSUKIA.', 'O.C. OF TINSUKIA P.S.', '01-12-2026 08:58:53 PM', '01-12-2026');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `summon_details`
--
ALTER TABLE `summon_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `summon_details`
--
ALTER TABLE `summon_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
