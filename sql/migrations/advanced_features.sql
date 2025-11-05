-- Migration 006 : Fonctionnalités avancées
-- Date: 2024-03-01

-- Table des notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type ENUM('order', 'shipping', 'price_alert', 'stock_alert', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(500) NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);

-- Table des vues utilisateurs (pour les recommandations)
CREATE TABLE IF NOT EXISTS user_views (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    product_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_product_id (product_id),
    INDEX idx_created_at (created_at)
);

-- Table des recherches utilisateurs
CREATE TABLE IF NOT EXISTS user_searches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    search_query VARCHAR(500) NOT NULL,
    results_count INT DEFAULT 0,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_search_query (search_query(255)),
    INDEX idx_created_at (created_at)
);

-- Table des abonnements newsletter
CREATE TABLE IF NOT EXISTS newsletter_subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    token VARCHAR(100) UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_is_active (is_active)
);

-- Table des pages de contenu dynamique
CREATE TABLE IF NOT EXISTS dynamic_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_name VARCHAR(100) UNIQUE NOT NULL,
    title VARCHAR(255),
    content TEXT,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_section_name (section_name),
    INDEX idx_is_active (is_active)
);

-- Table des bannières promotionnelles
CREATE TABLE IF NOT EXISTS promotional_banners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(500),
    image VARCHAR(255) NOT NULL,
    link VARCHAR(500),
    button_text VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    start_date TIMESTAMP NULL,
    end_date TIMESTAMP NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_is_active (is_active),
    INDEX idx_dates (start_date, end_date)
);

-- Ajout de colonnes pour les nouvelles fonctionnalités
ALTER TABLE products 
ADD COLUMN IF NOT EXISTS view_count INT DEFAULT 0 AFTER stock,
ADD COLUMN IF NOT EXISTS purchase_count INT DEFAULT 0 AFTER view_count,
ADD COLUMN IF NOT EXISTS image_gallery JSON AFTER image,
ADD COLUMN IF NOT EXISTS tags JSON AFTER brand,
ADD COLUMN IF NOT EXISTS meta_title VARCHAR(255) AFTER is_featured,
ADD COLUMN IF NOT EXISTS meta_description TEXT AFTER meta_title,
ADD COLUMN IF NOT EXISTS meta_keywords TEXT AFTER meta_description;

ALTER TABLE users 
ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) AFTER phone,
ADD COLUMN IF NOT EXISTS newsletter_subscribed BOOLEAN DEFAULT TRUE AFTER role,
ADD COLUMN IF NOT EXISTS email_notifications BOOLEAN DEFAULT TRUE AFTER newsletter_subscribed;

-- Insertion de contenu dynamique initial
INSERT INTO dynamic_content (section_name, title, content, image, sort_order) VALUES 
('hero_main', 'Découvrez l\'Excellence', 'Des produits soigneusement sélectionnés pour votre style de vie moderne. Qualité, innovation et design réunis.', 'hero-banner.jpg', 1),
('featured_products', 'Produits Vedettes', 'Découvrez nos produits les plus populaires et tendances du moment.', 'featured-banner.jpg', 2),
('testimonials', 'Ils nous font confiance', 'Retrouvez les avis de nos clients satisfaits à travers la France.', 'testimonials-banner.jpg', 3);

-- Insertion de bannières promotionnelles
INSERT INTO promotional_banners (title, subtitle, image, link, button_text, start_date, end_date) VALUES 
('Soldes d\'Été', 'Jusqu''à -50% sur toute la collection', 'summer-sale.jpg', '/ecommerce/pages/promotions.php', 'Profiter des soldes', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),
('Nouveautés', 'Découvrez les dernières tendances', 'new-arrivals.jpg', '/ecommerce/pages/new-arrivals.php', 'Voir les nouveautés', NOW(), NULL),
('Livraison Offerte', 'Offerte dès 50€ d''achat', 'free-shipping.jpg', '/ecommerce/pages/shipping.php', 'En savoir plus', NOW(), NULL);

-- Mise à jour des produits avec des données supplémentaires
UPDATE products SET 
    view_count = FLOOR(RAND() * 1000),
    purchase_count = FLOOR(RAND() * 100),
    image_gallery = '["product-1-2.jpg", "product-1-3.jpg", "product-1-4.jpg"]',
    tags = '["nouveau", "tendance", "high-tech"]'
WHERE id IN (1, 2, 3, 7, 8);

-- Création de triggers pour le comptage des vues
DELIMITER //

CREATE TRIGGER after_user_view_insert
AFTER INSERT ON user_views
FOR EACH ROW
BEGIN
    UPDATE products SET view_count = view_count + 1 WHERE id = NEW.product_id;
END//

CREATE TRIGGER after_order_item_insert_count
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE products SET purchase_count = purchase_count + NEW.quantity WHERE id = NEW.product_id;
END//

DELIMITER ;

SELECT 'Migration 006 appliquée - Fonctionnalités avancées ajoutées' as status;
