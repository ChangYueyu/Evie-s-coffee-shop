<x-app-layout>
    <div class="py-8 bg-amber-50/40">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 标题 + 说明 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6">
                <h1 class="text-2xl font-semibold text-amber-900 mb-2">
                    Upload menu PDF
                </h1>
                <p class="text-sm text-slate-600">
                    Here the café owner can upload a printable version of the menu.
                    The file is stored on the server and can be downloaded as a PDF.
                </p>

                {{-- 上传成功提示 --}}
                @if (session('status'))
                    <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- 上传表单 --}}
                <form method="POST"
                      action="{{ route('admin.menu.upload.store') }}"
                      enctype="multipart/form-data"
                      class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="menu_pdf" class="block text-sm font-medium text-slate-700">
                            Choose PDF file
                        </label>
                        <input
                            id="menu_pdf"
                            name="menu_pdf"
                            type="file"
                            accept="application/pdf"
                            class="mt-1 block w-full text-sm text-slate-700
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-full file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-amber-100 file:text-amber-800
                                   hover:file:bg-amber-200"
                            required
                        >
                        @error('menu_pdf')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-amber-700 hover:bg-amber-800 text-sm font-semibold text-white shadow-sm"
                    >
                        Upload PDF
                    </button>
                </form>
            </div>

            {{-- 当前文件显示 + 下载链接 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6">
                <h2 class="text-lg font-semibold text-amber-900 mb-2">
                    Current file
                </h2>

                @if ($hasFile)
                    <p class="text-sm text-slate-600 mb-3">
                        A <code>menu.pdf</code> file is already stored on the server.
                    </p>
                    <a
                        href="{{ asset('storage/menu/menu.pdf') }}"
                        target="_blank"
                        class="inline-flex items-center px-4 py-2 rounded-full border border-amber-300 text-sm font-medium text-amber-800 hover:bg-amber-50"
                    >
                        Download current menu (PDF)
                    </a>
                @else
                    <p class="text-sm text-slate-500">
                        No menu PDF has been uploaded yet.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>