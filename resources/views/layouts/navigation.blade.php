<nav x-data="{ open: false }"
     class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600
            border-b border-indigo-700 shadow-lg">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center space-x-8">

                <!-- LOGO (Diubah agar mengarah langsung ke halaman depan Toko) -->
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <x-application-logo class="h-9 w-auto fill-current text-white" />
                    <span class="font-bold text-white text-lg tracking-wide">
                        MyShop
                    </span>
                </a>

                <!-- DESKTOP MENU -->
                <div class="hidden sm:flex space-x-6 items-center">
                    <!-- 💡 TAMBAHAN: Menu untuk kembali ke Toko Utama -->
                    <a href="{{ url('/') }}" class="text-sm font-medium text-white hover:text-yellow-300 transition decoration-none">
                        🏠 Kembali ke Toko
                    </a>

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-white hover:text-yellow-300 transition">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('myorders')" :active="request()->routeIs('myorders')"
                        class="text-white hover:text-yellow-300 transition">
                        Pesanan Saya
                    </x-nav-link>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex items-center space-x-4">

                <!-- USER DROPDOWN -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center space-x-3 bg-white/10 px-4 py-2 rounded-full
                                   hover:bg-white/20 transition">

                            <!-- AVATAR -->
                            <div
                                class="w-8 h-8 rounded-full bg-yellow-400 flex items-center justify-center
                                       font-bold text-gray-800">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <span class="text-white font-medium">
                                {{ Auth::user()->name }}
                            </span>

                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            👤 Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                🚪 Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2 rounded-md text-white hover:bg-white/20 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" x-transition
         class="sm:hidden bg-gradient-to-r from-blue-700 via-indigo-700 to-purple-700">

        <div class="pt-4 pb-3 space-y-2">
            <!-- 💡 TAMBAHAN: Menu Toko Utama di HP -->
            <a href="{{ url('/') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-white hover:bg-white/10 transition">
                🏠 Kembali ke Toko
            </a>

            <x-responsive-nav-link :href="route('dashboard')" class="text-white">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('myorders')" class="text-white">
                Pesanan Saya
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-white/20 pt-4 pb-3">
            <div class="px-4 text-white">
                <div class="font-medium">{{ Auth::user()->name }}</div>
                <div class="text-sm opacity-80">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-white">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>