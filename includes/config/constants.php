<?php
define('SITE_NAME', 'Mon E-commerce');
define('SITE_URL', 'http://localhost/ecommerce');
define('UPLOAD_PATH', __DIR__ . '/../../assets/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Statuts des commandes
define('STATUS_PENDING', 'en_attente');
define('STATUS_PAID', 'payée');
define('STATUS_SHIPPED', 'expédiée');
define('STATUS_DELIVERED', 'livrée');
define('STATUS_CANCELLED', 'annulée');
?>