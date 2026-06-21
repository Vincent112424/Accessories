<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CompuTech</title>
    <link rel="stylesheet" href="{{ asset('landing.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="landing-container">
        <div class="navbar">
            <div class="logo">
                <span>CompuTech</span>
                <img src="{{ asset('logo1.png') }}" alt="CompuTech Logo">
            </div>
            <div class="nav-links">
                <a href="{{ route('login') }}">SHOP</a>
                <a href="{{ route('login') }}">ACCESSORIES</a>
                <a href="{{ route('login') }}">CART</a>
            </div>
            <div class="auth-actions">
                <a href="#" onclick="showLoginModal(); return false;" class="link">Login</a>
                <a href="#" onclick="showSignupModal(); return false;" class="btn btn-primary">Sign Up</a>
            </div>
        </div>

        <main>
            <section class="hero">
                <div class="hero-content">
                    <h1>CompuTech</h1>
                    <p>Your trusted destination for premium computer parts and accessories. We provide high-quality components for users who demand top performance, reliability, and efficiency from their systems. From essential hardware and peripherals to powerful upgrades, we have everything you need to build, upgrade, or maintain your computer with confidence. Shop knowing you’re getting genuine products at competitive prices, designed to keep your system running smoothly and performing at its best.</p>
                    <div class="cta-buttons">
                        <a href="{{ route('login') }}" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="{{ asset('backgrounds.jpg') }}" alt="Motorcycle Parts">
                </div>
            </section>

            <section id="featured" class="featured-products">
                <h2>Featured Products</h2>
                <div class="product-grid">
                    <div class="product-card">
                        <img src="{{ asset('headset.jpg') }}" alt="Gaming Headset">
                        <h3>Gaming Headset</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('mouse.webp') }}" alt="Gaming Mouse">
                        <h3>Gaming Mouse</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('cpu.jpg') }}" alt="CPU">
                        <h3>System Unit</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('kb.webp') }}" alt="K552 Keyboard">
                        <h3>K552 Keyboard</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('laptop.jpg') }}" alt="Gaming Laptop">
                        <h3>Gaming Laptop</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('moni.jpg') }}" alt="Monitor">
                        <h3>Monitor</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('ssd.jpg') }}" alt="256 SSD">
                        <h3>256 SSD</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="{{ asset('cam.png') }}" alt="PC Camera">
                        <h3>PC Camera</h3>
                        <div class="product-buttons">
                            <button class="btn-cart" onclick="showLoginPopup()">Add to Cart</button>
                            <button class="btn-buy" onclick="showLoginPopup()">Buy Now</button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CompuTech</h3>
                    <p>Your premier destination for premium computer parts and accessories.</p>
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Home</a></li>
                        <li><a href="{{ route('login') }}">Shop</a></li>
                        <li><a href="{{ route('login') }}">Accessories</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-phone"></i> <span>+63 558-071389</span></li>
                        <li><i class="fas fa-envelope"></i> <span>info@CompuTech.com</span></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Location</h4>
                    <ul class="location-info">
                        <li><i class="fas fa-map-marker-alt"></i> <span>Zone 2 Cugman, Cagayan de Oro City</span></li>
                        <li><i class="fas fa-globe"></i> <span>www.CompuTech.com</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
            </div>
        </footer>
    </div>

    <!-- Login Popup -->
    <div id="loginPopup" class="login-popup">
        <div class="login-popup-content">
            <span class="close-popup" onclick="closeLoginPopup()">&times;</span>
            <h2>Login Required</h2>
            <p>Please login to continue shopping</p>
            <div class="popup-buttons">
                <a href="#" onclick="closeLoginPopup(); showLoginModal(); return false;" class="popup-btn login-btn">Login</a>
                <a href="#" onclick="closeLoginPopup(); showSignupModal(); return false;" class="popup-btn signup-btn">Sign Up</a>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="auth-modal">
        <div class="auth-modal-content">
            <span class="close-popup" onclick="closeLoginModal()">&times;</span>
            <h2>Login</h2>
            
            @if(session('error'))
                <div class="error-msg">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="post">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="auth-submit-btn">Login</button>
            </form>

            <a href="#" onclick="closeLoginModal(); showSignupModal(); return false;">Create an account</a>
        </div>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="auth-modal">
        <div class="auth-modal-content">
            <span class="close-popup" onclick="closeSignupModal()">&times;</span>
            <h2>Create an Account</h2>
            
            @if(session('error'))
                <p class="message error">{{ session('error') }}</p>
            @endif
            
            @if(session('success'))
                <p class="message success">{{ session('success') }}</p>
            @endif

            @if($errors->any())
                <div class="message error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="post">
                @csrf
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="text" name="address" placeholder="Address" required>
                <input type="tel" name="number" placeholder="Number" required>
                <input type="password" name="password" placeholder="Password" required minlength="6">
                <input type="password" name="password_confirmation" placeholder="Verify Password" required minlength="6">
                <button type="submit" class="auth-submit-btn">Sign Up</button>
            </form>

            <a href="#" onclick="closeSignupModal(); showLoginModal(); return false;">Back to Login</a>
        </div>
    </div>

    <script>
        // Login Popup Functions
        function showLoginPopup() {
            document.getElementById('loginPopup').style.display = 'flex';
        }
        
        function closeLoginPopup() {
            document.getElementById('loginPopup').style.display = 'none';
        }
        
        // Login Modal Functions
        function showLoginModal() {
            document.getElementById('loginModal').style.display = 'flex';
            document.getElementById('loginPopup').style.display = 'none';
        }
        
        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
        }
        
        // Signup Modal Functions
        function showSignupModal() {
            document.getElementById('signupModal').style.display = 'flex';
            document.getElementById('loginPopup').style.display = 'none';
        }
        
        function closeSignupModal() {
            document.getElementById('signupModal').style.display = 'none';
        }
        
        // Close modals when clicking outside of them
        window.onclick = function(event) {
            const loginPopup = document.getElementById('loginPopup');
            const loginModal = document.getElementById('loginModal');
            const signupModal = document.getElementById('signupModal');
            
            if (event.target == loginPopup) {
                closeLoginPopup();
            }
            if (event.target == loginModal) {
                closeLoginModal();
            }
            if (event.target == signupModal) {
                closeSignupModal();
            }
        }
    </script>
</body>
</html>
