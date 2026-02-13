CREATE DATABASE takalo_takalo;
use takalo_takalo;

-- UTILISATEUR
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ADMIN
CREATE TABLE admins (
    id SERIAL PRIMARY KEY,
    email VARCHAR(100),
    password TEXT
);

-- CATEGORIE
CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100)
);

-- OBJET
CREATE TABLE objects (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150),
    description TEXT,
    prix_estimatif DECIMAL(10,2),
    owner_id INT REFERENCES users(id),
    category_id INT REFERENCES categories(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PHOTOS
CREATE TABLE photos (
    id SERIAL PRIMARY KEY,
    object_id INT REFERENCES objects(id),
    path TEXT
);

-- ECHANGE
CREATE TABLE exchanges (
    id SERIAL PRIMARY KEY,
    object_from INT REFERENCES objects(id),
    object_to INT REFERENCES objects(id),
    user_from INT REFERENCES users(id),
    user_to INT REFERENCES users(id),
    status VARCHAR(20), -- pending, accepted, refused
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
