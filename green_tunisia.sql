-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 04:08 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.6.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `green_tunisia`
--

-- --------------------------------------------------------

--
-- Table structure for table `activite`
--

CREATE TABLE `activite` (
  `id_activite` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `date_action` datetime DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activite`
--

INSERT INTO `activite` (`id_activite`, `action`, `date_action`, `id_user`) VALUES
(1, 'Connexion au système', '2026-11-25 21:17:59', 1),
(2, 'Connexion au système', '2026-12-02 11:30:41', 1),
(3, 'Connexion au système', '2026-12-09 10:53:41', 1),
(4, 'Ajout du partenaire #2', '2026-12-09 12:34:00', 1),
(5, 'Ajout de la convention #2', '2026-12-09 12:34:52', 1),
(6, 'Modification de la convention #2', '2026-12-09 12:35:26', 1),
(7, 'Ajout du partenaire #3', '2026-12-09 12:56:13', 1),
(8, 'Suppression du partenaire #3', '2026-12-09 12:56:22', 1),
(9, 'Connexion au système', '2026-12-16 15:30:06', 1),
(10, 'Connexion au système', '2026-12-21 15:56:20', 1),
(11, 'Connexion au système', '2026-12-22 16:21:21', 1),
(12, 'Connexion au système', '2026-12-22 20:29:51', 1),
(13, 'Déconnexion du système', '2026-12-22 20:30:17', 1),
(14, 'Connexion au système', '2026-12-22 21:26:09', 1),
(15, 'Connexion au système', '2026-12-30 00:41:45', 2),
(16, 'Déconnexion du système', '2026-12-30 01:00:54', 2),
(17, 'Connexion au système', '2026-12-30 01:01:21', 1),
(18, 'Ajout de l’utilisateur #3', '2026-12-30 01:02:18', 1),
(19, 'Déconnexion du système', '2026-12-30 01:02:23', 1),
(20, 'Connexion au système', '2026-12-30 01:02:40', 3),
(21, 'Déconnexion du système', '2026-12-30 01:20:59', 3),
(22, 'Connexion au système', '2026-12-30 01:21:08', 1),
(23, 'Déconnexion du système', '2026-12-30 01:36:01', 1),
(24, 'Connexion au système', '2026-12-30 01:36:34', 2),
(25, 'Déconnexion du système', '2026-12-30 01:39:03', 2),
(26, 'Connexion au système', '2026-12-30 01:39:12', 1),
(27, 'Modification de l’utilisateur #3', '2026-12-30 01:40:12', 1),
(28, 'Ajout de la convention #3', '2026-12-30 01:43:07', 1),
(29, 'Déconnexion du système', '2026-12-30 02:13:41', 1),
(30, 'Connexion au système', '2026-12-30 02:13:53', 2),
(31, 'Déconnexion du système', '2026-12-30 02:14:27', 2),
(32, 'Connexion au système', '2026-12-30 02:14:38', 3),
(33, 'Déconnexion du système', '2026-12-30 02:16:04', 3),
(34, 'Connexion au système', '2026-12-30 02:16:12', 1),
(35, 'Déconnexion du système', '2026-12-30 03:13:26', 1),
(36, 'Connexion au système', '2026-12-30 03:13:39', 3),
(37, 'Déconnexion du système', '2026-12-30 03:14:37', 3),
(38, 'Connexion au système', '2026-12-30 03:14:47', 1),
(39, 'Déconnexion du système', '2026-12-30 03:15:42', 1),
(40, 'Connexion au système', '2026-12-30 03:15:54', 2),
(41, 'Déconnexion du système', '2026-12-30 03:17:03', 2),
(42, 'Connexion au système', '2026-12-30 03:17:11', 1),
(43, 'Déconnexion du système', '2026-12-30 03:19:55', 1),
(44, 'Connexion au système', '2026-12-30 03:20:05', 2),
(45, 'Déconnexion du système', '2026-12-30 03:53:12', 2),
(46, 'Connexion au système', '2026-12-30 03:54:39', 4),
(47, 'Déconnexion du système', '2026-12-30 03:56:13', 4),
(48, 'Connexion au système', '2026-12-30 03:56:21', 1),
(49, 'Déconnexion du système', '2026-12-30 04:00:15', 1),
(50, 'Connexion au système', '2026-12-30 04:02:25', 4);

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id_article` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `date_publication` datetime DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `id_categorie` int(11) NOT NULL,
  `vues` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id_article`, `titre`, `contenu`, `date_publication`, `image`, `id_categorie`, `vues`) VALUES
(1, 'les park national en tunisie est ce quélles son bien preserve?', 'la tunisie a beaucoup de park national quil faut preserver', '2026-12-30 00:00:00', 'b3b754544b31945f159ffe6883de23af.png', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `avis`
--

CREATE TABLE `avis` (
  `id_avis` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `visiteur` char(32) NOT NULL,
  `note` tinyint(4) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `benevole`
--

CREATE TABLE `benevole` (
  `id_benevole` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `benevole`
--

INSERT INTO `benevole` (`id_benevole`, `nom`, `prenom`, `email`, `telephone`, `id_user`) VALUES
(1, 'hamrouni', 'anas', 'anashamrouni@gmail.com', '98776543', 2),
(2, 'elfouleni', 'foulen', 'foulen@gmail.com', '90123456', 4);

-- --------------------------------------------------------

--
-- Table structure for table `campagne`
--

CREATE TABLE `campagne` (
  `id_campagne` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date` date NOT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `objectif` varchar(255) DEFAULT NULL,
  `type_campagne` enum('Nettoyage','Plantation','Sensibilisation') DEFAULT NULL,
  `capacite_max` int(11) DEFAULT NULL,
  `statut` enum('Planifiee','En cours','Terminee','Annulee') NOT NULL DEFAULT 'Planifiee',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campagne`
--

INSERT INTO `campagne` (`id_campagne`, `titre`, `description`, `date`, `lieu`, `objectif`, `type_campagne`, `capacite_max`, `statut`, `created_at`) VALUES
(1, 'Test future', 'planter 5 arbres au cours de cette campagne', '2027-01-29', 'Tunis', '5 arbres', 'Plantation', NULL, 'Planifiee', '2026-12-30 03:47:24'),
(2, 'Test future 2', NULL, '2027-02-28', 'Sousse', NULL, NULL, NULL, 'Planifiee', '2026-12-30 03:47:24'),
(3, 'Test passée', NULL, '2026-11-30', 'Tunis', NULL, NULL, NULL, 'Planifiee', '2026-12-30 03:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `nom`, `description`) VALUES
(1, 'park national', 'il y a beacoup de parc national en tunisie et il faut les preserver');

-- --------------------------------------------------------

--
-- Table structure for table `chat_conversations`
--

CREATE TABLE `chat_conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  `title` varchar(160) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `chat_conversations`
--

INSERT INTO `chat_conversations` (`id`, `user_id`, `session_id_hash`, `title`, `created_at`, `updated_at`) VALUES
(40, NULL, '8e8904cb0aa97a0180aeb5895315c8df7c752dc09df30c6061edf088b16f07fc', 'Comment économiser l’eau à la maison ?', '2026-12-22 21:24:53', '2026-12-22 21:24:53'),
(43, 1, NULL, 'كيف نحدّ من النفايات البلاستيكية؟', '2026-12-22 23:49:42', '2026-12-22 23:50:16'),
(44, NULL, 'e4941f501cb2889d6ba8fe6c83718281161315583383cdfa9ee27f1e1ada7287', 'What are the main threats to Tunisia’s biodiversity?', '2026-12-30 04:00:36', '2026-12-30 04:00:36'),
(45, 4, NULL, 'What are the main threats to Tunisia’s biodiversity?', '2026-12-30 04:02:38', '2026-12-30 04:02:38');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_role` enum('user','assistant') NOT NULL,
  `content` mediumtext NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `conversation_id`, `sender_role`, `content`, `created_at`) VALUES
(72, 40, 'user', 'Comment économiser l’eau à la maison ?', '2026-12-22 21:24:53'),
(75, 43, 'user', 'كيف نحدّ من النفايات البلاستيكية؟', '2026-12-22 23:49:42'),
(76, 43, 'assistant', 'الحدّ من النفايات البلاستيكية يتطلب تضافر جهود الأفراد، والمجتمعات، والسياسات العامة، مع التركيز أولاً على **التقليل من الاستهلاك** ثم **إعادة الاستخدام**، وأخيراً **إعادة التدوير**.\n\nإليك خطوات عملية وقابلة للتطبيق للحدّ من هذه النفايات:\n\n---\n\n### 1. في الحياة اليومية والتسوق\n* **الاعتماد على البدائل المستدامة للأكياس:**\n  * استخدام الأكياس القماشية القابلة لإعادة الاستخدام أو \"القفة\" التقليدية عند الذهاب إلى السوق أو المتاجر، ورفض الأكياس البلاستيكية ذات الاستخدام الواحد.\n* **التقليل من قوارير المياه البلاستيكية:**\n  * حمل قارورة ماء شخصية (من الفولاذ المقاوم للصدأ أو الزجاج) وإعادة ملئها.\n  * في حال الشك في جودة أو طعم مياه الصنبور، يمكن استخدام مصفاة (فلتر) منزلي كبديل أقل تكلفة وأقل تلويثاً مقارنة بشراء القوارير اليومية.\n* **تجنب المنتجات ذات الاستخدام الواحد:**\n  * الاستغناء عن الشفاطات البلاستيكية (الماصات)، والملاعق، والصحون، والأكواب البلاستيكية في المناسبات، واستبدالها بأدوات قابلة للغسل أو بمواد طبيعية قابلة للتحلل.\n* **الشراء غير المعبأ (السائب):**\n  * اختيار الخضار والفواكه والحبوب غير المغلفة بالبلاستيك عند التسوق من الأسواق المحلية، وإحضار أكياس قماشية صغيرة للموازين.\n\n---\n\n### 2. في المطبخ والمنزل\n* **تخزين الطعام بطرق مستدامة:**\n  * استخدام الأوعية الزجاجية أو المعدنية لحفظ بقايا الطعام بدلاً من أكياس التجميد أو ورق التغليف البلاستيكي الشفاف (Film étirable).\n* **منتجات النظافة والعناية الشخصية:**\n  * تفضيل الصابون والشامبو الصلب (بدون عبوات بلاستيكية) على المنتجات السائلة المعبأة في عبوات بلاستيكية.\n  * اختيار عبوات الحجم العائلي لتقليل عدد القوارير البلاستيكية المستهلكة، أو إعادة تعبئة العبوات إن توفرت الخدمة.\n\n---\n\n### 3. فرز النفايات ودعم مسارات التدوير\n* **فرز البلاستيك في المنزل:**\n  * عزل القوارير والعلب البلاستيكية النظيفة عن بقية النفايات العضوية، مما يسهل جمعها وإعادة تدويرها.\n  * في تونس والعديد من البلدان، يُساهم هذا الفرز في مساعدة عمّال جمع المواد البلاستيكية (مثل \"البراميش\") على استرجاع المواد في ظروف أكثر أماناً وصحية.\n* **المشاركة في حملات النظافة المجتمعية:**\n  * الانخراط في حملات تنظيف الشواطئ والمساحات الطبيعية للحد من تسرب البلاستيك إلى البحر والأنظمة البيئية.\n\n---\n\n### نقاط ومفاضلات يجب مراعاتها:\n* **استهلاك الموارد في البدائل:** البدائل المستدامة (مثل الأكياس القطنية أو الأواني الزجاجية) تستهلك طاقة ومياهاً لإنتاجها وغسلها، لذا لتحقيق أثر بيئي إيجابي حقيقي، يجب استخدامها لسنوات عديدة وعدم استبدالها بشكل متكرر.\n* **حدود إعادة التدوير:** تدوير البلاستيك لا يحل المشكلة بمفرده؛ فمعظم أنواع البلاستيك لا يمكن تدويرها سوى عدد محدود من المرات وتتطلب طاقة عالية، لذلك يبقى **التقليل من المصدر** هو الحل الأكثر فاعلية.', '2026-12-22 23:50:16'),
(77, 44, 'user', 'What are the main threats to Tunisia’s biodiversity?', '2026-12-30 04:00:36'),
(78, 45, 'user', 'What are the main threats to Tunisia’s biodiversity?', '2026-12-30 04:02:38');

-- --------------------------------------------------------

--
-- Table structure for table `commentaire`
--

CREATE TABLE `commentaire` (
  `id_commentaire` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `auteur` varchar(60) NOT NULL,
  `contenu` varchar(1000) NOT NULL,
  `date_commentaire` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commentaire`
--

INSERT INTO `commentaire` (`id_commentaire`, `id_article`, `auteur`, `contenu`, `date_commentaire`) VALUES
(1, 1, 'anas', 'commentaire test', '2026-12-30 03:20:32');

-- --------------------------------------------------------

--
-- Table structure for table `convention`
--

CREATE TABLE `convention` (
  `id_convention` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `id_partenaire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `convention`
--

INSERT INTO `convention` (`id_convention`, `date_debut`, `date_fin`, `description`, `id_partenaire`) VALUES
(2, '2026-12-10', '2026-12-11', 'sensibiliser les gens à nottoyer l\'université', 2),
(3, '2028-06-06', '2028-08-06', 'bch naamlou  jaw', 2);

-- --------------------------------------------------------

--
-- Table structure for table `don`
--

CREATE TABLE `don` (
  `id_don` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `date_don` date NOT NULL,
  `type_don` varchar(100) DEFAULT NULL,
  `id_donateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `don`
--

INSERT INTO `don` (`id_don`, `montant`, `date_don`, `type_don`, `id_donateur`) VALUES
(1, 100.00, '2026-12-30', 'Financier', 1);

-- --------------------------------------------------------

--
-- Table structure for table `donateur`
--

CREATE TABLE `donateur` (
  `id_donateur` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donateur`
--

INSERT INTO `donateur` (`id_donateur`, `nom`, `email`, `telephone`) VALUES
(1, 'ahmed znaidi', 'ahmedznaidi@gmail.com', '23456789');

-- --------------------------------------------------------

--
-- Table structure for table `partenaire`
--

CREATE TABLE `partenaire` (
  `id_partenaire` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partenaire`
--

INSERT INTO `partenaire` (`id_partenaire`, `nom`, `email`, `telephone`) VALUES
(2, 'ESPRIT', 'esprit@esprit.tn', '96325814');

-- --------------------------------------------------------

--
-- Table structure for table `participation`
--

CREATE TABLE `participation` (
  `id_participation` int(11) NOT NULL,
  `id_campagne` int(11) NOT NULL,
  `id_benevole` int(11) NOT NULL,
  `date_inscription` datetime DEFAULT current_timestamp(),
  `statut` enum('En attente','Confirmee','Annulee') NOT NULL DEFAULT 'En attente',
  `commentaire` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participation`
--

INSERT INTO `participation` (`id_participation`, `id_campagne`, `id_benevole`, `date_inscription`, `statut`, `commentaire`) VALUES
(2, 2, 1, '2026-12-30 01:39:41', 'Confirmee', NULL),
(3, 1, 1, '2026-12-30 03:20:58', 'Confirmee', NULL),
(4, 1, 2, '2026-12-30 03:55:52', 'Confirmee', 'test');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `nom_role` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id_role`, `nom_role`, `description`) VALUES
(1, 'Administrateur', 'Accès complet au back-office'),
(2, 'Bénévole', 'Compte bénévole sans accès au back-office');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `nom`, `email`, `mot_de_passe`, `id_role`) VALUES
(1, 'anas', 'anaslemjid01@gmail.com', '$2y$10$Nl.HMkGu9HwYJoqcDuOfeuhcGS3UXSxbMsIaaRQ2YMUmB9MIJrAH.', 1),
(2, 'anas hamrouni', 'anashamrouni@gmail.com', '$2y$12$4CQQJcJbml1V7bNhn4Pp9eQ7wku6Y6DuaLxKbtSvKY2V46of9wW3.', 2),
(3, 'ahmed znaidi', 'ahmedznaidi@gmail.com', '$2y$12$djnZ8rkzP079Rt6hGECQpuethruJ3CLRRU1k/krl/6dnkaGjWiodO', 2),
(4, 'foulen elfouleni', 'foulen@gmail.com', '$2y$12$gnfDBHCsTTWH9XNGO8VVou5iIcHq/SvLMqIFCLTezxBzgclcVEjp2', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id_activite`),
  ADD KEY `fk_activite_utilisateur` (`id_user`);

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id_article`),
  ADD KEY `fk_article_categorie` (`id_categorie`);

--
-- Indexes for table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id_avis`),
  ADD UNIQUE KEY `uq_avis_article_visiteur` (`id_article`,`visiteur`);

--
-- Indexes for table `benevole`
--
ALTER TABLE `benevole`
  ADD PRIMARY KEY (`id_benevole`),
  ADD UNIQUE KEY `uq_benevole_user` (`id_user`);

--
-- Indexes for table `campagne`
--
ALTER TABLE `campagne`
  ADD PRIMARY KEY (`id_campagne`);

--
-- Indexes for table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Indexes for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_conversations_user_updated` (`user_id`,`updated_at`),
  ADD KEY `idx_chat_conversations_session_updated` (`session_id_hash`,`updated_at`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_messages_conversation_created` (`conversation_id`,`created_at`,`id`);

--
-- Indexes for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `idx_commentaire_article` (`id_article`);

--
-- Indexes for table `convention`
--
ALTER TABLE `convention`
  ADD PRIMARY KEY (`id_convention`),
  ADD KEY `fk_convention_partenaire` (`id_partenaire`);

--
-- Indexes for table `don`
--
ALTER TABLE `don`
  ADD PRIMARY KEY (`id_don`),
  ADD KEY `fk_don_donateur` (`id_donateur`);

--
-- Indexes for table `donateur`
--
ALTER TABLE `donateur`
  ADD PRIMARY KEY (`id_donateur`);

--
-- Indexes for table `partenaire`
--
ALTER TABLE `partenaire`
  ADD PRIMARY KEY (`id_partenaire`);

--
-- Indexes for table `participation`
--
ALTER TABLE `participation`
  ADD PRIMARY KEY (`id_participation`),
  ADD UNIQUE KEY `id_campagne` (`id_campagne`,`id_benevole`),
  ADD KEY `fk_participation_benevole` (`id_benevole`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_utilisateur_role` (`id_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activite`
--
ALTER TABLE `activite`
  MODIFY `id_activite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `avis`
--
ALTER TABLE `avis`
  MODIFY `id_avis` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benevole`
--
ALTER TABLE `benevole`
  MODIFY `id_benevole` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `campagne`
--
ALTER TABLE `campagne`
  MODIFY `id_campagne` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `commentaire`
--
ALTER TABLE `commentaire`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `convention`
--
ALTER TABLE `convention`
  MODIFY `id_convention` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `don`
--
ALTER TABLE `don`
  MODIFY `id_don` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `donateur`
--
ALTER TABLE `donateur`
  MODIFY `id_donateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `partenaire`
--
ALTER TABLE `partenaire`
  MODIFY `id_partenaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `participation`
--
ALTER TABLE `participation`
  MODIFY `id_participation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activite`
--
ALTER TABLE `activite`
  ADD CONSTRAINT `fk_activite_utilisateur` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `fk_article_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`) ON UPDATE CASCADE;

--
-- Constraints for table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `fk_avis_article` FOREIGN KEY (`id_article`) REFERENCES `article` (`id_article`) ON DELETE CASCADE;

--
-- Constraints for table `benevole`
--
ALTER TABLE `benevole`
  ADD CONSTRAINT `fk_benevole_user` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  ADD CONSTRAINT `fk_chat_conversations_user` FOREIGN KEY (`user_id`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `fk_chat_messages_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `chat_conversations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD CONSTRAINT `fk_commentaire_article` FOREIGN KEY (`id_article`) REFERENCES `article` (`id_article`) ON DELETE CASCADE;

--
-- Constraints for table `convention`
--
ALTER TABLE `convention`
  ADD CONSTRAINT `fk_convention_partenaire` FOREIGN KEY (`id_partenaire`) REFERENCES `partenaire` (`id_partenaire`) ON UPDATE CASCADE;

--
-- Constraints for table `don`
--
ALTER TABLE `don`
  ADD CONSTRAINT `fk_don_donateur` FOREIGN KEY (`id_donateur`) REFERENCES `donateur` (`id_donateur`) ON UPDATE CASCADE;

--
-- Constraints for table `participation`
--
ALTER TABLE `participation`
  ADD CONSTRAINT `fk_participation_benevole` FOREIGN KEY (`id_benevole`) REFERENCES `benevole` (`id_benevole`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_participation_campagne` FOREIGN KEY (`id_campagne`) REFERENCES `campagne` (`id_campagne`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_utilisateur_role` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
