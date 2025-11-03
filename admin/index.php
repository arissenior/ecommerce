<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';

redirectIfNotAdmin();

header("Location: /ecommerce/admin/dashboard.php");
exit;
?>