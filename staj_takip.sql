-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 19 Ara 2026, 21:29:23
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `staj_takip`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `defter_kayitlari`
--

CREATE TABLE `defter_kayitlari` (
  `id` int(11) NOT NULL,
  `basvuru_id` int(11) NOT NULL,
  `gun_no` int(11) NOT NULL,
  `tarih` date NOT NULL,
  `yapilan_is` text NOT NULL,
  `onay_durumu` enum('Beklemede','Onaylandi','Duzeltme Istendi') DEFAULT 'Beklemede',
  `danisman_notu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `rol` enum('admin','ogrenci') DEFAULT 'ogrenci',
  `ogrenci_no` varchar(20) DEFAULT NULL,
  `olusturma_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `ad_soyad`, `email`, `sifre`, `rol`, `ogrenci_no`, `olusturma_tarihi`) VALUES
(1, 'samet şemin', 'samet34@gmail.com', '$2y$10$WFRBJAFlkAKd0cIaXZDk5.pictBZeHqt44YN1.CXO3YZ9PKlB2j8a', 'admin', '19', '2026-12-19 20:16:07');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `staj_basvurulari`
--

CREATE TABLE `staj_basvurulari` (
  `id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `firma_adi` varchar(150) NOT NULL,
  `departman` varchar(100) DEFAULT NULL,
  `baslangic_tarihi` date NOT NULL,
  `bitis_tarihi` date NOT NULL,
  `durum` enum('Beklemede','Onaylandi','Reddedildi') DEFAULT 'Beklemede',
  `aciklama` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `staj_basvurulari`
--

INSERT INTO `staj_basvurulari` (`id`, `kullanici_id`, `firma_adi`, `departman`, `baslangic_tarihi`, `bitis_tarihi`, `durum`, `aciklama`) VALUES
(1, 1, 'lojisti', '10', '2026-01-01', '2026-02-01', 'Beklemede', NULL);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `defter_kayitlari`
--
ALTER TABLE `defter_kayitlari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `basvuru_id` (`basvuru_id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `staj_basvurulari`
--
ALTER TABLE `staj_basvurulari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kullanici_id` (`kullanici_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `defter_kayitlari`
--
ALTER TABLE `defter_kayitlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `staj_basvurulari`
--
ALTER TABLE `staj_basvurulari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `defter_kayitlari`
--
ALTER TABLE `defter_kayitlari`
  ADD CONSTRAINT `defter_kayitlari_ibfk_1` FOREIGN KEY (`basvuru_id`) REFERENCES `staj_basvurulari` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `staj_basvurulari`
--
ALTER TABLE `staj_basvurulari`
  ADD CONSTRAINT `staj_basvurulari_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
