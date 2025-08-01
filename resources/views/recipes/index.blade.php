<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Daftar Resep</h2>
    </x-slot>

    <div class="py-10 bg-gray-50">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 mt-2">
            <a href="{{ route('recipes.create') }}" class="mb-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-dark px-4 py-2 rounded shadow">
                + Tambah Resep
            </a>

            <div class="bg-white shadow rounded-lg p-6 space-y-6">
                @forelse ($recipes as $recipe)
                    <div class="flex flex-col md:flex-row md:items-start gap-4 border-b pb-4">
                        @if ($recipe->image)
                            <img src="{{ asset('storage/' . $recipe->image) }}" alt="Gambar Resep"
                            style="width: 160px; height: 120px; object-fit: cover;" class="rounded-md border">
                        @endif

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $recipe->title }}</h3>
                            <p class="text-gray-600 mt-1">{{ Str::limit($recipe->description, 100) }}</p>
                            <div class="mt-3 flex  gap-3">
                                <a href="{{ route('recipes.edit', $recipe) }}" title="Edit" class="text-indigo-600 hover:text-indigo-800">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>
                            
                                <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" onsubmit="return confirm('Yakin?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="text-red-600 hover:text-red-800 inline-flex items-center">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>
                            </div>
                            
                            
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada resep ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
