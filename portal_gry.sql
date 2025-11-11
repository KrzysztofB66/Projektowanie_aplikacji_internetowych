-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Lis 11, 2025 at 09:43 AM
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
-- Database: `portal_gry`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `game_id`, `quantity`, `created_at`) VALUES
(4, 3, 1, 1, '2025-11-10 13:16:04');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(2, 'Akcja'),
(11, 'Horror'),
(9, 'Logiczne'),
(3, 'Przygodowe'),
(4, 'RPG'),
(8, 'Sportowe'),
(5, 'Strategiczne'),
(10, 'Strzelanki'),
(6, 'Symulacyjne'),
(7, 'Wyścigowe');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `rating` int(11) DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `game_id`, `user_id`, `content`, `rating`, `status`, `created_at`) VALUES
(3, 1, 1, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-07 10:45:04'),
(4, 1, 2, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 07:52:26'),
(5, 2, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-09 08:04:39'),
(6, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 10:42:17'),
(7, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:06:41'),
(8, 2, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:12:06'),
(9, 2, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:12:14'),
(10, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-09 11:13:14'),
(11, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:13:17'),
(12, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:13:20'),
(13, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'rejected', '2025-11-09 11:13:24'),
(15, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-10 13:16:16'),
(16, 1, 1, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-10 15:55:17'),
(18, 1, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-10 16:21:42'),
(19, 2, 3, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 0, 'approved', '2025-11-10 16:23:33'),
(20, 3, 3, 'Fajna gra', 0, 'pending', '2025-11-11 08:39:03'),
(21, 1, 3, 'fajna gra', 0, 'pending', '2025-11-11 08:39:30');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `actor_id` int(11) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `object_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `user_id`, `actor_id`, `type`, `object_id`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 3, 'comment_rejected', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 07:45:40'),
(2, 1, 3, 'comment_approved', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony.', 1, '2025-11-09 07:45:42'),
(3, 1, 3, 'comment_rejected', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 07:45:44'),
(4, 1, 3, 'comment_approved', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony.', 1, '2025-11-09 07:45:45'),
(5, 1, 3, 'comment_rejected', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 07:48:40'),
(6, 1, 3, 'comment_approved', 3, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony.', 1, '2025-11-09 07:51:35'),
(7, 2, 3, 'comment_rejected', 4, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 07:52:48'),
(8, 2, 3, 'comment_approved', 4, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony przez moderatora.', 1, '2025-11-09 08:01:43'),
(9, 2, 3, 'moderator_reply', 4, '######', 1, '2025-11-09 08:01:43'),
(10, 2, 3, 'comment_rejected', 4, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 08:01:57'),
(11, 2, 3, 'moderator_reply', 4, '#####', 1, '2025-11-09 08:01:57'),
(12, 3, 3, 'comment_approved', 5, 'Twój komentarz do gry \'The Witcher 3: Wild Hunt\' został zatwierdzony przez moderatora.', 1, '2025-11-09 08:05:02'),
(13, 3, 3, 'moderator_reply', 5, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 1, '2025-11-09 08:05:02'),
(14, 3, 3, 'comment_rejected', 5, 'Twój komentarz do gry \'The Witcher 3: Wild Hunt\' został odrzucony przez moderatora.', 1, '2025-11-09 08:07:06'),
(15, 3, 3, 'moderator_reply', 5, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 1, '2025-11-09 08:07:06'),
(16, 3, 3, 'comment_approved', 5, 'Twój komentarz do gry \'The Witcher 3: Wild Hunt\' został zatwierdzony przez moderatora.', 1, '2025-11-09 08:10:49'),
(17, 3, 3, 'moderator_reply', 5, '######', 1, '2025-11-09 08:10:49'),
(18, 3, 3, 'comment_approved', 6, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony przez moderatora.', 1, '2025-11-09 10:48:39'),
(19, 3, 3, 'comment_rejected', 6, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 10:52:44'),
(20, 3, 3, 'comment_rejected', 6, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 10:54:52'),
(21, 3, 3, 'comment_rejected', 6, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 10:55:02'),
(22, 3, 3, 'comment_rejected', 7, 'Twój komentarz do gry \'Cyberpunk 2077\' został odrzucony przez moderatora.', 1, '2025-11-09 11:06:53'),
(23, 3, 3, 'comment_rejected', 9, 'Twój komentarz do gry \'The Witcher 3: Wild Hunt\' został odrzucony przez moderatora.', 1, '2025-11-09 11:12:49'),
(24, 3, 3, 'moderator_reply', 9, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean in placerat magna. Nulla leo mauris, posuere nec pharetra sed, ultrices vel nunc. Integer eget hendrerit orci. Quisque laoreet ac ipsum et iaculis. Nam vestibulum massa dolor, sit amet egestas nunc fermentum ac. Quisque ut mollis dolor. Sed lorem diam, pulvinar in faucibus at, auctor et nunc.', 1, '2025-11-09 11:12:49'),
(25, 3, 3, 'comment_approved', 15, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony przez moderatora.', 0, '2025-11-10 13:16:29'),
(26, 3, 3, 'moderator_reply', 15, 'spoko', 0, '2025-11-10 13:16:29'),
(27, 3, 3, 'comment_approved', 17, 'Twój komentarz do gry \'Monster hunter\' został zatwierdzony przez moderatora.', 0, '2025-11-10 15:58:32'),
(28, 1, 3, 'comment_approved', 16, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony przez moderatora.', 0, '2025-11-10 16:21:11'),
(29, 3, 3, 'comment_approved', 18, 'Twój komentarz do gry \'Cyberpunk 2077\' został zatwierdzony przez moderatora.', 0, '2025-11-10 16:22:29'),
(30, 3, 3, 'moderator_reply', 18, '##############', 0, '2025-11-10 16:22:29'),
(31, 3, 3, 'comment_approved', 19, 'Twój komentarz do gry \'The Witcher 3: Wild Hunt\' został zatwierdzony przez moderatora.', 0, '2025-11-10 16:36:07');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `game_id`, `created_at`) VALUES
(1, 3, 2, '2025-11-09 11:12:01');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image_path`, `created_at`) VALUES
(4, 'Wiedźmin 3: Dziki Gon', 'Fabularna gra akcji wyprodukowana i wydana przez CD Projekt Red 19 maja 2015 na platformy Microsoft Windows, PlayStation 4 i Xbox One.', 'uploads/gallery/img_690ed6c2d4a8a0.36014028.jpg', '2025-11-08 05:36:02'),
(5, 'Civilization vi', 'Gra komputerowa z serii Civilization, której premiera miała miejsce 21 października 2016 r. Podobnie jak w poprzednich częściach serii, celem gracza jest rozwój cywilizacji i osiągnięcie zwycięstwa na jednej z kilku dróg.', 'uploads/gallery/img_690ed813b691c5.72570855.jpg', '2025-11-08 05:41:39'),
(6, 'Cyberpunk 2077', 'Komputerowa fabularna gra akcji wyprodukowana przez studio CD Projekt Red i wydana na platformach Microsoft Windows, PlayStation 4, PlayStation 5, Xbox One, Xbox Series oraz Google Stadia.', 'uploads/gallery/img_690edc788ed052.37621810.jpg', '2025-11-08 06:00:24'),
(7, 'The Settlers IV', 'komputerowa gra strategiczna czasu rzeczywistego wydana przez firmę Blue Byte w 2001 r. W grze występuje kampania treningowa, kampanie \"Trzy rasy\" oraz \"Mroczne Plemię\". W trzech rasach dowodzi się siłami Wikingów, Majów i Rzymian. Gra jest czwartą częścią popularnej serii \"The Settlers\".', 'uploads/gallery/img_690edcd73dcfc0.35191093.jpg', '2025-11-08 06:01:59'),
(8, 'The Legend of Zelda: Breath of the Wild', 'Przygodowa gra akcji wyprodukowana przez Nintendo i wydana 3 marca 2017 roku na konsole Nintendo Switch oraz Wii U. Jest to dziewiętnasta gra z serii The Legend of Zelda.', 'uploads/gallery/img_6912f23da34f82.73129445.jpg', '2025-11-11 08:22:21'),
(9, 'Monster Hunter World', 'To gra akcji typu RPG z 2018 roku opracowana i opublikowana przez firmę Capcom. Piąta główna część serii Monster Hunter, została wydana na całym świecie na PlayStation 4 i Xbox One w styczniu 2018 r., a wersja dla systemu Windows ukazała się w sierpniu 2018 r.', 'uploads/gallery/img_6912f2778653a3.75932242.jpg', '2025-11-11 08:23:19'),
(10, 'Worms armageddon', 'Komputerowa strategiczna gra turowa, wyprodukowana przez brytyjskie studio Team17 i wydana w 1999 roku przez MicroProse. Worms Armageddon jest trzecią częścią serii Worms.', 'uploads/gallery/img_6912f2b44da5b0.99546230.jpg', '2025-11-11 08:24:20');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `developer` varchar(100) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `title`, `description`, `genre`, `developer`, `release_date`, `image`, `price`, `created_at`, `category_id`) VALUES
(1, 'Cyberpunk 2077', 'Osadzona w otwartym świecie w klimacie science fiction gra RPG oparta na papierowym systemie fabularnym Cyberpunk. Cyberpunk 2077 został opracowany przez studio CD Projekt RED, które wsławiło się kultową serią o Wiedźminie.', 'RPG', 'CD Projekt Red', '2020-12-10', 'uploads/cyberpunk.jpg', 200.00, '2025-11-06 16:28:58', 2),
(2, 'The Witcher 3: Wild Hunt', 'Gra action RPG, stanowiąca trzecią część przygód Geralta z Rivii. Podobnie jak we wcześniejszych odsłonach cyklu, Wiedźmin 3: Dziki Gon bazuje na motywach twórczości literackiej Andrzeja Sapkowskiego, jednak nie jest bezpośrednią adaptacją żadnej z jego książek. Fabuła gry koncentruje się na kilku wątkach dotyczących m.in. utraconej miłości Geralta, inwazji Nilfgaardu na Królestwa Północy oraz tytułowych, mitycznych łowów.', 'RPG', 'CD Projekt Red', '2015-05-19', 'uploads/witcher3.jpg', 100.00, '2025-11-06 16:28:58', 2),
(3, 'Worms Armageddon', 'Worms Armageddon – komputerowa strategiczna gra turowa, wyprodukowana przez brytyjskie studio Team17 i wydana w 1999 roku przez MicroProse. Worms Armageddon jest trzecią częścią serii Worms. Początkowo ukazała się w wersji na system operacyjny Microsoft Windows, natomiast później stworzono jej edycje na platformy PlayStation, Dreamcast, Nintendo 64 oraz Game Boy Color.\r\n\r\nW Worms Armageddon gracz kieruje drużyną składającą się z najwyżej ośmiu dżdżownic, których zadaniem jest pokonanie drużyny przeciwnika. By osiągnąć ten cel, gracze mają do dyspozycji szeroki asortyment broni. Rozgrywka ma miejsce na dwuwymiarowej planszy podatnej na zniszczenia i toczy się w określonych czasem turach. Grę cechuje specyficzny humor oraz kreskówkowa oprawa graficzna.\r\n\r\nWorms Armageddon została pozytywnie przyjęta przez krytyków, którzy chwalili dopracowaną rozgrywkę oraz stylizowaną oprawę graficzną. Krytyka natomiast dotyczyła niewielkich zmian wprowadzonych w stosunku do poprzednich części serii. Główny projektant Worms Armageddon, Andy Davidson, uznawał ją za skończone dzieło, po którego produkcji opuścił Team17. W 2009 roku ukazała się nawiązująca do gry tematyką produkcja Worms 2: Armageddon, z poprawioną oprawą audiowizualną.', 'zręcznościowa, turowa', 'Team 17', '1999-01-01', 'uploads/wormsarma.jpg', 50.00, '2025-11-09 13:48:49', 5);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `moderator_categories`
--

CREATE TABLE `moderator_categories` (
  `id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moderator_categories`
--

INSERT INTO `moderator_categories` (`id`, `moderator_id`, `category_id`, `created_at`) VALUES
(3, 3, 2, '2025-11-11 08:35:54'),
(4, 3, 11, '2025-11-11 08:35:54');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `status` enum('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `shipping_address`, `status`, `created_at`) VALUES
(1, 1, 300.00, 'krotka 23123, 00-000 warszawa, tel: 444444666', 'processing', '2025-11-10 12:58:52'),
(2, 1, 300.00, 'krotka 23123, 00-000 warszawa, tel: 444444666', 'shipped', '2025-11-10 13:04:48');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `game_id`, `quantity`, `price`) VALUES
(1, 1, 3, 6, 50.00),
(2, 2, 2, 3, 100.00);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `gallery_id` int(11) DEFAULT NULL,
  `position` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `gallery_id`, `position`) VALUES
(16, 4, 2),
(17, 5, 1),
(18, 6, 3),
(20, 7, 4),
(21, 8, 5),
(22, 9, 6),
(23, 10, 7);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `house_number` varchar(10) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','moderator','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `color_preset` varchar(50) DEFAULT 'default'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `street`, `house_number`, `city`, `postal_code`, `phone`, `password_hash`, `role`, `created_at`, `color_preset`) VALUES
(1, 'admin', 'admin@example.com', 'krotka', '23123', 'warszawa', '00-000', '444444666', '$2y$10$GBMNXB0HZWE6vvOOvdir/.VlSvSOs0S0mn/c4g5SmNIHQYIgvpb/y', 'admin', '2025-11-06 16:28:58', 'red'),
(2, 'JanKowalski', 'jankowalski@mail.com', 'długa', '1', 'białystok', '00-000', '000000000', '$2y$10$GBMNXB0HZWE6vvOOvdir/.VlSvSOs0S0mn/c4g5SmNIHQYIgvpb/y', 'user', '2025-11-06 16:29:50', 'red'),
(3, 'moderator', NULL, 'dluga', '1', 'białystok', '00-000', '000000000', '$2y$10$9N.HYi8.2Yr6RUEGo7YPfOZXXuIX8zd7xQ9En8oO8nEAvERJ9i.Ga', 'moderator', '2025-11-06 16:34:34', 'green');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indeksy dla tabeli `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indeksy dla tabeli `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_comments_game_status` (`game_id`,`status`);

--
-- Indeksy dla tabeli `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_events_user_read` (`user_id`,`is_read`);

--
-- Indeksy dla tabeli `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indeksy dla tabeli `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeksy dla tabeli `moderator_categories`
--
ALTER TABLE `moderator_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `moderator_id` (`moderator_id`,`category_id`);

--
-- Indeksy dla tabeli `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indeksy dla tabeli `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_id` (`gallery_id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `moderator_categories`
--
ALTER TABLE `moderator_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `moderator_categories`
--
ALTER TABLE `moderator_categories`
  ADD CONSTRAINT `moderator_categories_ibfk_1` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `slider`
--
ALTER TABLE `slider`
  ADD CONSTRAINT `slider_ibfk_1` FOREIGN KEY (`gallery_id`) REFERENCES `gallery` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
