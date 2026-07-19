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
    public function product($slug)
{
    // BACKEND: Dummy Product Data. Baad me DB se aayega
    $product = [
        'name' => 'Apple iPhone 15 Pro Max 256GB',
        'slug' => $slug,
        'sku' => 'APL-IP15PM-256-BLK',
        'barcode' => '1234567890123',
        'category' => 'Mobile',
        'brand' => 'Apple',
        'price' => 159900,
        'discount' => 10,
        'offer_price' => 143910,
        'tax' => '18% GST',
        'stock_status' => 'In Stock',
        'quantity' => 25,
        'description' => 'The iPhone 15 Pro Max features a titanium design, A17 Pro chip, and the most powerful iPhone camera system ever.',
        'specifications' => [
            'Display' => '6.7-inch Super Retina XDR',
            'Chip' => 'A17 Pro',
            'Storage' => '256GB',
            'Camera' => '48MP Main + 12MP Ultra Wide',
            'Battery' => 'Up to 29 hours video playback'
        ],
        'features' => ['Titanium Design', 'Action Button', 'USB-C', 'IP68 Water Resistant'],
        'warranty' => '1 Year Apple Warranty',
        'shipping' => 'Free Delivery in 2-3 Days',
        'return_policy' => '10 Days Easy Return & Replacement',
        'images' => [
            'https://via.placeholder.com/600x600/000000/FFFFFF?text=iPhone+Front',
            'https://via.placeholder.com/600x600/333333/FFFFFF?text=iPhone+Back',
            'https://via.placeholder.com/600x600/555/FFFFFF?text=iPhone+Side',
            'https://via.placeholder.com/600x600/777777/FFFFFF?text=iPhone+Box'
        ],
        'video' => 'https://www.youtube.com/embed/kYxrtdyLh3M', // Dummy YT Video
        'ratings' => 4.8,
        'reviews_count' => 1250,
        'faqs' => [
            ['q' => 'Is this phone original?', 'a' => 'Yes 100% Original with Bill'],
            ['q' => 'Does it have charger?', 'a' => 'No, Only Cable in Box']
        ]
    ];

    return view('product.show', compact('product'));
}
public function showProduct($slug)

    // Aapka code...

{
    $product = [
        'name' => 'Apple iPhone 15 Pro Max 256GB',
        'slug' => $slug,
        'sku' => 'APL-IP15PM-256-BLK',
        'barcode' => '1234567890123',
        'category' => 'Mobile',
        'brand' => 'Apple',
        'price' => 159900,
        'discount' => 10,
        'offer_price' => 143910,
        'tax' => '18% GST',
        'stock_status' => 'In Stock',
        'quantity' => 25,
        'description' => 'The iPhone 15 Pro Max features a titanium design, A17 Pro chip, and the most powerful iPhone camera system ever.',

        // NAYA: PRODUCT VARIANTS
        'variants' => [
            'Color' => ['Black Titanium', 'White Titanium', 'Blue Titanium', 'Natural Titanium'],
            'Storage' => ['128GB', '256GB', '512GB', '1TB'],
            'RAM' => ['8GB'], // iPhone me fixed
            'Material' => ['Titanium'],
            'Style' => ['Pro Max'],
            'Weight' => ['221 grams'],
            'Pack Size' => ['1 Unit'],
            'Size' => ['6.7 inch']
        ],
        'selected_variant' => [ // Default jo select ho
            'Color' => 'Black Titanium',
            'Storage' => '256GB'
        ],

        'specifications' => [
            'Display' => '6.7-inch Super Retina XDR',
            'Chip' => 'A17 Pro',
            'Storage' => '256GB',
            'Camera' => '48MP Main + 12MP Ultra Wide',
            'Battery' => 'Up to 29 hours video playback'
        ],
        'features' => ['Titanium Design', 'Action Button', 'USB-C', 'IP68 Water Resistant'],
        'warranty' => '1 Year Apple Warranty',
        'shipping' => 'Free Delivery in 2-3 Days',
        'return_policy' => '10 Days Easy Return & Replacement',
        'images' => [
            'https://via.placeholder.com/600x600/000000/FFFFFF?text=iPhone+Black',
            'https://via.placeholder.com/600x600/FFFFFF/000?text=iPhone+White',
            'https://via.placeholder.com/600x600/0000FF/FFFFFF?text=iPhone+Blue',
        ],
        'video' => 'https://www.youtube.com/embed/kYxrtdyLh3M',
        'ratings' => 4.8,
        'reviews_count' => 1250,
        'faqs' => [
            ['q' => 'Is this phone original?', 'a' => 'Yes 100% Original with Bill'],
            ['q' => 'Does it have charger?', 'a' => 'No, Only Cable in Box']
        ]
    ];

    return view('product.show', compact('product'));
}
}
