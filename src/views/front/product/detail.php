<?php
$product = $data['product'];
$relatedProducts = $data['relatedProducts'];
?>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                 class="img-fluid rounded" alt="<?php echo $product['name']; ?>">
        </div>
        <div class="col-md-6">
            <h1><?php echo $product['name']; ?></h1>
            <p class="text-muted">Catégorie: <?php echo $product['category_name']; ?></p>
            <p class="h3 text-primary mb-3"><?php echo formatPrice($product['price']); ?></p>
            
            <p class="mb-4"><?php echo $product['description']; ?></p>
            
            <div class="mb-4">
                <p><strong>Stock:</strong> 
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-success">En stock (<?php echo $product['stock']; ?> disponibles)</span>
                    <?php else: ?>
                        <span class="text-danger">Rupture de stock</span>
                    <?php endif; ?>
                </p>
            </div>
            
            <?php if ($product['stock'] > 0): ?>
            <div class="d-flex align-items-center mb-4">
                <label for="quantity" class="form-label me-3 mb-0"><strong>Quantité:</strong></label>
                <input type="number" id="quantity" class="form-control me-3" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 100px;">
                <button class="btn btn-primary btn-lg" onclick="addToCart(<?php echo $product['id']; ?>)">
                    Ajouter au panier
                </button>
            </div>
            <?php else: ?>
            <button class="btn btn-secondary btn-lg" disabled>Produit indisponible</button>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($relatedProducts)): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3>Produits similaires</h3>
            <div class="row">
                <?php foreach($relatedProducts as $related): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="/ecommerce/assets/images/products/<?php echo $related['image']; ?>" 
                             class="card-img-top product-image" alt="<?php echo $related['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $related['name']; ?></h5>
                            <p class="card-text flex-grow-1"><?php echo substr($related['description'], 0, 80); ?>...</p>
                            <div class="mt-auto">
                                <p class="h6 text-primary"><?php echo formatPrice($related['price']); ?></p>
                                <a href="/ecommerce/pages/product_detail.php?id=<?php echo $related['id']; ?>" 
                                   class="btn btn-sm btn-outline-primary">Voir</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function addToCart(productId) {
    const quantity = document.getElementById('quantity').value;
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'add',
            product_id: productId,
            quantity: parseInt(quantity)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Produit ajouté au panier !');
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de l\'ajout au panier');
    });
}
</script>