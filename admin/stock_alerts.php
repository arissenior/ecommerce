<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../src/models/ProductModel.php';

redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$productModel = new ProductModel($db);

// Récupérer les produits avec un stock faible
$lowStockProducts = $productModel->getLowStockProducts();

// Marquer une alerte comme notifiée
if (isset($_POST['mark_notified'])) {
    $product_id = $_POST['product_id'];
    $productModel->markStockAlertNotified($product_id);
    header("Location: stock_alerts.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertes de stock - Administration</title>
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
                    <h1 class="h2">Alertes de stock</h1>
                </div>

                <?php if (count($lowStockProducts) > 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?php echo count($lowStockProducts); ?> produit(s) ont un stock faible.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>SKU</th>
                                    <th>Stock actuel</th>
                                    <th>Seuil d'alerte</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lowStockProducts as $product): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                                                 alt="<?php echo $product['name']; ?>" 
                                                 style="width: 50px; height: 50px; object-fit: cover;" class="me-3">
                                            <div><?php echo $product['name']; ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo $product['sku']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $product['stock'] == 0 ? 'danger' : 'warning'; ?>">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $product['low_stock_threshold']; ?></td>
                                    <td>
                                        <?php if($product['notified']): ?>
                                            <span class="badge bg-secondary">Notifié</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">À notifier</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/ecommerce/admin/product_edit.php?id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">Réapprovisionner</a>
                                        <?php if(!$product['notified']): ?>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" name="mark_notified" class="btn btn-sm btn-outline-secondary">
                                                    Marquer comme notifié
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        Aucune alerte de stock pour le moment.
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
