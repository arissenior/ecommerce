<?php
include '../includes/templates/header.php';
redirectIfNotLoggedIn();
?>

<div class="container">
    <h1>Checkout</h1>
    <form action="/ecommerce/api/checkout.php" method="post">
        <!-- Formulaire de commande -->
        <button type="submit">Commander</button>
    </form>
</div>

<?php include '../includes/templates/footer.php'; ?>