-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sty 14, 2026 at 11:49 AM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portal_ksiazek`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ksiazki`
--

CREATE TABLE `ksiazki` (
  `id` int(11) NOT NULL,
  `tytul` varchar(200) NOT NULL,
  `autor` varchar(200) NOT NULL,
  `gatunek` varchar(100) NOT NULL,
  `rok` int(11) DEFAULT NULL,
  `id_dodal` int(11) NOT NULL,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ksiazki`
--

INSERT INTO `ksiazki` (`id`, `tytul`, `autor`, `gatunek`, `rok`, `id_dodal`, `data_dodania`) VALUES
(1, 'Wiedźmin', 'Andrzej Sapkowski', 'Fantasy', 2002, 1, '2026-01-13 18:57:09'),
(2, 'Metro 2033', 'Dmitrij Glukhovsky', 'Postapokalipsa', 2005, 2, '2026-01-14 10:29:24'),
(3, 'Dune', 'Frank Herbert', 'Science-Fiction', 1965, 2, '2026-01-14 10:29:24'),
(4, '1984', 'George Orwell', 'Dystopia', 1949, 2, '2026-01-14 10:29:24'),
(5, 'Gra o tron', 'George R.R. Martin', 'Fantasy', 1996, 2, '2026-01-14 10:29:24'),
(6, 'Projekt Riese', 'Robert Małecki', 'Kryminał', 2020, 2, '2026-01-14 10:29:24'),
(7, 'Diuna Mesjasz', 'Frank Herbert', 'Science-Fiction', 1969, 2, '2026-01-14 10:29:24'),
(8, 'Serce ciemności', 'Joseph Conrad', 'Literatura piękna', 1899, 2, '2026-01-14 10:29:24'),
(9, 'Lód', 'Jacek Dukaj', 'Fantastyka naukowa', 2007, 2, '2026-01-14 10:29:24'),
(10, 'American Psycho', 'Bret Easton Ellis', 'Horror psychologiczny', 1991, 2, '2026-01-14 10:29:24'),
(11, 'Droga', 'Cormac McCarthy', 'Postapokalipsa', 2006, 2, '2026-01-14 10:29:24'),
(12, 'Hyperion', 'Dan Simmons', 'Science-Fiction', 1989, 2, '2026-01-14 10:29:24'),
(13, 'Martwy dom', 'Remigiusz Mróz', 'Kryminał', 2019, 2, '2026-01-14 10:29:24'),
(14, 'Perfume', 'Patrick Süskind', 'Historyczny', 1985, 2, '2026-01-14 10:29:24'),
(15, 'Neuromancer', 'William Gibson', 'Cyberpunk', 1984, 2, '2026-01-14 10:29:24'),
(16, 'It', 'Stephen King', 'Horror', 1986, 2, '2026-01-14 10:29:24'),
(17, 'Cień wiatru', 'Carlos Ruiz Zafón', 'Literatura piękna', 2001, 2, '2026-01-14 10:29:24'),
(18, 'Fahrenheit 451', 'Ray Bradbury', 'Dystopia', 1953, 2, '2026-01-14 10:29:24'),
(19, 'Miecz przeznaczenia', 'Andrzej Sapkowski', 'Fantasy', 1992, 2, '2026-01-14 10:29:24'),
(20, 'Krew elfów', 'Andrzej Sapkowski', 'Fantasy', 1994, 2, '2026-01-14 10:29:24'),
(21, 'Pani Jeziora', 'Andrzej Sapkowski', 'Fantasy', 1999, 2, '2026-01-14 10:29:24'),
(22, 'Blinding Light of the Sun', 'Andrzej Pilipiuk', 'Horror', 2021, 2, '2026-01-14 10:29:24'),
(23, 'Solaris', 'Stanisław Lem', 'Science-Fiction', 1961, 2, '2026-01-14 10:29:24'),
(24, 'Bóg Imperium', 'Maja Lidia Kossakowska', 'Fantasy', 2004, 2, '2026-01-14 10:29:24'),
(25, 'Biblia', 'Jezus', 'Chrześcijańskie', 0, 32, '2026-01-14 10:43:15');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `recenzje`
--

CREATE TABLE `recenzje` (
  `id` int(11) NOT NULL,
  `id_ksiazki` int(11) NOT NULL,
  `id_uzytkownika` int(11) NOT NULL,
  `ocena` int(11) NOT NULL,
  `tresc` text NOT NULL,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recenzje`
--

INSERT INTO `recenzje` (`id`, `id_ksiazki`, `id_uzytkownika`, `ocena`, `tresc`, `data_dodania`) VALUES
(1, 1, 2, 5, 'Spoko', '2026-01-13 18:57:24'),
(2, 2, 3, 5, 'Arcydzieło, do dziś mi się śni Arrakis', '2026-01-14 10:29:24'),
(3, 3, 5, 4, 'Bardzo dobre, ale końcówka trochę mnie zawiodła', '2026-01-14 10:29:24'),
(4, 4, 7, 3, 'Za dużo politycznego bełkotu, za mało smoków', '2026-01-14 10:29:24'),
(5, 5, 9, 5, 'Świetny kryminał, czyta się jednym tchem', '2026-01-14 10:29:24'),
(6, 6, 11, 2, 'Nuda totalna, odłożyłem w połowie', '2026-01-14 10:29:24'),
(7, 8, 13, 5, 'Dzieło geniusza. 10/10. Lód to mistrzostwo.', '2026-01-14 10:29:24'),
(8, 10, 15, 4, 'Smutne, piękne i przytłaczające. Polecam.', '2026-01-14 10:29:24'),
(9, 12, 17, 5, 'Najlepszy Mróz ever, serio', '2026-01-14 10:29:24'),
(10, 15, 19, 1, 'Za dużo opisów pajęczyn…', '2026-01-14 10:29:24'),
(11, 17, 21, 5, 'Klasyka, która nie traci na aktualności', '2026-01-14 10:29:24'),
(12, 1, 2, 5, 'Klasyk, bez dyskusji', '2026-01-14 10:29:24'),
(13, 2, 2, 5, 'Metro zawsze daje radę przeczytać po raz kolejny', '2026-01-14 10:29:24'),
(14, 3, 2, 4, 'Bardzo dobre, ale depresyjnie', '2026-01-14 10:29:24'),
(15, 4, 2, 5, 'W końcu zacząłem, mega klimat', '2026-01-14 10:29:24'),
(16, 7, 2, 5, 'Conrad level master', '2026-01-14 10:29:24'),
(17, 8, 2, 5, 'Lód rozwala system, szacun Dukaj', '2026-01-14 10:29:24'),
(18, 9, 2, 3, 'Trochę za dużo przemocy jak na mój gust', '2026-01-14 10:29:24'),
(19, 10, 2, 5, 'Droga łamie serce', '2026-01-14 10:29:24'),
(20, 11, 2, 5, 'Hyperion to kosmiczna perełka', '2026-01-14 10:29:24'),
(21, 13, 2, 5, 'Zapach perfum zostaje w głowie na zawsze', '2026-01-14 10:29:24'),
(22, 14, 2, 5, 'Cyberpunk level 9000', '2026-01-14 10:29:24'),
(23, 16, 2, 5, 'Cień wiatru – najlepsza książka o książkach?', '2026-01-14 10:29:24'),
(24, 18, 2, 5, 'Krótkie opowiadania, ale jakie dobre!', '2026-01-14 10:29:24'),
(25, 19, 2, 5, 'Krew elfów – początek najlepszej sagi', '2026-01-14 10:29:24'),
(26, 20, 2, 5, 'Pani Jeziora to emocjonalny nokaut', '2026-01-14 10:29:24'),
(27, 21, 2, 4, 'Bardzo dobre, choć trochę za długie', '2026-01-14 10:29:24'),
(28, 22, 2, 5, 'Lem jak zwykle genialny', '2026-01-14 10:29:24'),
(29, 23, 2, 4, 'Bardzo ciekawa mitologia, polecam', '2026-01-14 10:29:24'),
(30, 1, 2, 5, 'Drugi raz czytam i dalej 10/10', '2026-01-14 10:29:24'),
(31, 5, 2, 5, 'Projekt Riese wymiata, polecam każdemu', '2026-01-14 10:29:24'),
(32, 25, 32, 10, 'Daje dyszke', '2026-01-14 10:43:32');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `id` int(11) NOT NULL,
  `nazwa` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`id`, `nazwa`) VALUES
(8, '._.Smutas._.'),
(6, 'B00mHeadshot420'),
(9, 'BezMysliBezPrzyszlosci'),
(25, 'BezPanikiToTylkoBug'),
(30, 'Czajnik420'),
(23, 'GimbusSupreme'),
(16, 'HaszyszOpen'),
(32, 'JezusChrystus'),
(28, 'KapitanBanan'),
(19, 'KebabMaster3000'),
(5, 'Kiciaa_Morderczyni'),
(24, 'KiciaXDestruktor'),
(27, 'KotekZAmnezja'),
(10, 'KoxNaMaxa1337'),
(14, 'KrowaNaOrbit'),
(13, 'MemLord2007'),
(29, 'NiszczycielLodów'),
(4, 'P4n_Sm1ec1'),
(2, 'paki82'),
(11, 'PijanyKaktus'),
(21, 'PiratZDietetykiem'),
(20, 'SzalonyKlawiszowiec'),
(17, 'Traktorzysta69'),
(26, 'Trollface420'),
(15, 'TypowyZiomekZOsiedla'),
(1, 'Wodzion'),
(12, 'WonszZKosza'),
(3, 'xX_Krwiopijca69_Xx'),
(31, 'YoloSwag420BlazeIt'),
(18, 'ZabujczyKogut'),
(7, 'Zjadacz_Kotletow'),
(22, 'ZombieBarista');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `ksiazki`
--
ALTER TABLE `ksiazki`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_dodal` (`id_dodal`);

--
-- Indeksy dla tabeli `recenzje`
--
ALTER TABLE `recenzje`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ksiazki` (`id_ksiazki`),
  ADD KEY `id_uzytkownika` (`id_uzytkownika`);

--
-- Indeksy dla tabeli `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nazwa` (`nazwa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ksiazki`
--
ALTER TABLE `ksiazki`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `recenzje`
--
ALTER TABLE `recenzje`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ksiazki`
--
ALTER TABLE `ksiazki`
  ADD CONSTRAINT `ksiazki_ibfk_1` FOREIGN KEY (`id_dodal`) REFERENCES `uzytkownicy` (`id`);

--
-- Constraints for table `recenzje`
--
ALTER TABLE `recenzje`
  ADD CONSTRAINT `recenzje_ibfk_1` FOREIGN KEY (`id_ksiazki`) REFERENCES `ksiazki` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recenzje_ibfk_2` FOREIGN KEY (`id_uzytkownika`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
