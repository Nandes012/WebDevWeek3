-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 04:14 AM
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
-- Database: `php_logic`
--

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `ID` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nim` char(21) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`ID`, `nama`, `nim`, `email`, `jurusan`, `foto`) VALUES
(1111110, 'Chloe', '0806022410050', 'chloe@gmail.com', 'IMT', 'chloe.png'),
(1111111, 'Leon', '0806022410051', 'Leon@gmail.com', 'DBM', 'Leon.jpeg'),
(1111112, 'Rimuru', '0806022410052', 'Rimuru@gmail.com', 'IMT', 'Rimuru.jpeg'),
(1111113, 'Diablo', '0806022410053', 'Diablo@gmail.com', 'DKV', 'Diablo.jpg'),
(1111114, 'Milim', '0806022410054', 'Milim@gmail.com', 'IBM', 'milim.jpeg'),
(1111115, 'Benimaru', '0806022410055', 'Benimaru@gmail.com', 'COM', 'benimaru.jpeg'),
(1111116, 'Carrera', '0806022410056', 'Carrera@gmail.com', 'IBM', 'carrera.jpg'),
(1111117, 'Testarossa', '0806022410057', 'Testa@gmail.com', 'IBM', 'Testarossa.jpg'),
(1111118, 'Ultima', '0806022410058', 'Ultima@gmail.com', 'DKV', 'Ultima.jpg'),
(1111119, 'Shuna', '0806022410059', 'Shuna@gmail.com', 'CBM', 'Shuna.jpg'),
(1111120, 'Shion', '0806022410060', 'Shion@gmail.com', 'CBM', 'Shion.jpg'),
(1111121, 'Souei', '0806022410061', 'Souei@gmail.com', 'Hukum', 'Souei.jpg'),
(1111122, 'Souka', '0806022410062', 'Souka@gmail.com', 'Hukum', 'Souka.jpg'),
(1111123, 'Veldora', '0806022410063', 'Vel@gmail.com', 'CBM', 'Veldora.jpg'),
(1111124, 'Ramiris', '0806022410064', 'Ramiris@gmail.com', 'Arsitektur', 'Ramiris.jpg'),
(1111125, 'Luminous', '0806022410065', 'Lumi@gmail.com', 'Seni', 'Luminous.jpg'),
(1111126, 'Dino', '0806022410066', 'Dino@gmail.com', 'IBM', 'Dino.jpg'),
(1111127, 'Guy', '0806022410067', 'Guy@gmail.com', 'IBM', 'Guy.jpg'),
(1111128, 'Rain', '0806022410068', 'Rain@gmail.com', 'CBM', 'Rain.jpg'),
(1111129, 'Misary', '0806022410069', 'Misary@gmail.com', 'Seni', 'Misary.jpg'),
(1111130, 'Dewa', '0806022410070', 'Dewa@gmail.com', 'IMT', 'Screenshot 2024-08-10 234115.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1111133;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
