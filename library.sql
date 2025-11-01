-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: localhost
-- Létrehozás ideje: 2024. Aug 18. 23:41
-- Kiszolgáló verziója: 10.4.28-MariaDB
-- PHP verzió: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `library`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `author` text NOT NULL,
  `title` text NOT NULL,
  `isbn` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `books`
--

INSERT INTO `books` (`id`, `author`, `title`, `isbn`) VALUES
(6, 'Petõfi Sándor', 'János vitéz', '213134/23-4231'),
(7, 'Móricz Zsigmond', 'Légy jó mindhalálig', '1234/23-121'),
(12, 'J.K.K. Rowling', 'Gyűrűk Ura', '1423-12/321'),
(13, 'Sir Anthony Hopkins', 'Kūlönös éjszaka', '1232/23-120'),
(14, 'Roger Andrew', 'Photoshop kezdõknek', '1321/12-211'),
(15, 'Jókai Mór', 'Kõszivű ember fiai', '312/12-111');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `getbooks`
--

CREATE TABLE `getbooks` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `bookid` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `getbooks`
--

INSERT INTO `getbooks` (`id`, `userid`, `bookid`, `date`, `status`) VALUES
(1, 1, 6, '2024-08-13', 'igen'),
(5, 18, 7, '2024-08-14', 'nem'),
(6, 7, 12, '2024-08-15', 'igen'),
(7, 22, 13, '2024-08-15', 'igen'),
(8, 1, 14, '2024-08-16', 'nem');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `relation` text NOT NULL,
  `class` text DEFAULT NULL,
  `email` varchar(44) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `members`
--

INSERT INTO `members` (`id`, `name`, `relation`, `class`, `email`) VALUES
(1, 'teszt elek', 'diák', '7.b', 'elek@gmail.com'),
(7, 'próba peti', 'diák', '7.a', 'peti79@gmail.com'),
(8, 'kala pali', 'tanár', '', 'palika@freemaiil.hu'),
(9, 'teszt ecske', 'tanár', '-', 'teszt@freemail.hu'),
(18, 'laci ba', 'teacher', '', 'laci@laci.hu'),
(20, 'Heg Eszter', 'diák', '6.b', 'hegeszt@valami.hu'),
(22, 'alex', 'diák', '5.c', 'alex@freemail.hu');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `profilepic` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `token`, `date`, `profilepic`) VALUES
(1, 'library', 'dc5e3ec4b29196178a129a7bad6f3cadfe191657981ee836b78075ae6eff6341', '', '2024-08-18', '/library/assets/img/librarian.jpg');

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `getbooks`
--
ALTER TABLE `getbooks`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT a táblához `getbooks`
--
ALTER TABLE `getbooks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT a táblához `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
