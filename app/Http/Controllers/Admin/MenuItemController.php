<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    /**
     * Menampilkan daftar semua menu.
     */
    public function index()
    {
        // Ambil semua menu, diurutkan berdasarkan yang terbaru
        $menuItems = MenuItem::latest()->paginate(10);
        return view('admin.menu.index', compact('menuItems'));
    }

    /**
     * Menampilkan form untuk membuat menu baru.
     */
    public function create()
    {
        // Tidak perlu lagi mengambil data kategori
        return view('admin.menu.create');
    }

    /**
     * Menyimpan menu baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (tanpa category_id)
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_visible' => 'sometimes|boolean',
        ]);

        $imagePath = null;
        // 2. Handle Upload Gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
        }

        // 3. Simpan ke Database (tanpa category_id)
        MenuItem::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'is_visible' => $request->has('is_visible'),
            'image' => $imagePath,
            // Slug akan dibuat otomatis oleh Model jika Anda mengikuti saran sebelumnya
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit menu.
     */
    public function edit(MenuItem $menu)
    {
        // Tidak perlu lagi mengambil data kategori
        return view('admin.menu.edit', compact('menu'));
    }

    /**
     * Memperbarui data menu di database.
     */
    public function update(Request $request, MenuItem $menu)
    {
        // 1. Validasi Input (tanpa category_id)
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_visible' => 'sometimes|boolean',
        ]);

        $imagePath = $menu->image;
        // 2. Handle Upload Gambar (jika ada gambar baru)
        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menu_images', 'public');
        }

        // 3. Update data di Database (tanpa category_id)
        $menu->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'is_visible' => $request->has('is_visible'),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Menghapus menu dari database.
     */
    public function destroy(MenuItem $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}
