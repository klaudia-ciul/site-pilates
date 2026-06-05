CREATE DATABASE concours_db;
CREATE TABLE question (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texte_question VARCHAR(255) NOT NULL,
    reponse VARCHAR(3) NOT NULL,
    points INT NOT NULL
);