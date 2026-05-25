USE touche_pas_au_klaxon;

INSERT INTO agencies (name) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

INSERT INTO users (
    lastname,
    firstname,
    phone,
    email,
    password,
    role
) VALUES
(
    'Admin',
    'Super',
    '0600000000',
    'admin@klaxon.fr',
    '$2y$10$8K1p/a0dPHWJmNn4xM9xQ.NYq9m0M8kQ7s2J6n6B8i2fM6lP5m7vK',
    'admin'
),
(
    'Martin',
    'Alexandre',
    '0612345678',
    'alexandre.martin@email.fr',
    '$2y$10$8K1p/a0dPHWJmNn4xM9xQ.NYq9m0M8kQ7s2J6n6B8i2fM6lP5m7vK',
    'user'
),
(
    'Dubois',
    'Sophie',
    '0698765432',
    'sophie.dubois@email.fr',
    '$2y$10$8K1p/a0dPHWJmNn4xM9xQ.NYq9m0M8kQ7s2J6n6B8i2fM6lP5m7vK',
    'user'
);

INSERT INTO trips (
    departure_agency_id,
    arrival_agency_id,
    departure_datetime,
    arrival_datetime,
    total_places,
    available_places,
    user_id
) VALUES
(
    1,
    2,
    '2026-06-01 08:00:00',
    '2026-06-01 12:00:00',
    4,
    3,
    2
),
(
    3,
    1,
    '2026-06-02 09:00:00',
    '2026-06-02 14:00:00',
    5,
    2,
    3
);