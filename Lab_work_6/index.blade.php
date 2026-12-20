@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Product List</h1>
            <p class="text-secondary mb-0">Products fetched from DummyJSON API using GET request.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add New Product</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (!empty($apiError))
        <div class="alert alert-danger">{{ $apiError }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            @if (count($products))
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>{{ $product['id'] ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $product['title'] ?? 'Untitled' }}</td>
                                    <td><span class="badge text-bg-light">{{ $product['category'] ?? '-' }}</span></td>
                                    <td>${{ number_format((float) ($product['price'] ?? 0), 2) }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($product['description'] ?? '', 75) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-secondary mb-0">No products are available right now.</p>
            @endif
        </div>
    </div>
@endsection
