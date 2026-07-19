<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str; // YE LINE ZARURI HAI BLADE KE LIYE

class HomeController extends Controller
{
    public function index()
    {
        // BACKEND: Unlimited Categories Array
        $categories = [
            'Electronics',
            'Fashion',
            'Grocery',
            'Mobile',
            'Laptop',
            'Accessories',
            'Furniture',
            'Books',
            'Beauty',
            'Toys',
            'Home Appliances',
            'Sports',
            'Health',
            'Kitchen',
            'Automobile'
        ];

        $brands = ['Apple', 'Samsung', 'Nike', 'Sony', 'LG'];

        return view('home', compact('categories', 'brands'));
    }
}
