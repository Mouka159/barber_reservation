-- =====================================================================
--  Base de données : barber   (Barber & Coiffeuse Booking System)
--  Compatible MySQL 5.7+ / MariaDB 10.2.3+ (XAMPP / WAMP / Laragon)
--
--  Déduite de : admis/db.php, logique/*.php, page/*.php, board/*.php,
--               cahier de charge.md et des maquettes (pv.html, reser.html).
--
--  ATTENTION : si tu as déjà une base `barber` avec des données,
--  exporte-la d'abord (phpMyAdmin > Exporter). Ce script n'efface rien :
--  si les tables existent déjà, l'import s'arrête avec une erreur.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS barber
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE barber;

-- ---------------------------------------------------------------------
-- 1. utilisateurs : comptes (clients, employés qui se connectent, admin)
--    Colonnes issues de logique/inscription.php (nom_user, email_user,
--    telephone, mot_de_passe) + rôle pour séparer client / employé / admin.
-- ---------------------------------------------------------------------
CREATE TABLE utilisateurs (
  id_utilisateur INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_user       VARCHAR(100) NOT NULL,
  email_user     VARCHAR(150) NOT NULL,
  telephone      VARCHAR(20)  NOT NULL,
  mot_de_passe   VARCHAR(255) NOT NULL COMMENT 'hash produit par password_hash(), jamais le mot de passe en clair',
  role           ENUM('client','employe','admin') NOT NULL DEFAULT 'client',
  date_creation  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_utilisateur),
  UNIQUE KEY uq_utilisateurs_email (email_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. employes : coiffeurs / barbiers (liste déroulante de reservation.php,
--    cartes de board/employe.php : poste, téléphone, email, Disponible/Absent)
--    id_utilisateur est facultatif : il relie l'employé à son compte de
--    connexion (planning, scan du QR code à l'accueil).
--    `actif` permet de « supprimer » un coiffeur sans casser l'historique.
-- ---------------------------------------------------------------------
CREATE TABLE employes (
  id_employe     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_utilisateur INT UNSIGNED NULL,
  nom_employe    VARCHAR(100) NOT NULL,
  poste          VARCHAR(60)  NOT NULL DEFAULT 'Coiffeur',
  telephone      VARCHAR(20)  NULL,
  email          VARCHAR(150) NULL,
  photo          VARCHAR(255) NULL,
  disponible     TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1 = Disponible, 0 = Absent',
  actif          TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '0 = ancien employé, masqué du formulaire',
  date_creation  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_employe),
  UNIQUE KEY uq_employes_utilisateur (id_utilisateur),
  CONSTRAINT fk_employes_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs (id_utilisateur)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. services : prestations (id_service, nom_service lus par reservation.php ;
--    prix / durée / type demandés par le cahier des charges)
--    Le prix est en FCFA, donc sans décimales.
-- ---------------------------------------------------------------------
CREATE TABLE services (
  id_service      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nom_service     VARCHAR(100)  NOT NULL,
  description     VARCHAR(255)  NULL,
  type_prestation VARCHAR(50)   NULL COMMENT 'homme, femme, barbe, soin...',
  prix            INT UNSIGNED  NOT NULL DEFAULT 0 COMMENT 'en FCFA',
  duree_minutes   SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  actif           TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (id_service),
  UNIQUE KEY uq_services_nom (nom_service)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. disponibilites : horaires de travail par employé et par jour
--    (cahier des charges : « gérer leurs disponibilités »)
--    jour_semaine : 1 = lundi ... 7 = dimanche
-- ---------------------------------------------------------------------
CREATE TABLE disponibilites (
  id_disponibilite INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_employe       INT UNSIGNED NOT NULL,
  jour_semaine     TINYINT UNSIGNED NOT NULL,
  heure_debut      TIME NOT NULL,
  heure_fin        TIME NOT NULL,
  PRIMARY KEY (id_disponibilite),
  UNIQUE KEY uq_dispo (id_employe, jour_semaine, heure_debut),
  CONSTRAINT fk_dispo_employe
    FOREIGN KEY (id_employe) REFERENCES employes (id_employe)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT ck_dispo_jour  CHECK (jour_semaine BETWEEN 1 AND 7),
  CONSTRAINT ck_dispo_heure CHECK (heure_fin > heure_debut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. reservation : cœur de l'application
--    - nom_user / email_user / telephone : saisis dans le formulaire
--      (la réservation fonctionne aussi sans compte : id_utilisateur NULL)
--    - date_rdv / heure_rdv / photo_style : noms repris de logique/reservation.php
--    - fichier_qr, token_ticket, ticket_pdf : QR code, lien de ticket et PDF
--    - statut : en_attente / confirmee / terminee / annulee
--    - creneau_actif + index UNIQUE : interdit deux réservations non annulées
--      pour le même employé à la même date et à la même heure, tout en
--      permettant de reprendre un créneau annulé.
-- ---------------------------------------------------------------------
CREATE TABLE reservation (
  id_reservation INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_utilisateur INT UNSIGNED NULL,
  id_service     INT UNSIGNED NOT NULL,
  id_employe     INT UNSIGNED NOT NULL,
  nom_user       VARCHAR(100) NOT NULL,
  email_user     VARCHAR(150) NOT NULL,
  telephone      VARCHAR(20)  NOT NULL,
  date_rdv       DATE         NOT NULL,
  heure_rdv      TIME         NOT NULL,
  photo_style    VARCHAR(255) NULL COMMENT 'nom du fichier dans le dossier uploade/',
  fichier_qr     VARCHAR(255) NULL COMMENT 'nom du fichier SVG dans le dossier qrcode/',
  token_ticket   CHAR(32)     NULL COMMENT 'jeton aléatoire placé dans l''URL du QR code',
  ticket_pdf     VARCHAR(255) NULL,
  statut         ENUM('en_attente','confirmee','terminee','annulee') NOT NULL DEFAULT 'confirmee',
  date_creation  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  creneau_actif  VARCHAR(40)
    GENERATED ALWAYS AS (
      IF(statut = 'annulee', NULL, CONCAT(id_employe, '#', date_rdv, '#', heure_rdv))
    ) VIRTUAL,
  PRIMARY KEY (id_reservation),
  UNIQUE KEY uq_reservation_creneau (creneau_actif),
  UNIQUE KEY uq_reservation_token (token_ticket),
  KEY idx_reservation_date (date_rdv),
  KEY idx_reservation_statut (statut),
  KEY idx_reservation_service (id_service),
  KEY idx_reservation_employe (id_employe),
  KEY idx_reservation_utilisateur (id_utilisateur),
  CONSTRAINT fk_reservation_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs (id_utilisateur)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_reservation_service
    FOREIGN KEY (id_service) REFERENCES services (id_service)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_reservation_employe
    FOREIGN KEY (id_employe) REFERENCES employes (id_employe)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. messages_contact : formulaire « contact » de page/acceuil.php
--    (champs name, email, message)
-- ---------------------------------------------------------------------
CREATE TABLE messages_contact (
  id_message INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom        VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  message    TEXT         NOT NULL,
  lu         TINYINT(1)   NOT NULL DEFAULT 0,
  date_envoi TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_message)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Vues : tableau de bord et statistiques du cahier des charges
-- (les annulations ne comptent pas dans les statistiques)
-- ---------------------------------------------------------------------
CREATE VIEW v_reservations_detail AS
SELECT r.id_reservation, r.nom_user, r.email_user, r.telephone,
       s.nom_service, s.prix, e.nom_employe,
       r.date_rdv, r.heure_rdv, r.statut, r.photo_style, r.date_creation
FROM reservation r
JOIN services s ON s.id_service = r.id_service
JOIN employes e ON e.id_employe = r.id_employe;

CREATE VIEW v_stats_services AS
SELECT s.id_service, s.nom_service, COUNT(r.id_reservation) AS nb_reservations
FROM services s
LEFT JOIN reservation r ON r.id_service = s.id_service AND r.statut <> 'annulee'
GROUP BY s.id_service, s.nom_service;

CREATE VIEW v_stats_employes AS
SELECT e.id_employe, e.nom_employe, COUNT(r.id_reservation) AS nb_reservations
FROM employes e
LEFT JOIN reservation r ON r.id_employe = e.id_employe AND r.statut <> 'annulee'
GROUP BY e.id_employe, e.nom_employe;

-- ---------------------------------------------------------------------
-- Données de départ
-- Services et prix : tableau « Nos services » de page/acceuil.php.
-- La durée n'est indiquée nulle part dans le code : 30 min par défaut,
-- à ajuster.
-- ---------------------------------------------------------------------
INSERT INTO services (nom_service, description, type_prestation, prix) VALUES
  ('Coupe homme',     'Coupe classique ou moderne selon le style',     'homme', 5000),
  ('Taille de barbe', 'Rasage, contour, soin hydratant',               'barbe', 3000),
  ('Coiffure femme',  'Brushing, coloration, tresses, chignon',        'femme', 6000),
  ('Soin capillaire', 'Masque nourrissant, traitement anti-chute',     'soin',  4000);

-- Employé d'exemple (nom vu dans board/employe.php) : sans lui, la liste
-- déroulante de la page de réservation serait vide.
INSERT INTO employes (nom_employe, poste) VALUES
  ('Jean Kodjo', 'Coiffeur');

-- Compte administrateur : à créer toi-même, avec un hash généré en PHP :
--   echo password_hash('TON_MOT_DE_PASSE', PASSWORD_DEFAULT);
-- puis (décommente et remplace) :
-- INSERT INTO utilisateurs (nom_user, email_user, telephone, mot_de_passe, role)
-- VALUES ('Admin', 'admin@exemple.com', '00000000', '<hash_ici>', 'admin');
