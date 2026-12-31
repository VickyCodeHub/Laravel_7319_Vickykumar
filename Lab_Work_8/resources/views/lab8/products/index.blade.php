<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lab 8 - Pagination and Laravel Mix</title>
<link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
<header class="topbar"><div class="container nav"><strong>Laravel Lab 8</strong><span>Pagination + Laravel Mix</span></div></header>
<main class="container page">
<div class="heading"><div><small>PRACTICAL IMPLEMENTATION</small><h1>Product List</h1><p>Five products are displayed on each page.</p></div>
<div class="total"><b>{{ $products->total() }}</b><span>Total Products</span></div></div>
<section class="panel">
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Product Name</th><th>Category</th><th>Price</th></tr></thead><tbody>
@forelse ($products as $product)
<tr><td>{{ $product->id }}</td><td><b>{{ $product->name }}</b></td><td>{{ $product->category }}</td><td>₹{{ number_format((float)$product->price, 2) }}</td></tr>
@empty
<tr><td colspan="4" class="empty">No products found. Run the seeder command in README.</td></tr>
@endforelse
</tbody></table></div>
<div class="pagination"><p>Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</p>{{ $products->links() }}</div>
</section>
<p class="note">CSS and JavaScript are compiled using Laravel Mix.</p>
</main>
<script src="{{ mix('js/app.js') }}"></script>
</body></html>
