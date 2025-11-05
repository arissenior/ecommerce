-- Seeds : Avis de test supplémentaires
INSERT INTO reviews (product_id, user_id, rating, title, comment, is_approved) VALUES 
(2, 3, 4, 'Bon téléphone', 'Le Samsung est performant mais la batterie pourrait être meilleure.', TRUE),
(3, 2, 5, 'Excellent ordinateur', 'Le MacBook Air M2 est parfait pour le travail et les études.', TRUE),
(4, 4, 4, 'T-shirt confortable', 'Bon rapport qualité-prix, tissu agréable.', TRUE),
(5, 3, 5, 'Canapé très confortable', 'Nous en sommes très satisfaits, livraison rapide.', TRUE),
(6, 2, 4, 'Bon ballon', 'Idéal pour jouer au foot entre amis.', TRUE),
(7, 4, 5, 'Meilleur casque', 'La réduction de bruit est incroyable, son excellent.', TRUE),
(8, 3, 3, 'Correcte', 'La montre fait le job mais l''autonomie est moyenne.', TRUE),
(12, 2, 5, 'AirPods géniaux', 'Son impeccable et confortables à porter.', TRUE),
(13, 4, 5, 'PS5 extraordinaire', 'Les jeux sont fluides, chargement ultra rapide.', TRUE);

SELECT 'Seeds 04 appliqués - Avis de test ajoutés' as status;
