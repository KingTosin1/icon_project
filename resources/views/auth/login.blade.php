<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Restaurant - Login</title>

<!-- Fonts -->
<link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Page Background */
body {
    animation: fadeIn 0.6s ease-in-out;
    background: linear-gradient(to right, #eef2ff, #fef2f2, #f0fdf4);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}

/* Wrapper */
.login-wrap {
    width: 100%;
    max-width: 480px;
    padding: 20px;
}

/* Glass Card */
.login-card {
    background: rgba(255,255,255,0.85);
    border-radius: 18px;
    padding: 40px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    backdrop-filter: blur(12px);
    animation: slideUp 0.5s ease-out;
}

/* Header */
.login-title {
    text-align: center;
    margin-bottom: 20px;
}
.login-title h2 {
    font-weight: 700;
    font-size: 28px;
    color: #1e1e2c;
}
.login-title p {
    color: #666;
}

/* Input */
.form-control {
    padding: 13px 42px;
    font-size: 15px;
    border-radius: 12px;
    border: 2px solid #e5e7eb;
    transition: .25s;
}
.form-control:focus {
    box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
    border-color: #6366f1;
}

/* Icons */
.icon-field i {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #888;
}

/* Button */
.btn-login {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff;
    width: 100%;
    padding: 13px;
    border-radius: 12px;
    font-weight: 600;
    transition: .25s;
}
.btn-login:hover {
    transform: scale(1.04);
    box-shadow: 0 5px 18px rgba(79,70,229,0.3);
}

/* Animations */
@keyframes fadeIn { from{ opacity:0; } to{ opacity:1; } }
@keyframes slideUp { from{ opacity:0; transform:translateY(15px);} to{ opacity:1; transform:translateY(0);} }

/* Mobile */
@media(max-width: 640px) {
    .login-card{ padding: 28px; }
    h2{ font-size: 1.8rem; }
}
</style>
</head>

<body>

<div class="login-wrap">

    <div class="login-title">
        <h2>Welcome Back 👋</h2>
        <p>Sign in to access your account</p>
    </div>

    <div class="login-card">

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="position-relative icon-field mb-3">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="you@example.com" required autofocus>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Password -->
            <div class="position-relative icon-field mb-3">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="••••••••" required>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror

                <!-- Eye Toggle -->
                <button type="button" onclick="togglePassword()" 
                        class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-muted">
                    <i class="fas fa-eye" id="eye-icon"></i>
                </button>
            </div>

            <!-- Remember -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>

            <!-- Button -->
            <button class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>

            <!-- Links -->
            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-indigo-600 fw-semibold">Forgot password?</a>
                @endif
                <p class="mt-2">No account? 
                    <a href="{{ route('register') }}" class="text-indigo-600 fw-semibold">Register</a>
                </p>
            </div>

        </form>
    </div>
</div>

<script>
function togglePassword() {
    let pass = document.getElementById('password');
    let icon = document.getElementById('eye-icon');
    pass.type = pass.type === "password" ? "text" : "password";
    icon.classList.toggle("fa-eye-slash");
}
</script>

</body>
</html>
