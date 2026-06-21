<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="{{ asset('cart.css') }}">
    <link rel="stylesheet" href="{{ asset('header.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
@include('customer.header')
    <h1>🛒 Your Cart</h1>
    <!-- Select All Section -->
    <div class="carts-container">
        <div class="select-all-section">
            <div class="checkbox-container">
                <input type="checkbox" id="select-all">
                <label for="select-all">Select All</label>
            </div>
        </div>
        <div id="cart-items-container"></div>
    </div>
    
    <div class="carts-summary">
        <div class="summary-info">
            <span class="selected-items">Selected: <span id="selected-count">0</span> item(s)</span>
            <span class="total-price">Total: <span id="total-amount">₱0.00</span></span>
        </div>
        <button class="checkout-btn" id="checkout-selected" disabled>Checkout</button>
    </div>
    

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const cartStorageKey = @json('carts_' . strtolower((string) (session('email') ?? (auth()->check() ? auth()->user()->email : 'guest'))));
        let carts = JSON.parse(localStorage.getItem(cartStorageKey)) || [];
        const cartsItemsContainer = document.getElementById("cart-items-container");
        const selectAllCheckbox = document.getElementById('select-all');
        const checkoutBtn = document.getElementById('checkout-selected');

        function updateTotal() {
            const checkedBoxes = document.querySelectorAll('.item-check:checked');
            let total = 0;
            
            checkedBoxes.forEach(checkbox => {
                const index = parseInt(checkbox.dataset.index);
                const item = carts[index];
                const price = parseFloat(item.price.replace(/[₱,]/g, ""));
                total += price * item.quantity;
            });

            document.getElementById('selected-count').textContent = checkedBoxes.length;
            document.getElementById('total-amount').textContent = `₱${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
            
            checkoutBtn.disabled = checkedBoxes.length === 0;
            localStorage.setItem(cartStorageKey, JSON.stringify(carts));
        }

        function updateItemAppearance(checkbox) {
            const cartsItem = checkbox.closest('.carts-item');
            if (checkbox.checked) {
                cartsItem.classList.remove('unchecked');
            } else {
                cartsItem.classList.add('unchecked');
            }
        }

        function updateSelectAllState() {
            const itemCheckboxes = document.querySelectorAll('.item-check');
            const checkedItems = document.querySelectorAll('.item-check:checked').length;
            const totalItems = itemCheckboxes.length;
            
            selectAllCheckbox.checked = checkedItems === totalItems;
            selectAllCheckbox.indeterminate = checkedItems > 0 && checkedItems < totalItems;
        }

        // Select All functionality
        selectAllCheckbox.addEventListener('change', function() {
            const itemCheckboxes = document.querySelectorAll('.item-check');
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                updateItemAppearance(checkbox);
            });
            updateTotal();
        });

        function renderCarts() {
            if (carts.length === 0) {
                cartsItemsContainer.innerHTML = "<p>Your cart is empty.</p>";
                document.querySelector('.select-all-section').style.display = 'none';
                updateTotal();
                return;
            }

            document.querySelector('.select-all-section').style.display = 'flex';
            cartsItemsContainer.innerHTML = "";
            
            carts.forEach((item, index) => {
                if (!item.quantity) item.quantity = 1;

                const itemTotal = parseFloat(item.price.replace(/[₱,]/g, "")) * item.quantity;

                const div = document.createElement("div");
                div.classList.add("carts-item");
                div.innerHTML = `
                    <div class="item-checkbox">
                        <input type="checkbox" class="item-check" data-index="${index}">
                    </div>
                    <img src="${item.image}" alt="${item.name}">
                    <div class="carts-details">
                        <h3>${item.name}</h3>
                        <p>Price: ${item.price}</p>
                        <p><strong>Total for this item:</strong> ₱${itemTotal.toLocaleString(undefined, { minimumFractionDigits: 2 })}</p>
                        <div class="quantity-control">
                            <button class="minus">-</button>
                            <span>${item.quantity}</span>
                            <button class="plus">+</button>
                        </div>
                    </div>
                    <button class="delete-btn" title="Remove">×</button>
                `;

                // Individual checkbox functionality
                const checkbox = div.querySelector('.item-check');
                checkbox.addEventListener('change', function() {
                    updateItemAppearance(this);
                    updateSelectAllState();
                    updateTotal();
                });

                // Quantity buttons
                div.querySelector(".minus").addEventListener("click", () => {
                    if (item.quantity > 1) {
                        item.quantity--;
                        renderCarts();
                    }
                });

                div.querySelector(".plus").addEventListener("click", () => {
                    item.quantity++;
                    renderCarts();
                });

                // Delete button
                div.querySelector(".delete-btn").addEventListener("click", () => {
                    carts.splice(index, 1);
                    localStorage.setItem(cartStorageKey, JSON.stringify(carts));
                    renderCarts();
                });

                cartsItemsContainer.appendChild(div);
            });

            updateSelectAllState();
            updateTotal();
        }

        // ✅ Checkout selected items functionality
        checkoutBtn.addEventListener('click', function() {
            const selectedItems = [];
            document.querySelectorAll('.item-check:checked').forEach(checkbox => {
                const index = parseInt(checkbox.dataset.index);
                const item = carts[index];
                selectedItems.push({
                    name: item.name,
                    price: item.price,
                    quantity: item.quantity
                });
            });

            if (selectedItems.length === 1) {
                // ✅ If 1 item → go to order.php
                const item = selectedItems[0];
                const checkoutUrl = `{{ route('order') }}?item=${encodeURIComponent(item.name)}&price=${encodeURIComponent(item.price)}&quantity=${item.quantity}`;
                window.location.href = checkoutUrl;
            } else if (selectedItems.length > 1) {
                // ✅ If multiple items → send JSON
                const checkoutUrl = `{{ route('order') }}?items=${encodeURIComponent(JSON.stringify(selectedItems))}`;
                window.location.href = checkoutUrl;
            } else {
                alert("Please select at least one item to checkout.");
            }
        });

        renderCarts();
    });
    </script>
</body>
</html>
