<?php
require_once '../includes/config/database.php';
require_once '../includes/config/constants.php';
require_once '../includes/classes/Product.php';
require_once '../includes/classes/RecommendationEngine.php';
require_once '../includes/templates/header_modern.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);
$recommendationEngine = new RecommendationEngine($db);

// Produits en vedette
if (method_exists($product, 'getFeaturedProducts')) {
    $featuredProducts = $product->getFeaturedProducts();
} elseif (method_exists($product, 'getProducts')) {
    // fallback: try generic getProducts with a featured filter if available
    $featuredProducts = $product->getProducts(['is_featured' => 1]);
} else {
    // safe fallback to avoid a fatal error if neither method exists
    $featuredProducts = [];
}

// Produits populaires
$popularProducts = $product->getPopularProducts(8);

// Recommandations (si utilisateur connecté)
$personalRecommendations = [];
if (isset($_SESSION['user_id'])) {
    $personalRecommendations = $recommendationEngine->getRecommendationsForUser($_SESSION['user_id'], 6);
}

// Promotions
$promotions = $product->getPromotionalProducts(4);
?>

<!-- Hero Section Moderne -->
<section class="hero-modern">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content animate-fade-in-up">
                <h1 class="display-4 fw-bold mb-4">Découvrez l'Excellence</h1>
                <p class="lead mb-5">Des produits soigneusement sélectionnés pour votre style de vie moderne. Qualité, innovation et design réunis.</p>
                <div class="hero-actions">
                    <a href="/ecommerce/pages/products.php" class="btn btn-light btn-lg me-3">Explorer la boutique</a>
                    <a href="#featured" class="btn btn-outline-light btn-lg">Découvrir</a>
                </div>
            </div>
            <div class="col-lg-6 animate-slide-in-left">
                <div class="hero-visual">
                    <img src="/ecommerce/assets/images/hero-product.png" alt="Produit vedette" class="img-fluid parallax" data-speed="0.3">
                    <div class="floating-badge badge-new">Nouveau</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card sales">
                    <h3 class="display-6 fw-bold text-primary">10K+</h3>
                    <p class="text-muted">Produits vendus</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card users">
                    <h3 class="display-6 fw-bold text-primary">5K+</h3>
                    <p class="text-muted">Clients satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card orders">
                    <h3 class="display-6 fw-bold text-primary">98%</h3>
                    <p class="text-muted">Taux de satisfaction</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card revenue">
                    <h3 class="display-6 fw-bold text-primary">24h</h3>
                    <p class="text-muted">Livraison express</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produits en vedette -->
<section id="featured" class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title">Produits Vedettes</h2>
                <p class="section-subtitle">Découvrez nos produits les plus populaires</p>
            </div>
        </div>
        <div class="row grid-modern">
            <?php foreach($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-badges">
                        <?php if($product['is_featured']): ?>
                            <span class="badge-modern badge-popular">Populaire</span>
                        <?php endif; ?>
                        <?php if($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                            <span class="badge-modern badge-sale">-<?php echo round(($product['compare_price'] - $product['price']) / $product['compare_price'] * 100); ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-image-container">
                        <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                             class="card-img-top product-image-zoom" 
                             alt="<?php echo $product['name']; ?>">
                        <div class="product-overlay">
                            <button class="btn btn-primary-modern quick-view-btn" 
                                    data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-eye"></i> Vue rapide
                            </button>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text flex-grow-1 text-muted">
                            <?php echo substr($product['short_description'] ?? $product['description'], 0, 100); ?>...
                        </p>
                        <div class="product-meta mb-3">
                            <div class="rating">
                                <?php
                                $rating = $product['average_rating'] ?? 0;
                                $fullStars = floor($rating);
                                $hasHalfStar = $rating - $fullStars >= 0.5;
                                
                                for ($i = 0; $i < 5; $i++) {
                                    if ($i < $fullStars) {
                                        echo '<i class="fas fa-star text-warning"></i>';
                                    } else if ($i == $fullStars && $hasHalfStar) {
                                        echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-warning"></i>';
                                    }
                                }
                                ?>
                                <small class="text-muted ms-1">(<?php echo $product['review_count'] ?? 0; ?>)</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div class="price-section">
                                <span class="h5 text-primary"><?php echo formatPrice($product['price']); ?></span>
                                <?php if($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                                    <span class="text-muted text-decoration-line-through ms-2">
                                        <?php echo formatPrice($product['compare_price']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <button class="btn btn-primary-modern btn-sm add-to-cart-animated" 
                                    data-product-id="<?php echo $product['id']; ?>"
                                    <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bannière promotionnelle -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="display-5 fw-bold">Promotion Spéciale</h3>
                <p class="lead">Profitez de -30% sur tous les produits de la catégorie Électronique</p>
                <div class="countdown-timer mt-4" data-end-date="2024-12-31T23:59:59">
                    <!-- Le compte à rebours sera généré par JavaScript -->
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="promo-badge">
                    <span class="display-1 fw-bold text-warning">-30%</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recommandations personnalisées -->
<?php if (!empty($personalRecommendations)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-title">Recommandés pour vous</h2>
                <p class="section-subtitle">Basé sur vos préférences</p>
            </div>
        </div>
        <div class="row">
            <?php foreach($personalRecommendations as $product): ?>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <div class="card card-modern h-100">
                    <img src="/ecommerce/assets/images/products/<?php echo $product['image']; ?>" 
                         class="card-img-top" 
                         alt="<?php echo $product['name']; ?>">
                    <div class="card-body text-center">
                        <h6 class="card-title"><?php echo $product['name']; ?></h6>
                        <p class="h6 text-primary mb-0"><?php echo formatPrice($product['price']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Témoignages -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title">Ils nous font confiance</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card card-modern text-center p-4">
                    <div class="testimonial-avatar mb-3">
                        <img src="/ecommerce/assets/images/avatars/1.jpg" alt="Client" class="rounded-circle" width="80">
                    </div>
                    <div class="rating mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="testimonial-text">"Service exceptionnel et produits de qualité. Livraison rapide et emballage soigné."</p>
                    <h6 class="testimonial-author">Marie L.</h6>
                    <p class="text-muted small">Paris</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card card-modern text-center p-4">
                    <div class="testimonial-avatar mb-3">
                        <img src="/ecommerce/assets/images/avatars/2.jpg" alt="Client" class="rounded-circle" width="80">
                    </div>
                    <div class="rating mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                    <p class="testimonial-text">"Le rapport qualité-prix est excellent. Je recommande vivement cette boutique !"</p>
                    <h6 class="testimonial-author">Pierre D.</h6>
                    <p class="text-muted small">Lyon</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card card-modern text-center p-4">
                    <div class="testimonial-avatar mb-3">
                        <img src="/ecommerce/assets/images/avatars/3.jpg" alt="Client" class="rounded-circle" width="80">
                    </div>
                    <div class="rating mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="testimonial-text">"Service client réactif et professionnel. Mon produit est arrivé en parfait état."</p>
                    <h6 class="testimonial-author">Sophie M.</h6>
                    <p class="text-muted small">Marseille</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="fw-bold">Restez informé</h3>
                <p class="mb-0">Recevez nos offres exclusives et actualités en avant-première</p>
            </div>
            <div class="col-md-6">
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Votre email" required>
                        <button class="btn btn-light" type="submit">
                            <i class="fas fa-paper-plane"></i> S'abonner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/templates/footer_modern.php'; ?>
