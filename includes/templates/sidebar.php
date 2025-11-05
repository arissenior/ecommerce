<?php
// Sidebar pour les pages qui en ont besoin
if (!isset($sidebar_title)) {
    $sidebar_title = "Filtres";
}
?>

<div class="col-md-3">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?php echo $sidebar_title; ?></h5>
        </div>
        <div class="card-body">
            <?php if (isset($sidebar_content)): ?>
                <?php echo $sidebar_content; ?>
            <?php else: ?>
                <div class="mb-4">
                    <h6>Catégories</h6>
                    <div class="list-group list-group-flush">
                        <a href="/ecommerce/pages/products.php" class="list-group-item list-group-item-action">Toutes les catégories</a>
                        <a href="/ecommerce/pages/products.php?category_id=1" class="list-group-item list-group-item-action">Électronique</a>
                        <a href="/ecommerce/pages/products.php?category_id=2" class="list-group-item list-group-item-action">Vêtements</a>
                        <a href="/ecommerce/pages/products.php?category_id=3" class="list-group-item list-group-item-action">Maison</a>
                        <a href="/ecommerce/pages/products.php?category_id=4" class="list-group-item list-group-item-action">Sport</a>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6>Prix</h6>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action">Moins de 50€</a>
                        <a href="#" class="list-group-item list-group-item-action">50€ - 100€</a>
                        <a href="#" class="list-group-item list-group-item-action">100€ - 200€</a>
                        <a href="#" class="list-group-item list-group-item-action">Plus de 200€</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!isset($hide_newsletter)): ?>
    <div class="card mt-4">
        <div class="card-body">
            <h6>Newsletter</h6>
            <p class="small text-muted">Inscrivez-vous pour recevoir nos offres spéciales</p>
            <form>
                <div class="mb-3">
                    <input type="email" class="form-control form-control-sm" placeholder="Votre email">
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">S'abonner</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>