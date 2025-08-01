<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            Edit Resep: {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-white shadow rounded-lg p-6">
                <form method="POST" action="{{ route('recipes.update', $recipe->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Judul Resep</label>
                        <input type="text" name="title" id="title"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ old('title', $recipe->title) }}" required>
                        @error('title')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="description" id="description" rows="5"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            required>{{ old('description', $recipe->description) }}</textarea>
                        @error('description')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-700">Gambar Resep</label>
                        
                        @if ($recipe->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $recipe->image) }}" alt="Gambar Resep"
                                     class="w-40 h-28 object-cover rounded-md border">
                            </div>
                        @endif

                        <input type="file" name="image" id="image"
                            class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md mt-1 file:bg-gray-100 file:border-0 file:px-3 file:py-1.5 file:mr-4 file:rounded file:text-sm file:font-semibold file:text-indigo-600 hover:file:bg-gray-200">
                        @error('image')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end">
                        <a href="{{ route('recipes.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded mr-2">
                            Batal
                        </a>
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-dark px-4 py-2 rounded">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
