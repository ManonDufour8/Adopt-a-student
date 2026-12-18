CREATE TABLE IF NOT EXISTS `specialty` (
	`specialty_id` INT NOT NULL AUTO_INCREMENT,
	`specialty_name` VARCHAR(50) NOT NULL,
	PRIMARY KEY (`specialty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `contract` (
	`contract_id` INT NOT NULL AUTO_INCREMENT,
	`contract_name` VARCHAR(30) NOT NULL,
	PRIMARY KEY (`contract_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `skill` (
	`skill_id` INT NOT NULL AUTO_INCREMENT,
	`skill_name` VARCHAR(50) NOT NULL,
	PRIMARY KEY (`skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `level` (
	`level_id` INT NOT NULL AUTO_INCREMENT,
	`level_name` VARCHAR(50) NOT NULL,
	PRIMARY KEY (`level_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `student` (
	`student_id` INT NOT NULL AUTO_INCREMENT,
	`hook_sentence` VARCHAR(150) NOT NULL,
	`student_picture` VARCHAR(250) NOT NULL,
	`full_name` VARCHAR(100) NOT NULL,
	`resume` VARCHAR(500) NOT NULL,
	`cv_url` VARCHAR(250) DEFAULT NULL,
	`portfolio_url` VARCHAR(250),
	`level_id` INT NOT NULL,
	`specialty_id` INT,
	`contract_id` INT NOT NULL,
	PRIMARY KEY (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project` (
	`project_id` INT NOT NULL AUTO_INCREMENT,
	`project_picture` VARCHAR(250) NOT NULL,
	`title` VARCHAR(50) NOT NULL,
	`creation_date` DATE NOT NULL,
	`publication_date` DATE NOT NULL,
	`description` TEXT NOT NULL,
	`project_url` VARCHAR(255),
	`github_url` VARCHAR(255),
	`student_id` INT NOT NULL,
	`specialty_id` INT NOT NULL,
	PRIMARY KEY (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `student_skill` (
	`student_id` INT NOT NULL,
	`skill_id` INT NOT NULL,
	PRIMARY KEY (`student_id`, `skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_skill` (
	`project_id` INT NOT NULL,
	`skill_id` INT NOT NULL,
	PRIMARY KEY (`project_id`, `skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `student` ADD CONSTRAINT `student_fk6` FOREIGN KEY (`level_id`) REFERENCES `level`(`level_id`);
ALTER TABLE `student` ADD CONSTRAINT `student_fk8` FOREIGN KEY (`specialty_id`) REFERENCES `specialty`(`specialty_id`);
ALTER TABLE `student` ADD CONSTRAINT `student_fk9` FOREIGN KEY (`contract_id`) REFERENCES `contract`(`contract_id`);

ALTER TABLE `project` ADD CONSTRAINT `project_fk9` FOREIGN KEY (`student_id`) REFERENCES `student`(`student_id`);
ALTER TABLE `project` ADD CONSTRAINT `project_fk10` FOREIGN KEY (`specialty_id`) REFERENCES `specialty`(`specialty_id`);

ALTER TABLE `student_skill` ADD CONSTRAINT `student_skill_fk1` FOREIGN KEY (`student_id`) REFERENCES `student`(`student_id`) ON DELETE CASCADE;
ALTER TABLE `student_skill` ADD CONSTRAINT `student_skill_fk2` FOREIGN KEY (`skill_id`) REFERENCES `skill`(`skill_id`) ON DELETE CASCADE;

ALTER TABLE `project_skill` ADD CONSTRAINT `project_skill_fk1` FOREIGN KEY (`project_id`) REFERENCES `project`(`project_id`) ON DELETE CASCADE;
ALTER TABLE `project_skill` ADD CONSTRAINT `project_skill_fk2` FOREIGN KEY (`skill_id`) REFERENCES `skill`(`skill_id`) ON DELETE CASCADE;

-- Référentiels
INSERT INTO `level` (`level_name`) VALUES
('B1'),
('B2');

INSERT INTO `skill` (`skill_name`) VALUES
('Figma'),
('Blender'),
('Adobe'),
('HTML'),
('CSS'),
('JS'),
('PHP'),
('React'),
('Java'),
('Symfony'),
('SEO'),
('Réseaux sociaux'),
('Analytics');

INSERT INTO `specialty` (`specialty_name`) VALUES
('Création / Design'),
('Développement Web'),
('Marketing Digital');

INSERT INTO `contract` (`contract_name`) VALUES
('Stage'),
('Alternance');

INSERT INTO `student` (
	`hook_sentence`,
	`student_picture`,
	`full_name`,
	`resume`,
	`cv_url`,
	`portfolio_url`,
	`level_id`,
	`specialty_id`,
	`contract_id`
) VALUES
-- 1. Lucas Druart (B1, Création / Design, Stage)
(
	'Des visuels percutants et cohérents pour faire briller vos projets.',
	'LucasDruart.jpg',
	'Lucas Druart',
	'Étudiant en Bachelor 1 Création & Design à La Manu, je me spécialise dans l''identité visuelle, la mise en page éditoriale et la création d''interfaces sur Figma et Adobe. Curieux et rigoureux, je recherche un stage pour mettre ma créativité au service de projets concrets.',
	'https://cv.lamanu.fr/lucas-druart.pdf',
	'https://www.linkedin.com/in/lucas-druart-2a49093aa/',
	1, 1, 1
),
-- 2. Raphaël Turchi (B2, Développement Web, Alternance)
(
	'Un code propre et rapide pour transformer vos maquettes en site vivant.',
	'RaphaelTurchi.jpg',
	'Raphaël Turchi',
	'Passionné par l''intégration web et le front-end en Bachelor 2 Développement Web, je transforme vos maquettes en sites rapides, responsives et accessibles en HTML, CSS et JavaScript. À l''écoute et méthodique, je cherche une alternance au sein d''une équipe technique.',
	'https://cv.lamanu.fr/raphael-turchi.pdf',
	'https://www.linkedin.com/in/raphael-turchi-424459398/',
	2, 2, 2
),
-- 3. Léa Ruiz (B2, Développement Web, Alternance)
(
	'Développement web polyvalent entre front, back et bases de données.',
	'LeaRuiz.jpg',
	'Léa Ruiz',
	'En Bachelor 2 Développement Web, je développe des applications complètes entre front-end (HTML, CSS, JS) et back-end (PHP, bases SQL). Autonome et organisée, je recherche une alternance pour concevoir des solutions web fiables et évolutives.',
	'https://cv.lamanu.fr/lea-ruiz.pdf',
	'https://www.linkedin.com/in/lea-ruiz-216481393/',
	2, 2, 2
),
-- 4. Soen Audran (B2, Développement Web, Alternance)
(
	'Fiabilité technique et réactivité pour faire avancer vos chantiers web.',
	'SoenAudran.jpg',
	'Soen Audran',
	'Étudiant en Bachelor 2 Développement Web à La Manu, j''aime concevoir des architectures back-end solides avec PHP, Symfony et MySQL tout en soignant l''expérience utilisateur. Réactif et impliqué, je recherche une alternance pour contribuer à des projets ambitieux.',
	'https://cv.lamanu.fr/soen-audran.pdf',
	'https://www.linkedin.com/in/soen-audran/',
	2, 2, 2
),
-- 5. Corentin Mangin (B2, Création / Design, Alternance)
(
	'Allier sens esthétique et clarté de message dès le premier regard.',
	'CorentinMangin.jpg',
	'Corentin Mangin',
	'En Bachelor 2 Création & Design, j''accompagne la création d''univers graphiques cohérents, de la direction artistique jusqu''aux supports digitaux et réseaux sociaux. Créatif et exigeant sur les détails, je recherche une alternance en studio ou agence.',
	'https://cv.lamanu.fr/corentin-mangin.pdf',
	'https://www.linkedin.com/in/corentin-mangin-29020b3b3/',
	2, 1, 2
),
-- 6. Hugo Degroote (B2, Développement Web, Alternance)
(
	'Une mise en scène fluide et technique pour captiver tout votre public.',
	'HugoDegroote.jpg',
	'Hugo Degroote',
	'Étudiant en Bachelor 2 Développement Web à La Manu, je conçois des interfaces dynamiques et des outils orientés performance pour valoriser les produits digitaux. Rigoureux et curieux, je recherche une alternance en développement web.',
	'https://cv.lamanu.fr/hugo-degroote.pdf',
	'https://www.linkedin.com/in/hugo-degroote/',
	2, 2, 2
),
-- 7. Thomas Fournel (B2, Développement Web, Alternance)
(
	'Une alchimie de précision pour bâtir des interfaces fluides et durables.',
	'ThomasFournel.jpg',
	'Thomas Fournel',
	'Développeur front-end en Bachelor 2 à La Manu, je porte une attention particulière à la qualité du code, à l''accessibilité RGAA/WCAG et aux interfaces React fluides. Calme et analytique, je recherche une alternance orientée front-end.',
	'https://cv.lamanu.fr/thomas-fournel.pdf',
	'https://www.linkedin.com/in/thomas-fournel/',
	2, 2, 2
),
-- 8. Adrien Cros (B2, Développement Web, Alternance)
(
	'Un code propre et inventif pour concrétiser vos idées (même sur le budget).',
	'AdrienCros.jpg',
	'Adrien Cros',
	'Étudiant en Bachelor 2 Développement Web à La Manu, je conçois des sites et applications web performants entre front-end (HTML, CSS, JS) et back-end (PHP, SQL). Inventif et investi, je recherche une alternance en développement web.',
	'https://cv.lamanu.fr/adrien-cros.pdf',
	'https://www.linkedin.com/in/adrien-cros-793821435/',
	2, 2, 2
),
-- 9. Bertrand Vigogne (B2, Création / Design, Alternance)
(
	'Des solutions claires et bienveillantes pour démêler vos problématiques.',
	'BertrandVigogne.jpg',
	'Bertrand Vigogne',
	'En Bachelor 2 Création & Design, j''analyse les parcours utilisateurs et la lisibilité des interfaces pour proposer des supports clairs et efficaces. Pédagogue et structuré, je recherche une alternance en design graphique ou UX/UI.',
	'https://cv.lamanu.fr/bertrand-vigogne.pdf',
	'https://www.linkedin.com/in/bertrandvigogne/',
	2, 1, 2
),
-- 10. Nilâ Ozanne (B2, Création / Design, Alternance)
(
	'Une élégance limpide et rigoureuse pour structurer vos supports.',
	'NilaOzanne.jpg',
	'Nilâ Ozanne',
	'Étudiante en Bachelor 2 Création & Design, j''accorde une grande importance à la hiérarchie typographique, aux grilles éditoriales et aux identités visuelles sobres. Rigoureuse et attentive, je recherche une alternance en design graphique et édition.',
	'https://cv.lamanu.fr/nila-ozanne.pdf',
	'https://www.linkedin.com/in/nila-ozanne-960387397/',
	2, 1, 2
),
-- 11. Baptiste Leroux (B2, Création / Design, Alternance)
(
	'Des grilles nettes et une identité lisible dès la première seconde.',
	'BaptisteLeroux.jpg',
	'Baptiste Leroux',
	'Étudiant en Bachelor 2 Création & Design, je travaille la composition, la couleur et les prototypes d''interfaces pour des supports imprimés et numériques. Sérieux et curieux, je recherche une alternance en studio créatif.',
	'https://cv.lamanu.fr/baptiste-leroux.pdf',
	'https://www.linkedin.com/in/baptisteleroux60/',
	2, 1, 2
),
-- 12. Lucas Delbeke (B2, Création / Design, Alternance)
(
	'Un sens du détail au service de marques simples et mémorables.',
	'LucasDelbeke.jpg',
	'Lucas Delbeke',
	'Étudiant en Bachelor 2 Création & Design à La Manu, je conçois des affiches, déclinaisons sociales et maquettes UI soignées. Motivé et à l''écoute, je recherche une alternance pour enrichir mon portfolio.',
	'https://cv.lamanu.fr/lucas-delbeke.pdf',
	'https://www.linkedin.com/in/lucas-delbeke-520873395/',
	2, 1, 2
),
-- 13. Camille Moreau (B1, Développement Web, Stage)
(
	'Des pages web rapides, claires et pensées pour tous les écrans.',
	'CamilleMoreau.jpg',
	'Camille Moreau',
	'Étudiante en Bachelor 1 Développement Web, je découvre l''intégration HTML/CSS, les bases de JavaScript et la structuration de sites responsives. Sérieuse et autonome, je recherche un stage pour pratiquer en équipe.',
	'https://cv.lamanu.fr/camille-moreau.pdf',
	'https://www.linkedin.com/in/camille-moreau-b1/',
	1, 2, 1
),
-- 14. Enzo Laurent (B1, Développement Web, Stage)
(
	'Apprendre vite, coder proprement et livrer des interfaces fiables.',
	'EnzoLaurent.jpg',
	'Enzo Laurent',
	'En Bachelor 1 Développement Web à La Manu, je construis des mini-applications web, formulaires interactifs et composants réutilisables. Curieux et persévérant, je recherche un stage en développement front-end.',
	'https://cv.lamanu.fr/enzo-laurent.pdf',
	'https://www.linkedin.com/in/enzo-laurent-web/',
	1, 2, 1
),
-- 15. Inès Benali (B1, Développement Web, Alternance)
(
	'Relier logique technique et ergonomie dès les premiers prototypes.',
	'InesBenali.jpg',
	'Inès Benali',
	'Étudiante en Bachelor 1 Développement Web, je m''intéresse à l''intégration soignée, aux premiers scripts PHP/SQL et au travail collaboratif sur Git. Rigoureuse, je recherche une alternance ou un premier tremplin technique.',
	'https://cv.lamanu.fr/ines-benali.pdf',
	'https://www.linkedin.com/in/ines-benali-dev/',
	1, 2, 2
),
-- 16. Mathis Garnier (B1, Création / Design, Stage)
(
	'Des univers visuels frais et des maquettes prêtes à être intégrées.',
	'MathisGarnier.jpg',
	'Mathis Garnier',
	'En Bachelor 1 Création & Design, je réalise des logos, moodboards, rendus 3D simples sous Blender et wireframes Figma. Créatif et réactif, je recherche un stage en design graphique.',
	'https://cv.lamanu.fr/mathis-garnier.pdf',
	'https://www.linkedin.com/in/mathis-garnier-design/',
	1, 1, 1
),
-- 17. Chloé Chevalier (B1, Création / Design, Stage)
(
	'Donner du rythme et de la clarté à vos prises de parole visuelles.',
	'ChloeChevalier.jpg',
	'Chloé Chevalier',
	'Étudiante en Bachelor 1 Création & Design à La Manu, je conçois des supports éditoriaux, kits sociaux et identités pour jeunes marques. Soignée et impliquée, je recherche un stage en agence ou studio.',
	'https://cv.lamanu.fr/chloe-chevalier.pdf',
	'https://www.linkedin.com/in/chloe-chevalier-b1/',
	1, 1, 1
),
-- 18. Noah Perrin (B1, Création / Design, Alternance)
(
	'Transformer une idée brute en système visuel lisible et vivant.',
	'NoahPerrin.jpg',
	'Noah Perrin',
	'En Bachelor 1 Création & Design, j''explore la direction artistique, l''illustration vectorielle et le prototypage UI. Enthousiaste et organisé, je recherche une alternance orientée création.',
	'https://cv.lamanu.fr/noah-perrin.pdf',
	'https://www.linkedin.com/in/noah-perrin-crea/',
	1, 1, 2
),
-- 19. Sarah Dupont (B1, Marketing Digital, Stage)
(
	'Des contenus ciblés et des premiers indicateurs pour guider vos campagnes.',
	'SarahDupont.jpg',
	'Sarah Dupont',
	'Étudiante en Bachelor 1 Marketing Digital, je m''initie au SEO on-page, à la gestion de calendriers éditoriaux et au suivi d''audience. Dynamique et attentive, je recherche un stage en communication digitale.',
	'https://cv.lamanu.fr/sarah-dupont.pdf',
	'https://www.linkedin.com/in/sarah-dupont-mkt/',
	1, 3, 1
),
-- 20. Yanis Roche (B1, Marketing Digital, Stage)
(
	'Capter l''attention organique et transformer les vues en engagement.',
	'YanisRoche.jpg',
	'Yanis Roche',
	'En Bachelor 1 Marketing Digital à La Manu, je crée des formats courts pour les réseaux sociaux, réalise des veilles concurrentielles et lis les premiers tableaux Analytics. Motivé, je recherche un stage.',
	'https://cv.lamanu.fr/yanis-roche.pdf',
	'https://www.linkedin.com/in/yanis-roche-digital/',
	1, 3, 1
),
-- 21. Lola Marchand (B1, Marketing Digital, Alternance)
(
	'Structurer la visibilité en ligne avec méthode et créativité.',
	'LolaMarchand.jpg',
	'Lola Marchand',
	'Étudiante en Bachelor 1 Marketing Digital, j''accompagne la rédaction web, l''optimisation éditoriale et le reporting de campagnes. Rigoureuse et curieuse, je recherche une alternance en marketing digital.',
	'https://cv.lamanu.fr/lola-marchand.pdf',
	'https://www.linkedin.com/in/lola-marchand-mkt/',
	1, 3, 2
);

-- Projets (105 projets : 5 par étudiant)
INSERT INTO `project` (
	`project_picture`,
	`title`,
	`creation_date`,
	`publication_date`,
	`description`,
	`project_url`,
	`github_url`,
	`student_id`,
	`specialty_id`
) VALUES
-- Étudiant 1 (Création / Design)
('project.jpg', 'Refonte identité café local', '2025-01-15', '2025-02-14', 'Création d''un logo, d''une palette chaleureuse et de gobelets.', 'https://lamanu.fr/projets/s1-cafe', NULL, 1, 1),
('project.jpg', 'Affiche festival urbain', '2025-02-20', '2025-03-22', 'Mise en page d''une affiche grand format et déclinaisons réseaux.', 'https://lamanu.fr/projets/s1-festival', NULL, 1, 1),
('project.jpg', 'Système de composants UI', '2025-04-01', '2025-05-10', 'Bibliothèque de boutons, cartes et typographies pour app mobile.', 'https://lamanu.fr/projets/s1-ui-kit', NULL, 1, 1),
('project.jpg', 'Édition livre photo', '2025-05-20', '2025-07-04', 'Maquettage éditorial de 48 pages avec gestion des grilles.', 'https://lamanu.fr/projets/s1-edition', NULL, 1, 1),
('project.jpg', 'Packaging gamme bio', '2025-09-01', '2025-10-18', 'Conception d''étiquettes et d''emballages durables.', 'https://lamanu.fr/projets/s1-packaging', NULL, 1, 1),

-- Étudiant 2 (Développement Web)
('project.jpg', 'Site vitrine boulangerie', '2025-01-05', '2025-01-20', 'Intégration responsive et menu du jour dynamique.', 'https://lamanu.fr/projets/s2-boulangerie', 'https://github.com/lamanu/s2-boulangerie', 2, 2),
('project.jpg', 'Composants cartes interactives', '2025-02-10', '2025-03-11', 'Création de composants réutilisables avec animations fluides.', 'https://lamanu.fr/projets/s2-composants', 'https://github.com/lamanu/s2-composants', 2, 2),
('project.jpg', 'Landing page événement tech', '2025-05-01', '2025-06-02', 'Page de présentation optimisée mobile avec formulaire.', 'https://lamanu.fr/projets/s2-landing', 'https://github.com/lamanu/s2-landing', 2, 2),
('project.jpg', 'Galerie filtre projets', '2025-07-10', '2025-08-19', 'Interface de filtrage instantané par catégorie et niveau.', 'https://lamanu.fr/projets/s2-filtre', 'https://github.com/lamanu/s2-filtre', 2, 2),
('project.jpg', 'Intégration maquette e-commerce', '2025-10-01', '2025-11-05', 'Découpage et intégration fidèle d''une maquette Figma.', 'https://lamanu.fr/projets/s2-ecommerce', 'https://github.com/lamanu/s2-ecommerce', 2, 2),

-- Étudiant 3 (Développement Web)
('project.jpg', 'API gestion de tâches', '2025-01-10', '2025-02-05', 'Développement d''un backend REST et base relationnelle.', 'https://lamanu.fr/projets/s3-api-taches', 'https://github.com/lamanu/s3-api-taches', 3, 2),
('project.jpg', 'Application quiz interactif', '2025-03-01', '2025-04-12', 'Jeu de questions avec score et historique.', 'https://lamanu.fr/projets/s3-quiz', 'https://github.com/lamanu/s3-quiz', 3, 2),
('project.jpg', 'Script automatisation rapports', '2025-05-15', '2025-06-25', 'Génération automatique de synthèses de données.', 'https://lamanu.fr/projets/s3-rapports', 'https://github.com/lamanu/s3-rapports', 3, 2),
('project.jpg', 'Scène 3D objet design', '2025-08-01', '2025-09-08', 'Modélisation et rendu d''un objet minimaliste.', 'https://lamanu.fr/projets/s3-blender', NULL, 3, 2),
('project.jpg', 'Portail notes & suivis', '2025-10-10', '2025-11-21', 'Interface CRUD complète connectée à MySQL.', 'https://lamanu.fr/projets/s3-crud', 'https://github.com/lamanu/s3-crud', 3, 2),

-- Étudiant 4 (Développement Web)
('project.jpg', 'Dashboard suivi studio', '2025-01-08', '2025-01-29', 'Tableau de bord de suivi de missions et statuts.', 'https://lamanu.fr/projets/s4-dashboard', 'https://github.com/lamanu/s4-dashboard', 4, 2),
('project.jpg', 'Optimisation temps de chargement', '2025-03-05', '2025-03-30', 'Audit de performance et allègement des assets web.', 'https://lamanu.fr/projets/s4-perf', 'https://github.com/lamanu/s4-perf', 4, 2),
('project.jpg', 'Modélisation BDD réservation', '2025-04-20', '2025-05-18', 'Schéma relationnel et requêtes pour prise de rendez-vous.', 'https://lamanu.fr/projets/s4-bdd', 'https://github.com/lamanu/s4-bdd', 4, 2),
('project.jpg', 'Système d''authentification', '2025-07-05', '2025-08-03', 'Gestion des sessions et accès sécurisés.', 'https://lamanu.fr/projets/s4-auth', 'https://github.com/lamanu/s4-auth', 4, 2),
('project.jpg', 'Catalogue filtrable multi-critères', '2025-09-20', '2025-10-29', 'Recherche combinée par spécialité, contrat et mots-clés.', 'https://lamanu.fr/projets/s4-catalogue', 'https://github.com/lamanu/s4-catalogue', 4, 2),

-- Étudiant 5 (Création / Design)
('project.jpg', 'Charte graphique studio créatif', '2025-01-12', '2025-02-11', 'Définition de l''univers visuel, couleurs et règles d''usage.', 'https://lamanu.fr/projets/s5-charte', NULL, 5, 1),
('project.jpg', 'Campagne visuels lancement', '2025-03-15', '2025-04-19', 'Série de visuels cohérents pour lancement de produit.', 'https://lamanu.fr/projets/s5-lancement', NULL, 5, 1),
('project.jpg', 'Moodboard & direction artistique', '2025-05-10', '2025-06-14', 'Planche d''ambiance et orientations visuelles pour client.', 'https://lamanu.fr/projets/s5-da', NULL, 5, 1),
('project.jpg', 'Kit réseaux sociaux marque', '2025-07-25', '2025-09-01', 'Templates de publications et stories harmonisées.', 'https://lamanu.fr/projets/s5-social', NULL, 5, 1),
('project.jpg', 'Dossier présentation client', '2025-10-05', '2025-11-12', 'Mise en valeur graphique d''une recommandation.', 'https://lamanu.fr/projets/s5-pitch', NULL, 5, 1),

-- Étudiant 6 (Développement Web)
('project.jpg', 'Audit technique site e-commerce', '2025-01-20', '2025-02-18', 'Analyse des balises, performances et pistes d''optimisation.', 'https://lamanu.fr/projets/s6-audit', 'https://github.com/lamanu/s6-audit', 6, 2),
('project.jpg', 'Portail contenus 3 mois', '2025-03-01', '2025-04-07', 'Interface de planification d''articles et prévisualisation.', 'https://lamanu.fr/projets/s6-editorial', 'https://github.com/lamanu/s6-editorial', 6, 2),
('project.jpg', 'Agrégateur veille secteur', '2025-05-18', '2025-06-29', 'Collecte et classement automatique de flux techniques.', 'https://lamanu.fr/projets/s6-veille', 'https://github.com/lamanu/s6-veille', 6, 2),
('project.jpg', 'Tableau de bord trafic & leads', '2025-08-10', '2025-09-15', 'Suivi des indicateurs clés de performance mensuels.', 'https://lamanu.fr/projets/s6-kpi', 'https://github.com/lamanu/s6-kpi', 6, 2),
('project.jpg', 'Landing page lancement produit', '2025-10-15', '2025-11-19', 'Parcours d''inscription et animations orientées conversion.', 'https://lamanu.fr/projets/s6-campagne', 'https://github.com/lamanu/s6-campagne', 6, 2),

-- Étudiant 7 (Développement Web)
('project.jpg', 'Refonte accessibilité (RGAA/WCAG)', '2025-01-02', '2025-01-16', 'Amélioration des contrastes, navigation clavier et ARIA.', 'https://lamanu.fr/projets/s7-a11y', 'https://github.com/lamanu/s7-a11y', 7, 2),
('project.jpg', 'Architecture mobile-first', '2025-02-25', '2025-03-27', 'Design system fluide adapté des petits écrans au desktop.', 'https://lamanu.fr/projets/s7-mobile', 'https://github.com/lamanu/s7-mobile', 7, 2),
('project.jpg', 'Maintenance & correction bugs', '2025-05-05', '2025-06-09', 'Stabilisation d''une application web et nettoyage du code.', 'https://lamanu.fr/projets/s7-bugs', 'https://github.com/lamanu/s7-bugs', 7, 2),
('project.jpg', 'Composants accessibles formulaires', '2025-07-15', '2025-08-24', 'Champs, messages d''erreur et états accessibles.', 'https://lamanu.fr/projets/s7-forms', 'https://github.com/lamanu/s7-forms', 7, 2),
('project.jpg', 'Documentation technique front', '2025-10-12', '2025-11-08', 'Guide de contribution et conventions de code.', 'https://lamanu.fr/projets/s7-doc', 'https://github.com/lamanu/s7-doc', 7, 2),

-- Étudiant 8 (Adrien Cros - Développement Web)
('project.jpg', 'Portfolio interactif JS', '2025-01-25', '2025-02-22', 'Développement d''un portfolio dynamique avec filtrage par catégorie.', 'https://lamanu.fr/projets/s8-portfolio', 'https://github.com/lamanu/s8-portfolio', 8, 2),
('project.jpg', 'Site billetterie événement', '2025-03-20', '2025-04-26', 'Page de réservation responsive avec formulaire validé côté serveur.', 'https://lamanu.fr/projets/s8-event', 'https://github.com/lamanu/s8-event', 8, 2),
('project.jpg', 'API suivi d''audience', '2025-06-01', '2025-07-11', 'Endpoints REST en PHP/SQL pour consulter les statistiques.', 'https://lamanu.fr/projets/s8-api', 'https://github.com/lamanu/s8-api', 8, 2),
('project.jpg', 'Landing page optimisée', '2025-08-15', '2025-09-23', 'Intégration légère mobile-first orientée performance.', 'https://lamanu.fr/projets/s8-landing', 'https://github.com/lamanu/s8-landing', 8, 2),
('project.jpg', 'Mini-dashboard de projets', '2025-10-20', '2025-11-25', 'Interface CRUD avec authentification et gestion de statuts.', 'https://lamanu.fr/projets/s8-dashboard', 'https://github.com/lamanu/s8-dashboard', 8, 2),

-- Étudiant 9 (Bertrand Vigogne - Création / Design)
('project.jpg', 'Parcours utilisateur wizard', '2025-01-06', '2025-02-03', 'Structuration d''un parcours guidé et maquettes Figma.', 'https://lamanu.fr/projets/s9-wizard', NULL, 9, 1),
('project.jpg', 'Interviews & personas recruteurs', '2025-03-10', '2025-04-15', 'Synthèse visuelle des besoins RH et dirigeants.', 'https://lamanu.fr/projets/s9-personas', NULL, 9, 1),
('project.jpg', 'Système éditorial & UI', '2025-05-25', '2025-07-01', 'Définition des composants graphiques pour articles longs.', 'https://lamanu.fr/projets/s9-contenu', NULL, 9, 1),
('project.jpg', 'Test utilisateur & prototypes', '2025-08-05', '2025-09-12', 'Itérations de maquettes après retours utilisateurs.', 'https://lamanu.fr/projets/s9-tests', NULL, 9, 1),
('project.jpg', 'Refonte parcours de conversion', '2025-10-08', '2025-11-16', 'Amélioration de la hiérarchie visuelle et des appels à l''action.', 'https://lamanu.fr/projets/s9-conversion', NULL, 9, 1),

-- Étudiant 10 (Création / Design)
('project.jpg', 'Revue éditoriale trimestrielle', '2025-01-04', '2025-01-25', 'Mise en page structurée et hiérarchie typographique claire.', 'https://lamanu.fr/projets/s10-revue', NULL, 10, 1),
('project.jpg', 'Identité visuelle institutionnelle', '2025-03-02', '2025-04-03', 'Charte sobre et lisible pour structure publique/culturelle.', 'https://lamanu.fr/projets/s10-identite', NULL, 10, 1),
('project.jpg', 'Rapport annuel illustré', '2025-05-12', '2025-06-19', 'Organisation des chiffres, graphiques et textes longs.', 'https://lamanu.fr/projets/s10-rapport', NULL, 10, 1),
('project.jpg', 'Grille typographique & styles', '2025-08-02', '2025-09-05', 'Définition des styles de titres, corps et marges.', 'https://lamanu.fr/projets/s10-typo', NULL, 10, 1),
('project.jpg', 'Support de conférence sobre', '2025-10-18', '2025-11-28', 'Présentation claire et équilibrée pour prise de parole.', 'https://lamanu.fr/projets/s10-conference', NULL, 10, 1),

-- Étudiant 11 (Création / Design)
('project.jpg', 'Grille magazine étudiant', '2025-02-01', '2025-02-20', 'Mise en page de 16 pages et styles de caractères.', 'https://lamanu.fr/projets/s11-grille', NULL, 11, 1),
('project.jpg', 'Logotype atelier céramique', '2025-03-14', '2025-04-02', 'Recherche de monogramme et déclinaisons couleurs.', 'https://lamanu.fr/projets/s11-logo', NULL, 11, 1),
('project.jpg', 'Wireframes app agenda', '2025-05-08', '2025-05-29', 'Parcours basse fidélité sous Figma.', 'https://lamanu.fr/projets/s11-wireframe', NULL, 11, 1),
('project.jpg', 'Flyer exposition photo', '2025-07-12', '2025-08-01', 'Composition recto-verso prête pour impression.', 'https://lamanu.fr/projets/s11-flyer', NULL, 11, 1),
('project.jpg', 'Cartes de visite créatives', '2025-09-18', '2025-10-09', 'Format découpé et choix de papiers.', 'https://lamanu.fr/projets/s11-carte', NULL, 11, 1),

-- Étudiant 12 (Création / Design)
('project.jpg', 'Affiche concert indie', '2025-02-04', '2025-02-24', 'Typographie expressive et travail de texture.', 'https://lamanu.fr/projets/s12-affiche', NULL, 12, 1),
('project.jpg', 'Maquette portfolio photographe', '2025-03-19', '2025-04-11', 'Galerie minimaliste desktop et mobile.', 'https://lamanu.fr/projets/s12-ui', NULL, 12, 1),
('project.jpg', 'Planche stickers illustrés', '2025-05-14', '2025-06-05', 'Série de 12 illustrations vectorielles.', 'https://lamanu.fr/projets/s12-sticker', NULL, 12, 1),
('project.jpg', 'Carte brasserie artisanale', '2025-07-22', '2025-08-14', 'Hiérarchie des plats et boissons.', 'https://lamanu.fr/projets/s12-menu', NULL, 12, 1),
('project.jpg', 'Deck présentation asso', '2025-10-02', '2025-10-25', 'Gabarits de diapositives harmonisés.', 'https://lamanu.fr/projets/s12-slide', NULL, 12, 1),

-- Étudiant 13 (Camille Moreau - B1 Dev Web)
('project.jpg', 'CV interactif HTML/CSS', '2025-02-10', '2025-03-01', 'Page responsive avec animations CSS légères.', 'https://lamanu.fr/projets/s13-cv', 'https://github.com/lamanu/s13-cv', 13, 2),
('project.jpg', 'Widget météo simple', '2025-04-04', '2025-04-28', 'Consommation d''API et affichage dynamique.', 'https://lamanu.fr/projets/s13-meteo', 'https://github.com/lamanu/s13-meteo', 13, 2),
('project.jpg', 'Liste de courses JS', '2025-06-11', '2025-07-02', 'Ajout, coche et stockage local.', 'https://lamanu.fr/projets/s13-todo', 'https://github.com/lamanu/s13-todo', 13, 2),
('project.jpg', 'Composant FAQ accordéon', '2025-08-19', '2025-09-07', 'Ouverture accessible au clavier.', 'https://lamanu.fr/projets/s13-faq', 'https://github.com/lamanu/s13-faq', 13, 2),
('project.jpg', 'Template article de blog', '2025-10-14', '2025-11-04', 'Mise en page Grid et table des matières.', 'https://lamanu.fr/projets/s13-blog', 'https://github.com/lamanu/s13-blog', 13, 2),

-- Étudiant 14 (Enzo Laurent - B1 Dev Web)
('project.jpg', 'Calculateur devis freelance', '2025-02-12', '2025-03-04', 'Simulation tarifaire instantanée en JS.', 'https://lamanu.fr/projets/s14-calc', 'https://github.com/lamanu/s14-calc', 14, 2),
('project.jpg', 'Barre de navigation adaptive', '2025-04-09', '2025-05-01', 'Menu burger fluide et états actifs.', 'https://lamanu.fr/projets/s14-nav', 'https://github.com/lamanu/s14-nav', 14, 2),
('project.jpg', 'Formulaire contact validé', '2025-06-18', '2025-07-09', 'Contrôle de saisie côté client.', 'https://lamanu.fr/projets/s14-form', 'https://github.com/lamanu/s14-form', 14, 2),
('project.jpg', 'Mini-jeu mémoire cartes', '2025-08-22', '2025-09-14', 'Logique de retournement et compteur.', 'https://lamanu.fr/projets/s14-jeu', 'https://github.com/lamanu/s14-jeu', 14, 2),
('project.jpg', 'Vitrine club sportif', '2025-10-19', '2025-11-11', 'Planning d''entraînements et galerie.', 'https://lamanu.fr/projets/s14-vitrine', 'https://github.com/lamanu/s14-vitrine', 14, 2),

-- Étudiant 15 (Inès Benali - B1 Dev Web)
('project.jpg', 'Livre d''or PHP/MySQL', '2025-02-16', '2025-03-10', 'Enregistrement et modération de messages.', 'https://lamanu.fr/projets/s15-livre-or', 'https://github.com/lamanu/s15-livre-or', 15, 2),
('project.jpg', 'Annuaire étudiants local', '2025-04-15', '2025-05-09', 'Recherche par nom et spécialité.', 'https://lamanu.fr/projets/s15-annuaire', 'https://github.com/lamanu/s15-annuaire', 15, 2),
('project.jpg', 'Système de modales UI', '2025-06-21', '2025-07-14', 'Gestion du focus et fermeture ESC.', 'https://lamanu.fr/projets/s15-modal', 'https://github.com/lamanu/s15-modal', 15, 2),
('project.jpg', 'Sélecteur thème clair/sombre', '2025-08-27', '2025-09-18', 'Variables CSS et persistance utilisateur.', 'https://lamanu.fr/projets/s15-theme', 'https://github.com/lamanu/s15-theme', 15, 2),
('project.jpg', 'Export CSV tableau notes', '2025-10-24', '2025-11-15', 'Génération de fichier téléchargeable.', 'https://lamanu.fr/projets/s15-export', 'https://github.com/lamanu/s15-export', 15, 2),

-- Étudiant 16 (Mathis Garnier - B1 Création / Design)
('project.jpg', 'Rendu 3D casque audio', '2025-02-07', '2025-02-28', 'Modélisation et éclairage sous Blender.', 'https://lamanu.fr/projets/s16-casque', NULL, 16, 1),
('project.jpg', 'Identité boisson glacée', '2025-04-02', '2025-04-24', 'Logo, canette et palette estivale.', 'https://lamanu.fr/projets/s16-marque', NULL, 16, 1),
('project.jpg', 'Prototype app podcast', '2025-06-04', '2025-06-27', 'Écrans lecteur et découverte Figma.', 'https://lamanu.fr/projets/s16-app', NULL, 16, 1),
('project.jpg', 'Moodboard streetwear', '2025-08-08', '2025-08-30', 'Références photo et typographies.', 'https://lamanu.fr/projets/s16-mood', NULL, 16, 1),
('project.jpg', 'Bannières promo soldes', '2025-10-06', '2025-10-29', 'Déclinaisons web multi-formats.', 'https://lamanu.fr/projets/s16-banniere', NULL, 16, 1),

-- Étudiant 17 (Chloé Chevalier - B1 Création / Design)
('project.jpg', 'Fanzine culturel B1', '2025-02-11', '2025-03-05', 'Mise en page ludique et illustrations.', 'https://lamanu.fr/projets/s17-zine', NULL, 17, 1),
('project.jpg', 'Kit carrousel Instagram', '2025-04-11', '2025-05-03', 'Templates cohérents pour créateurs.', 'https://lamanu.fr/projets/s17-insta', NULL, 17, 1),
('project.jpg', 'Charte fleuriste quartier', '2025-06-14', '2025-07-07', 'Emblème floral et rubans imprimés.', 'https://lamanu.fr/projets/s17-fleuriste', NULL, 17, 1),
('project.jpg', 'Landing page studio photo', '2025-08-18', '2025-09-10', 'Maquette éditoriale sur Figma.', 'https://lamanu.fr/projets/s17-ui', NULL, 17, 1),
('project.jpg', 'Coffret découverte thé', '2025-10-16', '2025-11-09', 'Structure boîte et étiquettes.', 'https://lamanu.fr/projets/s17-coffret', NULL, 17, 1),

-- Étudiant 18 (Noah Perrin - B1 Création / Design)
('project.jpg', 'Badges événement gaming', '2025-02-18', '2025-03-12', 'Série d''icônes vectorielles.', 'https://lamanu.fr/projets/s18-badge', NULL, 18, 1),
('project.jpg', 'Série posters rétro', '2025-04-18', '2025-05-12', 'Travail de dégradés et grain.', 'https://lamanu.fr/projets/s18-poster', NULL, 18, 1),
('project.jpg', 'Mini design system B1', '2025-06-25', '2025-07-18', 'Couleurs, boutons et espacements.', 'https://lamanu.fr/projets/s18-ds', NULL, 18, 1),
('project.jpg', 'Rendu 3D lampe bureau', '2025-08-29', '2025-09-21', 'Matériaux métal et bois sous Blender.', 'https://lamanu.fr/projets/s18-objet', NULL, 18, 1),
('project.jpg', 'Pochette EP indé', '2025-10-27', '2025-11-18', 'Visuel avant/arrière et livret.', 'https://lamanu.fr/projets/s18-vinyle', NULL, 18, 1),

-- Étudiant 19 (Sarah Dupont - B1 Marketing Digital)
('project.jpg', 'Optimisation articles blog', '2025-02-09', '2025-03-02', 'Réécriture titres, méta et maillage interne.', 'https://lamanu.fr/projets/s19-seo', NULL, 19, 3),
('project.jpg', 'Planning TikTok & Reels', '2025-04-06', '2025-04-29', 'Idées de formats et hooks hebdomadaires.', 'https://lamanu.fr/projets/s19-planning', NULL, 19, 3),
('project.jpg', 'Reporting trafic mensuel', '2025-06-09', '2025-07-01', 'Synthèse sessions, sources et rebond.', 'https://lamanu.fr/projets/s19-report', NULL, 19, 3),
('project.jpg', 'Séquence newsletter accueil', '2025-08-12', '2025-09-04', 'Objets d''email et tests A/B simples.', 'https://lamanu.fr/projets/s19-news', NULL, 19, 3),
('project.jpg', 'Benchmark comptes locaux', '2025-10-11', '2025-11-03', 'Comparatif fréquence et engagement.', 'https://lamanu.fr/projets/s19-bench', NULL, 19, 3),

-- Étudiant 20 (Yanis Roche - B1 Marketing Digital)
('project.jpg', 'Formats courts lancement', '2025-02-14', '2025-03-08', 'Scripts et montages orientés rétention.', 'https://lamanu.fr/projets/s20-shorts', NULL, 20, 3),
('project.jpg', 'Recherche mots-clés locaux', '2025-04-14', '2025-05-07', 'Cartographie d''intentions de recherche.', 'https://lamanu.fr/projets/s20-mots', NULL, 20, 3),
('project.jpg', 'Suivi campagnes organiques', '2025-06-16', '2025-07-10', 'Tableau de suivi des publications.', 'https://lamanu.fr/projets/s20-stats', NULL, 20, 3),
('project.jpg', 'Animation communauté Discord', '2025-08-20', '2025-09-12', 'Rituels hebdomadaires et sondages.', 'https://lamanu.fr/projets/s20-commu', NULL, 20, 3),
('project.jpg', 'Tests accroches landing', '2025-10-21', '2025-11-14', 'Variantes de titres et boutons.', 'https://lamanu.fr/projets/s20-cta', NULL, 20, 3),

-- Étudiant 21 (Lola Marchand - B1 Marketing Digital)
('project.jpg', 'Charte éditoriale marque', '2025-02-19', '2025-03-14', 'Ton de voix, lexique et règles de rédaction.', 'https://lamanu.fr/projets/s21-edito', NULL, 21, 3),
('project.jpg', 'Audit balisage on-page', '2025-04-22', '2025-05-16', 'Correction H1/H2, alt images et URLs.', 'https://lamanu.fr/projets/s21-audit', NULL, 21, 3),
('project.jpg', 'Dashboard acquisition B1', '2025-06-28', '2025-07-21', 'Vue consolidée réseaux et recherche.', 'https://lamanu.fr/projets/s21-dash', NULL, 21, 3),
('project.jpg', 'Brief campagne UGC', '2025-09-03', '2025-09-26', 'Cadrage créateurs et livrables.', 'https://lamanu.fr/projets/s21-ugc', NULL, 21, 3),
('project.jpg', 'Bilan trimestriel contenu', '2025-10-29', '2025-11-22', 'Recommandations pour le trimestre suivant.', 'https://lamanu.fr/projets/s21-bilan', NULL, 21, 3);

-- Compétences des étudiants (1 à 21)
INSERT INTO `student_skill` (`student_id`, `skill_id`) VALUES
(1, 1), (1, 2), (1, 3),
(2, 4), (2, 5), (2, 6),
(3, 4), (3, 5), (3, 6), (3, 7),
(4, 4), (4, 5), (4, 7), (4, 10),
(5, 1), (5, 3),
(6, 4), (6, 5), (6, 6), (6, 7),
(7, 4), (7, 5), (7, 6), (7, 8),
(8, 4), (8, 5), (8, 6), (8, 7),
(9, 1), (9, 3),
(10, 1), (10, 3),
(11, 1), (11, 3),
(12, 1), (12, 2), (12, 3),
(13, 4), (13, 5), (13, 6),
(14, 4), (14, 5), (14, 6),
(15, 4), (15, 5), (15, 7),
(16, 1), (16, 2), (16, 3),
(17, 1), (17, 3), (17, 12),
(18, 1), (18, 2), (18, 3),
(19, 11), (19, 12), (19, 13),
(20, 11), (20, 12), (20, 13),
(21, 1), (21, 11), (21, 13);

-- Compétences des projets (1 à 105)
INSERT INTO `project_skill` (`project_id`, `skill_id`) VALUES
-- Projets 1..50
(1, 1), (1, 3), (2, 1), (2, 3), (3, 1), (3, 3), (4, 1), (4, 3), (5, 2), (5, 3),
(6, 4), (6, 5), (7, 4), (7, 5), (7, 6), (8, 1), (8, 4), (8, 5), (9, 4), (9, 5), (9, 6), (10, 1), (10, 4), (10, 5),
(11, 6), (11, 7), (12, 4), (12, 5), (12, 6), (13, 7), (13, 9), (14, 2), (14, 3), (15, 4), (15, 5), (15, 7),
(16, 5), (16, 6), (16, 8), (17, 4), (17, 5), (17, 6), (18, 7), (18, 10), (19, 7), (19, 10), (20, 4), (20, 6), (20, 7),
(21, 1), (21, 3), (22, 3), (22, 12), (23, 1), (23, 3), (24, 1), (24, 3), (24, 12), (25, 1), (25, 3),
(26, 4), (26, 11), (26, 13), (27, 11), (27, 12), (28, 11), (28, 13), (29, 11), (29, 13), (30, 12), (30, 13),
(31, 4), (31, 5), (31, 6), (32, 1), (32, 4), (32, 5), (33, 6), (33, 7), (33, 8), (34, 4), (34, 5), (34, 8), (35, 4), (35, 5), (35, 6),
(36, 4), (36, 5), (36, 6), (37, 4), (37, 5), (37, 7), (38, 6), (38, 7), (39, 4), (39, 5), (40, 4), (40, 6), (40, 7),
(41, 1), (41, 3), (42, 1), (42, 3), (43, 1), (43, 3), (44, 1), (44, 3), (45, 1), (45, 3),
(46, 1), (46, 3), (47, 1), (47, 3), (48, 2), (48, 3), (49, 1), (49, 3), (50, 1), (50, 3),
-- Projets 51..105 (étudiants 11 à 21)
(51, 1), (51, 3), (52, 1), (52, 3), (53, 1), (54, 1), (54, 3), (55, 1), (55, 3),
(56, 1), (56, 3), (57, 1), (57, 4), (58, 2), (58, 3), (59, 1), (59, 3), (60, 1), (60, 3),
(61, 4), (61, 5), (62, 4), (62, 6), (63, 4), (63, 5), (63, 6), (64, 4), (64, 5), (64, 6), (65, 4), (65, 5),
(66, 6), (67, 4), (67, 5), (68, 4), (68, 5), (68, 6), (69, 6), (70, 4), (70, 5), (70, 6),
(71, 4), (71, 7), (72, 4), (72, 7), (73, 4), (73, 5), (73, 6), (74, 5), (74, 6), (75, 6), (75, 7),
(76, 2), (76, 3), (77, 1), (77, 3), (78, 1), (79, 1), (79, 3), (80, 1), (80, 3),
(81, 1), (81, 3), (82, 1), (82, 12), (83, 1), (83, 3), (84, 1), (85, 1), (85, 3),
(86, 1), (86, 3), (87, 1), (87, 3), (88, 1), (89, 2), (89, 3), (90, 1), (90, 3),
(91, 11), (91, 13), (92, 12), (92, 13), (93, 13), (94, 11), (94, 13), (95, 12), (95, 13),
(96, 12), (96, 13), (97, 11), (97, 13), (98, 12), (98, 13), (99, 12), (100, 11), (100, 13),
(101, 11), (101, 12), (102, 11), (103, 13), (104, 12), (104, 13), (105, 11), (105, 13);