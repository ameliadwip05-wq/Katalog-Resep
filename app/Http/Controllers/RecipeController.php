<?php

namespace App\Http\Controllers;

use App\Models\Recipe; 
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::latest()->get();
        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $data = $request->only('title', 'description');
    
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('recipes', 'public');
            $data['image'] = $imagePath;
        }
    
        Recipe::create($data);
    
        return redirect()->route('recipes.index')->with('success', 'Resep berhasil ditambahkan.');
    }
    

    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Data yang akan diupdate
        $data = $request->only('title', 'description');

        // Jika user mengupload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($recipe->image && \Storage::exists('public/' . $recipe->image)) {
                \Storage::delete('public/' . $recipe->image);
            }

            // Simpan gambar baru
            $path = $request->file('image')->store('recipes', 'public');
            $data['image'] = $path;
        }

        // Update ke database
        $recipe->update($data);

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil diperbarui.');
    }


    public function destroy(Recipe $recipe)
    {
        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil dihapus.');
    }
}
