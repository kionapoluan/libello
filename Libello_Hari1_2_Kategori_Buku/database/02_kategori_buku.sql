-- ======================================================
-- 02 - Kategori & Buku
-- Tabel: kategori, buku
-- Butuh dijalankan SETELAH: 01_auth.sql
-- Tinggal Import file ini di phpMyAdmin (bisa diulang di DB kosong).
-- ======================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `libello` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `libello`;

-- ---------- tabel `kategori` ----------
CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kategori` (`id`, `nama`) VALUES
(1, 'Fiksi'),
(2, 'Sains/Non Fiksi'),
(3, 'Sejarah'),
(4, 'Self Improvment'),
(7, 'Romance'),
(8, 'Thiller'),
(9, 'Horor'),
(10, 'Aksi/Petualangan'),
(11, 'Fantasi'),
(12, 'Komik');

-- --------------------------------------------------------

ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

-- ---------- tabel `buku` ----------
CREATE TABLE `buku` (
  `id` int NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `pengarang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tahun` int DEFAULT NULL,
  `stok` int DEFAULT '1',
  `kategori_id` int DEFAULT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `buku` (`id`, `judul`, `pengarang`, `tahun`, `stok`, `kategori_id`, `cover_image`) VALUES
(8, 'Bumi', 'Tere Liye', 2014, 0, 1, 'cover_1775695098_594.jpg'),
(9, 'Keajaiban Toko Kelontong Namiya', 'Keigo Higashino', 2012, 0, 1, 'cover_1775695107_661.jpg'),
(10, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 2001, 1, 1, 'cover_1775695116_943.jpg'),
(11, 'Supernova', 'Dee Lestari', 2001, 0, 1, 'cover_1775695133_184.jpg'),
(12, 'Tiga Dalam Kayu', 'Ziggy Zezsyazeoviennazabrizkie', 2022, 1, 1, 'cover_1775695154_763.jpg'),
(13, 'The Poppy War', 'R.F. Kuang', 2018, 1, 1, 'cover_1775695161_571.jpg'),
(14, 'Melangkah', 'J.S. Khairen', 2020, 0, 1, 'cover_1775695170_496.jpg'),
(15, 'The Paper Magician', 'Charlie N. Holmberg', 2014, 1, 1, 'cover_1775695179_853.jpg'),
(16, 'The Shark Caller: Sang Pemanggil Hiu', 'Zillah Bethell', 2022, 1, 1, 'cover_1775695187_399.jpg'),
(17, 'Solo Leveling', 'Chugong', 2016, 0, 1, 'cover_1775695196_967.jpg'),
(19, 'UTBK 2026', 'Airlangga', 2026, 0, 2, 'cover_1775694208_487.jpg'),
(20, 'Tes CPNS 2026', 'Kompas Ilmu', 2026, 0, 2, 'cover_1775694176_474.jpg'),
(21, 'B.J.Habibie Si Jenius', 'Situmorang, Jonar T.H., 1971- Muhammad Ali Fakih', 2017, 0, 2, 'cover_1775694163_251.jpg'),
(22, 'Animal Farm', 'George Orwell', 1945, 0, 2, 'cover_1775694152_685.jpg'),
(23, 'Educated', 'Tara Westover', 2018, 1, 2, 'cover_1775694143_100.jpg'),
(24, 'Loving the Wounded Soul', 'Regis Machdy', 2019, 1, 2, 'cover_1775694135_255.jpg'),
(25, 'The Power Of Habit', 'Charles Duhigg', 2012, 1, 2, 'cover_1775694123_792.jpg'),
(26, 'Lucunya Prabowo', 'Ahmad Subagya &  Sunano', 2023, 0, 2, 'cover_1775694110_525.jpg'),
(27, 'Esiklopedia Tubuh Manusia', 'Steve Parker', 2009, 1, 2, 'cover_1775694095_851.jpg'),
(28, 'Bocoran Pertanyaan Alam Kubur', 'M. Syafi\'i Masykur', 2015, 0, 2, 'cover_1775694080_182.jpeg'),
(29, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982, 1, 3, 'cover_1775693994_338.jpg'),
(30, 'Entrok', 'Okky Madasari', 2010, 1, 3, 'cover_1775694004_159.jpg'),
(31, 'Laut Bercerita', 'Leila S. Chudori', 2017, 1, 3, 'cover_1775694009_335.jpg'),
(32, 'Madilog', 'Iljas Hussein', 1942, 1, 3, 'cover_1775694017_530.jpeg'),
(33, 'Max Haveeler', 'Multatuli', 1860, 1, 3, 'cover_1775693961_993.jpeg'),
(34, 'Cantik Itu Luka', 'Eka Kurniawan', 2002, 1, 3, 'cover_1775693938_403.jpg'),
(35, 'Gadis Kretek', 'Ratih Kumala', 2012, 1, 3, 'cover_1775694035_129.jpg'),
(36, 'Pulang', 'Leila S. Chudori', 2012, 1, 3, 'cover_1775694040_844.jpg'),
(37, 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 1, 3, 'cover_1775693927_564.jpg'),
(38, 'Sejarah Dunia Yang Di Sembuyikan', 'Jonathan Black', 2007, 1, 3, 'cover_1775694027_234.jpeg'),
(39, 'I Want to Die but I Want to Eat Tteokpokki', 'Baek Se Hee', 2018, 1, 4, 'cover_1775695084_288.jpeg'),
(40, 'Seni Bersikap Bodo Amat', 'Mark Manson', 2018, 1, 4, 'cover_1775695065_854.jpeg'),
(41, 'Filosofi Teras', 'Henry Manampiring', 2018, 1, 4, 'cover_1775695046_202.jpg'),
(42, 'The Psychology of Money', 'Morgan Housel', 2020, 1, 4, 'cover_1775695033_891.jpg'),
(43, 'The Let Them Theory', 'Mel Robbins', 2024, 1, 4, 'cover_1775695017_588.jpg'),
(44, 'The Alpha Girl\'s Guide', 'Henry Manampiring', 2015, 1, 4, 'cover_1775695010_341.jpg'),
(45, 'The Power', 'Rhonda Byrne', 2010, 1, 4, 'cover_1775695002_706.jpeg'),
(46, 'Bicara Itu Ada Seninya', 'Oh Su Hyang', 2018, 1, 4, 'cover_1775694990_780.jpg'),
(47, 'Maaf Tuhan Aku Hampir Menyerah', 'Alfialghazi', 2020, 1, 4, 'cover_1775694981_406.jpg'),
(48, 'Atomic Habits', 'James Clear', 2019, 1, 4, 'cover_1775694966_382.jpeg'),
(49, 'The Architecture of Love', 'Ika Natassa', 2016, 1, 7, 'cover_1775694950_248.jpg'),
(50, 'Aroma Karsa', 'Dee Lestari', 2018, 1, 7, 'cover_1775694934_531.jpg'),
(51, 'Hujan', 'Tere Liye', 2016, 1, 7, 'cover_1775694922_825.jpg'),
(52, 'Alster Lake', 'Auryn Vientania', 2021, 1, 7, 'cover_1775694927_163.jpg'),
(53, 'Dikta & Hukum', 'Dhian Farah', 2021, 1, 7, 'cover_1775694916_656.jpg'),
(54, 'Hello Cello', 'Nadia Ristivani', 2022, 1, 7, 'cover_1775694909_399.jpg'),
(55, 'Malioboro at Midnigh', 'Skysphire', 2023, 1, 7, 'cover_1775694902_272.jpg'),
(56, 'Dilan: Dia adalah Dilanku Tahun 1990', 'Pidi Baiq', 2016, 1, 7, 'cover_1775694895_929.jpg'),
(57, 'IPA & IPS', 'Putri Azzahra Haryanto', 2017, 1, 7, 'cover_1775694887_441.jpg'),
(58, 'Hello', 'Tere Liye', 2023, 1, 7, 'cover_1775694880_807.jpg'),
(59, 'Teka - Teki Rumah Aneh', 'Uketsu', 2023, 1, 8, 'cover_1775694865_891.jpg'),
(60, 'Confessions', 'Minato Kanae', 2008, 1, 8, 'cover_1775694848_930.jpg'),
(61, 'Pembunuhan di Nihonbashi', 'Keigo Higashino', 2023, 1, 8, 'cover_1775694840_930.jpg'),
(62, 'The Devotion of Suspect X', 'Keigo Higashino', 2005, 1, 8, 'cover_1775694830_113.jpg'),
(63, 'Petaka Keluarga Inugami', 'Seishi Yokomizo', 2024, 1, 8, 'cover_1775694823_123.jpg'),
(64, 'Kasus Pembunuhan Honjin', 'Seishi Yokomizo', 1946, 1, 8, 'cover_1775694816_346.jpg'),
(65, 'The Woman In Cabin 10', 'Ruth Ware', 2016, 1, 8, 'cover_1775694807_117.jpg'),
(66, 'Masquerade Hotel', 'Keigo Higashino', 2024, 1, 8, 'cover_1775694799_791.jpg'),
(67, 'A Good Girl\'s Guide to Murder', 'Holly Jackson', 2019, 1, 8, 'cover_1775694789_604.jpg'),
(68, 'The Tokyo Zodiac Murders', 'Soji Shimada', 1981, 1, 8, 'cover_1775694780_738.jpg'),
(71, 'Danur', 'Risa Saraswati', 2012, 1, 9, 'cover_1775695234_842.jpg'),
(72, 'Kisah Tanah Jawa', 'Mada Zidan (Mbah KJ), Bonaventura D. Genta, dan Hari Hao (Om Hao)', 2018, 1, 9, 'cover_1775695311_641.jpg'),
(73, 'Sewu Dino', 'Simpleman', 2020, 1, 9, 'cover_1775695351_701.jpg'),
(74, 'Perjamuan Arwah', 'Wicak Hidayat', 2023, 1, 9, 'cover_1775695393_494.jpg'),
(75, 'Di Tanah Berhala', 'Tessia', 2024, 1, 9, 'cover_1775695454_910.png'),
(76, 'Setan - Setan Menggugat', 'tim Kisah Tanah Jawa', 2022, 1, 9, 'cover_1775695498_284.jpg'),
(77, 'Wingit', 'Sara Wijayanto', 2020, 1, 9, 'cover_1775695532_756.jpg'),
(78, 'Hilang Dalam Dekapan', 'Fajar Aditya dan tim RJL 5', 2022, 1, 9, 'cover_1775695577_129.jpg'),
(79, 'Tentang Suatu Tempat di Wilayah Kinki', 'Sesuji', 2005, 1, 9, 'cover_1775695649_193.png'),
(80, 'Gong Nya Gandrung', 'Sekar Ayu Asmara', 2020, 1, 9, 'cover_1775695702_996.jpg'),
(81, 'Malam Seribu Jahanam', 'Intan Paramaditha', 2023, 1, 9, 'cover_1775695757_771.jpg'),
(82, 'Jurnal Risa: Teror Liburan Sekolah', 'Risa Saraswati', 2020, 1, 9, 'cover_1775695823_716.jpg'),
(83, 'Bedebah Di Ujung Tanduk', 'Tere Liye', 2021, 1, 10, 'cover_1775695917_881.jpg'),
(84, 'Pulang - Pergi', 'Tere Liye', 2021, 1, 10, 'cover_1775695945_645.jpg'),
(85, 'Pulang', 'Tere Liye', 2015, 1, 10, 'cover_1775695969_694.jpg'),
(86, 'Pergi', 'Tere Liye', 2018, 1, 10, 'cover_1775695983_727.jpg'),
(87, 'Negri Di Ujung Tanduk', 'Tere Liye', 2013, 1, 10, 'cover_1775696018_556.jpg'),
(88, 'Negri Para Bedebah', 'Tere Liye', 2012, 1, 10, 'cover_1775696052_974.jpg'),
(89, 'Sang Eksekutor', 'Tere Liye', 2026, 0, 10, 'cover_1775696093_835.jpeg'),
(90, 'Bandit - Bandit Berkelas', 'Tere Liye', 2024, 1, 10, 'cover_1775696126_931.jpg'),
(91, 'Rahasia Meede: Misteri Harta Karun VOC', 'E.S. Ito', 2007, 1, 10, 'cover_1775696176_977.jpg'),
(92, 'Negri Lima Menara', 'Ahmad Fuadi', 2009, 1, 10, 'cover_1775696208_745.jpg'),
(93, 'The Lord of the Rings', 'J.R.R. Tolkien', 1954, 1, 11, 'cover_1775696339_414.jpg'),
(94, 'The Magic Library', 'Jostein Gaarder dan Klaus Hagerup', 2016, 1, 11, 'cover_1775696381_170.jpg'),
(95, 'A Place Called Perfect', 'Helena Duggan', 2017, 1, 11, 'cover_1775696421_530.jpg'),
(96, 'Caraval', 'Stephanie Garber', 2017, 1, 11, 'cover_1775696458_667.jpg'),
(97, 'If You Could See the Sun', 'Ann Liang', 2022, 1, 11, 'cover_1775696504_487.jpg'),
(98, 'Legendary', 'Stephanie Garber', 2018, 1, 11, 'cover_1775696551_168.jpg'),
(99, 'Dallergut: Toko Penjual Mimpi', 'Lee Miye', 2021, 1, 11, 'cover_1775696616_562.jpg'),
(100, 'The Chronicles of Narnia', 'C.S. Lewis', 1950, 1, 11, 'cover_1775696676_463.jpg'),
(101, 'Peter Pan', 'J.M. Barrie', 1911, 1, 11, 'cover_1775696710_757.jpg'),
(102, 'Wicked', 'Gregory Maguire', 1995, 1, 11, 'cover_1775696742_533.jpg'),
(103, 'One Piece', 'Eiichiro Oda', 1997, 1, 12, 'cover_1775696797_222.jpg'),
(104, 'Attack on Titan', 'Hajime Isayama', 2009, 1, 12, 'cover_1775696831_739.jpg'),
(105, 'Spy x Family', 'Tatsuya Endo', 2019, 1, 12, 'cover_1775696877_371.jpg'),
(106, 'Demon Slayer', 'Koyoharu Gotouge', 2016, 1, 12, 'cover_1775696912_264.jpg'),
(107, 'Doraemon', 'Fujiko F. Fujio', 1974, 1, 12, 'cover_1775696944_827.jpg'),
(108, 'My Hero Academia', 'Kohei Horikoshi', 2014, 0, 12, 'cover_1775696985_852.jpg'),
(109, 'Si Juki', 'Faza Ibnu Ubaidillah', 2011, 1, 12, 'cover_1775697017_479.jpg'),
(110, 'Naruto', 'Masashi Kishimoto', 1999, 1, 12, 'cover_1775697069_476.jpg'),
(111, 'Dragon Ball', 'Akira Toriyama', 1984, 1, 12, 'cover_1775697127_920.jpg'),
(112, 'Jujutsu Kaisen', 'Gege Akutami', 2018, 1, 12, 'cover_1775697170_651.jpg');

-- --------------------------------------------------------

ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_buku_kategori` (`kategori_id`);

ALTER TABLE `buku`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

-- ---------- foreign key ----------
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;
