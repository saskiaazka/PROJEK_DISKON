<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Admin;
use App\Models\Minuman;
use App\Models\DetailPenjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::latest()->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $admin = Admin::all();
        return view('home.penjualan.create', compact('admin'));
    }

    public function store(Request $request)
    {
        // No need to pass no_nota or tgl; model auto generates
        Penjualan::create([
            'total' => 0,
            'diskon' => 0,
            'total_diskon' => 0,
            'bayar' => 0,
            'kembali' => 0,
            'status' => false,
        ]);

        return redirect('/penjualan')->with('success', 'Transaksi baru berhasil dibuat!');
    }

    public function bayar(string $id, Request $request)
    {
        $penjualan = Penjualan::findOrFail($id);
        $validated = $request->validate([
            'total' => ['required','numeric','min:0'],
            'diskon' => ['required','numeric','min:1','max:99'],
            'total_diskon' => ['required','numeric','min:0'],
            'bayar' => ['required','numeric','min:0'],
            'kembali' => ['required','numeric','min:0'],
        ]);
        // $detailpenjualan = DetailPenjualan::query()
        //     ->select('id_penjualan', 'id_minuman', DetailPenjualan::raw('SUM(jumlah) as jml'))
        //     ->where('id_penjualan', $id)
        //     ->groupBy('id_minuman')
        //     ->get();
        $penjualan ->update([
            'total' => $validated['total'],
            'diskon' => $validated['diskon'],
            'total_diskon' => $validated['total_diskon'],
            'bayar' => $validated['bayar'],
            'kembali' => $validated['kembali'],
            'status' => 1,
        ]);
        // Cek stok
        // foreach ($detailpenjualan as $dp) {
        //     $minuman = Minuman::find($dp->id_minuman);
        //     if ($minuman->stok < $dp->jml) {
        //         return redirect('/detailpenjualan/' . $id)->with('error', 'Stok barang tidak mencukupi !!');
        //     }
        // }

        // Kurangi stok dan update penjualan


        return redirect('/penjualan')->with('success', 'Pembayaran berhasil diproses!');
    }

    public function cetak($id)
    {
        $penjualan = Penjualan::with('detail.minuman')->findOrFail($id);
        return view('home.penjualan.cetak', compact('penjualan'));
    }

    public function destroy(string $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil dihapus!');
    }
}
