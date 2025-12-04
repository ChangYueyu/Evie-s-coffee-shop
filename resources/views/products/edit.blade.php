<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-900 leading-tight">
            Edit product
        </h2>
    </x-slot>

    <div class="py-8 bg-amber-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-3xl p-6 space-y-6">

                <p class="text-sm text-slate-500">
                    Update the price, description or category of this item. Changes will be reflected
                    immediately on the public menu.
                </p>

                @if ($errors->any())
                    <div class="rounded-2xl bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        <p class="font-semibold mb-1">Please fix the following:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.products.update', $product) }}"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Category
                            </label>
                            <select
                                name="category"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $product->category) === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Price (£)
                            </label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="price"
                                value="{{ old('price', $product->price) }}"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Description
                        </label>
                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <a href="{{ route('admin.products.index') }}"
                           class="text-sm text-slate-500 hover:text-slate-700">
                            Back
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-full bg-amber-700 text-white text-sm hover:bg-amber-800">
                            Update product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>