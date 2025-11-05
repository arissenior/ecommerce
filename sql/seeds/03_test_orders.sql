-- Seeds : Commandes de test
INSERT INTO orders (order_number, user_id, total_amount, subtotal_amount, tax_amount, shipping_amount, discount_amount, status, payment_status, payment_method, shipping_address, billing_address) VALUES 
('CMD20230003', 2, 1108.00, 1058.00, 0, 4.90, 45.10, 'en_attente', 'en_attente', 'carte', '15 Rue de la République, 75001 Paris', '15 Rue de la République, 75001 Paris'),
('CMD20230004', 3, 848.99, 798.99, 0, 0, 50.00, 'payée', 'payée', 'paypal', '42 Avenue des Champs-Élysées, 69001 Lyon', '42 Avenue des Champs-Élysées, 69001 Lyon'),
('CMD20230005', 4, 299.00, 299.00, 0, 4.90, 0, 'expédiée', 'payée', 'carte', '78 Boulevard Saint-Germain, 75006 Paris', '78 Boulevard Saint-Germain, 75006 Paris');

INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price) VALUES 
(3, 2, 'Samsung Galaxy S23', 959.00, 1, 959.00),
(3, 8, 'Montre Connectée', 199.00, 1, 199.00),
(4, 4, 'T-shirt Homme Coton', 24.99, 2, 49.98),
(4, 6, 'Ballon de Football', 34.99, 1, 34.99),
(4, 14, 'Nike Air Max 270', 149.99, 1, 149.99),
(4, 15, 'Livre React JS', 39.99, 1, 39.99),
(4, 7, 'Casque Audio Sony', 349.00, 1, 349.00),
(4, 8, 'Montre Connectée', 199.00, 1, 199.00),
(5, 12, 'AirPods Pro 2', 299.00, 1, 299.00);

-- Application de coupons
INSERT INTO coupon_usage (coupon_id, user_id, order_id) VALUES 
(1, 2, 3),
(3, 3, 4);

SELECT 'Seeds 03 appliqués - Commandes de test créées' as status;
