<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Minuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenjualanController extends Controller
{
    /**
     * Menampilkan detail penjualan berdasarkan ID penjualan
     */
    public function index($id)
{
    $id_penjualan = $id;
    $penjualan = Penjualan::findOrFail($id_penjualan);

    $detailpenjualan = DetailPenjualan::query()
    ->select('id_penjualan', 'id_minuman', DB::raw('SUM(jumlah) as jml'))
    ->where('id_penjualan', $id_penjualan)
    ->groupBy('id_minuman', 'id_penjualan')
    ->with('minuman')
    ->get();


    return view('home.detailpenjualan.index', compact('id_penjualan', 'detailpenjualan', 'penjualan'));
}

    /**
     * Form untuk menambah detail penjualan
     */
    public function create($id)
    {
        $id_penjualan = $id;
        $penjualan = Penjualan::findOrFail($id);
        $minuman = Minuman::all();

        return view('home.detailpenjualan.create', compact('id_penjualan', 'minuman', 'penjualan'));
    }

    /**
     * Show form to edit aggregated detail (id_penjualan + id_minuman)
     */
    public function edit($id_penjualan, $id_minuman)
    {
        $penjualan = Penjualan::findOrFail($id_penjualan);
        $minuman = Minuman::findOrFail($id_minuman);

        // total current jumlah for this minuman in the penjualan
        $currentTotal = DetailPenjualan::where('id_penjualan', $id_penjualan)
            ->where('id_minuman', $id_minuman)
            ->sum('jumlah');

        return view('home.detailpenjualan.edit', compact('id_penjualan', 'penjualan', 'minuman', 'currentTotal'));
    }

    /**
     * Simpan detail penjualan baru
     */
    public function store(Request $request, $id)
{
    $id_penjualan = $id;
    $minuman = Minuman::findOrFail($request->id_minuman);

    // ✅ Validasi stok
    if ($minuman->stok < $request->jumlah) {
        return redirect()->route('detailpenjualan.create', $id_penjualan)
            ->with('error', 'Stok barang tidak mencukupi!');
    }

    // ✅ Simpan ke database
    DetailPenjualan::create([
        'id_penjualan' => $id_penjualan,
        'id_minuman' => $request->id_minuman,
        'jumlah' => $request->jumlah,
        'subtotal' => '0',
    ]);

    // ✅ Kurangi stok minuman secara otomatis
    $minuman->stok -= $request->jumlah;
    $minuman->save();

    return redirect()->route('detailpenjualan.index', $id_penjualan)
        ->with('success', 'Data berhasil ditambahkan dan stok otomatis berkurang!');
}


    /**
     * Hapus data detail penjualan berdasarkan id_penjualan dan id_minuman
     * (index shows aggregated rows grouped by id_minuman)
     */
    public function destroy($id_penjualan, $id_minuman)
    {
        // delete all detail records for this penjualan + minuman
        DetailPenjualan::where('id_penjualan', $id_penjualan)
            ->where('id_minuman', $id_minuman)
            ->delete();

        return redirect()->route('detailpenjualan.index', $id_penjualan)
            ->with('success', 'Detail penjualan berhasil dihapus!');
    }

    /**
     * Update aggregated detail quantity for a minuman in a penjualan
     */
    public function update(Request $request, $id_penjualan, $id_minuman)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:0',
        ]);

        $newTotal = (int) $request->jumlah;

        $minuman = Minuman::findOrFail($id_minuman);

        // current total quantity in DB
        $currentTotal = DetailPenjualan::where('id_penjualan', $id_penjualan)
            ->where('id_minuman', $id_minuman)
            ->sum('jumlah');

        // compute difference to adjust stock (positive means increase in order -> reduce stock)
        $diff = $newTotal - $currentTotal;

        if ($diff > 0 && $minuman->stok < $diff) {
            return redirect()->route('detailpenjualan.edit', [$id_penjualan, $id_minuman])
                ->with('error', 'Stok barang tidak mencukupi untuk penambahan jumlah.');
        }

        // delete existing rows and create a single aggregated row (simpler)
        DetailPenjualan::where('id_penjualan', $id_penjualan)
            ->where('id_minuman', $id_minuman)
            ->delete();

        if ($newTotal > 0) {
            DetailPenjualan::create([
                'id_penjualan' => $id_penjualan,
                'id_minuman' => $id_minuman,
                'jumlah' => $newTotal,
                'subtotal' => 0,
            ]);
        }

        // adjust stock
        $minuman->stok -= $diff;
        $minuman->save();

        return redirect()->route('detailpenjualan.index', $id_penjualan)
            ->with('success', 'Detail penjualan berhasil diperbarui!');
    }
}
