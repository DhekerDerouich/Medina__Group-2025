-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 29, 2025 at 05:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data_gis`
--

-- --------------------------------------------------------

--
-- Table structure for table `evaluation`
--

CREATE TABLE `evaluation` (
  `id` int(11) NOT NULL,
  `stagiaire_id` int(11) NOT NULL,
  `stage_id` int(11) NOT NULL,
  `motivation` varchar(255) NOT NULL,
  `autonomie` varchar(255) NOT NULL,
  `competence` varchar(255) NOT NULL,
  `equipe` varchar(255) NOT NULL,
  `ponctualite` varchar(255) NOT NULL,
  `capacite` varchar(255) NOT NULL,
  `qualite` varchar(255) NOT NULL,
  `remarque` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluation`
--

INSERT INTO `evaluation` (`id`, `stagiaire_id`, `stage_id`, `motivation`, `autonomie`, `competence`, `equipe`, `ponctualite`, `capacite`, `qualite`, `remarque`) VALUES
(6, 8, 7, '3', '3', '3', '3', '3', '3', '3', 'zfzfz'),
(7, 13, 10, '3', '3', '3', '3', '5', '3', '3', 'edzzefzfz'),
(8, 13, 10, '3', '3', '3', '4', '4', '3', '3', 'stagiaree'),
(9, 13, 10, '3', '3', '3', '4', '4', '3', '3', 'stagiaree'),
(10, 8, 7, '3', '4', '3', '3', '5', '3', '3', 'bon stagiaire'),
(11, 4, 3, '3', '3', '3', '3', '4', '3', '3', 'teetet'),
(12, 4, 3, '3', '3', '3', '3', '4', '3', '3', 'teetet');

-- --------------------------------------------------------

--
-- Table structure for table `livrables`
--

CREATE TABLE `livrables` (
  `id` int(11) NOT NULL,
  `stagiaire_id` int(11) DEFAULT NULL,
  `stage_id` int(11) DEFAULT NULL,
  `date_ajout` date NOT NULL,
  `titre` varchar(255) NOT NULL,
  `type_fichier` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `livrables`
--

INSERT INTO `livrables` (`id`, `stagiaire_id`, `stage_id`, `date_ajout`, `titre`, `type_fichier`) VALUES
(10, 1, 1, '2025-08-21', 'rapport', 'doc'),
(11, 2, 5, '2025-08-21', 'attestation', 'png'),
(12, 1, 1, '2025-08-22', 'fichier', 'zip'),
(14, 1, NULL, '2025-08-23', 'presenation', 'pdf'),
(17, 13, 10, '2025-08-29', 'rapport pdf', 'pdf'),
(19, 13, 10, '2025-08-29', 'fichier', 'doc'),
(20, 13, 10, '2025-08-29', 'excel', 'xls'),
(23, 13, 10, '2025-08-29', 'excel', 'ppt');

-- --------------------------------------------------------

--
-- Table structure for table `livrable_fichier`
--

CREATE TABLE `livrable_fichier` (
  `id` int(11) NOT NULL,
  `livrable_id` int(11) NOT NULL,
  `fichier_name` varchar(255) NOT NULL,
  `type_fichier` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `livrable_fichier`
--

INSERT INTO `livrable_fichier` (`id`, `livrable_id`, `fichier_name`, `type_fichier`) VALUES
(10, 10, 'commandes-689eff6522421282199370-68a7153316b1c895725721.docx', 'doc'),
(11, 11, 'esprit-removebg-preview-68a7156751a81368527563.png', 'png'),
(12, 12, 'svgtopng-68a82edb6da6f787409029.zip', 'zip'),
(14, 14, 'test-mardimatin2av1-68a9911ec3c7a638654102.pdf', 'pdf'),
(17, 17, 'membreship-ieee-68b17dce1efb5409347914.pdf', 'pdf'),
(19, 19, 'commandes-68b18f82da76b133276077.docx', 'doc'),
(20, 20, 'paul-68b18fad36350370791302.xls', 'xls'),
(23, 23, 'fdr-20-21-chapitre4-wlan-1-68b1908f88120146225690.pptx', 'ppt');

-- --------------------------------------------------------

--
-- Table structure for table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `available_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `delivered_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reset_password_request`
--

CREATE TABLE `reset_password_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `selector` varchar(20) NOT NULL,
  `hashed_token` varchar(100) NOT NULL,
  `requested_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `expires_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stages`
--

CREATE TABLE `stages` (
  `id` int(11) NOT NULL,
  `stagiaire_id` int(11) DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `encadreur` varchar(255) NOT NULL,
  `departement` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stages`
--

INSERT INTO `stages` (`id`, `stagiaire_id`, `titre`, `description`, `date_debut`, `date_fin`, `encadreur`, `departement`) VALUES
(1, 1, 'Gestion_interne des stages', 'Plateforme back office qui permet la gestion des stagaires', '2025-08-01', '2025-08-31', 'Ali bousslema', 'informatique'),
(3, 4, 'plateforme de gestion d\'agenda personnel', 'developper une application web simple permettant de gerer une agenda personnel', '2025-08-01', '2025-08-31', 'Ali bousslema', 'informatique'),
(5, 2, 'Plateforme de mot de pass', 'crud mot de pass', '2025-08-01', '2025-08-31', 'Ali bousslema', 'informatique'),
(7, 8, 'Reclamation des hotels', 'réclamtion hotel', '2025-08-01', '2025-09-21', 'Ghaith', 'informatique'),
(10, 13, 'SITE WEB', 'sitewebbbbbb', '2025-08-29', '2025-09-29', 'Ali bousslema', 'informatique');

-- --------------------------------------------------------

--
-- Table structure for table `stagiaires`
--

CREATE TABLE `stagiaires` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` int(11) NOT NULL,
  `etablissement` varchar(255) NOT NULL,
  `date_creation` date NOT NULL,
  `remarque` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `cin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stagiaires`
--

INSERT INTO `stagiaires` (`id`, `nom`, `prenom`, `email`, `telephone`, `etablissement`, `date_creation`, `remarque`, `status`, `cin`) VALUES
(1, 'Derouiche', 'Dheker', 'dhekerderouiche6@gmail.com', 20244726, 'Esprit', '2025-08-15', 'stagiaire', 'actif', '01234568'),
(2, 'Ben gamra', 'Iheb', 'iheb@gmail.com', 12345678, 'Iset sfax', '2025-08-01', 'stagiaire', 'actif', '12345678'),
(4, 'soltan', 'aziz', 'aziz@gmail.com', 12345679, 'Imset', '2025-08-18', 'stagiaire', 'inactif', '12348679'),
(8, 'Jaziri', 'Rania', 'rania@gmail.com', 216124568, 'Esprit', '2025-08-22', 'stagiaire en 2 mois', 'actif', '12345679'),
(13, 'soltan', 'Dheker', 'fzfzf@gmail.com', 12345612, 'esprit', '2025-08-29', 'stagiaire', 'actif', '12345612');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(180) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `is_verified` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `roles`, `password`, `nom`, `prenom`, `is_verified`) VALUES
(1, 'ali.bouslama@medina.com.tn', '[]', '$2y$13$SWCqJMETts.uGNBu7vKwLuP9c50Mfa6HfH/RGLNPFO/25MRCI6.sW', 'Bouslamaa', 'Ali', 0),
(3, 'asma@gmail.com', '[]', '$2y$13$ATDGQnTll.TplaOYzueb.u33gLVnjCNv3tfkWm1DVRLmo2tTUkFpC', 'Asma', 'anonyme', 0),
(5, 'salma@gmail.com', '[]', '$2y$13$artVh5RPU0U/wO7l8MAyhujNgK.ixOXaTwktf6lrI3hJbVz6m9x1y', 'salmaAA', 'dar', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_1323A575BBA93DD6` (`stagiaire_id`),
  ADD KEY `IDX_1323A5752298D193` (`stage_id`);

--
-- Indexes for table `livrables`
--
ALTER TABLE `livrables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_FF9E7800BBA93DD6` (`stagiaire_id`),
  ADD KEY `IDX_FF9E78002298D193` (`stage_id`);

--
-- Indexes for table `livrable_fichier`
--
ALTER TABLE `livrable_fichier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_62ED322AD0B0DE44` (`livrable_id`);

--
-- Indexes for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  ADD KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  ADD KEY `IDX_75EA56E016BA31DB` (`delivered_at`);

--
-- Indexes for table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_7CE748AA76ED395` (`user_id`);

--
-- Indexes for table `stages`
--
ALTER TABLE `stages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_2FA26A64BBA93DD6` (`stagiaire_id`);

--
-- Indexes for table `stagiaires`
--
ALTER TABLE `stagiaires`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `livrables`
--
ALTER TABLE `livrables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `livrable_fichier`
--
ALTER TABLE `livrable_fichier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stages`
--
ALTER TABLE `stages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stagiaires`
--
ALTER TABLE `stagiaires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `FK_1323A5752298D193` FOREIGN KEY (`stage_id`) REFERENCES `stages` (`id`),
  ADD CONSTRAINT `FK_1323A575BBA93DD6` FOREIGN KEY (`stagiaire_id`) REFERENCES `stagiaires` (`id`);

--
-- Constraints for table `livrables`
--
ALTER TABLE `livrables`
  ADD CONSTRAINT `FK_FF9E78002298D193` FOREIGN KEY (`stage_id`) REFERENCES `stages` (`id`),
  ADD CONSTRAINT `FK_FF9E7800BBA93DD6` FOREIGN KEY (`stagiaire_id`) REFERENCES `stagiaires` (`id`);

--
-- Constraints for table `livrable_fichier`
--
ALTER TABLE `livrable_fichier`
  ADD CONSTRAINT `FK_62ED322AD0B0DE44` FOREIGN KEY (`livrable_id`) REFERENCES `livrables` (`id`);

--
-- Constraints for table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  ADD CONSTRAINT `FK_7CE748AA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `stages`
--
ALTER TABLE `stages`
  ADD CONSTRAINT `FK_2FA26A64BBA93DD6` FOREIGN KEY (`stagiaire_id`) REFERENCES `stagiaires` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
