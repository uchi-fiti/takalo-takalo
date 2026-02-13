drop table users;

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100),
    password_hash VARCHAR(100),
    telephone VARCHAR(100)
);