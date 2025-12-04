<nav x-data="{ open: false }" class="bg-amber-50 border-b border-amber-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Brand -->
                <a href="{{ route('menu') }}" class="flex items-center">
                    <span class="text-lg font-semibold tracking-wide text-amber-900">
                        Evie's Coffee Shop
                    </span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:space-x-6 sm:ml-10">
                    <x-nav-link href="{{ route('menu') }}" :active="request()->routeIs('menu')">
                        {{ __('Menu') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('orders') }}" :active="request()->routeIs('orders')">
                        {{ __('Orders') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('story') }}" :active="request()->routeIs('story')">
                        {{ __('Our Story') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('rewards') }}" :active="request()->routeIs('rewards')">
                        {{ __('Rewards') }}
                    </x-nav-link>

                    @auth
                        @if(auth()->user()->is_admin)
                            {{-- 管理员专用：产品管理 --}}
                            <x-nav-link href="{{ route('products.manage') }}" :active="request()->routeIs('products.manage')">
                                {{ __('Manage Products') }}
                            </x-nav-link>

                            {{-- 管理员专用：上传菜单 PDF --}}
                            <x-nav-link href="{{ route('admin.menu.upload') }}" :active="request()->routeIs('admin.menu.upload')">
                                {{ __('Upload Menu PDF') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right side: auth links -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                @auth
                    <span class="text-sm text-amber-900">
                        {{ __('Welcome,') }} {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="text-sm font-medium text-amber-900 hover:underline"
                        >
                            {{ __('Log out') }}
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="text-sm font-medium text-amber-900 hover:underline"
                    >
                        {{ __('Log in') }}
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="text-sm font-medium text-amber-900 hover:underline"
                    >
                        {{ __('Register') }}
                    </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-amber-900 hover:bg-amber-100 focus:outline-none focus:bg-amber-100 transition"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (mobile) -->
    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm:hidden bg-amber-50 border-t border-amber-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('menu') }}" :active="request()->routeIs('menu')">
                {{ __('Menu') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('orders') }}" :active="request()->routeIs('orders')">
                {{ __('Orders') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('story') }}" :active="request()->routeIs('story')">
                {{ __('Our Story') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('rewards') }}" :active="request()->routeIs('rewards')">
                {{ __('Rewards') }}
            </x-responsive-nav-link>

            @auth
                @if(auth()->user()->is_admin)
                    {{-- 管理员专用（手机端）：产品管理 --}}
                    <x-responsive-nav-link href="{{ route('products.manage') }}" :active="request()->routeIs('products.manage')">
                        {{ __('Manage Products') }}
                    </x-responsive-nav-link>

                    {{-- 管理员专用（手机端）：上传菜单 PDF --}}
                    <x-responsive-nav-link href="{{ route('admin.menu.upload') }}" :active="request()->routeIs('admin.menu.upload')">
                        {{ __('Upload Menu PDF') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive auth area -->
        <div class="pt-4 pb-4 border-t border-amber-100">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-amber-900">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="font-medium text-sm text-amber-700">
                        {{ Auth::user()->email }}
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link
                            href="{{ route('logout') }}"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            {{ __('Log out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link href="{{ route('login') }}">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link href="{{ route('register') }}">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>