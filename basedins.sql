CREATE TABLE role(
    id_role int PRIMARY KEY AUTO_INCREMENT,
    nom_role varchar(255)
    );
CREATE TABLE users(
    id_user int PRIMARY KEY AUTO_INCREMENT,
    username varchar(255),
    password_user varchar(255),
    id_role int,
    FOREIGN KEY(id_role)
    REFERENCES role(id_role)
    );
CREATE TABLE directions (
    id_direction int PRIMARY KEY AUTO_INCREMENT,
    nom_direction varchar(255),
    type_direction ENUM('province','centrale')
    );
CREATE TABLE divisions(
    id_division int PRIMARY KEY AUTO_INCREMENT,
    nom_division varchar(255),
    id_direction int,
    FOREIGN KEY(id_direction)
    REFERENCES directions(id_direction)
    );
CREATE TABLE bureaux (
    id_bureau int PRIMARY KEY AUTO_INCREMENT,
    libelle_bureau varchar(255),
    id_division int,
    FOREIGN KEY(id_division)
    REFERENCES divisions(id_division)
    );
CREATE TABLE services (
    id_service INT PRIMARY KEY AUTO_INCREMENT,
    nom_service VARCHAR(100) NOT NULL,
    chef_service VARCHAR(100),
    localisation_bureau VARCHAR(50),
    id_bureau int,
    FOREIGN KEY(id_bureau)
    REFERENCES bureaux(id_bureau)
);

CREATE TABLE materiels (
    id_materiel INT PRIMARY KEY AUTO_INCREMENT,
    marque VARCHAR(50),
    numero_serie VARCHAR(100) UNIQUE,
    etat_actuel ENUM('Opérationnel', 'En maintenance', 'Hors service') DEFAULT 'Opérationnel',
    id_service INT,
    FOREIGN KEY (id_service) REFERENCES services(id_service) ON DELETE SET NULL
);

CREATE TABLE maintenance (
    id_maintenance INT PRIMARY KEY AUTO_INCREMENT,
    id_materiel INT,
    date_intervention DATE NOT NULL,
    type_panne VARCHAR(255),
    description_travail TEXT,
    technicien VARCHAR(100),
    cout_reparation DECIMAL(10, 2) DEFAULT 0.00,
    statut_final ENUM('Réparé', 'En cours', 'Incurable') DEFAULT 'Réparé',
    FOREIGN KEY (id_materiel) REFERENCES materiels(id_materiel) ON DELETE CASCADE
);