SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address VARCHAR(500) NOT NULL,
    city VARCHAR(255) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_city (city),
    INDEX idx_zip_code (zip_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO shops (name, address, city, zip_code, phone, email, latitude, longitude) VALUES
('WSHOP', '11 bis - 13 rue du colisée, 75008 Paris', 'Paris', '75008', '0142460228', 'contact@wshop.com', 48.87081216819869, 2.3078936396993504),
('Boulanger Créteil', 'Centre Commercial Créteil Soleil, 97 Avenue du Maréchal Foch', 'Créteil', '94000', '0800303011', 'creteil@boulanger.com', 48.78165826, 2.43620082),
('Fnac Châtelet', '1-7 Rue Pierre Lescot', 'Paris', '75001', '0825020020', 'chatelet@fnac.com', 48.86127540, 2.34714320),
('Darty République', '12 Place de la République', 'Paris', '75011', '0978978978', 'republique@darty.com', 48.86749200, 2.36370800),
('Carrefour City Lyon', '45 Rue de la République', 'Lyon', '69002', '0472123456', 'lyon-republique@carrefour.fr', 45.76404200, 4.83565700),
('Leclerc Marseille', '134 Boulevard Michelet', 'Marseille', '13008', '0491234567', 'marseille@leclerc.fr', 43.26512300, 5.39544100),
('Auchan Bordeaux Lac', 'Avenue des 40 Journaux', 'Bordeaux', '33300', '0556123456', 'bordeaux-lac@auchan.fr', 44.88123400, -0.56789100),
('Ikea Toulouse', '2 Allée Émile Zola', 'Toulouse', '31170', '0561987654', 'toulouse@ikea.fr', 43.63456700, 1.43218700),
('Décathlon Lille', 'Centre Commercial Euralille', 'Lille', '59000', '0320654321', 'lille@decathlon.fr', 50.63654300, 3.07123400),
('Leroy Merlin Nantes', 'ZAC Atlantis, Route de l''Étoile', 'Saint-Herblain', '44800', '0240987654', 'nantes@leroymerlin.fr', 47.22345600, -1.62345600),
('Cultura Strasbourg', '15 Rue du Fossé des Tanneurs', 'Strasbourg', '67000', '0388765432', 'strasbourg@cultura.fr', 48.58234500, 7.74567800);
