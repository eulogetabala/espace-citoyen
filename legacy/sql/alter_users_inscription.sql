-- Migration : champs inscription (nom, prénom, nationalité, profession)
-- À exécuter si la table users contenait encore « username »
USE espace_citoyen;

ALTER TABLE users ADD COLUMN nom VARCHAR(100) NOT NULL DEFAULT '' AFTER id;
ALTER TABLE users ADD COLUMN prenom VARCHAR(100) NOT NULL DEFAULT '' AFTER nom;
ALTER TABLE users ADD COLUMN nationality VARCHAR(100) NOT NULL DEFAULT '' AFTER email;
ALTER TABLE users ADD COLUMN profession VARCHAR(150) NOT NULL DEFAULT '' AFTER nationality;

UPDATE users SET nom = username WHERE nom = '' AND username IS NOT NULL;

ALTER TABLE users DROP COLUMN username;
