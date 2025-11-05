-- Création de la base de données ecommerce
CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

-- Table des utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(20),
    phone VARCHAR(20),
    role ENUM('customer', 'admin') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    parent_id INT NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_parent_id (parent_id),
    INDEX idx_sort_order (sort_order)
);

-- Table des produits
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    short_description TEXT,
    price DECIMAL(10,2) NOT NULL,
    compare_price DECIMAL(10,2) NULL,
    cost_price DECIMAL(10,2) NULL,
    sku VARCHAR(100) UNIQUE,
    barcode VARCHAR(100),
    image VARCHAR(255),
    image_gallery JSON,
    category_id INT,
    brand VARCHAR(100),
    stock INT DEFAULT 0,
    low_stock_threshold INT DEFAULT 5,
    weight DECIMAL(8,2) DEFAULT 0,
    dimensions VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    is_taxable BOOLEAN DEFAULT TRUE,
    tax_rate DECIMAL(5,2) DEFAULT 0,
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category_id (category_id),
    INDEX idx_is_active (is_active),
    INDEX idx_is_featured (is_featured),
    INDEX idx_price (price),
    INDEX idx_stock (stock),
    FULLTEXT idx_search (name, description, short_description)
);

-- Table du panier
CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    INDEX idx_user_id (user_id)
);

-- Table des commandes
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    subtotal_amount DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    shipping_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    status ENUM('en_attente', 'payée', 'expédiée', 'livrée', 'annulée', 'remboursée') DEFAULT 'en_attente',
    payment_status ENUM('en_attente', 'payée', 'échouée', 'remboursée') DEFAULT 'en_attente',
    payment_method VARCHAR(50),
    payment_id VARCHAR(255),
    shipping_address TEXT NOT NULL,
    billing_address TEXT NOT NULL,
    shipping_method VARCHAR(100),
    tracking_number VARCHAR(100),
    notes TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number),
    INDEX idx_created_at (created_at)
);

-- Table des items de commande
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
);

-- Table des avis clients
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (product_id, user_id),
    INDEX idx_product_id (product_id),
    INDEX idx_rating (rating),
    INDEX idx_is_approved (is_approved)
);

-- Table des coupons
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    type ENUM('percentage', 'fixed') DEFAULT 'fixed',
    value DECIMAL(10,2) NOT NULL,
    minimum_amount DECIMAL(10,2) DEFAULT 0,
    maximum_discount DECIMAL(10,2) NULL,
    usage_limit INT NULL,
    used_count INT DEFAULT 0,
    valid_from TIMESTAMP NULL,
    valid_until TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_is_active (is_active)
);

-- Table d'utilisation des coupons
CREATE TABLE coupon_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    coupon_id INT NOT NULL,
    user_id INT NOT NULL,
    order_id INT NOT NULL,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    UNIQUE KEY unique_coupon_usage (coupon_id, user_id, order_id),
    INDEX idx_coupon_id (coupon_id),
    INDEX idx_user_id (user_id)
);

-- Table des adresses des utilisateurs
CREATE TABLE user_addresses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type ENUM('shipping', 'billing') DEFAULT 'shipping',
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    company VARCHAR(255),
    address_line_1 VARCHAR(255) NOT NULL,
    address_line_2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100),
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_type (type)
);

-- Table des souhaits (wishlist)
CREATE TABLE wishlists (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    INDEX idx_user_id (user_id)
);

-- Table des pages de contenu
CREATE TABLE pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content LONGTEXT,
    excerpt TEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active)
);

-- Table des paramètres
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    `key` VARCHAR(255) UNIQUE NOT NULL,
    `value` TEXT,
    `type` ENUM('string', 'text', 'integer', 'boolean', 'json') DEFAULT 'string',
    `group` VARCHAR(100) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (`key`),
    INDEX idx_group (`group`)
);

-- Table des logs d'activité
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);

-- Table des stocks (historique des mouvements)
CREATE TABLE stock_movements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    type ENUM('in', 'out', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    reason VARCHAR(255),
    reference_type VARCHAR(100),
    reference_id INT,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_product_id (product_id),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
);

-- Table des taxes
CREATE TABLE taxes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    rate DECIMAL(5,2) NOT NULL,
    country VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    city VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_country (country),
    INDEX idx_is_active (is_active)
);

-- Table des méthodes de livraison
CREATE TABLE shipping_methods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    cost DECIMAL(10,2) NOT NULL,
    free_shipping_threshold DECIMAL(10,2) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_is_active (is_active)
);

-- Table des zones de livraison
CREATE TABLE shipping_zones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    countries JSON NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table d'association méthodes de livraison / zones
CREATE TABLE shipping_method_zones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    shipping_method_id INT NOT NULL,
    shipping_zone_id INT NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shipping_method_id) REFERENCES shipping_methods(id) ON DELETE CASCADE,
    FOREIGN KEY (shipping_zone_id) REFERENCES shipping_zones(id) ON DELETE CASCADE,
    UNIQUE KEY unique_method_zone (shipping_method_id, shipping_zone_id)
);

-- Triggers pour la gestion automatique du stock
DELIMITER //

CREATE TRIGGER after_order_item_insert
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    -- Diminuer le stock du produit
    UPDATE products SET stock = stock - NEW.quantity WHERE id = NEW.product_id;
    
    -- Enregistrer le mouvement de stock
    INSERT INTO stock_movements (product_id, type, quantity, reason, reference_type, reference_id)
    VALUES (NEW.product_id, 'out', NEW.quantity, 'Vente', 'order', NEW.order_id);
END//

CREATE TRIGGER after_order_cancelled
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF OLD.status != 'annulée' AND NEW.status = 'annulée' THEN
        -- Restaurer le stock pour tous les articles de la commande
        UPDATE products p
        JOIN order_items oi ON p.id = oi.product_id
        SET p.stock = p.stock + oi.quantity
        WHERE oi.order_id = NEW.id;
        
        -- Enregistrer les mouvements de stock inversés
        INSERT INTO stock_movements (product_id, type, quantity, reason, reference_type, reference_id)
        SELECT product_id, 'in', quantity, 'Annulation de commande', 'order', NEW.id
        FROM order_items
        WHERE order_id = NEW.id;
    END IF;
END//

DELIMITER ;

-- Vues utiles
CREATE VIEW product_stats AS
SELECT 
    p.id,
    p.name,
    p.stock,
    p.price,
    COUNT(DISTINCT oi.id) as total_orders,
    SUM(oi.quantity) as total_sold,
    COALESCE(AVG(r.rating), 0) as average_rating,
    COUNT(r.id) as total_reviews
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN reviews r ON p.id = r.product_id AND r.is_approved = TRUE
GROUP BY p.id, p.name, p.stock, p.price;

CREATE VIEW order_summary AS
SELECT 
    o.id,
    o.order_number,
    o.total_amount,
    o.status,
    o.created_at,
    u.first_name,
    u.last_name,
    u.email,
    COUNT(oi.id) as item_count,
    SUM(oi.quantity) as total_quantity
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id, o.order_number, o.total_amount, o.status, o.created_at, u.first_name, u.last_name, u.email;

-- Insertion des données de base
INSERT INTO categories (name, description, image, sort_order) VALUES 
('Électronique', 'Produits électroniques et gadgets high-tech', 'electronics.jpg', 1),
('Vêtements', 'Vêtements pour hommes, femmes et enfants', 'clothing.jpg', 2),
('Maison & Jardin', 'Meubles, décoration et articles de jardin', 'home.jpg', 3),
('Sport & Loisirs', 'Équipements sportifs et articles de loisir', 'sports.jpg', 4),
('Livres & Médias', 'Livres, films, musique et jeux vidéo', 'books.jpg', 5),
('Beauté & Santé', 'Produits de beauté, cosmétiques et santé', 'beauty.jpg', 6),
('Jouets & Enfants', 'Jouets, puériculture et articles pour enfants', 'toys.jpg', 7),
('Automobile', 'Pièces auto et accessoires véhicules', 'auto.jpg', 8);

-- Sous-catégories pour l'électronique
INSERT INTO categories (name, description, parent_id, sort_order) VALUES 
('Smartphones', 'Téléphones intelligents et accessoires', 1, 1),
('Ordinateurs', 'PC, laptops et tablettes', 1, 2),
('Télévisions', 'TV, home cinéma et audio', 1, 3),
('Photo & Vidéo', 'Appareils photo et caméras', 1, 4),
('Gaming', 'Consoles et accessoires gaming', 1, 5);

-- Utilisateurs de test
INSERT INTO users (email, password, first_name, last_name, role) VALUES 
('admin@ecommerce.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'System', 'admin'),
('jean.dupont@email.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jean', 'Dupont', 'customer'),
('marie.martin@email.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marie', 'Martin', 'customer'),
('pierre.durand@email.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pierre', 'Durand', 'customer');

-- Produits de test
INSERT INTO products (name, slug, description, short_description, price, compare_price, sku, image, category_id, stock, is_featured, brand) VALUES 
('iPhone 14 Pro', 'iphone-14-pro', 'Le dernier iPhone avec écran Dynamic Island et caméra 48MP', 'iPhone 14 Pro 128GB - Écran 6.1" - Caméra 48MP', 1229.00, 1299.00, 'IP14P128', 'iphone14pro.jpg', 9, 50, TRUE, 'Apple'),
('Samsung Galaxy S23', 'samsung-galaxy-s23', 'Smartphone Android avec processeur Snapdragon 8 Gen 2', 'Galaxy S23 256GB - Écran 6.1" - 8GB RAM', 959.00, 999.00, 'SGS23256', 'galaxys23.jpg', 9, 75, TRUE, 'Samsung'),
('MacBook Air M2', 'macbook-air-m2', 'Ordinateur portable Apple avec puce M2 et écran Retina', 'MacBook Air 13" M2 - 8GB - 256GB SSD', 1499.00, 1599.00, 'MBAM213', 'macbookairm2.jpg', 10, 30, TRUE, 'Apple'),
('T-shirt Homme Coton', 't-shirt-homme-coton', 'T-shirt 100% coton bio, différentes couleurs disponibles', 'T-shirt basique homme - 100% coton - Couleurs variées', 24.99, 29.99, 'TSHMC01', 'tshirt-homme.jpg', 2, 200, FALSE, 'BasicWear'),
('Canapé 3 Places', 'canape-3-places', 'Canapé design en tissu résistant, couleur grise anthracite', 'Canapé 3 places - Tissu - Gris anthracite', 699.00, 799.00, 'CNP3P01', 'canape-3p.jpg', 3, 15, TRUE, 'HomeComfort'),
('Ballon de Football', 'ballon-football', 'Ballon de football professionnel taille 5, officiel FIFA', 'Ballon football taille 5 - Professionnel - Couleur blanche', 34.99, 39.99, 'BLDFT01', 'ballon-foot.jpg', 4, 100, FALSE, 'SportPro'),
('Casque Audio Sony', 'casque-audio-sony', 'Casque sans fil avec réduction de bruit active', 'Casque WH-1000XM4 - Réduction bruit - 30h autonomie', 349.00, 399.00, 'CSNSNY01', 'casque-sony.jpg', 1, 60, TRUE, 'Sony'),
('Montre Connectée', 'montre-connectee', 'Montre intelligente avec suivi d''activité et notifications', 'Montre connectée - Écran AMOLED - Étanche', 199.00, 249.00, 'MTCNT01', 'montre-connectee.jpg', 1, 80, FALSE, 'TechWatch');

-- Adresses utilisateurs
INSERT INTO user_addresses (user_id, type, first_name, last_name, address_line_1, city, postal_code, country, phone, is_default) VALUES 
(2, 'shipping', 'Jean', 'Dupont', '15 Rue de la République', 'Paris', '75001', 'France', '01 23 45 67 89', TRUE),
(2, 'billing', 'Jean', 'Dupont', '15 Rue de la République', 'Paris', '75001', 'France', '01 23 45 67 89', TRUE),
(3, 'shipping', 'Marie', 'Martin', '42 Avenue des Champs-Élysées', 'Lyon', '69001', 'France', '04 56 78 90 12', TRUE);

-- Coupons de réduction
INSERT INTO coupons (code, description, type, value, minimum_amount, usage_limit, valid_from, valid_until) VALUES 
('BIENVENUE10', '10% de réduction pour les nouveaux clients', 'percentage', 10.00, 50.00, 1000, NOW(), DATE_ADD(NOW(), INTERVAL 90 DAY)),
('LIVRAISON5', '5€ de réduction sur votre commande', 'fixed', 5.00, 30.00, NULL, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY)),
('ETE20', '20% de réduction pour l''été', 'percentage', 20.00, 100.00, 500, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY));

-- Avis clients
INSERT INTO reviews (product_id, user_id, rating, title, comment, is_approved) VALUES 
(1, 2, 5, 'Excellent produit !', 'L''iPhone 14 Pro est tout simplement génial. L''écran est magnifique et les performances sont au rendez-vous.', TRUE),
(1, 3, 4, 'Très bon téléphone', 'Je suis satisfait de mon achat. La batterie tient bien la journée et les photos sont superbes.', TRUE),
(2, 2, 5, 'Parfait', 'Le Samsung Galaxy S23 est rapide et l''appareil photo est impressionnant. Je recommande !', TRUE),
(3, 4, 5, 'Meilleur ordinateur portable', 'Le MacBook Air M2 est incroyablement fin et léger. Les performances sont excellentes pour du montage vidéo.', TRUE);

-- Pages de contenu
INSERT INTO pages (title, slug, content, is_active) VALUES 
('À propos', 'a-propos', '<h2>Notre Histoire</h2><p>Nous sommes une entreprise française passionnée par l''e-commerce depuis 2010.</p>', TRUE),
('Conditions générales', 'conditions-generales', '<h2>Conditions d''utilisation</h2><p>Voici nos conditions générales de vente...</p>', TRUE),
('Politique de confidentialité', 'confidentialite', '<h2>Protection des données</h2><p>Nous respectons votre vie privée...</p>', TRUE),
('Livraison', 'livraison', '<h2>Options de livraison</h2><p>Nous proposons plusieurs modes de livraison...</p>', TRUE);

-- Paramètres du site
INSERT INTO settings (`key`, `value`, `type`, `group`) VALUES 
('site_name', 'Mon E-commerce', 'string', 'general'),
('site_email', 'contact@ecommerce.fr', 'string', 'general'),
('site_phone', '01 23 45 67 89', 'string', 'general'),
('site_address', '123 Rue du Commerce, 75001 Paris', 'string', 'general'),
('currency', 'EUR', 'string', 'general'),
('currency_symbol', '€', 'string', 'general'),
('tax_rate', '20.00', 'decimal', 'tax'),
('free_shipping_threshold', '100.00', 'decimal', 'shipping'),
('maintenance_mode', '0', 'boolean', 'general'),
('order_email_notifications', '1', 'boolean', 'notifications');

-- Méthodes de livraison
INSERT INTO shipping_methods (name, description, cost, free_shipping_threshold) VALUES 
('Livraison standard', 'Livraison en 3-5 jours ouvrés', 4.90, 50.00),
('Livraison express', 'Livraison en 24-48h', 9.90, 100.00),
('Point relais', 'Retrait en point relais', 2.90, 30.00);

-- Zones de livraison
INSERT INTO shipping_zones (name, countries) VALUES 
('France Métropolitaine', '["FR"]'),
('Union Européenne', '["BE", "DE", "IT", "ES", "NL", "LU"]'),
('International', '["US", "CA", "CH", "GB"]');

-- Association méthodes/zones
INSERT INTO shipping_method_zones (shipping_method_id, shipping_zone_id, cost) VALUES 
(1, 1, 4.90),
(2, 1, 9.90),
(3, 1, 2.90),
(1, 2, 12.90),
(2, 2, 24.90),
(1, 3, 29.90);

-- Log d''activité initial
INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES 
(1, 'system_init', 'Initialisation de la base de données', '127.0.0.1');

-- Commandes d'exemple
INSERT INTO orders (order_number, user_id, total_amount, subtotal_amount, tax_amount, shipping_amount, status, payment_status, payment_method, shipping_address, billing_address) VALUES 
('CMD20230001', 2, 1229.00, 1229.00, 0, 0, 'livrée', 'payée', 'carte', '15 Rue de la République, 75001 Paris', '15 Rue de la République, 75001 Paris'),
('CMD20230002', 3, 1499.00, 1499.00, 0, 0, 'expédiée', 'payée', 'paypal', '42 Avenue des Champs-Élysées, 69001 Lyon', '42 Avenue des Champs-Élysées, 69001 Lyon');

INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price) VALUES 
(1, 1, 'iPhone 14 Pro', 1229.00, 1, 1229.00),
(2, 3, 'MacBook Air M2', 1499.00, 1, 1499.00);

-- Wishlist
INSERT INTO wishlists (user_id, product_id) VALUES 
(2, 2),
(2, 4),
(3, 1),
(3, 7);

-- Mouvements de stock initiaux
INSERT INTO stock_movements (product_id, type, quantity, reason, created_by) VALUES 
(1, 'in', 50, 'Stock initial', 1),
(2, 'in', 75, 'Stock initial', 1),
(3, 'in', 30, 'Stock initial', 1),
(4, 'in', 200, 'Stock initial', 1),
(5, 'in', 15, 'Stock initial', 1),
(6, 'in', 100, 'Stock initial', 1),
(7, 'in', 60, 'Stock initial', 1),
(8, 'in', 80, 'Stock initial', 1);

-- Message de fin
SELECT 'Base de données ecommerce créée avec succès !' as message;
