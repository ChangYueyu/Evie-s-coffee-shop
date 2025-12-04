<x-app-layout>
    <div class="min-h-screen bg-[#f8ecd3]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

            {{-- 顶部标题卡片 --}}
            <section class="bg-gradient-to-r from-amber-300/80 to-amber-100 rounded-3xl shadow-sm border border-amber-100 px-8 py-8 flex flex-col md:flex-row justify-between gap-6">
                <div>
                    <p class="text-xs tracking-[0.25em] text-amber-800/70 uppercase mb-3">
                        EVIE'S COFFEE SHOP · REWARDS
                    </p>
                    <h1 class="text-3xl md:text-4xl font-extrabold tracking-wide text-[#4b2e21]">
                        Rewards & Loyalty
                    </h1>
                    <p class="mt-3 text-sm md:text-base text-amber-900/80 max-w-xl leading-relaxed">
                        Every drink and dessert earns you points. For every <span class="font-semibold">£1</span> you spend,
                        you collect <span class="font-semibold">10 points</span> that can be exchanged for small gifts,
                        free drinks or sweet treats.
                    </p>
                </div>

                <div class="bg-white/70 rounded-2xl px-6 py-4 text-sm text-[#4b2e21] shadow-inner">
                    <p class="font-semibold mb-1">Current sample balance</p>
                    <p class="text-3xl font-extrabold tracking-wide">1,250 pts</p>
                    <p class="mt-2 text-xs text-amber-900/70">
                        In a real system this balance would come from your account.
                        Here we just show an example for coursework.
                    </p>
                </div>
            </section>

            {{-- 规则说明 + 积分示例 --}}
            <section class="grid md:grid-cols-2 gap-6">
                <div class="bg-[#fdf5e6] rounded-3xl p-6 border border-amber-100 shadow-sm space-y-4">
                    <h2 class="text-lg font-semibold text-[#4b2e21]">
                        How points work
                    </h2>
                    <ul class="text-sm text-amber-900/90 space-y-2 list-disc list-inside">
                        <li><span class="font-semibold">1 pound = 10 points</span> (rounded to the nearest 10).</li>
                        <li>Points are collected automatically when you order with your account.</li>
                        <li>Rewards can be exchanged at the counter or online in the future.</li>
                        <li>Some seasonal drinks may give extra bonus points.</li>
                    </ul>
                    <p class="mt-2 text-xs text-amber-900/70">
                        This page focuses on explaining the concept and layout for the coursework.  
                        In a full system, all data would come from the database.
                    </p>
                </div>

                <div class="bg-[#fdf5e6] rounded-3xl p-6 border border-amber-100 shadow-sm">
                    <h2 class="text-lg font-semibold text-[#4b2e21] mb-3">
                        Example: points from one visit
                    </h2>
                    <div class="space-y-2 text-sm text-amber-900/90">
                        <div class="flex justify-between">
                            <span>Flat White (£3.70)</span>
                            <span>37 pts</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Brownie (£2.80)</span>
                            <span>28 pts</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Jasmine Green Tea (£2.80)</span>
                            <span>28 pts</span>
                        </div>
                        <div class="pt-2 mt-1 border-t border-amber-200 flex justify-between font-semibold">
                            <span>Total</span>
                            <span>£9.30 → 93 pts</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 可兑换礼物列表 --}}
            <section class="space-y-4">
                <h2 class="text-lg font-semibold text-[#4b2e21]">
                    Redeem your points
                </h2>

                <div class="grid md:grid-cols-3 gap-5">
                    <article class="bg-[#fdf5e6] rounded-3xl border border-amber-100 shadow-sm p-5 flex flex-col justify-between">
                        <div>
                            <p class="text-xs tracking-[0.2em] text-amber-700 uppercase mb-2">
                                SMALL TREAT
                            </p>
                            <h3 class="text-base font-semibold text-[#4b2e21]">
                                Free Cookie or Donut
                            </h3>
                            <p class="mt-2 text-sm text-amber-900/90">
                                Choose from our daily selection of cookies or classic ring donuts.
                                Perfect for an afternoon break.
                            </p>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-amber-800">
                                300 pts
                            </span>
                            <button class="text-xs px-3 py-1.5 rounded-full border border-amber-300 text-amber-800 hover:bg-amber-100 transition">
                                Redeem example
                            </button>
                        </div>
                    </article>

                    <article class="bg-[#fdf5e6] rounded-3xl border border-amber-100 shadow-sm p-5 flex flex-col justify-between">
                        <div>
                            <p class="text-xs tracking-[0.2em] text-amber-700 uppercase mb-2">
                                DRINK REWARD
                            </p>
                            <h3 class="text-base font-semibold text-[#4b2e21]">
                                Any Medium Coffee
                            </h3>
                            <p class="mt-2 text-sm text-amber-900/90">
                                Espresso, Americano, Latte, Cappuccino, Flat White or Mocha —
                                your choice, hot or iced.
                            </p>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-amber-800">
                                650 pts
                            </span>
                            <button class="text-xs px-3 py-1.5 rounded-full border border-amber-300 text-amber-800 hover:bg-amber-100 transition">
                                Redeem example
                            </button>
                        </div>
                    </article>

                    <article class="bg-[#fdf5e6] rounded-3xl border border-amber-100 shadow-sm p-5 flex flex-col justify-between">
                        <div>
                            <p class="text-xs tracking-[0.2em] text-amber-700 uppercase mb-2">
                                GIFT
                            </p>
                            <h3 class="text-base font-semibold text-[#4b2e21]">
                                Evie’s Mug & Postcard Set
                            </h3>
                            <p class="mt-2 text-sm text-amber-900/90">
                                A small ceramic mug and an illustrated postcard of the café,
                                designed to travel home with you.
                            </p>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-amber-800">
                                1,500 pts
                            </span>
                            <button class="text-xs px-3 py-1.5 rounded-full border border-amber-300 text-amber-800 hover:bg-amber-100 transition">
                                Redeem example
                            </button>
                        </div>
                    </article>
                </div>
            </section>

            {{-- 提示说明 --}}
            <section class="bg-[#fdf5e6] rounded-3xl border border-amber-100 p-5 text-xs text-amber-900/80">
                In this coursework version, all rewards and points are static examples.
                In a future version, this page could connect to an orders table and calculate
                the real balance for each registered customer.
            </section>
        </div>
    </div>
</x-app-layout>