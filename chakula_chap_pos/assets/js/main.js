// Cart functionality for POS Order Entry Interface

let cart = [];

document.addEventListener('DOMContentLoaded', () => {
    
    const productGrid = document.getElementById('productGrid');
    if (productGrid) {
        productGrid.addEventListener('click', (e) => {
            const card = e.target.closest('.product-card');
            if (!card || card.classList.contains('out-of-stock')) return;
            
            const id = card.dataset.id;
            const name = card.dataset.name;
            const price = parseFloat(card.dataset.price);

            addToCart(id, name, price);
        });
    }

    const confirmBtn = document.getElementById('confirmBtn');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', checkout);
    }
});

function addToCart(id, name, price) {
    const existingIndex = cart.findIndex(item => item.id === id);
    if (existingIndex > -1) {
        cart[existingIndex].qty += 1;
    } else {
        cart.push({ id, name, price, qty: 1 });
    }
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    renderCart();
}

function renderCart() {
    const tbody = document.getElementById('cartItems');
    if (!tbody) return;

    if (cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:#888;">Cart is empty</td></tr>';
        document.getElementById('subtotalAmount').innerText = 'Ksh 0.00';
        document.getElementById('totalAmount').innerText = 'Ksh 0.00';
        return;
    }

    let html = '';
    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.qty * item.price;
        total += itemTotal;
        html += `
            <tr>
                <td style="color:var(--light-text); font-weight:500;">${item.name}</td>
                <td style="color:var(--secondary-color); font-weight:700;">${item.qty}</td>
                <td>Ksh ${item.price.toFixed(2)}</td>
                <td><button class="remove-btn" onclick="removeFromCart('${item.id}')">Remove</button></td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    
    const formattedTotal = 'Ksh ' + total.toFixed(2);
    document.getElementById('subtotalAmount').innerText = formattedTotal;
    document.getElementById('totalAmount').innerText = formattedTotal;
}

function checkout() {
    if (cart.length === 0) {
        alert('Cart is empty. Please add items before checking out.');
        return;
    }

    const paymentMethod = document.getElementById('paymentMethod').value;
    const totalAmountStr = document.getElementById('totalAmount').innerText.replace('Ksh ', '');
    const totalAmount = parseFloat(totalAmountStr);

    const payload = {
        cart: cart,
        paymentMethod: paymentMethod,
        totalAmount: totalAmount
    };

    fetch('checkout.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Payment Confirmed! Order #: ' + data.order_id);
            // Redirect to receipt page
            window.location.href = `receipt.php?order_id=${data.order_id}`;
        } else {
            alert('Error during checkout: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Checkout error:', error);
        alert('Systems error during checkout process.');
    });
}
