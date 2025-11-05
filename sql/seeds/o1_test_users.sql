-- Seeds : Utilisateurs de test
INSERT INTO users (email, password, first_name, last_name, role, address, city, postal_code, phone) VALUES 
('test.customer@email.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test', 'Customer', 'customer', '123 Test Street', 'Test City', '75000', '01 23 45 67 89'),
('vendor@email.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Vendor', 'User', 'customer', '456 Vendor Ave', 'Vendor City', '69000', '04 56 78 90 12');

-- Adresses pour les utilisateurs de test
INSERT INTO user_addresses (user_id, type, first_name, last_name, address_line_1, city, postal_code, country, phone, is_default) VALUES 
(5, 'shipping', 'Test', 'Customer', '123 Test Street', 'Test City', '75000', 'France', '01 23 45 67 89', TRUE),
(5, 'billing', 'Test', 'Customer', '123 Test Street', 'Test City', '75000', 'France', '01 23 45 67 89', TRUE),
(6, 'shipping', 'Vendor', 'User', '456 Vendor Ave', 'Vendor City', '69000', 'France', '04 56 78 90 12', TRUE);

SELECT 'Seeds 01 appliqués - Utilisateurs de test créés' as status;
