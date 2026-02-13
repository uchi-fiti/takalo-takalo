<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - Backoffice Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Manrope', sans-serif;
            background: linear-gradient(135deg, #4f46e5 0%, #9333ea 50%, #ec4899 100%);
            min-height: 100vh;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }
        .btn-indigo {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: white;
        }
        .btn-indigo:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: white;
        }
        .text-indigo {
            color: #4f46e5;
        }
        .bg-indigo {
            background-color: #4f46e5;
        }
        .input-group-text {
            background-color: transparent;
            border-right: none;
        }
        .form-control.with-icon {
            border-left: none;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-4">
    <div class="glass-effect w-100" style="max-width: 450px; padding: 2rem;">
        <div class="text-center mb-4">
            <div class="bg-indigo rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                <i data-lucide="shield" style="width: 32px; height: 32px; color: white;"></i>
            </div>
            <h1 class="h3 fw-bold text-dark">Backoffice Login</h1>
            <p class="text-muted mb-0">Access the admin dashboard</p>
        </div>

        <form action="/backoffice/main" id="login-form" method = "post">
            <div class="mb-3">
                <label class="form-label fw-medium">Mail</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i data-lucide="user" style="width: 20px; height: 20px;"></i></span>
                    <input type="text" id="username" value="admin@gmail.com" class="form-control with-icon" placeholder="Enter mail" name="mail">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i data-lucide="lock" style="width: 20px; height: 20px;"></i></span>
                    <input type="password" id="password" value="admin" class="form-control with-icon" placeholder="Enter password" name="pwd">
                    <button type="button" id="toggle-password" class="btn btn-outline-secondary">
                        <i data-lucide="eye" style="width: 20px; height: 20px;" id="eye-icon"></i>
                    </button>
                </div>
                
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label text-muted" for="remember">Remember me</label>
                </div>
                <a href="#" class="text-decoration-none text-indigo small">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-indigo w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                <span>Sign In to Dashboard</span>
                <i data-lucide="arrow-right" style="width: 20px; height: 20px;"></i>
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="index.html" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 small">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                <span>Back to Store</span>
            </a>
        </div>

        <!-- Demo Notice -->
        <!-- <div class="mt-4 p-3 bg-warning bg-opacity-10 border border-warning rounded-3">
            <div class="d-flex gap-2">
                <i data-lucide="info" style="width: 20px; height: 20px; color: #f59e0b; flex-shrink: 0;" class="mt-1"></i>
                <div class="small" style="color: #92400e;">
                    <p class="fw-medium mb-1">Demo Credentials</p>
                    <p class="mb-0">Username: <strong>admin</strong></p>
                    <p class="mb-0">Password: <strong>admin123</strong></p>
                </div>
            </div>
        </div> -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        lucide.createIcons();

    </script>
</body>
</html>