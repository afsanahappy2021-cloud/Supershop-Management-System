// Frontend Validation and Ajax Functions

// Form Validation
function validateLoginForm() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    
    let errors = [];
    
    if (!username) {
        errors.push('Username is required');
    }
    
    if (!password) {
        errors.push('Password is required');
    }
    
    if (errors.length > 0) {
        showError(errors.join(', '));
        return false;
    }
    
    return true;
}

function validateRegisterForm() {
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const fullName = document.getElementById('full_name').value.trim();
    
    let errors = [];
    
    if (!username || username.length < 3) {
        errors.push('Username must be at least 3 characters');
    }
    
    if (!email || !isValidEmail(email)) {
        errors.push('Valid email is required');
    }
    
    if (!password || password.length < 6) {
        errors.push('Password must be at least 6 characters');
    }
    
    if (password !== confirmPassword) {
        errors.push('Passwords do not match');
    }
    
    if (!fullName) {
        errors.push('Full name is required');
    }
    
    if (errors.length > 0) {
        showError(errors.join(', '));
        return false;
    }
    
    return true;
}

function validateProductForm() {
    const name = document.getElementById('name').value.trim();
    const price = document.getElementById('price').value;
    const stock = document.getElementById('stock').value;
    const category = document.getElementById('category').value.trim();
    
    let errors = [];
    
    if (!name) {
        errors.push('Product name is required');
    }
    
    if (!price || isNaN(price) || parseFloat(price) <= 0) {
        errors.push('Valid price is required');
    }
    
    if (!stock || isNaN(stock) || parseInt(stock) < 0) {
        errors.push('Valid stock quantity is required');
    }
    
    if (!category) {
        errors.push('Category is required');
    }
    
    if (errors.length > 0) {
        showError(errors.join(', '));
        return false;
    }
    
    return true;
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Alert Functions
function showError(message) {
    showAlert(message, 'error');
}

function showSuccess(message) {
    showAlert(message, 'success');
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Helper function to get correct API path
function getApiPath(endpoint) {
    const currentPath = window.location.pathname;
    // Check if we're in a subdirectory (customer or manager)
    if (currentPath.includes('/customer/') || currentPath.includes('/manager/')) {
        return '../api/' + endpoint;
    }
    return 'api/' + endpoint;
}

// Ajax Functions
function loadProducts(category = '') {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', getApiPath('get_products.php') + '?category=' + encodeURIComponent(category), true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    displayProducts(response.products);
                } else {
                    showError(response.message || 'Failed to load products');
                }
            } catch (e) {
                showError('Error parsing response');
            }
        } else {
            showError('Failed to load products');
        }
    };
    
    xhr.send();
}

function displayProducts(products) {
    const container = document.getElementById('products-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (products.length === 0) {
        container.innerHTML = '<p>No products found</p>';
        return;
    }
    
    products.forEach(product => {
        const card = document.createElement('div');
        card.className = 'product-card';
        card.innerHTML = `
            <div class="product-image">${product.image_path ? `<img src="${product.image_path}" alt="${product.name}" style="width:100%;height:100%;object-fit:cover;">` : 'No Image'}</div>
            <div class="product-info">
                <h3>${escapeHtml(product.name)}</h3>
                <p class="price">$${parseFloat(product.price).toFixed(2)}</p>
                <p class="stock">Stock: ${product.stock}</p>
                <p>${escapeHtml(product.description || '').substring(0, 100)}...</p>
                <button class="btn btn-primary" onclick="addToCart(${product.id})">Add to Cart</button>
            </div>
        `;
        container.appendChild(card);
    });
}

function addToCart(productId) {
    const xhr = new XMLHttpRequest();
    const apiPath = getApiPath('cart.php');
    
    xhr.open('POST', apiPath, true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onload = function() {
        // Handle both 200 and 400 status codes (400 might contain error message)
        if (xhr.status === 200 || xhr.status === 400) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showSuccess(response.message || 'Product added to cart');
                    updateCartCount();
                } else {
                    showError(response.message || 'Failed to add to cart');
                }
            } catch (e) {
                console.error('Error parsing response:', e);
                console.error('Response text:', xhr.responseText);
                showError('Error parsing response: ' + e.message);
            }
        } else {
            console.error('HTTP Error:', xhr.status);
            console.error('Response:', xhr.responseText);
            showError('Failed to add to cart (Status: ' + xhr.status + ')');
        }
    };
    
    xhr.onerror = function() {
        console.error('Network error when calling:', apiPath);
        showError('Network error. Please check your connection.');
    };
    
    const requestData = JSON.stringify({ action: 'add', product_id: productId, quantity: 1 });
    console.log('Sending request to:', apiPath);
    console.log('Request data:', requestData);
    xhr.send(requestData);
}

function updateCartCount() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', getApiPath('cart.php') + '?action=get_count', true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount) {
                        cartCount.textContent = response.count;
                    }
                }
            } catch (e) {
                // Silent fail
            }
        }
    };
    
    xhr.send();
}

function updateCartQuantity(productId, quantity) {
    if (quantity <= 0) {
        removeFromCart(productId);
        return;
    }
    
    const xhr = new XMLHttpRequest();
    xhr.open('POST', getApiPath('cart.php'), true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    location.reload();
                } else {
                    showError(response.message || 'Failed to update cart');
                }
            } catch (e) {
                showError('Error parsing response');
            }
        } else {
            showError('Failed to update cart');
        }
    };
    
    xhr.send(JSON.stringify({ action: 'update', product_id: productId, quantity: quantity }));
}

function removeFromCart(productId) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', getApiPath('cart.php'), true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showSuccess('Product removed from cart');
                    location.reload();
                } else {
                    showError(response.message || 'Failed to remove from cart');
                }
            } catch (e) {
                showError('Error parsing response');
            }
        } else {
            showError('Failed to remove from cart');
        }
    };
    
    xhr.send(JSON.stringify({ action: 'remove', product_id: productId }));
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Simple validation for profile password change
function validatePassword() {
    const current = document.querySelector('input[name="current_password"]');
    const newPass = document.querySelector('input[name="new_password"]');
    const confirm = document.querySelector('input[name="confirm_password"]');
    
    if (!current || !newPass || !confirm) return true; // Not on profile page
    
    if (!current.value || !newPass.value || !confirm.value) {
        alert('All fields are required');
        return false;
    }
    
    if (newPass.value.length < 6) {
        alert('Password must be 6+ characters');
        return false;
    }
    
    if (newPass.value !== confirm.value) {
        alert('Passwords do not match');
        return false;
    }
    
    return true;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

