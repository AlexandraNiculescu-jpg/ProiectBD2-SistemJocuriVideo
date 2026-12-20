-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1:3306
-- Timp de generare: dec. 20, 2026 la 02:58 PM
-- Versiune server: 8.0.46
-- Versiune PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Bază de date: `evidenta_jocuri`
--

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `dezvoltatori`
--

CREATE TABLE `dezvoltatori` (
  `id_dezvoltator` int NOT NULL,
  `nume` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tara` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `an_infiintare` smallint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `dezvoltatori`
--

INSERT INTO `dezvoltatori` (`id_dezvoltator`, `nume`, `tara`, `an_infiintare`) VALUES
(1, 'CD Projekt Red', 'Polonia', 2002),
(2, 'Mojang Studios', 'Suedia', 2009),
(3, 'Rockstar Games', 'SUA', 1998),
(4, 'Nintendo', 'Japonia', 1889),
(5, 'FromSoftware', 'Japonia', 1986),
(6, 'Electronic Arts', 'SUA', 1982);

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `evaluari`
--

CREATE TABLE `evaluari` (
  `id_evaluare` int NOT NULL,
  `id_joc` int NOT NULL,
  `id_utilizator` int NOT NULL,
  `nota` tinyint NOT NULL,
  `comentariu` text COLLATE utf8mb4_unicode_ci,
  `data_evaluarii` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `genuri`
--

CREATE TABLE `genuri` (
  `id_gen` int NOT NULL,
  `denumire` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descriere` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `genuri`
--

INSERT INTO `genuri` (`id_gen`, `denumire`, `descriere`) VALUES
(1, 'Actiune', 'Jocuri axate pe actiune si reflexe'),
(2, 'Aventura', 'Jocuri bazate pe explorare si poveste'),
(3, 'RPG', 'Jocuri de rol'),
(4, 'Strategie', 'Jocuri bazate pe planificare'),
(5, 'Sport', 'Jocuri sportive'),
(6, 'Simulare', 'Jocuri de simulare');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `jocuri`
--

CREATE TABLE `jocuri` (
  `id_joc` int NOT NULL,
  `titlu` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `an_lansare` smallint DEFAULT NULL,
  `pret` decimal(8,2) NOT NULL DEFAULT '0.00',
  `id_gen` int NOT NULL,
  `id_dezvoltator` int NOT NULL,
  `descriere` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `jocuri`
--

INSERT INTO `jocuri` (`id_joc`, `titlu`, `an_lansare`, `pret`, `id_gen`, `id_dezvoltator`, `descriere`) VALUES
(1, 'The Witcher 3: Wild Hunt', 2015, 39.99, 3, 1, 'Joc RPG intr-o lume fantastica'),
(2, 'Minecraft', 2011, 29.99, 2, 2, 'Joc de constructie si explorare'),
(3, 'Red Dead Redemption 2', 2018, 59.99, 1, 3, 'Joc de actiune intr-un decor western'),
(4, 'Elden Ring', 2022, 59.99, 3, 5, 'Joc RPG cu explorare si aventura'),
(5, 'The Legend of Zelda: Breath of the Wild', 2017, 49.99, 2, 4, 'Joc de aventura si explorare'),
(6, 'EA Sports FC 25', 2024, 79.99, 5, 6, 'Joc video de simulare fotbalistica'),
(7, 'Stardew Valley', 2016, 14.99, 6, 2, 'Joc de simulare a vietii la ferma'),
(8, 'Sekiro: Shadows Die Twice', 2019, 39.99, 1, 5, 'Joc de actiune si aventura');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `jocuri_platforme`
--

CREATE TABLE `jocuri_platforme` (
  `id_joc` int NOT NULL,
  `id_platforma` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `jocuri_platforme`
--

INSERT INTO `jocuri_platforme` (`id_joc`, `id_platforma`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(6, 1),
(7, 1),
(8, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(6, 2),
(7, 2),
(8, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(6, 3),
(7, 3),
(8, 3),
(2, 4),
(5, 4),
(7, 4);

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `platforme`
--

CREATE TABLE `platforme` (
  `id_platforma` int NOT NULL,
  `denumire` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `producator` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `platforme`
--

INSERT INTO `platforme` (`id_platforma`, `denumire`, `producator`) VALUES
(1, 'PC', 'Diverse'),
(2, 'PlayStation 5', 'Sony'),
(3, 'Xbox Series X', 'Microsoft'),
(4, 'Nintendo Switch', 'Nintendo');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `roluri`
--

CREATE TABLE `roluri` (
  `id_rol` int NOT NULL,
  `denumire_rol` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `roluri`
--

INSERT INTO `roluri` (`id_rol`, `denumire_rol`) VALUES
(1, 'administrator'),
(2, 'editor'),
(3, 'utilizator');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `utilizatori`
--

CREATE TABLE `utilizatori` (
  `id_utilizator` int NOT NULL,
  `nume_utilizator` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parola_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_rol` int NOT NULL,
  `data_inregistrarii` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexuri pentru tabele eliminate
--

--
-- Indexuri pentru tabele `dezvoltatori`
--
ALTER TABLE `dezvoltatori`
  ADD PRIMARY KEY (`id_dezvoltator`);

--
-- Indexuri pentru tabele `evaluari`
--
ALTER TABLE `evaluari`
  ADD PRIMARY KEY (`id_evaluare`),
  ADD UNIQUE KEY `uq_evaluare_utilizator_joc` (`id_joc`,`id_utilizator`),
  ADD KEY `fk_evaluari_utilizatori` (`id_utilizator`),
  ADD KEY `idx_evaluari_joc` (`id_joc`),
  ADD KEY `idx_evaluari_data` (`data_evaluarii`);

--
-- Indexuri pentru tabele `genuri`
--
ALTER TABLE `genuri`
  ADD PRIMARY KEY (`id_gen`),
  ADD UNIQUE KEY `denumire` (`denumire`);

--
-- Indexuri pentru tabele `jocuri`
--
ALTER TABLE `jocuri`
  ADD PRIMARY KEY (`id_joc`),
  ADD KEY `idx_jocuri_titlu` (`titlu`),
  ADD KEY `idx_jocuri_an` (`an_lansare`),
  ADD KEY `idx_jocuri_gen` (`id_gen`),
  ADD KEY `idx_jocuri_dezvoltator` (`id_dezvoltator`);

--
-- Indexuri pentru tabele `jocuri_platforme`
--
ALTER TABLE `jocuri_platforme`
  ADD PRIMARY KEY (`id_joc`,`id_platforma`),
  ADD KEY `fk_jp_platforma` (`id_platforma`);

--
-- Indexuri pentru tabele `platforme`
--
ALTER TABLE `platforme`
  ADD PRIMARY KEY (`id_platforma`),
  ADD UNIQUE KEY `denumire` (`denumire`);

--
-- Indexuri pentru tabele `roluri`
--
ALTER TABLE `roluri`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `denumire_rol` (`denumire_rol`);

--
-- Indexuri pentru tabele `utilizatori`
--
ALTER TABLE `utilizatori`
  ADD PRIMARY KEY (`id_utilizator`),
  ADD UNIQUE KEY `nume_utilizator` (`nume_utilizator`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_utilizatori_roluri` (`id_rol`);

--
-- AUTO_INCREMENT pentru tabele eliminate
--

--
-- AUTO_INCREMENT pentru tabele `dezvoltatori`
--
ALTER TABLE `dezvoltatori`
  MODIFY `id_dezvoltator` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pentru tabele `evaluari`
--
ALTER TABLE `evaluari`
  MODIFY `id_evaluare` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pentru tabele `genuri`
--
ALTER TABLE `genuri`
  MODIFY `id_gen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pentru tabele `jocuri`
--
ALTER TABLE `jocuri`
  MODIFY `id_joc` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pentru tabele `platforme`
--
ALTER TABLE `platforme`
  MODIFY `id_platforma` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pentru tabele `roluri`
--
ALTER TABLE `roluri`
  MODIFY `id_rol` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pentru tabele `utilizatori`
--
ALTER TABLE `utilizatori`
  MODIFY `id_utilizator` int NOT NULL AUTO_INCREMENT;

--
-- Constrângeri pentru tabele eliminate
--

--
-- Constrângeri pentru tabele `evaluari`
--
ALTER TABLE `evaluari`
  ADD CONSTRAINT `fk_evaluari_jocuri` FOREIGN KEY (`id_joc`) REFERENCES `jocuri` (`id_joc`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_evaluari_utilizatori` FOREIGN KEY (`id_utilizator`) REFERENCES `utilizatori` (`id_utilizator`) ON DELETE CASCADE;

--
-- Constrângeri pentru tabele `jocuri`
--
ALTER TABLE `jocuri`
  ADD CONSTRAINT `fk_jocuri_dezvoltatori` FOREIGN KEY (`id_dezvoltator`) REFERENCES `dezvoltatori` (`id_dezvoltator`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_jocuri_genuri` FOREIGN KEY (`id_gen`) REFERENCES `genuri` (`id_gen`) ON DELETE RESTRICT;

--
-- Constrângeri pentru tabele `jocuri_platforme`
--
ALTER TABLE `jocuri_platforme`
  ADD CONSTRAINT `fk_jp_joc` FOREIGN KEY (`id_joc`) REFERENCES `jocuri` (`id_joc`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jp_platforma` FOREIGN KEY (`id_platforma`) REFERENCES `platforme` (`id_platforma`) ON DELETE CASCADE;

--
-- Constrângeri pentru tabele `utilizatori`
--
ALTER TABLE `utilizatori`
  ADD CONSTRAINT `fk_utilizatori_roluri` FOREIGN KEY (`id_rol`) REFERENCES `roluri` (`id_rol`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
