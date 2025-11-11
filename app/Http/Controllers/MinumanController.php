<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Minuman;

class MinumanController extends Controller
{
    public function index()
    {
        $minuman = Minuman::all();
        return view('home.minuman.index', compact('minuman'));
    }

    public function create()
    {
        return view('home.minuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'namaminuman' => 'required|max:20',
            'harga' => 'required',
            'stok' => 'required'
        ]);

        // upload gambar
        if ($request->hasFile('gambar')) {
            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $fileName);
        } else {
            $fileName = 'icedmatchalatte.jpeg';   // default harus ada di public/images
        }

        Minuman::create([
            'gambar' => $fileName,
            'namaminuman' => $request->namaminuman,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('minuman.index')->with('success', 'Data Menu Minuman berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $minuman = Minuman::findOrFail($id);
        return view('home.minuman.edit', compact('minuman'));
    }

    public function restock(Request $request, $id)
{
    $request->validate([
        'jumlah_restock' => 'required|integer|min:1'
    ]);

    $minuman = Minuman::findOrFail($id);

    // ✅ Tambah stok otomatis
    $minuman->stok += $request->jumlah_restock;
    $minuman->save();

    return back()->with('success', 'Stok berhasil ditambahkan!');
}

    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'namaminuman' => 'required|max:20',
            'harga' => 'required',
            'stok' => 'required',
        ]);

        $minuman = Minuman::findOrFail($id);

        if ($request->hasFile('gambar')) {

            // hapus gambar lama (asal bukan default)
            if ($minuman->gambar &&
                $minuman->gambar != 'matcha.jpg' &&
                file_exists(public_path('image/' . $minuman->gambar)))
            {
                unlink(public_path('image/' . $minuman->gambar));
            }

            // upload gambar baru
            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);

        } else {
            $fileName = $minuman->gambar;
        }

        $minuman->update([
            'gambar' => $fileName,
            'namaminuman' => $request->namaminuman,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('minuman.index')->with('success', 'Data Menu Minuman berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $minuman = Minuman::findOrFail($id);

        // hapus gambar jika bukan default
        if ($minuman->gambar &&
            $minuman->gambar != 'matcha.jpg' &&
            file_exists(public_path('image/' . $minuman->gambar)))
        {
            unlink(public_path('image/' . $minuman->gambar));
        }

        $minuman->delete();

        return redirect()->route('minuman.index')->with('success', 'Data Menu Minuman berhasil dihapus!');
    }
}
