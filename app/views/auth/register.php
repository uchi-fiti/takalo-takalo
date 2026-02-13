<?php
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo Takalo - Sign Up</title>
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
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="/showHome/<?= $_SESSION['user'] ?? ''?>">
                <i data-lucide="shopping-bag" style="width: 32px; height: 32px;" class="text-brand"></i>
                Takalo-takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <!-- <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/showHome/<?= $_SESSION['user'] ?? ''?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.html">Categories</a></li>
                </ul> -->
                <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="/showLogin">Log In</a></li>
                    <li class="nav-item"><a class="btn btn-brand" href="/register">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sign Up Section -->
    <section class="flex-grow d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center bg-light" style="width: 64px; height: 64px;">
                                <i data-lucide="user-plus" style="width: 28px; height: 28px;" class="text-brand"></i>
                            </div>
                            <h1 class="h4 fw-bold text-dark">Create Account</h1>
                            <p class="text-muted">Join Takalo-takalo and start exchanging today!</p>
                        </div>
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success">Inscription réussie ✅</div>
                        <?php endif; ?>
                        <form id="registerForm" method="post" action="register" novalidate>
                            <div id="formStatus" class="alert d-none"></div>
                            <div class="row g-3">
                                <!-- Field nom -->
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Nom</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="user" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input id="nom" name="nom" class="form-control <?= cls_invalid($errors,'nom') ?>" value="<?= e($values['nom'] ?? '') ?>" placeholder="John">
                                        <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
                                    </div>
                                </div>
                                <!-- Field prenom -->
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Prenom</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="user" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input id="prenom" name="prenom" class="form-control <?= cls_invalid($errors,'prenom') ?>" value="<?= e($values['prenom'] ?? '') ?>" placeholder="Doe">
                                        <div class="invalid-feedback" id="prenomError"><?php echo e($errors['prenom'] ?? '') ?></div>
                                    </div>
                                </div>
                                <!-- Field email -->
                                <div class="col-12">
                                    <label class="form-label fw-medium">Email</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="mail" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input id="email" name="email" class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>" placeholder="you@example.com">
                                        <div class="invalid-feedback" id="emailError"><?php echo e($errors['email'] ?? '') ?></div>
                                    </div>
                                </div>
                                <!-- Field numero -->
                                <div class="col-12">
                                    <label class="form-label fw-medium">Numero telephone</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="phone" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input id="telephone" name="telephone" class="form-control <?= cls_invalid($errors,'telephone') ?>" value="<?= e($values['telephone'] ?? '') ?>" placeholder="038 00 000 00">
                                        <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
                                    </div>
                                </div>
                                <!-- Field password -->
                                <div class="col-12">
                                    <label class="form-label fw-medium">Mot de passe</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="lock" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input type="password" id="password" name="password" type="password" class="form-control <?= cls_invalid($errors,'password') ?>" placeholder="Create a strong password">
                                        <button type="button" id="toggle-password" class="btn btn-outline-secondary">
                                            <i data-lucide="eye" style="width: 18px; height: 18px;" id="eye-icon"></i>
                                        </button>
                                        <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
                                    </div>
                                </div>
                                <!-- Field confirmation -->
                                <div class="col-12">
                                    <label class="form-label fw-medium">Confirmation</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-white"><i data-lucide="lock" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                        <input type="password" id="confirm_password" name="confirm_password" type="password" class="form-control <?= cls_invalid($errors,'confirm_password') ?>" placeholder="Confirm your password">
                                        <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold">Create Account</button>
                                </div>
                            </div>
                        </form>

                        <p class="mt-4 text-center text-muted small">
                            Already have an account?
                            <a href="/showLogin" class="text-brand fw-semibold text-decoration-none">Sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
        
    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/validation-ajax.js" defer></script>
    <script>
        // Toggle password
        document.getElementById('toggle-password').addEventListener('click', function() {
            const password = document.getElementById('password');
            password.type = password.type === 'password' ? 'text' : 'password';
            document.getElementById('eye-icon').setAttribute('data-lucide', password.type === 'password' ? 'eye' : 'eye-off');
            lucide.createIcons();
        });

        lucide.createIcons();
    </script>
</body>
</html>