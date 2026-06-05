CREATE DATABASE concours_db;
CREATE TABLE question (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texte_question VARCHAR(255) NOT NULL,
    reponse BOOLEAN,
    points INT NOT NULL
);

INSERT INTO question (texte_question, reponse, points) VALUES
('Le Pilates a-t-il été inventé par un homme nommé Joseph Pilates ?', 'Oui', 10),
('Le Pilates est-il une activité uniquement réservée aux femmes ?', 'Non', 15),
('La respiration costale latérale est-elle utilisée en Pilates ?', 'Oui', 40),
('Le Pilates se pratique-t-il uniquement sur un tapis au sol ?', 'Non', 50),
('Le "Centrage" fait-il partie des principes du Pilates ?', 'Oui', 30),
('Le Pilates est-il un sport de saut à haute intensité cardiaque ?', 'Non', 20),
('L''exercice du "Hundred" consiste-t-il à faire 100 battements de bras ?', 'Oui', 60),
('Le Pilates vise-t-il principalement à renforcer les muscles profonds ?', 'Oui', 25),
('Le créateur de la méthode est-il d''origine espagnole ?', 'Non', 70),
('Peut-on utiliser des accessoires comme un ballon ou un élastique en Pilates ?', 'Oui', 15);

CREATE USER 'user_pilates'@'localhost' IDENTIFIED BY 'PilatesSecurite2026!';
GRANT ALL PRIVILEGES ON concours_db.* TO 'user_pilates'@'localhost';
SHOW GRANTS FOR 'user_pilates'@'localhost';


SELECT RAND();

SELECT *, RAND() AS hasard 
FROM question 
ORDER BY hasard ASC 
LIMIT 1;


CREATE TABLE joueur (
    pseudo VARCHAR(50) NOT NULL,
    code CHAR(6) NOT NULL,
    PRIMARY KEY (pseudo)
);

INSERT INTO joueur (pseudo, code) VALUES 
('KLAUDIA', 'A1B2C3'),
('SOUAD', 'X7Y8Z9'),
('CHAYMAE', 'K4L5M6'),
('SARAH', 'P1Q2R3'),
('ADELE', 'F5G6H7');

CREATE TABLE partie (
    id INT AUTO_INCREMENT,
    pseudo VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (pseudo) REFERENCES joueur(pseudo)
);


INSERT INTO partie (pseudo, score) VALUES 
('KLAUDIA', 8),
('KLAUDIA', 5),
('SOUAD', 10),
('CHAYMAE', 7),
('CHAYMAE', 9),
('CHAYMAE', 6),
('SARAH', 4),
('SARAH', 8),
('ADELE', 7),
('ADELE', 10);


SELECT pseudo, score 
FROM partie 
ORDER BY score DESC 
LIMIT 5;