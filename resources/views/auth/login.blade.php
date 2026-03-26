<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StockMaster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; padding: 30px; border-radius: 12px; background: white; border: 1px solid #e9ecef; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <h2 class="fw-bold mb-4">StockMaster</h2>
        <p class="text-muted mb-4 small">Please login to your account</p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-info small py-2 mb-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                @if ($errors->has('email'))
                    <div class="text-danger small mt-1">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <!-- Password -->
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
                @if ($errors->has('password'))
                    <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="mb-4 text-start">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label small text-muted" for="remember_me">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-3">Login</button>

            <div class="d-flex justify-content-between">
                @if (Route::has('password.request'))
                    <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
                <a class="small text-decoration-none" href="{{ route('register') }}">Create account</a>
            </div>
        </form>
    </div>

</body>
</html>
