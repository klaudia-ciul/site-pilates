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