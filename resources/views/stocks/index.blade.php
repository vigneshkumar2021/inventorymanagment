<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Control Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f3f5;
            font-weight: bold;
            padding: 15px 20px;
        }
        .price-text {
            color: #4c6ef5;
            font-weight: 800;
        }
        .stock-tag {
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 600;
        }
        .tag-low { background-color: #fff5f5; color: #fa5252; }
        .tag-medium { background-color: #fff9db; color: #fab005; }
        .tag-high { background-color: #ebfbee; color: #40c057; }
        
        .table-simple {
            font-size: 0.9rem;
            background: #fff;
        }
        .btn-simple {
            border-radius: 6px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">StockMaster</a>
            <div class="ms-auto d-flex align-items-center">
                <!-- VIEW STOCK BUTTON -->
                <a href="/api/products" class="btn btn-primary btn-simple me-3">View Stock (API JSON)</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-simple">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Left Side: Forms -->
            <div class="col-lg-4">
                
                <!-- Add Product -->
                <div class="card" id="add-product-section">
                    <div class="card-header text-success">Add New Product</div>
                    <div class="card-body">
                        <form action="/products" method="POST">
                            @csrf
                            <input type="text" name="name" required placeholder="Product Name" class="form-control mb-3">
                            <input type="number" name="base_price" step="0.01" required placeholder="Base Price" class="form-control mb-3">
                            <button type="submit" class="btn btn-success w-100">Save Product</button>
                        </form>
                    </div>
                </div>

                <!-- Edit Product (Hidden) -->
                <div class="card d-none" id="edit-product-section">
                    <div class="card-header text-primary d-flex justify-content-between">
                        <span>Edit Product</span>
                        <button type="button" class="btn-close" style="font-size: 0.7rem;" onclick="hideEdit()"></button>
                    </div>
                    <div class="card-body">
                        <form id="edit-form" method="POST">
                            @csrf
                            @method('post')
                            <input type="text" name="name" id="edit-name" required class="form-control mb-3">
                            <input type="number" name="base_price" id="edit-price" step="0.01" required class="form-control mb-3">
                            <button type="submit" class="btn btn-primary w-100">Update Data</button>
                        </form>
                    </div>
                </div>

                <!-- Update Stock -->
                <div class="card">
                    <div class="card-header text-info">Update Stock Level</div>
                    <div class="card-body">
                        <form action="{{ route('stocks.store') }}" method="POST">
                            @csrf
                            <select name="product_id" id="stock-product-id" required class="form-select mb-3">
                                <option value="" disabled selected>Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                            <select name="warehouse_id" required class="form-select mb-3">
                                <option value="" disabled selected>Warehouse</option>
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="number" name="quantity" required min="0" placeholder="Qty" class="form-control">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="expires_at" required class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-info w-100 text-white">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Side: List -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">Current Inventory</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-simple mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Total Stock</th>
                                        <th>Market Price</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $product->name }}</div>
                                                <div class="text-muted small">Base: ${{ number_format($product->base_price, 2) }}</div>
                                            </td>
                                            <td>
                                                <span class="stock-tag {{ $product->total_stock < 10 ? 'tag-low' : ($product->total_stock <= 50 ? 'tag-medium' : 'tag-high') }}">
                                                    {{ $product->total_stock }} items
                                                </span>
                                            </td>
                                            <td class="price-text">${{ number_format($product->dynamic_price, 2) }}</td>
                                            <td class="text-end">
                                                <button onclick="showEdit('{{ $product->id }}', '{{ $product->name }}', '{{ $product->base_price }}')" class="btn btn-sm btn-outline-primary py-0 px-2 me-1">Edit</button>
                                                <button onclick="setRefill('{{ $product->id }}')" class="btn btn-sm btn-outline-info py-0 px-2 me-1">+ Stock</button>
                                                <form action="/products/{{ $product->id }}/delete" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Del</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <p class="text-center text-muted small mt-3">Showing all active products in database.</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showEdit(id, name, price) {
            document.getElementById('add-product-section').classList.add('d-none');
            document.getElementById('edit-product-section').classList.remove('d-none');
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-price').value = price;
            document.getElementById('edit-form').action = `/products/${id}`;
        }

        function hideEdit() {
            document.getElementById('edit-product-section').classList.add('d-none');
            document.getElementById('add-product-section').classList.remove('d-none');
        }

        function setRefill(id) {
            document.getElementById('stock-product-id').value = id;
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    </script>
</body>
</html>
