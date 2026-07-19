<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopBazaar - Online Shopping')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    {{-- BACKEND: Icons ke liye --}}
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50">

    {{-- FRONTEND: TOP BAR --}}
    <div class="bg-gray-900 text-white text-sm">
        <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between">
            <div class="flex gap-4">
                <span>📞 Customer Support: +91 9876543210</span>
            </div>
            <div class="flex gap-4">
                <a href="#" class="hover:underline">Order Tracking</a>
                <select class="bg-gray-900 border-none focus:outline-none">
                    <option>EN</option><option>HI</option>
                </select>
                <select class="bg-gray-900 border-none focus:outline-none">
                    <option>INR ₹</option><option>USD $</option>
                </select>
            </div>
        </div>
    </div>

    {{-- FRONTEND: MAIN HEADER --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">

                {{-- 1. LOGO --}}
                <a href="/" class="text-3xl font-bold text-orange-600">🛒 ShopBazaar</a>

                {{-- 2. SEARCH BAR --}}
                <div class="hidden md:flex flex-1 mx-8">
                    <form action="/search" method="GET" class="w-full flex">
                        <input type="text" name="q" placeholder="Search for products..."
                        class="w-full border-2 border-orange-600 rounded-l-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <button class="bg-orange-600 text-white px-6 rounded-r-lg font-bold hover:bg-orange-700">Search</button>
                    </form>
                </div>

                {{-- 3. RIGHT ICONS --}}
                <div class="flex items-center gap-6">
                    @auth
                    {{-- User Profile --}}
                    <div class="relative group">
                        <button class="flex flex-col items-center text-xs">
                            <i data-lucide="user" class="w-6 h-6"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </button>
                        {{-- BACKEND: Dropdown --}}
                        <div class="absolute right-0 top-10 w-40 bg-white shadow-lg rounded hidden group-hover:block z-50">
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">My Profile</a>
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">My Orders</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold hover:text-orange-600">Login/Register</a>
                    @endauth

                    {{-- Compare --}}
                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="git-compare" class="w-6 h-6"></i>
                        <span>Compare</span>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>

                    {{-- Wishlist --}}
                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="heart" class="w-6 h-6"></i>
                        <span>Wishlist</span>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>

                    {{-- Cart --}}
                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                        <span>Cart</span>
                        <span class="absolute -top-1 -right-1 bg-orange-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- FRONTEND: NAVIGATION MENU --}}
        <div class="bg-orange-600">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center">

                    {{-- CATEGORY DROPDOWN --}}
                    <div class="relative group">
                        <button class="bg-orange-700 text-white px-6 py-3 font-bold flex items-center gap-2">
                            <i data-lucide="menu" class="w-5 h-5"></i> All Categories
                        </button>
                        <div class="absolute left-0 top-full w-64 bg-white shadow-xl hidden group-hover:block z-50 max-h-96 overflow-y-auto">
                            {{-- SAFE CHECK: Agar categories variable mile aur usme data ho tabhi loop chale --}}
                            @if(isset($categories) && count($categories) > 0)
                                @foreach($categories as $category)
                                <a href="/category/{{ Str::slug($category) }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    {{ $category }}
                                </a>
                                @endforeach
                            @else
                                <span class="block px-4 py-2 text-gray-400 italic">No Categories Available</span>
                            @endif
                        </div>
                    </div>

                    {{-- MAIN NAVIGATION MENU --}}
                    <ul class="hidden md:flex text-white font-semibold">
                        <li><a href="/" class="px-4 py-3 hover:bg-orange-700 block">Home</a></li>
                        <li><a href="/shop" class="px-4 py-3 hover:bg-orange-700 block">Shop</a></li>
                        <li><a href="/categories" class="px-4 py-3 hover:bg-orange-700 block">Categories</a></li>
                        <li><a href="/brands" class="px-4 py-3 hover:bg-orange-700 block">Brands</a></li>
                        <li><a href="/offers" class="px-4 py-3 hover:bg-orange-700 block">Offers</a></li>
                        <li><a href="/new-arrivals" class="px-4 py-3 hover:bg-orange-700 block">New Arrivals</a></li>
                        <li><a href="/best-sellers" class="px-4 py-3 hover:bg-orange-700 block">Best Sellers</a></li>
                        <li><a href="/blogs" class="px-4 py-3 hover:bg-orange-700 block">Blogs</a></li>
                        <li><a href="/contact" class="px-4 py-3 hover:bg-orange-700 block">Contact Us</a></li>
                        <li><a href="/about" class="px-4 py-3 hover:bg-orange-700 block">About Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    {{-- FRONTEND: MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FRONTEND: FOOTER --}}
    <footer class="bg-gray-900 text-white mt-10">
        <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <h3 class="font-bold mb-3">Shop</h3>
                <p>Categories</p><p>Brands</p><p>Offers</p>
            </div>
            <div>
                <h3 class="font-bold mb-3">Help</h3>
                <p>Contact</p><p>FAQ</p><p>Returns</p>
            </div>
            <div>
                <h3 class="font-bold mb-3">Social Media</h3>
                <div class="flex gap-3">
                    <a href="#">FB</a><a href="#">IG</a><a href="#">YT</a>
                </div>
            </div>
            <div>
                <h3 class="font-bold mb-3">Download App</h3>
                <p class="text-sm">Get our app on Play Store</p>
            </div>
        </div>
        <p class="text-center py-4 border-t border-gray-700">© 2026 ShopBazaar</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script> lucide.createIcons(); </script>
</body>
</html>
