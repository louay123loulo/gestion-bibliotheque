-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 22 mars 2026 à 10:30
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12
-- Auteur : Louay

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projetweb`
--

-- --------------------------------------------------------

--
-- Table `category` : contient les genres/types de livres
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `descreption` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Données de la table `category`
--

INSERT INTO `category` (`id`, `title`, `descreption`) VALUES
(1, 'Roman', 'Romans et littérature classique'),
(2, 'Science-Fiction', 'Livres de science-fiction et fantasy'),
(3, 'Informatique', 'Manuels et guides de programmation'),
(4, 'Histoire', 'Livres sur l histoire et les civilisations');

-- --------------------------------------------------------

--
-- Table `book` : contient les informations des livres
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `publication_date` date DEFAULT NULL,
  `language` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `number_of_copies` int(11) NOT NULL DEFAULT 1,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Données de la table `book`
--

INSERT INTO `book` (`id`, `title`, `author`, `publication_date`, `language`, `status`, `number_of_copies`, `category_id`) VALUES
(1, 'Le Petit Prince', 'Antoine de Saint-Exupéry', '1943-04-06', 'Français', 1, 3, 1),
(2, 'Dune', 'Frank Herbert', '1965-08-01', 'English', 1, 2, 2),
(3, 'Clean Code', 'Robert C. Martin', '2008-08-01', 'English', 1, 1, 3),
(4, 'Les Misérables', 'Victor Hugo', '1862-01-01', 'Français', 0, 1, 1),
(5, 'Introduction à l algorithmique', 'Thomas Cormen', '2009-07-31', 'Français', 1, 2, 3);

--
-- Index pour les tables
--

ALTER TABLE `book`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_book_category` (`category_id`);

ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT
--

ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes de clé étrangère
--

ALTER TABLE `book`
  ADD CONSTRAINT `fk_book_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
