<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../includes/classes/Cart.php';
require_once '../includes/templates/header.php';

redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();
$cart = new Cart($db);
$cart->user_id = $_SESSION['user_id'];

$cartItems = $cart->getCartItems();
$total = 0;
?>

<div class="container">
    <h1>Mon Panier</h1>
    
    <?php if ($cartItems->rowCount() > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $cartItems->fetch(PDO::FETCH_ASSOC)): 
                    $itemTotal = $item['price'] * $item['quantity'];
                    $total += $itemTotal;
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="/ecommerce/assets/images/products/<?php echo $item['image']; ?>" 
                                 alt="<?php echo $item['name']; ?>" 
                                 style="width: 50px; height: 50px; object-fit: cover;" class="me-3">
                            <div><?php echo $item['name']; ?></div>
                        </div>
                    </td>
                    <td><?php echo formatPrice($item['price']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo formatPrice($itemTotal); ?></td>
                    <td>
                        <a href="/ecommerce/api/cart.php?action=remove&product_id=<?php echo $item['product_id']; ?>" 
                           class="btn btn-danger btn-sm">Supprimer</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong><?php echo formatPrice($total); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="text-end">
        <a href="/ecommerce/pages/checkout.php" class="btn btn-success btn-lg">Passer la commande</a>
    </div>
    <?php else: ?>
    <div class="alert alert-info text-center">
        Votre panier est vide.
        <br>
        <a href="/ecommerce/pages/products.php" class="btn btn-primary mt-3">Découvrir nos produits</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/templates/footer.php'; ?>