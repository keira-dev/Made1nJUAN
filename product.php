<?php
session_start();

$isLoggedIn = isset($_SESSION['status']); // true if logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Made in Juan | Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            border: 1px solid #000;
        }
        .flip-card {
            perspective: 1000px;
            height: 400px;
        }
        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }
        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }
        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 0.5rem;
            overflow: hidden;
        }
        .flip-card-back {
            transform: rotateY(180deg);
        }
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .sidebar {
            background-color: #FFF8F0; /* Cream */
            border-right: 1px solid #C19A6B; /* Light maroon border */
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50: '#FFF8F0',
                            100: '#FEEBD9',
                            200: '#F5D5B8',
                            300: '#EABF97',
                            400: '#D9A476',
                            500: '#C19A6B',
                            600: '#A87E5A',
                            700: '#8C6548',
                            800: '#704D36',
                            900: '#543624',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-amber-50">
    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar w-64 h-screen fixed shadow-lg">
            <div class="p-6">
                <div class="flex items-center space-x-2 mb-8">
                    <i class="fas fa-store text-2xl text-maroon-800"></i>
                    <h1 class="text-2xl font-bold text-maroon-800">Made in Juan</h1>
                </div>
                <nav class="space-y-4">
                    <a href="index.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
                        <i class="fas fa-home"></i><span>Home</span>
                    </a>
                    <a href="product.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
                        <i class="fas fa-box-open"></i><span>Products</span>
                    </a>
                    <a href="about.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
                        <i class="fas fa-info-circle"></i><span>About</span>
                    </a>

                    <?php if ($isLoggedIn): ?>
        <a href="logout.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log Out</span>
        </a>
    <?php else: ?>
        <a href="login.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
            <i class="fas fa-sign-in-alt"></i>
            <span>Log In</span>
        </a>
    <?php endif; ?>

    <?php if ($isLoggedIn): ?>
            <a href="tracking.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
                <i class="fas fa-shipping-fast"></i>
                    <span>Shipped</span>
            </a>
    <?php else: ?>
            <a href="login.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium" onclick="alert('Please log in to access shipping information.')">
                <i class="fas fa-shipping-fast"></i>
                    <span>Shipped</span>
            </a>
    <?php endif; ?>

                </nav>
                <?php if ($isLoggedIn): ?>
               <a href="accounts.html" class="mt-8 pt-6 border-t border-maroon-200">
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium cursor-pointer">
                        <i class="fas fa-user"></i>
                        <span>My Account</span>                   
                    </div>
                </a>
                <?php else: ?>
                    <a href="login.html" class="mt-8 pt-6 border-t border-maroon-200" onclick="alert('Please log in to access your account.')">
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium cursor-pointer">
                        <i class="fas fa-user"></i>
                        <span>My Account</span>                   
                    </div>
                </a>
                <?php endif; ?>

                <?php if ($isLoggedIn): ?>
                    <div class="flex items-center"></div>
                        <a href="cart.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium">
                          <i class="fas fa-shopping-cart"></i>
                          <span class="cart-count">Cart (0)</span>
                <?php else: ?>
                    <a href="login.html" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-maroon-100 text-maroon-800 font-medium" onclick="alert('Please log in to access the cart.')">
                          <i class="fas fa-shopping-cart"></i>
                          <span class="cart-count">Cart (0)</span>
                <?php endif; ?>
                        </a>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main content wrapper -->
        <div class="ml-64 flex-1">
            <!-- Navbar -->
            <div class="bg-amber-50 text-maroon-800 shadow-sm py-4 px-6 flex justify-between items-center">
                <div class="relative w-full max-w-xl">
                    <input type="text" placeholder="Search products..." class="w-full pl-10 pr-4 py-2 rounded-full border border-maroon-200 focus:outline-none focus:ring-2 focus:ring-maroon-300">
                    <i class="fas fa-search absolute left-3 top-3 text-maroon-600"></i>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <i class="fas fa-bell text-xl text-maroon-800 cursor-pointer hover:text-maroon-600"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">3</span>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-maroon-300 flex items-center justify-center cursor-pointer">
                        <i class="fas fa-user text-maroon-800"></i>
                    </div>
                </div>
            </div>

            <!-- Product Content Area -->
            <div class="p-8">
                <h2 class="text-3xl font-bold text-maroon-800 mb-4">Featured Products</h2>
                <p class="text-maroon-700">Explore our curated selection of top-quality products below.</p>
                <!-- Your product cards or sections go here -->
                  <!-- Products Section -->
            <section class="container mx-auto px-6 py-16">
                <h2 class="text-3xl font-bold text-center mb-12 text-maroon-800">Featured Products</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Product 1 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img1.jpg" 
                                     alt="VIGAN LONGGANISA" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">LONGGANISA</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱200.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">VIGAN LONGGANISA</h3>
                                <p class="mb-4 text-sm">Vigan longganisa is a unique Filipino pork sausage originating from Vigan City, Ilocos Sur. It's known for its distinct garlicky, salty, and slightly tangy flavor, unlike the sweeter traditional longganisa. The sausages are small, plump, and traditionally enjoyed for breakfast with fried eggs and rice, often dipped in Ilocos vinegar with chili, garlic, and onions. </p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="longganisa">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="longganisa">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="longganisa">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="longganisa" data-name="VIGAN LONGGANISA" data-price="200.00">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img2.jpg" 
                                     alt="UBE HALAYA" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">HALAYA</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱150.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">UBE HALAYA</h3>
                                <p class="mb-4 text-sm">Ube halaya is a creamy Filipino dessert made from purple yam, milk, and sugar. Enjoyed as a sweet treat or used in other desserts like halo-halo and pastries, its vibrant color and rich flavor make it a local favorite.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="ubehalaya">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="ubehalaya">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="ubehalaya">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="ubehalaya" data-name="UBE HALAYA" data-price="150">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                     <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img3.jpg" 
                                     alt="CALDERETA " class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">CALDERETA</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱40.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">CALDERETA</h3>
                                <p class="mb-4 text-sm">Slow-cooked beef in a rich, savory tomato sauce with potatoes, carrots, and bell peppers, caldereta is a fiesta classic. Its bold, hearty flavor makes it the perfect centerpiece dish that always gets wiped out fast during celebrations.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="caldereta">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="caldereta">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="caldereta">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="caldereta" data-name="CALDERETA" data-price="40.00">
                                    Add to Cart
                                </button>
                                
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img4.jpg" 
                                     alt="CHICHARON" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">CHICHARON</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱199.99</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">CHICHARON</h3>
                                <p class="mb-4 text-sm">Chicharon is a popular Filipino snack, generally known as deep-fried pork rinds, and is also a common ingredient in various Filipino dishes. It's a crunchy, salty, and savory snack often enjoyed as a finger food or alongside drinks, says The Bow Tie Duck Manila</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="chicharon">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="chicharon">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="chicharon">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="chicharon" data-name="CHICHARON" data-price="199.99">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img5.jpg" 
                                     alt="LECHON" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">LECHON</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱729.99</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">LECHON</h3>
                                <p class="mb-4 text-sm">Crispy golden skin, juicy meat, and that irresistible smoky aroma. Lechon is the undisputed king of every fiesta. No celebration is complete without it, which is why it’s always the first to be gone. A true centerpiece at the Sinulog Festival in Cebu. </p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="lechon">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="lechon">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="lechon">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="lechon" data-name="LECHON" data-price="729.99">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img6.jpg" 
                                     alt="LUMPIA" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">LUMPIA </h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱89.99</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">LUMPIA</h3>
                                <p class="mb-4 text-sm">Crispy, golden rolls filled with savory goodness—Lumpia is the go-to finger food of every fiesta. Perfect for sharing, light yet satisfying, and guaranteed to disappear from the plate in minutes. A staple during town fiestas across the country.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="lumpia">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="lumpia">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="lumpia">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="lumpia" data-name="LUMPIA" data-price="10.99/PC">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                     <!-- Product 7 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img14.jpg" 
                                     alt="pancit " class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">PANCIT</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱150.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">PANCIT</h3>
                                <p class="mb-4 text-sm">Long, flavorful noodles that symbolize long life, pancit is a festival classic. Whether it’s bihon, canton, or Malabon, this dish is always a crowd favorite and a quick “sold out” item in every barrio fiesta.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="pancit">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="pancit">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="pancit">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="pancit" data-name="pancit" data-price="150.00">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Product 8 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img18.jpg" 
                                     alt="Adobo" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">ADOBO</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱70.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">ADOBO</h3>
                                <p class="mb-4 text-sm">Adobo is a popular Filipino dish made by marinating meat (commonly chicken or pork) in vinegar, soy sauce, garlic, bay leaves, and peppercorns, then simmering it until tender. It’s savory, slightly tangy, and often enjoyed with rice.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="adobo">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="adobo">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="adobo">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="adobo" data-name="ADOBO" data-price="70.00">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 9 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img8.jpg" 
                                     alt="Toy Jeepney" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">TOY JEEPNEY</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱150.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">TOY JEEPNEY</h3>
                                <p class="mb-4 text-sm">A handmade toy that captures the essence of a full-sized vehicle used as transportation in the Philippines. Its a popular gift for children to foster creativity and are sought by collectors, especially for their representation of a unique Filipino icon.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="jeep">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="jeep">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="jeep">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="jeep" data-name="TOY JEEPNEY" data-price="150.00">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 10 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img9.jpg" 
                                     alt="sungka" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">SUNGKA</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱149.99</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">SUNGKA</h3>
                                <p class="mb-4 text-sm">Sungka is a traditional Filipino board game played with shells or stones on a wooden board with two rows of seven small pits and two large end pits called ulo. The goal is to collect the most shells in your ulo by strategically distributing them around the board.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="sungka">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="sungka">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="sungka">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="sungka" data-name="SUNGKA" data-price="149.99">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 11 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img10.jpg" 
                                     alt="maskara" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">MASKARA</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱199.99</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">MASKARA</h3>
                                <p class="mb-4 text-sm">A mask used in Masskara Festival celebrated on the 4th Sunday of October in Bacolod, showcasing the liveliness and creativity of the city. This iconic smiling mask is a symbol of resilience and determination amidst difficulties.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="maskara">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="maskara">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="maskara">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="maskara" data-name="MASKARA" data-price="199.99">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 12 -->
                    <div class="flip-card">
                        <div class="flip-card-inner bg-white shadow-lg rounded-lg">
                            <div class="flip-card-front">
                                <img src="img11.jpg" 
                                     alt="SALAKOT" class="product-image">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold mb-2 text-maroon-800">SALAKOT</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-maroon-700 font-semibold text-base">₱200.00</span>
                                        <div class="flex text-amber-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flip-card-back bg-maroon-800 text-amber-50 p-6 flex flex-col justify-center">
                                <h3 class="text-lg font-bold mb-4">SALAKOT</h3>
                                <p class="mb-4 text-sm">Handwoven from bamboo and rattan, the salakot is a traditional Filipino sun hat known for its wide brim and timeless design. Originally crafted by the Ilocano (Linoy) people, it served not only as protection in the fields but also as a mark of status and heritage.</p>
                                <div class="flex items-center gap-2 mb-4">
                                    <button class="btn-decrease-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="salakot">-</button>
                                    <span class="product-qty text-lg font-bold" data-id="salakot">0</span>
                                    <button class="btn-increase-cart bg-gray-300 text-maroon-800 px-2 py-1 rounded" data-id="salakot">+</button>
                                </div>
                                <button class="add-to-cart bg-amber-50 text-maroon-800 px-4 py-2 rounded-full font-bold hover:bg-amber-100 transition duration-300 mt-2"
                                    data-id="salakot" data-name="SALAKOT" data-price="200.00">
                                    Add to Cart
                                </button>
                                <button class="border border-amber-50 text-amber-50 px-4 py-2 rounded-full font-bold hover:bg-maroon-700 transition duration-300 mt-2">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <script src="product.js"></script>
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                function getCart() {
                    return JSON.parse(localStorage.getItem('cart')) || [];
                }
                function saveCart(cart) {
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCartCount();
                }
                function updateCartCount() {
                    const cart = getCart();
                    const count = cart.reduce((sum, item) => sum + item.qty, 0);
                    const cartCountEl = document.querySelector('.cart-count');
                    if (cartCountEl) cartCountEl.textContent = `Cart (${count})`;
                }
                function updateProductQtyDisplays() {
                    const cart = getCart();
                    document.querySelectorAll('.product-qty').forEach(span => {
                        const id = span.getAttribute('data-id');
                        const item = cart.find(i => i.id === id);
                        span.textContent = item ? item.qty : 0;
                    });
                }
                document.querySelectorAll('.btn-increase-cart').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const id = this.getAttribute('data-id');
                        const name = this.closest('.flip-card-back').querySelector('.add-to-cart').getAttribute('data-name');
                        const price = parseFloat(this.closest('.flip-card-back').querySelector('.add-to-cart').getAttribute('data-price'));
                        let cart = getCart();
                        let item = cart.find(i => i.id === id);
                        if (item) {
                            item.qty++;
                        } else {
                            cart.push({ id, name, price, qty: 1 });
                        }
                        saveCart(cart);
                        updateProductQtyDisplays();
                    });
                });
                document.querySelectorAll('.btn-decrease-cart').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const id = this.getAttribute('data-id');
                        let cart = getCart();
                        let item = cart.find(i => i.id === id);
                        if (item && item.qty > 0) {
                            item.qty--;
                            if (item.qty === 0) {
                                cart = cart.filter(i => i.id !== id);
                            }
                            saveCart(cart);
                            updateProductQtyDisplays();
                        }
                    });
                });
                updateProductQtyDisplays();
                updateCartCount();
            });
            </script>
            </div>
        </div>
    </div>
</body>
</html>