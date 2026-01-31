-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 01:32 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tokonline`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pesanan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_produk` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `kuantitas` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_produk`, `kuantitas`) VALUES
('DT01', 'ORD01', 'PR15', 2),
('DT02', 'ORD01', 'PR10', 1),
('DT03', 'ORD01', 'PR04', 1),
('DT04', 'ORD01', 'PR09', 1),
('DT05', 'ORD02', 'PR03', 1),
('DT06', 'ORD02', 'PR05', 1),
('DT07', 'ORD03', 'PR01', 6),
('DT08', 'ORD03', 'PR15', 6),
('DT09', 'ORD03', 'PR10', 3),
('DT10', 'ORD03', 'PR04', 1),
('DT100', 'ORD29', 'PR05', 1),
('DT101', 'ORD30', 'PR15', 3),
('DT102', 'ORD30', 'PR08', 1),
('DT103', 'ORD31', 'PR07', 1),
('DT104', 'ORD32', 'PR15', 3),
('DT105', 'ORD32', 'PR10', 5),
('DT106', 'ORD32', 'PR06', 1),
('DT107', 'ORD32', 'PR08', 1),
('DT108', 'ORD33', 'PR01', 2),
('DT109', 'ORD33', 'PR15', 3),
('DT11', 'ORD03', 'PR03', 1),
('DT110', 'ORD33', 'PR10', 22),
('DT111', 'ORD33', 'PR04', 43),
('DT112', 'ORD33', 'PR03', 13),
('DT113', 'ORD33', 'PR13', 9),
('DT114', 'ORD33', 'PR02', 15),
('DT115', 'ORD33', 'PR06', 34),
('DT116', 'ORD33', 'PR07', 10),
('DT117', 'ORD33', 'PR12', 9),
('DT118', 'ORD33', 'PR09', 13),
('DT119', 'ORD33', 'PR05', 37),
('DT12', 'ORD03', 'PR06', 1),
('DT120', 'ORD33', 'PR08', 21),
('DT121', 'ORD33', 'PR14', 3),
('DT122', 'ORD33', 'PR11', 14),
('DT123', 'ORD33', 'PR12', 1),
('DT124', 'ORD34', 'PR01', 5),
('DT125', 'ORD34', 'PR15', 5),
('DT126', 'ORD34', 'PR06', 1),
('DT127', 'ORD34', 'PR11', 1),
('DT128', 'ORD35', 'PR01', 4),
('DT129', 'ORD35', 'PR15', 25),
('DT13', 'ORD03', 'PR11', 1),
('DT130', 'ORD35', 'PR10', 6),
('DT131', 'ORD35', 'PR04', 6),
('DT132', 'ORD35', 'PR03', 4),
('DT133', 'ORD35', 'PR06', 1),
('DT134', 'ORD36', 'PR01', 5),
('DT135', 'ORD36', 'PR15', 18),
('DT136', 'ORD36', 'PR10', 1),
('DT137', 'ORD36', 'PR04', 6),
('DT138', 'ORD36', 'PR03', 10),
('DT139', 'ORD36', 'PR05', 1),
('DT14', 'ORD04', 'PR15', 3),
('DT140', 'ORD37', 'PR10', 1),
('DT141', 'ORD37', 'PR13', 1),
('DT142', 'ORD38', 'PR10', 1),
('DT143', 'ORD38', 'PR02', 1),
('DT144', 'ORD39', 'PR03', 1),
('DT145', 'ORD39', 'PR06', 1),
('DT146', 'ORD40', 'PR15', 2),
('DT147', 'ORD40', 'PR10', 1),
('DT148', 'ORD40', 'PR11', 1),
('DT149', 'ORD41', 'PR15', 3),
('DT15', 'ORD04', 'PR10', 2),
('DT150', 'ORD41', 'PR06', 1),
('DT151', 'ORD41', 'PR11', 1),
('DT152', 'ORD42', 'PR01', 1),
('DT153', 'ORD42', 'PR15', 1),
('DT154', 'ORD42', 'PR10', 1),
('DT155', 'ORD42', 'PR04', 1),
('DT156', 'ORD42', 'PR13', 1),
('DT157', 'ORD42', 'PR08', 1),
('DT158', 'ORD43', 'PR15', 1),
('DT159', 'ORD43', 'PR02', 1),
('DT16', 'ORD05', 'PR01', 4),
('DT160', 'ORD43', 'PR12', 1),
('DT161', 'ORD44', 'PR04', 1),
('DT162', 'ORD44', 'PR12', 1),
('DT163', 'ORD45', 'PR04', 1),
('DT164', 'ORD46', 'PR15', 4),
('DT165', 'ORD46', 'PR10', 1),
('DT166', 'ORD46', 'PR04', 4),
('DT167', 'ORD46', 'PR03', 1),
('DT168', 'ORD46', 'PR13', 1),
('DT169', 'ORD46', 'PR02', 1),
('DT17', 'ORD05', 'PR15', 12),
('DT170', 'ORD46', 'PR11', 1),
('DT171', 'ORD47', 'PR15', 2),
('DT172', 'ORD47', 'PR10', 1),
('DT173', 'ORD47', 'PR04', 1),
('DT174', 'ORD47', 'PR03', 1),
('DT175', 'ORD48', 'PR15', 2),
('DT176', 'ORD48', 'PR10', 1),
('DT177', 'ORD48', 'PR09', 1),
('DT178', 'ORD49', 'PR15', 2),
('DT179', 'ORD49', 'PR10', 3),
('DT18', 'ORD05', 'PR10', 4),
('DT180', 'ORD49', 'PR04', 1),
('DT181', 'ORD49', 'PR03', 1),
('DT182', 'ORD49', 'PR13', 1),
('DT183', 'ORD49', 'PR11', 1),
('DT184', 'ORD50', 'PR01', 2),
('DT185', 'ORD50', 'PR15', 7),
('DT186', 'ORD50', 'PR10', 37),
('DT187', 'ORD50', 'PR04', 49),
('DT188', 'ORD50', 'PR03', 35),
('DT189', 'ORD50', 'PR13', 17),
('DT19', 'ORD05', 'PR04', 4),
('DT190', 'ORD50', 'PR02', 2),
('DT191', 'ORD50', 'PR06', 7),
('DT192', 'ORD50', 'PR07', 4),
('DT193', 'ORD50', 'PR12', 2),
('DT194', 'ORD50', 'PR11', 1),
('DT20', 'ORD05', 'PR12', 1),
('DT21', 'ORD06', 'PR01', 1),
('DT22', 'ORD06', 'PR15', 26),
('DT23', 'ORD06', 'PR10', 6),
('DT24', 'ORD06', 'PR04', 6),
('DT25', 'ORD06', 'PR03', 3),
('DT26', 'ORD06', 'PR02', 1),
('DT27', 'ORD06', 'PR09', 1),
('DT28', 'ORD07', 'PR10', 1),
('DT29', 'ORD07', 'PR11', 1),
('DT30', 'ORD08', 'PR15', 2),
('DT31', 'ORD08', 'PR04', 1),
('DT32', 'ORD08', 'PR07', 1),
('DT33', 'ORD09', 'PR01', 1),
('DT34', 'ORD09', 'PR15', 1),
('DT35', 'ORD09', 'PR10', 1),
('DT36', 'ORD09', 'PR04', 1),
('DT37', 'ORD09', 'PR03', 2),
('DT38', 'ORD09', 'PR02', 1),
('DT39', 'ORD10', 'PR15', 1),
('DT40', 'ORD10', 'PR10', 2),
('DT41', 'ORD10', 'PR04', 1),
('DT42', 'ORD10', 'PR03', 1),
('DT43', 'ORD10', 'PR02', 1),
('DT44', 'ORD10', 'PR11', 1),
('DT45', 'ORD11', 'PR15', 1),
('DT46', 'ORD11', 'PR04', 1),
('DT47', 'ORD12', 'PR15', 1),
('DT48', 'ORD13', 'PR15', 1),
('DT49', 'ORD13', 'PR10', 5),
('DT50', 'ORD13', 'PR04', 2),
('DT51', 'ORD13', 'PR03', 4),
('DT52', 'ORD13', 'PR09', 1),
('DT53', 'ORD14', 'PR15', 3),
('DT54', 'ORD14', 'PR10', 1),
('DT55', 'ORD14', 'PR02', 1),
('DT56', 'ORD14', 'PR11', 1),
('DT57', 'ORD15', 'PR15', 2),
('DT58', 'ORD15', 'PR03', 1),
('DT59', 'ORD15', 'PR12', 1),
('DT60', 'ORD16', 'PR15', 1),
('DT61', 'ORD16', 'PR06', 1),
('DT62', 'ORD16', 'PR11', 1),
('DT63', 'ORD17', 'PR01', 1),
('DT64', 'ORD17', 'PR06', 1),
('DT65', 'ORD18', 'PR01', 3),
('DT66', 'ORD18', 'PR15', 3),
('DT67', 'ORD18', 'PR10', 1),
('DT68', 'ORD18', 'PR03', 1),
('DT69', 'ORD18', 'PR11', 1),
('DT70', 'ORD19', 'PR15', 1),
('DT71', 'ORD19', 'PR12', 1),
('DT72', 'ORD20', 'PR15', 1),
('DT73', 'ORD20', 'PR04', 1),
('DT74', 'ORD20', 'PR11', 1),
('DT75', 'ORD21', 'PR15', 1),
('DT76', 'ORD21', 'PR10', 4),
('DT77', 'ORD21', 'PR02', 1),
('DT78', 'ORD21', 'PR14', 1),
('DT79', 'ORD22', 'PR13', 1),
('DT80', 'ORD22', 'PR05', 1),
('DT81', 'ORD23', 'PR15', 3),
('DT82', 'ORD23', 'PR10', 7),
('DT83', 'ORD23', 'PR02', 1),
('DT84', 'ORD23', 'PR09', 1),
('DT85', 'ORD24', 'PR15', 10),
('DT86', 'ORD25', 'PR15', 1),
('DT87', 'ORD25', 'PR02', 1),
('DT88', 'ORD25', 'PR09', 1),
('DT89', 'ORD26', 'PR15', 4),
('DT90', 'ORD26', 'PR10', 4),
('DT91', 'ORD26', 'PR02', 1),
('DT92', 'ORD26', 'PR05', 1),
('DT93', 'ORD27', 'PR12', 1),
('DT94', 'ORD28', 'PR15', 3),
('DT95', 'ORD28', 'PR10', 2),
('DT96', 'ORD28', 'PR04', 3),
('DT97', 'ORD28', 'PR06', 1),
('DT98', 'ORD29', 'PR10', 1),
('DT99', 'ORD29', 'PR02', 1);

-- --------------------------------------------------------

--
-- Table structure for table `gudang`
--

CREATE TABLE `gudang` (
  `id_gudang` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Gudang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Alamat` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `Kapasitas` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gudang`
--

INSERT INTO `gudang` (`id_gudang`, `Nama_Gudang`, `Alamat`, `Kapasitas`) VALUES
('GD01', 'Gudang Utama Jakarta', 'Jl. Industri Raya No. 1, Jakarta Utara', 10000),
('GD02', 'Gudang Transit Bandung', 'Jl. Soekarno Hatta No. 50, Bandung', 5000),
('GD03', 'Gudang Distribusi Surabaya', 'Ruko Pergudangan Sido No. 12, Surabaya', 8000),
('GD04', 'Gudang Fulfillment Medan', 'Komplek Pergudangan Cipta, Medan', 6000),
('GD05', 'Gudang Khusus Elektronik', 'Kawasan MM2100 Blok H, Bekasi', 4000),
('GD06', 'Gudang Khusus Pakaian', 'Jl. Textile Raya No. 3, Jakarta Barat', 3500),
('GD07', 'Gudang Pendingin Semarang', 'Jl. Pelabuhan Baru KM 5, Semarang', 2000),
('GD08', 'Gudang Retur Cibitung', 'Kawasan Logistik Cibitung, Cikarang', 1500),
('GD09', 'Gudang Cabang Yogyakarta', 'Jl. Ringroad Utara, Yogyakarta', 3000),
('GD10', 'Gudang Transit Balikpapan', 'Kawasan Industri Kariangau, Balikpapan', 2500),
('GD11', 'Gudang Jakarta Selatan', 'Jl. Radio Dalam No. 8, Jakarta Selatan', 1200),
('GD12', 'Gudang Cabang Makassar', 'Pergudangan Parangloe, Makassar', 4500),
('GD13', 'Gudang Transit Palembang', 'Jl. Lintas Sumatera KM 10, Palembang', 2800),
('GD14', 'Gudang E-commerce Sentul', 'Sentul Industrial Estate, Bogor', 7000),
('GD15', 'Gudang Bahan Baku', 'Jl. Raya Bogor KM 30, Depok', 5500);

-- --------------------------------------------------------

--
-- Table structure for table `header_pesanan`
--

CREATE TABLE `header_pesanan` (
  `id_pesanan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pelanggan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_metode` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_kurir` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Tanggal_Pesanan` datetime NOT NULL,
  `Total_Bayar` decimal(12,2) NOT NULL,
  `id_status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `header_pesanan`
--

INSERT INTO `header_pesanan` (`id_pesanan`, `id_pelanggan`, `id_metode`, `id_kurir`, `Tanggal_Pesanan`, `Total_Bayar`, `id_status`) VALUES
('ORD01', 'PG01', 'MP01', 'KUR01', '2025-10-01 08:30:00', 4920000.00, 'SP04'),
('ORD02', 'PG02', 'MP02', 'KUR03', '2025-10-01 09:15:00', 665000.00, 'SP04'),
('ORD03', 'PG05', 'MP01', 'KUR02', '2025-10-01 10:45:00', 88585000.00, 'SP04'),
('ORD04', 'PG03', 'MP03', 'KUR01', '2025-10-02 11:20:00', 6525000.00, 'SP04'),
('ORD05', 'PG08', 'MP02', 'KUR04', '2025-10-02 13:00:00', 75340000.00, 'SP04'),
('ORD06', 'PG10', 'MP01', 'KUR02', '2025-10-02 14:10:00', 64352000.00, 'SP03'),
('ORD07', 'PG04', 'MP04', 'KUR01', '2025-10-03 09:00:00', 1050000.00, 'SP03'),
('ORD08', 'PG06', 'MP01', 'KUR03', '2025-10-03 10:30:00', 3981000.00, 'SP03'),
('ORD09', 'PG12', 'MP02', 'KUR02', '2025-10-03 16:45:00', 17216000.00, 'SP03'),
('ORD10', 'PG07', 'MP03', 'KUR04', '2025-10-04 08:20:00', 5201000.00, 'SP03'),
('ORD11', 'PG09', 'MP01', 'KUR01', '2025-10-04 12:00:00', 2345000.00, 'SP03'),
('ORD12', 'PG15', 'MP02', 'KUR03', '2025-10-04 15:30:00', 1512000.00, 'SP02'),
('ORD13', 'PG01', 'MP04', 'KUR02', '2025-10-05 09:45:00', 10414000.00, 'SP02'),
('ORD14', 'PG11', 'MP01', 'KUR04', '2025-10-05 11:15:00', 5850000.00, 'SP02'),
('ORD15', 'PG02', 'MP03', 'KUR01', '2025-10-05 14:00:00', 3695000.00, 'SP02'),
('ORD16', 'PG13', 'MP01', 'KUR02', '2025-10-06 10:20:00', 1750000.00, 'SP02'),
('ORD17', 'PG14', 'MP02', 'KUR03', '2025-10-06 13:40:00', 12705000.00, 'SP02'),
('ORD18', 'PG03', 'MP04', 'KUR01', '2025-10-07 08:50:00', 43617000.00, 'SP02'),
('ORD19', 'PG05', 'MP01', 'KUR04', '2025-10-07 12:10:00', 1650000.00, 'SP01'),
('ORD20', 'PG08', 'MP03', 'KUR02', '2025-10-07 16:00:00', 2351000.00, 'SP01'),
('ORD21', 'PG06', 'MP02', 'KUR01', '2025-10-08 09:30:00', 5862000.00, 'SP01'),
('ORD22', 'PG10', 'MP01', 'KUR03', '2025-10-08 11:50:00', 545000.00, 'SP01'),
('ORD23', 'PG04', 'MP04', 'KUR02', '2025-10-09 10:00:00', 11899000.00, 'SP01'),
('ORD24', 'PG12', 'MP01', 'KUR04', '2025-10-09 14:30:00', 15000000.00, 'SP01'),
('ORD25', 'PG07', 'MP02', 'KUR01', '2025-10-09 17:15:00', 1915000.00, 'SP04'),
('ORD26', 'PG01', 'MP03', 'KUR03', '2025-10-10 08:40:00', 10383000.00, 'SP04'),
('ORD27', 'PG09', 'MP01', 'KUR02', '2025-10-10 13:20:00', 147000.00, 'SP03'),
('ORD28', 'PG11', 'MP04', 'KUR01', '2025-10-10 15:50:00', 9085000.00, 'SP03'),
('ORD29', 'PG13', 'MP02', 'KUR04', '2025-10-11 09:10:00', 1379000.00, 'SP02'),
('ORD30', 'PG15', 'MP01', 'KUR03', '2025-10-11 12:40:00', 4589000.00, 'SP02'),
('ORD31', 'PG02', 'MP03', 'KUR02', '2025-10-11 16:20:00', 175000.00, 'SP01'),
('ORD32', 'PG05', 'MP01', 'KUR01', '2025-10-12 10:30:00', 9778000.00, 'SP01'),
('ORD33', 'PG08', 'MP02', 'KUR04', '2025-10-12 14:00:00', 118630000.00, 'SP04'),
('ORD34', 'PG14', 'MP04', 'KUR03', '2025-10-13 09:50:00', 70240000.00, 'SP03'),
('ORD35', 'PG03', 'MP01', 'KUR02', '2025-10-13 11:25:00', 100680000.00, 'SP02'),
('ORD36', 'PG06', 'MP03', 'KUR01', '2025-10-13 15:00:00', 100900000.00, 'SP01'),
('ORD37', 'PG10', 'MP02', 'KUR04', '2025-10-14 08:15:00', 1455000.00, 'SP04'),
('ORD38', 'PG12', 'MP01', 'KUR03', '2025-10-14 13:30:00', 1291000.00, 'SP03'),
('ORD39', 'PG04', 'MP04', 'KUR02', '2025-10-15 10:40:00', 750000.00, 'SP02'),
('ORD40', 'PG07', 'MP01', 'KUR01', '2025-10-15 16:10:00', 4065000.00, 'SP01'),
('ORD41', 'PG01', 'MP02', 'KUR04', '2025-10-16 09:20:00', 4763000.00, 'SP04'),
('ORD42', 'PG09', 'MP03', 'KUR03', '2025-10-16 12:50:00', 16342000.00, 'SP03'),
('ORD43', 'PG11', 'MP01', 'KUR02', '2025-10-16 15:45:00', 1948000.00, 'SP02'),
('ORD44', 'PG13', 'MP04', 'KUR01', '2025-10-17 08:35:00', 960000.00, 'SP01'),
('ORD45', 'PG15', 'MP02', 'KUR03', '2025-10-17 11:55:00', 840000.00, 'SP04'),
('ORD46', 'PG02', 'MP01', 'KUR04', '2025-10-17 14:25:00', 11545000.00, 'SP03'),
('ORD47', 'PG05', 'MP03', 'KUR02', '2025-10-18 10:10:00', 5367000.00, 'SP02'),
('ORD48', 'PG08', 'MP04', 'KUR01', '2025-10-18 13:15:00', 4133000.00, 'SP01'),
('ORD49', 'PG03', 'MP01', 'KUR03', '2025-10-18 16:50:00', 7851000.00, 'SP04'),
('ORD50', 'PG14', 'MP02', 'KUR02', '2025-10-19 09:05:00', 141440000.00, 'SP03');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Karyawan` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `Jabatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Gaji` decimal(12,2) NOT NULL,
  `id_gudang` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `Nama_Karyawan`, `Jabatan`, `Gaji`, `id_gudang`) VALUES
('kar01', 'andi pratama', 'manajer gudang', 8500000.00, 'GD01'),
('kar02', 'sinta melati', 'staf administrasi', 4500000.00, 'GD02'),
('kar03', 'dedi setiawan', 'operator forklift', 4000000.00, 'GD03'),
('kar04', 'bima sakti', 'supervisor', 6000000.00, 'GD04'),
('kar05', 'fitri rahayu', 'staf packing', 3500000.00, 'GD05'),
('kar06', 'yuda mahesa', 'staf loading', 3500000.00, 'GD06'),
('kar07', 'citra dewi', 'manajer gudang', 8000000.00, 'GD07'),
('kar08', 'eko susanto', 'staf administrasi', 4200000.00, 'GD08'),
('kar09', 'maya lestari', 'staf picking', 3800000.00, 'GD09'),
('kar10', 'ridwan kamil', 'supervisor', 5800000.00, 'GD10'),
('kar11', 'ayu ningsih', 'staf packing', 3600000.00, 'GD11'),
('kar12', 'zaki abadi', 'staf loading', 3600000.00, 'GD12'),
('kar13', 'fandi ahmad', 'manajer gudang', 7500000.00, 'GD13'),
('kar14', 'gina utami', 'staf inventaris', 4100000.00, 'GD14'),
('kar15', 'hendra wijaya', 'staf picking', 3700000.00, 'GD15');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
('KT01', 'elektronik', 'segala perangkat bertenaga listrik dan digital.'),
('KT02', 'fashion pria', 'pakaian dan aksesori khusus untuk pria.'),
('KT03', 'fashion wanita', 'pakaian, tas, dan aksesori khusus untuk wanita.'),
('KT04', 'peralatan rumah tangga', 'perlengkapan yang digunakan untuk kebutuhan sehari-hari di rumah.'),
('KT05', 'makanan & minuman', 'produk konsumsi yang siap dimakan atau diminum.'),
('KT06', 'kesehatan & kecantikan', 'produk perawatan kulit, kosmetik, dan suplemen kesehatan.'),
('KT07', 'olahraga & outdoor', 'peralatan dan perlengkapan untuk aktivitas fisik dan luar ruangan.'),
('KT08', 'otomotif', 'suku cadang, aksesori, dan perlengkapan kendaraan.'),
('KT09', 'buku & alat tulis', 'media baca, buku pelajaran, dan perlengkapan kantor.'),
('KT10', 'mainan & hobi', 'produk untuk hiburan, koleksi, dan pengembangan kreativitas.'),
('KT11', 'voucher & jasa', 'layanan digital, langganan software, atau voucher diskon.'),
('KT12', 'perlengkapan bayi', 'semua kebutuhan untuk bayi dan balita.'),
('KT13', 'perhiasan', 'aksesori yang terbuat dari logam mulia atau batu berharga.'),
('KT14', 'properti', 'layanan terkait jual-beli, sewa, atau konsultasi properti.'),
('KT15', 'kerajinan tangan', 'produk unik buatan tangan (handmade) lokal.');

-- --------------------------------------------------------

--
-- Table structure for table `kurir`
--

CREATE TABLE `kurir` (
  `id_kurir` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Kurir` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Estimasi_Waktu` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kurir`
--

INSERT INTO `kurir` (`id_kurir`, `Nama_Kurir`, `Estimasi_Waktu`) VALUES
('KUR01', 'jne reguler', '2-4 hari'),
('KUR02', 'jnt reguler', '2-4 hari'),
('KUR03', 'sicepat reguler', '2-4 hari'),
('KUR04', 'anteraja reguler', '2-4 hari'),
('KUR05', 'pos indonesia standard', '3-5 hari'),
('KUR06', 'jne yes', '1 hari'),
('KUR07', 'jnt express', '1 hari'),
('KUR08', 'sicepat best', '1 hari'),
('KUR09', 'gosend same day', '6-8 jam'),
('KUR10', 'grabexpress same day', '6-8 jam'),
('KUR11', 'jne trucking (jtr)', '5-14 hari'),
('KUR12', 'indah cargo', '7-20 hari'),
('KUR13', 'ems pos internasional', '7-14 hari'),
('KUR14', 'ninja express', '3-5 hari'),
('KUR15', 'paxell', '1-2 hari');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Metode` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Status_Aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `Nama_Metode`, `Status_Aktif`) VALUES
('MP01', 'transfer bank bca', 1),
('MP02', 'transfer bank mandiri', 1),
('MP03', 'transfer bank bni', 1),
('MP04', 'transfer bank bri', 1),
('MP05', 'kartu kredit/debit visa', 1),
('MP06', 'kartu kredit/debit mastercard', 1),
('MP07', 'kartu kredit jcb', 1),
('MP08', 'e-wallet gopay', 1),
('MP09', 'e-wallet dana', 1),
('MP10', 'e-wallet ovo', 1),
('MP11', 'virtual account', 1),
('MP12', 'cicilan 0% kartu kredit', 1),
('MP13', 'bayar di tempat (cod)', 1),
('MP14', 'retail alfamart', 1),
('MP15', 'retail indomaret', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl_daftar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `tgl_daftar`) VALUES
('PG01', 'budi santoso', 'jl. mawar no. 12, bandung', '8123456701', '2025-09-15'),
('PG02', 'siti aminah', 'perum. indah blok b3, jakarta', '8776543202', '2025-09-15'),
('PG03', 'joko susilo', 'komp. permata no. 5a, surabaya', '8589876503', '2025-09-16'),
('PG04', 'rina dewi', 'jl. pahlawan gg. 7, yogyakarta', '8215432104', '2025-09-16'),
('PG05', 'agus kurniawan', 'ruko sentral blok c10, medan', '8112345605', '2025-09-17'),
('PG06', 'nia paramita', 'jl. cemara 45, semarang', '8967890106', '2025-09-17'),
('PG07', 'deni wijaya', 'kp. melati rt 02 rw 01, malang', '8523456707', '2025-09-18'),
('PG08', 'tuti handayani', 'perum. bukit indah, makassar', '8134567808', '2025-09-18'),
('PG09', 'fajar ramadhan', 'jl. mangga besar 15, balikpapan', '8789012309', '2025-09-19'),
('PG10', 'lisa marlina', 'komplek green view, palembang', '8156789010', '2025-09-19'),
('PG11', 'toni irawan', 'jl. veteran no. 50, samarinda', '8571234511', '2025-09-20'),
('PG12', 'maria ulfa', 'gang soka no. 8, denpasar', '8192345612', '2025-09-20'),
('PG13', 'heru prasetyo', 'jl. gajah mada 100, pontianak', '8183456713', '2025-09-21'),
('PG14', 'devi anggraini', 'perum. harapan jaya blok a7, batam', '8994567814', '2025-09-21'),
('PG15', 'eko saputra', 'jl. sudirman 22, pekanbaru', '8165432115', '2025-09-22');

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Pemasok` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `Alamat` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `No_Kontak` varchar(25) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `Nama_Pemasok`, `Alamat`, `No_Kontak`) VALUES
('pmk01', 'PT. Global Teknologi', 'Jl. Sisingamangaraja 10, Jakarta', '811200101'),
('pmk02', 'CV. Bintang Textile', 'Jl. Mayjen Sungkono 25, Bandung', '812300202'),
('pmk03', 'Sentra Perabotan Jaya', 'Pergudangan A5, Semarang', '856400303'),
('pmk04', 'Kopi Nusantara Makmur', 'Jl. Pahlawan 12, Surabaya', '877500404'),
('pmk05', 'Distributor Kosmetik Sehat', 'Ruko CBD Blok H, Bekasi', '815600505'),
('pmk06', 'Supplier Sport & Outdoor', 'Jl. Raya Cikarang KM 20', '896700606'),
('pmk07', 'Toko Suku Cadang Prima', 'Kawasan Industri 2, Jakarta', '852800707'),
('pmk08', 'Penerbit Karya Fiksi', 'Jl. Matraman 5, Jakarta Timur', '813900808'),
('pmk09', 'Importir Mainan Edukasi', 'Kawasan Berikat Tangerang', '878000909'),
('pmk10', 'Jasa Digital & Lisensi', 'Gedung Cyber Lt. 5, Jakarta', '815101010'),
('pmk11', 'CV. Perlengkapan Bayi', 'Jl. Setiabudi 30, Bandung', '819201111'),
('pmk12', 'Toko Emas & Perhiasan Abadi', 'Pusat Grosir Blok G, Surabaya', '818301212'),
('pmk13', 'Agensi Properti Mandiri', 'Menara Sudirman Lt. 15, Jakarta', '816401313'),
('pmk14', 'Kerajinan Tangan Lokal', 'Desa Seni, Yogyakarta', '899501414'),
('pmk15', 'PT. Makanan Segar Cepat', 'Pergudangan Transito, Bogor', '816601515');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pesanan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_metode` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_bayar` datetime NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `id_metode`, `tgl_bayar`, `jumlah_bayar`) VALUES
('PMB01', 'ORD01', 'MP01', '2025-10-01 09:00:00', 4920000.00),
('PMB02', 'ORD02', 'MP02', '2025-10-01 09:45:00', 665000.00),
('PMB03', 'ORD03', 'MP01', '2025-10-01 11:15:00', 88585000.00),
('PMB04', 'ORD04', 'MP03', '2025-10-02 11:50:00', 6525000.00),
('PMB05', 'ORD05', 'MP02', '2025-10-02 13:30:00', 75340000.00),
('PMB06', 'ORD06', 'MP01', '2025-10-02 14:40:00', 64352000.00),
('PMB07', 'ORD07', 'MP04', '2025-10-03 09:30:00', 1050000.00),
('PMB08', 'ORD08', 'MP01', '2025-10-03 11:00:00', 3981000.00),
('PMB09', 'ORD09', 'MP02', '2025-10-03 17:15:00', 17216000.00),
('PMB10', 'ORD10', 'MP03', '2025-10-04 08:50:00', 5201000.00),
('PMB11', 'ORD11', 'MP01', '2025-10-04 12:30:00', 2345000.00),
('PMB12', 'ORD12', 'MP02', '2025-10-04 16:00:00', 1512000.00),
('PMB13', 'ORD13', 'MP04', '2025-10-05 10:15:00', 10414000.00),
('PMB14', 'ORD14', 'MP01', '2025-10-05 11:45:00', 5850000.00),
('PMB15', 'ORD15', 'MP03', '2025-10-05 14:30:00', 3695000.00),
('PMB16', 'ORD16', 'MP01', '2025-10-06 10:50:00', 1750000.00),
('PMB17', 'ORD17', 'MP02', '2025-10-06 14:10:00', 12705000.00),
('PMB18', 'ORD18', 'MP04', '2025-10-07 09:20:00', 43617000.00),
('PMB19', 'ORD19', 'MP01', '2025-10-07 12:40:00', 1650000.00),
('PMB20', 'ORD20', 'MP03', '2025-10-07 16:30:00', 2351000.00),
('PMB21', 'ORD21', 'MP02', '2025-10-08 10:00:00', 5862000.00),
('PMB22', 'ORD22', 'MP01', '2025-10-08 12:20:00', 545000.00),
('PMB23', 'ORD23', 'MP04', '2025-10-09 10:30:00', 11899000.00),
('PMB24', 'ORD24', 'MP01', '2025-10-09 15:00:00', 15000000.00),
('PMB25', 'ORD25', 'MP02', '2025-10-09 17:45:00', 1915000.00),
('PMB26', 'ORD26', 'MP03', '2025-10-10 09:10:00', 10383000.00),
('PMB27', 'ORD27', 'MP01', '2025-10-10 13:50:00', 147000.00),
('PMB28', 'ORD28', 'MP04', '2025-10-10 16:20:00', 9085000.00),
('PMB29', 'ORD29', 'MP02', '2025-10-11 09:40:00', 1379000.00),
('PMB30', 'ORD30', 'MP01', '2025-10-11 13:10:00', 4589000.00),
('PMB31', 'ORD31', 'MP03', '2025-10-11 16:50:00', 175000.00),
('PMB32', 'ORD32', 'MP01', '2025-10-12 11:00:00', 9778000.00),
('PMB33', 'ORD33', 'MP02', '2025-10-12 14:30:00', 118630000.00),
('PMB34', 'ORD34', 'MP04', '2025-10-13 10:20:00', 70240000.00),
('PMB35', 'ORD35', 'MP01', '2025-10-13 11:55:00', 100680000.00),
('PMB36', 'ORD36', 'MP03', '2025-10-13 15:30:00', 100900000.00),
('PMB37', 'ORD37', 'MP02', '2025-10-14 08:45:00', 1455000.00),
('PMB38', 'ORD38', 'MP01', '2025-10-14 14:00:00', 1291000.00),
('PMB39', 'ORD39', 'MP04', '2025-10-15 11:10:00', 750000.00),
('PMB40', 'ORD40', 'MP01', '2025-10-15 16:40:00', 4065000.00),
('PMB41', 'ORD41', 'MP02', '2025-10-16 09:50:00', 4763000.00),
('PMB42', 'ORD42', 'MP03', '2025-10-16 13:20:00', 16342000.00),
('PMB43', 'ORD43', 'MP01', '2025-10-16 16:15:00', 1948000.00),
('PMB44', 'ORD44', 'MP04', '2025-10-17 09:05:00', 960000.00),
('PMB45', 'ORD45', 'MP02', '2025-10-17 12:25:00', 840000.00),
('PMB46', 'ORD46', 'MP01', '2025-10-17 14:55:00', 11545000.00),
('PMB47', 'ORD47', 'MP03', '2025-10-18 10:40:00', 5367000.00),
('PMB48', 'ORD48', 'MP04', '2025-10-18 13:45:00', 4133000.00),
('PMB49', 'ORD49', 'MP01', '2025-10-18 17:20:00', 7851000.00),
('PMB50', 'ORD50', 'MP02', '2025-10-19 09:35:00', 141440000.00);

-- --------------------------------------------------------

--
-- Table structure for table `penerimaan_stok`
--

CREATE TABLE `penerimaan_stok` (
  `id_terima` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pemasok` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_produk` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_gudang` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_terima` date NOT NULL,
  `kuantitas_terima` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penerimaan_stok`
--

INSERT INTO `penerimaan_stok` (`id_terima`, `id_pemasok`, `id_produk`, `id_gudang`, `tgl_terima`, `kuantitas_terima`) VALUES
('TR01', 'pmk01', 'PR01', 'GD01', '2025-09-15', 50),
('TR02', 'pmk02', 'PR02', 'GD02', '2025-09-16', 100),
('TR03', 'pmk03', 'PR03', 'GD03', '2025-09-17', 80),
('TR04', 'pmk04', 'PR04', 'GD04', '2025-09-18', 30),
('TR05', 'pmk05', 'PR05', 'GD05', '2025-09-19', 200),
('TR06', 'pmk06', 'PR06', 'GD06', '2025-09-20', 150),
('TR07', 'pmk07', 'PR07', 'GD07', '2025-09-21', 40),
('TR08', 'pmk08', 'PR08', 'GD08', '2025-09-22', 300),
('TR09', 'pmk09', 'PR09', 'GD09', '2025-09-23', 120),
('TR10', 'pmk10', 'PR10', 'GD10', '2025-09-24', 20),
('TR11', 'pmk11', 'PR11', 'GD11', '2025-09-25', 500),
('TR12', 'pmk12', 'PR12', 'GD12', '2025-09-26', 180),
('TR13', 'pmk13', 'PR13', 'GD13', '2025-09-27', 60),
('TR14', 'pmk14', 'PR14', 'GD14', '2025-09-28', 400),
('TR15', 'pmk15', 'PR15', 'GD15', '2025-09-29', 25),
('TR16', 'pmk01', 'PR02', 'GD01', '2025-09-30', 90),
('TR17', 'pmk02', 'PR03', 'GD02', '2025-10-01', 70),
('TR18', 'pmk03', 'PR04', 'GD03', '2025-10-02', 35),
('TR19', 'pmk04', 'PR05', 'GD04', '2025-10-03', 250),
('TR20', 'pmk05', 'PR06', 'GD05', '2025-10-04', 130),
('TR21', 'pmk06', 'PR07', 'GD06', '2025-10-05', 50),
('TR22', 'pmk07', 'PR08', 'GD07', '2025-10-06', 350),
('TR23', 'pmk08', 'PR09', 'GD08', '2025-10-07', 140),
('TR24', 'pmk09', 'PR10', 'GD09', '2025-10-08', 15),
('TR25', 'pmk10', 'PR11', 'GD10', '2025-10-09', 600),
('TR26', 'pmk11', 'PR12', 'GD11', '2025-10-10', 200),
('TR27', 'pmk12', 'PR13', 'GD12', '2025-10-11', 50),
('TR28', 'pmk13', 'PR14', 'GD13', '2025-10-12', 450),
('TR29', 'pmk14', 'PR15', 'GD14', '2025-10-13', 30),
('TR30', 'pmk15', 'PR01', 'GD15', '2025-10-14', 60),
('TR31', 'pmk01', 'PR03', 'GD01', '2025-10-15', 85),
('TR32', 'pmk02', 'PR04', 'GD02', '2025-10-16', 40),
('TR33', 'pmk03', 'PR05', 'GD03', '2025-10-17', 220),
('TR34', 'pmk04', 'PR06', 'GD04', '2025-10-18', 160),
('TR35', 'pmk05', 'PR07', 'GD05', '2025-10-19', 45),
('TR36', 'pmk06', 'PR08', 'GD06', '2025-10-20', 320),
('TR37', 'pmk07', 'PR09', 'GD07', '2025-10-21', 110),
('TR38', 'pmk08', 'PR10', 'GD08', '2025-10-22', 25),
('TR39', 'pmk09', 'PR11', 'GD09', '2025-10-23', 550),
('TR40', 'pmk10', 'PR12', 'GD10', '2025-10-24', 190),
('TR41', 'pmk11', 'PR13', 'GD11', '2025-10-25', 65),
('TR42', 'pmk12', 'PR14', 'GD12', '2025-10-26', 420),
('TR43', 'pmk13', 'PR15', 'GD13', '2025-10-27', 35),
('TR44', 'pmk14', 'PR01', 'GD14', '2025-10-28', 55),
('TR45', 'pmk15', 'PR02', 'GD15', '2025-10-29', 95),
('TR46', 'pmk01', 'PR04', 'GD01', '2025-10-30', 45),
('TR47', 'pmk02', 'PR05', 'GD02', '2025-10-31', 240),
('TR48', 'pmk03', 'PR06', 'GD03', '2025-11-01', 140),
('TR49', 'pmk04', 'PR07', 'GD04', '2025-11-02', 55),
('TR50', 'pmk05', 'PR08', 'GD05', '2025-11-03', 280),
('TR51', 'pmk13', 'PR04', 'GD01', '2026-01-30', 12);

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id_pengiriman` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pesanan` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_kurir` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_kirim` date NOT NULL,
  `no_resi` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status_kirim` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`id_pengiriman`, `id_pesanan`, `id_kurir`, `tgl_kirim`, `no_resi`, `status_kirim`) VALUES
('PGK01', 'ORD01', 'kur01', '2025-10-03', 'RESI-001JNE', 'Sudah Diterima'),
('PGK02', 'ORD02', 'kur03', '2025-10-03', 'RESI-002SICE', 'Sudah Diterima'),
('PGK03', 'ORD03', 'kur02', '2025-10-03', 'RESI-003JNT', 'Sudah Diterima'),
('PGK04', 'ORD04', 'kur01', '2025-10-04', 'RESI-004JNE', 'Sudah Diterima'),
('PGK05', 'ORD05', 'kur04', '2025-10-04', 'RESI-005ANTER', 'Sudah Diterima'),
('PGK06', 'ORD06', 'kur02', '2025-10-04', 'RESI-006JNT', 'Sedang Dikirim'),
('PGK07', 'ORD07', 'kur01', '2025-10-05', 'RESI-007JNE', 'Sedang Dikirim'),
('PGK08', 'ORD08', 'kur03', '2025-10-05', 'RESI-008SICE', 'Sedang Dikirim'),
('PGK09', 'ORD09', 'kur02', '2025-10-05', 'RESI-009JNT', 'Sedang Dikirim'),
('PGK10', 'ORD10', 'kur04', '2025-10-06', 'RESI-010ANTER', 'Sedang Dikirim'),
('PGK11', 'ORD11', 'kur01', '2025-10-06', 'RESI-011JNE', 'Sedang Dikirim'),
('PGK12', 'ORD12', 'kur03', '2025-10-06', 'RESI-012SICE', 'Sedang Diproses'),
('PGK13', 'ORD13', 'kur02', '2025-10-07', 'RESI-013JNT', 'Sedang Diproses'),
('PGK14', 'ORD14', 'kur04', '2025-10-07', 'RESI-014ANTER', 'Sedang Diproses'),
('PGK15', 'ORD15', 'kur01', '2025-10-07', 'RESI-015JNE', 'Sedang Diproses'),
('PGK16', 'ORD16', 'kur02', '2025-10-08', 'RESI-016JNT', 'Sedang Diproses'),
('PGK17', 'ORD17', 'kur03', '2025-10-08', 'RESI-017SICE', 'Sedang Diproses'),
('PGK18', 'ORD18', 'kur01', '2025-10-09', 'RESI-018JNE', 'Sedang Diproses'),
('PGK19', 'ORD19', 'kur04', '2025-10-09', 'RESI-019ANTER', 'Menunggu Pengiriman'),
('PGK20', 'ORD20', 'kur02', '2025-10-09', 'RESI-020JNT', 'Menunggu Pengiriman'),
('PGK21', 'ORD21', 'kur01', '2025-10-10', 'RESI-021JNE', 'Menunggu Pengiriman'),
('PGK22', 'ORD22', 'kur03', '2025-10-10', 'RESI-022SICE', 'Menunggu Pengiriman'),
('PGK23', 'ORD23', 'kur02', '2025-10-11', 'RESI-023JNT', 'Menunggu Pengiriman'),
('PGK24', 'ORD24', 'kur04', '2025-10-11', 'RESI-024ANTER', 'Menunggu Pengiriman'),
('PGK25', 'ORD25', 'kur01', '2025-10-11', 'RESI-025JNE', 'Sudah Diterima'),
('PGK26', 'ORD26', 'kur03', '2025-10-12', 'RESI-026SICE', 'Sudah Diterima'),
('PGK27', 'ORD27', 'kur02', '2025-10-12', 'RESI-027JNT', 'Sedang Dikirim'),
('PGK28', 'ORD28', 'kur01', '2025-10-12', 'RESI-028JNE', 'Sedang Dikirim'),
('PGK29', 'ORD29', 'kur04', '2025-10-13', 'RESI-029ANTER', 'Sedang Diproses'),
('PGK30', 'ORD30', 'kur03', '2025-10-13', 'RESI-030SICE', 'Sedang Diproses'),
('PGK31', 'ORD31', 'kur02', '2025-10-13', 'RESI-031JNT', 'Menunggu Pengiriman'),
('PGK32', 'ORD32', 'kur01', '2025-10-14', 'RESI-032JNE', 'Menunggu Pengiriman'),
('PGK33', 'ORD33', 'kur04', '2025-10-14', 'RESI-033ANTER', 'Sudah Diterima'),
('PGK34', 'ORD34', 'kur03', '2025-10-15', 'RESI-034SICE', 'Sedang Dikirim'),
('PGK35', 'ORD35', 'kur02', '2025-10-15', 'RESI-035JNT', 'Sedang Diproses'),
('PGK36', 'ORD36', 'kur01', '2025-10-15', 'RESI-036JNE', 'Menunggu Pengiriman'),
('PGK37', 'ORD37', 'kur04', '2025-10-16', 'RESI-037ANTER', 'Sudah Diterima'),
('PGK38', 'ORD38', 'kur03', '2025-10-16', 'RESI-038SICE', 'Sedang Dikirim'),
('PGK39', 'ORD39', 'kur02', '2025-10-17', 'RESI-039JNT', 'Sedang Diproses'),
('PGK40', 'ORD40', 'kur01', '2025-10-17', 'RESI-040JNE', 'Menunggu Pengiriman'),
('PGK41', 'ORD41', 'kur04', '2025-10-18', 'RESI-041ANTER', 'Sudah Diterima'),
('PGK42', 'ORD42', 'kur03', '2025-10-18', 'RESI-042SICE', 'Sedang Dikirim'),
('PGK43', 'ORD43', 'kur02', '2025-10-18', 'RESI-043JNT', 'Sedang Diproses'),
('PGK44', 'ORD44', 'kur01', '2025-10-19', 'RESI-044JNE', 'Menunggu Pengiriman'),
('PGK45', 'ORD45', 'kur03', '2025-10-19', 'RESI-045SICE', 'Sudah Diterima'),
('PGK46', 'ORD46', 'kur04', '2025-10-20', 'RESI-046ANTER', 'Sedang Dikirim'),
('PGK47', 'ORD47', 'kur02', '2025-10-20', 'RESI-047JNT', 'Sedang Diproses'),
('PGK48', 'ORD48', 'kur01', '2025-10-20', 'RESI-048JNE', 'Menunggu Pengiriman'),
('PGK49', 'ORD49', 'kur03', '2025-10-21', 'RESI-049SICE', 'Sudah Diterima'),
('PGK50', 'ORD50', 'kur02', '2025-10-21', 'RESI-050JNT', 'Sedang Dikirim');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Produk` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `Harga` decimal(10,2) NOT NULL,
  `Berat` decimal(6,2) DEFAULT NULL,
  `Stok_Awal` int NOT NULL,
  `id_kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `Nama_Produk`, `Harga`, `Berat`, `Stok_Awal`, `id_kategori`) VALUES
('PR01', 'Smartphone X Pro', 12500000.00, 0.25, 80, 'KT01'),
('PR02', 'Kemeja Batik Slim Fit', 285000.00, 0.40, 150, 'KT02'),
('PR03', 'Tas Selempang Kulit', 550000.00, 0.80, 120, 'KT03'),
('PR04', 'Blender Otomatis 5L', 799000.00, 3.50, 65, 'KT04'),
('PR05', 'Kopi Arabika Premium 250gr', 95000.00, 0.30, 300, 'KT05'),
('PR06', 'Serum Wajah Brightening', 189000.00, 0.15, 220, 'KT06'),
('PR07', 'Matras Yoga Anti Slip', 175000.00, 1.20, 90, 'KT07'),
('PR08', 'Oli Mesin Synthetic 4T', 85000.00, 1.00, 400, 'KT08'),
('PR09', 'Buku Fiksi Sejarah Dunia', 120000.00, 0.60, 180, 'KT09'),
('PR10', 'Drone Mini Kamera HD', 999000.00, 0.50, 45, 'KT10'),
('PR11', 'Langganan Streaming 1 Bulan', 49000.00, 0.00, 999, 'KT11'),
('PR12', 'Popok Sekali Pakai (Isi 50)', 135000.00, 1.50, 250, 'KT12'),
('PR13', 'Kalung Perak Zirconia', 450000.00, 0.10, 70, 'KT13'),
('PR14', 'Ebook Panduan Investasi Properti', 75000.00, 0.00, 999, 'KT14'),
('PR15', 'Patung Kayu Jati Ukir', 1500000.00, 5.00, 30, 'KT15');

-- --------------------------------------------------------

--
-- Table structure for table `status_pesanan`
--

CREATE TABLE `status_pesanan` (
  `id_status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Nama_Status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status_pesanan`
--

INSERT INTO `status_pesanan` (`id_status`, `Nama_Status`) VALUES
('SP15', 'barang dikembalikan'),
('SP07', 'dalam perjalanan'),
('SP12', 'dibatalkan oleh pelanggan'),
('SP13', 'dibatalkan oleh penjual'),
('SP01', 'menunggu pembayaran'),
('SP06', 'menunggu pick-up kurir'),
('SP03', 'pembayaran gagal'),
('SP02', 'pembayaran terkonfirmasi'),
('SP14', 'pengembalian dana'),
('SP04', 'pesanan diproses'),
('SP09', 'sedang diantar kurir'),
('SP05', 'sedang disiapkan'),
('SP11', 'selesai'),
('SP10', 'telah diterima'),
('SP08', 'tiba di hub terdekat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `gudang`
--
ALTER TABLE `gudang`
  ADD PRIMARY KEY (`id_gudang`);

--
-- Indexes for table `header_pesanan`
--
ALTER TABLE `header_pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_metode` (`id_metode`),
  ADD KEY `id_kurir` (`id_kurir`),
  ADD KEY `id_status` (`id_status`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`),
  ADD KEY `id_gudang` (`id_gudang`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kurir`
--
ALTER TABLE `kurir`
  ADD PRIMARY KEY (`id_kurir`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_metode` (`id_metode`);

--
-- Indexes for table `penerimaan_stok`
--
ALTER TABLE `penerimaan_stok`
  ADD PRIMARY KEY (`id_terima`),
  ADD KEY `id_pemasok` (`id_pemasok`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_gudang` (`id_gudang`);

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id_pengiriman`),
  ADD UNIQUE KEY `id_pesanan` (`id_pesanan`),
  ADD UNIQUE KEY `no_resi` (`no_resi`),
  ADD KEY `id_kurir` (`id_kurir`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `status_pesanan`
--
ALTER TABLE `status_pesanan`
  ADD PRIMARY KEY (`id_status`),
  ADD UNIQUE KEY `Nama_Status` (`Nama_Status`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `header_pesanan` (`id_pesanan`),
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `header_pesanan`
--
ALTER TABLE `header_pesanan`
  ADD CONSTRAINT `header_pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `header_pesanan_ibfk_2` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`),
  ADD CONSTRAINT `header_pesanan_ibfk_3` FOREIGN KEY (`id_kurir`) REFERENCES `kurir` (`id_kurir`),
  ADD CONSTRAINT `header_pesanan_ibfk_4` FOREIGN KEY (`id_status`) REFERENCES `status_pesanan` (`id_status`);

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`id_gudang`) REFERENCES `gudang` (`id_gudang`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `header_pesanan` (`id_pesanan`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`);

--
-- Constraints for table `penerimaan_stok`
--
ALTER TABLE `penerimaan_stok`
  ADD CONSTRAINT `penerimaan_stok_ibfk_1` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`),
  ADD CONSTRAINT `penerimaan_stok_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `penerimaan_stok_ibfk_3` FOREIGN KEY (`id_gudang`) REFERENCES `gudang` (`id_gudang`);

--
-- Constraints for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD CONSTRAINT `pengiriman_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `header_pesanan` (`id_pesanan`),
  ADD CONSTRAINT `pengiriman_ibfk_2` FOREIGN KEY (`id_kurir`) REFERENCES `kurir` (`id_kurir`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
