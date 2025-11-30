-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Lis 30, 2025 at 02:38 PM
-- Wersja serwera: 10.4.28-MariaDB
-- Wersja PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `Uslugi`
--

CREATE TABLE `Uslugi` (
  `id` int(11) NOT NULL,
  `cena` decimal(10,2) DEFAULT NULL,
  `nazwa` varchar(50) DEFAULT NULL,
  `czas` varchar(10) DEFAULT NULL,
  `id_FK` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Uslugi`
--

INSERT INTO `Uslugi` (`id`, `cena`, `nazwa`, `czas`, `id_FK`) VALUES
(41, 500.59, 'Tworzenie stron internetowych', '30 dni', 57),
(42, 500.59, 'Tworzenie stron internetowych', '30 dni', 57);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `Uzytkownik`
--

CREATE TABLE `Uzytkownik` (
  `imie` varchar(20) DEFAULT NULL,
  `nazwisko` varchar(20) DEFAULT NULL,
  `login` varchar(15) DEFAULT NULL,
  `haslo` varchar(16) DEFAULT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Uzytkownik`
--

INSERT INTO `Uzytkownik` (`imie`, `nazwisko`, `login`, `haslo`, `id`) VALUES
('seba', 'gałgan', 'sebek', 'chujek', 55),
('Jakub', 'Borowski', 'jacob', 'boro', 56),
('kaka', 'kaka', 'kaka', 'kaka', 57),
('tak', 'tak', 'tak12345', 'tak12345', 58);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `Uslugi`
--
ALTER TABLE `Uslugi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_FK` (`id_FK`);

--
-- Indeksy dla tabeli `Uzytkownik`
--
ALTER TABLE `Uzytkownik`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Uslugi`
--
ALTER TABLE `Uslugi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `Uzytkownik`
--
ALTER TABLE `Uzytkownik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Uslugi`
--
ALTER TABLE `Uslugi`
  ADD CONSTRAINT `uslugi_ibfk_1` FOREIGN KEY (`id_FK`) REFERENCES `Uzytkownik` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
