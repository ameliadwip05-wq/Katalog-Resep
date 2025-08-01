<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6 mt-4">
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800">Selamat datang, {{ Auth::user()->name }} 👋</h3>
                    <p class="text-gray-600 mt-1">Kelola resep favoritmu dengan cepat dan mudah.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <!-- Card: Lihat Resep -->
                    <a href="{{ route('recipes.index') }}"
                        class="group block bg-gray-100 hover:bg-indigo-50 border border-gray-200 hover:border-indigo-300 p-5 rounded-lg transition">
                        <h4 class="text-lg font-medium text-gray-800 group-hover:text-indigo-700">🍽️ Lihat Resep</h4>
                        <p class="text-sm text-gray-600 mt-1">Tampilkan dan kelola daftar resep makanan kamu.</p>
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
