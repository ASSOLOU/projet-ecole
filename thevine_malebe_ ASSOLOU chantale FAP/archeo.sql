-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 22 juin 2025 à 21:00
-- Version du serveur : 10.11.13-MariaDB-0ubuntu0.24.04.1
-- Version de PHP : 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `archeo`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `ID` int(3) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `Date_article` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`ID`, `titre`, `img`, `contenu`, `Date_article`) VALUES
(21, 'la tour', 'article1_250622_152338.jpg', 'En amont d’un projet de restauration et de mise en valeur porté par le Syndicat mixte du Grand Site des Îles Sanguinaires et de la pointe de la Parata, une équipe de l’Inrap a réalisé une opération d’archéologie préventive ayant pour objectif de documenter les différents espaces composant la tour dite « di Terra », ainsi que ses abords.', '2025-06-18 03:07:00'),
(22, 'Recherches archéologiques au musée de Louvre à  Paris ', 'article2_250622_152954.jpg', 'L’Inrap réalise, d’avril à juillet 2025, une opération de diagnostic archéologique au Musée du Louvre. Prescrite par la Direction régionale des affaires culturelles (DRAC) d’Île-de-France (service régional de l’archéologie) qui en assure le contrôle scientifique et technique, cette opération porte sur la partie nord de la Cour Carrée, les jardins de l’Infante et de l’Oratoire et les fossés. ', '2025-06-17 18:09:00'),
(23, 'hello', 'article1_250622_153713.jpg', 'Depuis avril 2023, les archéologues de l’Inrap ont été présents au château de Caen pour accompagner ', '2025-06-11 10:00:00'),
(24, 'hello', 'article2_250622_154323.jpg', 'Depuis avril 2023, les archéologues de l’Inrap ont été présents au château de Caen pour accompagner l’important programme de ré-aménagement extérieur entrepris par la Ville de Caen, en amont du Millénaire. ', '2025-06-05 04:06:00');

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `ID` int(4) NOT NULL,
  `mail` varchar(50) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `ID` int(3) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `mail` varchar(50) NOT NULL,
  `sujet` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`ID`, `nom`, `prenom`, `mail`, `sujet`) VALUES
(1, 'THEVINE', 'MALEBE', 'thevine@gmail.com', 'infos'),
(27, 'chantale', 'asso', 'chamtale@gmail.com', 'infos'),
(28, 'MALEBE', 'ROXANE', 'roxana@gmail.com', 'rendezvous');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`ID`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD PRIMARY KEY (`ID`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `ID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `connexion`
--
ALTER TABLE `connexion`
  MODIFY `ID` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `ID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
