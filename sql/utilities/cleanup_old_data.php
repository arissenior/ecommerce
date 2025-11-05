<?php
// Script PHP pour nettoyer les anciennes données
// Ce script supprime les données obsolètes pour optimiser la base de données

/**
 * Nettoyage des données anciennes
 * 
 * - Supprime les logs d'activité de plus de 6 mois
 * - Supprime les paniers abandonnés de plus de 30 jours
 * - Archive les commandes annulées de plus d'un an
 */

// Connexion à la base de données
$host = 'localhost';
$dbname = 'ecommerce';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Début du nettoyage des données...\n";
    
    // 1. Supprimer les logs d'activité de plus de 6 mois
    $stmt = $pdo->prepare("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH)");
    $deletedLogs = $stmt->execute();
    echo "Logs d'activité supprimés : " . $stmt->rowCount() . "\n";
    
    // 2. Supprimer les paniers abandonnés de plus de 30 jours
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE updated_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $deletedCarts = $stmt->execute();
    echo "Paniers abandonnés supprimés : " . $stmt->rowCount() . "\n";
    
    // 3. Archiver les commandes annulées de plus d'un an
    $stmt = $pdo->prepare("
        CREATE TABLE IF NOT EXISTS archived_orders LIKE orders;
        INSERT INTO archived_orders 
        SELECT * FROM orders 
        WHERE status = 'annulée' AND created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
        DELETE FROM orders 
        WHERE status = 'annulée' AND created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
    ");
    $stmt->execute();
    echo "Commandes annulées archivées\n";
    
    // 4. Nettoyer les sessions expirées (si vous utilisez des sessions en base)
    $stmt = $pdo->prepare("DELETE FROM sessions WHERE expiry < UNIX_TIMESTAMP()");
    $stmt->execute();
    echo "Sessions expirées nettoyées : " . $stmt->rowCount() . "\n";
    
    echo "Nettoyage terminé avec succès!\n";
    
} catch (PDOException $e) {
    echo "Erreur lors du nettoyage : " . $e->getMessage() . "\n";
}
?>
