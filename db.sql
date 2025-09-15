CREATE TABLE bankregistration(
    id int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    firstname varchar(255) NOT NULL,
    lastname varchar(255) NOT NULL,
    username varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    password varchar(1000) NOT NULL,
    phonenumber varchar(30) NOT NULL
);