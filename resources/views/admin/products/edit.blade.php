<x-app-layout>
    <div class="min-h-screen bg-[#f5ebe1] py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-[#4b3122]">
                        Edit menu item
                    </h1>
                    <p class="text-sm text-[#7a5a45] mt-1">
                        Update details for this drink or dessert.
                    </p>
                </div>
                <a
                    href="{{ route('admin.products.index') }}"
                    class="text-sm text-[#7a5a45] hover:text-[#4b3122] underline underline-offset-4"
                >
                    Back to list
                </a>
            </div>

            {{-- 表单 --}}
            <div class="bg-white/80 rounded-3xl shadow-sm border border-[#ecd7c3] p-6 space-y-6">
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm mb-4">
                        <p class="font-semibold mb-1">Please check the following fields:</p>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('admin.products.update', $product) }}"
                    method="POST"
                    class="space-y-5"
                >
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-[#4b3122]">
                            Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="w-full rounded-2xl border border-[#e0c8b3] px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#4b3122]/80 focus:border-[#4b3122]"
                            required
                        >
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-[#4b3122]">
                            Category
                        </label>
                        <select
                            name="category"
                            class="w-full rounded-2xl border border-[#e0c8b3] px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#4b3122]/80 focus:border-[#4b3122]"
                            required
                        >
                            <option value="">Select...</option>
                            <option value="Coffee"  {{ old('category', $product->category) === 'Coffee' ? 'selected' : '' }}>Coffee</option>
                            <option value="Tea"     {{ old('category', $product->category) === 'Tea' ? 'selected' : '' }}>Tea</option>
                            <option value="Dessert" {{ old('category', $product->category) === 'Dessert' ? 'selected' : '' }}>Dessert</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-[#4b3122]">
                            Price (£)
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            class="w-full rounded-2xl border border-[#e0c8b3] px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#4b3122]/80 focus:border-[#4b3122]"
                            required
                        >
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-[#4b3122]">
                            Description
                        </label>
                        <textarea
                            name="description"
                            rows="4"
                            class="w-full rounded-2xl border border-[#e0c8b3] px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#4b3122]/80 focus:border-[#4b3122]"
                        >{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-full bg-[#4b3122] text-espresso-cream text-sm font-semibold shadow-sm hover:bg-[#3b2619] transition"
                        >
                            Save changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>