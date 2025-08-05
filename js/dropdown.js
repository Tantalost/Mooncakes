document.addEventListener('DOMContentLoaded', function() {
    // Get all dropdown elements
    const dropdowns = document.querySelectorAll('.dropdown');

    // Add click event listeners to each dropdown
    dropdowns.forEach(dropdown => {
        const menuItem = dropdown.querySelector('.menu-item');
        const dropdownMenu = dropdown.querySelector('.dropdown-menu');

        // Toggle dropdown on click
        menuItem.addEventListener('click', function(e) {
            e.preventDefault();
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                dropdownMenu.style.display = 'none';
            }
        });
    });
});

// Function to add items to cart
function addToCart(productId) {
    // Get existing cart items from session storage or initialize empty array
    let cartItems = JSON.parse(sessionStorage.getItem('cartItems')) || [];
    
    // Add new item
    cartItems.push({
        productId: productId,
        quantity: 1
    });
    
    // Save back to session storage
    sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
    
    // Update cart badge
    updateCartBadge();
    
    // Show success message
    alert('Item added to cart!');
}

// Function to update cart badge
function updateCartBadge() {
    const cartItems = JSON.parse(sessionStorage.getItem('cartItems')) || [];
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.textContent = cartItems.length;
        badge.style.display = cartItems.length > 0 ? 'block' : 'none';
    }
}

// Initialize cart badge on page load
document.addEventListener('DOMContentLoaded', updateCartBadge); 