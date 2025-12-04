<x-app-layout>
    <div class="py-8 bg-amber-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 面包屑 & 返回 --}}
            <div class="flex items-center justify-between text-sm text-slate-500">
                <div>
                    <a href="{{ route('menu') }}" class="hover:underline">Menu</a>
                    <span class="mx-2">/</span>
                    <span class="text-amber-700 font-medium">{{ $product->category }}</span>
                </div>

                <a href="{{ route('menu') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-full border border-amber-200 bg-white text-xs font-medium text-amber-800 hover:bg-amber-50 transition">
                    ← Back to menu
                </a>
            </div>

            {{-- 主内容卡片 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6 md:p-8 flex flex-col md:flex-row gap-8">
                {{-- 左侧图片 --}}
                <div class="md:w-1/2">
                    @php
                        $imageFile = \Illuminate\Support\Str::slug($product->name) . '.jpg';
                    @endphp

                    <div class="rounded-3xl overflow-hidden bg-slate-100">
                        <img
                            src="{{ asset('images/menu/' . $imageFile) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-72 object-cover"
                            onerror="this.style.display='none';"
                        >
                    </div>
                </div>

                {{-- 右侧文字 --}}
                <div class="md:w-1/2 space-y-4">
                    <p class="text-xs tracking-[0.25em] text-amber-600 uppercase">
                        {{ $product->category }}
                    </p>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900">
                        {{ $product->name }}
                    </h1>

                    <div class="text-xl font-semibold text-amber-700">
                        £{{ number_format($product->price, 2) }}
                    </div>

                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ $product->description }}
                    </p>

                    @if($product->details)
                        <div class="mt-4 rounded-2xl bg-amber-50 border border-amber-100 px-4 py-3 text-sm text-amber-900 space-y-1">
                            <p class="font-semibold">Barista notes & allergens</p>
                            <p class="leading-relaxed whitespace-pre-line">
                                {{ $product->details }}
                            </p>
                        </div>
                    @endif

                    <p class="text-xs text-slate-400 mt-2">
                        This page is used to show more background about each drink or dessert, such as bean origin,
                        roast level and possible allergens.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>