<?php
require_once '../includes/config/database.php';
require_once '../includes/config/constants.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../src/models/ProductModel.php';
require_once '../src/models/CategoryModel.php';

redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$productModel = new ProductModel($db);
$categoryModel = new CategoryModel($db);

$message = '';

// Supprimer un produit
if (isset($_GET['delete_id'])) {
    if ($productModel->deleteProduct($_GET['delete_id'])) {
        $message = '<div class="alert alert-success">Produit supprimé avec succès.</div>';
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de la suppression du produit.</div>';
    }
}

// Récupérer tous les produits
$products = $productModel->getAllProducts();
$categories = $categoryModel->getAllCategories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des produits - <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">Gestion des produits</h1>
                    <a href="/ecommerce/admin/product_edit.php" class="btn btn-primary">Ajouter un produit</a>
                </div>
                
                <?php echo $message; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Stock</th>
                                        <th>Catégorie</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($products as $product): ?>
                                    <tr>
                                        <td><?php echo $product['id']; ?></td>
                                        <td>
                                            <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                                                 alt="<?php echo $product['name']; ?>" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td><?php echo $product['name']; ?></td>
                                        <td><?php echo formatPrice($product['price']); ?></td>
                                        <td><?php echo $product['stock']; ?></td>
                                        <td><?php echo $product['category_name']; ?></td>
                                        <td>
                                            <?php if ($product['is_active']): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="/ecommerce/admin/product_edit.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">Modifier</a>
                                            <a href="/ecommerce/admin/products.php?delete_id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">Supprimer</a>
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