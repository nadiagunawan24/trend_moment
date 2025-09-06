-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2023 at 06:04 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_realskripsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_peramalan_produk`
--

CREATE TABLE `tbl_peramalan_produk` (
  `id_peramalan` int(11) NOT NULL,
  `kode_produk` varchar(15) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `data_peramalan` int(11) NOT NULL,
  `data_penjualan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_peramalan_produk`
--

INSERT INTO `tbl_peramalan_produk` (`id_peramalan`, `kode_produk`, `bulan`, `tahun`, `data_peramalan`, `data_penjualan`) VALUES
(250, 'BRG001', 9, 2022, 70, 79),
(251, 'BRG001', 10, 2022, 83, 80),
(252, 'BRG001', 11, 2022, 81, 89),
(253, 'BRG001', 12, 2022, 93, 79),
(254, 'BRG001', 1, 2023, 84, 98),
(255, 'BRG001', 2, 2023, 98, 100),
(256, 'BRG001', 3, 2023, 101, 96),
(257, 'BRG001', 4, 2023, 97, 85),
(258, 'BRG001', 5, 2023, 97, 81),
(259, 'BRG001', 6, 2023, 93, 82),
(260, 'BRG001', 7, 2023, 100, 87),
(261, 'BRG001', 8, 2023, 101, 89),
(262, 'BRG002', 9, 2022, 78, 70),
(263, 'BRG002', 10, 2022, 81, 82),
(264, 'BRG002', 11, 2022, 94, 88),
(265, 'BRG002', 12, 2022, 98, 90),
(266, 'BRG002', 1, 2023, 101, 95),
(267, 'BRG002', 2, 2023, 103, 98),
(268, 'BRG002', 3, 2023, 104, 94),
(269, 'BRG002', 4, 2023, 104, 92),
(270, 'BRG002', 5, 2023, 102, 90),
(271, 'BRG002', 6, 2023, 98, 86),
(272, 'BRG002', 7, 2023, 101, 90),
(273, 'BRG002', 8, 2023, 102, 91),
(274, 'BRG003', 9, 2022, 75, 69),
(275, 'BRG003', 10, 2022, 74, 74),
(276, 'BRG003', 11, 2022, 79, 82),
(277, 'BRG003', 12, 2022, 90, 87),
(278, 'BRG003', 1, 2023, 93, 90),
(279, 'BRG003', 2, 2023, 99, 88),
(280, 'BRG003', 3, 2023, 95, 80),
(281, 'BRG003', 4, 2023, 88, 79),
(282, 'BRG003', 5, 2023, 84, 77),
(283, 'BRG003', 6, 2023, 87, 75),
(284, 'BRG003', 7, 2023, 85, 85),
(285, 'BRG003', 8, 2023, 85, 91),
(286, 'BRG004', 9, 2022, 73, 80),
(287, 'BRG004', 10, 2022, 82, 74),
(288, 'BRG004', 11, 2022, 68, 71),
(289, 'BRG004', 12, 2022, 65, 79),
(290, 'BRG004', 1, 2023, 73, 78),
(291, 'BRG004', 2, 2023, 76, 80),
(292, 'BRG004', 3, 2023, 82, 81),
(293, 'BRG004', 4, 2023, 82, 78),
(294, 'BRG004', 5, 2023, 84, 89),
(295, 'BRG004', 6, 2023, 83, 88),
(296, 'BRG004', 7, 2023, 86, 88),
(297, 'BRG004', 8, 2023, 88, 85),
(298, 'BRG005', 9, 2022, 79, 81),
(299, 'BRG005', 10, 2022, 83, 80),
(300, 'BRG005', 11, 2022, 79, 68),
(301, 'BRG005', 12, 2022, 62, 69),
(302, 'BRG005', 1, 2023, 62, 70),
(303, 'BRG005', 2, 2023, 65, 72),
(304, 'BRG005', 3, 2023, 67, 79),
(305, 'BRG005', 4, 2023, 69, 75),
(306, 'BRG005', 5, 2023, 76, 81),
(307, 'BRG005', 6, 2023, 74, 86),
(308, 'BRG005', 7, 2023, 77, 88),
(309, 'BRG005', 8, 2023, 79, 90),
(310, 'BRG006', 9, 2022, 75, 69),
(311, 'BRG006', 10, 2022, 85, 78),
(312, 'BRG006', 11, 2022, 87, 89),
(313, 'BRG006', 12, 2022, 99, 89),
(314, 'BRG006', 1, 2023, 99, 92),
(315, 'BRG006', 2, 2023, 102, 91),
(316, 'BRG006', 3, 2023, 98, 90),
(317, 'BRG006', 4, 2023, 97, 87),
(318, 'BRG006', 5, 2023, 94, 92),
(319, 'BRG006', 6, 2023, 96, 93),
(320, 'BRG006', 7, 2023, 98, 86),
(321, 'BRG006', 8, 2023, 91, 85),
(322, 'BRG007', 9, 2022, 98, 89),
(323, 'BRG007', 10, 2022, 86, 75),
(324, 'BRG007', 11, 2022, 61, 79),
(325, 'BRG007', 12, 2022, 71, 80),
(327, 'BRG007', 1, 2023, 79, 84),
(328, 'BRG007', 2, 2023, 83, 85),
(329, 'BRG007', 3, 2023, 81, 86),
(330, 'BRG007', 4, 2023, 89, 88),
(331, 'BRG007', 5, 2023, 89, 87),
(332, 'BRG007', 6, 2023, 82, 86),
(333, 'BRG007', 7, 2023, 82, 79),
(334, 'BRG007', 8, 2023, 83, 90),
(335, 'BRG008', 9, 2022, 90, 80),
(336, 'BRG008', 10, 2022, 94, 89),
(337, 'BRG008', 11, 2022, 98, 86),
(338, 'BRG008', 12, 2022, 91, 87),
(339, 'BRG008', 1, 2023, 91, 90),
(340, 'BRG008', 2, 2023, 93, 89),
(341, 'BRG008', 3, 2023, 89, 93),
(342, 'BRG008', 4, 2023, 97, 82),
(343, 'BRG008', 5, 2023, 93, 88),
(344, 'BRG008', 6, 2023, 85, 92),
(345, 'BRG008', 7, 2023, 94, 82),
(346, 'BRG008', 8, 2023, 86, 91),
(347, 'BRG009', 9, 2022, 85, 88),
(348, 'BRG009', 10, 2022, 95, 90),
(349, 'BRG009', 11, 2022, 92, 89),
(350, 'BRG009', 12, 2022, 92, 87),
(351, 'BRG009', 1, 2023, 89, 79),
(352, 'BRG009', 2, 2023, 81, 90),
(353, 'BRG009', 3, 2023, 83, 84),
(354, 'BRG009', 4, 2023, 82, 85),
(355, 'BRG009', 5, 2023, 81, 88),
(356, 'BRG009', 6, 2023, 88, 78),
(357, 'BRG009', 7, 2023, 81, 80),
(358, 'BRG009', 8, 2023, 78, 86),
(359, 'BRG010', 9, 2022, 80, 70),
(360, 'BRG010', 10, 2022, 78, 76),
(361, 'BRG010', 11, 2022, 82, 75),
(362, 'BRG010', 12, 2022, 80, 80),
(363, 'BRG010', 1, 2023, 83, 77),
(364, 'BRG010', 2, 2023, 82, 71),
(365, 'BRG010', 3, 2023, 74, 70),
(366, 'BRG010', 4, 2023, 75, 69),
(367, 'BRG010', 5, 2023, 68, 67),
(368, 'BRG010', 6, 2023, 67, 64),
(369, 'BRG010', 7, 2023, 64, 66),
(370, 'BRG010', 8, 2023, 73, 75),
(371, 'BRG011', 9, 2022, 90, 89),
(372, 'BRG011', 10, 2022, 99, 88),
(373, 'BRG011', 11, 2022, 87, 89),
(374, 'BRG011', 12, 2022, 89, 90),
(375, 'BRG011', 1, 2023, 88, 92),
(376, 'BRG011', 2, 2023, 93, 87),
(377, 'BRG011', 3, 2023, 89, 84),
(378, 'BRG011', 4, 2023, 83, 82),
(379, 'BRG011', 5, 2023, 83, 84),
(380, 'BRG011', 6, 2023, 82, 87),
(381, 'BRG011', 7, 2023, 88, 81),
(382, 'BRG011', 8, 2023, 89, 93),
(383, 'BRG012', 9, 2022, 82, 90),
(384, 'BRG012', 10, 2022, 98, 90),
(385, 'BRG012', 11, 2022, 90, 86),
(386, 'BRG012', 12, 2022, 85, 91),
(387, 'BRG012', 1, 2023, 89, 92),
(388, 'BRG012', 2, 2023, 94, 94),
(389, 'BRG012', 3, 2023, 94, 80),
(390, 'BRG012', 4, 2023, 84, 81),
(391, 'BRG012', 5, 2023, 84, 86),
(392, 'BRG012', 6, 2023, 82, 83),
(393, 'BRG012', 7, 2023, 89, 84),
(394, 'BRG012', 8, 2023, 88, 89),
(395, 'BRG013', 9, 2022, 75, 60),
(396, 'BRG013', 10, 2022, 81, 70),
(397, 'BRG013', 11, 2022, 80, 70),
(398, 'BRG013', 12, 2022, 77, 69),
(399, 'BRG013', 1, 2023, 75, 71),
(400, 'BRG013', 2, 2023, 74, 68),
(401, 'BRG013', 3, 2023, 71, 76),
(402, 'BRG013', 4, 2023, 78, 66),
(403, 'BRG013', 5, 2023, 74, 67),
(404, 'BRG013', 6, 2023, 67, 72),
(405, 'BRG013', 7, 2023, 76, 65),
(406, 'BRG013', 8, 2023, 67, 78);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produk`
--

CREATE TABLE `tbl_produk` (
  `kode_produk` varchar(15) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `qty` double NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_produk`
--

INSERT INTO `tbl_produk` (`kode_produk`, `nama_produk`, `jenis`, `qty`, `harga`) VALUES
('BRG001', 'Moisturizer', 'Skincare', 0, 78000),
('BRG002', 'HandBody', 'Skincare', 0, 70000),
('BRG003', 'Sunscreen', 'Skincare', 0, 50000),
('BRG004', 'Liptint', 'Kosmetik', 0, 25000),
('BRG005', 'Lipmatte', 'Skincare', 0, 78000),
('BRG006', 'Foundation', 'Kosmetik', 0, 130000),
('BRG007', 'Cushion', 'Kosmetik', 0, 118000),
('BRG008', 'Serum', 'Skincare', 0, 190000),
('BRG009', 'Facial Wash', 'Skincare', 0, 38000),
('BRG010', 'Parfum', 'Pewangi', 0, 50000),
('BRG011', 'Loose Powder', 'Kosmetik', 0, 45000),
('BRG012', 'Mascara', 'Kosmetik', 0, 50000),
('BRG013', 'Concealer', 'Kosmetik', 0, 112000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL,
  `status` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `status`) VALUES
(1, 'admin', '12345', 'admin'),
(2, 'pimpinan', '12345', 'pimpinan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_peramalan_produk`
--
ALTER TABLE `tbl_peramalan_produk`
  ADD PRIMARY KEY (`id_peramalan`);

--
-- Indexes for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  ADD PRIMARY KEY (`kode_produk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_peramalan_produk`
--
ALTER TABLE `tbl_peramalan_produk`
  MODIFY `id_peramalan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=407;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
db_yamahadb_yamahadb_yamaha