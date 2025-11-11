<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Minuman;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ Total Admin
        $admintotal = Admin::count();

        // ✅ Jumlah Menu
        $jumlahmenu = Minuman::count();

        // ✅ Total Stok (penjumlahan semua stok di table minuman)
        $stok = Minuman::sum('stok');

        // ✅ Total Transaksi
        $transaksi = Penjualan::count();

        // ✅ Grafik 7 Hari Terakhir (Total Item Terjual)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i)->format('Y-m-d');

            // label grafik
            $chartLabels[] = Carbon::parse($tanggal)->format('d M');

            // hitung jumlah item terjual per hari
            $totalItem = DetailPenjualan::whereDate('created_at', $tanggal)->sum('jumlah');

            $chartData[] = $totalItem;
        }

        return view('home.dashboard', compact(
            'admintotal',
            'jumlahmenu',
            'stok',
            'transaksi',
            'chartLabels',
            'chartData'
        ));
    }
}
