DROP DATABASE IF EXISTS touche_pas_au_klaxon;

CREATE DATABASE touche_pas_au_klaxon
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE touche_pas_au_klaxon;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE agencies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,

    departure_agency_id INT NOT NULL,
    arrival_agency_id INT NOT NULL,

    departure_datetime DATETIME NOT NULL,
    arrival_datetime DATETIME NOT NULL,

    total_places INT NOT NULL,
    available_places INT NOT NULL,

    user_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_departure_agency
        FOREIGN KEY (departure_agency_id)
        REFERENCES agencies(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_arrival_agency
        FOREIGN KEY (arrival_agency_id)
        REFERENCES agencies(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_trip_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);