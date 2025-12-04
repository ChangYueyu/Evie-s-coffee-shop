<x-app-layout>
    <div class="py-8 bg-amber-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 顶部标题卡片 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6 sm:p-8">
                <p class="text-xs tracking-[0.25em] text-amber-500 uppercase mb-2">
                    Evie's Coffee Shop · Admin
                </p>
                <h1 class="text-2xl sm:text-3xl font-bold text-amber-900 mb-2">
                    Upload Menu PDF
                </h1>
                <p class="text-sm text-amber-700">
                    This page lets the café owner upload a printable version of the menu.  
                    The file will be stored on the server and can be shared with customers or staff.
                </p>
            </div>

            {{-- 提示信息 --}}
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-2xl px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            {{-- 当前菜单卡片 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6 space-y-3">
                <h2 class="text-lg font-semibold text-amber-900">
                    Current menu on file
                </h2>

                @if ($currentMenuUrl)
                    <p class="text-sm text-amber-700">
                        A menu file is already stored on the server.  
                        You can open it in a new tab or download it for printing.
                    </p>
                    <a
                        href="{{ $currentMenuUrl }}"
                        target="_blank"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-full bg-amber-600 text-white hover:bg-amber-700 transition"
                    >
                        View current menu (PDF)
                    </a>
                @else
                    <p class="text-sm text-amber-700">
                        There is no menu file uploaded yet.  
                        Use the form below to upload the first version.
                    </p>
                @endif
            </div>

            {{-- 上传表单 --}}
            <div class="bg-white rounded-3xl shadow-sm border border-amber-100 p-6">
                <h2 class="text-lg font-semibold text-amber-900 mb-4">
                    Upload a new menu PDF
                </h2>

                <form
                    method="POST"
                    action="{{ route('admin.menu.upload.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-4"
                >
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-amber-900 mb-2">
                            Choose PDF file
                        </label>
                        <input
                            type="file"
                            name="menu_pdf"
                            accept="application/pdf"
                            class="block w-full text-sm text-amber-900
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-full file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-amber-100 file:text-amber-800
                                   hover:file:bg-amber-200"
                        >
                        @error('menu_pdf')
                            <p class="mt-1 text-xs text-rose-600">
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-amber-600">
                            PDF only, up to 5&nbsp;MB.
                        </p>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center px-5 py-2.5 text-sm font-medium rounded-full
                                   bg-amber-700 text-white hover:bg-amber-800 transition"
                        >
                            Upload menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>