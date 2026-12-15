PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS photo_produit;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL CHECK (prix > 0),
    description TEXT NOT NULL DEFAULT '',
    note INTEGER NOT NULL DEFAULT 5 CHECK (note BETWEEN 1 AND 5),
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE RESTRICT
);

CREATE TABLE photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

-- Au moins trois produits par catégorie, avec les photos du template Hexashop.
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Chemise classique pour un style quotidien.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 140.00, 'Sneakers confortables et modernes.', 4, 'men-02.jpg', 1),
('Love Nana 20', 160.00, 'Tenue élégante et décontractée.', 5, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'Veste légère de saison.', 5, 'women-01.jpg', 2),
('Classic Dress', 95.00, 'Robe simple et élégante.', 4, 'women-02.jpg', 2),
('Spring Collection', 110.00, 'Ensemble de la nouvelle collection.', 5, 'women-03.jpg', 2),
('School Collection', 45.00, 'Tenue confortable pour enfant.', 5, 'kid-01.jpg', 3),
('Summer Cap', 18.00, 'Casquette légère pour les beaux jours.', 4, 'kid-02.jpg', 3),
('Classic Kid', 35.00, 'Vêtement pratique pour enfant.', 5, 'kid-03.jpg', 3);

-- Deux photos minimum pour chaque produit de démonstration.
INSERT INTO photo_produit (produit_id, fichier) VALUES
(1,'men-01.jpg'),(1,'single-product-01.jpg'),
(2,'men-02.jpg'),(2,'single-product-02.jpg'),
(3,'men-03.jpg'),(3,'single-product-01.jpg'),
(4,'women-01.jpg'),(4,'single-product-01.jpg'),
(5,'women-02.jpg'),(5,'single-product-02.jpg'),
(6,'women-03.jpg'),(6,'single-product-01.jpg'),
(7,'kid-01.jpg'),(7,'single-product-01.jpg'),
(8,'kid-02.jpg'),(8,'single-product-02.jpg'),
(9,'kid-03.jpg'),(9,'single-product-01.jpg');
