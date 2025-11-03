// Fonctions JavaScript pour l'e-commerce
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des messages flash
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Validation des formulaires
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Gestion de la quantité dans le panier
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = this.value;
            
            if (quantity > 0) {
                updateCartQuantity(productId, quantity);
            }
        });
    });
});

// Fonction pour mettre à jour la quantité dans le panier
function updateCartQuantity(productId, quantity) {
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'update',
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erreur lors de la mise à jour du panier');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Fonction pour ajouter au panier
function addToCart(productId, quantity = 1) {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.innerHTML = '<span class="loading"></span>';
    button.disabled = true;
    
    fetch('/ecommerce/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'add',
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le compteur du panier
            updateCartCounter();
            button.innerHTML = '✓ Ajouté';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
                button.disabled = false;
            }, 2000);
        } else {
            button.innerHTML = 'Erreur';
            button.classList.remove('btn-primary');
            button.classList.add('btn-danger');
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('btn-danger');
                button.classList.add('btn-primary');
                button.disabled = false;
            }, 2000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        button.innerHTML = 'Erreur';
        button.disabled = false;
    });
}

// Mettre à jour le compteur du panier
function updateCartCounter() {
    // Implémentation pour mettre à jour l'affichage du nombre d'articles dans le panier
    console.log('Cart counter updated');
}