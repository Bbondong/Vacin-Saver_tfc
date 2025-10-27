-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 27 oct. 2025 à 23:12
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `vacin_saver`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `Matricul_admin` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Nom_Admin` varchar(50) NOT NULL,
  `Post_nom_admin` varchar(50) NOT NULL,
  `Prenom_admin` varchar(50) NOT NULL,
  `Commune_affectation` varchar(50) NOT NULL,
  `Grade_Fonction_admin` varchar(50) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `id_Annee_vacinnation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`Matricul_admin`, `Email`, `password`, `Nom_Admin`, `Post_nom_admin`, `Prenom_admin`, `Commune_affectation`, `Grade_Fonction_admin`, `statut`, `id_Annee_vacinnation`) VALUES
('ADM2296', 'nomail@gva.africa', '$2y$10$KGhqMykKQK0K9/GqwbkTqOu4nrnzW9X9R8ITYbzp3ZFEBUYFwf5w.', 'badibanga', 'mukulu', 'beny', 'Wenze', 'SUPERVISEUR', 'connecter', 13);

-- --------------------------------------------------------

--
-- Structure de la table `admin_sup`
--

CREATE TABLE `admin_sup` (
  `id_admin_sup` int(11) NOT NULL,
  `Matricul_admin` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Nom_Admin` varchar(50) DEFAULT NULL,
  `Post_nom_admin` varchar(50) DEFAULT NULL,
  `Prenom_admin` varchar(50) NOT NULL,
  `Grade_Fonction_admin` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `admin_sup`
--

INSERT INTO `admin_sup` (`id_admin_sup`, `Matricul_admin`, `Email`, `password`, `Nom_Admin`, `Post_nom_admin`, `Prenom_admin`, `Grade_Fonction_admin`) VALUES
(1, 'Admin2028', 'nsimbatatukiladercy@gmail.com', '$2y$10$U.7gA3YGVcGsimnSUsLRz.4GXcE6q2uLUirq2xcBerzLISKuPerNa', 'NSIMBA', 'TATUKILA', 'DERCY', 'DG'),
(2, 'admin', 'nsimbatatukiladercy@gmail.com', '$2y$10$/MPJ1A/IC4OPIGH9FO5PAunMQ2.8t5x7W/tRcnwUO0t1B79zaDXVa', 'NSIMBA', 'TATUKILA', 'DERCY', 'DG'),
(3, '1932/21', 'benybadibanga13@gmail.com', '$2y$10$kPRImHNHZGqWFNNN.lAIwO/4ZscuUb0BXvOoyZpbotArAKBA1CFh6', 'BADIBANGA', 'MUKULU', 'BENY', 'SECRETAIRE GENERAL');

-- --------------------------------------------------------

--
-- Structure de la table `agent`
--

CREATE TABLE `agent` (
  `Matricul_Agent` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `Nom_Agent` varchar(50) NOT NULL,
  `Post_nom_Agent` varchar(50) NOT NULL,
  `Prenom_Agent` varchar(50) NOT NULL,
  `Nom_Comune` varchar(50) NOT NULL,
  `avenue` varchar(100) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `id_Departement` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `agent`
--

INSERT INTO `agent` (`Matricul_Agent`, `password`, `Nom_Agent`, `Post_nom_Agent`, `Prenom_Agent`, `Nom_Comune`, `avenue`, `statut`, `id_Departement`) VALUES
('AG2857', '$2y$10$MogDpPPLTfF999xrQ3OS7.h1mkTeZlBKIktR7QXUN5KY88KgT3sYi', 'nsimba', 'tatukila', 'dercy', 'Wenze', 'Rue Kwamouth', 'connecter', 21),
('AG6063', '$2y$10$5IxgHo9NmSN8E6SFaSeANOi0S1apE/xgDUK.8zMGb49oYXjp1xQH2', 'bondonga', 'mukulu', 'beny', 'Wenze', 'Rue Kwamouth', 'connecter', 20);

-- --------------------------------------------------------

--
-- Structure de la table `annee_vacinnation`
--

CREATE TABLE `annee_vacinnation` (
  `id_Annee_vacinnation` int(11) NOT NULL,
  `Annee` varchar(50) NOT NULL,
  `Periode` varchar(50) NOT NULL,
  `Debut_vacination` date NOT NULL,
  `Fin_vacination` date NOT NULL,
  `id_admin_sup` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `annee_vacinnation`
--

INSERT INTO `annee_vacinnation` (`id_Annee_vacinnation`, `Annee`, `Periode`, `Debut_vacination`, `Fin_vacination`, `id_admin_sup`) VALUES
(12, '2024-2025', 'September', '2025-09-14', '2025-10-08', 2),
(13, '2025', 'septembre', '2025-10-27', '2025-10-31', 2);

-- --------------------------------------------------------

--
-- Structure de la table `avenue`
--

CREATE TABLE `avenue` (
  `nom_avenue` varchar(255) NOT NULL,
  `quartier` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `avenue`
--

INSERT INTO `avenue` (`nom_avenue`, `quartier`) VALUES
('Komoriko', 'Wenze'),
('Uele', 'Wenze'),
('Lukengo', 'Wenze'),
('Banana', 'Wenze'),
('Rue Banana', 'Wenze'),
('Rue d\'Inongo', 'Wenze'),
('Rue de Matadi', 'Wenze'),
('Rue de Vivi', 'Wenze'),
('Rue Ituri', 'Wenze'),
('Rue Kwamouth', 'Wenze'),
('Rue Lisasi', 'Wenze'),
('Rue Loadi', 'Wenze');

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `id_Departement` int(11) NOT NULL,
  `Nom_departement` varchar(50) NOT NULL,
  `Role` varchar(50) NOT NULL,
  `Commune_affectation` varchar(50) NOT NULL,
  `id_Annee_vacinnation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `departement`
--

INSERT INTO `departement` (`id_Departement`, `Nom_departement`, `Role`, `Commune_affectation`, `id_Annee_vacinnation`) VALUES
(20, 'Vaccination', 'VACINNATION', 'Wenze', 13),
(21, 'Sensibilisation', 'SENSIBILISATION', 'Wenze', 13);

-- --------------------------------------------------------

--
-- Structure de la table `enfants`
--

CREATE TABLE `enfants` (
  `id_Information` int(11) NOT NULL,
  `nbGarcons` int(100) NOT NULL,
  `nbFilles` int(100) NOT NULL,
  `Identite_tuteurs` varchar(255) NOT NULL,
  `Numero_tel_tuteurs` varchar(50) NOT NULL,
  `Avenue` varchar(50) NOT NULL,
  `Quartier` varchar(50) NOT NULL,
  `Numero_Avenue` varchar(50) NOT NULL,
  `Statut_information` varchar(50) NOT NULL,
  `Matricul_Agent` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `enfants`
--

INSERT INTO `enfants` (`id_Information`, `nbGarcons`, `nbFilles`, `Identite_tuteurs`, `Numero_tel_tuteurs`, `Avenue`, `Quartier`, `Numero_Avenue`, `Statut_information`, `Matricul_Agent`) VALUES
(9, 2, 1, 'badibanga', '0821645182', 'Rue Kwamouth', 'Wenze', '10', 'En attente', 'AG2857'),
(10, 5, 1, 'bondonga', '0821645182', 'Rue Kwamouth', 'Wenze', '5', 'En attente', 'AG2857');

-- --------------------------------------------------------

--
-- Structure de la table `evenement`
--

CREATE TABLE `evenement` (
  `Code_Evenement` varchar(50) NOT NULL,
  `Description_evenement` varchar(255) NOT NULL,
  `Date_evenement` date NOT NULL,
  `Titre_evenement` varchar(50) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `Matricul_admin` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_type` varchar(20) DEFAULT NULL,
  `sender_id` varchar(50) DEFAULT NULL,
  `receiver_type` varchar(20) DEFAULT NULL,
  `receiver_id` varchar(50) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `sender_type`, `sender_id`, `receiver_type`, `receiver_id`, `content`, `created_at`) VALUES
(23, 'agent', 'AG2857', 'admin', 'ADM2296', 'salut', '2025-10-27 22:43:38'),
(24, 'admin', 'ADM2296', 'agent', 'AG2857', 'ok', '2025-10-27 23:11:38');

-- --------------------------------------------------------

--
-- Structure de la table `rapport`
--

CREATE TABLE `rapport` (
  `id_Rapport` int(11) NOT NULL,
  `Titre_message` varchar(50) NOT NULL,
  `Message_agent` varchar(255) NOT NULL,
  `Date_rapport` datetime NOT NULL,
  `Reponse_admin` varchar(255) DEFAULT NULL,
  `Date_reponse` datetime DEFAULT NULL,
  `Matricul_admin` varchar(50) NOT NULL,
  `Matricul_Agent` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vaccination`
--

CREATE TABLE `vaccination` (
  `id` int(11) NOT NULL,
  `id_Information` int(11) NOT NULL,
  `matricule_agent` varchar(50) NOT NULL,
  `nbGarcons` int(11) DEFAULT 0,
  `nbFilles` int(11) DEFAULT 0,
  `vaccination_date` datetime DEFAULT current_timestamp(),
  `total_vaccines` int(11) GENERATED ALWAYS AS (`nbGarcons` + `nbFilles`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vaccination`
--

INSERT INTO `vaccination` (`id`, `id_Information`, `matricule_agent`, `nbGarcons`, `nbFilles`, `vaccination_date`) VALUES
(5, 9, 'AG6063', 2, 1, '2025-10-27 22:46:01');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Matricul_admin`),
  ADD KEY `id_Annee_vacinnation` (`id_Annee_vacinnation`);

--
-- Index pour la table `admin_sup`
--
ALTER TABLE `admin_sup`
  ADD PRIMARY KEY (`id_admin_sup`);

--
-- Index pour la table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`Matricul_Agent`),
  ADD KEY `id_Departement` (`id_Departement`);

--
-- Index pour la table `annee_vacinnation`
--
ALTER TABLE `annee_vacinnation`
  ADD PRIMARY KEY (`id_Annee_vacinnation`),
  ADD KEY `id_admin_sup` (`id_admin_sup`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`id_Departement`),
  ADD KEY `id_Annee_vacinnation` (`id_Annee_vacinnation`);

--
-- Index pour la table `enfants`
--
ALTER TABLE `enfants`
  ADD PRIMARY KEY (`id_Information`),
  ADD KEY `Matricul_Agent` (`Matricul_Agent`);

--
-- Index pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD PRIMARY KEY (`Code_Evenement`),
  ADD KEY `Matricul_admin` (`Matricul_admin`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rapport`
--
ALTER TABLE `rapport`
  ADD PRIMARY KEY (`id_Rapport`),
  ADD KEY `Matricul_admin` (`Matricul_admin`),
  ADD KEY `Matricul_Agent` (`Matricul_Agent`);

--
-- Index pour la table `vaccination`
--
ALTER TABLE `vaccination`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_Information` (`id_Information`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin_sup`
--
ALTER TABLE `admin_sup`
  MODIFY `id_admin_sup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `annee_vacinnation`
--
ALTER TABLE `annee_vacinnation`
  MODIFY `id_Annee_vacinnation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `departement`
--
ALTER TABLE `departement`
  MODIFY `id_Departement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `enfants`
--
ALTER TABLE `enfants`
  MODIFY `id_Information` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `rapport`
--
ALTER TABLE `rapport`
  MODIFY `id_Rapport` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `vaccination`
--
ALTER TABLE `vaccination`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`id_Annee_vacinnation`) REFERENCES `annee_vacinnation` (`id_Annee_vacinnation`);

--
-- Contraintes pour la table `agent`
--
ALTER TABLE `agent`
  ADD CONSTRAINT `agent_ibfk_1` FOREIGN KEY (`id_Departement`) REFERENCES `departement` (`id_Departement`);

--
-- Contraintes pour la table `annee_vacinnation`
--
ALTER TABLE `annee_vacinnation`
  ADD CONSTRAINT `annee_vacinnation_ibfk_1` FOREIGN KEY (`id_admin_sup`) REFERENCES `admin_sup` (`id_admin_sup`);

--
-- Contraintes pour la table `departement`
--
ALTER TABLE `departement`
  ADD CONSTRAINT `departement_ibfk_1` FOREIGN KEY (`id_Annee_vacinnation`) REFERENCES `annee_vacinnation` (`id_Annee_vacinnation`);

--
-- Contraintes pour la table `enfants`
--
ALTER TABLE `enfants`
  ADD CONSTRAINT `enfants_ibfk_1` FOREIGN KEY (`Matricul_Agent`) REFERENCES `agent` (`Matricul_Agent`);

--
-- Contraintes pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD CONSTRAINT `evenement_ibfk_1` FOREIGN KEY (`Matricul_admin`) REFERENCES `admin` (`Matricul_admin`);

--
-- Contraintes pour la table `rapport`
--
ALTER TABLE `rapport`
  ADD CONSTRAINT `rapport_ibfk_1` FOREIGN KEY (`Matricul_admin`) REFERENCES `admin` (`Matricul_admin`),
  ADD CONSTRAINT `rapport_ibfk_2` FOREIGN KEY (`Matricul_Agent`) REFERENCES `agent` (`Matricul_Agent`);

--
-- Contraintes pour la table `vaccination`
--
ALTER TABLE `vaccination`
  ADD CONSTRAINT `vaccination_ibfk_1` FOREIGN KEY (`id_Information`) REFERENCES `enfants` (`id_Information`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
