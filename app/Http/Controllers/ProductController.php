<?php

namespace App\Http\Controllers;

use App\Models\Product; // Make sure you have the Product model
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Fetch all products from the database
        $products = Product::all();
        return view('products.index', compact('products')); // This points to resources/views/products/index.blade.php
    }
}

