<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str; // YE LINE ZARURI HAI BLADE KE LIYE
// use Illuminate\Http\Request;
use App\Models\Category; // ye upar likhna hai

$categories = Category::all(); // saari category DB se
$products = Product::with('images')->get(); // product + image dono ek saath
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
public function category($slug)
{
    // BACKEND: Dummy Filter Data
    $category_name = ucfirst(str_replace('-', ' ', $slug));

    $filters = [
        'brands' => ['Apple', 'Samsung', 'OnePlus', 'Vivo', 'Oppo'],
        'price_ranges' => ['Under ₹10,000', '₹10,000 - ₹25,000', '₹25,000 - ₹50,000', 'Above ₹50,000'],
        'colors' => ['Black', 'White', 'Blue', 'Red', 'Green'],
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
        'ratings' => [4, 3, 2, 1],
        'discounts' => ['10% or more', '25% or more', '50% or more', '70% or more']
    ];

    // Dummy 12 Products
    $products = [];
    for($i=1; $i<=12; $i++) {
        $products[] = [
            'name' => $category_name . ' Product ' . $i,
            'slug' => 'product-'.$i,
            'price' => rand(999, 50000),
            'offer_price' => rand(499, 45000),
            'discount' => rand(5, 70),
            'brand' => $filters['brands'][array_rand($filters['brands'])],
            'rating' => rand(30, 50) / 10,
            'image' => 'https://via.placeholder.com/200x200/FFA500/FFFFFF?text='.$category_name.$i,
            'is_new' => $i <= 3,
            'is_bestseller' => $i <= 2,
            'in_stock' => $i % 3 != 0
        ];
    }

    return view('category.show', compact('category_name', 'filters', 'products'));
}
public function search(Request $request)
{
    $query = $request->q;
    // Dummy: Baad me DB me LIKE query lagayenge
    $results = ['iPhone 15', 'iPhone 14', 'Samsung S24'];

    return view('search.results', compact('query', 'results'));
}


public function addToCart(Request $request, $id)
{
    $product = [
        'id' => $id,
        'name' => 'Product '.$id,
        'price' => 999,
        'offer_price' => 799,
        'image' => 'https://via.placeholder.com/80',
        'qty' => 1
    ];

    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = $product;
    }

    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Product added to cart!');
}

public function cart()
{
    $cart = session()->get('cart', []);
    $subtotal = 0;
    foreach($cart as $item) {
        $subtotal += $item['offer_price'] * $item['qty'];
    }

    $shipping = $subtotal > 499 ? 0 : 40;
    $gst = $subtotal * 0.18;
    $total = $subtotal + $shipping + $gst;

    return view('cart.index', compact('cart', 'subtotal', 'shipping', 'gst', 'total'));
}

public function updateCart(Request $request, $id)
{
    $cart = session()->get('cart');
    if(isset($cart[$id])) {
        $cart[$id]['qty'] = $request->qty;
        session()->put('cart', $cart);
    }
    return redirect()->route('cart.index');
}

public function removeCart($id)
{
    $cart = session()->get('cart');
    if(isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }
    return redirect()->route('cart.index')->with('success', 'Product removed!');
}
}
