--
-- Database: `db_sistempakar_cf`
--

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id_gejala` char(3) NOT NULL,
  `nama_gejala` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id_gejala`, `nama_gejala`) VALUES
('G01', 'Demam'),
('G02', 'Sakit Kepala'),
('G03', 'Batuk Kering'),
('G04', 'Nyeri Tenggorokan'),
('G05', 'Hidung Tersumbat atau Beler'),
('G06', 'Nyeri Otot atau Badan'),
('G07', 'Kelelahan'),
('G08', 'Mual atau Muntah'),
('G09', 'Diare'),
('G10', 'Sesak Napas');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id_penyakit` char(3) NOT NULL,
  `nama_penyakit` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `rekomendasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id_penyakit`, `nama_penyakit`, `deskripsi`, `rekomendasi`) VALUES
('P01', 'Influenza', 'Penyakit menular yang disebabkan oleh virus influenza. Gejala bisa ringan hingga parah.', 'Istirahat yang cukup, minum banyak cairan, dan minum obat pereda nyeri yang dijual bebas. Konsultasikan dengan dokter jika gejala parah.'),
('P02', 'Salesma (Common Cold)', 'Infeksi virus ringan pada hidung dan tenggorokan. Biasanya tidak berbahaya.', 'Istirahat, minum cairan hangat, dan gunakan pelembap udara. Obat batuk atau pilek dapat membantu meredakan gejala.'),
('P03', 'Gastroenteritis (Flu Perut)', 'Peradangan pada lambung dan usus yang disebabkan oleh virus atau bakteri.', 'Minum banyak cairan untuk mencegah dehidrasi. Makan makanan hambar seperti pisang, nasi, dan roti panggang. Hindari produk susu dan makanan berlemak.');

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id_aturan` int(11) NOT NULL AUTO_INCREMENT,
  `id_penyakit` char(3) NOT NULL,
  `id_gejala` char(3) NOT NULL,
  `cf_pakar` float NOT NULL,
  PRIMARY KEY (`id_aturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id_penyakit`, `id_gejala`, `cf_pakar`) VALUES
-- Aturan untuk Influenza (P01)
('P01', 'G01', 0.8), -- Demam
('P01', 'G02', 0.6), -- Sakit Kepala
('P01', 'G03', 0.7), -- Batuk Kering
('P01', 'G06', 0.9), -- Nyeri Otot atau Badan
('P01', 'G07', 0.8), -- Kelelahan
('P01', 'G10', 0.4), -- Sesak Napas (kemungkinan kecil)

-- Aturan untuk Salesma (P02)
('P02', 'G01', 0.4), -- Demam (ringan)
('P02', 'G03', 0.8), -- Batuk
('P02', 'G04', 0.7), -- Nyeri Tenggorokan
('P02', 'G05', 0.9), -- Hidung Tersumbat atau Beler

-- Aturan untuk Gastroenteritis (P03)
('P03', 'G01', 0.5), -- Demam (kadang-kadang)
('P03', 'G06', 0.4), -- Nyeri Otot (kadang-kadang)
('P03', 'G07', 0.6), -- Kelelahan
('P03', 'G08', 0.9), -- Mual atau Muntah
('P03', 'G09', 0.9); -- Diare


--
-- Indexes for dumped tables
--

ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id_gejala`);

ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id_penyakit`);

ALTER TABLE `aturan`
  ADD KEY `id_penyakit` (`id_penyakit`),
  ADD KEY `id_gejala` (`id_gejala`);

--
-- Constraints for dumped tables
--

ALTER TABLE `aturan`
  ADD CONSTRAINT `aturan_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aturan_ibfk_2` FOREIGN KEY (`id_gejala`) REFERENCES `gejala` (`id_gejala`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;
