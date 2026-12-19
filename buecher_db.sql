-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Erstellungszeit: 14. Dez 2026 um 13:24
-- Server-Version: 10.11.19-MariaDB
-- PHP-Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `buecher_db`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `buecher`
--

CREATE TABLE `buecher` (
  `id` int(11) NOT NULL,
  `titel` varchar(150) NOT NULL,
  `autor` varchar(100) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `seiten` int(11) NOT NULL,
  `erscheinungsjahr` int(11) NOT NULL,
  `einband` varchar(20) NOT NULL,
  `gelesen` int(11) NOT NULL,
  `bewertung` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `buecher`
--

INSERT INTO `buecher` (`id`, `titel`, `autor`, `genre`, `seiten`, `erscheinungsjahr`, `einband`, `gelesen`, `bewertung`) VALUES
(1, 'This could be Love', 'Lilly Lucas', 'Roman', 352, 2024, 'Taschenbuch', 1, 4),
(2, 'Westwell - Heavy & Light', 'Lena Kiefer', 'Roman', 480, 2022, 'Taschenbuch', 1, 5),
(3, 'Sorry. Ich habe es nur für dich getan.', 'Bianca Iosivoni', 'Romantik-Thriller', 400, 2023, 'Taschenbuch', 1, 3),
(4, 'Lonely Heart', 'Mona Kasten', 'Roman', 416, 2022, 'Hardcover', 1, 2),
(5, 'Wie die Ruhe vor dem Sturm', 'Brittainy C. Cherry', 'Roman', 448, 2020, 'Taschenbuch', 1, 5),
(6, 'Birthday Girl', 'Penelope Douglas', 'Roman', 432, 2023, 'Taschenbuch', 1, 5),
(7, 'Wir fliegen, wenn wir fallen', 'Ava Reed', 'Jugendbuch', 304, 2017, 'Taschenbuch', 1, 4),
(8, 'Summer of Hearts & Souls', 'Colleen Hoover', 'Roman', 320, 2022, 'Taschenbuch', 1, 3);
(9, 'Reserve', 'Prinz Harry ', 'Biografie ', 512, 2023, 'Hardcover', 1, 3),
(10, 'To cage a wild bird ', 'Brook Fast ', 'Fantasy', 448, 2025, 'Hardcover', 1, 4),
(11, 'Hunger Games ', 'Suzanne Collins ', 'Fantasy ', 415, 2008, 'Taschenbuch', 1, 5),
(12, 'Maze Runners', 'James Dasher ', 'Fantasy ', 496, 2009, 'Taschenbuch', 1, 4),
(13, 'Divergent', 'Ventonica Roth', 'Fantasy ', 475, 2011, 'Taschenbuch', 1, 4),
(14, 'The Predator ', 'RuNyx', 'Roman', 448, 2018, 'Taschenbuch', 1, 3),
(15, 'Twisted Love', 'Ana Huang', 'Roman', 432, 2022, 'Taschenbuch', 1, 4),
(16, 'Fourth Wing', 'Rebecca Yarros', 'Fantasy', 768, 2023, 'Taschenbuch', 1, 4);
--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `buecher`
--
ALTER TABLE `buecher`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `buecher`
--
ALTER TABLE `buecher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
