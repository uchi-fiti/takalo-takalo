<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #f8f9fa; }
        .category-card { transition: transform 0.3s ease; }
        .category-card:hover { transform: translateY(-8px); }
        .text-indigo { color: #6610f2 !important; }
        .bg-indigo { background-color: #6610f2; }
        .btn-outline-indigo {
            color: #6610f2;
            border-color: #6610f2;
        }
        .btn-outline-indigo:hover {
            background-color: #6610f2;
            border-color: #6610f2;
            color: white;
        }
        .navbar-brand i { color: #6610f2; }
        .nav-link.active { color: #6610f2 !important; font-weight: 500; }
        .hero-section { background: linear-gradient(135deg, #6610f2 0%, #7c3aed 100%); }
        .badge-subtle { background-color: #f3f4f6; color: #374151; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
                <i data-lucide="shopping-bag" style="width: 32px; height: 32px;"></i>
                Takalo-Takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="categories.html">Categories</a></li>
                </ul>
                <ul class="navbar-nav mb-2 mb-lg-0 align-items-center gap-2">
                    <!-- <li class="nav-item"><a class="nav-link d-flex align-items-center gap-1" href="account.html"><i data-lucide="user" style="width: 16px; height: 16px;"></i> My Account</a></li> -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="hero-section text-white py-5">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-3">Shop by Category</h1>
            <p class="lead opacity-75 mb-0">Find exactly what you're looking for</p>
        </div>
    </div>

    <!-- Categories Grid -->
    <section class="py-5 flex-grow">
        <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Categories</h2>
                <div class="d-flex gap-2">
                    <a href="/backoffice/statistics" class="btn btn-outline-secondary">Statistics</a>
                    <a href="/backoffice/category/add" class="btn btn-primary" style="background-color: #6610f2; border-color: #6610f2;">Add Category</a>
                    <a href="/home/exchanges" class="btn btn-primary" style="background-color: #6610f2; border-color: #6610f2;">Temp exchanges list</a>
                </div>
            </div>
            <div class="row g-4">
                <?php
                $categories = $categories ?? [];
                if (empty($categories)) {
                    echo '<div class="col-12"><div class="alert alert-info">Aucune catégorie disponible.</div></div>';
                } else {
                    foreach ($categories as $c) {
                        $photo = trim((string)($c->photoPath ?? ''));
                        if ($photo === '') {
                            $photo = 'https://via.placeholder.com/640x360?text=No+Image';
                        }
                        $name = htmlspecialchars($c->nom ?? '');
                        $desc = htmlspecialchars($c->description ?? '');
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="category-card card h-100 shadow-lg border-0 overflow-hidden cursor-pointer">
                                <div class="position-relative overflow-hidden" style="height: 200px;">
                                    <img src="<?php echo $photo; ?>" alt="<?php echo $name; ?>" class="card-img-top h-100 object-fit-cover" style="transition: transform 0.5s;">
                                    <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                        <h3 class="h4 text-white fw-bold mb-0"><?php echo $name; ?></h3>
                                        <small class="text-white-50">&nbsp;</small>
                                    </div>
                                </div>
                                        <div class="card-body">
                                            <p class="text-muted"><?php echo $desc; ?></p>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-outline-indigo flex-grow-1">Browse <?php echo $name; ?></button>
                                                <button class="btn btn-sm btn-secondary ms-1 btn-modify" data-id="<?php echo intval($c->id ?? 0); ?>">Modify</button>
                                                <button class="btn btn-sm btn-danger ms-1 btn-delete" data-id="<?php echo intval($c->id ?? 0); ?>">Delete</button>
                                            </div>
                                        </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-auto">
        <div class="container">
            <!-- <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i data-lucide="shopping-bag" style="width: 24px; height: 24px; color: #a78bfa;"></i>
                        <span class="fw-bold">Takalo-Takalo</span>
                    </div>
                    <p class="text-secondary small">Your one-stop destination for all your shopping needs.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="index.html" class="text-secondary text-decoration-none">Home</a></li>
                        <li><a href="categories.html" class="text-secondary text-decoration-none">Categories</a></li>
                        <li><a href="login.html" class="text-secondary text-decoration-none">Log In</a></li>
                        <li><a href="signup.html" class="text-secondary text-decoration-none">Sign Up</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Customer Service</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-secondary text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Shipping Info</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Newsletter</h6>
                    <div class="input-group">
                        <input type="email" placeholder="Your email" class="form-control form-control-sm bg-dark text-white border-secondary">
                        <button class="btn btn-primary btn-sm" style="background-color: #6610f2; border-color: #6610f2;">
                            <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
            </div> -->
            <hr class="border-secondary">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-secondary small mb-3 mb-md-0">&copy; 2024 Takalo-Takalo. All rights reserved.</p>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">Created by:</span>
                    <div class="d-flex gap-3">
                        <span class="text-white fw-medium">ETU004171</span>
                        <span class="text-secondary">•</span>
                        <span class="text-white fw-medium">ETU003915</span>
                        <span class="text-secondary">•</span>
                        <span class="text-white fw-medium">MISAINA</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        
        // Add hover effect for card images
        document.querySelectorAll('.category-card').forEach(card => {
            const img = card.querySelector('img');
            card.addEventListener('mouseenter', () => img.style.transform = 'scale(1.1)');
            card.addEventListener('mouseleave', () => img.style.transform = 'scale(1)');
        });
        // Delete handler
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const id = btn.getAttribute('data-id');
                if (!id) return;
                if (!confirm('Are you sure you want to delete this category?')) return;
                try {
                    const form = new URLSearchParams();
                    form.append('id', id);
                    const res = await fetch('/backoffice/category/delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: form.toString()
                    });
                    const json = await res.json();
                    if (json.ok) {
                        // remove card
                        const col = btn.closest('.col-md-6, .col-lg-4, .col-12');
                        if (col) col.remove();
                        alert('Category deleted.');
                    } else {
                        alert('Cannot delete category: ' + (json.message || 'unknown error'));
                    }
                } catch (err) {
                    alert('Error deleting category');
                    console.error(err);
                }
            });
        });

        // Modify buttons -> go to edit page
        document.querySelectorAll('.btn-modify').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = btn.getAttribute('data-id');
                if (!id) return;
                window.location.href = '/backoffice/category/edit?id=' + encodeURIComponent(id);
            });
        });

        lucide.createIcons();
    </script>
</body>
</html>