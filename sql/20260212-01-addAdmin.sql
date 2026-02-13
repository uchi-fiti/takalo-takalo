drop table admins;

CREATE TABLE admins (
    id SERIAL PRIMARY KEY,
    email VARCHAR(100),
    password_hash TEXT
);

insert into admins (email , password_hash ) values ("admin@gmail.com", "$2y$12$EUmXIC8YEe1nbkX42ll.kuPvlNn9ezgGAgGHsLjlf11J2b9Zi70ra");