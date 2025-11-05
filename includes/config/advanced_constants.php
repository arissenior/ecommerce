<?php
// Constantes pour les fonctionnalités avancées

// Configuration de l'interface utilisateur
define('SITE_THEME', 'modern'); // modern, classic, dark
define('ANIMATIONS_ENABLED', true);
define('LAZY_LOADING', true);
define('INFINITE_SCROLL', true);

// Configuration de la recherche
define('SEARCH_SUGGESTIONS_ENABLED', true);
define('SEARCH_SUGGESTIONS_LIMIT', 5);
define('ADVANCED_FILTERS', true);

// Configuration des recommandations
define('RECOMMENDATION_ENABLED', true);
define('RECOMMENDATION_ENGINE', 'hybrid'); // hybrid, collaborative, content_based
define('RECOMMENDATION_LIMIT', 8);

// Configuration des notifications
define('PUSH_NOTIFICATIONS', false);
define('EMAIL_NOTIFICATIONS', true);
define('BROWSER_NOTIFICATIONS', true);

// Configuration des performances
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 heure
define('IMAGE_OPTIMIZATION', true);
define('CDN_ENABLED', false);

// Configuration du SEO avancé
define('SCHEMA_MARKUP', true);
define('OPEN_GRAPH_TAGS', true);
define('TWITTER_CARDS', true);
define('SITEMAP_AUTO_GENERATE', true);

// Configuration de l'analytics
define('GOOGLE_ANALYTICS_ID', '');
define('FACEBOOK_PIXEL_ID', '');
define('HOTJAR_ID', '');

// Configuration des intégrations tierces
define('STRIPE_ENABLED', false);
define('PAYPAL_ENABLED', false);
define('SOCIAL_LOGIN', false);

// Configuration de la personnalisation
define('PERSONALIZATION_ENABLED', true);
define('USER_BEHAVIOR_TRACKING', true);
define('DYNAMIC_CONTENT', true);

// Constantes pour les nouvelles fonctionnalités
define('WISHLIST_ENABLED', true);
define('PRODUCT_COMPARE_ENABLED', true);
define('QUICK_VIEW_ENABLED', true);
define('PRODUCT_ZOOM_ENABLED', true);
define('ONE_PAGE_CHECKOUT', true);

// Niveaux de fonctionnalités
define('FEATURE_LEVEL', 'premium'); // basic, standard, premium

// URLs des nouvelles pages
define('WISHLIST_URL', '/ecommerce/pages/wishlist.php');
define('COMPARE_URL', '/ecommerce/pages/compare.php');
define('QUICK_VIEW_URL', '/ecommerce/api/quickview.php');
define('NOTIFICATIONS_URL', '/ecommerce/pages/notifications.php');
?>
