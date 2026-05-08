-- Database Initialization for Espace Citoyen

CREATE DATABASE IF NOT EXISTS espace_citoyen;
USE espace_citoyen;

-- Users table (inscription : nom, prénom, email, nationalité, profession + mot de passe)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    nationality VARCHAR(100) NOT NULL,
    profession VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Consultations table
CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(500) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(512),
    status VARCHAR(20) NOT NULL DEFAULT 'open',
    theme_slug VARCHAR(64) NOT NULL DEFAULT '',
    appreciations INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Opinions (Comments) table
CREATE TABLE IF NOT EXISTS opinions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultation_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Consultations (alignées sur l’espace citoyen CESE — titres, appréciations, statuts)
INSERT INTO consultations (title, description, image_url, status, theme_slug, appreciations, created_at) VALUES
('Modernisation des Infrastructures et Services de Base (Eau, Électricité) - Édition 2025', 'Consultation citoyenne sur l''accès à l''eau, à l''électricité et la modernisation des services de base pour les territoires. Votre avis éclaire les priorités du CESE.', 'https://images.unsplash.com/photo-1621905252585-e3f71d9423af?auto=format&fit=crop&w=1200&q=80', 'open', 'infrastructures', 16, '2025-06-15 12:00:00'),
('Diversification de l''Économie post-pétrole - Édition 2023', 'Partagez vos propositions pour une économie plus résiliente et diversifiée, au service du développement national.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80', 'open', 'economie', 52, '2025-06-14 12:00:00'),
('Accompagnement de l''Entrepreneuriat Féminin et Secteur Informel - Édition 2024', 'Consultation sur l''autonomisation économique des femmes et l''accompagnement des activités du secteur informel.', 'https://images.unsplash.com/photo-1556761176-b413da4baf72?auto=format&fit=crop&w=1200&q=80', 'open', 'entrepreneuriat', 7, '2025-06-13 12:00:00'),
('Adéquation Emploi-Formation pour la Jeunesse Congolaise - Édition 2026', 'Quelles formations et quels dispositifs pour mieux préparer les jeunes à l''emploi ? Exprimez-vous.', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80', 'open', 'emploi', 139, '2025-06-12 12:00:00'),
('Adéquation Emploi-Formation pour la Jeunesse Congolaise (Consultation N°905)', 'Consultation citoyenne sur l''adéquation entre l''offre de formation et les besoins du marché du travail.', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80', 'open', 'emploi', 150, '2025-06-11 12:00:00'),
('Diversification de l''Économie post-pétrole (Consultation N°725)', 'Vos contributions pour des filières économiques durables au-delà du pétrole.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80', 'open', 'economie', 32, '2025-06-10 12:00:00'),
('Amélioration du Système de Santé de Proximité et CAMU (Consultation N°403)', 'Renforcer la santé de proximité et la couverture maladie universelle : partagez vos constats et idées.', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80', 'open', 'sante', 14, '2025-06-09 12:00:00'),
('Amélioration du Système de Santé de Proximité et CAMU - Édition 2024', 'Bilan et perspectives pour la santé communautaire et le CAMU. Consultation close — résultats intégrés aux travaux du CESE.', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80', 'closed', 'sante', 112, '2025-06-08 12:00:00'),
('Adéquation Emploi-Formation pour la Jeunesse Congolaise (Consultation N°839)', 'Consultation terminée sur les parcours emploi-formation. Les synthèses sont disponibles auprès du CESE.', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80', 'closed', 'emploi', 39, '2025-06-07 12:00:00'),
('Amélioration du Système de Santé de Proximité et CAMU - Édition 2023', 'Consultation citoyenne sur l''accès aux soins de proximité et la qualité des services de santé.', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80', 'open', 'sante', 38, '2025-06-06 12:00:00'),
('Préservation du Bassin du Congo et Lutte contre le Changement Climatique (Consultation N°603)', 'Consultation close sur la préservation écologique du bassin du Congo et l''adaptation climatique.', 'https://images.unsplash.com/photo-1441974236537-42073c36f0f8?auto=format&fit=crop&w=1200&q=80', 'closed', 'environnement', 50, '2025-06-05 12:00:00'),
('Diversification de l''Économie post-pétrole (Consultation N°245)', 'Propositions citoyennes pour accélérer la diversification économique du pays.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80', 'open', 'economie', 49, '2025-06-04 12:00:00'),
('Préservation du Bassin du Congo et Lutte contre le Changement Climatique - Édition 2024', 'Consultation terminée — enjeux forestiers, biodiversité et transition écologique.', 'https://images.unsplash.com/photo-1441974236537-42073c36f0f8?auto=format&fit=crop&w=1200&q=80', 'closed', 'environnement', 26, '2025-06-03 12:00:00'),
('Accompagnement de l''Entrepreneuriat Féminin et Secteur Informel (Consultation N°368)', 'Renforcer l''appui aux femmes entrepreneures et la formalisation du secteur informel.', 'https://images.unsplash.com/photo-1556761176-b413da4baf72?auto=format&fit=crop&w=1200&q=80', 'open', 'entrepreneuriat', 80, '2025-06-02 12:00:00'),
('Amélioration du Système de Santé de Proximité et CAMU - Édition 2025', 'Consultation en cours sur les priorités pour la santé de proximité et le dispositif CAMU.', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80', 'open', 'sante', 108, '2025-06-01 12:00:00');
