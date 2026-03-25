-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 21. Jan 2026 um 22:27
-- Server-Version: 10.4.32-MariaDB
-- PHP-Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `website_db`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `bestellungen`
--

CREATE TABLE `bestellungen` (
  `bestellungsID` int(10) NOT NULL,
  `produktID` int(3) NOT NULL,
 `email` varchar(255) NOT NULL,
 `vorname` varchar(100) NOT NULL,
  `bestellungsdatum` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `news`
--

CREATE TABLE `news` (
  `newsID` int(4) NOT NULL,
  `titel` varchar(100) NOT NULL,
  `text` text NOT NULL,
  `datum` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `news`
--

INSERT INTO `news` (`newsID`, `titel`, `text`, `datum`) VALUES
(1, 'Big News', 'Seifen am 31. Februar -100%!!!', '2026-01-21');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `produkt`
--

CREATE TABLE `produkt` (
  `produktID` int(3) NOT NULL,
  `name` varchar(100) NOT NULL,
  `bild` varchar(255) NOT NULL,
  `beschreibung` text NOT NULL,
  `preis` decimal(10,2) NOT NULL,
  `datum` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `produkt`
--

INSERT INTO `produkt` (`produktID`, `name`, `bild`, `beschreibung`, `preis`, `datum`) VALUES
(8, 'Honig-Seife', 'img_69713ea5648923.10716706.png', 'Unsere Honigseife mit BIO-Walnusshonig.', 11.43, '2026-01-07'),
(9, 'Zitronen-Seife', 'img_69713f1fecbf52.53073421.png', 'Unsere Naturseife mit BIO-Zitronenöl und Zitronenschale.', 6.99, '2026-01-21'),
(11, 'Lavendel-Seife', 'img_697141f92fa4b0.93111466.png', 'Unsere Naturseife mit Lavendelöl.', 7.89, '2026-01-22'),
(13, 'Aleppo-Seife', 'img_697142358e4c81.13608129.png', 'Unsere Aleppo Seife aus purem erstklassigen Olivenöl.', 8.49, '2026-01-14');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user`
--

CREATE TABLE `user` (
  `UID` int(35) NOT NULL,
  `vorname` varchar(25) NOT NULL,
  `nachname` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `user`
--

INSERT INTO `user` (`UID`, `vorname`, `nachname`, `email`, `password`) VALUES
(1, 'Max', 'Mustermann', 'max@example.com', '$2y$10$ZF70YhvQDhQrosUifJZAlOcvfXnpPopgNMPxMxfyE1IBlZKH4HmaO'),
(2, 'Anna', 'Musterfrau', 'anna@example.com', '$2y$10$7hwKwmvNjDcEtW7qJ6v6Xuz6au5DwyXl9/Qu4k/rz3UwijoMe');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`newsID`);

--
-- Indizes für die Tabelle `produkt`
--
ALTER TABLE `produkt`
  ADD PRIMARY KEY (`produktID`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indizes für die Tabelle `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `news`
--
ALTER TABLE `news`
  MODIFY `newsID` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT für Tabelle `produkt`
--
ALTER TABLE `produkt`
  MODIFY `produktID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT für Tabelle `user`
--
ALTER TABLE `user`
  MODIFY `UID` int(35) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
