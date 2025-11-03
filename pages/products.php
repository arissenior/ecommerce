<?php
require_once '../includes/config/database.php';
require_once '../includes/config/constants.php';
require_once '../includes/classes/Product.php';
require_once '../includes/templates/header.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

if (!empty($search)) {
    $stmt = $product->search($search);
} else {
    $stmt = $product->read();
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Nos Produits</h1>
        </div>
        <div class="col-md-4">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" 
                       placeholder="Rechercher..." value="<?php echo $search; ?>">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if (count($products) > 0): ?>
            <?php foreach($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                         class="card-img-top" alt="<?php echo $product['name']; ?>"
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text flex-grow-1"><?php echo substr($product['description'], 0, 150); ?>...</p>
                        <div class="mt-auto">
                            <p class="h5 text-primary"><?php echo formatPrice($product['price']); ?></p>
                            <p class="text-muted">Stock: <?php echo $product['stock']; ?></p>
                            <a href="/ecommerce/pages/product_detail.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-primary">Voir détails</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Aucun produit trouvé.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/templates/footer.php'; ?>