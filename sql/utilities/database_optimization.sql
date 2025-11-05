-- Script d'optimisation de la base de données
-- À exécuter périodiquement pour maintenir les performances

-- Analyser les tables pour mettre à jour les statistiques
ANALYZE TABLE users, products, categories, orders, order_items, reviews;

-- Optimiser les tables fragmentées
OPTIMIZE TABLE users, products, categories, orders, order_items, reviews;

-- Vérifier et réparer les tables si nécessaire
CHECK TABLE users, products, categories, orders, order_items, reviews;
-- REPAIR TABLE nom_table; -- À décommenter si des erreurs sont détectées

-- Nettoyer les index inutilisés (exemple)
-- DROP INDEX index_name ON table_name; -- À adapter selon les besoins

-- Statistiques de la base de données
SELECT 
    TABLE_NAME as 'Table',
    TABLE_ROWS as 'Lignes',
    ROUND(DATA_LENGTH/1024/1024, 2) as 'Taille Data (MB)',
    ROUND(INDEX_LENGTH/1024/1024, 2) as 'Taille Index (MB)',
    ROUND((DATA_LENGTH + INDEX_LENGTH)/1024/1024, 2) as 'Taille Totale (MB)'
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'ecommerce'
ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC;

SELECT 'Optimisation de la base de données terminée' as status;
