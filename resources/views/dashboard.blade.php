<x-app-layout>
    <x-slot name="header">
        <div class="py-4 px-6"
             style="background: linear-gradient(135deg, #0f172a, #1e293b, #111827); border-bottom: 1px solid rgba(255,255,255,0.1);">
            <h2 class="font-semibold text-2xl text-white leading-tight">
                👋 Dashboard
            </h2>
        </div>
    </x-slot>

    <div class="py-12 min-h-screen"
         style="background: linear-gradient(135deg, #0f172a, #1e293b, #111827);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- WELCOME CARD -->
            <div class="bg-[#1e293b] border border-gray-700 overflow-hidden shadow-lg rounded-xl">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-white mb-2">
                        Selamat Datang! 🎉
                    </h3>
                    <p class="text-gray-300">
                        Kamu berhasil login ke sistem. Silakan kelola data atau lanjutkan aktivitas.
                    </p>
                </div>
            </div>

            <!-- INFO CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('viewallproducts') }}" class="bg-[#1e293b] border border-gray-700 p-6 rounded-xl shadow hover:shadow-lg transition hover:border-gray-600 block">
                    <div class="text-blue-400 text-3xl mb-2">🛒</div>
                    <h4 class="font-semibold text-lg text-white mb-1">
                        Produk
                    </h4>
                    <p class="text-gray-400 text-sm">
                        Kelola dan lihat semua produk yang tersedia.
                    </p>
                </a>

                <a href="#" class="bg-[#1e293b] border border-gray-700 p-6 rounded-xl shadow hover:shadow-lg transition hover:border-gray-600 block">
                    <div class="text-green-400 text-3xl mb-2">📦</div>
                    <h4 class="font-semibold text-lg text-white mb-1">
                        Pesanan
                    </h4>
                    <p class="text-gray-400 text-sm">
                        Pantau status pesanan pelanggan.
                    </p>
                </a>

                <a href="#" class="bg-[#1e293b] border border-gray-700 p-6 rounded-xl shadow hover:shadow-lg transition hover:border-gray-600 block">
                    <div class="text-purple-400 text-3xl mb-2">👤</div>
                    <h4 class="font-semibold text-lg text-white mb-1">
                        Akun
                    </h4>
                    <p class="text-gray-400 text-sm">
                        Kelola informasi akun dan pengaturan.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>