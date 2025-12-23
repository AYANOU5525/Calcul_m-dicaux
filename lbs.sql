-- Table pour l’IMC
CREATE TABLE IF NOT EXISTS imc_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    poids FLOAT NOT NULL,
    taille FLOAT NOT NULL,
    imc FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour le BMR (Métabolisme de base)
CREATE TABLE IF NOT EXISTS bmr_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sexe ENUM('Homme','Femme') NOT NULL,
    age INT NOT NULL,
    poids FLOAT NOT NULL,
    taille FLOAT NOT NULL,
    bmr FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les Besoins Caloriques
CREATE TABLE IF NOT EXISTS calories_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sexe ENUM('Homme','Femme') NOT NULL,
    age INT NOT NULL,
    poids FLOAT NOT NULL,
    taille FLOAT NOT NULL,
    activite VARCHAR(50) NOT NULL,
    calories FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour le Poids Idéal
CREATE TABLE IF NOT EXISTS poids_ideal_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sexe ENUM('Homme','Femme') NOT NULL,
    taille FLOAT NOT NULL,
    poids_ideal FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour le Rapport Taille-Hanches
CREATE TABLE IF NOT EXISTS taille_hanches_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sexe ENUM('Homme','Femme') NOT NULL,
    taille FLOAT NOT NULL,
    hanches FLOAT NOT NULL,
    ratio FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour la Masse Grasse (US Navy)
CREATE TABLE IF NOT EXISTS masse_grasse_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sexe ENUM('Homme','Femme') NOT NULL,
    age INT NOT NULL,
    poids FLOAT NOT NULL,
    taille FLOAT NOT NULL,
    tour_taille FLOAT NOT NULL,
    tour_cou FLOAT NOT NULL,
    tour_hanches FLOAT DEFAULT NULL,
    masse_grasse FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour la Fréquence Cardiaque Max
CREATE TABLE IF NOT EXISTS fcmax_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    age INT NOT NULL,
    fcmax FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour l’Hydratation
CREATE TABLE IF NOT EXISTS hydratation_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    poids FLOAT NOT NULL,
    hydratation FLOAT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les Menstruations
CREATE TABLE IF NOT EXISTS menstruation_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date_debut DATE NOT NULL,
    duree_cycle INT NOT NULL,
    duree_regles INT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE calories_results
ADD COLUMN bmr FLOAT NOT NULL AFTER user_id;

ALTER TABLE hydratation_results
CHANGE hydratation eau FLOAT NOT NULL;




git init && git add . && git commit -m "Initial commit" && git branch -M main && git remote add origin https://github.com/AYANOU5525/Calcul_m-dicaux.git && git push -u origin main