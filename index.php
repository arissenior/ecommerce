<?php
require_once 'includes/config/database.php';
require_once 'includes/functions/helpers.php';
require_once 'includes/functions/auth.php';
require_once 'includes/classes/Database.php';

// Routage basique
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        include 'pages/index.php';
        break;
    case 'products':
        include 'pages/products.php';
        break;
    case 'cart':
        include 'pages/cart.php';
        break;
    case 'checkout':
        include 'pages/checkout.php';
        break;
    case 'login':
        include 'pages/login.php';
        break;
    case 'register':
        include 'pages/register.php';
        break;
    case 'contact':
        include 'pages/contact.php';
        break;
    default:
        include 'pages/404.php';
        break;
}
?>