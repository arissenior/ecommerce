// Scripts pour la gestion du panier

document.addEventListener('DOMContentLoaded', function() {
    initializeCart();
});

function initializeCart() {
    // Mise à jour des quantités
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = this.value;
            
            if (quantity > 0) {
                updateCartQuantity(productId, quantity);
            } else {
                removeFromCart(productId);
            }
        });
    });

    // Boutons de suppression
    const removeButtons = document.querySelectorAll('.btn-remove');
    removeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            removeFromCart(productId);
        });
    });

    // Vider le panier
    const clearButton = document.querySelector('.btn-clear');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir vider votre panier ?')) {
                clearCart();
            }
        });
    }

    // Mettre à jour le compteur du panier au chargement
    updateCartCounter();
}

// Fonction pour mettre à jour la quantité d'un produit dans le panier
function updateCartQuantity(productId, quantity) {
    showCartLoading();
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'update',
            product_id: productId,
            quantity: parseInt(quantity)
        })
    })
    .then(response => response.json())
    .then(data => {
        hideCartLoading();
        if (data.success) {
            updateCartDisplay(data);
            showCartNotification('Quantité mise à jour', 'success');
        } else {
            showCartNotification('Erreur: ' + data.message, 'error');
            location.reload();
        }
    })
    .catch(error => {
        hideCartLoading();
        console.error('Error:', error);
        showCartNotification('Erreur lors de la mise à jour du panier', 'error');
    });
}

// Fonction pour supprimer un produit du panier
function removeFromCart(productId) {
    if (!confirm('Êtes-vous sûr de vouloir retirer ce produit du panier ?')) {
        return;
    }
    
    showCartLoading();
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'remove',
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        hideCartLoading();
        if (data.success) {
            updateCartDisplay(data);
            // Supprimer la ligne du tableau
            const row = document.querySelector(`[data-product-id="${productId}"]`).closest('tr');
            if (row) {
                row.remove();
            }
            // Recalculer le total si nécessaire
            recalculateTotal();
            showCartNotification('Produit retiré du panier', 'success');
        } else {
            showCartNotification('Erreur: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideCartLoading();
        console.error('Error:', error);
        showCartNotification('Erreur lors de la suppression du produit', 'error');
    });
}

// Fonction pour vider le panier
function clearCart() {
    showCartLoading();
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'clear'
        })
    })
    .then(response => response.json())
    .then(data => {
        hideCartLoading();
        if (data.success) {
            // Rediriger ou mettre à jour l'affichage
            location.reload();
        } else {
            showCartNotification('Erreur: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideCartLoading();
        console.error('Error:', error);
        showCartNotification('Erreur lors du vidage du panier', 'error');
    });
}

// Fonction pour mettre à jour l'affichage du panier
function updateCartDisplay(cartData) {
    // Mettre à jour le compteur d'articles dans le header
    updateCartCounter(cartData.cartCount);
    
    // Mettre à jour le total
    const totalElement = document.querySelector('.cart-total');
    if (totalElement && cartData.total !== undefined) {
        totalElement.textContent = formatPrice(cartData.total);
    }
}

// Fonction pour recalculer le total (en cas de suppression d'éléments)
function recalculateTotal() {
    let total = 0;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const priceElement = row.querySelector('.item-price');
        const quantityInput = row.querySelector('.quantity-input');
        
        if (priceElement && quantityInput) {
            const price = parseFloat(priceElement.textContent.replace(/[^\d,]/g, '').replace(',', '.'));
            const quantity = parseInt(quantityInput.value);
            const itemTotal = price * quantity;
            
            const totalElement = row.querySelector('.item-total');
            if (totalElement) {
                totalElement.textContent = formatPrice(itemTotal);
            }
            
            total += itemTotal;
        }
    });
    
    const totalElement = document.querySelector('.cart-total');
    if (totalElement) {
        totalElement.textContent = formatPrice(total);
    }
    
    // Vérifier si le panier est vide
    if (rows.length === 0) {
        const cartTable = document.querySelector('.table-responsive');
        if (cartTable) {
            cartTable.innerHTML = `
                <div class="alert alert-info text-center">
                    Votre panier est vide.
                    <br>
                    <a href="/ecommerce/pages/products.php" class="btn btn-primary mt-2">Découvrir nos produits</a>
                </div>
            `;
        }
    }
}

// Fonction pour formater le prix
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(price);
}

// Fonctions pour afficher/masquer le loading
function showCartLoading() {
    // Implémentez un indicateur de chargement si nécessaire
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        button.disabled = true;
    });
}

function hideCartLoading() {
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        button.disabled = false;
    });
}

// Fonction pour mettre à jour le compteur du panier
function updateCartCounter(count = null) {
    if (count === null) {
        // Récupérer le nombre d'articles via l'API
        fetch('/ecommerce/api/cart.php?action=get')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    setCartCounter(data.data.count);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    } else {
        setCartCounter(count);
    }
}

function setCartCounter(count) {
    const cartCounter = document.querySelector('.cart-counter');
    if (cartCounter) {
        cartCounter.textContent = count;
        
        // Ajouter une animation
        cartCounter.classList.add('pulse');
        setTimeout(() => {
            cartCounter.classList.remove('pulse');
        }, 500);
    }
}

// Fonction pour ajouter un produit au panier depuis n'importe quelle page
function addToCart(productId, quantity = 1) {
    showCartLoading();
    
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
        hideCartLoading();
        if (data.success) {
            updateCartDisplay(data);
            showCartNotification('Produit ajouté au panier !', 'success');
        } else {
            showCartNotification('Erreur: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideCartLoading();
        console.error('Error:', error);
        showCartNotification('Erreur lors de l\'ajout au panier', 'error');
    });
}

// Fonction pour afficher une notification d'ajout au panier
function showCartNotification(message, type = 'success') {
    // Créer une notification toast
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    const toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        const container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
        container.appendChild(toast);
    } else {
        toastContainer.appendChild(toast);
    }
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// Animation pour le compteur du panier
const style = document.createElement('style');
style.textContent = `
    .cart-counter.pulse {
        animation: pulse 0.5s ease-in-out;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    
    .btn-cart-add {
        transition: all 0.3s ease;
    }
    
    .btn-cart-add.added {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
    }
`;
document.head.appendChild(style);

// Gestion des promotions et codes de réduction
function applyPromoCode() {
    const promoCode = document.getElementById('promoCode').value;
    if (!promoCode) {
        showCartNotification('Veuillez entrer un code promotionnel', 'error');
        return;
    }
    
    showCartLoading();
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'apply_promo',
            promo_code: promoCode
        })
    })
    .then(response => response.json())
    .then(data => {
        hideCartLoading();
        if (data.success) {
            updateCartDisplay(data);
            showCartNotification('Code promotionnel appliqué !', 'success');
        } else {
            showCartNotification('Erreur: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideCartLoading();
        console.error('Error:', error);
        showCartNotification('Erreur lors de l\'application du code', 'error');
    });
}

// Export des fonctions globales
window.Cart = {
    addToCart: addToCart,
    updateQuantity: updateCartQuantity,
    removeFromCart: removeFromCart,
    clearCart: clearCart,
    applyPromoCode: applyPromoCode
};