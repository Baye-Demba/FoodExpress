-- ============================================================
-- FoodExpress - Script de creation de la base de donnees
-- Compatible MySQL 8 (Amazon RDS)
-- ============================================================

CREATE DATABASE IF NOT EXISTS foodexpress
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE foodexpress;

DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS restaurants;

-- ============================================================
-- Table : restaurants
-- ============================================================
CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(80) NOT NULL,
    image VARCHAR(255) NOT NULL,
    note DECIMAL(2,1) NOT NULL DEFAULT 4.5,
    temps_livraison VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table : menus (plats lies a un restaurant)
-- ============================================================
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    prix DECIMAL(10,0) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table : commandes (informations client + total)
-- ============================================================
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    commentaires TEXT,
    total DECIMAL(10,0) NOT NULL,
    details_commande TEXT NOT NULL, -- JSON: [{nom, quantite, prix_unitaire}, ...]
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(30) NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB;

-- ============================================================
-- Donnees d'exemple : restaurant unique
-- ============================================================
INSERT INTO restaurants (nom, categorie, image, note, temps_livraison) VALUES
('FoodExpress', 'Cuisine Senegalaise & Street Food', 'assets/images/menu-poulet-braise.jpg', 4.9, '20-30 min');

-- ============================================================
-- Donnees d'exemple : menus (tous rattaches au restaurant id=1)
-- ============================================================
INSERT INTO menus (restaurant_id, nom, description, prix, image) VALUES
(1, 'Mbaxal Saloum', 'Riz brise, poisson sec, gombo, legumes, sauce traditionnelle du Saloum', 3500, 'assets/images/mbaxal-saloum.jpg'),
(1, 'Thieboudienne', 'Riz au poisson, legumes, sauce tomate', 3500, 'assets/images/menu-thieb.jpg'),
(1, 'Yassa Poulet', 'Poulet marine oignons citron, riz blanc', 3000, 'assets/images/menu-yassa.jpg'),
(1, 'Poulet Braise', 'Demi-poulet braise, sauce pimentee, frites', 4000, 'assets/images/menu-poulet-braise.jpg'),
(1, 'Tacos Poulet', 'Tacos poulet grille, sauce fromagere, crudites', 3000, 'assets/images/menu-tacos.jpg'),
(1, 'Burger Classic', 'Steak hache, cheddar, salade, tomate, sauce maison', 3500, 'assets/images/menu-burger-classic.jpg'),
(1, 'Pizza Royale', 'Jambon, champignons, mozzarella, olives', 5000, 'assets/images/menu-pizza-royale.jpg'),
(1, 'Ramen', 'Bouillon miso, nouilles fraiches, oeuf mollet, poulet grille', 4500, 'assets/images/menu-ramen.jpg'),
(1, 'Jus de Bissap', 'Jus artisanal a l\'hibiscus, sans sucre ajoute', 1000, 'assets/images/menu-bissap.jpg');
