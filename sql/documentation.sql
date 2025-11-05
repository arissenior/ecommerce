                      Méthode manuelle



CREATE DATABASE ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

             --- Importer la structure principale --:

bash
mysql -u username -p ecommerce < sql/database.sql

         ---Exécuter les migrations (dans l'ordre) --:

bash
for file in sql/migrations/*.sql; do
    mysql -u username -p ecommerce < "$file"
done

----Charger les données de test ---:

bash
for file in sql/seeds/*.sql; do
    mysql -u username -p ecommerce < "$file"
done

       DONNEES TEST
       
    ---Données de test---
La base inclut des données de test :

Utilisateurs :

admin@ecommerce.fr / password (Admin)

jean.dupont@email.fr / password (Client)

marie.martin@email.fr / password (Client)

Produits : 15 produits dans différentes catégories

Commandes : 5 commandes d'exemple

Coupons : 3 codes de réduction   

  ----Maintenance---
  Sauvegarde régulière
  # Sauvegarde complète
mysqldump -u username -p ecommerce > backup_$(date +%Y%m%d).sql

# Sauvegarde des données critiques seulement
mysql -u username -p ecommerce < sql/utilities/backup_database.sql

--Nettoyage des données--
php sql/utilities/cleanup_old_data.php

 --Charger les données de test :--
 for file in sql/seeds/*.sql; do
    mysql -u username -p ecommerce < "$file"
done 


Ce dossier SQL complet fournit :

1. **Structure complète** avec 20+ tables normalisées
2. **Migrations** pour les évolutions futures
3. **Données de test** réalistes
4. **Scripts utilitaires** pour la maintenance
5. **Installation automatisée**
6. **Documentation détaillée**

La base de données est conçue pour être scalable, sécurisée et performante, avec tous les éléments nécessaires pour un e-commerce professionnel.
 


  
