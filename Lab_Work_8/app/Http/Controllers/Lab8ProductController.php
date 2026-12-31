<?php
namespace App\\Http\\Controllers;
use App\\Models\\LabProduct;
class Lab8ProductController extends Controller {
    public function index() {
        $products = LabProduct::latest()->paginate(5)->withQueryString();
        return view('lab8.products.index', compact('products'));
    }
}
