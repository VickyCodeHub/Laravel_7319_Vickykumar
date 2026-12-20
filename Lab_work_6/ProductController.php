<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    private string $apiUrl = 'https://dummyjson.com/products';

    public function index()
    {
        try {
            $response = Http::timeout(15)->get($this->apiUrl);

            if (!$response->successful()) {
                return view('products.index', [
                    'products' => [],
                    'apiError' => 'Unable to fetch products. API returned status: ' . $response->status(),
                ]);
            }

            $products = $response->json('products', []);

            // DummyJSON does not permanently save POST data.
            // Show the latest created product from this browser session for demo purposes.
            $createdProduct = session('created_product');
            if ($createdProduct) {
                array_unshift($products, $createdProduct);
            }

            return view('products.index', [
                'products' => $products,
                'apiError' => null,
            ]);
        } catch (\Throwable $e) {
            return view('products.index', [
                'products' => [],
                'apiError' => 'API connection failed. Please check your internet connection.',
            ]);
        }
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:500'],
            'category' => ['required', 'string', 'max:80'],
        ]);

        try {
            $response = Http::timeout(15)->post($this->apiUrl . '/add', $validated);

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with('error', 'Product could not be added. API status: ' . $response->status());
            }

            // Store the returned demo product in session so it appears on the listing page.
            session(['created_product' => $response->json()]);

            return redirect()
                ->route('products.index')
                ->with('success', 'Product sent to API successfully!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'API connection failed. Please try again.');
        }
    }
}
