DROP DATABASE IF EXISTS proyectophp;
CREATE DATABASE proyectophp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE proyectophp;

CREATE TABLE military_unit (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    location VARCHAR(120) NOT NULL,
    type VARCHAR(80) NOT NULL,
    status VARCHAR(40) NOT NULL,
    description VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE armament (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    caliber VARCHAR(80) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(40) NOT NULL,
    unit_id INT UNSIGNED NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_armament_unit FOREIGN KEY (unit_id) REFERENCES military_unit(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE degree (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE `user` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB;

CREATE TABLE mission (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(255) NOT NULL,
    location VARCHAR(120) NOT NULL,
    status VARCHAR(40) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    unit_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_mission_unit FOREIGN KEY (unit_id) REFERENCES military_unit(id)
) ENGINE=InnoDB;

CREATE TABLE military_personnel (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    military_rank VARCHAR(80) NOT NULL,
    specialty VARCHAR(120) NOT NULL,
    status VARCHAR(40) NOT NULL,
    unit_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_military_personnel_unit FOREIGN KEY (unit_id) REFERENCES military_unit(id)
) ENGINE=InnoDB;

INSERT INTO military_unit (name, location, type, status, description)
SELECT 'Batallón de Infantería', 'Órbita de Super Tierra, Sector de Defensa 01', 'Infantería', 'Operativa', 'Unidad orientada a operaciones de seguridad territorial.'
WHERE NOT EXISTS (SELECT 1 FROM military_unit WHERE name = 'Batallón de Infantería');

INSERT INTO military_unit (name, location, type, status, description)
SELECT 'Brigada de Defensa de la Super Tierra', 'Distrito de la Capital, Super Tierra', 'Defensa planetaria', 'Operativa', 'Unidad encargada de proteger los centros civiles y administrativos.'
WHERE NOT EXISTS (SELECT 1 FROM military_unit WHERE name = 'Brigada de Defensa de la Super Tierra');

INSERT INTO military_unit (name, location, type, status, description)
SELECT 'Unidad Helldiver de Respuesta Rápida', 'Frente de Vernen Wells', 'Infantería de élite', 'Operativa', 'Fuerza de despliegue rápido para apoyar operaciones de defensa planetaria.'
WHERE NOT EXISTS (SELECT 1 FROM military_unit WHERE name = 'Unidad Helldiver de Respuesta Rápida');

INSERT INTO armament (name, caliber, quantity, status, unit_id)
SELECT 'Rifle de asalto Liberator', 'AR-23', 48, 'Disponible', id
FROM military_unit
WHERE name = 'Brigada de Defensa de la Super Tierra'
  AND NOT EXISTS (SELECT 1 FROM armament WHERE name = 'Rifle de asalto Liberator');

INSERT INTO armament (name, caliber, quantity, status, unit_id)
SELECT 'Escopeta Breaker', 'SG-225', 24, 'Disponible', id
FROM military_unit
WHERE name = 'Unidad Helldiver de Respuesta Rápida'
  AND NOT EXISTS (SELECT 1 FROM armament WHERE name = 'Escopeta Breaker');
