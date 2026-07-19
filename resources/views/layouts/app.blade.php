<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopBazaar - Online Shopping')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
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

                {{-- 2. SEARCH BAR WITH SMART FEATURES --}}
                <div class="hidden md:flex flex-1 mx-8 relative">
                    <form action="/search" method="GET" id="searchForm" class="w-full flex">
                        <div class="w-full relative">
                            <input
                                type="text"
                                name="q"
                                id="searchInput"
                                placeholder="Search for products, brands and more..."
                                class="w-full border-2 border-orange-600 rounded-l-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                autocomplete="off"
                            >
                            {{-- SEARCH SUGGESTIONS DROPDOWN --}}
                            <div id="searchDropdown" class="absolute top-12 w-full bg-white shadow-2xl rounded-lg hidden z-50 border">

                                {{-- POPULAR SEARCHES --}}
                                <div class="p-3 border-b">
                                    <p class="text-xs font-bold text-gray-500 mb-2">🔥 POPULAR SEARCHES</p>
                                    <div class="flex gap-2 flex-wrap">
                                        <span class="popular-tag bg-gray-100 px-3 py-1 rounded-full text-sm cursor-pointer hover:bg-orange-100">iPhone 15</span>
                                        <span class="popular-tag bg-gray-100 px-3 py-1 rounded-full text-sm cursor-pointer hover:bg-orange-100">Laptop</span>
                                        <span class="popular-tag bg-gray-100 px-3 py-1 rounded-full text-sm cursor-pointer hover:bg-orange-100">Shoes</span>
                                        <span class="popular-tag bg-gray-100 px-3 py-1 rounded-full text-sm cursor-pointer hover:bg-orange-100">Watch</span>
                                    </div>
                                </div>

                                {{-- AUTO COMPLETE RESULTS --}}
                                <div id="suggestionsList" class="p-2 max-h-60 overflow-y-auto">
                                    {{-- JS se aayega --}}
                                </div>

                                {{-- RECENT SEARCHES --}}
                                <div class="p-3 border-t">
                                    <p class="text-xs font-bold text-gray-500 mb-2">🕒 RECENT SEARCHES</p>
                                    <div id="recentSearches" class="space-y-1">
                                        {{-- LocalStorage se aayega --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- VOICE SEARCH BUTTON --}}
                        <button type="button" id="voiceBtn" class="px-3 border-y-2 border-orange-600 bg-white hover:bg-gray-100">
                            <i data-lucide="mic" class="w-5 h-5 text-gray-600"></i>
                        </button>
                        <button class="bg-orange-600 text-white px-6 rounded-r-lg font-bold hover:bg-orange-700">Search</button>
                    </form>
                </div>

                {{-- 3. RIGHT ICONS --}}
                <div class="flex items-center gap-6">
                    @auth
                    <div class="relative group">
                        <button class="flex flex-col items-center text-xs">
                            <i data-lucide="user" class="w-6 h-6"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </button>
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

                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="git-compare" class="w-6 h-6"></i><span>Compare</span>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>

                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="heart" class="w-6 h-6"></i><span>Wishlist</span>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>

                    <a href="#" class="flex flex-col items-center text-xs relative hover:text-orange-600">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i><span>Cart</span>
                        <span class="absolute -top-1 -right-1 bg-orange-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">0</span>
                    </a>
                    <span class="absolute -top-1 -right-1 bg-orange-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
    {{ count(session('cart', [])) }}
</span>
                </div>
            </div>
        </div>

        {{-- FRONTEND: NAVIGATION MENU --}}
        <div class="bg-orange-600">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center">
                    <div class="relative group">
                        <button class="bg-orange-700 text-white px-6 py-3 font-bold flex items-center gap-2">
                            <i data-lucide="menu" class="w-5 h-5"></i> All Categories
                        </button>
                        <div class="absolute left-0 top-full w-64 bg-white shadow-xl hidden group-hover:block z-50 max-h-96 overflow-y-auto">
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

    <main>
        @yield('content')
    </main>

    {{-- FRONTEND: FOOTER --}}
    <footer class="bg-gray-900 text-white mt-10">
        <div class="max-w-7xl mx-auto px-4 py-10 grid-cols-2 md:grid-cols-4 gap-6">
            <div><h3 class="font-bold mb-3">Shop</h3><p>Categories</p><p>Brands</p><p>Offers</p></div>
            <div><h3 class="font-bold mb-3">Help</h3><p>Contact</p><p>FAQ</p><p>Returns</p></div>
            <div><h3 class="font-bold mb-3">Social Media</h3><div class="flex gap-3"><a href="#">FB</a><a href="#">IG</a><a href="#">YT</a></div></div>
            <div><h3 class="font-bold mb-3">Download App</h3><p class="text-sm">Get our app on Play Store</p></div>
        </div>
        <p class="text-center py-4 border-t border-gray-700">© 2026 ShopBazaar</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script> lucide.createIcons(); </script>

    {{-- SEARCH JS: SMART + VOICE + AUTOCOMPLETE --}}
    <script>
    const searchInput = document.getElementById('searchInput');
    const dropdown = document.getElementById('searchDropdown');
    const suggestionsList = document.getElementById('suggestionsList');
    const voiceBtn = document.getElementById('voiceBtn');
    const searchForm = document.getElementById('searchForm');

    // DUMMY DATA - Baad me DB se aayega
    const allProducts = [
        'iPhone 15 Pro Max', 'iPhone 14', 'Samsung Galaxy S24', 'OnePlus 12',
        'MacBook Air M2', 'Dell Laptop', 'Nike Shoes', 'Adidas Tshirt',
        'Sony Headphones', 'Boat Earbuds', 'Smart Watch', 'Bluetooth Speaker'
    ];

    // 1. AUTO COMPLETE + SMART SEARCH
    searchInput.addEventListener('input', function() {
        let query = this.value.toLowerCase();
        dropdown.classList.remove('hidden');

        if(query.length > 1) {
            let filtered = allProducts.filter(p => p.toLowerCase().includes(query));
            suggestionsList.innerHTML = '';
            filtered.slice(0,5).forEach(item => {
                suggestionsList.innerHTML += `<div class="suggestion-item p-2 hover:bg-orange-50 cursor-pointer flex items-center gap-2">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i> ${item}
                </div>`;
            });
            lucide.createIcons();
        } else {
            suggestionsList.innerHTML = '';
        }
    });

    // Click on suggestion
    suggestionsList.addEventListener('click', (e) => {
        if(e.target.closest('.suggestion-item')) {
            searchInput.value = e.target.closest('.suggestion-item').innerText.trim();
            saveRecentSearch(searchInput.value);
            searchForm.submit();
        }
    });

    // Popular tags click
    document.querySelectorAll('.popular-tag').forEach(tag => {
        tag.addEventListener('click', () => {
            searchInput.value = tag.innerText;
            saveRecentSearch(tag.innerText);
            searchForm.submit();
        });
    });

    // Click bahar to band
    document.addEventListener('click', (e) => {
        if(!e.target.closest('.relative')) dropdown.classList.add('hidden');
    });
    searchInput.addEventListener('focus', () => dropdown.classList.remove('hidden'));

    // 2. VOICE SEARCH
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if(SpeechRecognition) {
        const recognition = new SpeechRecognition();
        recognition.lang = 'en-IN';

        voiceBtn.addEventListener('click', () => {
            recognition.start();
            voiceBtn.classList.add('text-red-600');
        });

        recognition.onresult = (event) => {
            let voiceText = event.results[0][0].transcript;
            searchInput.value = voiceText;
            voiceBtn.classList.remove('text-red-600');
            saveRecentSearch(voiceText);
            searchForm.submit();
        };
        recognition.onend = () => voiceBtn.classList.remove('text-red-600');
    } else {
        voiceBtn.style.display = 'none';
    }

    // 3. RECENT SEARCHES - LocalStorage
    function saveRecentSearch(term) {
        if(!term) return;
        let recent = JSON.parse(localStorage.getItem('recentSearches')) || [];
        recent = [term,...recent.filter(t => t!= term)].slice(0,5);
        localStorage.setItem('recentSearches', JSON.stringify(recent));
        loadRecentSearches();
    }

    function loadRecentSearches() {
        let recent = JSON.parse(localStorage.getItem('recentSearches')) || [];
        let html = '';
        recent.forEach(t => {
            html += `<p class="recent-item p-1 hover:bg-gray-100 cursor-pointer text-sm flex items-center gap-2">
                <i data-lucide="clock" class="w-3 h-3"></i> ${t}
            </p>`;
        });
        document.getElementById('recentSearches').innerHTML = html || '<p class="text-xs text-gray-400">No recent searches</p>';
        lucide.createIcons();
    }
    loadRecentSearches();

    // Recent click
    document.getElementById('recentSearches').addEventListener('click', (e) => {
        if(e.target.closest('.recent-item')) {
            searchInput.value = e.target.closest('.recent-item').innerText.trim();
            searchForm.submit();
        }
    });

    // Form submit pe save
    searchForm.addEventListener('submit', () => {
        saveRecentSearch(searchInput.value);
    });
    </script>

</body>
</html>
