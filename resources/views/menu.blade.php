<x-app-layout>
    <div class="min-h-screen bg-[#fff4dd]">
        <div class="py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
             
                <div class="bg-gradient-to-r from-[#ffe8c2] to-[#ffe0b5] rounded-3xl shadow-sm border border-[#f2cda1] p-8 flex flex-col md:flex-row justify-between gap-6">
                    <div>
                        <p class="text-xs tracking-[0.25em] text-[#b37235] uppercase mb-3">
                            EVIE'S COFFEE SHOP
                        </p>
                        <h1 class="text-3xl md:text-4xl font-extrabold tracking-wide text-[#5b3415]">
                            Coffee Shop Menu
                        </h1>
                        <p class="mt-2 text-sm md:text-base text-[#7a4c25] max-w-xl">
                            Pick your coffee, tea or dessert for today. Warm drinks, sweet pastries and a quiet corner just for you.
                        </p>
                    </div>

                    <div class="max-w-sm text-xs md:text-sm text-[#7a4c25]">
                        <h2 class="font-semibold mb-1">
                            Specialty beans · Fresh bakes every day
                        </h2>
                        <p>
                            Our espresso beans are lightly roasted in small batches for a smooth taste,
                            and all desserts are baked in-house every morning. Every cup and every bite
                            is made to be gentle, comforting and a little bit sweet.
                        </p>
                    </div>
                </div>

                {{-- 筛选 + 搜索 + 排序 --}}
                <div class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    {{-- 分类按钮 --}}
                    <div class="flex flex-wrap gap-3">
                        @foreach($categories as $category)
                            @php
                                $isActive = ($activeCategory === $category);
                                // 构造当前按钮的链接（保留搜索和排序）
                                $query = [
                                    'category' => $category === 'All' ? null : $category,
                                    'sort'     => $activeSort,
                                    'search'   => $search,
                                ];
                            @endphp
                            <a
                                href="{{ route('menu', $query) }}"
                                class="px-4 py-2 rounded-full text-sm font-medium transition
                                    {{ $isActive
                                        ? 'bg-[#5b3415] text-[#fff7ea] shadow-sm'
                                        : 'bg-[#ffe8cc] text-[#5b3415] hover:bg-[#ffd9aa]' }}"
                            >
                                {{ $category }}
                            </a>
                        @endforeach
                    </div>

                    {{-- 搜索 + 排序 --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
                        {{-- 搜索框 --}}
                        <form method="GET" action="{{ route('menu') }}" class="flex-1">
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                            <input type="hidden" name="sort" value="{{ $activeSort }}">

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search drinks or desserts..."
                                class="w-full rounded-full border border-[#f0cfa3] bg-[#fffaf1] px-4 py-2 text-sm text-[#5b3415]
                                       focus:outline-none focus:ring-2 focus:ring-[#c07a33] focus:border-[#c07a33]"
                            >
                        </form>

                        {{-- 排序下拉框 --}}
                        <form method="GET" action="{{ route('menu') }}" class="flex items-center gap-2">
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                            <input type="hidden" name="search" value="{{ $search }}">

                            <span class="text-xs text-[#a06a32]">Sort by</span>
                            <select
                                name="sort"
                                onchange="this.form.submit()"
                                class="border border-[#f0cfa3] rounded-full text-sm px-3 py-2 bg-[#fffaf1] text-[#5b3415]
                                       focus:outline-none focus:ring-2 focus:ring-[#c07a33]"
                            >
                                <option value="recommended" {{ $activeSort === 'recommended' ? 'selected' : '' }}>Recommended</option>
                                <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </form>
                    </div>
                </div>

              
                @php
                    $sectionCategories = ['Coffee', 'Tea', 'Dessert'];
                    if ($activeCategory !== 'All') {
                        $sectionCategories = [$activeCategory];
                    }
                @endphp

                @foreach($sectionCategories as $category)
                    @php
                        $categoryProducts = $products->where('category', $category);
                    @endphp

                    @if($categoryProducts->isNotEmpty())
                        <section class="space-y-4">
                            <h2 class="text-sm font-semibold text-[#b37235] tracking-[0.25em]">
                                {{ strtoupper($category) }}
                            </h2>

                            <div class="grid gap-5 md:grid-cols-3">
                                @foreach($categoryProducts as $product)
                                    <article class="group bg-[#fffaf2] rounded-3xl shadow-sm border border-[#f3d4aa] p-5 flex flex-col justify-between">
                                        <div>
                                            @php
                                              
                                                $slugFile = \Illuminate\Support\Str::slug($product->name) . '.jpg';

                                               
                                                $fallbackImageMap = [
                                                    'Caramel Macchiato' => 'macchiato.jpg',
                                                    'Cookie'            => 'cookies.jpg',
                                                    'Earl Grey Tea'     => 'earl-grey.jpg',
                                                ];

                                                $imageFile = $fallbackImageMap[$product->name] ?? $slugFile;
                                                $imagePath = public_path('images/menu/' . $imageFile);
                                            @endphp

                                            <div class="mb-4 h-48 md:h-56 rounded-3xl overflow-hidden bg-[#f7e3c5] flex items-center justify-center">
                                                @if(file_exists($imagePath))
                                                    <img
                                                        src="{{ asset('images/menu/' . $imageFile) }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                                    >
                                                @else
                                                    <span class="text-sm text-[#b07d45]">
                                                        Photo coming soon
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-xs font-semibold tracking-[0.2em] text-[#c47a2c] mb-2">
                                                {{ strtoupper($category) }}
                                            </p>
                                            <h3 class="text-lg font-semibold text-[#5b3415]">
                                                {{ $product->name }}
                                            </h3>
                                            <p class="mt-2 text-sm text-[#8b5a2e] leading-relaxed">
                                                {{ $product->description }}
                                            </p>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="text-base font-semibold text-[#5b3415]">
                                                £{{ number_format($product->price, 2) }}
                                            </div>
                                            <a
                                                href="{{ route('products.show', $product->id) }}"
                                                class="px-4 py-2 text-sm font-medium rounded-full border border-[#f0cfa3]
                                                       text-[#5b3415] bg-[#fff7ea]
                                                       hover:border-[#c07a33] hover:text-[#c07a33] hover:bg-[#ffe8cc]
                                                       transition"
                                            >
                                                View details
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>