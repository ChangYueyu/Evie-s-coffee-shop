<x-app-layout>
    <div class="py-8 bg-amber-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 标题说明 --}}
            <div class="bg-white/90 rounded-3xl shadow-sm border border-amber-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-xs tracking-[0.25em] text-amber-500 uppercase mb-2">
                        EVIE'S COFFEE SHOP · ADMIN
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Manage Products
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        This admin page controls the drinks and desserts shown on the public menu.
                    </p>
                </div>

                {{-- 新建按钮 --}}
                <div class="flex justify-end">
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-amber-600 text-white text-sm font-medium shadow-sm hover:bg-amber-700 transition">
                        + New item
                    </a>
                </div>
            </div>

            {{-- 提示信息 --}}
            @if (session('status'))
                <div class="rounded-2xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm border border-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            {{-- 列表表格 --}}
            <div class="bg-white shadow-sm rounded-3xl overflow-hidden border border-amber-100">
                <table class="min-w-full text-sm">
                    <thead class="bg-amber-100/60 text-amber-900 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Category</th>
                            <th class="px-4 py-3 text-right">Price</th>
                            <th class="px-4 py-3 text-left">Description</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-50">
                        @forelse ($products as $product)
                            <tr class="hover:bg-amber-50/60">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $product->name }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $product->category }}
                                </td>
                                <td class="px-4 py-3 text-right text-slate-900 font-semibold">
                                    £{{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-4 py-3 text-slate-500 max-w-xs">
                                    {{ Str::limit($product->description, 80) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        {{-- 查看 --}}
                                        <a href="{{ route('products.show', $product) }}"
                                           class="text-xs px-3 py-1 rounded-full border border-amber-300 text-amber-800 hover:bg-amber-50 transition">
                                            View
                                        </a>

                                        {{-- 编辑 --}}
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="text-xs px-3 py-1 rounded-full border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                                            Edit
                                        </a>

                                        {{-- 删除 --}}
                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this item?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs px-3 py-1 rounded-full border border-rose-300 text-rose-700 hover:bg-rose-50 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-400 text-sm">
                                    No products yet. Click “New item” to create your first drink or dessert.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 分页 --}}
            <div class="px-4 py-3 border-t border-amber-100">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>