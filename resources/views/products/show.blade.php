<x-app-layout>
    {{-- 整页浅咖啡色背景 --}}
    <div class="min-h-screen bg-[#fff4dd]">
        <div class="py-10">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

                {{-- 返回按钮 --}}
                <div>
                    <a href="{{ route('menu') }}"
                       class="inline-flex items-center text-sm text-[#a36328] hover:text-[#7a4214]">
                        <span class="mr-1">←</span>
                        Back to menu
                    </a>
                </div>

                @php
                    // 分类标签
                    $categoryLabel = strtoupper($product->category);

                    // 按名字写一些更详细的说明
                    $infoMap = [
                        // Coffee
                        'Espresso' => [
                            'origin'   => 'Single-origin beans from Brazil and Colombia, roasted for a smooth and rich shot.',
                            'roast'    => 'Medium roast · 25–30 second extraction for balanced crema and body.',
                            'milk'     => 'Served without milk. You can pair it with a side of cold water.',
                            'allergen' => 'Contains caffeine.',
                        ],
                        'Americano' => [
                            'origin'   => 'House blend espresso topped with hot filtered water.',
                            'roast'    => 'Medium roast · Longer cup with a clean, bright finish.',
                            'milk'     => 'No milk by default. You can add whole, skimmed or oat milk on request.',
                            'allergen' => 'Contains caffeine.',
                        ],
                        'Caffè Latte' => [
                            'origin'   => 'Espresso base with steamed milk from local UK dairy suppliers.',
                            'roast'    => 'Medium roast · Soft milk sweetness, gentle coffee aroma.',
                            'milk'     => 'Default: whole milk. Options: skimmed milk / oat milk.',
                            'allergen' => 'Contains dairy. Contains caffeine.',
                        ],
                        'Cappuccino' => [
                            'origin'   => 'A classic 1:1:1 ratio of espresso, steamed milk and foam.',
                            'roast'    => 'Medium–dark roast · More intense aroma with silky foam.',
                            'milk'     => 'Default: whole milk. Options: skimmed milk / oat milk.',
                            'allergen' => 'Contains dairy. Contains caffeine.',
                        ],
                        'Flat White' => [
                            'origin'   => 'Origin-inspired by Australian cafés, using a double espresso ristretto.',
                            'roast'    => 'Medium roast · Velvety microfoam, stronger coffee flavour.',
                            'milk'     => 'Default: whole milk. Options: skimmed milk / oat milk.',
                            'allergen' => 'Contains dairy. Contains caffeine.',
                        ],
                        'Caramel Macchiato' => [
                            'origin'   => 'Layered espresso drink with vanilla syrup and caramel drizzle.',
                            'roast'    => 'Medium roast · Sweet, dessert-style coffee.',
                            'milk'     => 'Default: whole milk. Options: skimmed milk / oat milk.',
                            'allergen' => 'Contains dairy. Contains caffeine.',
                        ],
                        'Mocha' => [
                            'origin'   => 'Espresso blended with cocoa and steamed milk.',
                            'roast'    => 'Medium roast · Chocolate-forward and comforting.',
                            'milk'     => 'Default: whole milk. Options: skimmed milk / oat milk.',
                            'allergen' => 'Contains dairy. Contains caffeine. Contains cocoa.',
                        ],

                        // Tea
                        'Earl Grey Tea' => [
                            'origin'   => 'Black tea leaves scented with bergamot oil, inspired by classic British afternoon tea.',
                            'roast'    => 'Tea · No roasting. Brewed with freshly boiled water for 3–4 minutes.',
                            'milk'     => 'Optional dash of milk or lemon slice.',
                            'allergen' => 'Contains caffeine.',
                        ],
                        'Jasmine Green Tea' => [
                            'origin'   => 'Chinese green tea infused with jasmine blossoms.',
                            'roast'    => 'Tea · Brewed at lower temperature to keep it gentle and floral.',
                            'milk'     => 'Served without milk.',
                            'allergen' => 'Contains low caffeine.',
                        ],
                        'Sencha Green Tea' => [
                            'origin'   => 'Japanese-style steamed green tea leaves.',
                            'roast'    => 'Tea · Light body with fresh grassy notes.',
                            'milk'     => 'Served without milk.',
                            'allergen' => 'Contains low caffeine.',
                        ],

                        // Desserts
                        'Tiramisu' => [
                            'origin'   => 'Italian-style dessert layered with coffee-soaked ladyfingers and mascarpone cream.',
                            'roast'    => 'Contains a hint of espresso in the sponge.',
                            'milk'     => 'Contains mascarpone and cream.',
                            'allergen' => 'Contains gluten, eggs, dairy. May contain traces of nuts.',
                        ],
                        'Cheesecake' => [
                            'origin'   => 'Baked vanilla cheesecake with a biscuit base and berry sauce.',
                            'roast'    => 'Baked in-house every morning.',
                            'milk'     => 'Contains cream cheese and butter.',
                            'allergen' => 'Contains gluten, eggs, dairy.',
                        ],
                        'Donut' => [
                            'origin'   => 'Soft ring donut with a light sugar glaze.',
                            'roast'    => 'Fried until golden, then cooled before glazing.',
                            'milk'     => 'May contain milk and butter in the dough.',
                            'allergen' => 'Contains gluten, eggs, dairy. Fried in shared oil.',
                        ],
                        'Brownie' => [
                            'origin'   => 'Rich chocolate brownie with a fudgy centre.',
                            'roast'    => 'Baked slightly under to keep the middle soft.',
                            'milk'     => 'Contains butter and chocolate.',
                            'allergen' => 'Contains gluten, eggs, dairy. May contain traces of nuts.',
                        ],
                        'Cookie' => [
                            'origin'   => 'Freshly baked chocolate-chip cookie, slightly crisp on the edge.',
                            'roast'    => 'Baked several times a day in small batches.',
                            'milk'     => 'Best enjoyed with a glass of cold milk or a latte.',
                            'allergen' => 'Contains gluten, eggs, dairy. May contain traces of nuts.',
                        ],
                        'Egg Tart' => [
                            'origin'   => 'Buttery pastry filled with smooth egg custard.',
                            'roast'    => 'Baked until the custard just sets and the crust turns golden.',
                            'milk'     => 'Custard made with milk and cream.',
                            'allergen' => 'Contains gluten, eggs, dairy.',
                        ],
                        'Scone' => [
                            'origin'   => 'British-style scone served with jam and clotted cream.',
                            'roast'    => 'Baked fresh for a tender, crumbly texture.',
                            'milk'     => 'Contains butter and served with cream.',
                            'allergen' => 'Contains gluten, eggs, dairy.',
                        ],
                        'Croissant' => [
                            'origin'   => 'Layered French pastry with buttery, flaky texture.',
                            'roast'    => 'Baked until the outer layers are crisp and deeply golden.',
                            'milk'     => 'Contains butter.',
                            'allergen' => 'Contains gluten, dairy.',
                        ],
                        'Waffle' => [
                            'origin'   => 'Crispy waffle served with syrup or powdered sugar.',
                            'roast'    => 'Cooked to order in a hot waffle iron.',
                            'milk'     => 'Batter contains milk and butter.',
                            'allergen' => 'Contains gluten, eggs, dairy.',
                        ],
                    ];

                    // 如果没单独写，就给一个按分类的默认说明
                    $detail = $infoMap[$product->name] ?? [
                        'origin'   => $product->category === 'Dessert'
                            ? 'Freshly prepared dessert made in our kitchen.'
                            : 'House blend recipe prepared by Evie’s Coffee Shop.',
                        'roast'    => $product->category === 'Coffee'
                            ? 'Medium roast beans designed for a smooth everyday cup.'
                            : ($product->category === 'Tea'
                                ? 'Brewed carefully to match the character of the tea leaves.'
                                : 'Baked on site for a soft texture and gentle sweetness.'),
                        'milk'     => $product->category === 'Coffee'
                            ? 'You can choose whole, skimmed or oat milk.'
                            : ($product->category === 'Tea'
                                ? 'Served without milk unless requested.'
                                : 'May contain butter, cream or milk.'),
                        'allergen' => $product->category === 'Dessert'
                            ? 'Desserts may contain gluten, eggs, dairy and traces of nuts.'
                            : 'Drinks contain caffeine unless otherwise stated.',
                    ];

                    // 图片文件名：大部分用 slug 规则，个别特例单独映射
                    $slugFile = \Illuminate\Support\Str::slug($product->name) . '.jpg';
                    $fallbackImageMap = [
                        'Caramel Macchiato' => 'macchiato.jpg',
                        'Cookie'            => 'cookies.jpg',
                        'Earl Grey Tea'     => 'earl-grey.jpg',
                    ];
                    $imageFile = $fallbackImageMap[$product->name] ?? $slugFile;
                    $imagePath = public_path('images/menu/' . $imageFile);
                @endphp

                {{-- 主体卡片 --}}
                <div class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] p-6 md:p-8 grid md:grid-cols-2 gap-8">
                    {{-- 左侧大图 --}}
                    <div>
                        <div class="rounded-3xl overflow-hidden bg-[#f7e3c5] h-64 md:h-80 flex items-center justify-center">
                            @if(file_exists($imagePath))
                                <img
                                    src="{{ asset('images/menu/' . $imageFile) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <span class="text-sm text-[#b07d45]">
                                    Photo coming soon
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- 右侧文字信息 --}}
                    <div class="flex flex-col justify-between space-y-6">
                        <div class="space-y-2">
                            <p class="text-xs font-semibold tracking-[0.2em] text-[#c47a2c]">
                                {{ $categoryLabel }}
                            </p>
                            <h1 class="text-2xl md:text-3xl font-extrabold text-[#5b3415]">
                                {{ $product->name }}
                            </h1>
                            <p class="text-sm text-[#8b5a2e] leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>

                        <dl class="space-y-3 text-sm text-[#744420]">
                            <div>
                                <dt class="font-semibold text-[#a35c22]">Origin & story</dt>
                                <dd>{{ $detail['origin'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[#a35c22]">
                                    {{ $product->category === 'Dessert' ? 'Baking method' : 'Brew / roast profile' }}
                                </dt>
                                <dd>{{ $detail['roast'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[#a35c22]">
                                    {{ $product->category === 'Dessert' ? 'Serving suggestion' : 'Milk options' }}
                                </dt>
                                <dd>{{ $detail['milk'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[#a35c22]">Allergen information</dt>
                                <dd>{{ $detail['allergen'] }}</dd>
                            </div>
                        </dl>

                        <div class="flex items-center justify-between">
                            <div class="text-xl font-extrabold text-[#5b3415]">
                                £{{ number_format($product->price, 2) }}
                            </div>
                            <button
                                type="button"
                                class="px-5 py-2.5 text-sm font-medium rounded-full
                                       bg-[#5b3415] text-[#fff7ea]
                                       hover:bg-[#7a4214] transition"
                            >
                                Add to order
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 页尾一句小文案（跟其它页面统一风格） --}}
                <p class="pt-4 text-center text-xs text-[#a36328]">
                    Evie&apos;s Coffee Shop · Every cup is a small, gentle break in your day.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>