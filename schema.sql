Create database Gestion_syndic;
 Use Gestion_syndic;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin', 'syndic') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE residence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    adresse TEXT,
    ville VARCHAR(100),
    nombre_unites INT,
    annee_construction INT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE coproprietaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255),
    telephone VARCHAR(20),
    
    numero_titre VARCHAR(100),
    superficie FLOAT,
    numero_appartement VARCHAR(50),
    
    type_bien ENUM('appartement', 'bureau') DEFAULT 'appartement',
    
    numero_immeuble VARCHAR(50),
    etage INT,
    
    residence_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (residence_id) REFERENCES residence(id)
);



CREATE TABLE type_charge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100)
);





CREATE TABLE charge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    residence_id INT,
    type_charge_id INT,
    montant DECIMAL(10,2),
    mois INT,
    annee INT,
    
    FOREIGN KEY (residence_id) REFERENCES residence(id),
    FOREIGN KEY (type_charge_id) REFERENCES type_charge(id)
);

CREATE TABLE paiement (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coproprietaire_id INT,
    montant DECIMAL(10,2),
    date_paiement DATE,
    mode_reglement ENUM('virement', 'prelevement', 'cheque', 'especes') DEFAULT 'virement',
    mois INT,
    annee INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (coproprietaire_id) REFERENCES coproprietaire(id)
);


CREATE TABLE quote_part (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coproprietaire_id INT,
    pourcentage FLOAT,
    
    FOREIGN KEY (coproprietaire_id) REFERENCES coproprietaire(id)
);




CREATE TABLE facture (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coproprietaire_id INT,
    mois INT,
    annee INT,
    montant_total DECIMAL(10,2),
    statut ENUM('paye', 'non_paye') DEFAULT 'non_paye',
    
    FOREIGN KEY (coproprietaire_id) REFERENCES coproprietaire(id)
);
