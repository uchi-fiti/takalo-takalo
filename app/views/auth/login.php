<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - Log In</title>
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
        .bg-brand { background-color: var(--brand) !important; }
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
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="">
                <i data-lucide="shopping-bag" style="width: 32px; height: 32px;" class="text-brand"></i>
                Takalo-takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <!-- <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.html">Categories</a></li>
                </ul> -->
                <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link active text-brand fw-semibold" href="/showLogin">Log In</a></li>
                    <li class="nav-item"><a class="btn btn-brand" href="/register">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="flex-grow d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center bg-light" style="width: 64px; height: 64px;">
                                <i data-lucide="log-in" style="width: 28px; height: 28px;" class="text-brand"></i>
                            </div>
                            <h1 class="h4 fw-bold text-dark">Welcome Back</h1>
                            <p class="text-muted">Sign in to your Takalo-Takalo account</p>
                        </div>

                        <form id="loginForm">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i data-lucide="mail" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                    <input name="email" class="form-control" placeholder="you@example.com">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i data-lucide="lock" style="width: 18px; height: 18px;" class="text-muted"></i></span>
                                    <input name="password" id="password" class="form-control" placeholder="Enter your password">
                                    <button type="button" id="toggle-password" class="btn btn-outline-secondary">
                                        <i data-lucide="eye" style="width: 18px; height: 18px;" id="eye-icon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label text-muted small" for="remember">Remember me</label>
                                </div>
                                <a href="#" class="text-brand small text-decoration-none">Forgot password?</a>
                            </div>

                            <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold">Sign In</button>
                        </form>

                        <p class="mt-4 text-center text-muted small">
                            Don't have an account?
                            <a href="/register" class="text-brand fw-semibold text-decoration-none">Create one now</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/login-ajax.js"></script>
    <script>
        // Toggle password
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            document.getElementById('eye-icon').setAttribute('data-lucide', type === 'password' ? 'eye' : 'eye-off');
            lucide.createIcons();
        });

        lucide.createIcons();
    </script>
</body>
</html>