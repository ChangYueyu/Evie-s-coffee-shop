<x-app-layout>
    <div class="py-8 bg-amber-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 标题 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6">
                <p class="text-xs tracking-[0.25em] text-amber-500 uppercase mb-2">
                    EVIE'S COFFEE SHOP · ADMIN
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    New Menu Item
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    This form adds a new item to the public menu. During your presentation you can show validation
                    by trying empty fields or entering letters in the price.
                </p>
            </div>

            {{-- 验证错误提示 --}}
            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 text-rose-800 px-4 py-3 text-sm border border-rose-100">
                    <p class="font-semibold mb-1">Please fix the following:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 表单 --}}
            <form method="POST" action="{{ route('products.store') }}" class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6 space-y-5">
                @csrf

                {{-- 名字 --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Name <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="mt-1 block w-full rounded-2xl border-slate-200 text-sm px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="e.g. Honey Latte"
                        required
                    >
                </div>

                {{-- 分类 --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Category <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="category"
                        class="mt-1 block w-full rounded-2xl border-slate-200 text-sm px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        required
                    >
                        <option value="">Select a category…</option>
                        <option value="Coffee" {{ old('category') === 'Coffee' ? 'selected' : '' }}>Coffee</option>
                        <option value="Tea" {{ old('category') === 'Tea' ? 'selected' : '' }}>Tea</option>
                        <option value="Dessert" {{ old('category') === 'Dessert' ? 'selected' : '' }}>Dessert</option>
                    </select>
                </div>

                {{-- 价格 --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Price (£) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        value="{{ old('price') }}"
                        class="mt-1 block w-40 rounded-2xl border-slate-200 text-sm px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="3.80"
                        required
                    >
                </div>

                {{-- 简短描述（菜单里显示） --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Short description <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        name="description"
                        rows="3"
                        class="mt-1 block w-full rounded-2xl border-slate-200 text-sm px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="This text appears on the main menu cards."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                {{-- 详细说明（产地 / 烘焙 / 过敏源） --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Detail notes (origin, roast, allergens…)
                    </label>
                    <textarea
                        name="details"
                        rows="4"
                        class="mt-1 block w-full rounded-2xl border-slate-200 text-sm px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Example: Beans from Colombia, medium roast. Contains milk. May contain traces of nuts."
                    >{{ old('details') }}</textarea>
                </div>

                {{-- 按钮区 --}}
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('products.manage') }}"
                       class="text-sm px-4 py-2 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-amber-600 text-white text-sm font-medium shadow-sm hover:bg-amber-700 transition"
                    >
                        Save item
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>