-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 27 mai 2025 à 13:18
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
-- Base de données : `projettechno`
--

-- --------------------------------------------------------

--
-- Structure de la table `absences`
--

CREATE TABLE `absences` (
  `idAbsence` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `idSeance` int(11) NOT NULL,
  `justifiee` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `absences`
--

INSERT INTO `absences` (`idAbsence`, `idEleve`, `idSeance`, `justifiee`) VALUES
(1, 1, 1, 0),
(2, 2, 2, 1);

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `idAdmin` int(11) NOT NULL,
  `nom` varchar(25) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`idAdmin`, `nom`, `prenom`, `mail`, `password`) VALUES
(1, 'Admin', 'Admin', 'admin@test.com', '$2y$10$HeLESyl/I56eKycFkOYaMuC6y2OxLJxxL4HNL9XG5JezSG0MUrQIG');

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `idCours` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `idProf` int(11) NOT NULL,
  `niveau` int(11) NOT NULL,
  `groupe` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`idCours`, `nom`, `idProf`, `niveau`, `groupe`) VALUES
(1, 'Mathématiques', 1, 1, 1),
(2, 'Français', 2, 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `devoir`
--

CREATE TABLE `devoir` (
  `idDevoir` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `idCours` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `coef` float NOT NULL,
  `dateMax` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `devoir`
--

INSERT INTO `devoir` (`idDevoir`, `titre`, `idCours`, `description`, `coef`, `dateMax`) VALUES
(1, 'DM1', 1, 'Devoir maison sur les fractions', 1, '2025-06-10 23:59:59');

-- --------------------------------------------------------

--
-- Structure de la table `discussion`
--

CREATE TABLE `discussion` (
  `idMessage` int(11) NOT NULL,
  `idEnvoyeur` int(11) NOT NULL,
  `typeEnvoyeur` enum('eleves','profs') NOT NULL,
  `contenu` text NOT NULL,
  `dateEnvoi` datetime DEFAULT current_timestamp(),
  `idCours` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `discussion`
--

INSERT INTO `discussion` (`idMessage`, `idEnvoyeur`, `typeEnvoyeur`, `contenu`, `dateEnvoi`, `idCours`) VALUES
(1, 1, 'eleves', 'Bonjour, j\'ai une question sur le DM.', '2025-05-27 12:27:03', 1),
(2, 1, 'eleves', 'Je n\'ai pas compris l\'exercice 4 du DM, quelqu\'un peut-il m\'aider ?', '2025-05-27 12:58:31', 1),
(3, 2, 'eleves', 'Le contrôle de la semaine prochaine portera-t-il sur tout le chapitre ?', '2025-05-27 12:58:31', 1),
(4, 2, 'profs', 'N\'hésitez pas à poser vos questions sur le forum avant le prochain cours.', '2025-05-27 12:58:31', 1);

-- --------------------------------------------------------

--
-- Structure de la table `docadmin`
--

CREATE TABLE `docadmin` (
  `idDocAdmin` int(11) NOT NULL,
  `docPath` varchar(100) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `nomDocAdmin` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `docadmin`
--

INSERT INTO `docadmin` (`idDocAdmin`, `docPath`, `idEleve`, `nomDocAdmin`) VALUES
(1, 'releve_notes.pdf', 1, 'Relevé de notes');

-- --------------------------------------------------------

--
-- Structure de la table `doccours`
--

CREATE TABLE `doccours` (
  `idDocCours` int(11) NOT NULL,
  `docPath` varchar(100) NOT NULL,
  `idCours` int(11) NOT NULL,
  `idSeance` int(11) DEFAULT NULL,
  `nomDocCours` varchar(100) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `doccours`
--

INSERT INTO `doccours` (`idDocCours`, `docPath`, `idCours`, `idSeance`, `nomDocCours`) VALUES
(1, 'cours1.pdf', 1, 1, 'Cours d\'algèbre');

-- --------------------------------------------------------

--
-- Structure de la table `eleves`
--

CREATE TABLE `eleves` (
  `idEleves` int(11) NOT NULL,
  `nom` varchar(25) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `niveau` varchar(10) NOT NULL,
  `groupe` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `eleves`
--

INSERT INTO `eleves` (`idEleves`, `nom`, `prenom`, `mail`, `password`, `niveau`, `groupe`) VALUES
(1, 'Lola', 'Le Crom', 'lola@test.com', '$2y$10$9SzU1VezeQJ9YRyTf0OqU.U22vVQX/JAquwYhZ0oUldqlO7Jt9c/e', '1', 1),
(2, 'Anais', 'Hassani', 'anais@test.com', '$2y$10$.O34mcHL/zBkwyoxCMjWqOBPaR1OBioEwr.wctn2JPHtDDp15tX9a', '1', 2),
(3, 'Wissam', 'Meriem', 'wissam@test.com', '$2y$10$aPYO8faSk6p.hYxK6CNcSueSGR7k79kZJEuVIOPXAfN2Z/enpcgPi', '1', 1);

-- --------------------------------------------------------

--
-- Structure de la table `justifications`
--

CREATE TABLE `justifications` (
  `idJustification` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `idSeance` int(11) NOT NULL,
  `type` varchar(15) NOT NULL,
  `docPath` varchar(100) NOT NULL,
  `accepte` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `justifications`
--

INSERT INTO `justifications` (`idJustification`, `idEleve`, `idSeance`, `type`, `docPath`, `accepte`) VALUES
(1, 1, 1, 'absence', 'justif1.pdf', 1),
(2, 2, 2, 'retard', 'justif2.pdf', 0);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `idMessage` int(11) NOT NULL,
  `idEnvoyeur` int(11) NOT NULL,
  `typeEnvoyeur` enum('eleves','profs','admin','tuteurs') NOT NULL,
  `idDestinataire` int(11) NOT NULL,
  `typeDestinataire` enum('eleves','profs','admin','tuteurs') NOT NULL,
  `contenu` text NOT NULL,
  `dateEnvoi` datetime DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0,
  `idCours` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`idMessage`, `idEnvoyeur`, `typeEnvoyeur`, `idDestinataire`, `typeDestinataire`, `contenu`, `dateEnvoi`, `lu`, `idCours`) VALUES
(1, 1, 'eleves', 2, 'profs', 'Bonjour professeur', '2025-05-27 12:27:03', 0, 1),
(2, 2, 'profs', 1, 'eleves', 'N\'oubliez pas de réviser le chapitre 3 pour le prochain cours de mathématiques.', '2025-05-27 12:58:13', 0, 1),
(3, 1, 'eleves', 1, 'profs', 'Pouvez-vous expliquer à nouveau la méthode de résolution des équations ?', '2025-05-27 12:58:13', 0, 1),
(4, 3, 'profs', 1, 'eleves', 'Le cours de français de demain est déplacé en salle B202.', '2025-05-27 12:58:13', 0, 2);

-- --------------------------------------------------------

--
-- Structure de la table `messagescours`
--

CREATE TABLE `messagescours` (
  `idMessage` int(11) NOT NULL,
  `idEnvoyeur` int(11) NOT NULL,
  `typeEnvoyeur` enum('eleves','profs') NOT NULL,
  `idDestinataire` int(11) NOT NULL,
  `typeDestinataire` enum('eleves','profs') NOT NULL,
  `contenu` text NOT NULL,
  `dateEnvoi` datetime DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0,
  `idCours` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notes`
--

CREATE TABLE `notes` (
  `idNote` int(11) NOT NULL,
  `note` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `idCours` int(11) NOT NULL,
  `coef` float NOT NULL DEFAULT 1,
  `libelle` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notes`
--

INSERT INTO `notes` (`idNote`, `note`, `idEleve`, `idCours`, `coef`, `libelle`) VALUES
(1, 15, 1, 1, 1, 'Contrôle 1'),
(2, 12, 2, 2, 1, 'Contrôle 1');

-- --------------------------------------------------------

--
-- Structure de la table `profs`
--

CREATE TABLE `profs` (
  `idProf` int(11) NOT NULL,
  `nom` varchar(25) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `discipline` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `profs`
--

INSERT INTO `profs` (`idProf`, `nom`, `prenom`, `mail`, `password`, `discipline`) VALUES
(1, 'Prof', 'DeMaths', 'prof@test.com', '$2y$10$oRESQUqHy.RJINc7sJss5eipIw8gc.qXgzFXQdnqbLPVlYrHspSKC', 'Test');

-- --------------------------------------------------------

--
-- Structure de la table `qcm`
--

CREATE TABLE `qcm` (
  `idQcm` int(11) NOT NULL,
  `libelleQcm` varchar(255) NOT NULL,
  `idCours` int(11) NOT NULL,
  `coef` float NOT NULL,
  `dateDebut` datetime NOT NULL,
  `dateFin` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `qcm`
--

INSERT INTO `qcm` (`idQcm`, `libelleQcm`, `idCours`, `coef`, `dateDebut`, `dateFin`) VALUES
(1, 'QCM de révision', 1, 1.5, '2025-06-05 08:00:00', '2025-06-05 09:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `questionsqcm`
--

CREATE TABLE `questionsqcm` (
  `idQuestion` int(11) NOT NULL,
  `libelleQuestion` varchar(255) NOT NULL,
  `idQcm` int(11) NOT NULL
  `nbrPoints` int(11) NOT NULL

) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `questionsqcm`
--

INSERT INTO `questionsqcm` (`idQuestion`, `libelleQuestion`, `idQcm`) VALUES
(1, 'Combien font 2+2 ?', 1),
(3, 'Combien font 10/5', 1);

-- --------------------------------------------------------

--
-- Structure de la table `rendus`
--

CREATE TABLE `rendus` (
  `idRendu` int(11) NOT NULL,
  `idDevoir` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `idCours` int(11) NOT NULL,
  `dateRendu` datetime NOT NULL,
  `note` float DEFAULT NULL,
  `type` enum('document','qcm') NOT NULL,
  `cheminFichier` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendus`
--

INSERT INTO `rendus` (`idRendu`, `idDevoir`, `idEleve`, `idCours`, `dateRendu`, `note`, `type`, `cheminFichier`) VALUES
(1, 1, 1, 1, '2025-06-09 18:00:00', 16, 'document', 'dm1_eleve1.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `reponsesqcm`
--

CREATE TABLE `reponsesqcm` (
  `idReponse` int(3) NOT NULL,
  `idQuestion` int(3) NOT NULL,
  `libelleReponse` varchar(255) NOT NULL,
  `verite` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `reponsesqcm`
--

INSERT INTO `reponsesqcm` (`idReponse`, `idQuestion`, `libelleReponse`, `verite`) VALUES
(1, 1, '4', 1),
(2, 1, '5', 0),
(8, 3, '3', 0),
(7, 3, '2', 1);

-- --------------------------------------------------------

--
-- Structure de la table `retards`
--

CREATE TABLE `retards` (
  `idRetards` int(11) NOT NULL,
  `idEleve` int(11) NOT NULL,
  `idSeance` int(11) NOT NULL,
  `justifiee` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `retards`
--

INSERT INTO `retards` (`idRetards`, `idEleve`, `idSeance`, `justifiee`) VALUES
(1, 1, 2, 0);

-- --------------------------------------------------------

--
-- Structure de la table `seance`
--

CREATE TABLE `seance` (
  `idSeance` int(11) NOT NULL,
  `idCours` int(11) NOT NULL,
  `datetimeDebut` datetime NOT NULL,
  `datetimeFin` datetime NOT NULL,
  `contenu` varchar(255) DEFAULT NULL,
  `salle` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `seance`
--

INSERT INTO `seance` (`idSeance`, `idCours`, `datetimeDebut`, `datetimeFin`, `contenu`, `salle`) VALUES
(1, 1, '2025-06-01 08:00:00', '2025-06-01 10:00:00', 'Algèbre', 'A101'),
(2, 2, '2025-06-02 09:00:00', '2025-06-02 11:00:00', 'Lecture', 'B202'),
(3, 1, '2025-06-03 08:00:00', '2025-06-03 10:00:00', 'Introduction aux équations', 'A101'),
(4, 1, '2025-06-05 08:00:00', '2025-06-05 10:00:00', 'Résolution de systèmes', 'A101'),
(5, 1, '2025-06-10 09:00:00', '2025-06-10 11:00:00', 'Fonctions affines', 'A102'),
(6, 1, '2025-06-12 08:30:00', '2025-06-12 10:30:00', 'Statistiques et probabilités', 'A103');

-- --------------------------------------------------------

--
-- Structure de la table `tableaudebord`
--

CREATE TABLE `tableaudebord` (
  `id` int(11) NOT NULL,
  `contenu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tableaudebord`
--

INSERT INTO `tableaudebord` (`id`, `contenu`) VALUES
(1, 'Annonce : La sortie scolaire au musée des sciences aura lieu le vendredi 13 juin. Pensez à rapporter l’autorisation signée et un pique-nique pour le déjeuner. Merci à tous !'),
(2, 'Annonce : Les conseils de classe se tiendront la semaine du 17 juin. Merci aux élèves délégués de préparer un point sur la vie de classe. Les bulletins seront remis le 24 juin.'),
(3, 'Compte rendu : La journée sportive du 10 juin a rencontré un grand succès. Merci à tous les élèves et enseignants pour leur participation et leur enthousiasme lors des différentes activités proposées.');

-- --------------------------------------------------------

--
-- Structure de la table `tuteurs`
--

CREATE TABLE `tuteurs` (
  `idTuteur` int(11) NOT NULL,
  `nom` varchar(25) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `idEleve` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tuteurs`
--

INSERT INTO `tuteurs` (`idTuteur`, `nom`, `prenom`, `mail`, `password`, `idEleve`) VALUES
(1, 'Tuteur1', 'Tuteur', 'tuteur1@test.com', '$2y$10$7/tygnm7wUqhm6gtJZsole4rB6SY6r7geZKmTXQ8UK4T/eeHKeSxa', 1),
(2, 'Tuteur2', 'Tuteur', 'tuteur2@test.com', '$2y$10$mzUmKABla4aBGuXxbkOzj..YlRGx91RHYGl.bwEwYoJyCAGZBNG5.', 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`idAbsence`);

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`idAdmin`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`idCours`);

--
-- Index pour la table `devoir`
--
ALTER TABLE `devoir`
  ADD PRIMARY KEY (`idDevoir`);

--
-- Index pour la table `discussion`
--
ALTER TABLE `discussion`
  ADD PRIMARY KEY (`idMessage`);

--
-- Index pour la table `docadmin`
--
ALTER TABLE `docadmin`
  ADD PRIMARY KEY (`idDocAdmin`);

--
-- Index pour la table `doccours`
--
ALTER TABLE `doccours`
  ADD PRIMARY KEY (`idDocCours`);

--
-- Index pour la table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`idEleves`);

--
-- Index pour la table `justifications`
--
ALTER TABLE `justifications`
  ADD PRIMARY KEY (`idJustification`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`idMessage`);

--
-- Index pour la table `messagescours`
--
ALTER TABLE `messagescours`
  ADD PRIMARY KEY (`idMessage`);

--
-- Index pour la table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`idNote`);

--
-- Index pour la table `profs`
--
ALTER TABLE `profs`
  ADD PRIMARY KEY (`idProf`);

--
-- Index pour la table `qcm`
--
ALTER TABLE `qcm`
  ADD PRIMARY KEY (`idQcm`),
  ADD KEY `fk_qcm_cours` (`idCours`);

--
-- Index pour la table `questionsqcm`
--
ALTER TABLE `questionsqcm`
  ADD PRIMARY KEY (`idQuestion`),
  ADD KEY `fk_questionsqcm_qcm` (`idQcm`);

--
-- Index pour la table `rendus`
--
ALTER TABLE `rendus`
  ADD PRIMARY KEY (`idRendu`);

--
-- Index pour la table `reponsesqcm`
--
ALTER TABLE `reponsesqcm`
  ADD PRIMARY KEY (`idReponse`),
  ADD KEY `fk_reponsesqcm_questionsqcm` (`idQuestion`);

--
-- Index pour la table `retards`
--
ALTER TABLE `retards`
  ADD PRIMARY KEY (`idRetards`);

--
-- Index pour la table `seance`
--
ALTER TABLE `seance`
  ADD PRIMARY KEY (`idSeance`);

--
-- Index pour la table `tableaudebord`
--
ALTER TABLE `tableaudebord`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tuteurs`
--
ALTER TABLE `tuteurs`
  ADD PRIMARY KEY (`idTuteur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absences`
--
ALTER TABLE `absences`
  MODIFY `idAbsence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `idAdmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `idCours` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `devoir`
--
ALTER TABLE `devoir`
  MODIFY `idDevoir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `discussion`
--
ALTER TABLE `discussion`
  MODIFY `idMessage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `docadmin`
--
ALTER TABLE `docadmin`
  MODIFY `idDocAdmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `doccours`
--
ALTER TABLE `doccours`
  MODIFY `idDocCours` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `idEleves` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `justifications`
--
ALTER TABLE `justifications`
  MODIFY `idJustification` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `idMessage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `messagescours`
--
ALTER TABLE `messagescours`
  MODIFY `idMessage` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notes`
--
ALTER TABLE `notes`
  MODIFY `idNote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `profs`
--
ALTER TABLE `profs`
  MODIFY `idProf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `qcm`
--
ALTER TABLE `qcm`
  MODIFY `idQcm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `questionsqcm`
--
ALTER TABLE `questionsqcm`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `rendus`
--
ALTER TABLE `rendus`
  MODIFY `idRendu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `reponsesqcm`
--
ALTER TABLE `reponsesqcm`
  MODIFY `idReponse` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `retards`
--
ALTER TABLE `retards`
  MODIFY `idRetards` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `seance`
--
ALTER TABLE `seance`
  MODIFY `idSeance` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `tableaudebord`
--
ALTER TABLE `tableaudebord`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `tuteurs`
--
ALTER TABLE `tuteurs`
  MODIFY `idTuteur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
