<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - My Account</title>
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
        .text-brand { color: var(--brand) !important; }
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
        .badge-soft {
            background-color: var(--brand-light);
            color: var(--brand);
        }
        .profile-avatar { width: 96px; height: 96px; object-fit: cover; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="/showHome/<?= $_SESSION['user'] ?>">
                <i data-lucide="shopping-bag" style="width: 32px; height: 32px;" class="text-brand"></i>
                Takalo-Takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/showHome/<?= $_SESSION['user'] ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.html">Categories</a></li>
                </ul>
                <!-- <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="/showLogin">Log In</a></li>
                    <li class="nav-item"><a class="btn btn-brand" href="/register">Sign Up</a></li>
                    <li class="nav-item"><a class="nav-link active text-brand fw-semibold d-flex align-items-center gap-1" href="account.html"><i data-lucide="user" style="width: 16px; height: 16px;"></i> My Account</a></li>
                </ul> -->
            </div>
        </div>
    </nav>

    <!-- Account Section -->
    <section class="py-5 flex-grow">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="row align-items-center g-4">
                        <div class="col-md-auto text-center">
                            <div class="position-relative d-inline-block">
                                <img src="http://static.photos/people/200x200/42" alt="Profile" class="profile-avatar rounded-circle">
                                <button class="btn btn-brand btn-sm rounded-circle position-absolute bottom-0 end-0" style="width: 34px; height: 34px;">
                                    <i data-lucide="camera" style="width: 16px; height: 16px;"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md">
                            <h1 class="h4 fw-bold text-dark mb-1"><?= $user['nom'] ?> <?= $user['prenom'] ?></h1>
                            <p class="text-muted mb-2"><?= $user['email'] ?></p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge badge-soft rounded-pill"><i data-lucide="award" style="width: 12px; height: 12px;" class="me-1"></i>Gold Member</span>
                                <span class="badge bg-success-subtle text-success rounded-pill"><i data-lucide="check-circle" style="width: 12px; height: 12px;" class="me-1"></i>Verified</span>
                            </div>
                        </div>
                        <div class="col-md-auto">
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-secondary"><i data-lucide="settings" style="width: 18px; height: 18px;"></i></button>
                                    <a href="/showLogin" style="text-decoration: none;">
                                    <button class="btn btn-outline-danger d-flex align-items-center gap-2">
                                        <i data-lucide="log-out" style="width: 18px; height: 18px;"></i>
                                        <span>Logout</span>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="h4 fw-bold text-brand mb-1">12</div>
                            <div class="text-muted small">Orders</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="h4 fw-bold text-brand mb-1">3</div>
                            <div class="text-muted small">Wishlist</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="h4 fw-bold text-brand mb-1">$1,240</div>
                            <div class="text-muted small">Total Spent</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="h4 fw-bold text-brand mb-1">250</div>
                            <div class="text-muted small">Reward Points</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="accountTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                                <i data-lucide="package" style="width: 16px; height: 16px;" class="me-1"></i>My Objects
                            </button>
                        </li>
                        <!-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="wishlist-tab" data-bs-toggle="tab" data-bs-target="#wishlist" type="button" role="tab">
                                <i data-lucide="heart" style="width: 16px; height: 16px;" class="me-1"></i>Wishlist
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="addresses-tab" data-bs-toggle="tab" data-bs-target="#addresses" type="button" role="tab">
                                <i data-lucide="map-pin" style="width: 16px; height: 16px;" class="me-1"></i>Addresses
                            </button>
                        </li> -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                                <i data-lucide="user" style="width: 16px; height: 16px;" class="me-1"></i>Profile
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-4">
                        <div class="tab-pane fade show active" id="orders" role="tabpanel">
                            <h3 class="h6 fw-semibold mb-3">Recent Orders</h3>
                            <?php foreach($objects as $object) {?>
                            <div class="vstack gap-3">
                                <div class="border rounded-3 p-3">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                                        <div>
                                            <p class="fw-medium mb-0">Created on <?= date('l j F Y', strtotime($object['created_at'])) ?></p>
                                        </div>
                                        <span class="badge bg-success-subtle text-success rounded-pill">0 demandes</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="http://static.photos/technology/120x120/1" alt="Product" class="rounded-3" style="width: 72px; height: 72px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <p class="fw-medium mb-1"><?= $object['nom'] ?></p>
                                        </div>
                                        <button class="btn btn-outline-secondary btn-sm">View</button>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                        <div class="tab-pane fade" id="profile" role="tabpanel">
                            <h3 class="h6 fw-semibold mb-3">Profile Details</h3>
                            <form class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">First Name</label>
                                    <input type="text" class="form-control" value="<?= $user['nom'] ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Last Name</label>
                                    <input type="text" class="form-control" value="<?= $user['prenom'] ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Email Address</label>
                                    <input type="email" class="form-control" value="<?= $user['email'] ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Phone Number</label>
                                    <input type="tel" class="form-control" value="<?= $user['telephone'] ?>">
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-brand" type="submit">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-secondary small mb-3 mb-md-0">&copy; 2024 Takalo-Takalo. All rights reserved.</p>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">Created by:</span>
                    <div class="d-flex gap-3">
                        <span class="text-white fw-medium">ETU004171</span>
                        <span class="text-secondary">•</span>
                        <span class="text-white fw-medium">ETU003915</span>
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