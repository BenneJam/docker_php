-- Script d'initialisation de la base de données db_films
-- Ce script crée les tables films et genres avec des données de test

-- Utilisation de la base de données db_films
USE db-films;

-- Création de la table genres
CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Création de la table films
CREATE TABLE IF NOT EXISTS films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    realisateur VARCHAR(255) NOT NULL,
    annee INT NOT NULL,
    duree INT NOT NULL COMMENT 'Durée en minutes',
    synopsis TEXT,
    genre_id INT NOT NULL,
    note DECIMAL(3,1) DEFAULT 0.0 COMMENT 'Note sur 10',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE,
    INDEX idx_genre (genre_id),
    INDEX idx_annee (annee),
    INDEX idx_note (note)
);

-- Insertion des genres
INSERT INTO genres (nom, description) VALUES
('Action', 'Films avec beaucoup d\'action, de combats et d\'effets spéciaux'),
('Comédie', 'Films humoristiques destinés à faire rire le public'),
('Drame', 'Films sérieux qui explorent des thèmes profonds et émotionnels'),
('Science-Fiction', 'Films basés sur des concepts scientifiques imaginaires ou futurs'),
('Thriller', 'Films qui maintiennent le suspense et la tension'),
('Horreur', 'Films destinés à effrayer ou à susciter la peur'),
('Romance', 'Films centrés sur les relations amoureuses'),
('Aventure', 'Films d\'exploration et d\'aventures épiques'),
('Fantasy', 'Films basés sur des éléments magiques et surnaturels'),
('Animation', 'Films d\'animation pour tous publics');

-- Insertion des films avec des données réalistes
INSERT INTO films (titre, realisateur, annee, duree, synopsis, genre_id, note) VALUES
-- Films d'Action
('Mad Max: Fury Road', 'George Miller', 2015, 120, 'Dans un monde post-apocalyptique, Max aide Furiosa à échapper à un tyran tyrannique.', 1, 8.1),
('John Wick', 'Chad Stahelski', 2014, 101, 'Un ancien tueur à gages sort de sa retraite pour se venger de ceux qui ont tué son chien.', 1, 7.4),
('Mission: Impossible - Fallout', 'Christopher McQuarrie', 2018, 147, 'Ethan Hunt et son équipe doivent empêcher une catastrophe mondiale.', 1, 7.7),

-- Comédies
('Superbad', 'Greg Mottola', 2007, 113, 'Deux amis tentent de se procurer de l\'alcool pour une fête avant l\'université.', 2, 7.6),
('The Hangover', 'Todd Phillips', 2009, 100, 'Trois amis se réveillent après une soirée de folie à Las Vegas sans se souvenir de rien.', 2, 7.7),
('Deadpool', 'Tim Miller', 2016, 108, 'Un mercenaire avec des pouvoirs de guérison rapide cherche à se venger.', 2, 8.0),

-- Drames
('The Shawshank Redemption', 'Frank Darabont', 1994, 142, 'L\'histoire d\'amitié entre deux prisonniers sur plusieurs décennies.', 3, 9.3),
('Forrest Gump', 'Robert Zemeckis', 1994, 142, 'L\'histoire de la vie de Forrest Gump, un homme simple d\'esprit.', 3, 8.8),
('The Godfather', 'Francis Ford Coppola', 1972, 175, 'L\'histoire d\'une famille de la mafia italo-américaine.', 3, 9.2),

-- Science-Fiction
('Blade Runner 2049', 'Denis Villeneuve', 2017, 164, 'Un jeune policier découvre un secret qui pourrait plonger la société dans le chaos.', 4, 8.0),
('Interstellar', 'Christopher Nolan', 2014, 169, 'Une équipe d\'astronautes voyage à travers un trou de ver pour sauver l\'humanité.', 4, 8.6),
('The Matrix', 'Lana Wachowski', 1999, 136, 'Un programmeur découvre que la réalité est une simulation informatique.', 4, 8.7),

-- Thrillers
('Gone Girl', 'David Fincher', 2014, 149, 'Un homme devient suspect dans la disparition de sa femme.', 5, 8.1),
('Se7en', 'David Fincher', 1995, 127, 'Deux détectives traquent un tueur en série qui base ses crimes sur les sept péchés capitaux.', 5, 8.6),
('The Silence of the Lambs', 'Jonathan Demme', 1991, 118, 'Une jeune agent du FBI consulte un psychopathe emprisonné pour attraper un autre tueur.', 5, 8.6),

-- Horreur
('Hereditary', 'Ari Aster', 2018, 127, 'Une famille découvre des secrets terrifiants après la mort de leur grand-mère.', 6, 7.3),
('Get Out', 'Jordan Peele', 2017, 104, 'Un jeune homme afro-américain découvre un secret terrifiant chez sa petite-amie blanche.', 6, 7.7),
('The Conjuring', 'James Wan', 2013, 112, 'Des enquêteurs paranormaux aident une famille hantée par des esprits maléfiques.', 6, 7.5),

-- Romance
('La La Land', 'Damien Chazelle', 2016, 128, 'Un musicien de jazz et une actrice en devenir tombent amoureux à Los Angeles.', 7, 8.0),
('Titanic', 'James Cameron', 1997, 194, 'L\'histoire d\'amour entre Jack et Rose à bord du Titanic.', 7, 7.8),
('Casablanca', 'Michael Curtiz', 1942, 102, 'Un propriétaire de bar américain aide son ancien amour et son mari à fuir le Maroc.', 7, 8.5),

-- Aventure
('Indiana Jones and the Raiders of the Lost Ark', 'Steven Spielberg', 1981, 115, 'L\'archéologue Indiana Jones part à la recherche de l\'Arche d\'Alliance.', 8, 8.4),
('The Lord of the Rings: The Fellowship of the Ring', 'Peter Jackson', 2001, 178, 'Un hobbit entreprend un voyage épique pour détruire un anneau magique.', 8, 8.8),
('Pirates of the Caribbean: The Curse of the Black Pearl', 'Gore Verbinski', 2003, 143, 'Un forgeron s\'allie avec un pirate pour sauver la fille du gouverneur.', 8, 8.0),

-- Fantasy
('Harry Potter and the Philosopher\'s Stone', 'Chris Columbus', 2001, 152, 'Un jeune sorcier découvre son héritage magique et entre à l\'école de sorcellerie.', 9, 7.6),
('Pan\'s Labyrinth', 'Guillermo del Toro', 2006, 118, 'Une jeune fille découvre un monde magique pendant la guerre civile espagnole.', 9, 8.2),
('The Shape of Water', 'Guillermo del Toro', 2017, 123, 'Une femme de ménage muette tombe amoureuse d\'une créature amphibie.', 9, 7.3),

-- Animation
('Spirited Away', 'Hayao Miyazaki', 2001, 125, 'Une jeune fille entre dans un monde magique peuplé d\'esprits.', 10, 8.6),
('Toy Story', 'John Lasseter', 1995, 81, 'Les jouets d\'un garçon prennent vie quand il n\'est pas là.', 10, 8.3),
('Inside Out', 'Pete Docter', 2015, 95, 'Les émotions d\'une jeune fille vivent dans son esprit et l\'aident à grandir.', 10, 8.1);

-- Affichage des statistiques
SELECT 
    'Base de données initialisée avec succès!' as message,
    (SELECT COUNT(*) FROM genres) as nombre_genres,
    (SELECT COUNT(*) FROM films) as nombre_films;
