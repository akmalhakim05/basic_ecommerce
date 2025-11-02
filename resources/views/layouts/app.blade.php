<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce Dashboard')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            border-radius: 12px;
        }
        footer {
            margin-top: 40px;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Basic E-Commerce</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(session('admin'))
                        <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link">Products</a></li>
                        <li class="nav-item"><a href="{{ route('customers.index') }}" class="nav-link">Customers</a></li>
                        <li class="nav-item"><a href="{{ route('orders.index') }}" class="nav-link">Orders</a></li>
                        <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link text-danger">Logout</a></li>
                    @elseif(session('customer'))
                        <li class="nav-item"><a href="{{ route('customer.dashboard') }}" class="nav-link">Shop</a></li>
                        <li class="nav-item"><a href="{{ route('cart.view') }}" class="nav-link">Cart</a></li>
                        <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link text-danger">Logout</a></li>
                    @else
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; {{ date('Y') }} Basic E-Commerce System. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
