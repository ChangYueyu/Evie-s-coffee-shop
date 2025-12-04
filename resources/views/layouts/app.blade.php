<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- 字体 -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN，避免 Vite 报错 -->
        <script src="https://cdn.tailwindcss.com"></script>

       
    </head>
    <body class="font-sans antialiased bg-[#FFF0D6]">
        <div class="min-h-screen flex flex-col">

            {{-- 顶部导航栏 --}}
            @include('layouts.navigation')

            {{-- 如果有 header slot，就显示在导航栏下面（目前我们没用，也可以保留） --}}
            @if (isset($header))
                <header class="bg-transparent">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            {{-- 主内容区域 --}}
            <main class="flex-1">
                {{ $slot }}
            </main>

            {{-- 页脚：每个页面都显示 --}}
            <footer class="border-t border-amber-200 bg-[#FFE4C2]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-xs md:text-sm text-amber-800 tracking-[0.25em] uppercase">
                    Evie's coffee shop
                </div>
            </footer>
        </div>

        
    </body>
</html>