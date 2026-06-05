-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 05 juin 2026 à 18:35
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `isimg_qrbooks`
--

-- --------------------------------------------------------

--
-- Structure de la table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `available` int(11) NOT NULL DEFAULT 1,
  `qr_code` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `description`, `quantity`, `available`, `qr_code`, `image`, `publication_year`, `publisher`, `is_active`, `created_at`, `updated_at`) VALUES
(10, 'Clean Code', 'Robert C. Martin', '978-0132350884', 'Programmation', 'Bonnes pratiques pour écrire un code propre et maintenable.', 8, 8, 'BOOK-8MFU3AIB6N', 'images/books/1775121199_téléchargement (1).jfif', '2008', 'Prentice Hall', 1, '2026-04-02 07:10:14', '2026-05-05 17:39:16'),
(11, 'The Pragmatic Programmer', 'Andrew Hunt & David Thomas', '978-0201616224', 'Programmation', 'Guide pratique pour devenir un développeur efficace.', 6, 1, 'BOOK-90YFLYRZ3I', 'images/books/1775121454_téléchargement.png', '1999', 'Addison-Wesley', 1, '2026-04-02 07:17:34', '2026-04-02 07:17:49'),
(12, 'Laravel: Up & Running', 'Matt Stauffer', '978-1492041214', 'Informatique', 'Guide complet pour maîtriser Laravel.', 3, 3, 'BOOK-WILUWCXUH6', 'images/books/1775121611_images.png', '2019', 'O\'Reilly', 1, '2026-04-02 07:19:41', '2026-04-02 07:20:11'),
(13, 'HTML and CSS: Design and Build Websites', 'Jon Duckett', '978-1118008188', 'Informatique', 'Introduction moderne au HTML et CSS.', 11, 1, 'BOOK-YFZQUAJIFV', 'images/books/1775121740_téléchargement (1).png', '2011', 'Wiley', 1, '2026-04-02 07:22:20', '2026-04-02 07:22:30'),
(15, 'Hands-On Machine Learning with Scikit-Learn & TensorFlow', 'Aurélien Géron', '978-1492032649', 'Intelligence artificielle', 'Apprentissage pratique du machine learning.', 6, 6, 'BOOK-UKXG29H2YX', 'images/books/1775122797_images (1).png', '2019', 'O\'Reilly', 1, '2026-04-02 07:39:57', '2026-04-02 07:39:57'),
(16, 'Database System Concepts', 'Abraham Silberschatz', '978-0073523323', 'Bases de données', 'Concepts fondamentaux des bases de données.', 16, 16, 'BOOK-5F4JQGUSEF', 'images/books/1775122968_images (1).jfif', '2019', 'McGraw-Hill', 1, '2026-04-02 07:42:06', '2026-05-05 17:17:50'),
(17, 'Learning SQL', 'Alan Beaulieu', '978-0596520830', 'Bases de données', 'Introduction pratique au langage SQL.', 5, 5, 'BOOK-J7O1VGACMC', 'images/books/1775123248_téléchargement (2).jfif', '2009', 'O\'Reilly', 1, '2026-04-02 07:47:28', '2026-04-02 07:47:28'),
(18, 'Computer Networking: A Top-Down Approach', 'James Kurose', '978-0133594140', 'Réseaux', 'Comprendre les réseaux informatiques.', 6, 6, 'BOOK-HXY7CPAB16', 'images/books/1775123339_b0e48eb4b2d4cb9afc5660a299cb9f0b.jpg', '2017', 'Pearson', 1, '2026-04-02 07:48:59', '2026-04-02 07:48:59'),
(19, 'Cybersecurity Essentials', 'Charles Brooks', '978-1119362395', 'Sécurité informatique', 'Introduction aux bases de la cybersécurité.', 15, 15, 'BOOK-JHIOOLOQD1', 'images/books/1775123491_téléchargement (3).jfif', '2018', 'Wiley', 1, '2026-04-02 07:51:31', '2026-05-05 17:00:03'),
(20, 'Multimedia: Making It Work', 'Tay Vaughan', '978-0071832885', 'Multimédia', 'Concepts du multimédia et design interactif.', 3, 3, 'BOOK-GEJJRJYGAM', 'images/books/1775123616_51s-cq9GNuL._SS1000_.jpg', '2014', 'McGraw-Hill', 1, '2026-04-02 07:53:36', '2026-05-05 17:23:47'),
(21, 'Discrete Mathematics and Its Applications', 'Kenneth Rosen', '978-0073383095', 'Mathématiques', 'Mathématiques discrètes pour l’informatique.', 7, 7, 'BOOK-PVMLIOZDDF', 'images/books/1775123734_41ujd8aCacL.jpg_BO30,255,255,255_UF750,750_SR1910,1000,0,C_QL100_.jpg', '2012', 'McGraw-Hill', 1, '2026-04-02 07:55:34', '2026-04-02 07:55:34'),
(22, 'University Physics', 'Hugh D. Young', '978-0321973610', 'Physique', 'Concepts fondamentaux de la physique.', 5, 4, 'BOOK-AWRLHTHU4Z', 'images/books/1775124837_unnamed.png', '2015', 'Pearson', 1, '2026-04-02 08:13:57', '2026-05-21 12:20:45'),
(24, 'Grammaire progressive du français', 'Maïa Grégoire', '978-2090381032', 'Autre', NULL, 3, 0, 'BOOK-7ODDPFD7M9', 'images/books/1775125212_71b7d-OOevL.jpg_BO30,255,255,255_UF750,750_SR1910,1000,0,C_QL100_.jpg', '2017', 'CLE International', 1, '2026-04-02 08:20:12', '2026-04-02 08:45:08'),
(25, 'Python Crash Course', 'Eric Matthes', '978-1593279288', 'Programmation', 'Guide pratique pour apprendre Python rapidement avec des exercices et projets.', 1, 1, 'BOOK-U67OK7FI2Z', 'images/books/1775126377_71pys4B4OVL.jpg_BO30,255,255,255_UF750,750_SR1910,1000,0,C_QL100_.jpg', NULL, NULL, 1, '2026-04-02 08:36:19', '2026-04-02 08:52:07'),
(27, 'A Modern Approach', 'Peter Norvig', '978-0134610993', 'Intelligence artificielle', 'Artificial Intelligence: A Modern Approach est un livre de référence qui présente de manière claire et structurée les fondements de l’intelligence artificielle, allant des bases théoriques aux techniques avancées comme la recherche, la logique, l’apprentissage automatique et la prise de décision.', 1, 1, 'BOOK-XSBHN59ZSM', NULL, NULL, NULL, 1, '2026-05-31 14:24:52', '2026-05-31 14:24:52');

-- --------------------------------------------------------

--
-- Structure de la table `book_favorites`
--

CREATE TABLE `book_favorites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `book_favorites`
--

INSERT INTO `book_favorites` (`id`, `user_id`, `book_id`, `created_at`, `updated_at`) VALUES
(4, 9, 19, '2026-05-21 11:58:09', '2026-05-21 11:58:09'),
(6, 9, 21, '2026-05-21 11:59:42', '2026-05-21 11:59:42'),
(7, 9, 24, '2026-05-21 12:02:54', '2026-05-21 12:02:54'),
(8, 9, 10, '2026-05-21 12:03:51', '2026-05-21 12:03:51'),
(9, 9, 16, '2026-05-21 12:05:52', '2026-05-21 12:05:52'),
(10, 9, 27, '2026-06-02 16:53:49', '2026-06-02 16:53:49');

-- --------------------------------------------------------

--
-- Structure de la table `book_suggestions`
--

CREATE TABLE `book_suggestions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(255) DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `justification` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `librarian_response` text DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `book_suggestions`
--

INSERT INTO `book_suggestions` (`id`, `user_id`, `title`, `author`, `isbn`, `publisher`, `category`, `description`, `reason`, `justification`, `status`, `admin_note`, `librarian_response`, `processed_at`, `created_at`, `updated_at`) VALUES
(3, 20, 'Professional English in Use ICT', 'Santiago Remacha', '978-0521685439', NULL, 'Autre', 'Livre pour apprendre l’anglais technique lié aux technologies de l’information.', 'Ce livre est utile pour les étudiants en informatique afin de comprendre la documentation technique et la communication internationale.', NULL, 'rejected', 'Le livre est trop ancien ou obsolète pour être ajouté.', NULL, '2026-04-02 08:40:24', '2026-04-02 08:32:06', '2026-04-02 08:40:24'),
(4, 21, 'Python Crash Course', 'Eric Matthes', '978-1593279288', NULL, 'Programmation', 'Guide pratique pour apprendre Python rapidement avec des exercices et projets.', 'Ce livre est idéal pour les étudiants débutants en programmation Python et pour leurs projets universitaires.', NULL, 'approved', 'Merci pour la proposition, ajout validé.', NULL, '2026-04-02 08:36:19', '2026-04-02 08:33:09', '2026-04-02 08:36:19'),
(5, 9, 'reseau', 'resezu', '25374883', NULL, 'reseau', NULL, NULL, NULL, 'rejected', 'introuvable', NULL, '2026-05-07 09:15:22', '2026-05-07 09:14:11', '2026-05-07 09:15:22'),
(6, 9, 'TCP/IP pour les nuls', 'Marshall Wilensky', NULL, NULL, 'reseau', NULL, NULL, NULL, 'approved', 'nous allons commander ce livre', NULL, '2026-05-31 12:17:19', '2026-05-31 12:06:51', '2026-05-31 12:17:19'),
(7, 9, 'A Modern Approach', 'Peter Norvig', '978-0134610993', NULL, 'Intelligence artificielle', 'Artificial Intelligence: A Modern Approach est un livre de référence qui présente de manière claire et structurée les fondements de l’intelligence artificielle, allant des bases théoriques aux techniques avancées comme la recherche, la logique, l’apprentissage automatique et la prise de décision.', 'Ce livre est recommandé car il est considéré comme la référence mondiale dans l’enseignement de l’IA. Il est utilisé dans de nombreuses universités prestigieuses et offre un contenu à la fois complet, rigoureux et accessible, idéal pour les étudiants en informatique.', NULL, 'approved', 'excellent choix', 'excellent choix', '2026-05-31 14:24:52', '2026-05-31 14:24:21', '2026-05-31 14:24:52');

-- --------------------------------------------------------

--
-- Structure de la table `borrows`
--

CREATE TABLE `borrows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `borrowed_at` date NOT NULL,
  `due_date` date NOT NULL,
  `returned_at` date DEFAULT NULL,
  `status` enum('active','returned','overdue') NOT NULL DEFAULT 'active',
  `librarian_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `borrows`
--

INSERT INTO `borrows` (`id`, `user_id`, `book_id`, `borrowed_at`, `due_date`, `returned_at`, `status`, `librarian_id`, `notes`, `created_at`, `updated_at`) VALUES
(6, 11, 10, '2026-04-02', '2026-04-16', '2026-05-05', 'returned', NULL, NULL, '2026-04-02 08:41:50', '2026-05-05 17:39:16'),
(7, 20, 22, '2026-04-02', '2026-04-16', '2026-05-05', 'returned', NULL, NULL, '2026-04-02 08:43:04', '2026-05-05 17:17:58'),
(8, 10, 25, '2026-04-02', '2026-04-16', '2026-04-02', 'returned', NULL, NULL, '2026-04-02 08:44:25', '2026-04-02 08:52:07'),
(9, 13, 24, '2026-04-02', '2026-04-16', NULL, 'active', NULL, NULL, '2026-04-02 08:45:07', '2026-04-02 08:45:07'),
(10, 2, 20, '2026-04-02', '2026-04-16', '2026-05-05', 'returned', NULL, NULL, '2026-04-02 08:46:15', '2026-05-05 17:23:47'),
(11, 24, 19, '2026-04-02', '2026-04-16', '2026-05-05', 'returned', NULL, NULL, '2026-04-02 08:46:50', '2026-05-05 17:00:03'),
(12, 9, 10, '2026-05-05', '2026-05-19', '2026-05-05', 'returned', NULL, NULL, '2026-05-05 11:21:04', '2026-05-05 16:59:16'),
(13, 9, 22, '2026-05-05', '2026-05-19', '2026-05-20', 'returned', NULL, NULL, '2026-05-05 11:42:57', '2026-05-20 09:29:32'),
(14, 9, 16, '2026-05-05', '2026-05-19', '2026-05-05', 'returned', NULL, NULL, '2026-05-05 11:43:41', '2026-05-05 17:17:50'),
(15, 9, 22, '2026-05-21', '2026-06-04', NULL, 'active', NULL, 'Créé depuis une demande d\'emprunt étudiant.', '2026-05-21 12:20:45', '2026-05-21 12:20:45');

-- --------------------------------------------------------

--
-- Structure de la table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `processed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `borrow_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `user_id`, `book_id`, `status`, `processed_by`, `processed_at`, `borrow_id`, `created_at`, `updated_at`) VALUES
(1, 9, 10, 'pending', NULL, NULL, NULL, '2026-05-21 11:44:44', '2026-05-21 11:44:44'),
(2, 9, 22, 'approved', 14, '2026-05-21 12:20:45', 15, '2026-05-21 12:19:52', '2026-05-21 12:20:45');

-- --------------------------------------------------------

--
-- Structure de la table `chat_histories`
--

CREATE TABLE `chat_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(20) NOT NULL,
  `content` text NOT NULL,
  `session_id` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `chat_histories`
--

INSERT INTO `chat_histories` (`id`, `user_id`, `role`, `content`, `session_id`, `created_at`, `updated_at`) VALUES
(1, 9, 'user', 'bonjour', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 14:14:29', '2026-05-10 14:14:29'),
(2, 9, 'user', 'bonjour', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 14:32:27', '2026-05-10 14:32:27'),
(3, 9, 'user', 'bonjour', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:09', '2026-05-10 15:31:09'),
(4, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:09', '2026-05-10 15:31:09'),
(5, 9, 'user', 'je veux voir tout les livres disponibles', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:25', '2026-05-10 15:31:25'),
(6, 9, 'assistant', '📚 Liste des livres du catalogue (14 total) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:25', '2026-05-10 15:31:25'),
(7, 9, 'user', 'je veux des livres en base de donnée', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:39', '2026-05-10 15:31:39'),
(8, 9, 'assistant', 'Je n\'ai pas bien compris votre question. Je peux vous aider avec :\n📚 Recherche de livres\n📖 Vos emprunts et retards\n📱 Scan QR\n📝 Propositions de livres\n🔒 Mot de passe\n👤 Votre profil', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:31:39', '2026-05-10 15:31:39'),
(9, 9, 'user', 'quel est le dernier livre fais dans le monde dans les réseaux pour les étudiants de terminal', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:32:19', '2026-05-10 15:32:19'),
(10, 9, 'assistant', 'Voici les resultats pour \"quel est dernier fais dans monde dans réseaux pour étudiants terminal\" :\n\n📚 Clean Code\n   Auteur : Robert C. Martin\n   Categorie : Programmation\n   Statut : ✅ Disponible (8 exemplaire(s))\n\n📚 Computer Networking: A Top-Down Approach\n   Auteur : James Kurose\n   Categorie : Réseaux\n   Statut : ✅ Disponible (6 exemplaire(s))\n\n📚 Discrete Mathematics and Its Applications\n   Auteur : Kenneth Rosen\n   Categorie : Mathématiques\n   Statut : ✅ Disponible (7 exemplaire(s))\n\n📚 Laravel: Up & Running\n   Auteur : Matt Stauffer\n   Categorie : Informatique\n   Statut : ✅ Disponible (3 exemplaire(s))\n\n📚 Python Crash Course\n   Auteur : Eric Matthes\n   Categorie : Programmation\n   Statut : ✅ Disponible (1 exemplaire(s))\n\n📚 The Pragmatic Programmer\n   Auteur : Andrew Hunt & David Thomas\n   Categorie : Programmation\n   Statut : ✅ Disponible (1 exemplaire(s))\n\n', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:32:19', '2026-05-10 15:32:19'),
(11, 9, 'user', 'bonjour', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:20', '2026-05-10 15:56:20'),
(12, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:20', '2026-05-10 15:56:20'),
(13, 9, 'user', 'les livres disponibles', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:32', '2026-05-10 15:56:32'),
(14, 9, 'assistant', 'Je n\'ai pas trouve de livre correspondant a votre recherche \"disponibles\".\n\nEssayez avec des mots-cles plus simples, par exemple :\n📚 programmation, Python, SQL, reseau, JavaScript, algorithmique, base de donnees, HTML, CSS, UML...', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:32', '2026-05-10 15:56:32'),
(15, 9, 'user', 'tout les livres disponibles', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:48', '2026-05-10 15:56:48'),
(16, 9, 'assistant', '📚 Tous les livres du catalogue (14) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', '1GaEkmH0puCEzk1ZztkMRTv42qBuJLKaMoSkqbOz', '2026-05-10 15:56:48', '2026-05-10 15:56:48'),
(17, 9, 'user', 'bonjour', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:53:35', '2026-05-11 08:53:35'),
(18, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:53:35', '2026-05-11 08:53:35'),
(19, 9, 'user', 'je veux voir la liste de tout les livres', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:53:46', '2026-05-11 08:53:46'),
(20, 9, 'assistant', '📚 Catalogue (14 livres) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:53:46', '2026-05-11 08:53:46'),
(21, 9, 'user', 'je veux des livres en réseau', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:53:56', '2026-05-11 08:53:56'),
(22, 9, 'assistant', '📚 Resultats pour \"eseau\" :\n\n▸ Computer Networking: A Top-Down Approach\n  Auteur : James Kurose\n  Categorie : Réseaux\n  Statut : ✅ Disponible (6)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:03', '2026-05-11 08:54:03'),
(23, 9, 'user', 'est ce que j ai des livres en retard', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:22', '2026-05-11 08:54:22'),
(24, 9, 'assistant', 'Aucun livre en retard ! 🎉', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:22', '2026-05-11 08:54:22'),
(25, 9, 'user', 'total de mes emprunts', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:33', '2026-05-11 08:54:33'),
(26, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 19/05/2026\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:33', '2026-05-11 08:54:33'),
(27, 9, 'user', 'historique de mes emprunts', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:49', '2026-05-11 08:54:49'),
(28, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 19/05/2026\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:54:50', '2026-05-11 08:54:50'),
(29, 9, 'user', 'commet je scanne un livre', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:55:16', '2026-05-11 08:55:16'),
(30, 9, 'assistant', '📱 Scan QR :\n1. Ouvrez la page Scan depuis votre dashboard\n2. Autorisez la camera\n3. Vissez le code QR\n4. Infos + disponibilite du livre', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:55:16', '2026-05-11 08:55:16'),
(31, 9, 'user', 'donne moi le dernier livre dans le monde en réseau', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:55:35', '2026-05-11 08:55:35'),
(32, 9, 'assistant', '📚 Catalogue (14 livres) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:55:35', '2026-05-11 08:55:35'),
(33, 9, 'user', 'non pas de livres dans cette bibliothèque', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:55:57', '2026-05-11 08:55:57'),
(34, 9, 'user', 'ok', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:56:01', '2026-05-11 08:56:01'),
(35, 9, 'user', 'bon nuit', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 08:56:10', '2026-05-11 08:56:10'),
(36, 9, 'user', 'cherche un livre sur le php', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:00:37', '2026-05-11 09:00:37'),
(37, 9, 'assistant', 'Je n\'ai pas trouve de livre pour \"php\".\nEssayez : programmation, Python, SQL, reseau, base de donnees, algorithmique, HTML, CSS, UML, Java, JavaScript...', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:00:37', '2026-05-11 09:00:37'),
(38, 9, 'user', 'je veux le livre clean code', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:00', '2026-05-11 09:01:00'),
(39, 9, 'assistant', '📚 Resultats pour \"clean code\" :\n\n▸ Clean Code\n  Auteur : Robert C. Martin\n  Categorie : Programmation\n  Statut : ✅ Disponible (8)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:00', '2026-05-11 09:01:00'),
(40, 9, 'user', 'donne moi la liste de tous les livres', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:13', '2026-05-11 09:01:13'),
(41, 9, 'assistant', '📚 Catalogue (14 livres) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:13', '2026-05-11 09:01:13'),
(42, 9, 'user', 'quels sont les livres disponibles', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:28', '2026-05-11 09:01:28'),
(43, 9, 'assistant', '📚 Livres disponibles (13) :\n\n- Clean Code — Robert C. Martin (8 disp.)\n- Computer Networking: A Top-Down Approach — James Kurose (6 disp.)\n- Cybersecurity Essentials — Charles Brooks (15 disp.)\n- Database System Concepts — Abraham Silberschatz (16 disp.)\n- Discrete Mathematics and Its Applications — Kenneth Rosen (7 disp.)\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow — Aurélien Géron (6 disp.)\n- HTML and CSS: Design and Build Websites — Jon Duckett (1 disp.)\n- Laravel: Up & Running — Matt Stauffer (3 disp.)\n- Learning SQL — Alan Beaulieu (5 disp.)\n- Multimedia: Making It Work — Tay Vaughan (3 disp.)\n- Python Crash Course — Eric Matthes (1 disp.)\n- The Pragmatic Programmer — Andrew Hunt & David Thomas (1 disp.)\n- University Physics — Hugh D. Young (4 disp.)\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:28', '2026-05-11 09:01:28'),
(44, 9, 'user', 'je veux apprendre le sql', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:38', '2026-05-11 09:01:38'),
(45, 9, 'user', 'quel est le meilleur livre pour apprendre le réseau', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:57', '2026-05-11 09:01:57'),
(46, 9, 'assistant', '📚 Resultats pour \"meilleur apprendre eseau\" :\n\n▸ Computer Networking: A Top-Down Approach\n  Auteur : James Kurose\n  Categorie : Réseaux\n  Statut : ✅ Disponible (6)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:01:57', '2026-05-11 09:01:57'),
(47, 9, 'user', 'donne moi une recette de cuisine', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:02:09', '2026-05-11 09:02:09'),
(48, 9, 'user', 'bonjour', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:40', '2026-05-11 09:06:40'),
(49, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:40', '2026-05-11 09:06:40'),
(50, 9, 'user', 'salut', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:44', '2026-05-11 09:06:44'),
(51, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:44', '2026-05-11 09:06:44'),
(52, 9, 'user', 'aslema', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:48', '2026-05-11 09:06:48'),
(53, 9, 'assistant', 'Salut Nour Zagar ! Je suis votre assistant QRBooks. Posez-moi vos questions !', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:48', '2026-05-11 09:06:48'),
(54, 9, 'user', 'merci beaucoup', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:59', '2026-05-11 09:06:59'),
(55, 9, 'assistant', 'Avec plaisir ! N\'hesitez pas si vous avez d\'autres questions.', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:06:59', '2026-05-11 09:06:59'),
(56, 9, 'user', 'au revoir', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:04', '2026-05-11 09:07:04'),
(57, 9, 'user', 'aide', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:09', '2026-05-11 09:07:09'),
(58, 9, 'assistant', 'Voici ce que je peux faire :\n\n📚 Recherche de livres\n📖 Mes emprunts et retards\n📱 Scan QR\n📝 Proposer un livre\n📊 Statistiques\n🔒 Mot de passe\n👤 Mon profil', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:09', '2026-05-11 09:07:09'),
(59, 9, 'user', 'python', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:26', '2026-05-11 09:07:26'),
(60, 9, 'assistant', '📚 Resultats pour \"python\" :\n\n▸ Python Crash Course\n  Auteur : Eric Matthes\n  Categorie : Programmation\n  Statut : ✅ Disponible (1)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:26', '2026-05-11 09:07:26'),
(61, 9, 'user', 'laravel', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:32', '2026-05-11 09:07:32'),
(62, 9, 'assistant', '📚 Resultats pour \"laravel\" :\n\n▸ Laravel: Up & Running\n  Auteur : Matt Stauffer\n  Categorie : Informatique\n  Statut : ✅ Disponible (3)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:32', '2026-05-11 09:07:32'),
(63, 9, 'user', 'donne moi la liste de tout les livres', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:43', '2026-05-11 09:07:43'),
(64, 9, 'assistant', '📚 Catalogue (14 livres) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:43', '2026-05-11 09:07:43'),
(65, 9, 'user', 'affiche les catalogues', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:07:51', '2026-05-11 09:07:51'),
(66, 9, 'user', 'quel est le livre le plus populaire sur l\'intelligence artificielle ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:04', '2026-05-11 09:08:04'),
(67, 9, 'user', 'quels sont mes emprunts ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:21', '2026-05-11 09:08:21'),
(68, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 19/05/2026\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:21', '2026-05-11 09:08:21'),
(69, 9, 'user', 'quelles sont les pénalités pour un retard ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:34', '2026-05-11 09:08:34'),
(70, 9, 'assistant', 'Aucun livre en retard ! 🎉', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:34', '2026-05-11 09:08:34'),
(71, 9, 'user', 'qui suis je', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:42', '2026-05-11 09:08:42'),
(72, 9, 'assistant', '👤 Nour Zagar\nEmail : nour.zagar@isimg.tn\nRole : Student\nProgramme : Licence en Informatique\nNumero : 2024005\nStatut : Actif\nCree le : 15/02/2026', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:42', '2026-05-11 09:08:42'),
(73, 9, 'user', 'comment changer mon mot de passe ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:54', '2026-05-11 09:08:54'),
(74, 9, 'assistant', '🔒 Mot de passe oublie :\n1. Page connexion → Mot de passe oublie\n2. Entrez votre email\n3. Code a 6 chiffres envoye par email\n4. Nouveau mot de passe (min 8 caracteres)', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:08:54', '2026-05-11 09:08:54'),
(75, 9, 'user', 'je veux proposer un livre', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:09:11', '2026-05-11 09:09:11'),
(76, 9, 'assistant', '📝 Proposer un livre :\n1. Allez dans \'Proposer un livre\'\n2. Titre, auteur, categorie, justification\n3. Le bibliothecaire valide ou rejette', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:09:11', '2026-05-11 09:09:11'),
(77, 9, 'user', 'donne moi une recette de cuisine pour le couscous', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:09:44', '2026-05-11 09:09:44'),
(78, 9, 'user', 'quelle est la capitale de la Tunisie ?', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:10:02', '2026-05-11 09:10:02'),
(79, 9, 'user', 'quel est le livre le plus populaire sur l intelligence artificielle', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:00', '2026-05-11 09:18:00'),
(80, 9, 'user', 'donne moi une recette de cuisine pour le couscous', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:18', '2026-05-11 09:18:18'),
(81, 9, 'user', 'je veux apprendre le sql', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:27', '2026-05-11 09:18:27'),
(82, 9, 'user', 'au revoir', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:31', '2026-05-11 09:18:31'),
(83, 9, 'assistant', 'Au revoir ! Bonne journee ! 😊', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:31', '2026-05-11 09:18:31'),
(84, 9, 'user', 'python', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:38', '2026-05-11 09:18:38'),
(85, 9, 'assistant', '📚 Resultats pour \"python\" :\n\n▸ Python Crash Course\n  Auteur : Eric Matthes\n  Categorie : Programmation\n  Statut : ✅ Disponible (1)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:38', '2026-05-11 09:18:38'),
(86, 9, 'user', 'je veux des livres sur l histoire', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:51', '2026-05-11 09:18:51'),
(87, 9, 'assistant', 'Je n\'ai pas trouve de livre pour \"histoire\".\nEssayez : programmation, Python, SQL, reseau, base de donnees, algorithmique, HTML, CSS, UML, Java, JavaScript...', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:18:51', '2026-05-11 09:18:51'),
(88, 9, 'user', 'aide', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:12', '2026-05-11 09:19:12'),
(89, 9, 'assistant', 'Voici ce que je peux faire :\n\n📚 Recherche de livres\n📖 Mes emprunts et retards\n📱 Scan QR\n📝 Proposer un livre\n📊 Statistiques\n🔒 Mot de passe\n👤 Mon profil', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:12', '2026-05-11 09:19:12'),
(90, 9, 'user', 'comment changer mon mot de passe', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:22', '2026-05-11 09:19:22'),
(91, 9, 'assistant', '🔒 Mot de passe oublie :\n1. Page connexion → Mot de passe oublie\n2. Entrez votre email\n3. Code a 6 chiffres envoye par email\n4. Nouveau mot de passe (min 8 caracteres)', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:22', '2026-05-11 09:19:22'),
(92, 9, 'user', 'montre moi le tableau de bord', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:31', '2026-05-11 09:19:31'),
(93, 9, 'assistant', '🏛️ Dashboard student :\n📚 Catalogue | 📖 Emprunts | 📱 Scan | 📝 Proposer | 🔔 Retards | ⚙️ Parametres', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:31', '2026-05-11 09:19:31'),
(94, 9, 'user', 'catalogue', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:39', '2026-05-11 09:19:39'),
(95, 9, 'assistant', '📚 Catalogue (14 livres), Categories :\n- Autre : 1\n- Bases de données : 2\n- Informatique : 2\n- Intelligence artificielle : 1\n- Mathématiques : 1\n- Multimédia : 1\n- Physique : 1\n- Programmation : 3\n- Réseaux : 1\n- Sécurité informatique : 1\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:40', '2026-05-11 09:19:40'),
(96, 9, 'user', 'informatique', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:49', '2026-05-11 09:19:49'),
(97, 9, 'user', 'réseaux', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:57', '2026-05-11 09:19:57'),
(98, 9, 'assistant', '📚 Resultats pour \"eseaux\" :\n\n▸ Computer Networking: A Top-Down Approach\n  Auteur : James Kurose\n  Categorie : Réseaux\n  Statut : ✅ Disponible (6)\n\n', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:19:57', '2026-05-11 09:19:57'),
(99, 9, 'user', 'physique', 'sghLp6JviGXKufXE4f6WMsj9LCl5oyp0UkOoNhYy', '2026-05-11 09:20:02', '2026-05-11 09:20:02'),
(100, 9, 'user', 'bonjour', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:38:17', '2026-05-11 09:38:17'),
(101, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:38:17', '2026-05-11 09:38:17'),
(102, 9, 'user', 'bonjour', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:39:47', '2026-05-11 09:39:47'),
(103, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:39:48', '2026-05-11 09:39:48'),
(104, 9, 'user', 'bonjour', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:40:32', '2026-05-11 09:40:32'),
(105, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:40:32', '2026-05-11 09:40:32'),
(106, 9, 'user', 'bonjour', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:40:42', '2026-05-11 09:40:42'),
(107, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'Za0rpOKZN3Adu2fcrFoSsgkxIYrrfLkJRDlNkutS', '2026-05-11 09:40:42', '2026-05-11 09:40:42'),
(108, 9, 'user', 'salut', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:06', '2026-05-23 13:57:06'),
(109, 9, 'assistant', 'Bonjour Nour Zagar ! 😊 Comment puis-je vous aider aujourd\'hui ?', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:06', '2026-05-23 13:57:06'),
(110, 9, 'user', 'quels sont les livres disponibles', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:17', '2026-05-23 13:57:17'),
(111, 9, 'assistant', '📚 Livres disponibles (13) :\n\n- Clean Code — Robert C. Martin (8 disp.)\n- Computer Networking: A Top-Down Approach — James Kurose (6 disp.)\n- Cybersecurity Essentials — Charles Brooks (15 disp.)\n- Database System Concepts — Abraham Silberschatz (16 disp.)\n- Discrete Mathematics and Its Applications — Kenneth Rosen (7 disp.)\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow — Aurélien Géron (6 disp.)\n- HTML and CSS: Design and Build Websites — Jon Duckett (1 disp.)\n- Laravel: Up & Running — Matt Stauffer (3 disp.)\n- Learning SQL — Alan Beaulieu (5 disp.)\n- Multimedia: Making It Work — Tay Vaughan (3 disp.)\n- Python Crash Course — Eric Matthes (1 disp.)\n- The Pragmatic Programmer — Andrew Hunt & David Thomas (1 disp.)\n- University Physics — Hugh D. Young (4 disp.)\n', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:17', '2026-05-23 13:57:17'),
(112, 9, 'user', 'en réseau', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:23', '2026-05-23 13:57:23'),
(113, 9, 'user', 'quel est le dernier livre dans le monde en réseau', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 13:57:38', '2026-05-23 13:57:38'),
(114, 9, 'user', 'salut', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:06', '2026-05-23 14:04:06'),
(115, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:07', '2026-05-23 14:04:07'),
(116, 9, 'user', 'quels sont les livres diponibles en base de donnée', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:20', '2026-05-23 14:04:20'),
(117, 9, 'user', 'bonsoir', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:33', '2026-05-23 14:04:33'),
(118, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis la pour vous aider. Que voulez-vous savoir ?', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:34', '2026-05-23 14:04:34'),
(119, 9, 'user', 'les livres', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:38', '2026-05-23 14:04:38'),
(120, 9, 'user', 'les livres diponibles', '7Z5ZvO9176W7ThLOBTG8YYKCQA499OBly4mRaAn2', '2026-05-23 14:04:44', '2026-05-23 14:04:44'),
(121, 9, 'user', 'quels sont mes propositions', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:05:06', '2026-05-23 14:05:06'),
(122, 9, 'user', 'pourquoi', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:05:11', '2026-05-23 14:05:11'),
(123, 9, 'user', 'qu est ce que php', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:05:18', '2026-05-23 14:05:18'),
(124, 9, 'assistant', '📚 **ISIMG QRBooks** - Système de Gestion de Bibliothèque Universitaire\n\n🏫 **À propos :**\nQRBooks est la plateforme numérique de la bibliothèque de l\'ISIMG (Institut Supérieur d\'Informatique et de Multimédia de Gabès, Tunisie).\n\n⚙️ **Fonctionnalités principales :**\n• 📖 **Gestion des livres** : Catalogue complet avec recherche par titre, auteur, catégorie\n• 📱 **QR Codes** : Chaque livre possède un QR code unique pour un suivi simplifié\n• 🔄 **Emprunts** : Système de prêt avec durée de 14 jours, max 3 livres par étudiant\n• 🔔 **Notifications** : Alertes automatiques pour les retards et propositions\n• 📝 **Suggestions** : Les étudiants peuvent proposer de nouveaux livres\n• 📊 **Statistiques** : Tableaux de bord pour chaque rôle\n\n👥 **Rôles utilisateurs :**\n• **Étudiant** : Consulter le catalogue, emprunter, scanner des QR codes, proposer des livres\n• **Bibliothécaire** : Gérer les livres, emprunts, étudiants, suggestions et QR codes\n• **Administrateur** : Superviser tout le système, gérer les bibliothécaires et paramètres\n\n🌐 **Accès :**\nChaque utilisateur dispose d\'un dashboard personnalisé selon son rôle.\nLe système est accessible 24h/24 et 7j/7 pour les consultations en ligne.\n\n💡 **Besoin d\'aide ?**\nUtilisez le chatbot (moi 😊) pour toute question sur le site ou les fonctionnalités !', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:05:18', '2026-05-23 14:05:18'),
(125, 9, 'user', 'bonjour', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:08:34', '2026-05-23 14:08:34'),
(126, 9, 'assistant', 'Salut Nour Zagar ! Je suis votre assistant QRBooks. Posez-moi vos questions !', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:08:35', '2026-05-23 14:08:35'),
(127, 9, 'user', 'définition de php', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:08:41', '2026-05-23 14:08:41'),
(128, 9, 'user', 'mes livres en retard', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:08:51', '2026-05-23 14:08:51'),
(129, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 04/06/2026\n', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:08:51', '2026-05-23 14:08:51'),
(130, 9, 'user', 'liste des livre en intelligence artificielle', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:09:06', '2026-05-23 14:09:06'),
(131, 9, 'assistant', '📚 Catalogue (14 livres) :\n\n- Clean Code\n- Computer Networking: A Top-Down Approach\n- Cybersecurity Essentials\n- Database System Concepts\n- Discrete Mathematics and Its Applications\n- Grammaire progressive du français\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow\n- HTML and CSS: Design and Build Websites\n- Laravel: Up & Running\n- Learning SQL\n- Multimedia: Making It Work\n- Python Crash Course\n- The Pragmatic Programmer\n- University Physics\n', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:09:06', '2026-05-23 14:09:06'),
(132, 9, 'user', 'connaissez vous http', 'ihNGS9er2o7keOG0XHItifHjlhJs7EYLYOrddq2w', '2026-05-23 14:09:24', '2026-05-23 14:09:24'),
(133, 14, 'user', 'salut', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:10:52', '2026-05-23 14:10:52'),
(134, 14, 'assistant', 'Bonjouuuur sami ben salem ! Je suis la pour vous aider. Que voulez-vous savoir ?', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:10:52', '2026-05-23 14:10:52'),
(135, 14, 'user', 'les livres disponibles', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:11:00', '2026-05-23 14:11:00'),
(136, 14, 'assistant', '📚 Livres disponibles (13) :\n\n- Clean Code — Robert C. Martin (8 disp.)\n- Computer Networking: A Top-Down Approach — James Kurose (6 disp.)\n- Cybersecurity Essentials — Charles Brooks (15 disp.)\n- Database System Concepts — Abraham Silberschatz (16 disp.)\n- Discrete Mathematics and Its Applications — Kenneth Rosen (7 disp.)\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow — Aurélien Géron (6 disp.)\n- HTML and CSS: Design and Build Websites — Jon Duckett (1 disp.)\n- Laravel: Up & Running — Matt Stauffer (3 disp.)\n- Learning SQL — Alan Beaulieu (5 disp.)\n- Multimedia: Making It Work — Tay Vaughan (3 disp.)\n- Python Crash Course — Eric Matthes (1 disp.)\n- The Pragmatic Programmer — Andrew Hunt & David Thomas (1 disp.)\n- University Physics — Hugh D. Young (4 disp.)\n', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:11:01', '2026-05-23 14:11:01'),
(137, 14, 'user', 'définition de php', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:11:08', '2026-05-23 14:11:08'),
(138, 14, 'user', 'salut', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:14:51', '2026-05-23 14:14:51'),
(139, 14, 'assistant', 'Salut sami ben salem ! Je suis votre assistant QRBooks. Posez-moi vos questions !', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:14:52', '2026-05-23 14:14:52'),
(140, 14, 'user', 'définition de php', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:15:01', '2026-05-23 14:15:01'),
(141, 14, 'user', 'pourquoi', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:15:06', '2026-05-23 14:15:06'),
(142, 14, 'user', 'total livres', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:15:13', '2026-05-23 14:15:13'),
(143, 14, 'user', 'liste des étudiants', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:15:22', '2026-05-23 14:15:22'),
(144, 14, 'user', 'aaslema', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:09', '2026-05-23 14:22:09'),
(145, 14, 'user', 'salut', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:14', '2026-05-23 14:22:14'),
(146, 14, 'assistant', 'Bonjour sami ben salem ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:14', '2026-05-23 14:22:14'),
(147, 14, 'user', 'je veux voir les livres diponibles', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:29', '2026-05-23 14:22:29'),
(148, 14, 'user', 'les livres non disponibles', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:36', '2026-05-23 14:22:36'),
(149, 14, 'assistant', '📚 Livres disponibles (13) :\n\n- Clean Code — Robert C. Martin (8 disp.)\n- Computer Networking: A Top-Down Approach — James Kurose (6 disp.)\n- Cybersecurity Essentials — Charles Brooks (15 disp.)\n- Database System Concepts — Abraham Silberschatz (16 disp.)\n- Discrete Mathematics and Its Applications — Kenneth Rosen (7 disp.)\n- Hands-On Machine Learning with Scikit-Learn & TensorFlow — Aurélien Géron (6 disp.)\n- HTML and CSS: Design and Build Websites — Jon Duckett (1 disp.)\n- Laravel: Up & Running — Matt Stauffer (3 disp.)\n- Learning SQL — Alan Beaulieu (5 disp.)\n- Multimedia: Making It Work — Tay Vaughan (3 disp.)\n- Python Crash Course — Eric Matthes (1 disp.)\n- The Pragmatic Programmer — Andrew Hunt & David Thomas (1 disp.)\n- University Physics — Hugh D. Young (4 disp.)\n', 'NvyPi3SPJKCZt2omUqwsKowKhi2Q3UVEv3bs2DVF', '2026-05-23 14:22:36', '2026-05-23 14:22:36'),
(150, 14, 'user', 'salut', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:48:49', '2026-05-23 15:48:49'),
(151, 14, 'assistant', 'Bonjour sami ben salem ! 😊 Comment puis-je vous aider aujourd\'hui ?', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:48:49', '2026-05-23 15:48:49'),
(152, 14, 'user', 'les livres diponibles', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:48:55', '2026-05-23 15:48:55'),
(153, 14, 'user', 'aide', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:49:02', '2026-05-23 15:49:02'),
(154, 14, 'assistant', 'Voici ce que je peux faire :\n\n📚 Gestion des livres\n📖 Emprunts et retours\n👥 Etudiants\n📝 Suggestions\n🖨️ QR Codes\n📊 Statistiques\n🔄 Retards', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:49:02', '2026-05-23 15:49:02'),
(155, 14, 'user', 'etudiants', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:49:08', '2026-05-23 15:49:08'),
(156, 14, 'user', 'liste des étudiants', 'S3D6bdxAJzbAQ7LwqA7NQKyGeSnnbHUAzwfZ6yVx', '2026-05-23 15:49:18', '2026-05-23 15:49:18'),
(157, 9, 'user', 'bonjour', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:09', '2026-05-23 16:02:09'),
(158, 9, 'assistant', 'Bonjouuuur Nour Zagar ! Je suis là pour vous aider. Que voulez-vous savoir ?', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:09', '2026-05-23 16:02:09'),
(159, 9, 'user', 'livre python', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:20', '2026-05-23 16:02:20'),
(160, 9, 'assistant', '📚 Résultats pour \"python\" :\n\n▸ Python Crash Course\n  Auteur : Eric Matthes\n  Catégorie : Programmation\n  Statut : ✅ Disponible (1)\n\n', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:22', '2026-05-23 16:02:22'),
(161, 9, 'user', 'mes livres en retard', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:30', '2026-05-23 16:02:30'),
(162, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 04/06/2026\n', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:35', '2026-05-23 16:02:35'),
(163, 9, 'user', 'mes emprunts actifs', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:43', '2026-05-23 16:02:43'),
(164, 9, 'assistant', '📖 Vos emprunts (1) :\n\n- University Physics : ✅ Retour avant le 04/06/2026\n', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:47', '2026-05-23 16:02:47'),
(165, 9, 'user', 'livre informatique', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:02:55', '2026-05-23 16:02:55'),
(166, 9, 'assistant', '📚 Résultats pour \"informatique\" :\n\n▸ Cybersecurity Essentials\n  Auteur : Charles Brooks\n  Catégorie : Sécurité informatique\n  Statut : ✅ Disponible (15)\n\n▸ HTML and CSS: Design and Build Websites\n  Auteur : Jon Duckett\n  Catégorie : Informatique\n  Statut : ✅ Disponible (1)\n\n▸ Laravel: Up & Running\n  Auteur : Matt Stauffer\n  Catégorie : Informatique\n  Statut : ✅ Disponible (3)\n\n', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:03:03', '2026-05-23 16:03:03'),
(167, 9, 'user', 'livres disponibles', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:03:17', '2026-05-23 16:03:17'),
(168, 9, 'assistant', 'Je suis là pour vous aider avec la bibliothèque. Demandez-moi :\n- \'livres sur Python\'\n- \'mes emprunts\'\n- \'livres disponibles\'\n- \'comment emprunter\'\n- \'statistiques\'', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:03:18', '2026-05-23 16:03:18'),
(169, 9, 'user', 'liste des livres disponibles', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:03:33', '2026-05-23 16:03:33'),
(170, 9, 'assistant', 'Je suis là pour vous aider avec la bibliothèque. Demandez-moi :\n- \'livres sur Python\'\n- \'mes emprunts\'\n- \'livres disponibles\'\n- \'comment emprunter\'\n- \'statistiques\'', '8918Q5sWmSNy0s59G9iLiCJzIx8CWGhgMvAFcRS6', '2026-05-23 16:03:34', '2026-05-23 16:03:34');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_02_15_211913_create_students_list_table', 1),
(6, '2026_02_15_211926_add_verification_fields_to_users_table', 1),
(7, '2026_02_15_214003_create_users_table', 1),
(8, '2026_02_18_180427_create_books_table', 2),
(9, '2026_02_18_181024_create_borrows_table', 2),
(10, '2026_02_25_220532_create_book_suggestions_table', 3),
(11, '2026_04_02_204154_add_librarian_id_to_borrows_table', 4),
(12, '2026_04_25_122639_create_notifications_table', 5),
(13, '2026_05_10_000001_create_password_reset_codes_table', 6),
(14, '2026_05_10_000002_create_chat_histories_table', 7),
(15, '2026_05_11_114803_create_book_favorites_table', 8),
(16, '2026_05_21_000001_create_borrow_requests_table', 9),
(17, '2026_05_31_000001_add_mobile_fields_to_book_suggestions_table', 10),
(18, '2026_05_31_162200_change_reason_column_to_text_on_book_suggestions_table', 11);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 14, 'borrow_request', 'Nouvelle demande d\'emprunt', 'Nour Zagar demande le livre \"Clean Code\".', 0, '2026-05-21 11:44:44', '2026-05-21 11:44:44'),
(2, 15, 'borrow_request', 'Nouvelle demande d\'emprunt', 'Nour Zagar demande le livre \"Clean Code\".', 0, '2026-05-21 11:44:44', '2026-05-21 11:44:44'),
(3, 16, 'borrow_request', 'Nouvelle demande d\'emprunt', 'Nour Zagar demande le livre \"Clean Code\".', 0, '2026-05-21 11:44:44', '2026-05-21 11:44:44'),
(4, 9, 'suggestion_approved', 'Proposition acceptee', 'Votre proposition \"A Modern Approach\" a ete acceptee.', 0, '2026-05-31 14:24:52', '2026-05-31 14:24:52');

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_codes`
--

CREATE TABLE `password_reset_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `code` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 28, 'mobile-app', 'b294d2966b693ce3d1363baf82e44611c891b0017fc544e8206090e863e9bc66', '[\"*\"]', NULL, NULL, '2026-04-08 14:39:23', '2026-04-08 14:39:23'),
(2, 'App\\Models\\User', 28, 'mobile-app', 'd8e7923747d173b0931cdf3db6aedee14c274275851cf0688a6cce4059e013b6', '[\"*\"]', NULL, NULL, '2026-04-08 14:41:42', '2026-04-08 14:41:42'),
(3, 'App\\Models\\User', 30, 'mobile-app', '6094cd5984b4f6c767937049a75ee3cf779ed60b09bc54c138fba5370b2645c4', '[\"*\"]', NULL, NULL, '2026-04-12 16:11:31', '2026-04-12 16:11:31'),
(4, 'App\\Models\\User', 30, 'mobile-app', 'f851c1ea6432f4282a5050010ec34ae4380107e678b67a8b6bca37427e8d53e7', '[\"*\"]', NULL, NULL, '2026-04-12 16:19:45', '2026-04-12 16:19:45'),
(5, 'App\\Models\\User', 30, 'mobile-app', '9f49e23c970495b5ce76cb2750f915463409eeb669407c6d181ce68851d70177', '[\"*\"]', NULL, NULL, '2026-04-13 17:53:46', '2026-04-13 17:53:46'),
(6, 'App\\Models\\User', 30, 'mobile-app', 'b8ceef007793c01bea94a69a7b33041f9fa57e159db814c9170ecd2609fc5173', '[\"*\"]', NULL, NULL, '2026-04-13 17:53:46', '2026-04-13 17:53:46'),
(7, 'App\\Models\\User', 30, 'mobile-app', '1c8e9688edda0d4b710a56c92f8ccdb9d48704ce6a39b6b41f534633846f4e17', '[\"*\"]', '2026-04-13 17:54:34', NULL, '2026-04-13 17:54:04', '2026-04-13 17:54:34'),
(8, 'App\\Models\\User', 30, 'mobile-app', 'd340c3c06f9d622e9a0b0155517a8e70e4215ae350f6c0c32e2842030134e2e6', '[\"*\"]', '2026-04-13 18:20:40', NULL, '2026-04-13 18:20:24', '2026-04-13 18:20:40'),
(9, 'App\\Models\\User', 30, 'mobile-app', 'bc23f8f90992fb20b27a669eed86d1e237efc958f6ca439706b58c7a84692c21', '[\"*\"]', NULL, NULL, '2026-04-15 18:59:28', '2026-04-15 18:59:28'),
(10, 'App\\Models\\User', 30, 'mobile-app', '064afde9c63ec5fedcc44312606549f9075d5f220c4b898a440ce87beb5087eb', '[\"*\"]', '2026-04-15 19:00:30', NULL, '2026-04-15 18:59:43', '2026-04-15 19:00:30'),
(11, 'App\\Models\\User', 30, 'mobile-app', 'de50718f08383c1c3c44d7dd49230bedae56c986aa41ba48c04b8d73fb34af86', '[\"*\"]', '2026-04-15 19:46:17', NULL, '2026-04-15 19:46:15', '2026-04-15 19:46:17'),
(12, 'App\\Models\\User', 30, 'mobile-app', 'dc003e64772e501b002ff8f4e04e50e739b35d3cee30febd01cd5cf6bb5a45b4', '[\"*\"]', NULL, NULL, '2026-04-16 18:25:31', '2026-04-16 18:25:31'),
(13, 'App\\Models\\User', 30, 'mobile-app', '11ca3e3de1d93017bd398910083c125b6cc7a11286355192d66fb197ffba3e2b', '[\"*\"]', NULL, NULL, '2026-04-18 12:28:59', '2026-04-18 12:28:59'),
(15, 'App\\Models\\User', 1, 'mobile-app', 'eb1874d388bdf02ed43782e6b5ceebf07b0b31d19ed072b9ae50cb9e6f05ba38', '[\"*\"]', NULL, NULL, '2026-04-22 16:07:29', '2026-04-22 16:07:29'),
(16, 'App\\Models\\User', 1, 'mobile-app', 'e6eaad7b0f26a9b41e958f4b14f283926bec7916b36674dc20ce794a0809d6ab', '[\"*\"]', NULL, NULL, '2026-04-22 16:14:10', '2026-04-22 16:14:10'),
(20, 'App\\Models\\User', 21, 'mobile-app', '140e710c070ecc71fc3f30f6dc2a96b78b91e946eafd62205d0e89a348854210', '[\"*\"]', '2026-04-22 16:56:07', NULL, '2026-04-22 16:53:02', '2026-04-22 16:56:07'),
(28, 'App\\Models\\User', 21, 'mobile-app', '8ffc7a1340f185c3ed57b9a9678d5d5ad3e30b9fdca83e99998844c6af5bcfe8', '[\"*\"]', '2026-04-22 18:48:58', NULL, '2026-04-22 18:48:46', '2026-04-22 18:48:58'),
(34, 'App\\Models\\User', 9, 'mobile-app', 'ab0f6ac3edd400c4d6fa70285c3c5f8eb3bcdfd587775e714d14711671111a0c', '[\"*\"]', '2026-05-08 07:21:30', NULL, '2026-05-08 07:11:55', '2026-05-08 07:21:30'),
(37, 'App\\Models\\User', 9, 'mobile-app', 'db36b9f9a86cefe26ee8dc15b20cfb135cb361c8a95af673c8b075a4f1d08461', '[\"*\"]', '2026-05-31 08:48:18', NULL, '2026-05-31 08:47:49', '2026-05-31 08:48:18'),
(41, 'App\\Models\\User', 9, 'mobile-app', 'cfac7f7a8d17491febd6a36048239dc818ef40e1a324ba00e1a1e84ce29e8929', '[\"*\"]', '2026-05-31 11:04:53', NULL, '2026-05-31 11:04:50', '2026-05-31 11:04:53'),
(42, 'App\\Models\\User', 9, 'mobile-app', 'cb5b95828d0da6e914c8c3fa5f9a536390e64614b0f69e644cdd327a2c24032e', '[\"*\"]', '2026-05-31 11:45:23', NULL, '2026-05-31 11:22:57', '2026-05-31 11:45:23'),
(44, 'App\\Models\\User', 9, 'mobile-app', '1c64ad84fc229609845651bcbf0a9f51818aa3cdf52aa6ced6d01f5befb31de1', '[\"*\"]', '2026-05-31 12:06:51', NULL, '2026-05-31 12:03:09', '2026-05-31 12:06:51'),
(45, 'App\\Models\\User', 9, 'mobile-app', '73c485b8f4bfa6cd53eb3f0e116c0f415e1a6b8b2712027486a6ff0b8e7570ca', '[\"*\"]', '2026-05-31 12:14:04', NULL, '2026-05-31 12:07:13', '2026-05-31 12:14:04'),
(46, 'App\\Models\\User', 9, 'mobile-app', '0e3e8d900e0cfacc1a7f4efa426e2dbdcda88260bed02f447639491272f2f3d7', '[\"*\"]', '2026-05-31 13:54:29', NULL, '2026-05-31 13:54:14', '2026-05-31 13:54:29'),
(47, 'App\\Models\\User', 9, 'mobile-app', 'bb9f9ad9a850d7f1b960d9241b4c3456e671e22e1e2238976f88c8da09a2ced5', '[\"*\"]', '2026-05-31 14:18:16', NULL, '2026-05-31 14:12:46', '2026-05-31 14:18:16'),
(48, 'App\\Models\\User', 9, 'mobile-app', 'dc6815276c341962c7348d7e659ef39b8958735c1572a45a75e7314475b6e986', '[\"*\"]', '2026-05-31 14:29:22', NULL, '2026-05-31 14:29:15', '2026-05-31 14:29:22');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8NPkPBQnqbf7WMD9IpsvFyZuSWOl8raBiQy8bs74', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid09CdDZKd0NNdFhreEZndGJUVXF3YktOR1M4dnI4OHhNc0hVT1RNbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780494513),
('8z1utrX1YhS2f9s5SEnfpX9Qu6xKbluEZyHGM1ym', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicTVEY0c3cFZUWENTa3hUeXFCUXA2TERWR2QxSlp6MmtUSGdxNkNGYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780494540),
('eScDiBXrvG8gIkDN9lnC30SrczWxeDgMWgDxtvEf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjlMc3drY3ZzMHlBY1BYWkFDcWRmWHJYckdoV0tpYU9WM0s4a0p6TyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780494542),
('KrjsHAtVcafkDQzWtJHVDk3PXFk92zYqE7oQpVfD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidzFZdXhobmxPWnRBNEM3cmZRWnBWVHVUdjFkSk8xY0FXU3BwelVYUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1780495730),
('w3hRQgSCfJiXjQmAsKqAKGCFSRwlXMjzui4Q55zA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibklRbFBCMW9mREk3a1Z0WGpac1NyRFNob0FqR0U5Y2NLN1Juclo1MSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780494543),
('ZPuhOCx9tgMDE2aTkNDoyaotD1IbqJCkFUnXR35u', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWWVzME1uSVdtODNHTkdvWFE2c3Rvck90SVhDVjVuOFVHUHVjTHpydyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780676113);

-- --------------------------------------------------------

--
-- Structure de la table `students_list`
--

CREATE TABLE `students_list` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_number` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `is_registered` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `students_list`
--

INSERT INTO `students_list` (`id`, `student_number`, `full_name`, `email`, `program`, `is_registered`, `created_at`, `updated_at`) VALUES
(1, '2024001', 'Mohamed Ben Ali', 'mohamed.benali@isimg.tn', 'Licence en Sciences de l\'Informatique', 0, '2026-02-15 21:41:00', '2026-02-15 21:41:00'),
(2, '2024002', 'Sarra Trabelsi', 'sarra.trabelsi@isimg.tn', 'Licence en Sciences de l\'Informatique', 0, '2026-02-15 21:41:01', '2026-02-15 21:41:01'),
(3, '2024003', 'Ahmed Kallel', 'ahmed.kallel@isimg.tn', 'Licence en Sciences de l\'Informatique', 0, '2026-02-15 21:41:01', '2026-02-15 21:41:01'),
(4, '2024004', 'Leila Mansouri', 'leila.mansouri@isimg.tn', 'Licence en Sciences de l\'Informatique', 0, '2026-02-15 21:41:01', '2026-02-15 21:41:01'),
(5, '2024017', 'Nour Zagar', 'nour.zagar@isimg.tn', 'Licence en Sciences de l\'Informatique', 0, '2026-02-15 21:41:02', '2026-02-15 21:41:02'),
(6, '2024005', 'Omar Gharbi', 'omar.gharbi@isimg.tn', 'Licence en Ingénierie des Systèmes Informatiques (IoT)', 0, '2026-02-15 21:41:02', '2026-02-15 21:41:02'),
(7, '2024006', 'Nour Cherif', 'nour.cherif@isimg.tn', 'Licence en Ingénierie des Systèmes Informatiques (IoT)', 0, '2026-02-15 21:41:02', '2026-02-15 21:41:02'),
(8, '2024007', 'Youssef Brahim', 'youssef.brahim@isimg.tn', 'Licence en Ingénierie des Systèmes Informatiques (IoT)', 0, '2026-02-15 21:41:02', '2026-02-15 21:41:02'),
(9, '2024008', 'Mariem Saidi', 'mariem.saidi@isimg.tn', 'Licence en Ingénierie des Systèmes Informatiques (IoT)', 0, '2026-02-15 21:41:03', '2026-02-15 21:41:03'),
(10, '2024009', 'Karim Jabri', 'karim.jabri@isimg.tn', 'Licence en Technologies de l\'Information et des Télécommunications', 0, '2026-02-15 21:41:03', '2026-02-15 21:41:03'),
(11, '2024010', 'Fatma Zouari', 'fatma.zouari@isimg.tn', 'Licence en Technologies de l\'Information et des Télécommunications', 1, '2026-02-15 21:41:03', '2026-02-15 21:41:03'),
(12, '2024011', 'Ali Haddad', 'ali.haddad@isimg.tn', 'Licence en Technologies de l\'Information et des Télécommunications', 0, '2026-02-15 21:41:04', '2026-02-15 21:41:04'),
(13, '2024012', 'Salma Ben Jaafar', 'salma.benjaafar@isimg.tn', 'Licence en Technologies de l\'Information et des Télécommunications', 1, '2026-02-15 21:41:04', '2026-02-15 21:41:04'),
(14, '2024013', 'Hamza Miled', 'hamza.miled@isimg.tn', 'Licence en Art et Médiation', 0, '2026-02-15 21:41:04', '2026-02-15 21:41:04'),
(15, '2024014', 'Rania Khemakhem', 'rania.khemakhem@isimg.tn', 'Licence en Art et Médiation', 1, '2026-02-15 21:41:04', '2026-02-15 21:41:04'),
(16, '2024015', 'Taha Ben Ahmed', 'taha.benahmed@isimg.tn', 'Licence en Art et Médiation', 1, '2026-02-15 21:41:05', '2026-02-15 21:41:05'),
(17, '2024016', 'Emna Gharbi', 'emna.gharbi@isimg.tn', 'Licence en Art et Médiation', 1, '2026-02-15 21:41:05', '2026-02-15 21:41:05'),
(18, '2023001', 'Walid Karray', 'walid.karray@isimg.tn', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 1, '2026-02-15 21:41:05', '2026-02-15 21:41:05'),
(19, '2023002', 'Hajer Bensalem', 'hajer.bensalem@isimg.tn', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 1, '2026-02-15 21:41:06', '2026-02-15 21:41:06'),
(20, '2023003', 'Anis Ben Romdhane', 'anis.benromdhane@isimg.tn', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 1, '2026-02-15 21:41:06', '2026-02-15 21:41:06'),
(21, '2023004', 'Dorsaf Chaari', 'dorsaf.chaari@isimg.tn', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 1, '2026-02-15 21:41:07', '2026-02-15 21:41:07'),
(22, '2023005', 'Bilel Ben Moussa', 'bilel.benmoussa@isimg.tn', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 1, '2026-02-15 21:41:07', '2026-02-15 21:41:07'),
(23, '2023006', 'Ikram Ben Ali', 'ikram.benali@isimg.tn', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 1, '2026-02-15 21:41:07', '2026-02-15 21:41:07'),
(24, '2023007', 'Mahdi Ben Said', 'mahdi.bensaid@isimg.tn', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 1, '2026-02-15 21:41:07', '2026-02-15 21:41:07'),
(25, '2023008', 'Nourhene Frikha', 'nourhene.frikha@isimg.tn', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 1, '2026-02-15 21:41:07', '2026-02-15 21:41:07'),
(26, '2022001', 'Sami Ben Othman', 'sami.benothman@isimg.tn', 'Génie Logiciel et Systèmes d\'Information', 0, '2026-02-15 21:41:08', '2026-02-15 21:41:08'),
(27, '2022002', 'Eya Ben Amor', 'eya.benamor@isimg.tn', 'Génie Logiciel et Systèmes d\'Information', 0, '2026-02-15 21:41:08', '2026-02-15 21:41:08'),
(28, '2022003', 'Firas Jaziri', 'firas.jaziri@isimg.tn', 'Génie Logiciel et Systèmes d\'Information', 0, '2026-02-15 21:41:08', '2026-02-15 21:41:08'),
(29, '2022004', 'Rim Karray', 'rim.karray@isimg.tn', 'Génie Logiciel et Systèmes d\'Information', 0, '2026-02-15 21:41:08', '2026-02-15 21:41:08'),
(30, '2022005', 'Moez Ben Said', 'moez.bensaid@isimg.tn', 'Systèmes Embarqués & IoT', 0, '2026-02-15 21:41:09', '2026-02-15 21:41:09'),
(31, '2022006', 'Sarra Gharbi', 'sarra.gharbi@isimg.tn', 'Systèmes Embarqués & IoT', 0, '2026-02-15 21:41:09', '2026-02-15 21:41:09'),
(32, '2022007', 'Youssef Trabelsi', 'youssef.trabelsi@isimg.tn', 'Systèmes Embarqués & IoT', 0, '2026-02-15 21:41:09', '2026-02-15 21:41:09'),
(33, '2022008', 'Emna Mansouri', 'emna.mansouri@isimg.tn', 'Systèmes Embarqués & IoT', 0, '2026-02-15 21:41:09', '2026-02-15 21:41:09');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `student_number` varchar(255) DEFAULT NULL,
  `program` varchar(255) DEFAULT NULL,
  `role` enum('admin','librarian','student') NOT NULL DEFAULT 'student',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `code_expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `student_number`, `program`, `role`, `email_verified_at`, `verification_code`, `code_expires_at`, `is_active`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mohamed Ben Ali', 'mohamed.benali@isimg.tn', '2024001', 'Licence en Informatique', 'student', '2026-02-15 22:00:00', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 21:43:12', '2026-04-22 10:25:45'),
(2, 'Sarra Trabelsi', 'sarra.trabelsi@isimg.tn', '2024002', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 21:48:05', '2026-04-22 10:25:45'),
(5, 'Administrateur ISIMG', 'admin@isimg.tn', NULL, NULL, 'admin', '2026-02-15 22:00:00', NULL, NULL, 1, '$2y$12$TxQS2xGE4nhTtiZ/dZgNNOc6YAYR4uK7Xk9rYhHgBL02ACbWh9WiK', NULL, '2026-02-15 22:00:00', '2026-02-15 22:00:00'),
(7, 'Ahmed Kallel', 'ahmed.kallel@isimg.tn', '2024003', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 22:14:04', '2026-04-22 10:25:45'),
(8, 'Leila Mansouri', 'leila.mansouri@isimg.tn', '2024004', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 22:17:52', '2026-04-22 10:25:45'),
(9, 'Nour Zagar', 'nour.zagar@isimg.tn', '2024005', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$4w8atP.jPu3QKKSP.vzbs.PoZ9EpquTPMwEPSOPtHZg0YiOtQ.H4i', NULL, '2026-02-15 22:20:45', '2026-05-10 13:20:20'),
(10, 'Omar Gharbi', 'omar.gharbi@isimg.tn', '2024006', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 22:22:39', '2026-04-22 10:25:45'),
(11, 'Nour Cherif', 'nour.cherif@isimg.tn', '2024007', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-15 22:25:37', '2026-04-22 10:25:45'),
(12, 'Youssef Brahim', 'youssef.brahim@isimg.tn', '2024008', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-16 10:28:19', '2026-04-22 10:25:45'),
(13, 'Mariem Saidi', 'mariem.saidi@isimg.tn', '2024009', 'Licence en Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-02-16 10:34:58', '2026-04-22 10:25:45'),
(14, 'sami ben salem', 'samibensalem@isimg.tn', NULL, NULL, 'librarian', NULL, NULL, NULL, 1, '$2y$12$LebzBNx6iZiUQCtcsU9XKOGmed.rmmdwjohCR5YBJliU59h6xol3C', NULL, '2026-04-02 06:52:43', '2026-04-02 06:52:43'),
(15, 'leila ben amor', 'leilabenamor@isimg.tn', NULL, NULL, 'librarian', NULL, NULL, NULL, 1, '$2y$12$N2wYTIcNf6Sc1gLjbmIBq.kL6KtxS4fsFriwuIGGUvGtdiqwifQc2', NULL, '2026-04-02 06:53:29', '2026-05-30 15:18:34'),
(16, 'sihem nouri', 'sihemnouri@isimg.tn', NULL, NULL, 'librarian', NULL, NULL, NULL, 1, '$2y$12$V9RBeVx0RBFHSj8R8bUUXuzjsqpkAeuMWoyIv8IbYwumEGwujLTlm', NULL, '2026-04-02 06:54:19', '2026-05-08 07:38:26'),
(17, 'Nourhene Frikha', 'nourhene.frikha@isimg.tn', '2023008', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 'student', '2026-04-02 07:27:38', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 07:27:38', '2026-04-22 10:25:45'),
(18, 'Mahdi Ben Said', 'mahdi.bensaid@isimg.tn', '2023007', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 'student', '2026-04-02 07:59:33', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 07:59:33', '2026-04-22 10:25:45'),
(19, 'Ikram Ben Ali', 'ikram.benali@isimg.tn', '2023006', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 'student', '2026-04-02 08:00:14', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:00:14', '2026-04-22 10:25:45'),
(20, 'Bilel Ben Moussa', 'bilel.benmoussa@isimg.tn', '2023005', 'Mastère Professionnel en Sécurité des Systèmes Informatiques', 'student', '2026-04-02 08:00:47', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:00:47', '2026-04-22 10:25:45'),
(21, 'Dorsaf Chaari', 'dorsaf.chaari@isimg.tn', '2023004', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 'student', '2026-04-02 08:01:27', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:01:27', '2026-04-22 10:25:45'),
(22, 'Anis Ben Romdhane', 'anis.benromdhane@isimg.tn', '2023003', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 'student', '2026-04-02 08:05:58', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:05:58', '2026-04-22 10:25:45'),
(23, 'Hajer Bensalem', 'hajer.bensalem@isimg.tn', '2023002', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 'student', '2026-04-02 08:06:40', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:06:40', '2026-04-22 10:25:45'),
(24, 'Walid Karray', 'walid.karray@isimg.tn', '2023001', 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia', 'student', '2026-04-02 08:07:31', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:07:31', '2026-04-22 10:25:45'),
(25, 'Emna Gharbi', 'emna.gharbi@isimg.tn', '2024016', 'Licence en Art et Médiation', 'student', '2026-04-02 08:07:58', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:07:58', '2026-04-22 10:25:45'),
(26, 'Taha Ben Ahmed', 'taha.benahmed@isimg.tn', '2024015', 'Licence en Art et Médiation', 'student', '2026-04-02 08:08:26', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:08:26', '2026-04-22 10:25:45'),
(27, 'Rania Khemakhem', 'rania.khemakhem@isimg.tn', '2024014', 'Licence en Art et Médiation', 'student', '2026-04-02 08:09:08', NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-02 08:09:08', '2026-04-22 10:25:45'),
(28, 'Test Étudiant', 'test@student.com', '20240001', 'L3 Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-08 14:39:23', '2026-04-22 10:25:45'),
(29, 'Test Mobile', 'mobile@test.com', '20240999', 'L3 Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, NULL, '2026-04-22 10:25:45'),
(30, 'Test Mobile 2', 'mobile2@test.com', '2020888', 'L3 Informatique', 'student', NULL, NULL, NULL, 1, '$2y$12$avYi5po7JQJXgCZ44Ce6Our0uc2GRi7IA8N2qDrKgTaiSn7wyEjY.', NULL, '2026-04-12 16:11:31', '2026-04-22 10:25:45'),
(31, 'Salma Ben Jaafar', 'salma.benjaafar@isimg.tn', '2024012', 'Licence en Technologies de l\'Information et des Télécommunications', 'student', NULL, NULL, NULL, 0, '$2y$12$znLVSUHLYleXBla8EOuqAuZcKbzB2FY0PN7z29CZUlhzDsxL5Rlz6', NULL, '2026-04-24 07:51:52', '2026-05-20 09:30:25'),
(32, 'Fatma Zouari', 'fatma.zouari@isimg.tn', '2024010', 'Licence en Technologies de l\'Information et des Télécommunications', 'student', NULL, NULL, NULL, 1, '$2y$12$GHUxHndtI7eEL7vcmYXUluxdgDINXNMbIrhAmO/lWlk180OdPnMua', NULL, '2026-05-07 07:26:38', '2026-05-07 07:26:38');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`),
  ADD UNIQUE KEY `books_qr_code_unique` (`qr_code`);

--
-- Index pour la table `book_favorites`
--
ALTER TABLE `book_favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `book_favorites_user_id_book_id_unique` (`user_id`,`book_id`),
  ADD KEY `book_favorites_book_id_foreign` (`book_id`);

--
-- Index pour la table `book_suggestions`
--
ALTER TABLE `book_suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_suggestions_user_id_foreign` (`user_id`);

--
-- Index pour la table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrows_user_id_foreign` (`user_id`),
  ADD KEY `borrows_book_id_foreign` (`book_id`),
  ADD KEY `borrows_librarian_id_foreign` (`librarian_id`);

--
-- Index pour la table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrow_requests_book_id_foreign` (`book_id`),
  ADD KEY `borrow_requests_processed_by_foreign` (`processed_by`),
  ADD KEY `borrow_requests_borrow_id_foreign` (`borrow_id`),
  ADD KEY `borrow_requests_user_id_book_id_status_index` (`user_id`,`book_id`,`status`);

--
-- Index pour la table `chat_histories`
--
ALTER TABLE `chat_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_histories_user_id_foreign` (`user_id`),
  ADD KEY `chat_histories_session_id_index` (`session_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Index pour la table `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_reset_codes_email_index` (`email`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `students_list`
--
ALTER TABLE `students_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_list_student_number_unique` (`student_number`),
  ADD UNIQUE KEY `students_list_email_unique` (`email`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_student_number_unique` (`student_number`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `book_favorites`
--
ALTER TABLE `book_favorites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `book_suggestions`
--
ALTER TABLE `book_suggestions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `chat_histories`
--
ALTER TABLE `chat_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT pour la table `students_list`
--
ALTER TABLE `students_list`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `book_favorites`
--
ALTER TABLE `book_favorites`
  ADD CONSTRAINT `book_favorites_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `book_suggestions`
--
ALTER TABLE `book_suggestions`
  ADD CONSTRAINT `book_suggestions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `borrows_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrows_librarian_id_foreign` FOREIGN KEY (`librarian_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `borrows_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrow_requests_borrow_id_foreign` FOREIGN KEY (`borrow_id`) REFERENCES `borrows` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `borrow_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `borrow_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat_histories`
--
ALTER TABLE `chat_histories`
  ADD CONSTRAINT `chat_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
