<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">Laravel Product Manager</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('products.index') }}">All Products</a>
                <a class="nav-link" href="{{ route('products.create') }}">Add Product</a>
            </div>
        </div>
    </div>
</nav>
