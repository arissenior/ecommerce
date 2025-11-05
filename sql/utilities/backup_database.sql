-- Script de sauvegarde des données importantes
-- Ce script peut être exécuté régulièrement pour sauvegarder les données critiques

-- Création d'une table de sauvegarde des commandes
CREATE TABLE IF NOT EXISTS order_backups LIKE orders;
TRUNCATE TABLE order_backups;
INSERT INTO order_backups SELECT * FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Sauvegarde des utilisateurs actifs
CREATE TABLE IF NOT EXISTS user_backups LIKE users;
TRUNCATE TABLE user_backups;
INSERT INTO user_backups SELECT * FROM users WHERE is_active = TRUE;

-- Sauvegarde des produits en stock
CREATE TABLE IF NOT EXISTS product_backups LIKE products;
TRUNCATE TABLE product_backups;
INSERT INTO product_backups SELECT * FROM products WHERE is_active = TRUE AND stock > 0;

SELECT 'Sauvegarde des données critiques effectuée' as status;
