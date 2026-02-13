<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - Home</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <script src="/js/lucide.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #4f46e5;
            --brand-dark: #4338ca;
            --brand-light: #eef2ff;
        }
        body {
            font-family: 'Manrope', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }
        .text-brand { color: var(--brand) !important; }
        .bg-brand { background-color: var(--brand) !important; }
        .bg-brand-light { background-color: var(--brand-light) !important; }
        .btn-brand {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .btn-brand:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }
        .btn-outline-brand {
            color: var(--brand);
            border-color: var(--brand);
        }
        .btn-outline-brand:hover {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .product-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
        }
        .object-fit-cover { object-fit: cover; }
        .rating-stars { color: #facc15; font-size: 0.9rem; }
        .icon-lg { width: 32px; height: 32px; color: var(--brand); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="/showHome/<?= $_SESSION['user'] ?>">
                <i data-lucide="shopping-bag" class="icon-lg"></i>
                Takalo-Takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active text-brand fw-semibold" href="/showHome/<?= $_SESSION['user'] ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.html">Categories</a></li>
                </ul>
                <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                    <?php 
                            if(!isset($_SESSION['user'])) {
                    ?>
                        <li class="nav-item"><a class="nav-link" href="/showLogin">Log In</a></li>
                        <li class="nav-item"><a class="btn btn-brand" href="/register">Sign Up</a></li>
                    <?php } else { ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center gap-1" href="/showUserDashboard/<?= $_SESSION['user'] ?>"><i data-lucide="user" style="width: 16px; height: 16px;"></i> My Account</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-white py-5">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-3">Welcome to Takalo-Takalo</h1>
            <p class="lead opacity-75 mb-4">Discover amazing objects to exchange!</p>
            <a href="#products" class="btn btn-light text-brand fw-semibold d-inline-flex align-items-center gap-2">
                <span>Start exchanging</span>
                <i data-lucide="arrow-right" style="width: 20px; height: 20px;"></i>
            </a>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-5 flex-grow">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold text-dark mb-0">Objets disponibles</h2>
                <div class="d-flex gap-2">
                    <button class="btn btn-brand btn-sm"><i data-lucide="grid-3x3" style="width: 18px; height: 18px;"></i></button>
                    <button class="btn btn-outline-secondary btn-sm"><i data-lucide="list" style="width: 18px; height: 18px;"></i></button>
                </div>
            </div>
            
            <div class="row g-4" id="products-grid">
                <?php 
                    foreach($objects as $object) {
                        ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="product-card card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <img src="http://static.photos/technology/640x360/<?= $object['id'] ?>" alt="<?= $object['nom'] ?>" class="card-img-top object-fit-cover" style="height: 190px;">
                            <span class="badge bg-brand position-absolute top-0 start-0 m-3"><?= $object['category_name'] ?></span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-semibold text-dark"><?= $object['nom'] ?></h3>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="/proposeExchange/<?= $object['id'] ?>" style="text-decoration: none; ">
                                    <button class="btn btn-outline-brand btn-sm">
                                        <i data-lucide="arrow-left-right" style="width: 16px; height: 16px;"></i>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <!-- Products will be loaded here -->
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="bg-white py-5 border-top">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="mx-auto mb-3 rounded-circle bg-brand-light d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i data-lucide="truck" style="width: 22px; height: 22px;" class="text-brand"></i>
                    </div>
                    <h3 class="h6 fw-semibold text-dark">Free Shipping</h3>
                    <p class="text-muted small mb-0">On orders over $50</p>
                </div>
                <div class="col-md-3">
                    <div class="mx-auto mb-3 rounded-circle bg-brand-light d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i data-lucide="shield-check" style="width: 22px; height: 22px;" class="text-brand"></i>
                    </div>
                    <h3 class="h6 fw-semibold text-dark">Secure Payment</h3>
                    <p class="text-muted small mb-0">100% secure checkout</p>
                </div>
                <div class="col-md-3">
                    <div class="mx-auto mb-3 rounded-circle bg-brand-light d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i data-lucide="refresh-cw" style="width: 22px; height: 22px;" class="text-brand"></i>
                    </div>
                    <h3 class="h6 fw-semibold text-dark">Easy Returns</h3>
                    <p class="text-muted small mb-0">30-day return policy</p>
                </div>
                <div class="col-md-3">
                    <div class="mx-auto mb-3 rounded-circle bg-brand-light d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i data-lucide="headphones" style="width: 22px; height: 22px;" class="text-brand"></i>
                    </div>
                    <h3 class="h6 fw-semibold text-dark">24/7 Support</h3>
                    <p class="text-muted small mb-0">Always here to help</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i data-lucide="shopping-bag" style="width: 24px; height: 24px; color: #a5b4fc;"></i>
                        <span class="fw-bold">Takalo-Takalo</span>
                    </div>
                    <p class="text-secondary small">Your one-stop destination for all your shopping needs. Quality products, great prices.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="/showHome/<?= $_SESSION['user'] ?>" class="text-secondary text-decoration-none">Home</a></li>
                        <li><a href="categories.html" class="text-secondary text-decoration-none">Categories</a></li>
                        <?php 
                            if(isset($_SESSION['user'])) {
                                ?>
                                <li><a href="/showLogin" class="text-secondary text-decoration-none">Log In</a></li>
                                <li><a href="/register" class="text-secondary text-decoration-none">Sign Up</a></li>
                            <?php
                            }
                        ?>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Customer Service</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-secondary text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Returns</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Newsletter</h6>
                    <p class="text-secondary small mb-3">Subscribe for exclusive deals and updates.</p>
                    <div class="input-group">
                        <input type="email" placeholder="Your email" class="form-control form-control-sm bg-dark text-white border-secondary">
                        <button class="btn btn-brand btn-sm">
                            <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-secondary small mb-3 mb-md-0">&copy; 2024 Takalo-Takalo. All rights reserved.</p>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">Created by:</span>
                    <div class="d-flex gap-3">
                        <span class="text-white fw-medium">ETU003915</span>
                        <span class="text-secondary">•</span>
                        <span class="text-white fw-medium">ETU004171</span>
                        <span class="text-secondary">•</span>
                        <span class="text-white fw-medium">ETU003968</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>