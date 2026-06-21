<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop page</title>
    <link rel="stylesheet" href="<?= base_url('shop.css') ?>">
    <link rel="stylesheet" href="<?= base_url('header.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .menu_image {
            position: relative;
            cursor: pointer;
        }
        .menu_image img {
            cursor: pointer;
        }
        .out-of-stock-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .out-of-stock-image {
            filter: blur(2px);
        }
        .menu_btn.disabled {
            background-color: #cccccc;
            cursor: not-allowed;
            opacity: 0.7;
        }
        
        /* Product Modal Styles */
        .product-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .product-modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            max-width: 700px;
            width: 90%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s;
            position: relative;
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .product-modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            color: #aaa;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .product-modal-close:hover {
            color: #000;
        }
        
        .product-modal-body {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }
        
        .product-modal-image {
            flex: 1;
            min-width: 250px;
        }
        
        .product-modal-image img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .product-modal-info {
            flex: 1;
            min-width: 250px;
        }
        
        .product-modal-info h2 {
            color: rgb(113, 36, 36);
            margin-top: 0;
            font-size: 28px;
            margin-bottom: 15px;
        }
        
        .product-modal-info .product-price {
            font-size: 24px;
            color: rgb(113, 36, 36);
            font-weight: bold;
            margin: 15px 0;
        }
        
        .product-modal-info .product-stock {
            margin: 15px 0;
            font-size: 16px;
        }
        
        .product-modal-info .product-stock .stock-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 5px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .product-modal-info .product-stock .stock-high {
            background-color: #5cb85c;
            color: white;
        }
        
        .product-modal-info .product-stock .stock-medium {
            background-color: #f0ad4e;
            color: white;
        }
        
        .product-modal-info .product-stock .stock-low {
            background-color: #d9534f;
            color: white;
        }
        
        .product-modal-info .product-description {
            margin: 20px 0;
            line-height: 1.6;
            color: #555;
        }
        
        .product-modal-info .product-category {
            margin: 15px 0;
            color: #777;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .product-modal-content {
                margin: 10% auto;
                padding: 20px;
            }
            
            .product-modal-body {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<?= view('customer/header') ?>

<div class="shop-header">
    <p>Shop Now!</p>
    <div class="search-bar">
        <input type="text" placeholder="Search...">
        <button>Search</button>
    </div>
</div>

<!-- SHOP PRODUCTS -->
<div class="menu" id="Menu">
    <div class="menu_box">

        <!-- (All your product cards remain here exactly the same) -->

        <?php 
        $productModel = new \App\Models\ProductModel();
        $products1 = $productModel->findAll();

        if (!empty($products1)): 
            foreach ($products1 as $product):
        ?>
        <div class="menu_card">
            <div class="menu_image product-image-clickable" 
                 data-product-id="<?= esc($product['id']) ?>"
                 data-product-name="<?= esc($product['name']) ?>"
                 data-product-description="<?= esc($product['description'] ?? '') ?>"
                 data-product-price="<?= esc($product['price']) ?>"
                 data-product-stock="<?= esc($product['stock']) ?>"
                 data-product-category="<?= esc($product['category'] ?? 'N/A') ?>"
                 data-product-image="<?= esc(!empty($product['image']) && file_exists(ROOTPATH . 'public/uploads/' . $product['image']) ? base_url('uploads/' . $product['image']) : base_url('placeholder.jpg')) ?>">
                <?php if (!empty($product['image']) && file_exists(ROOTPATH . 'public/uploads/' . $product['image'])): ?>
                    <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= $product['name'] ?>" class="<?= ($product['stock'] <= 0) ? 'out-of-stock-image' : '' ?>">
                    <?php if ($product['stock'] <= 0): ?>
                        <div class="out-of-stock-overlay">Out of Stock</div>
                    <?php endif; ?>
                <?php else: ?>
                    <img src="<?= base_url('placeholder.jpg') ?>" alt="No Image">
                <?php endif; ?>
            </div>
            <div class="small_card">
            </div>
            <div class="menu_info">
                <h2><?= $product['name'] ?></h2>
                <p><?= $product['description'] ?></p>
                <h3>₱<?= number_format($product['price'], 2) ?></h3>
                <div class="menu_icon">
                </div>
                <?php if ($product['stock'] > 0): ?>
                <a href="<?= base_url('cart') ?>" class="menu_btn add_to_carts" data-id="<?= $product['id'] ?>">test</a>
                <a href="#" class="menu_btn buy_now" data-id="<?= $product['id'] ?>">Buy Now</a>
                <?php else: ?>
                <button class="menu_btn disabled" disabled>Add to Carts</button>
                <button class="menu_btn disabled" disabled>Buy Now</button>
                <?php endif; ?>
            </div>
        </div>
        <?php 
            endforeach;
        else:
        ?>
        <div class="no-products">
            <p>No products available at the moment. Please check back later.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="product-modal">
    <div class="product-modal-content">
        <span class="product-modal-close" onclick="closeProductModal()">&times;</span>
        <div class="product-modal-body">
            <div class="product-modal-image">
                <img id="modalProductImage" src="" alt="Product Image">
            </div>
            <div class="product-modal-info">
                <h2 id="modalProductName"></h2>
                <div class="product-category">
                    <strong>Category:</strong> <span id="modalProductCategory"></span>
                </div>
                <div class="product-price" id="modalProductPrice"></div>
                <div class="product-stock">
                    <strong>Stock:</strong>
                    <span class="stock-badge" id="modalProductStock"></span>
                </div>
                <div class="product-description">
                    <strong>Description:</strong>
                    <p id="modalProductDescription"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer_main">
        <div class="footer_tag">
            <h2>Location</h2>
            <p>Cagayan de Oro City</p>
            <p>Bohol City</p>
            <p>Iligan City</p>
            <p>Davao City</p>
        </div>
        <div class="footer_tag">
            <h2>Contact</h2>
            <p>09558071389</p>
            <p>09263127890</p>
            <p>CompuTech@gmail.com</p>
        </div>
        <div class="footer_tag">
            <h2>Service</h2>
            <p>Fast Delivery</p>
            <p>Easy Payments</p>
        </div>
    </div>
</footer>

<!-- SCRIPTS -->
<script>
// Product Modal Functions
function showProductModal(product) {
    const modal = document.getElementById('productModal');
    const stock = product.stock || 0;
    const stockClass = stock > 10 ? 'stock-high' : (stock > 5 ? 'stock-medium' : 'stock-low');
    
    document.getElementById('modalProductImage').src = product.image;
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductCategory').textContent = product.category;
    document.getElementById('modalProductPrice').textContent = '₱' + parseFloat(product.price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('modalProductDescription').textContent = product.description || 'No description available.';
    
    const stockElement = document.getElementById('modalProductStock');
    stockElement.textContent = stock > 0 ? stock + ' available' : 'Out of Stock';
    stockElement.className = 'stock-badge ' + (stock > 0 ? stockClass : 'stock-low');
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    const modal = document.getElementById('productModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        closeProductModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeProductModal();
    }
});

// Add click event listeners to product images
document.addEventListener("DOMContentLoaded", function () {
    const productImages = document.querySelectorAll('.product-image-clickable');
    
    productImages.forEach(function(imageContainer) {
        imageContainer.addEventListener('click', function() {
            const product = {
                id: this.getAttribute('data-product-id'),
                name: this.getAttribute('data-product-name'),
                description: this.getAttribute('data-product-description'),
                price: this.getAttribute('data-product-price'),
                stock: parseInt(this.getAttribute('data-product-stock')) || 0,
                category: this.getAttribute('data-product-category'),
                image: this.getAttribute('data-product-image')
            };
            showProductModal(product);
        });
    });
    
    const addToCartsButtons = document.querySelectorAll(".add_to_carts");

    addToCartsButtons.forEach((button) => {
        button.addEventListener("click", function (event) {
            event.preventDefault();
            const productCard = this.closest(".menu_card");
            const name = productCard.querySelector("h2").innerText;
            const price = productCard.querySelector("h3").innerText;
            const image = productCard.querySelector("img").src;
            const productId = this.getAttribute("data-id");

            let carts = JSON.parse(localStorage.getItem("carts")) || [];
            carts.push({ id: productId, name, price, image });
            localStorage.setItem("carts", JSON.stringify(carts));

            alert(`${name} has been added to your cart!`);
            window.location.href = "<?= base_url('cart') ?>";
        });
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const buyNowButtons = document.querySelectorAll(".buy_now");

    buyNowButtons.forEach((button) => {
        button.addEventListener("click", function (event) {
            event.preventDefault();
            const productCard = this.closest(".menu_card");
            const name = productCard.querySelector("h2").innerText;
            const price = productCard.querySelector("h3").innerText;
            const productId = this.getAttribute("data-id");

            if (!productId) {
                alert("This item cannot be purchased directly.");
                return;
            }

            // Decrement stock via backend first
            fetch("<?= base_url('shop/buy-now') ?>" + "/" + encodeURIComponent(productId), {
                method: "POST"
            })
            .then(async (res) => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    const msg = (data && data.message) ? data.message : "Unable to process purchase.";
                    alert(msg);
                    return Promise.reject(new Error(msg));
                }
                return data;
            })
            .then(() => {
                const orderUrl = "<?= base_url('order') ?>" +
                                 "?item=" + encodeURIComponent(name) +
                                 "&price=" + encodeURIComponent(price.replace("₱", "").replace(",", "")) +
                                 "&product_id=" + encodeURIComponent(productId);
                window.location.href = orderUrl;
            })
            .catch(() => {
                // Already alerted error; no action needed
            });
        });
    });
});
</script>

</body>
</html>
