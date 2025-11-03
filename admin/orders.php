<?php
require_once '../includes/config/database.php';
require_once '../includes/config/constants.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../src/models/OrderModel.php';

redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$orderModel = new OrderModel($db);

$message = '';

// Mettre à jour le statut d'une commande
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    if ($orderModel->updateOrderStatus($order_id, $status)) {
        $message = '<div class="alert alert-success">Statut de la commande mis à jour.</div>';
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de la mise à jour.</div>';
    }
}

// Récupérer toutes les commandes
$orders = $orderModel->getAllOrders();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commandes - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/ecommerce/assets/css/admin.css">
</head>
<body>
    <?php include '../includes/templates/admin_header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/templates/admin_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gestion des commandes</h1>
                </div>
                
                <?php echo $message; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client</th>
                                        <th>Total</th>
                                        <th>Statut</th>
                                        <th>Méthode de paiement</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td>
                                            <?php echo $order['first_name'] . ' ' . $order['last_name']; ?><br>
                                            <small class="text-muted"><?php echo $order['email']; ?></small>
                                        </td>
                                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                                        <td>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="en_attente" <?php echo $order['status'] == 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                                    <option value="payée" <?php echo $order['status'] == 'payée' ? 'selected' : ''; ?>>Payée</option>
                                                    <option value="expédiée" <?php echo $order['status'] == 'expédiée' ? 'selected' : ''; ?>>Expédiée</option>
                                                    <option value="livrée" <?php echo $order['status'] == 'livrée' ? 'selected' : ''; ?>>Livrée</option>
                                                    <option value="annulée" <?php echo $order['status'] == 'annulée' ? 'selected' : ''; ?>>Annulée</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                        <td><?php echo $order['payment_method']; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="/ecommerce/admin/order_detail.php?id=<?php echo $order['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">Voir</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>