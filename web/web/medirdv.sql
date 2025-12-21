-- medirdv.sql - Script complet pour l'import dans phpMyAdmin (XAMPP)
-- Création de la base de données
CREATE DATABASE IF NOT EXISTS medirdv;
USE medirdv;

-- Table des patients
CREATE TABLE IF NOT EXISTS patients (
    id_patient INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des médecins
CREATE TABLE IF NOT EXISTS medecins (
    id_medecin INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    specialite VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des rendez-vous
CREATE TABLE IF NOT EXISTS rendezvous (
    id_rdv INT AUTO_INCREMENT PRIMARY KEY,
    id_patient INT NOT NULL,
    id_medecin INT NOT NULL,
    date_rdv DATE NOT NULL,
    heure VARCHAR(5) NOT NULL,
    statut ENUM('confirmé', 'annulé', 'terminé') NOT NULL DEFAULT 'confirmé',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_patient) REFERENCES patients(id_patient),
    FOREIGN KEY (id_medecin) REFERENCES medecins(id_medecin)
);

-- Insertion de données de test
-- Patients
INSERT INTO patients (nom, prenom, email, telephone) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', '0612345678'),
('Martin', 'Sophie', 'sophie.martin@email.com', '0623456789'),
('Durand', 'Pierre', 'pierre.durand@email.com', '0634567890'),
('Leroy', 'Marie', 'marie.leroy@email.com', '0645678901'),
('Moreau', 'Julien', 'julien.moreau@email.com', '0656789012');

-- Médecins
INSERT INTO medecins (nom, specialite, email, telephone) VALUES
('Lefebvre', 'Généraliste', 'dr.lefebvre@email.com', '0712345678'),
('Bernard', 'Cardiologue', 'dr.bernard@email.com', '0723456789'),
('Thomas', 'Dermatologue', 'dr.thomas@email.com', '0734567890'),
('Petit', 'Ophtalmologue', 'dr.petit@email.com', '0745678901'),
('Robert', 'Pédiatre', 'dr.robert@email.com', '0756789012'),
('Richard', 'Gynécologue', 'dr.richard@email.com', '0767890123'),
('Duval', 'Psychiatre', 'dr.duval@email.com', '0778901234'),
('Dubois', 'Neurologue', 'dr.dubois@email.com', '0789012345');

-- Rendez-vous (avec dates relatives à aujourd'hui pour faciliter les tests)
INSERT INTO rendezvous (id_patient, id_medecin, date_rdv, heure, statut) VALUES
(1, 1, DATE_ADD(CURRENT_DATE(), INTERVAL 2 DAY), '09:00', 'confirmé'),
(2, 3, DATE_ADD(CURRENT_DATE(), INTERVAL 3 DAY), '10:30', 'confirmé'),
(3, 2, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), '14:00', 'confirmé'),
(4, 5, DATE_ADD(CURRENT_DATE(), INTERVAL 5 DAY), '11:00', 'confirmé'),
(5, 4, DATE_ADD(CURRENT_DATE(), INTERVAL 4 DAY), '15:30', 'confirmé'),
(1, 2, DATE_ADD(CURRENT_DATE(), INTERVAL 7 DAY), '10:00', 'confirmé'),
(3, 1, DATE_ADD(CURRENT_DATE(), INTERVAL 6 DAY), '11:30', 'confirmé'),
(2, 2, DATE_ADD(CURRENT_DATE(), INTERVAL 2 DAY), '16:00', 'confirmé'),
(4, 3, DATE_ADD(CURRENT_DATE(), INTERVAL 3 DAY), '09:30', 'confirmé'),
(5, 1, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), '14:30', 'confirmé');
-- Ajouter le champ password dans la table patients
ALTER TABLE patients 
ADD COLUMN password VARCHAR(255) NULL AFTER telephone;

-- Ajouter le champ password dans la table medecins
ALTER TABLE medecins 
ADD COLUMN password VARCHAR(255) NULL AFTER telephone;

-- Mettre à jour les utilisateurs existants avec le mot de passe par défaut 'demo'
-- Dans un environnement de production, cela devrait être fait différemment
-- par exemple, en envoyant des emails pour définir un nouveau mot de passe
UPDATE patients SET password = '$2y$10$Wqt2wr.7YpQjgUKHHGSRYeRcMprjEf7Ao2qCgqSu9k1eWKO9hReeW'; -- Hash de 'demo'
UPDATE medecins SET password = '$2y$10$Wqt2wr.7YpQjgUKHHGSRYeRcMprjEf7Ao2qCgqSu9k1eWKO9hReeW'; -- Hash de 'demo'