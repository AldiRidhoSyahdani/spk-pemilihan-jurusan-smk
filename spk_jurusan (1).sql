-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 24, 2026 at 04:25 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_jurusan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@gmail.com', '$2y$12$MZLAfEGNyrM9rn78igtIbOJCIGn2S3kXE/phie0ZBGcX7HZ.yi07S', '2026-07-05 21:42:04', '2026-07-20 00:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `bobot_kriteria`
--

CREATE TABLE `bobot_kriteria` (
  `id_bobot` bigint UNSIGNED NOT NULL,
  `id_kriteria` bigint UNSIGNED NOT NULL,
  `bobot` double NOT NULL,
  `cr` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bobot_kriteria`
--

INSERT INTO `bobot_kriteria` (`id_bobot`, `id_kriteria`, `bobot`, `cr`, `created_at`, `updated_at`) VALUES
(103, 1, 0.44159586546476, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(104, 2, 0.259791319556, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(105, 3, 0.14636886751509, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(106, 4, 0.081058881364978, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(107, 5, 0.045962837556176, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(108, 6, 0.025222228543001, 0.080906184854404, '2026-08-13 19:26:23', '2026-08-13 19:26:23');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Wali Kelas','Guru BK') COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nama`, `nip`, `jk`, `email`, `role`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Lukman Nulhakim, S.Pd', '199209082020121006', 'L', 'lukmanulhakim@gmail.com', 'Wali Kelas', '199209082020121006', '$2y$12$RXSeUqNFl6zhDgy1aaVj8ehvo1Zpo6b6ceHdx5R3KxsHz3SjJkis2', '2026-07-14 06:53:26', '2026-07-14 06:53:26'),
(2, 'Reni Oktora Dewi, S.S., M.Pd', '197605202022212006', 'P', 'reni@gmail.com', 'Wali Kelas', '197605202022212006', '$2y$12$DmaWIJz3jQjlu5hsXeZxy.VRckxcLo7GHJswUooGj8bVkrrzHRLR2', '2026-07-14 06:54:31', '2026-07-14 06:54:31'),
(3, 'Hj. Tati Nurhayati, S.Pd', '197003162023212001', 'P', 'tati1234@gmail.com', 'Wali Kelas', '197003162023212001', '$2y$12$Byv4igpJGa7Y9QKISQqAi.wUwZt0E3xGgDPaIzdntqUswwbkMUuuK', '2026-07-14 06:55:28', '2026-07-21 00:04:18');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_rekomendasi`
--

CREATE TABLE `hasil_rekomendasi` (
  `id_hasil` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `nilai_preferensi` double NOT NULL,
  `ranking` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hasil_rekomendasi`
--

INSERT INTO `hasil_rekomendasi` (`id_hasil`, `id_siswa`, `id_jurusan`, `nilai_preferensi`, `ranking`, `created_at`, `updated_at`) VALUES
(1782, 16, 7, 0.982204, 1, '2026-08-25 20:55:50', '2026-08-25 20:55:50'),
(1783, 16, 8, 0.961221, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1784, 16, 6, 0.808718, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1785, 17, 9, 0.961221, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1786, 17, 10, 0.928747, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1787, 17, 1, 0.673282, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1788, 18, 11, 0.952701, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1789, 18, 12, 0.938289, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1790, 18, 1, 0.673282, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1791, 19, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1792, 19, 12, 0.962607, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1793, 19, 11, 0.952701, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1794, 20, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1795, 20, 5, 0.933398, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1796, 20, 12, 0.785969, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1797, 21, 12, 0.994956, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1798, 21, 11, 0.989911, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1799, 21, 4, 0.980719, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1800, 22, 4, 0.97842, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1801, 22, 5, 0.928984, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1802, 22, 12, 0.795336, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1803, 23, 12, 0.994956, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1804, 23, 11, 0.989911, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1805, 23, 4, 0.980719, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1806, 24, 4, 0.97842, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1807, 24, 12, 0.971974, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1808, 24, 11, 0.96693, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1809, 25, 4, 0.990807, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1810, 25, 5, 0.935696, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1811, 25, 11, 0.823362, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1812, 26, 12, 0.994956, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1813, 26, 11, 0.989911, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1814, 26, 4, 0.980719, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1815, 27, 4, 0.990807, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1816, 27, 5, 0.935696, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1817, 27, 11, 0.823362, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1818, 28, 4, 0.990807, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1819, 28, 5, 0.935696, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1820, 28, 11, 0.823362, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1821, 31, 12, 0.985589, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1822, 31, 11, 0.975682, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1823, 31, 1, 0.945059, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1824, 32, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1825, 32, 9, 0.938495, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1826, 32, 10, 0.938495, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1827, 33, 8, 0.993694, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1828, 33, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1829, 33, 9, 0.928363, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1830, 34, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1831, 34, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1832, 34, 9, 0.881754, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1833, 35, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1834, 35, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1835, 35, 6, 0.808718, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1836, 36, 7, 0.995404, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1837, 36, 12, 0.994956, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1838, 36, 11, 0.989911, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1839, 37, 8, 0.993694, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1840, 37, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1841, 37, 9, 0.928363, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1842, 38, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1843, 38, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1844, 38, 6, 0.985357, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1845, 39, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1846, 39, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1847, 39, 6, 0.985357, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1848, 40, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1849, 40, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1850, 40, 7, 0.982204, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1851, 41, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1852, 41, 9, 0.938495, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1853, 41, 10, 0.938495, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1854, 42, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1855, 42, 9, 0.938495, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1856, 42, 10, 0.938495, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1857, 43, 7, 0.982204, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1858, 43, 6, 0.977251, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1859, 43, 3, 0.969377, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1860, 44, 7, 0.995404, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1861, 44, 12, 0.98685, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1862, 44, 5, 0.983241, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1863, 45, 5, 0.983241, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1864, 45, 4, 0.980719, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1865, 45, 7, 0.818765, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1866, 46, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1867, 46, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1868, 46, 9, 0.881754, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1869, 47, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1870, 47, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1871, 47, 7, 0.982204, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1872, 48, 8, 0.993694, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1873, 48, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1874, 48, 9, 0.928363, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1875, 49, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1876, 49, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1877, 49, 6, 0.985357, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1878, 50, 9, 0.993694, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1879, 50, 10, 0.993694, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1880, 50, 8, 0.969377, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1881, 51, 8, 0.969377, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1882, 51, 7, 0.930245, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1883, 51, 9, 0.881754, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1884, 52, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1885, 52, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1886, 52, 7, 0.805565, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1887, 53, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1888, 53, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1889, 53, 6, 0.808718, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1890, 54, 7, 0.982204, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1891, 54, 6, 0.977251, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1892, 54, 3, 0.969377, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1893, 55, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1894, 55, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1895, 55, 6, 0.985357, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1896, 57, 4, 0.931768, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1897, 57, 5, 0.928615, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1898, 57, 11, 0.776063, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1899, 58, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1900, 58, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1901, 58, 6, 0.985357, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1902, 59, 11, 0.952701, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1903, 59, 6, 0.944827, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1904, 59, 12, 0.938289, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1905, 60, 4, 0.931768, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1906, 60, 5, 0.928615, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1907, 60, 11, 0.776063, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1908, 61, 4, 0.988509, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1909, 61, 5, 0.985357, 2, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1910, 61, 6, 0.808718, 3, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1911, 62, 4, 0.990807, 1, '2026-08-25 20:55:51', '2026-08-25 20:55:51'),
(1912, 62, 5, 0.935696, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1913, 62, 12, 0.80895, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1914, 64, 4, 0.980719, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1915, 64, 5, 0.931283, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1916, 64, 12, 0.818317, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1917, 66, 12, 0.98685, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1918, 66, 4, 0.980719, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1919, 66, 11, 0.965593, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1920, 67, 12, 0.98685, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1921, 67, 4, 0.980719, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1922, 67, 11, 0.965593, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1923, 68, 5, 0.983241, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1924, 68, 4, 0.980719, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1925, 68, 7, 0.818765, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1926, 70, 7, 0.995404, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1927, 70, 12, 0.994956, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1928, 70, 11, 0.989911, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1929, 71, 8, 0.96649, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1930, 71, 9, 0.935608, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1931, 71, 10, 0.935608, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1932, 72, 7, 0.995404, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1933, 72, 12, 0.994956, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1934, 72, 11, 0.989911, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1935, 75, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1936, 75, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1937, 75, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1938, 77, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1939, 77, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1940, 77, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1941, 78, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1942, 78, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1943, 78, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1944, 79, 7, 0.995404, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1945, 79, 12, 0.994956, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1946, 79, 11, 0.989911, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1947, 80, 4, 0.990807, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1948, 80, 5, 0.987655, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1949, 80, 11, 0.823362, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1950, 81, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1951, 81, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1952, 81, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1953, 82, 4, 0.990807, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1954, 82, 5, 0.987655, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1955, 82, 7, 0.81246, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1956, 83, 4, 0.990807, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1957, 83, 7, 0.989098, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1958, 83, 5, 0.987655, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1959, 86, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1960, 86, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1961, 86, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1962, 88, 11, 1, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1963, 88, 12, 0.993694, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1964, 88, 4, 0.990807, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1965, 89, 7, 0.995404, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1966, 89, 12, 0.994956, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1967, 89, 11, 0.989911, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1968, 90, 7, 0.995404, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1969, 90, 12, 0.994956, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1970, 90, 11, 0.989911, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1971, 92, 8, 0.960184, 1, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1972, 92, 7, 0.93714, 2, '2026-08-25 20:55:52', '2026-08-25 20:55:52'),
(1973, 92, 5, 0.883738, 3, '2026-08-25 20:55:52', '2026-08-25 20:55:52');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `kode_jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `kode_jurusan`, `nama_jurusan`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'RPL', 'Rekayasa Perangkat Lunak', 'Mempelajari pemrograman, pengembangan aplikasi web, desktop, mobile, dan basis data.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(2, 'TKJ', 'Teknik Komputer dan Jaringan', 'Mempelajari instalasi, konfigurasi, administrasi, dan pemeliharaan jaringan komputer.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(3, 'MM', 'Multimedia', 'Mempelajari desain grafis, fotografi, videografi, animasi, dan multimedia interaktif.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(4, 'AKL', 'Akuntansi', 'Mempelajari pencatatan transaksi keuangan, perpajakan, dan laporan keuangan.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(5, 'MPLB', 'Manajemen Perkantoran', 'Mempelajari administrasi perkantoran, surat-menyurat, arsip, dan pelayanan bisnis.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(6, 'BD', 'Bisnis Digital', 'Mempelajari pemasaran digital, e-commerce, media sosial, dan kewirausahaan digital.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(7, 'PH', 'Perhotelan', 'Mempelajari pelayanan hotel, front office, housekeeping, dan hospitality.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(8, 'TBG', 'Tata Boga', 'Mempelajari pengolahan makanan, minuman, tata hidang, dan usaha kuliner.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(9, 'TKR', 'Teknik Kendaraan Ringan', 'Mempelajari perawatan, diagnosis, dan perbaikan kendaraan roda empat.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(10, 'TSM', 'Teknik Sepeda Motor', 'Mempelajari perawatan, servis, dan perbaikan kendaraan roda dua.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(11, 'FAR', 'Farmasi', 'Mempelajari pelayanan kefarmasian, obat-obatan, dan dasar ilmu kesehatan.', '2026-07-05 21:42:42', '2026-07-05 21:42:42'),
(12, 'KPR', 'Keperawatan', 'Mempelajari pelayanan kesehatan dasar, perawatan pasien, dan etika profesi keperawatan.', '2026-07-05 21:42:42', '2026-07-05 21:42:42');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan_sekolah`
--

CREATE TABLE `jurusan_sekolah` (
  `id` bigint UNSIGNED NOT NULL,
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `id_sekolah` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusan_sekolah`
--

INSERT INTO `jurusan_sekolah` (`id`, `id_jurusan`, `id_sekolah`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 2, 1, NULL, NULL),
(3, 9, 1, NULL, NULL),
(10, 4, 2, NULL, NULL),
(11, 5, 2, NULL, NULL),
(12, 6, 2, NULL, NULL),
(13, 7, 2, NULL, NULL),
(14, 2, 5, NULL, NULL),
(15, 4, 5, NULL, NULL),
(16, 5, 5, NULL, NULL),
(17, 6, 5, NULL, NULL),
(18, 2, 6, NULL, NULL),
(19, 4, 6, NULL, NULL),
(20, 11, 6, NULL, NULL),
(21, 12, 6, NULL, NULL),
(22, 1, 7, NULL, NULL),
(23, 2, 7, NULL, NULL),
(24, 3, 7, NULL, NULL),
(25, 2, 8, NULL, NULL),
(26, 3, 8, NULL, NULL),
(27, 1, 9, NULL, NULL),
(28, 2, 9, NULL, NULL),
(29, 3, 9, NULL, NULL),
(30, 4, 10, NULL, NULL),
(31, 5, 10, NULL, NULL),
(32, 7, 10, NULL, NULL),
(33, 8, 10, NULL, NULL),
(34, 11, 11, NULL, NULL),
(35, 2, 12, NULL, NULL),
(36, 4, 12, NULL, NULL),
(37, 5, 12, NULL, NULL),
(38, 2, 13, NULL, NULL),
(39, 4, 13, NULL, NULL),
(40, 2, 14, NULL, NULL),
(41, 9, 14, NULL, NULL),
(42, 10, 14, NULL, NULL),
(43, 4, 15, NULL, NULL),
(44, 5, 15, NULL, NULL),
(45, 6, 15, NULL, NULL),
(46, 3, 16, NULL, NULL),
(47, 4, 16, NULL, NULL),
(48, 7, 16, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` bigint UNSIGNED NOT NULL,
  `kode_kriteria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kriteria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `atribut` enum('benefit','cost') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `atribut`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'C1', 'Minat', 'benefit', 'Skor minat berdasarkan kuesioner minat siswa.', '2026-07-05 21:42:27', '2026-07-05 21:42:27'),
(2, 'C2', 'Nilai Akademik', 'benefit', 'Nilai rata-rata rapor semester 1-5.', '2026-07-05 21:42:27', '2026-07-05 21:42:27'),
(3, 'C3', 'Prestasi', 'benefit', 'Skor prestasi akademik/non-akademik siswa.', '2026-07-05 21:42:27', '2026-07-05 21:42:27'),
(4, 'C4', 'Faktor Lingkungan', 'benefit', 'Skor kuesioner faktor lingkungan siswa.', '2026-07-05 21:42:27', '2026-07-05 21:42:27'),
(5, 'C5', 'Penilaian Guru', 'benefit', 'Rekomendasi penilaian dari Wali Kelas atau Guru BK.', '2026-07-05 21:42:27', '2026-07-05 21:42:27'),
(6, 'C6', 'Ekstrakurikuler', 'benefit', 'Nilai kegiatan ekstrakurikuler.', '2026-07-05 21:42:27', '2026-07-05 21:42:27');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_26_080323_create_admin_table', 1),
(5, '2026_06_26_080353_create_guru_table', 1),
(6, '2026_06_26_080506_create_siswa_table', 1),
(7, '2026_06_26_080523_create_jurusan_table', 1),
(8, '2026_06_26_080541_create_kriteria_table', 1),
(9, '2026_06_26_080614_create_perbandingan__a_h_p_table', 1),
(10, '2026_06_26_080657_create_bobot_ahp_table', 1),
(11, '2026_06_26_080718_create_penilaian_table', 1),
(12, '2026_06_26_080743_create_hasil_rekomendasi_table', 1),
(13, '2026_06_29_080000_create_sekolah_table', 1),
(14, '2026_06_29_080100_create_jurusan_sekolah_table', 1),
(15, '2026_07_05_130736_remove_id_guru_from_siswa_table', 1),
(16, '2026_07_29_084210_add_minat_details_to_penilaian_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `minat` double NOT NULL,
  `akademik` double NOT NULL,
  `prestasi` double NOT NULL,
  `lingkungan` double NOT NULL,
  `penilaian_guru` double NOT NULL,
  `ekstrakurikuler` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `minat_1` tinyint UNSIGNED DEFAULT NULL,
  `minat_2` tinyint UNSIGNED DEFAULT NULL,
  `minat_3` tinyint UNSIGNED DEFAULT NULL,
  `minat_4` tinyint UNSIGNED DEFAULT NULL,
  `minat_5` tinyint UNSIGNED DEFAULT NULL,
  `minat_6` tinyint UNSIGNED DEFAULT NULL,
  `minat_7` tinyint UNSIGNED DEFAULT NULL,
  `minat_8` tinyint UNSIGNED DEFAULT NULL,
  `minat_9` tinyint UNSIGNED DEFAULT NULL,
  `minat_10` tinyint UNSIGNED DEFAULT NULL,
  `minat_11` tinyint UNSIGNED DEFAULT NULL,
  `minat_12` tinyint UNSIGNED DEFAULT NULL,
  `minat_13` tinyint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `id_siswa`, `minat`, `akademik`, `prestasi`, `lingkungan`, `penilaian_guru`, `ekstrakurikuler`, `created_at`, `updated_at`, `minat_1`, `minat_2`, `minat_3`, `minat_4`, `minat_5`, `minat_6`, `minat_7`, `minat_8`, `minat_9`, `minat_10`, `minat_11`, `minat_12`, `minat_13`) VALUES
(16, 16, 52.31, 90, 50, 72, 4, 50, '2026-07-14 08:06:43', '2026-08-13 19:17:38', 3, 2, 2, 2, 3, 5, 5, 1, 2, 3, 2, 2, 2),
(17, 17, 33.85, 90, 50, 50, 4, 50, '2026-07-14 08:08:22', '2026-07-29 01:43:28', 2, 1, 1, 1, 1, 1, 1, 5, 5, 1, 1, 1, 1),
(18, 18, 33.85, 90, 50, 50, 4, 50, '2026-07-14 08:09:13', '2026-07-29 01:43:29', 2, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 5),
(19, 19, 64.62, 93, 50, 80, 4, 50, '2026-07-14 08:10:04', '2026-07-15 07:47:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 20, 44.62, 93.5, 50, 76, 4, 50, '2026-07-14 08:10:56', '2026-07-15 07:50:07', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 21, 50.77, 95.75, 50, 68, 5, 100, '2026-07-14 08:11:43', '2026-07-15 07:49:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 22, 47.69, 93, 50, 60, 4, 100, '2026-07-14 08:12:31', '2026-07-15 07:46:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 23, 55.38, 94.5, 50, 60, 5, 100, '2026-07-14 08:13:17', '2026-07-15 00:57:19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 24, 55.38, 92, 50, 60, 4, 100, '2026-07-14 08:14:20', '2026-07-15 07:40:56', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 25, 35.38, 94.75, 50, 60, 5, 50, '2026-07-14 08:15:23', '2026-07-15 07:42:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 26, 52.31, 93.75, 50, 68, 5, 100, '2026-07-14 08:16:01', '2026-07-15 07:43:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, 27, 49.23, 95.25, 50, 60, 5, 50, '2026-07-14 08:16:38', '2026-07-15 07:41:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(28, 28, 46.15, 95.75, 50, 68, 5, 50, '2026-07-14 08:17:18', '2026-07-15 00:55:58', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 31, 80, 92.25, 50, 80, 5, 50, '2026-07-14 08:20:11', '2026-07-20 01:13:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 32, 56.92, 88.75, 50, 48, 4, 50, '2026-07-14 08:23:45', '2026-07-15 08:04:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 33, 55.38, 86.5, 50, 64, 4, 50, '2026-07-14 09:09:00', '2026-07-15 07:24:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 34, 67.69, 87.75, 50, 80, 4, 50, '2026-07-14 09:10:10', '2026-07-15 07:53:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(35, 35, 36.92, 89.5, 50, 56, 4, 50, '2026-07-14 09:11:18', '2026-07-15 07:29:59', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(36, 36, 56.92, 90.5, 50, 60, 5, 100, '2026-07-14 09:12:00', '2026-07-15 07:37:18', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(37, 37, 52.31, 88, 50, 64, 4, 50, '2026-07-14 09:12:41', '2026-07-15 07:57:29', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 38, 66.15, 89, 50, 68, 4, 50, '2026-07-14 09:13:20', '2026-07-15 07:54:32', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 39, 53.85, 91.5, 50, 72, 4, 50, '2026-07-14 09:14:15', '2026-07-15 08:05:16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 40, 64.62, 89.25, 50, 84, 4, 50, '2026-07-14 09:15:13', '2026-07-15 07:55:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 41, 55.38, 88.75, 50, 52, 4, 50, '2026-07-14 09:16:02', '2026-07-15 07:58:24', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 42, 55.38, 88.5, 50, 52, 4, 50, '2026-07-14 09:17:43', '2026-07-15 07:39:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 43, 83.08, 90.25, 50, 80, 4, 50, '2026-07-14 09:18:31', '2026-07-15 07:33:55', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 44, 64.62, 90.25, 50, 76, 5, 100, '2026-07-14 09:18:54', '2026-07-15 08:06:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 45, 47.69, 89.75, 50, 68, 5, 100, '2026-07-14 09:19:56', '2026-07-15 07:22:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(46, 46, 61.54, 87.25, 50, 76, 4, 50, '2026-07-14 09:20:49', '2026-07-15 07:28:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 47, 67.69, 89.75, 50, 88, 4, 50, '2026-07-14 09:22:24', '2026-07-15 07:27:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 48, 69.23, 88.25, 50, 72, 4, 50, '2026-07-14 09:23:51', '2026-07-15 07:25:19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 49, 61.54, 89.5, 50, 68, 4, 50, '2026-07-14 09:25:18', '2026-07-15 07:56:39', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 50, 78.46, 87, 50, 48, 4, 50, '2026-07-14 09:27:05', '2026-07-15 07:34:54', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(51, 51, 69.23, 88, 50, 80, 4, 50, '2026-07-14 09:28:16', '2026-07-15 07:59:16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 52, 44.62, 91.75, 50, 80, 4, 50, '2026-07-14 09:29:05', '2026-07-15 07:21:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 53, 46.15, 89.5, 50, 56, 4, 50, '2026-07-14 09:30:42', '2026-07-15 08:02:32', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 54, 87.69, 89.75, 50, 76, 4, 50, '2026-07-14 09:31:21', '2026-07-15 07:52:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(55, 55, 63.08, 89.5, 50, 60, 4, 50, '2026-07-14 09:32:20', '2026-07-15 07:38:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(57, 57, 47.69, 90.5, 50, 36, 4, 50, '2026-07-14 09:34:35', '2026-07-15 08:07:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(58, 58, 63.08, 89.25, 50, 56, 4, 50, '2026-07-14 09:36:03', '2026-07-15 07:26:16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(59, 59, 56.92, 91, 50, 40, 4, 50, '2026-07-14 09:38:15', '2026-07-15 08:00:07', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(60, 60, 46.15, 89, 50, 52, 4, 50, '2026-07-14 09:39:14', '2026-07-15 08:01:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(61, 61, 47.69, 89, 50, 68, 4, 50, '2026-07-14 09:40:16', '2026-07-15 08:03:16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(62, 62, 47.69, 92.04, 50, 80, 5, 50, '2026-07-14 23:43:53', '2026-07-15 00:47:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(64, 64, 43.08, 92.21, 50, 64, 5, 100, '2026-07-14 23:48:01', '2026-07-15 00:41:37', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(66, 66, 58.46, 92, 50, 80, 5, 100, '2026-07-14 23:49:19', '2026-07-15 00:22:59', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(67, 67, 66.15, 92.96, 50, 100, 5, 100, '2026-07-14 23:49:48', '2026-07-15 00:53:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(68, 68, 43.08, 90.37, 50, 60, 5, 100, '2026-07-14 23:50:13', '2026-07-15 00:21:34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(70, 70, 66.15, 89.29, 50, 68, 5, 100, '2026-07-14 23:55:44', '2026-07-15 00:20:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(71, 71, 56.92, 88.87, 50, 52, 5, 100, '2026-07-14 23:56:20', '2026-07-15 00:36:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(72, 72, 67.69, 90, 50, 68, 5, 100, '2026-07-14 23:56:49', '2026-07-15 00:49:22', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(75, 75, 63.08, 92.66, 50, 68, 5, 50, '2026-07-14 23:58:07', '2026-07-15 00:12:38', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(77, 77, 66.15, 89.04, 50, 60, 5, 50, '2026-07-14 23:58:56', '2026-07-15 00:29:21', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(78, 78, 56.92, 92.29, 50, 68, 5, 50, '2026-07-14 23:59:21', '2026-07-15 00:34:18', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(79, 79, 63.08, 89.29, 50, 72, 5, 100, '2026-07-14 23:59:48', '2026-07-15 00:17:57', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(80, 80, 36.92, 90.54, 50, 72, 5, 50, '2026-07-15 00:00:15', '2026-07-15 00:50:40', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(81, 81, 61.54, 90.58, 50, 72, 5, 50, '2026-07-15 00:00:39', '2026-07-15 00:51:57', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(82, 82, 46.15, 89.75, 50, 88, 5, 50, '2026-07-15 00:01:12', '2026-07-15 00:24:29', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(83, 83, 66.15, 91.96, 50, 80, 5, 50, '2026-07-15 00:01:34', '2026-07-15 00:45:05', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(86, 86, 55.38, 92.5, 50, 64, 5, 50, '2026-07-15 00:02:56', '2026-07-15 00:46:24', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(88, 88, 53.85, 91.54, 50, 72, 5, 50, '2026-07-15 00:04:08', '2026-07-15 00:40:04', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(89, 89, 61.54, 90.83, 50, 64, 5, 100, '2026-07-15 00:04:31', '2026-07-15 00:30:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(90, 90, 50.77, 91.58, 50, 64, 5, 100, '2026-07-15 00:04:59', '2026-07-15 00:43:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(92, 92, 69.23, 88.17, 50, 80, 5, 50, '2026-07-15 00:05:47', '2026-07-15 00:32:36', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `perbandingan_kriteria`
--

CREATE TABLE `perbandingan_kriteria` (
  `id_perbandingan` bigint UNSIGNED NOT NULL,
  `kriteria_1` bigint UNSIGNED NOT NULL,
  `kriteria_2` bigint UNSIGNED NOT NULL,
  `nilai_perbandingan` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perbandingan_kriteria`
--

INSERT INTO `perbandingan_kriteria` (`id_perbandingan`, `kriteria_1`, `kriteria_2`, `nilai_perbandingan`, `created_at`, `updated_at`) VALUES
(256, 1, 2, 3, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(257, 1, 3, 5, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(258, 1, 4, 7, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(259, 1, 5, 7, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(260, 1, 6, 9, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(261, 2, 3, 3, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(262, 2, 4, 5, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(263, 2, 5, 7, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(264, 2, 6, 9, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(265, 3, 4, 3, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(266, 3, 5, 5, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(267, 3, 6, 7, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(268, 4, 5, 3, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(269, 4, 6, 5, '2026-08-13 19:26:23', '2026-08-13 19:26:23'),
(270, 5, 6, 3, '2026-08-13 19:26:23', '2026-08-13 19:26:23');

-- --------------------------------------------------------

--
-- Table structure for table `sekolah`
--

CREATE TABLE `sekolah` (
  `id_sekolah` bigint UNSIGNED NOT NULL,
  `nama_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sekolah`
--

INSERT INTO `sekolah` (`id_sekolah`, `nama_sekolah`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'SMK Negeri 1 Cirebon', 'Jl. Perjuangan, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(2, 'SMK Negeri 2 Cirebon', 'Jl. Dr. Cipto Mangunkusumo No. 202, Pekiringan, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(5, 'SMK Wahidin Cirebon', 'Jl. Dr. Wahidin No. 21, Sukapura, Kejaksan, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(6, 'SMK Veteran Cirebon', 'Jl. Pemuda No. 33, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(7, 'SMK Informatika Al-Irsyad Al-Islamiyyah', 'Jl. Perjuangan No. 31, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(8, 'SMK Telekomunikasi Sekar Kemuning', 'Jl. Sekar Kemuning No. 36, Karyamulya, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:07:40'),
(9, 'SMK Presiden Cirebon', 'Jl. Dr. Cipto Mangunkusumo, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(10, 'SMK Pariwisata Kota Cirebon', 'Jl. Perjuangan No. 4, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(11, 'SMK Cipto Cirebon', 'Jl. Melati Suci IX No. 27D, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(12, 'SMK Widya Utama Cirebon', 'Jl. Ciremai Raya, Harjamukti, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(13, 'SMK Budi Arti Cirebon', 'Jl. Pangeran Drajat No. 59, Drajat, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(14, 'SMK Kartika XIX-3 Cirebon', 'Jl. Karang Jalak No. 61, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(15, 'SMK Nasional Cirebon', 'Jl. Perjuangan Binawan V No. 1, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat', '2026-07-11 00:05:39', '2026-07-11 00:05:39'),
(16, 'SMK Muhammadiyah Kota Cirebon', 'Jl. Karang Kencana No. 44, Panjunan, Kec. Lemahwungkuk, Kota Cirebon, Jawa Barat 45112.', '2026-07-11 00:05:39', '2026-07-11 00:10:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LM4xCRGjgtX3GtQ6vFNihNdzh15eQqZsxQ6b2JmM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxMnR4WVVITXh6UXEyU1c5M3VaUWhqNjBzT3VSQnpOZG54SW54RjhiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ndXJ1XC9yZWtvbWVuZGFzaSIsInJvdXRlIjoiZ3VydS5yZWtvbWVuZGFzaSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInJvbGUiOiJndXJ1IiwiaWRfZ3VydSI6MywibmFtYSI6IkhqLiBUYXRpIE51cmhheWF0aSwgUy5QZCIsInVzZXJuYW1lIjoiMTk3MDAzMTYyMDIzMjEyMDAxIiwiZ3VydV9yb2xlIjoiV2FsaSBLZWxhcyJ9', 1787716537),
('oYg910s2tQIE57lekb1YfPtNehivNHxIrOie8GAo', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvc2lzd2FcL2Rhc2hib2FyZCIsInJvdXRlIjoic2lzd2EuZGFzaGJvYXJkIn0sIl90b2tlbiI6IjJBV0VlWTFwZEsxbVd1N0pwblkwejNGNFhja0lkekVKaG8yMmNnTnoiLCJyb2xlIjoic2lzd2EiLCJpZF9zaXN3YSI6MTcsIm5hbWEiOiJLRVlMQSBBVUxJQSBJU01JIiwidXNlcm5hbWUiOiIyMzI0MDczMTUifQ==', 1786674292),
('xHyKH6uoDdGvNDWiUPJg0A8ZN8BTgyXI9VSGW4D7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWODF4NXZBQzkzZmRpSlg5SndOYUxEWGFrRTFxRDQzb2xTODFEcHE0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ndXJ1XC9yZWtvbWVuZGFzaT9rZWxhcz05RSIsInJvdXRlIjoiZ3VydS5yZWtvbWVuZGFzaSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInJvbGUiOiJndXJ1IiwiaWRfZ3VydSI6MywibmFtYSI6IkhqLiBUYXRpIE51cmhheWF0aSwgUy5QZCIsInVzZXJuYW1lIjoiMTk3MDAzMTYyMDIzMjEyMDAxIiwiZ3VydV9yb2xlIjoiV2FsaSBLZWxhcyJ9', 1786674149),
('XZJnIcCh4mZcQbAD3MkTnviC3rSDHV62NB3JFRVp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJZcml4RHd4c3pObnNhcUdVMDFnSTBqcW1MVkRCTWNuMTRqNFJtRkU1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvc2lzd2EiLCJyb3V0ZSI6InNpc3dhLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwicm9sZSI6ImFkbWluIiwiaWRfYWRtaW4iOjEsIm5hbWEiOiJBZG1pbmlzdHJhdG9yIiwidXNlcm5hbWUiOiJhZG1pbiJ9', 1787716672),
('ydWCSIY0dPljLoVIUtNteS9utRcZPY9kAnSrKjtd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxRmNwaHZxMmpHZXNiZkNZQkh2VWhaSWR6T2ZKeVdlbkgzVFNoaDJFIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zaXN3YVwvcmVrb21lbmRhc2kiLCJyb3V0ZSI6InNpc3dhLnJla29tZW5kYXNpIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwicm9sZSI6InNpc3dhIiwiaWRfc2lzd2EiOjE2LCJuYW1hIjoiSVNBIENIQU5EQU5JIEFTSEFQVVRSSSBIQU5ET0tPIiwidXNlcm5hbWUiOiIyMzI0MDcyODgifQ==', 1787716594),
('YRqnxp6JNdc78Vt50yzIKGcTxMepfurx7820s2tE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW5cL25pbGFpIiwicm91dGUiOiJhZG1pbi5uaWxhaS5pbmRleCJ9LCJfdG9rZW4iOiJvN1p2Y0ZXa0dLWUU3eXlHQm9YbE9oQVhwTGJSQ0VtQWtZV3FTUlgwIiwicm9sZSI6ImFkbWluIiwiaWRfYWRtaW4iOjEsIm5hbWEiOiJBZG1pbmlzdHJhdG9yIiwidXNlcm5hbWUiOiJhZG1pbiJ9', 1786675688);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama`, `jk`, `kelas`, `username`, `password`, `created_at`, `updated_at`) VALUES
(16, '232407288', 'ISA CHANDANI ASHAPUTRI HANDOKO', 'P', '9E', '232407288', '$2y$12$/CaJQlutqnPXgC2netjOvOeoRB8zrQIyF2f.jZ7X1vNAdQhEZYh4.', '2026-07-13 21:33:15', '2026-07-13 21:33:15'),
(17, '232407315', 'KEYLA AULIA ISMI', 'P', '9E', '232407315', '$2y$12$p8JmjVAggGIttvFGyRyvvOtchgtVlpJpqW1U4bRXd6eFfUvkrOlsS', '2026-07-13 21:33:15', '2026-07-13 21:33:15'),
(18, '232407011', 'LUQMAAN FAARI SETIAWAN', 'L', '9E', '232407011', '$2y$12$dPe7Y4CLK95gHap3BGVJ7eBXQNFWIM9xXCxlf6pwV7N0Hj72GR3bW', '2026-07-13 21:33:15', '2026-07-23 01:18:08'),
(19, '232407250', 'MOCH. APRIL NASRULLAH', 'L', '9E', '232407250', '$2y$12$076qkUBzaOgHfl3giC8SjO2dH9c8YjG1vmNSCFp./zQZIafOa53Sy', '2026-07-13 21:33:16', '2026-07-13 21:33:16'),
(20, '232407251', 'MOH HAFIZH ALBANI', 'L', '9E', '232407251', '$2y$12$yKg/We7tPoGTjJpeO92kouplDKF2enpmcmOSzvlJ5RHfRM.0bRiO6', '2026-07-13 21:33:16', '2026-07-13 21:33:16'),
(21, '232407320', 'MUHAMMAD AIDIL HAFIZ', 'L', '9E', '232407320', '$2y$12$GdjJjD6X6b5DZavgSsBf6.m289n9Yq1k9ti0HCRqHRnZF3OAcDF.i', '2026-07-13 21:33:17', '2026-07-13 21:33:17'),
(22, '232407168', 'MUHAMMAD FURQON MADYA', 'L', '9E', '232407168', '$2y$12$utdL2ANndf.ZvIQW87uhC.X9fTrWvLRJ6LR/Pp0p0lJOiwk5XT/ge', '2026-07-13 21:33:17', '2026-07-13 21:33:17'),
(23, '232407169', 'MUHAMMAD NABIL SYARIF', 'L', '9E', '232407169', '$2y$12$niJjn45ZRNBaiyXOeKukUugZ/ancoj4MYfQPt/xpFzai6KLtBpb6a', '2026-07-13 21:33:17', '2026-07-13 21:33:17'),
(24, '232407299', 'NASYWAN ZAKI ARIYANTO', 'L', '9E', '232407299', '$2y$12$HVJHWXB5PDRH.pavXMb4YeW6dWOpzf2nL/LKH.O0qcK.OQlCDnyQm', '2026-07-13 21:33:18', '2026-07-13 21:33:18'),
(25, '232407323', 'NISRINA HANIN AULIA', 'P', '9E', '232407323', '$2y$12$/zlR0SG6CnOzeZ9pc3j0Q.BzaR/p9uxAKfCLQpfo.H.iZGYaGW0sy', '2026-07-13 21:33:18', '2026-07-13 21:33:18'),
(26, '232407204', 'NOVITA HER RAYANINGDIAH', 'P', '9E', '232407204', '$2y$12$t.UeX3CCkjtstC4Cr8vGQ.rHI2E4k93hKcxZ3yYqYu2rrK1tmkN1S', '2026-07-13 21:33:19', '2026-07-13 21:33:19'),
(27, '232407236', 'REZA AHMAD SABIQ', 'L', '9E', '232407236', '$2y$12$kev6AsXLSiGu6Kuge8Ao7euKtzHpEbLjcjU/eHAPFno7Zoq4BZve2', '2026-07-13 21:33:19', '2026-07-13 21:33:19'),
(28, '232407332', 'SUFYAN SALMAN AMAN', 'L', '9E', '232407332', '$2y$12$vW3uZVXWOQxrWIs..UqYDegGv.HDh9OMvYWXHLhUQY/3QAW3pAg9i', '2026-07-13 21:33:19', '2026-07-13 21:33:19'),
(31, '232407182', 'ZOLA HILBRAMSYA ASHSYIFA', 'L', '9E', '232407182', '$2y$12$wBJlJGC2tQrWAaiey0hnLepkFOySRARQFAjsNwHi6aDTuMQrvdkge', '2026-07-13 21:33:21', '2026-07-13 21:33:21'),
(32, '232407309', 'ANDREAN NICOLAI MARCHIANO LEITO', 'L', '9F', '232407309', '$2y$12$imkGWoqTFA6XVLgP7gEtCOPEPWv6M8nlxtGvvQNUGc7ZOSNETVRY.', '2026-07-13 21:33:21', '2026-07-13 21:33:21'),
(33, '232407186', 'ANGGA PRAMANA MULYADI', 'L', '9F', '232407186', '$2y$12$JqFHnyf15kjjilfRF/A0OOIwSR/P5K1Q2Q9n3Z7yQpfxfAwK5g.fi', '2026-07-13 21:33:21', '2026-07-13 21:33:21'),
(34, '232407243', 'ANNISA MAULIDA', 'P', '9F', '232407243', '$2y$12$MtGRCsUJoHe6la9eOh6ziefiMRAqa5t4IjcQLXUHsGNAhDSDFtuqC', '2026-07-13 21:33:22', '2026-07-13 21:33:22'),
(35, '232407063', 'DAFFA MAULANA AKBAR', 'L', '9F', '232407063', '$2y$12$Axt/NTbTXcXWPHsxlw6dUOQLVPd8tUKR1/6G6VO2BLeTS9dIAtJge', '2026-07-13 21:33:22', '2026-07-13 21:33:22'),
(36, '232407127', 'DE AFFAN ALI PRASETIA', 'L', '9F', '232407127', '$2y$12$ZF52pj/NeQoLFpUolOETpOMN0ipfVfMDx9lylqUuMztqUDV.krT9G', '2026-07-13 21:33:23', '2026-07-13 21:33:23'),
(37, '232407245', 'DWI ALSA KARTIKA PUTRI', 'P', '9F', '232407245', '$2y$12$7W2G2wjl22qBfzwU9QFp2ef.aOMNM.drP4h1X1esxyztgOrkLYZvW', '2026-07-13 21:33:23', '2026-07-13 21:33:23'),
(38, '232407282', 'ERVAN AULIA RAMADAN', 'L', '9F', '232407282', '$2y$12$z7MyJDPd9UD4z5rQQsov9uQ0bExR0X1IOFXlf9HDrmZRMH7D2laZy', '2026-07-13 21:33:23', '2026-07-13 21:33:23'),
(39, '232407191', 'EVITA GUNAWAN', 'P', '9F', '232407191', '$2y$12$5nWuSrWezdLUeFVyWpLg.evQke5dkU2iRbiFsrRmEaUVQHRk8cdDS', '2026-07-13 21:33:24', '2026-07-13 21:33:24'),
(40, '232407102', 'GILBY MALEEQ JIBRANI', 'L', '9F', '232407102', '$2y$12$fw0Cn0laaKuaf6WaRJVZbe8TztatxVTKyj.2x9.oRSKtUFHUob472', '2026-07-13 21:33:24', '2026-07-13 21:33:24'),
(41, '232407071', 'IVANKA KIRANTI APRILIYANI', 'P', '9F', '232407071', '$2y$12$0zg6n4V/SXGrRZX/QeG0IeW4n4a5ExNDmDS/0.rx1gIoVY2uIXb4O', '2026-07-13 21:33:25', '2026-07-13 21:33:25'),
(42, '232407134', 'JECKY SEBASTIAN PRATAMA HARIAWAN', 'L', '9F', '232407134', '$2y$12$0v.hU7YL5DZmP5MjsV3UzuaRwJVMPLAOESFSiL5nt7rpEQ4qnGxG6', '2026-07-13 21:33:25', '2026-07-13 21:33:25'),
(43, '232407316', 'KHARIS NUR MARYAMAH', 'P', '9F', '232407316', '$2y$12$3eFpbgt0H6tkMSJsLm2H3ur0N/1IsNrxGN/l0xWExdd/JdB9wScPu', '2026-07-13 21:33:25', '2026-07-13 21:33:25'),
(44, '232407012', 'MALIKHA AL FAYZA', 'P', '9F', '232407012', '$2y$12$XH/vP4H1SDg8V9MtFhCOb.0VLd0XC5vu81rhZSJpgldsh9zZ52Ima', '2026-07-13 21:33:26', '2026-07-13 21:33:26'),
(45, '232407013', 'MOCHAMAD FAUZAN ADHIMA', 'L', '9F', '232407013', '$2y$12$THbXsPCb/27fPsFke5w2m.hw/2QDpVKjSQCVtppcg/MZpF.HNvUD.', '2026-07-13 21:33:26', '2026-07-13 21:33:26'),
(46, '232407075', 'MOCHAMMAD AFDHAN FADHILLAH', 'L', '9F', '232407075', '$2y$12$75QdysWMMAZWav45hmpK1umDGhLaoGxGUqO3dMaZkSF8U5XDdKZOm', '2026-07-13 21:33:26', '2026-07-13 21:33:26'),
(47, '232407318', 'MUHAMAD ALFARO', 'L', '9F', '232407318', '$2y$12$Py2vn3HJ/BswJPnVps8AiuPhfNxo4n8HE5ch0f3hqMEz45cKq3cAq', '2026-07-13 21:33:27', '2026-07-13 21:33:27'),
(48, '232407109', 'MUHAMMAD ILYAS MUBAROK', 'L', '9F', '232407109', '$2y$12$LO3HhtEzhcbE46Hfu1FbU.XTwaI/dpaTvysNaurMuGVMcpTE.cCZ.', '2026-07-13 21:33:27', '2026-07-13 21:33:27'),
(49, '232407110', 'MUHAMMAD KHADAFI ALGIFFARI', 'L', '9F', '232407110', '$2y$12$7ozOrX15XeEugPeykZ9pu.K8SxCcQSlQ9bXQfcMJH20q9gOTWZcZe', '2026-07-13 21:33:28', '2026-07-13 21:33:28'),
(50, '232407321', 'MUHAMMAD LUTHFI', 'L', '9F', '232407321', '$2y$12$SzxIRtTjna94SBp9Kz2B2u2nX9B77odkht862VZr7mjPbortvGHhe', '2026-07-13 21:33:28', '2026-07-13 21:33:28'),
(51, '232407255', 'NADYA AULIA PUTRI', 'P', '9F', '232407255', '$2y$12$Pekwvim6DDIN9ymFLcbVK.vaqbg3N3M0YpZFoWiCLEjzkvm32MAjy', '2026-07-13 21:33:28', '2026-07-13 21:33:28'),
(52, '232407256', 'NAURA SYAFIYYULA\'INI', 'P', '9F', '232407256', '$2y$12$3KKkjBx9Yr6ESH3UPQDjFenx3AYoZFi3XNXUB9hv6zPmLRZ/t7F4S', '2026-07-13 21:33:29', '2026-07-13 21:33:29'),
(53, '232407205', 'PUTRI AMANAH', 'P', '9F', '232407205', '$2y$12$DM4HA3BUkG.0DMWtAtmjU.QOJ25/tSPKHjEM4WSPFhH0wApwhhD.m', '2026-07-13 21:33:29', '2026-07-13 21:33:29'),
(54, '232407234', 'RAIHAN DANISWARA', 'L', '9F', '232407234', '$2y$12$PBxqdTT/B7/e5noEfI.R7ebFIs7mRCnAiS6SmomMLRl7AQYJwCaGy', '2026-07-13 21:33:30', '2026-07-13 21:33:30'),
(55, '232407260', 'RENDI MULYADI', 'L', '9F', '232407260', '$2y$12$RC/UznALOzQ7gxB0bq7ixueiPPNM9LmIu6S7.uKyNAgiEEEQ5BrLW', '2026-07-13 21:33:30', '2026-07-13 21:33:30'),
(57, '232407210', 'SABRINA SALSYA KOMARAN', 'P', '9F', '232407210', '$2y$12$DTPFuxnmDfPgEbkEDjzQTOb5AMpAsFZaRv/44bX/kqifWoJvAAm6e', '2026-07-13 21:33:31', '2026-07-13 21:33:31'),
(58, '232407211', 'SALSABILA INDRIANI', 'P', '9F', '232407211', '$2y$12$Gw2RFR.PHWVhODu1wx7wFu9m84zCgvaOOeY0/PZq5KMKU0QL6QFMG', '2026-07-13 21:33:31', '2026-07-13 21:33:31'),
(59, '232407331', 'SHELFI RIZQILLAH', 'P', '9F', '232407331', '$2y$12$R2hBfNlYXVXWba86RznxgurNayBb6ANialrUZtdUmHX13YKGHmFgu', '2026-07-13 21:33:32', '2026-07-13 21:33:32'),
(60, '232407242', 'SYAFA NURFADILAH', 'P', '9F', '232407242', '$2y$12$vr/gwZpmozMlOs66JncJReUFxuAQMTETBpJthqLHUScbqW.jh5E2a', '2026-07-13 21:33:32', '2026-07-13 21:33:32'),
(61, '232407029', 'VARISKA MUZZAHRANI AL FADILA', 'P', '9F', '232407029', '$2y$12$xJK6oN5TWAYdAQO/uKE..uVn4qY9ZMjomiil2CpoYYZfF.5RY4eNy', '2026-07-13 21:33:32', '2026-07-13 21:33:32'),
(62, '232407123', 'ADINDA DELOVA NURSAFANI', 'P', '9G', '232407123', '$2y$12$CHkFrWBvR.SRP5avS6Z72eBCpePIBLofs/fzJte5sHuTQLkxSan1y', '2026-07-13 21:33:33', '2026-07-13 21:33:33'),
(64, '232407033', 'ANDREA ZEE ARIZKY', 'L', '9G', '232407033', '$2y$12$8gQRgo7GRgD6c3lPxyWINuo5uYyejgYE6XPi2j7OWH72exsAKNteW', '2026-07-13 21:33:34', '2026-07-13 21:33:34'),
(66, '232407004', 'APRILIANA DWI WIJAYANTI', 'P', '9G', '232407004', '$2y$12$C3pMPOZkQl2DSmWsdFRKb.gha4gpbuPK2sfOqg/pwLI6DMNaeiabC', '2026-07-13 21:33:34', '2026-07-13 21:33:34'),
(67, '232407187', 'ATTHAR SHAHRON SIREGAR', 'L', '9G', '232407187', '$2y$12$DGCPRyxgbQfhKWgu2ErjGOrDW5ZYWLoKpolohcwb5Wx8TqEwB1R5u', '2026-07-13 21:33:35', '2026-07-13 21:33:35'),
(68, '232407216', 'BELVA SABRINA INDRA KUSUMA', 'P', '9G', '232407216', '$2y$12$hEfjJAPuZQKok/fmLrQbdu/uOEDepb3aoNgUMCJLYunNTgg90hAiW', '2026-07-13 21:33:35', '2026-07-13 21:33:35'),
(70, '232407218', 'DAFFA ATHAR ARHABURRIZQY', 'L', '9G', '232407218', '$2y$12$7lygoQIx1Q/UAAah03NsmutgKHI4PZJ7ftwLA8qUZwRIM8EsyAHxy', '2026-07-13 21:33:36', '2026-07-13 21:33:36'),
(71, '232407189', 'DIMAS TRI PRASETYO', 'L', '9G', '232407189', '$2y$12$6Q4Q54ddBHVZ3/TvCG8vbeYp1mnzDzXznyhMtV0fCLV69R2v3xHW6', '2026-07-13 21:33:36', '2026-07-13 21:33:36'),
(72, '232407283', 'FAEYZA ADITYA ALFAROBI', 'L', '9G', '232407283', '$2y$12$HLVhd.U7tFFp/57GRc5l0uwQJGLAHIwI79JK897YcY8MHFRiN9BL.', '2026-07-13 21:33:37', '2026-07-13 21:33:37'),
(75, '232407133', 'ISA NA\'ILA KANJAKA', 'P', '9G', '232407133', '$2y$12$jhmGLG19HBOFVHCLz6R0qOxCxdKnZdYpJdZ6NtqwKkGBllNdmFPNi', '2026-07-13 21:33:38', '2026-07-13 21:33:38'),
(77, '232407249', 'KAYSAN FIKRI KHALFANI', 'L', '9G', '232407249', '$2y$12$qwfik4zpycC1q8AyrsuX3uDJGa5PQh/ivODTdGX7GsXcCrN6iV8AG', '2026-07-13 21:33:39', '2026-07-13 21:33:39'),
(78, '232407166', 'MOCH FAJAR RIZKI', 'L', '9G', '232407166', '$2y$12$JG16WdwuG0jM.50B2BNoLOdOcKKWKPrJIJ49Hu0hC1upXIgoDnUTK', '2026-07-13 21:33:39', '2026-07-13 21:33:39'),
(79, '232407015', 'MOHAMMAD NIZAR IKRAM', 'L', '9G', '232407015', '$2y$12$JXEST6faBNfiH1Mn5exE8OOlgkkTwo4Eo77hgFRYNQdsUbdOyHNfO', '2026-07-13 21:33:40', '2026-07-13 21:33:40'),
(80, '232407294', 'MUCHAMMAD NIBRAS AZRIEL', 'L', '9G', '232407294', '$2y$12$vI2/CjtijZSFKbi2yDhJH.s9S0TIjfFZt.wHZ6lWL/Tc1Pm5n5ezK', '2026-07-13 21:33:40', '2026-07-13 21:33:40'),
(81, '232407230', 'MUHAMMAD AZRAN ASYRAF', 'L', '9G', '232407230', '$2y$12$yodgkder44dR1bmKm2x4e.osNw239FaMfpqgYsExP.1ap6o9kQFjG', '2026-07-13 21:33:40', '2026-07-13 21:33:40'),
(82, '232407295', 'MUHAMMAD IHSAN', 'L', '9G', '232407295', '$2y$12$Amcxf7zvHDMiESBYCC0VEOALxvkr54chQZFtB/92YlD0yv.BmKfSW', '2026-07-13 21:33:41', '2026-07-13 21:33:41'),
(83, '232407020', 'NABILA SYAKIRA RISPRAYUDI', 'P', '9G', '232407020', '$2y$12$Sd1HgEkwQ6sZYdzfcXSBYuDcFgMbPtDUAyP9u7G8tTFI1gD.kwC4y', '2026-07-13 21:33:41', '2026-07-13 21:33:41'),
(86, '232407141', 'NAIRA SALSABILLAH', 'P', '9G', '232407141', '$2y$12$MkIIeXJM8LXljIZT8GmB5O6tFyZ3h3isKOZTqJxY/JXAMoOWwsEb6', '2026-07-13 21:33:42', '2026-07-13 21:33:42'),
(88, '232407115', 'QURRATA AYUNI', 'P', '9G', '232407115', '$2y$12$WcjdwBA9ryD0imDBJzqQUeKW0bbbWuHBoKTjLsiSvmPWqrnokttsu', '2026-07-13 21:33:43', '2026-07-13 21:33:43'),
(89, '232407117', 'RIZQI PRATAMA', 'L', '9G', '232407117', '$2y$12$p4fKnBswdiBVxh/GinDru.sNd.LeHsVvKlAK/VlGWLauAVHo.Zomq', '2026-07-13 21:33:44', '2026-07-13 21:33:44'),
(90, '232407026', 'SELVIRA NUR HASANAH', 'P', '9G', '232407026', '$2y$12$VcxxiBv2CZnkgFlQ27TqpeF5Y7Hqys2i4Lb1enc0oyw9IryyjzOya', '2026-07-13 21:33:44', '2026-07-13 21:33:44'),
(92, '232407271', 'YULAKSONO DWI PRAYUGO', 'L', '9G', '232407271', '$2y$12$PK7hsj5mIM37N3PHpAJuy.2xgKJZLXHOC9XEd7mX5g58ys0khAoJq', '2026-07-13 21:33:45', '2026-07-13 21:33:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `admin_username_unique` (`username`),
  ADD UNIQUE KEY `admin_email_unique` (`email`);

--
-- Indexes for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  ADD PRIMARY KEY (`id_bobot`),
  ADD KEY `bobot_kriteria_id_kriteria_foreign` (`id_kriteria`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `guru_nip_unique` (`nip`),
  ADD UNIQUE KEY `guru_email_unique` (`email`),
  ADD UNIQUE KEY `guru_username_unique` (`username`);

--
-- Indexes for table `hasil_rekomendasi`
--
ALTER TABLE `hasil_rekomendasi`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `hasil_rekomendasi_id_siswa_foreign` (`id_siswa`),
  ADD KEY `hasil_rekomendasi_id_jurusan_foreign` (`id_jurusan`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `jurusan_sekolah`
--
ALTER TABLE `jurusan_sekolah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jurusan_sekolah_id_jurusan_foreign` (`id_jurusan`),
  ADD KEY `jurusan_sekolah_id_sekolah_foreign` (`id_sekolah`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `penilaian_id_siswa_foreign` (`id_siswa`);

--
-- Indexes for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  ADD PRIMARY KEY (`id_perbandingan`),
  ADD KEY `perbandingan_kriteria_kriteria_1_foreign` (`kriteria_1`),
  ADD KEY `perbandingan_kriteria_kriteria_2_foreign` (`kriteria_2`);

--
-- Indexes for table `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD UNIQUE KEY `siswa_username_unique` (`username`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  MODIFY `id_bobot` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hasil_rekomendasi`
--
ALTER TABLE `hasil_rekomendasi`
  MODIFY `id_hasil` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1974;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `jurusan_sekolah`
--
ALTER TABLE `jurusan_sekolah`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  MODIFY `id_perbandingan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT for table `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id_sekolah` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  ADD CONSTRAINT `bobot_kriteria_id_kriteria_foreign` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE;

--
-- Constraints for table `hasil_rekomendasi`
--
ALTER TABLE `hasil_rekomendasi`
  ADD CONSTRAINT `hasil_rekomendasi_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`),
  ADD CONSTRAINT `hasil_rekomendasi_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);

--
-- Constraints for table `jurusan_sekolah`
--
ALTER TABLE `jurusan_sekolah`
  ADD CONSTRAINT `jurusan_sekolah_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE,
  ADD CONSTRAINT `jurusan_sekolah_id_sekolah_foreign` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah` (`id_sekolah`) ON DELETE CASCADE;

--
-- Constraints for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD CONSTRAINT `penilaian_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Constraints for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  ADD CONSTRAINT `perbandingan_kriteria_kriteria_1_foreign` FOREIGN KEY (`kriteria_1`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE,
  ADD CONSTRAINT `perbandingan_kriteria_kriteria_2_foreign` FOREIGN KEY (`kriteria_2`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
