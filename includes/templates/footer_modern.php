    </main>

    <!-- Footer Moderne -->
    <footer class="bg-dark text-white pt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-star me-2"></i><?php echo SITE_NAME; ?>
                    </h5>
                    <p class="text-muted">Votre boutique en ligne de confiance. Qualité, innovation et service client exceptionnel.</p>
                    <div class="social-links mt-4">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-4">Boutique</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/ecommerce/pages/products.php" class="text-muted text-decoration-none">Tous les produits</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/promotions.php" class="text-muted text-decoration-none">Promotions</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/new-arrivals.php" class="text-muted text-decoration-none">Nouveautés</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/best-sellers.php" class="text-muted text-decoration-none">Meilleures ventes</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-4">Informations</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/ecommerce/pages/about.php" class="text-muted text-decoration-none">À propos</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/contact.php" class="text-muted text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/shipping.php" class="text-muted text-decoration-none">Livraison</a></li>
                        <li class="mb-2"><a href="/ecommerce/pages/returns.php" class="text-muted text-decoration-none">Retours</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <h6 class="fw-bold mb-4">Newsletter</h6>
                    <p class="text-muted mb-3">Inscrivez-vous pour recevoir nos offres exclusives</p>
                    <form class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Votre email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    
                    <div class="payment-methods mt-4">
                        <h6 class="fw-bold mb-3">Paiements sécurisés</h6>
                        <div class="d-flex gap-2">
                            <i class="fab fa-cc-visa fa-2x text-muted"></i>
                            <i class="fab fa-cc-mastercard fa-2x text-muted"></i>
                            <i class="fab fa-cc-paypal fa-2x text-muted"></i>
                            <i class="fab fa-cc-apple-pay fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-5">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="/ecommerce/pages/terms.php" class="text-muted text-decoration-none">CGV</a></li>
                        <li class="list-inline-item"><a href="/ecommerce/pages/privacy.php" class="text-muted text-decoration-none">Confidentialité</a></li>
                        <li class="list-inline-item"><a href="/ecommerce/pages/cookies.php" class="text-muted text-decoration-none">Cookies</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-primary-modern back-to-top" title="Retour en haut">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="/ecommerce/assets/js/modern-components.js"></script>
    <script src="/ecommerce/assets/js/app.js"></script>
    
    <script>
    // Gestion du thème sombre/clair
    const themeToggle = document.querySelector('.theme-toggle');
    const themeIcon = themeToggle.querySelector('i');
    
    themeToggle.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-bs-theme', newTheme);
        themeIcon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        
        // Sauvegarder la préférence
        localStorage.setItem('theme', newTheme);
    });
    
    // Charger la préférence de thème
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
    themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    
    // Back to top
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Navigation scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar-modern');
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    </script>
</body>
</html>
