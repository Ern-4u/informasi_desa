-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 31, 2026 at 05:37 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sid_desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_berita`
--

CREATE TABLE `tbl_berita` (
  `id_berita` int NOT NULL,
  `judul_berita` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `tgl_postingan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_berita`
--

INSERT INTO `tbl_berita` (`id_berita`, `judul_berita`, `deskripsi`, `foto`, `created_at`, `updated_at`, `deleted_at`, `tgl_postingan`) VALUES
(1, 'Pembagian BLT', '                                                <span style=\"color: rgb(0, 0, 0); font-family: \" open=\"\" sans\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" text-align:=\"\" justify;\"=\"\">ontrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32. haloo</span>', '1769701395_6e81330c84069b98cfc7.png', NULL, '2026-01-29 22:58:56', NULL, '2026-01-29'),
(2, 'Pemapara RAT Dana desa', '<span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.</span>                                                            ', '1769702207_102a65bc681fd5cb0c11.png', NULL, NULL, NULL, '2026-01-28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_desa`
--

CREATE TABLE `tbl_desa` (
  `id` int NOT NULL,
  `nama_desa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `logo_desa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `foto_desa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `operasional` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twiter` varchar(255) DEFAULT NULL,
  `foto_kades` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nama_kades` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `sambutan` text,
  `sejarah` text,
  `visi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `misi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `organisasi` varchar(255) DEFAULT NULL,
  `header` varchar(255) NOT NULL,
  `jml_rt` int DEFAULT NULL,
  `jml_desa` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_desa`
--

INSERT INTO `tbl_desa` (`id`, `nama_desa`, `logo_desa`, `foto_desa`, `alamat`, `no_telp`, `email`, `operasional`, `youtube`, `facebook`, `linkedin`, `instagram`, `twiter`, `foto_kades`, `nama_kades`, `sambutan`, `sejarah`, `visi`, `misi`, `organisasi`, `header`, `jml_rt`, `jml_desa`) VALUES
(1, 'Langkap', '1769876107_a3c70e2386109f86b9e2.png', 'balaidesa.jpg', 'P2WF+WQV, Jl. Cilibur - Bumiayu, RT.02/RW.07, Karangpoh, Langkap, Kec. Bumiayu, Kabupaten Brebes, Jawa Tengah 52273', '0975547899976', 'peradaban@gmail.com', 'Senin-Jum\'at (08:00 - 16:00)', 'www.youtube.com/@peradabanuniversity', 'https://www.facebook.com/p/Universitas-Peradaban-100054496507599/', 'https://www.instagram.com/peradaban_university/', 'https://www.instagram.com/peradaban_university/', 'https://www.facebook.com/p/Universitas-Peradaban-100054496507599/', '1768033106_31c4961f08cd2929b8d8.jpg', 'Mustolih', 'Selamat datang di laman resmi Desa Langkap\r\nDi era transformasi digital yang semakin melaju pesat pada tahun 2026 ini, dunia pendidikan tinggi menghadapi tantangan sekaligus peluang yang luar biasa. Universitas Peradaban Bumiayu hadir bukan sekadar sebagai institusi pendidikan, melainkan sebagai ekosistem inovasi yang mempertemukan kecerdasan intelektual dengan karakter yang luhur.\r\nKami berkomitmen untuk menyelenggarakan pendidikan yang adaptif dan relevan dengan kebutuhan industri masa depan. Melalui kurikulum berbasis teknologi, kolaborasi global, dan penguatan riset, kami membekali mahasiswa dengan kompetensi yang melampaui batas ruang kelas.\r\nVisi kami jelas: Menjadi pusat unggulan yang mencetak pemimpin masa depan, inovator, dan agen perubahan yang siap berkontribusi nyata bagi bangsa dan dunia. Kami percaya bahwa setiap individu di Universitas Peradaban Bumiayu memiliki potensi unik untuk menciptakan dampak positif bagi masyarakat.', '                      <p>                      <b>Universitas Peradaban (UP) </b>di Brebes lahir pada 18 Oktober 2014 dari penggabungan STKIP Islam dan STIE Islam Bumiayu, didirikan oleh Yayasan Wakaf Ta\'allumul Huda Bumiayu, dan diresmikan oleh perwakilan Kemendikbud dengan rektor pertama Prof. Dr. H. Yahya A. Muhaimin, mengemban misi mencetak insan cerdas berakhlak mulia melalui pengembangan program studi beragam, termasuk Sains dan Teknologi, dengan harapan menjadi kampus unggul di Jawa Tengah.</p><p> \r\nLatar Belakang Pendirian:</p><p><span style=\"font-size: 1rem;\">Berada di bawah naungan Yayasan Wakaf Ta\'allumul Huda Bumiayu.</span></p><p>\r\nMerupakan pengembangan dari dua institusi pendidikan tinggi sebelumnya: Sekolah Tinggi Keguruan dan Ilmu Pendidikan (STKIP) Islam Bumiayu dan Sekolah Tinggi Ilmu Ekonomi (STIE) Islam Bumiayu. </p><p>\r\nPeresmian:\r\n</p><p>Diresmikan pada tanggal 18 Oktober 2014.\r\n</p><p>Peresmian dihadiri oleh Direktur Kelembagaan Perguruan Tinggi (mewakili Mendiknas), Bupati Brebes, dan Rektor pertama UP, Prof. Dr. H. Yahya A. Muhaimin.</p><p> \r\nPerkembangan &amp; Program Studi:\r\n</p><p>Selain Fakultas Ekonomika dan Bisnis (FEB) yang sudah ada, UP berkembang dengan Fakultas Sains dan Teknologi (FST) yang memiliki program studi seperti Farmasi, Informatika, Sistem Informasi, Agribisnis, dan Teknik Elektro.\r\n</p><p>Fokus pada pengembangan sumber daya manusia unggul dengan nilai intelektual tinggi dan akhlak mulia, serta menyediakan pendidikan terjangkau.                                         </p>                    ', '                      <p style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_m\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Menjadi Universitas terkemuka dalam mengembangkan peradaban bangsa dengan menciptakan insan yang cerdas dan berakhlak mulia pada tahun 2030.</span><span jsuid=\"IVCV2e_n\" class=\"uJ19be notranslate\" jsaction=\"rcuQ6b:&amp;IVCV2e_n|npT2md\" jscontroller=\"udAs2b\" data-wiz-uids=\"IVCV2e_o,IVCV2e_p\" data-processed=\"true\"><span class=\"vKEkVd\" data-animation-atomic=\"\" data-wiz-attrbind=\"class=IVCV2e_n/TKHnVd\" data-processed=\"true\" style=\"text-wrap-mode: nowrap; position: relative;\">&nbsp;</span></span></p>', '<ul class=\"KsbFXc U6u95\" jscontroller=\"mPWODf\" jsuid=\"IVCV2e_w\" data-processed=\"true\" style=\"margin: 10px 0px 20px; padding: 0px; font-family: &quot;Google Sans&quot;, Arial, sans-serif; line-height: 24px; padding-inline-start: 16px; color: rgb(10, 10, 10);\"><li jscontroller=\"vsuOFb\" jsuid=\"IVCV2e_x\" data-hveid=\"CAUQAA\" data-processed=\"true\" style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_y\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Mewujudkan pendidikan tinggi berkualitas yang menghasilkan lulusan cerdas, berakhlak mulia, dan profesional.</span></li><li jscontroller=\"vsuOFb\" jsuid=\"IVCV2e_z\" data-hveid=\"CAUQAQ\" data-processed=\"true\" style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_10\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Mengembangkan ilmu pengetahuan dan teknologi yang inovatif dan relevan dengan kebutuhan bangsa dan peradaban dunia.</span></li><li jscontroller=\"vsuOFb\" jsuid=\"IVCV2e_11\" data-hveid=\"CAUQAg\" data-processed=\"true\" style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_12\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Melaksanakan penelitian dan pengabdian kepada masyarakat yang berorientasi pada pembangunan berkelanjutan dan kearifan lokal.</span></li><li jscontroller=\"vsuOFb\" jsuid=\"IVCV2e_13\" data-hveid=\"CAUQAw\" data-processed=\"true\" style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_14\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Membangun budaya akademik yang inklusif, toleran, dan menjunjung tinggi nilai-nilai kebangsaan serta keislaman.</span></li><li jscontroller=\"vsuOFb\" jsuid=\"IVCV2e_15\" data-hveid=\"CAUQBA\" data-processed=\"true\" style=\"margin: 0px 0px 12px; padding: 0px; list-style: disc; padding-inline-start: 4px;\"><span class=\"T286Pc\" data-sfc-cp=\"\" jscontroller=\"fly6D\" jsuid=\"IVCV2e_16\" data-processed=\"true\" style=\"overflow-wrap: break-word;\">Membina kerjasama strategis dengan berbagai institusi nasional dan internasional untuk memperkuat pengembangan universitas.</span><span jsuid=\"IVCV2e_17\" class=\"uJ19be notranslate\" jsaction=\"rcuQ6b:&amp;IVCV2e_17|npT2md\" jscontroller=\"udAs2b\" data-wiz-uids=\"IVCV2e_18,IVCV2e_19\" data-processed=\"true\"><span class=\"vKEkVd\" data-animation-atomic=\"\" data-wiz-attrbind=\"class=IVCV2e_17/TKHnVd\" data-processed=\"true\" style=\"text-wrap-mode: nowrap; position: relative;\">&nbsp;</span></span></li></ul>                      ', '1768065393_909f49ad5d22b29446f3.png', 'SID Langkap', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lembaga`
--

CREATE TABLE `tbl_lembaga` (
  `id_lembaga` int NOT NULL,
  `nama_lembaga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `deskripsi_lembaga` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `nama_ketua` varchar(255) DEFAULT NULL,
  `periode_ketua` varchar(255) DEFAULT NULL,
  `foto_lembaga` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_lembaga`
--

INSERT INTO `tbl_lembaga` (`id_lembaga`, `nama_lembaga`, `deskripsi_lembaga`, `nama_ketua`, `periode_ketua`, `foto_lembaga`) VALUES
(5, 'BABINSA', '                                                                                                                        <strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: \"Open Sans\", Arial, sans-serif; font-size: 14px; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: \"Open Sans\", Arial, sans-serif; font-size: 14px; text-align: justify;\"> is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span>                                                                                                                                                                            ', 'Khaerun', '2024 - 2026', '1769612873_c6555759c79b4b58bd79.png'),
(6, 'LINMAS', '                        <strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: \"Open Sans\", Arial, sans-serif; font-size: 14px; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: \"Open Sans\", Arial, sans-serif; font-size: 14px; text-align: justify;\"> is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span>                                                                            ', 'Khuneni', '2024 - 2026', '1769612902_d5b3cbc72653ba97ad7b.png'),
(7, 'Kanrang Taruna', '<strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span>                                                    ', 'Khadillah', '2024 - 2026', '1769612968_121c2684ee01c737f66d.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int NOT NULL,
  `nama_user` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `level` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_user`, `username`, `password`, `level`) VALUES
(1, 'Admin', 'Admin', '8cb2237d0679ca88db6464eac60da96345513964', 1),
(2, 'User', 'User', '8cb2237d0679ca88db6464eac60da96345513964', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `tbl_desa`
--
ALTER TABLE `tbl_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_lembaga`
--
ALTER TABLE `tbl_lembaga`
  ADD PRIMARY KEY (`id_lembaga`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  MODIFY `id_berita` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_desa`
--
ALTER TABLE `tbl_desa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_lembaga`
--
ALTER TABLE `tbl_lembaga`
  MODIFY `id_lembaga` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
