<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="..\css\index.css">
    <link rel="stylesheet" href="..\css\products.css">
</head>
<body>
<script src="../js/script.js" defer></script>
<header>
    <div class="nav-container">
        <div class="top-nav">
            <a href="#" class="logo">MOONCAKES</a>
            <div class="search-container">
                <input class="text" type="search" placeholder="Search Our Finest Cakes & Sweets">
                
                <button class="search-button">
                    <svg fill="#666" width="20px" height="20px" viewBox="0 -0.24 28.423 28.423" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.953,2.547A12.643,12.643,0,1,0,27.6,15.19,12.649,12.649,0,0,0,14.953,2.547Zm0,2A10.643,10.643,0,1,1,4.31,15.19,10.648,10.648,0,0,1,14.953,4.547Z"/>
                        <path d="M30.441,28.789l-6.276-6.276a1,1,0,1,0-1.414,1.414L29.027,30.2a1,1,0,1,0,1.414-1.414Z"/>
                    </svg>
                </button>
            </div>
            
            <div class="icons-container">
                <header class="profile">
                    <div class="dropdown" id="profile-dropdown">
                        <div class="icon-wrapper">
                            <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            </svg>
                        </div>
                        <div class="dropdown-content">
                            <a href="../html/profile.php" class="dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                </svg>
                                My Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="http://localhost:3000/php/logIN.php" class="dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                Log Out
                            </a>
                        </div>
                    </div>

                <div class="icon-wrapper"><a href="../html/cart.php">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <path d="M4 4h2l2 11h10l2-7H8"/>
                        <circle cx="10" cy="19" r="1"/>
                        <circle cx="18" cy="19" r="1"/>
                    </svg>
                    <span class="cart-badge"></span>
                </a>
                </div>
            </div>
        </div>
        <div class="bottom-nav">
            <ul class="menu">
                <li><a href="#" class="menu-item">Home</a></li>
                <ul class="navbar-menu">
                    <li class="dropdown">
                        <a href="../html/products.php" class="menu-item">Categories <i class="dropdown-arrow"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="products.php#bday">Birthday Cakes</a></li>
                                <li><a href="products.php#wedding">Wedding Cakes</a></li>
                                <li><a href="products.php#graduation">Graduation Cakes</a></li>
                                <li><a href="products.php#christening">Christening Cakes</a></li>
                                <li><a href="products.php#cupcakes">Cupcakes and Minis</a></li>
                                <li><a href="products.php#cheesecakes">Cheesecakes</a></li>
                        </ul>
                    </li>
                
                    <li class="dropdown">
                        <a href="../html/flavours.php" class="menu-item">Flavours <i class="dropdown-arrow"></i></a>
                        <ul class="dropdown-menu">
                               <li><a href="flavours.php#chocolate">Classic Chocolate</a></li>
                                <li><a href="flavours.php#vannila">Classic Vanilla</a></li>
                                <li><a href="flavours.php#strawberry">Strawberry</a></li>
                                <li><a href="flavours.php#blueberry">Blueberry</a></li>
                        </ul>
                    </li>
                </ul>
                
                <li><a href="#best-cakes" class="menu-item">Best Sellers</a></li>
                <li><a href="../html/aboutUS.php" class="menu-item">About Us</a></li>
            </ul>
        </div>
    </div>
</header>
<script src="../js/icon.js"></script>

    <main>
        <section class="banner">       
            <div class="banner-bg">
                <img src="../img/banner.png" alt="Banner">
                <div class="banner-content">
                    <h1 class="banner-text">Mooncakes Pastries</h1><br>
                    <p class="banner-text">We offer a wide range of cakes and sweets for all occasions. From birthdays to weddings, we have you covered.</p>
                </div>
            </div>
        </section>
        
        
    <section class="scroll-wrapper">
            <h1 class="title" id="bday">Birthday Cakes</h1>

            <button class="nav-arrow prev" aria-label="Previous">
            <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
            </button>
            
        <div class="scroll-container" id="scrollContainer">
            <div class="scroll-content">
               <div class="card">
                    <div class="image-container">
                        <img src="../img/products/daisy_bdaycake.jpg" alt="Daisy Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Daisy Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

<div class="card">
                    <div class="image-container">
                        <img src="../cake images/coq_bday.jpg" alt="Coquette Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Coquette Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/hbd_spidey.jpg" alt="Spiderman Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Spiderman Birthday Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/hbd_bman.jpg" alt="Batman Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Batman Birthday Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/hbd_spman.jpg" alt="Superman Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Superman Birthday Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/hbd_hellokitty.jpg" alt="Hello Kitty Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Hello Kitty Birthday Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/barbs cake.jpg" alt="Barbs Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Barbs Birthday Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../img/c8.jpg" alt="Strawberry Sorbet Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Strawberry Sorbet Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../img/c9.jpg" alt="Strawberry Chocolate Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Strawberry Chocolate Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>   
        </div>
    </div>
            
            <button class="nav-arrow next" aria-label="Next">
            <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
            </svg>
            </button>
</section>

    <section class="scroll-wrapper">
            <h1 class="title" id="wedding">Wedding Cakes</h1>

            <button class="nav-arrow prev" aria-label="Previous">
            <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
            </button>
            
        <div class="scroll-container" id="scrollContainer">
            <div class="scroll-content">
                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/2 tier floral cake.jpg" alt="Floral Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Floral Wedding Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/2 tier pearl cake.jpg" alt="Pearl Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.htmphpl'">Quick View</button>
                    </div>
                    <h3 class="card-title">Pearl Wedding Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>

                <div class="card">
                    <div class="image-container">
                        <img src="../cake images/ocean wed.jpg" alt="ombre Cake" class="product-image">
                        <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                    </div>
                    <h3 class="card-title">Ocean Wedding Cake</h3>
                    <button class="order-button">Order Now</button>
                    <button class="order-button">Add to Cart</button>
                </div>
            </div>
        </div>
            
            <button class="nav-arrow next" aria-label="Next">
            <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
            </svg>
            </button>
    </section>

    <section class="scroll-wrapper">
        <h1 class="title" id="graduation">Graduation Cakes</h1>

        <button class="nav-arrow prev" aria-label="Previous">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        </button>
        
    <div class="scroll-container" id="scrollContainer">
        <div class="scroll-content">
            <div class="card">
                <div class="image-container">
                    <img src="../cake images/grad cake.jpg" alt="Graduation Cake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Graduation Cake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/grad cake 2.jpg" alt="Grad Cake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Graduation Cap Cake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>
        </div>
    </div>
        
        <button class="nav-arrow next" aria-label="Next">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
        </svg>
        </button>
    </section>

    <section class="scroll-wrapper">
        <h1 class="title" id="christening">Christening Cakes</h1>

        <button class="nav-arrow prev" aria-label="Previous">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        </button>
        
    <div class="scroll-container" id="scrollContainer">
        <div class="scroll-content">
            <div class="card">
                <div class="image-container">
                    <img src="../cake images/christening boy.jpg" alt="Boy Cake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">It's a Boy Cake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/girl christening.jpg" alt="girl Cake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">It's a Girl Cake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>
    </div>
    </div>
        
        <button class="nav-arrow next" aria-label="Next">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
        </svg>
        </button>
    </section>

    <section class="scroll-wrapper">
        <h1 class="title" id="cupcakes">Cupcakes and Minis</h1>

        <button class="nav-arrow prev" aria-label="Previous">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        </button>
        
    <div class="scroll-container" id="scrollContainer">
        <div class="scroll-content">
            <div class="card">
                <div class="image-container">
                    <img src="../cake images/carrot cupcakes.jpg" alt="carrot cupcakes" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Carrot Cupcakes</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/bisc cuppies.jpg" alt="Biscoff Cupcakes" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Biscoff Cupcakes</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/banana muffins.jpg" alt="Banana Muffins" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Banana Muffins</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/chocobanana muffins.jpg" alt="Chocolate Fudge Muffins" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Chocolate Fudge Muffins</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/brown.jpg" alt="Brownies" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Brownies</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/cookies.jpg" alt="Cookies" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Chocolate Chip Cookies</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>
        </div>
    </div>
        
        <button class="nav-arrow next" aria-label="Next">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
        </svg>
        </button>
    </section>

    <section class="scroll-wrapper">
        <h1 class="title" id="cheesecakes">Cheesecakes</h1>

        <button class="nav-arrow prev" aria-label="Previous">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        </button>
        
    <div class="scroll-container" id="scrollContainer">
        <div class="scroll-content">
            <div class="card">
                <div class="image-container">
                    <img src="../cake images/biscoff cheskick.jpg" alt="Biscoff Cheesecake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Biscoff Cheesecake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/blueberry cheesecake.jpg" alt="Blueberry Cheesecake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Blueberry Cheesecake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="../cake images/burnt basq.jpg" alt="Burnt Basque Cheesecake" class="product-image">
                    <button class="hover-button" onclick="window.location.href='Modal.php'">Quick View</button>
                </div>
                <h3 class="card-title">Burnt Basque Cheesecake</h3>
                <button class="order-button">Order Now</button>
                <button class="order-button">Add to Cart</button>
            </div>
        </div>
    </div>
        
        <button class="nav-arrow next" aria-label="Next">
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
        </svg>
        </button>
    </section>
    </main>
</body>
</html>