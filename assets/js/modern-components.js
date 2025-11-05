// Composants interactifs modernes
class ModernComponents {
    constructor() {
        this.init();
    }
    
    init() {
        this.initImageZoom();
        this.initProductQuickView();
        this.initInfiniteScroll();
        this.initParallaxEffects();
        this.initCountdownTimers();
        this.initInteractiveFilters();
        this.initMicroInteractions();
    }
    
    // Zoom sur les images produits
    initImageZoom() {
        const productImages = document.querySelectorAll('.product-image-zoom');
        
        productImages.forEach(img => {
            const container = img.closest('.product-image-container');
            
            // Créer le conteneur de zoom
            const zoomContainer = document.createElement('div');
            zoomContainer.className = 'image-zoom-container';
            zoomContainer.style.position = 'relative';
            zoomContainer.style.overflow = 'hidden';
            
            img.parentNode.insertBefore(zoomContainer, img);
            zoomContainer.appendChild(img);
            
            // Créer la loupe
            const zoomLens = document.createElement('div');
            zoomLens.className = 'zoom-lens';
            zoomLens.style.cssText = `
                position: absolute;
                border: 2px solid #667eea;
                background: rgba(102, 126, 234, 0.2);
                cursor: zoom-in;
                display: none;
                pointer-events: none;
            `;
            zoomContainer.appendChild(zoomLens);
            
            // Événements
            zoomContainer.addEventListener('mouseenter', () => {
                zoomLens.style.display = 'block';
            });
            
            zoomContainer.addEventListener('mouseleave', () => {
                zoomLens.style.display = 'none';
            });
            
            zoomContainer.addEventListener('mousemove', (e) => {
                const rect = zoomContainer.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const lensSize = 100;
                const maxX = rect.width - lensSize;
                const maxY = rect.height - lensSize;
                
                let lensX = x - lensSize / 2;
                let lensY = y - lensSize / 2;
                
                // Contrainte dans les limites
                lensX = Math.max(0, Math.min(lensX, maxX));
                lensY = Math.max(0, Math.min(lensY, maxY));
                
                zoomLens.style.width = `${lensSize}px`;
                zoomLens.style.height = `${lensSize}px`;
                zoomLens.style.left = `${lensX}px`;
                zoomLens.style.top = `${lensY}px`;
                
                // Calcul du zoom
                const zoomLevel = 2;
                const bgX = (lensX / rect.width) * 100;
                const bgY = (lensY / rect.height) * 100;
                
                img.style.transform = `scale(${zoomLevel})`;
                img.style.transformOrigin = `${bgX}% ${bgY}%`;
            });
        });
    }
    
    // Vue rapide des produits
    initProductQuickView() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('.quick-view-btn')) {
                e.preventDefault();
                const productId = e.target.closest('.quick-view-btn').dataset.productId;
                this.openQuickView(productId);
            }
        });
        
        // Fermer la vue rapide
        document.addEventListener('click', (e) => {
            if (e.target.closest('.quick-view-close') || e.target.closest('.quick-view-overlay')) {
                this.closeQuickView();
            }
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeQuickView();
            }
        });
    }
    
    async openQuickView(productId) {
        try {
            // Afficher le loader
            this.showQuickViewLoader();
            
            // Récupérer les données du produit
            const response = await fetch(`/ecommerce/api/products.php?action=quickview&id=${productId}`);
            const data = await response.json();
            
            if (data.success) {
                this.renderQuickView(data.product);
            } else {
                throw new Error('Produit non trouvé');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showQuickViewError();
        }
    }
    
    showQuickViewLoader() {
        const modal = this.createQuickViewModal();
        modal.innerHTML = `
            <div class="quick-view-loader">
                <div class="loader-modern"></div>
                <p>Chargement du produit...</p>
            </div>
        `;
    }
    
    renderQuickView(product) {
        const modal = this.createQuickViewModal();
        modal.innerHTML = `
            <div class="quick-view-content">
                <button class="quick-view-close">&times;</button>
                <div class="row">
                    <div class="col-md-6">
                        <img src="/ecommerce/assets/images/products/${product.image}" 
                             alt="${product.name}" class="img-fluid rounded">
                        <div class="product-gallery mt-3">
                            ${this.generateProductGallery(product)}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h2>${product.name}</h2>
                        <p class="text-muted">${product.category_name}</p>
                        <p class="h3 text-primary">${this.formatPrice(product.price)}</p>
                        
                        <div class="product-meta mb-4">
                            <span class="badge ${product.stock > 0 ? 'bg-success' : 'bg-danger'}">
                                ${product.stock > 0 ? 'En stock' : 'Rupture'}
                            </span>
                            <span class="rating ms-3">
                                ${this.generateStarRating(product.average_rating)}
                            </span>
                        </div>
                        
                        <p>${product.short_description}</p>
                        
                        ${product.stock > 0 ? `
                        <div class="d-flex align-items-center mb-4">
                            <label class="me-3"><strong>Quantité:</strong></label>
                            <input type="number" class="form-control me-3" value="1" min="1" max="${product.stock}" style="width: 100px;">
                            <button class="btn btn-primary-modern add-to-cart-quick" 
                                    data-product-id="${product.id}">
                                Ajouter au panier
                            </button>
                        </div>
                        ` : `
                        <button class="btn btn-secondary" disabled>Produit indisponible</button>
                        `}
                        
                        <div class="product-actions mt-4">
                            <button class="btn btn-outline-primary me-2 add-to-wishlist" 
                                    data-product-id="${product.id}">
                                <i class="fas fa-heart"></i> Wishlist
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-share"></i> Partager
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Ajouter les événements
        this.attachQuickViewEvents(product.id);
    }
    
    createQuickViewModal() {
        let modal = document.querySelector('.quick-view-modal');
        
        if (!modal) {
            modal = document.createElement('div');
            modal.className = 'quick-view-modal';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            `;
            
            document.body.appendChild(modal);
        }
        
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
        
        return modal;
    }
    
    closeQuickView() {
        const modal = document.querySelector('.quick-view-modal');
        if (modal) {
            modal.style.opacity = '0';
            modal.style.visibility = 'hidden';
            setTimeout(() => {
                modal.remove();
            }, 300);
            document.body.style.overflow = '';
        }
    }
    
    // Scroll infini
    initInfiniteScroll() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.loadMoreProducts();
                }
            });
        }, { threshold: 0.1 });
        
        const sentinel = document.querySelector('.infinite-scroll-sentinel');
        if (sentinel) {
            observer.observe(sentinel);
        }
    }
    
    async loadMoreProducts() {
        const container = document.querySelector('.products-grid');
        const nextPage = parseInt(container.dataset.currentPage) + 1;
        const totalPages = parseInt(container.dataset.totalPages);
        
        if (nextPage > totalPages) return;
        
        try {
            // Afficher le loader
            this.showInfiniteScrollLoader();
            
            const response = await fetch(`/ecommerce/api/products.php?page=${nextPage}`);
            const data = await response.json();
            
            if (data.success) {
                this.appendProducts(data.products);
                container.dataset.currentPage = nextPage;
                
                // Cacher le loader
                this.hideInfiniteScrollLoader();
                
                // Si dernière page, cacher le sentinel
                if (nextPage >= totalPages) {
                    document.querySelector('.infinite-scroll-sentinel').style.display = 'none';
                }
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.hideInfiniteScrollLoader();
        }
    }
    
    // Effets parallaxe
    initParallaxEffects() {
        const parallaxElements = document.querySelectorAll('.parallax');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(element => {
                const speed = element.dataset.speed || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }
    
    // Compte à rebours pour les promotions
    initCountdownTimers() {
        const countdownElements = document.querySelectorAll('.countdown-timer');
        
        countdownElements.forEach(element => {
            const endDate = new Date(element.dataset.endDate).getTime();
            
            const timer = setInterval(() => {
                const now = new Date().getTime();
                const distance = endDate - now;
                
                if (distance < 0) {
                    clearInterval(timer);
                    element.innerHTML = 'Promotion terminée';
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                element.innerHTML = `
                    <div class="countdown-item">
                        <span class="countdown-value">${days}</span>
                        <span class="countdown-label">Jours</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${hours}</span>
                        <span class="countdown-label">Heures</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${minutes}</span>
                        <span class="countdown-label">Minutes</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${seconds}</span>
                        <span class="countdown-label">Secondes</span>
                    </div>
                `;
            }, 1000);
        });
    }
    
    // Filtres interactifs
    initInteractiveFilters() {
        const filterForm = document.querySelector('#product-filters');
        if (!filterForm) return;
        
        // Mise à jour en temps réel des prix
        const priceInputs = filterForm.querySelectorAll('input[type="range"]');
        priceInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                const output = e.target.nextElementSibling;
                if (output) {
                    output.textContent = `${value}€`;
                }
                
                // Déclencher la recherche automatique
                this.debouncedFilterProducts();
            });
        });
        
        // Recherche en temps réel
        const searchInput = filterForm.querySelector('input[name="q"]');
        if (searchInput) {
            searchInput.addEventListener('input', this.debouncedFilterProducts.bind(this));
        }
        
        // Filtres à cocher
        const checkboxes = filterForm.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', this.debouncedFilterProducts.bind(this));
        });
    }
    
    // Anti-rebond pour les recherches
    debouncedFilterProducts = this.debounce(() => {
        this.applyFilters();
    }, 300);
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    async applyFilters() {
        const formData = new FormData(document.querySelector('#product-filters'));
        const params = new URLSearchParams();
        
        for (let [key, value] of formData) {
            params.append(key, value);
        }
        
        try {
            const response = await fetch(`/ecommerce/api/products.php?${params}`);
            const data = await response.json();
            
            if (data.success) {
                this.updateProductGrid(data.products);
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }
    
    // Micro-interactions
    initMicroInteractions() {
        // Like produits
        document.addEventListener('click', (e) => {
            if (e.target.closest('.like-product')) {
                e.preventDefault();
                this.toggleLike(e.target.closest('.like-product'));
            }
        });
        
        // Ajout au panier avec animation
        document.addEventListener('click', (e) => {
            if (e.target.closest('.add-to-cart-animated')) {
                e.preventDefault();
                this.animateAddToCart(e.target.closest('.add-to-cart-animated'));
            }
        });
        
        // Tooltips personnalisés
        this.initCustomTooltips();
    }
    
    toggleLike(button) {
        const productId = button.dataset.productId;
        const isLiked = button.classList.contains('liked');
        
        button.classList.toggle('liked', !isLiked);
        
        // Animation
        button.style.transform = 'scale(1.2)';
        setTimeout(() => {
            button.style.transform = 'scale(1)';
        }, 300);
        
        // Appel API
        fetch('/ecommerce/api/wishlist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: isLiked ? 'remove' : 'add',
                product_id: productId
            })
        });
    }
    
    animateAddToCart(button) {
        const productImage = button.closest('.card').querySelector('img');
        const cartIcon = document.querySelector('.cart-icon');
        
        if (!productImage || !cartIcon) return;
        
        // Créer un clone de l'image
        const clone = productImage.cloneNode(true);
        const rect = productImage.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();
        
        clone.style.cssText = `
            position: fixed;
            left: ${rect.left}px;
            top: ${rect.top}px;
            width: ${rect.width}px;
            height: ${rect.height}px;
            transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 10000;
            pointer-events: none;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        `;
        
        document.body.appendChild(clone);
        
        // Animation
        setTimeout(() => {
            clone.style.left = `${cartRect.left}px`;
            clone.style.top = `${cartRect.top}px`;
            clone.style.width = '30px';
            clone.style.height = '30px';
            clone.style.opacity = '0.5';
            clone.style.transform = 'scale(0.5) rotate(360deg)';
        }, 50);
        
        // Nettoyer
        setTimeout(() => {
            clone.remove();
            
            // Animation du compteur panier
            this.animateCartCounter();
        }, 800);
    }
    
    animateCartCounter() {
        const counter = document.querySelector('.cart-counter');
        if (counter) {
            counter.classList.add('pulse');
            setTimeout(() => counter.classList.remove('pulse'), 600);
        }
    }
    
    // Méthodes utilitaires
    formatPrice(price) {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: 'EUR'
        }).format(price);
    }
    
    generateStarRating(rating) {
        const stars = [];
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        for (let i = 0; i < 5; i++) {
            if (i < fullStars) {
                stars.push('<i class="fas fa-star text-warning"></i>');
            } else if (i === fullStars && hasHalfStar) {
                stars.push('<i class="fas fa-star-half-alt text-warning"></i>');
            } else {
                stars.push('<i class="far fa-star text-warning"></i>');
            }
        }
        
        return stars.join('');
    }
    
    generateProductGallery(product) {
        if (!product.image_gallery) return '';
        
        const gallery = JSON.parse(product.image_gallery);
        return gallery.map(img => `
            <img src="/ecommerce/assets/images/products/${img}" 
                 alt="${product.name}" 
                 class="img-thumbnail me-2" 
                 style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;">
        `).join('');
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
    new ModernComponents();
});
