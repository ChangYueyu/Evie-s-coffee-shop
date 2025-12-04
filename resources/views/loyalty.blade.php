<x-app-layout>
    <div class="min-h-screen bg-[#fff4dd]">
        <div class="py-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

                {{-- 顶部介绍卡片 --}}
                <section class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] p-8 space-y-4">
                    <p class="text-xs tracking-[0.25em] text-[#c47a2c] uppercase">
                        EVIE'S COFFEE SHOP
                    </p>
                    <h1 class="text-3xl font-extrabold text-[#5b3415]">
                        Loyalty &amp; Rewards
                    </h1>
                    <p class="text-sm md:text-base text-[#8b5a2e] leading-relaxed">
                        At Evie&apos;s Coffee Shop, every pound you spend becomes a quiet thank-you.
                        For every £1, you earn <span class="font-semibold">10 points</span> that can be
                        exchanged for coffee, desserts, or small gifts.
                    </p>
                    <div class="mt-4 inline-flex items-center gap-4 bg-[#ffe7bf] border border-[#f3c48d] rounded-2xl px-4 py-3">
                        <div class="text-3xl">⭐️</div>
                        <div>
                            <p class="text-xs font-semibold tracking-[0.24em] text-[#b7641b] uppercase">
                                POINTS RATE
                            </p>
                            <p class="text-lg font-bold text-[#5b3415]">
                                £1 = 10 points
                            </p>
                            <p class="text-xs text-[#8b5a2e]">
                                Enjoy a drink now, save the points for your next treat.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- 当前积分展示 --}}
                <section class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-[#5b3415]">
                            Your current balance
                        </h2>
                        <p class="mt-1 text-sm text-[#8b5a2e]">
                            This is a static example balance for demo purposes.
                        </p>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl md:text-4xl font-extrabold text-[#b25a1f]">
                            {{ $currentPoints }}
                        </span>
                        <span class="text-sm text-[#8b5a2e]">
                            points
                        </span>
                    </div>
                </section>

                {{-- 如何获取积分 --}}
                <section class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] p-8 space-y-6">
                    <h2 class="text-xl font-semibold text-[#5b3415]">
                        How your points grow
                    </h2>
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl bg-[#fff0d6] border border-[#f3c48d] p-4 space-y-2">
                            <p class="text-xs font-semibold tracking-[0.2em] text-[#b7641b] uppercase">
                                COFFEE
                            </p>
                            <p class="text-sm text-[#8b5a2e] leading-relaxed">
                                Every espresso, latte or flat white adds points to your balance
                                with each visit.
                            </p>
                        </div>
                        <div class="rounded-2xl bg-[#fff0d6] border border-[#f3c48d] p-4 space-y-2">
                            <p class="text-xs font-semibold tracking-[0.2em] text-[#b7641b] uppercase">
                                TEA &amp; DESSERTS
                            </p>
                            <p class="text-sm text-[#8b5a2e] leading-relaxed">
                                Afternoon tea, a slice of cheesecake, or a warm brownie – every
                                order earns points in the same way.
                            </p>
                        </div>
                        <div class="rounded-2xl bg-[#fff0d6] border border-[#f3c48d] p-4 space-y-2">
                            <p class="text-xs font-semibold tracking-[0.2em] text-[#b7641b] uppercase">
                                SPECIAL DAYS
                            </p>
                            <p class="text-sm text-[#8b5a2e] leading-relaxed">
                                In the future, double-points days and birthday treats can make
                                your visits even more rewarding.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- 积分兑换列表 --}}
                @php
                    $rewards = [
                        [
                            'name'   => 'Free Espresso',
                            'points' => 500,
                            'type'   => 'Coffee',
                            'desc'   => 'A single espresso, rich and aromatic, on the house.',
                        ],
                        [
                            'name'   => 'Any Regular Coffee',
                            'points' => 900,
                            'type'   => 'Coffee',
                            'desc'   => 'Choose your favourite: Americano, Latte, Cappuccino or Flat White.',
                        ],
                        [
                            'name'   => 'Slice of Cake',
                            'points' => 900,
                            'type'   => 'Dessert',
                            'desc'   => 'One slice of cheesecake, tiramisu or daily special.',
                        ],
                        [
                            'name'   => 'Coffee &amp; Cake Set',
                            'points' => 1600,
                            'type'   => 'Coffee + Dessert',
                            'desc'   => 'A regular coffee paired with any dessert from the counter.',
                        ],
                        [
                            'name'   => 'House Brew Beans (250g)',
                            'points' => 2200,
                            'type'   => 'Gift',
                            'desc'   => 'A bag of our house blend beans to brew at home.',
                        ],
                        [
                            'name'   => 'Evie&apos;s Mug',
                            'points' => 2500,
                            'type'   => 'Gift',
                            'desc'   => 'A ceramic mug from the café, to remember quiet mornings here.',
                        ],
                    ];
                @endphp

                <section class="bg-[#fff7ea] rounded-3xl shadow-sm border border-[#f3d4aa] p-8 space-y-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-semibold text-[#5b3415]">
                                Redeem your points
                            </h2>
                            <p class="mt-1 text-sm text-[#8b5a2e]">
                                Choose a small reward that matches your mood – a quiet coffee,
                                a sweet dessert, or something to take home.
                            </p>
                        </div>
                        <div class="text-xs text-[#a36328]">
                            1 reward example = static demo.  
                            In a future system, these would be loaded from the database.
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach($rewards as $reward)
                            @php
                                $canRedeem = $currentPoints >= $reward['points'];
                                $pointsLeft = max(0, $reward['points'] - $currentPoints);
                            @endphp
                            <article class="bg-[#fffdf7] rounded-3xl border border-[#f3d4aa] p-5 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold tracking-[0.2em] text-[#b7641b] uppercase">
                                        {{ $reward['type'] }}
                                    </p>
                                    <h3 class="text-lg font-semibold text-[#5b3415]">
                                        {{ $reward['name'] }}
                                    </h3>
                                    <p class="text-sm text-[#8b5a2e] leading-relaxed">
                                        {{ $reward['desc'] }}
                                    </p>
                                </div>

                                <div class="mt-4 flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-[#a36328] uppercase tracking-[0.18em]">
                                            REQUIRED POINTS
                                        </p>
                                        <p class="text-base font-semibold text-[#b25a1f]">
                                            {{ $reward['points'] }} pts
                                        </p>
                                    </div>

                                    @if($canRedeem)
                                        <button
                                            type="button"
                                            class="px-4 py-2 text-xs md:text-sm font-semibold rounded-full bg-[#b25a1f] text-[#fff7ea] shadow-sm hover:bg-[#8f4516] transition"
                                        >
                                            Redeem now
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            disabled
                                            class="px-4 py-2 text-xs md:text-sm font-medium rounded-full border border-dashed border-[#d6a676] text-[#b27d49] bg-[#fff4dd]"
                                        >
                                            Need {{ $pointsLeft }} more pts
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                {{-- 底部标识 --}}
                <p class="mt-4 text-center text-xs text-[#a36328]">
                    Evie&apos;s Coffee Shop · Loyalty &amp; Rewards
                </p>
            </div>
        </div>
    </div>
</x-app-layout>