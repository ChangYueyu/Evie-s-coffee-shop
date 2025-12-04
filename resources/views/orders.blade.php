{{-- resources/views/orders.blade.php --}}
<x-app-layout>
    <div class="py-10 bg-[#FFF7E8]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 顶部标题区，跟菜单页风格统一 --}}
            <div class="bg-[#FFEED5] rounded-3xl shadow-sm border border-amber-100 px-6 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs tracking-[0.28em] text-amber-600 uppercase mb-2">
                        EVIE'S COFFEE SHOP
                    </p>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-amber-950">
                        Order History
                    </h1>
                    <p class="mt-2 text-sm md:text-base text-amber-800 max-w-xl">
                        Recent drinks and desserts served throughout the day — from quick morning shots
                        to slow, sweet treats after class.
                    </p>
                </div>

                <div class="text-xs md:text-sm text-amber-700 md:text-right">
                    <p class="font-semibold">Today’s orders</p>
                </div>
            </div>

            @php
                // 先用静态演示数据，将来接数据库可以直接替换这里
                $orders = [
                    [
                        'number' => '0001',
                        'date'   => '26 Nov 2025',
                        'time'   => '10:12',
                        'label'  => 'Morning coffee break',
                        'status' => 'Completed',
                        'items'  => [
                            [
                                'type'  => 'Coffee',
                                'item'  => 'Flat White',
                                'temp'  => 'Hot',
                                'milk'  => 'Whole milk',
                                'notes' => 'No sugar',
                                'price' => 3.60,
                            ],
                            [
                                'type'  => 'Dessert',
                                'item'  => 'Brownie',
                                'temp'  => '-',
                                'milk'  => '-',
                                'notes' => 'Warmed up',
                                'price' => 2.80,
                            ],
                        ],
                    ],
                    [
                        'number' => '0002',
                        'date'   => '26 Nov 2025',
                        'time'   => '14:35',
                        'label'  => 'Afternoon tea set',
                        'status' => 'Completed',
                        'items'  => [
                            [
                                'type'  => 'Tea',
                                'item'  => 'Jasmine Green Tea',
                                'temp'  => 'Hot',
                                'milk'  => 'No milk',
                                'notes' => 'Less sugar',
                                'price' => 2.80,
                            ],
                            [
                                'type'  => 'Dessert',
                                'item'  => 'Cheesecake',
                                'temp'  => '-',
                                'milk'  => '-',
                                'notes' => 'With berry sauce',
                                'price' => 4.20,
                            ],
                        ],
                    ],
                    [
                        'number' => '0003',
                        'date'   => '26 Nov 2025',
                        'time'   => '18:05',
                        'label'  => 'After-class treat',
                        'status' => 'Preparing',
                        'items'  => [
                            [
                                'type'  => 'Coffee',
                                'item'  => 'Mocha',
                                'temp'  => 'Iced',
                                'milk'  => 'Oat milk',
                                'notes' => 'Whipped cream',
                                'price' => 4.10,
                            ],
                            [
                                'type'  => 'Dessert',
                                'item'  => 'Donut',
                                'temp'  => '-',
                                'milk'  => '-',
                                'notes' => 'Sugar glaze',
                                'price' => 2.00,
                            ],
                            [
                                'type'  => 'Dessert',
                                'item'  => 'Cookie',
                                'temp'  => '-',
                                'milk'  => '-',
                                'notes' => 'Chocolate chips',
                                'price' => 1.80,
                            ],
                        ],
                    ],
                ];
            @endphp

            {{-- 每一单一张“账单卡片” --}}
            @foreach($orders as $order)
                @php
                    $total = 0;
                    foreach ($order['items'] as $i) {
                        $total += $i['price'];
                    }
                @endphp

                <section class="bg-[#FFF6E5] rounded-3xl shadow-sm border border-amber-100 px-6 py-5 space-y-4">
                    {{-- 顶部：编号 + 时间 + 状态 + 总价 --}}
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <p class="text-xs tracking-[0.25em] text-amber-500 uppercase">
                                Order #{{ $order['number'] }}
                            </p>
                            <p class="mt-1 text-sm md:text-base text-amber-900 font-medium">
                                {{ $order['date'] }} · {{ $order['time'] }}
                            </p>
                            <p class="text-xs md:text-sm text-amber-700 mt-1">
                                {{ $order['label'] }}
                            </p>
                        </div>

                        <div class="flex items-end md:items-center gap-4 md:gap-6 justify-between md:justify-end">
                            {{-- 状态标签 --}}
                            <div>
                                @if($order['status'] === 'Completed')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs md:text-sm font-medium">
                                        Completed
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs md:text-sm font-medium">
                                        {{ $order['status'] }}
                                    </span>
                                @endif
                            </div>

                            {{-- 总价 --}}
                            <div class="text-right">
                                <p class="text-xs tracking-[0.25em] text-amber-500 uppercase">
                                    Total
                                </p>
                                <p class="text-xl md:text-2xl font-extrabold text-amber-950">
                                    £{{ number_format($total, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- 明细表格 --}}
                    <div class="border-t border-amber-100 pt-4 mt-2 space-y-3">
                        {{-- 表头 --}}
                        <div class="grid grid-cols-5 text-xs md:text-sm font-semibold text-amber-600 tracking-[0.18em] uppercase">
                            <span>Type</span>
                            <span>Item</span>
                            <span class="text-center">Temp.</span>
                            <span class="text-center">Milk</span>
                            <span class="text-right">Price</span>
                        </div>

                        {{-- 每一行 item --}}
                        <div class="space-y-2">
                            @foreach($order['items'] as $item)
                                <div class="grid grid-cols-5 items-center text-sm md:text-[15px] text-amber-900 py-2 rounded-lg hover:bg-amber-50/70 transition">
                                    {{-- Type --}}
                                    <div class="pr-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 text-[11px] md:text-xs font-semibold text-amber-700">
                                            {{ $item['type'] }}
                                        </span>
                                    </div>

                                    {{-- Item + notes --}}
                                    <div class="pr-2">
                                        <p class="font-medium">{{ $item['item'] }}</p>
                                        @if(!empty($item['notes']) && $item['notes'] !== '-')
                                            <p class="text-[11px] md:text-xs text-amber-600 mt-0.5">
                                                {{ $item['notes'] }}
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Temp --}}
                                    <div class="text-center">
                                        <span class="text-xs md:text-sm text-amber-800">
                                            {{ $item['temp'] }}
                                        </span>
                                    </div>

                                    {{-- Milk --}}
                                    <div class="text-center">
                                        <span class="text-xs md:text-sm text-amber-800">
                                            {{ $item['milk'] }}
                                        </span>
                                    </div>

                                    {{-- Price --}}
                                    <div class="text-right font-semibold">
                                        £{{ number_format($item['price'], 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 底部小操作：不再显示“static demo”那句话 --}}
                    <div class="pt-2 flex items-center justify-end text-xs md:text-sm text-amber-700 gap-4">
                        <button type="button" class="underline underline-offset-2 hover:text-amber-900">
                            View details
                        </button>
                        <button type="button" class="underline underline-offset-2 hover:text-amber-900">
                            Reorder
                        </button>
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>