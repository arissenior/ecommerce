<?php
$products = $data['products'];
?>

<div class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4">Bienvenue sur <?php echo SITE_NAME; ?></h1>
        <p class="lead">Découvrez nos produits exceptionnels aux meilleurs prix</p>
        <a href="/ecommerce/pages/products.php" class="btn btn-light btn-lg">Voir tous les produits</a>
    </div>
</div>

<div class="container">
    <h2 class="mb-4">Nouveaux Produits</h2>
    
    <div class="row">
        <?php foreach($products as $product): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                     class="card-img-top product-image" alt="<?php echo $product['name']; ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text flex-grow-1"><?php echo substr($product['description'], 0, 100); ?>...</p>
                    <div class="mt-auto">
                        <p class="h5 text-primary"><?php echo formatPrice($product['price']); ?></p>
                        <a href="/ecommerce/pages/product_detail.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-primary mt-2">Voir le produit</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>