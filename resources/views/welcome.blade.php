<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockMaster - Simple Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: sans-serif; }
        .hero { padding: 100px 0; background: white; border-bottom: 2px solid #e9ecef; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">StockMaster</a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/stocks') }}" class="btn btn-outline-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Master Your Inventory</h1>
            <p class="lead mb-5 text-muted">A simple, standard way to track products, warehouses, and dynamic pricing rules.</p>
            <div>
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">Get Started</a>
                <a href="{{ url('/api/products') }}" class="btn btn-link text-secondary">Explore API Data</a>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white border rounded">
                    <h5 class="fw-bold">Dynamic Pricing</h5>
                    <p class="small text-muted">Automatically calculate market value based on stock health.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white border rounded">
                    <h5 class="fw-bold">Multi-Warehouse</h5>
                    <p class="small text-muted">Manage inventory across multiple locations with ease.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white border rounded">
                    <h5 class="fw-bold">JSON API</h5>
                    <p class="small text-muted">Built with a powerful API first architecture.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
