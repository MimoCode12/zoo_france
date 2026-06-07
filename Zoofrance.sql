
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;



CREATE TABLE `zoo` (
  `n_zoo`       INT(11)      NOT NULL AUTO_INCREMENT,
  `nom`         VARCHAR(100) NOT NULL,
  `ville`       VARCHAR(100) NOT NULL,
  `code_postal` VARCHAR(10)  NOT NULL,
  `adresse`     VARCHAR(255) NOT NULL,
  PRIMARY KEY (`n_zoo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `zoo` (`n_zoo`, `nom`, `ville`, `code_postal`, `adresse`) VALUES
(1,  'Zoo de Beauval',      'Saint-Aignan',       '41110', 'Avenue du Blanc'),
(2,  'Zoo de Paris',        'Paris',               '75012', 'Avenue Daumesnil'),
(3,  'Zoo de La Fleche',    'La Fleche',           '72200', 'Le Tertre Rouge'),
(4,  'Zoo de Thoiry',       'Thoiry',              '78770', 'Rue du Pavillon'),
(5,  'Zoo de Lille',        'Lille',               '59000', 'Avenue Mathias Delobel'),
(6,  'Zoo de Lyon',         'Lyon',                '69006', 'Parc de la Tete d Or'),
(7,  'Zoo de Mulhouse',     'Mulhouse',            '68100', 'Rue du Jardin Zoologique'),
(8,  'Zoo de Montpellier',  'Montpellier',         '34090', 'Avenue Agropolis'),
(9,  'Zoo de Cerza',        'Hermival-les-Vaux',   '14100', 'D143'),
(10, 'Zoo de Pont-Scorff',  'Pont-Scorff',         '56620', 'Keruisseau');



CREATE TABLE `espece` (
  `n_espece`           INT(11)      NOT NULL AUTO_INCREMENT,
  `nom_espece`         VARCHAR(100) NOT NULL,
  `famille`            VARCHAR(100) NOT NULL,
  `regime_alimentaire` VARCHAR(20)  NOT NULL,
  `dangerosite`        INT(11)      NOT NULL,
  `description`        TEXT         DEFAULT NULL,
  PRIMARY KEY (`n_espece`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `espece` (`n_espece`, `nom_espece`, `famille`, `regime_alimentaire`, `dangerosite`, `description`) VALUES
(1,  'Pingouin',    'Spheniscide',  'carnivore', 1, 'Oiseau marin se nourrissant principalement de poissons.'),
(2,  'Loup',        'Canide',       'carnivore', 4, 'Mammifere carnivore vivant souvent en meute.'),
(3,  'Lion',        'Felide',       'carnivore', 5, 'Grand felin vivant en groupe.'),
(4,  'Elephant',    'Elephantide',  'herbivore', 4, 'Grand mammifere terrestre herbivore.'),
(5,  'Girafe',      'Giraffide',    'herbivore', 2, 'Animal herbivore connu pour son long cou.'),
(6,  'Chevre',      'Bovide',       'herbivore', 1, 'Mammifere herbivore domestique ou sauvage.'),
(7,  'Serpent',     'Reptile',      'carnivore', 4, 'Reptile carnivore sans pattes.'),
(8,  'Chimpanze',   'Hominide',     'omnivore',  3, 'Grand primate omnivore proche de l humain.'),
(9,  'Panda roux',  'Ailuride',     'herbivore', 1, 'Petit mammifere arboricole principalement herbivore.'),
(10, 'Zebre',       'Equide',       'herbivore', 2, 'Animal herbivore reconnaissable a ses rayures.'),
(11, 'Tigre',       'Felide',       'carnivore', 5, 'Grand felin solitaire et carnivore.'),
(12, 'Gazelle',     'Bovide',       'herbivore', 2, 'Animal herbivore rapide vivant dans les plaines.');



CREATE TABLE `utilisateur` (
  `id_utilisateur` INT(11)      NOT NULL AUTO_INCREMENT,
  `nom`            VARCHAR(100) NOT NULL,
  `prenom`         VARCHAR(100) NOT NULL,
  `login`          VARCHAR(50)  NOT NULL,
  `mot_de_passe`   VARCHAR(255) NOT NULL,
  `role`           VARCHAR(30)  NOT NULL,
  `actif`          TINYINT(1)   DEFAULT 1,
  `n_zoo`          INT(11)      DEFAULT NULL,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `uq_login` (`login`),
  CONSTRAINT `fk_utilisateur_zoo` FOREIGN KEY (`n_zoo`) REFERENCES `zoo` (`n_zoo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `login`, `mot_de_passe`, `role`, `actif`, `n_zoo`) VALUES
(1,  'Ben Hassine',    'Mayssa', 'Mayssa',          'admin123', 'administrateur', 1, NULL),
(2,  'Plouhinec',   'Morgane',    'Morgane',  'pass123',  'gestionnaire',   1, 1),
(3,  'Wisetchid',   'Pichaya',      'Pichaya',  'pass123',  'gestionnaire',   1, 2),
(4,  'Bernard',  'Sophie',    'gestionnaire3',  'pass123',  'gestionnaire',   1, 3),
(5,  'Petit',    'Lucas',     'gestionnaire4',  'pass123',  'gestionnaire',   1, 4),
(6,  'Robert',   'Emma',      'gestionnaire5',  'pass123',  'gestionnaire',   1, 5),
(7,  'Moreau',   'Hugo',      'gestionnaire6',  'pass123',  'gestionnaire',   1, 6),
(8,  'Leroy',    'Ines',      'gestionnaire7',  'pass123',  'gestionnaire',   1, 7),
(9,  'Roux',     'Nathan',    'gestionnaire8',  'pass123',  'gestionnaire',   1, 8),
(10, 'Fournier', 'Lea',       'gestionnaire9',  'pass123',  'gestionnaire',   1, 9),
(11, 'Girard',   'Tom',       'gestionnaire10', 'pass123',  'gestionnaire',   1, 10),
(12, 'Mercier',  'Noah',      'transporteur1',  'pass123',  'transporteur',   1, NULL),
(13, 'Lambert',  'Jade',      'transporteur2',  'pass123',  'transporteur',   1, NULL);



CREATE TABLE `animal` (
  `n_animal`    INT(11)      NOT NULL AUTO_INCREMENT,
  `nom`         VARCHAR(100) NOT NULL,
  `age`         INT(11)      NOT NULL,
  `sexe`        CHAR(1)      NOT NULL,
  `statut`      VARCHAR(30)  NOT NULL,
  `date_arrivee` DATE        NOT NULL,
  `n_espece`    INT(11)      NOT NULL,
  `n_zoo`       INT(11)      NOT NULL,
  PRIMARY KEY (`n_animal`),
  CONSTRAINT `fk_animal_espece` FOREIGN KEY (`n_espece`) REFERENCES `espece` (`n_espece`),
  CONSTRAINT `fk_animal_zoo`    FOREIGN KEY (`n_zoo`)    REFERENCES `zoo` (`n_zoo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `animal` (`n_animal`, `nom`, `age`, `sexe`, `statut`, `date_arrivee`, `n_espece`, `n_zoo`) VALUES
(1,  'Pingo',    4,  'M', 'present', '2022-01-10', 1,  1),
(2,  'Luna',     3,  'F', 'present', '2023-04-12', 1,  1),
(3,  'Rajah',    7,  'F', 'present', '2021-11-20', 11, 1),
(4,  'Sherkan',  9,  'M', 'present', '2020-08-15', 11, 1),
(5,  'Akela',    7,  'M', 'present', '2021-03-15', 2,  2),
(6,  'Rama',     5,  'F', 'present', '2022-09-18', 2,  2),
(7,  'Gazou',    3,  'F', 'present', '2024-04-03', 12, 2),
(8,  'Flash',    4,  'M', 'present', '2023-06-21', 12, 2),
(9,  'Simba',    8,  'M', 'present', '2020-06-20', 3,  3),
(10, 'Nala',     6,  'F', 'present', '2021-07-14', 3,  3),
(11, 'Kovu',     5,  'M', 'present', '2022-02-11', 3,  3),
(12, 'Dumbo',    15, 'M', 'present', '2019-09-10', 4,  4),
(13, 'Babar',    18, 'M', 'present', '2018-05-22', 4,  4),
(14, 'Maya',     12, 'F', 'present', '2020-10-30', 4,  4),
(15, 'Melman',   10, 'M', 'present', '2020-03-05', 5,  5),
(16, 'Gigi',     7,  'F', 'present', '2021-12-09', 5,  5),
(17, 'Tania',    6,  'F', 'present', '2022-11-17', 5,  5),
(18, 'Bella',    5,  'F', 'present', '2023-02-12', 6,  6),
(19, 'Biquette', 4,  'F', 'present', '2023-05-24', 6,  6),
(20, 'Billy',    6,  'M', 'present', '2021-01-19', 6,  6),
(21, 'Kaa',      6,  'F', 'present', '2022-07-18', 7,  7),
(22, 'Nagini',   8,  'F', 'present', '2020-09-13', 7,  7),
(23, 'Python',   10, 'M', 'present', '2019-04-28', 7,  7),
(24, 'Coco',     9,  'M', 'present', '2021-11-08', 8,  8),
(25, 'Chita',    7,  'F', 'present', '2022-03-16', 8,  8),
(26, 'Milo',     5,  'M', 'present', '2023-10-02', 8,  8),
(27, 'Pandi',    4,  'F', 'present', '2023-08-09', 9,  9),
(28, 'Rouxie',   3,  'F', 'present', '2024-01-25', 9,  9),
(29, 'Tao',      5,  'M', 'present', '2022-06-06', 9,  9),
(30, 'Zara',     5,  'F', 'present', '2023-01-15', 10, 10),
(31, 'Rayure',   6,  'M', 'present', '2022-04-04', 10, 10),
(32, 'Ziggy',    4,  'M', 'present', '2023-09-19', 10, 10);



CREATE TABLE `transport` (
  `n_transport`        INT(11)     NOT NULL AUTO_INCREMENT,
  `n_animal`           INT(11)     NOT NULL,
  `lieu_depart`        INT(11)     NOT NULL,
  `lieu_arrivee`       INT(11)     NOT NULL,
  `id_transporteur`    INT(11)     NOT NULL,
  `jour_depart`        DATE        NOT NULL,
  `jour_arrivee_prevue` DATE       NOT NULL,
  `jour_arrivee_reelle` DATE       DEFAULT NULL,
  `statut_transport`   VARCHAR(30) NOT NULL,
  `commentaire`        TEXT        DEFAULT NULL,
  PRIMARY KEY (`n_transport`),
  CONSTRAINT `fk_transport_animal`    FOREIGN KEY (`n_animal`)        REFERENCES `animal`      (`n_animal`),
  CONSTRAINT `fk_transport_depart`    FOREIGN KEY (`lieu_depart`)     REFERENCES `zoo`         (`n_zoo`),
  CONSTRAINT `fk_transport_arrivee`   FOREIGN KEY (`lieu_arrivee`)    REFERENCES `zoo`         (`n_zoo`),
  CONSTRAINT `fk_transporteur`        FOREIGN KEY (`id_transporteur`) REFERENCES `utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `transport` (`n_transport`, `n_animal`, `lieu_depart`, `lieu_arrivee`, `id_transporteur`, `jour_depart`, `jour_arrivee_prevue`, `jour_arrivee_reelle`, `statut_transport`, `commentaire`) VALUES
(2, 1, 1, 2, 12, '2026-06-02', '2026-06-03', NULL, 'En cours', 'Transport commencé par le transporteur');



CREATE VIEW `vue_zoo_1`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 1;
CREATE VIEW `vue_zoo_2`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 2;
CREATE VIEW `vue_zoo_3`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 3;
CREATE VIEW `vue_zoo_4`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 4;
CREATE VIEW `vue_zoo_5`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 5;
CREATE VIEW `vue_zoo_6`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 6;
CREATE VIEW `vue_zoo_7`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 7;
CREATE VIEW `vue_zoo_8`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 8;
CREATE VIEW `vue_zoo_9`  AS SELECT * FROM `zoo` WHERE `n_zoo` = 9;
CREATE VIEW `vue_zoo_10` AS SELECT * FROM `zoo` WHERE `n_zoo` = 10;

CREATE VIEW `vue_animaux_zoo_1`  AS SELECT * FROM `animal` WHERE `n_zoo` = 1;
CREATE VIEW `vue_animaux_zoo_2`  AS SELECT * FROM `animal` WHERE `n_zoo` = 2;
CREATE VIEW `vue_animaux_zoo_3`  AS SELECT * FROM `animal` WHERE `n_zoo` = 3;
CREATE VIEW `vue_animaux_zoo_4`  AS SELECT * FROM `animal` WHERE `n_zoo` = 4;
CREATE VIEW `vue_animaux_zoo_5`  AS SELECT * FROM `animal` WHERE `n_zoo` = 5;
CREATE VIEW `vue_animaux_zoo_6`  AS SELECT * FROM `animal` WHERE `n_zoo` = 6;
CREATE VIEW `vue_animaux_zoo_7`  AS SELECT * FROM `animal` WHERE `n_zoo` = 7;
CREATE VIEW `vue_animaux_zoo_8`  AS SELECT * FROM `animal` WHERE `n_zoo` = 8;
CREATE VIEW `vue_animaux_zoo_9`  AS SELECT * FROM `animal` WHERE `n_zoo` = 9;
CREATE VIEW `vue_animaux_zoo_10` AS SELECT * FROM `animal` WHERE `n_zoo` = 10;
