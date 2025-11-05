-- Seeds : Produits de test supplémentaires
INSERT INTO products (name, slug, description, short_description, price, compare_price, sku, image, category_id, stock, is_featured, brand) VALUES 
('iPad Air 5', 'ipad-air-5', 'Tablette Apple avec puce M1 et écran Liquid Retina', 'iPad Air 5 64GB - Écran 10.9" - Puce M1', 759.00, 799.00, 'IPADAIR5', 'ipad-air.jpg', 10, 40, TRUE, 'Apple'),
('AirPods Pro 2', 'airpods-pro-2', 'Écouteurs sans fil avec réduction de bruit active', 'AirPods Pro 2 - Réduction bruit - Boîtier MagSafe', 299.00, 329.00, 'APPPRO2', 'airpods-pro.jpg', 1, 120, FALSE, 'Apple'),
('PlayStation 5', 'playstation-5', 'Console de jeu next-gen avec SSD ultra-rapide', 'PS5 - 825GB SSD - Manette DualSense', 549.00, 599.00, 'PS5STD', 'ps5.jpg', 13, 25, TRUE, 'Sony'),
('Nike Air Max 270', 'nike-air-max-270', 'Chaussures de sport avec amorti Air Max', 'Nike Air Max 270 - Taille 42 - Noir/Blanc', 149.99, 169.99, 'NKAM270', 'nike-airmax.jpg', 2, 80, FALSE, 'Nike'),
('Livre React JS', 'livre-react-js', 'Guide complet pour apprendre React JS et Next.js', 'React JS - Développement web moderne - 450 pages', 39.99, 49.99, 'BKREACT', 'livre-react.jpg', 5, 150, FALSE, 'Éditions Tech'),
('Robot Cuiseur', 'robot-cuiseur', 'Robot multifonction avec cuiseur intégré', 'Robot cuiseur - 15 fonctions - Capacité 2L', 199.00, 249.00, 'RBTCOOK', 'robot-cuisine.jpg', 3, 30, TRUE, 'KitchenPro');

-- Images supplémentaires pour la galerie
UPDATE products SET image_gallery = '["iphone14pro-2.jpg", "iphone14pro-3.jpg"]' WHERE id = 1;
UPDATE products SET image_gallery = '["galaxys23-2.jpg", "galaxys23-3.jpg"]' WHERE id = 2;
UPDATE products SET image_gallery = '["macbookairm2-2.jpg", "macbookairm2-3.jpg"]' WHERE id = 3;

SELECT 'Seeds 02 appliqués - Produits de test ajoutés' as status;
