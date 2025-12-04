<x-app-layout>
    <div class="min-h-screen bg-[#f5ebe1] py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 标题 + 新建按钮 --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-[#4b3122]">
                        Menu Management
                    </h1>
                    <p class="text-sm text-[#7a5a45] mt-1">
                        Add, edit or remove drinks and desserts for Evie's coffee shop.
                    </p>
                </div>
                <a
                    href="{{ route('admin.products.create') }}"
                    class="inline-flex items-center px-4 py-2 rounded-full bg-[#4b3122] text-espresso-cream text-sm font-semibold shadow-sm hover:bg-[#3b2619] transition"
                >
                    + Add new item
                </a>
            </div>

            {{-- 成功提示 --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 列表表格 --}}
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-sm border border-[#ecd7c3] overflow-hidden">
                <table class="min-w-full divide-y divide-[#f0dfcf]">
                    <thead class="bg-[#f7e8d8]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-[#7a5a45] uppercase tracking-wide">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-[#7a5a45] uppercase tracking-wide">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-[#7a5a45] uppercase tracking-wide">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-[#7a5a45] uppercase tracking-wide">Price (£)</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-[#7a5a45] uppercase tracking-wide">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3e4d4] bg-white/70">
                        @forelse($products as $product)
                            <tr>
                                <td class="px-4 py-3 text-sm text-[#5c4333]">
                                    {{ $product->id }}
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-[#3b2619]">
                                    {{ $product->name }}
                                </td>
                                <td class="px-4 py-3 text-sm text-[#7a5a45]">
                                    {{ $product->category }}
                                </td>
                                <td class="px-4 py-3 text-sm text-[#7a5a45]">
                                    £{{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-4 py-3 text-sm text-right space-x-2">
                                    <a
                                        href="{{ route('admin.products.edit', $product) }}"
                                        class="inline-flex items-center px-3 py-1 rounded-full border border-[#c9a48a] text-xs font-semibold text-[#4b3122] hover:bg-[#f7e8d8] transition"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Delete this item?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-3 py-1 rounded-full border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 transition"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-[#7a5a45]">
                                    No products found. Try adding your first coffee or dessert.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- 分页 --}}
                <div class="px-4 py-3 border-t border-[#f0dfcf] bg-[#fdf6ee]">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>