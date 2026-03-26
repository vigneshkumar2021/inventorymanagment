<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - StockMaster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card { width: 100%; max-width: 450px; padding: 30px; border-radius: 12px; background: white; border: 1px solid #e9ecef; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="register-card text-center">
        <h2 class="fw-bold mb-4">StockMaster</h2>
        <p class="text-muted mb-4 small">Create your new account</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                @if ($errors->has('name'))
                    <div class="text-danger small mt-1">{{ $errors->first('name') }}</div>
                @endif
            </div>

            <!-- Email Address -->
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
                @if ($errors->has('email'))
                    <div class="text-danger small mt-1">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <!-- Password -->
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="••••••••">
                @if ($errors->has('password'))
                    <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-muted">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
                @if ($errors->has('password_confirmation'))
                    <div class="text-danger small mt-1">{{ $errors->first('password_confirmation') }}</div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-3">Create Account</button>

            <div class="text-center">
                <a class="small text-decoration-none" href="{{ route('login') }}">Already have an account? Login</a>
            </div>
        </form>
    </div>

</body>
</html>
