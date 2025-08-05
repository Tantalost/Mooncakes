// Global variables for price calculation
const basePrice = 750;
const sizePrice = {
    '6 inch': 750,
    '8 inch': 950
};
const decorationPrice = {
    'Floral (as shown)': 0,
    'Minimalist': 0,
    'Toppings': 100,
    'Custom Design': 200
};
const deliveryFee = 150;

// Initialize the form
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('date').min = tomorrow.toISOString().split('T')[0];

    // Add click handlers for option items
    document.querySelectorAll('.option-item').forEach(item => {
        item.addEventListener('click', function() {
            // Remove selected class from siblings
            const parent = this.parentElement;
            parent.querySelectorAll('.option-item').forEach(sibling => {
                sibling.classList.remove('selected');
            });
            // Add selected class to clicked item
            this.classList.add('selected');
            updateTotal();
        });
    });

    // Add event listeners for form inputs that affect total
    ['quantity', 'delivery-method'].forEach(id => {
        const elements = document.getElementsByName(id);
        elements.forEach(element => {
            element.addEventListener('change', updateTotal);
        });
    });

    // Handle Add to Cart button
    document.querySelector('.cart-btn').addEventListener('click', addToCart);

    // Handle form submission
    document.getElementById('checkout-form').addEventListener('submit', handleCheckout);
});

function updateTotal() {
    let total = 0;
    
    // Get selected size price
    const selectedSize = document.querySelector('.option-group:first-child .option-item.selected .option-item-title').textContent;
    total += sizePrice[selectedSize] || basePrice;

    // Get selected decoration price
    const selectedDecoration = document.querySelector('.option-group:nth-child(2) .option-item.selected .option-item-title').textContent;
    total += decorationPrice[selectedDecoration] || 0;

    // Get quantity
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    total *= quantity;

    // Add delivery fee if delivery is selected
    if (document.querySelector('input[name="delivery-method"]:checked').value === 'delivery') {
        total += deliveryFee;
    }

    // Update total display
    document.querySelector('.total-price').textContent = `₱${total.toFixed(2)}`;
}

function addToCart() {
    const orderData = getOrderData();
    
    fetch('../php/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Item added to cart successfully!');
            // Update cart badge if it exists
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                const currentCount = parseInt(badge.textContent || '0');
                badge.textContent = currentCount + 1;
                badge.style.display = 'block';
            }
        } else {
            if (data.message.includes('Please log in')) {
                window.location.href = '../php/logIN.php';
            } else {
                alert(data.message);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding item to cart');
    });
}

function handleCheckout(e) {
    e.preventDefault();
    
    // Validate form
    if (!validateForm()) {
        return;
    }

    const orderData = getOrderData();

    fetch('../php/process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Order placed successfully!');
            window.location.href = `../html/profile.php?new_order=${data.order_id}`; // Add order ID as parameter
        } else {
            if (data.message.includes('Please log in')) {
                window.location.href = '../php/logIN.php';
            } else {
                alert(data.message);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error processing order');
    });
}

function validateForm() {
    const requiredFields = ['name', 'email', 'phone', 'date', 'time'];
    let isValid = true;

    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            alert(`Please fill in the ${field.replace('_', ' ')}`);
            input.focus();
            isValid = false;
        }
    });

    // Validate delivery address if delivery is selected
    if (document.querySelector('input[name="delivery-method"]:checked').value === 'delivery') {
        const address = document.getElementById('address').value.trim();
        if (!address) {
            alert('Please provide a delivery address');
            document.getElementById('address').focus();
            isValid = false;
        }
    }

    return isValid;
}

function getOrderData() {
    const selectedSize = document.querySelector('.option-group:first-child .option-item.selected .option-item-title').textContent;
    const selectedDecoration = document.querySelector('.option-group:nth-child(2) .option-item.selected .option-item-title').textContent;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    const deliveryMethod = document.querySelector('input[name="delivery-method"]:checked').value;
    const total = parseFloat(document.querySelector('.total-price').textContent.replace('₱', ''));

    return {
        product_id: 1, // This should match the actual product ID from your database
        flavor_id: 1, // This should be added to your form if you want to allow flavor selection
        size: selectedSize,
        decoration: selectedDecoration,
        message: document.getElementById('message').value,
        quantity: quantity,
        special_instructions: document.getElementById('instructions').value,
        delivery_method: deliveryMethod,
        delivery_date: document.getElementById('date').value,
        delivery_time: document.getElementById('time').value,
        payment_method: document.querySelector('input[name="payment-method"]:checked').value,
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        total_amount: total,
        subtotal_price: total - (deliveryMethod === 'delivery' ? deliveryFee : 0)
    };
}

function goBack() {
    window.history.back();
} 