-- Configuration de la base de données pour l'e-commerce
-- Paramètres recommandés pour MySQL/MariaDB

-- Variables de configuration (à adapter selon l'environnement)
SET GLOBAL innodb_buffer_pool_size = 1073741824; -- 1GB pour les serveurs dédiés
SET GLOBAL max_connections = 200;
SET GLOBAL query_cache_size = 67108864; -- 64MB
SET GLOBAL tmp_table_size = 67108864; -- 64MB
SET GLOBAL max_heap_table_size = 67108864; -- 64MB

-- Configuration des caractères
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET COLLATION_CONNECTION = 'utf8mb4_unicode_ci';

-- Vérification de la configuration
SHOW VARIABLES LIKE 'character_set%';
SHOW VARIABLES LIKE 'collation%';

SELECT 'Configuration de la base de données appliquée' as status;
