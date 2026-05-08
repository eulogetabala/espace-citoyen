-- Images en ligne (Unsplash, HTTPS, 1200px) — à exécuter dans phpMyAdmin sur espace_citoyen
USE espace_citoyen;

-- Met à jour selon le titre (insensible à la casse partielle via LIKE) :
-- remplace URLs ouchariko.ma cassées, champs vides, ou réapplique des visuels cohérents.
UPDATE consultations SET image_url = CASE
    WHEN title LIKE '%gaspillage%' OR title LIKE '%alimentaire%' THEN
        'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80'
    WHEN title LIKE '%Transport%' THEN
        'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80'
    WHEN title LIKE '%Éducation%' OR title LIKE '%Education%' OR title LIKE '%Numérique%' THEN
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1200&q=80'
    ELSE
        'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'
END
WHERE image_url LIKE '%ouchariko.ma%'
   OR TRIM(IFNULL(image_url, '')) = '';
