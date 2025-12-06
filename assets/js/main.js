/**
 * Food Ordering System - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add to cart functionality
    initAddToCart();
    
    // Quantity controls
    initQuantityControls();
    
    // Search functionality
    initSearch();
    
    // Form validation
    initFormValidation();
});

/**
 * Add to Cart Functionality
 */
function initAddToCart() {
    const addToCartBtns = document.querySelectorAll('.btn-add-cart');
    
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const itemId = this.dataset.itemId;
            const itemName = this.dataset.itemName;
            const itemPrice = this.dataset.itemPrice;
            
            addToCart(itemId, 1);
            
            // Show toast notification
            showToast(`${itemName} added to cart!`, 'success');
            
            // Update cart count
            updateCartCount(1);
            
            // Button animation
            this.classList.add('btn-success');
            this.innerHTML = '<i class="bi bi-check"></i>';
            
            setTimeout(() => {
                this.classList.remove('btn-success');
                this.innerHTML = '<i class="bi bi-cart-plus"></i>';
            }, 1500);
        });
    });
}

/**
 * Add item to cart via AJAX
 */
function addToCart(itemId, quantity) {
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `item_id=${itemId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cartCount);
        }
    })
    .catch(error => console.error('Error:', error));
}

/**
 * Quantity Controls
 */
function initQuantityControls() {
    const decreaseBtns = document.querySelectorAll('.qty-decrease');
    const increaseBtns = document.querySelectorAll('.qty-increase');
    
    decreaseBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-input');
            const itemId = this.dataset.itemId;
            let value = parseInt(input.value);
            
            if (value > 1) {
                value--;
                input.value = value;
                updateCartItem(itemId, value);
            }
        });
    });
    
    increaseBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-input');
            const itemId = this.dataset.itemId;
            let value = parseInt(input.value);
            
            if (value < 10) {
                value++;
                input.value = value;
                updateCartItem(itemId, value);
            }
        });
    });
}

/**
 * Update cart item quantity
 */
function updateCartItem(itemId, quantity) {
    fetch('ajax/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `item_id=${itemId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update totals
            document.getElementById('subtotal').textContent = data.subtotal;
            document.getElementById('total').textContent = data.total;
            document.getElementById('item-total-' + itemId).textContent = data.itemTotal;
        }
    })
    .catch(error => console.error('Error:', error));
}

/**
 * Remove item from cart
 */
function removeFromCart(itemId) {
    if (confirm('Are you sure you want to remove this item?')) {
        fetch('ajax/remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `item_id=${itemId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove item element
                const itemElement = document.getElementById('cart-item-' + itemId);
                itemElement.style.opacity = '0';
                setTimeout(() => {
                    itemElement.remove();
                    // Update totals
                    document.getElementById('subtotal').textContent = data.subtotal;
                    document.getElementById('total').textContent = data.total;
                    updateCartBadge(data.cartCount);
                    
                    // Check if cart is empty
                    if (data.cartCount === 0) {
                        location.reload();
                    }
                }, 300);
                
                showToast('Item removed from cart', 'info');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

/**
 * Update cart badge
 */
function updateCartBadge(count) {
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.textContent = count;
        if (count > 0) {
            badge.style.display = 'inline-flex';
        } else {
            badge.style.display = 'none';
        }
    }
}

/**
 * Update cart count in navbar
 */
function updateCartCount(addCount) {
    const cartBadge = document.querySelector('.navbar .badge');
    if (cartBadge) {
        let currentCount = parseInt(cartBadge.textContent) || 0;
        cartBadge.textContent = currentCount + addCount;
    }
}

/**
 * Search Functionality
 */
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    
    if (searchInput) {
        let timeout = null;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();
            
            timeout = setTimeout(() => {
                if (query.length >= 2) {
                    searchItems(query);
                } else if (query.length === 0) {
                    // Reset to show all items
                    document.querySelectorAll('.food-card').forEach(card => {
                        card.parentElement.style.display = 'block';
                    });
                }
            }, 300);
        });
    }
}

/**
 * Search items
 */
function searchItems(query) {
    const cards = document.querySelectorAll('.food-card');
    
    cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const description = card.querySelector('.card-text').textContent.toLowerCase();
        
        if (title.includes(query.toLowerCase()) || description.includes(query.toLowerCase())) {
            card.parentElement.style.display = 'block';
        } else {
            card.parentElement.style.display = 'none';
        }
    });
}

/**
 * Form Validation
 */
function initFormValidation() {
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
}

/**
 * Show Toast Notification
 */
function showToast(message, type = 'success') {
    // Create toast container if not exists
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }
    
    const toastId = 'toast-' + Date.now();
    const iconClass = type === 'success' ? 'bi-check-circle' : 
                      type === 'error' ? 'bi-x-circle' : 'bi-info-circle';
    const bgClass = type === 'success' ? 'bg-success' : 
                    type === 'error' ? 'bg-danger' : 'bg-primary';
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${iconClass} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();
    
    // Remove toast element after hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

/**
 * Image Preview
 */
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Filter by Category
 */
function filterByCategory(categoryId) {
    const cards = document.querySelectorAll('.food-card');
    const categoryBtns = document.querySelectorAll('.category-btn');
    
    // Update active button
    categoryBtns.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.categoryId == categoryId || (categoryId === 'all' && btn.dataset.categoryId === 'all')) {
            btn.classList.add('active');
        }
    });
    
    // Filter cards
    cards.forEach(card => {
        if (categoryId === 'all' || card.dataset.categoryId == categoryId) {
            card.parentElement.style.display = 'block';
            card.style.animation = 'fadeInUp 0.5s ease-out';
        } else {
            card.parentElement.style.display = 'none';
        }
    });
}

/**
 * Confirm Delete
 */
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

/**
 * Format Price
 */
function formatPrice(price) {
    return parseFloat(price).toFixed(2) + ' ر.س';
}

/**
 * Debounce Function
 */
function debounce(func, wait) {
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
