@extends('layouts.master')
@section('content')
<style>

    :root {
        --matcha-bg: #E9F4E1;
        --matcha-card: #F9FFF5;
        --matcha-green: #A8C686;
        --matcha-dark: #6E8C60;
        --text-dark: #2E3B2F;
        --accent-yellow: #F5E8A0;
    }

    body {
        background-color: var(--matcha-bg);
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
    }

    .page-titles {
        background-color: var(--matcha-bg);
        padding-bottom: 0;
        animation: fadeInDown 0.8s ease;
    }

    .page-titles h3 {
        color: var(--text-dark);
        font-weight: 700;
    }

    .breadcrumb {
        margin-top: 0.25rem;
        background-color: transparent;
    }

    .breadcrumb a {
        color: var(--matcha-dark);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .breadcrumb a:hover {
        color: var(--matcha-green);
    }

    .card {
        background-color: var(--matcha-card);
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 0.9s ease;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .btn {
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: var(--matcha-green);
        border: none;
        color: var(--text-dark);
        font-weight: 600;
        box-shadow: 0 3px 6px rgba(168, 198, 134, 0.4);
    }

    .btn-primary:hover {
        background-color: var(--matcha-dark);
        color: #fff;
        box-shadow: 0 4px 8px rgba(108, 139, 93, 0.4);
        transform: translateY(-2px);
    }

    .btn-warning {
        background-color: #F9E49A;
        border: none;
        color: var(--text-dark);
        font-weight: 500;
    }

    .btn-warning:hover {
        background-color: #f7da73;
        transform: scale(1.03);
    }

    .btn-danger {
        background-color: #F8C8C8;
        border: none;
        color: #802020;
        font-weight: 500;
    }

    .btn-danger:hover {
        background-color: #f6b0b0;
        transform: scale(1.03);
    }

    .alert-success {
        background-color: #D8F0D1;
        color: var(--text-dark);
        border: 1px solid var(--matcha-green);
        border-radius: 8px;
        animation: fadeIn 0.7s ease;
    }

    .table {
        border-radius: 10px;
        overflow: hidden;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .table thead {
        background-color: #DDEDD1;
    }

    .table th {
        color: var(--text-dark);
        font-weight: 600;
    }

    .table td {
        color: var(--text-dark);
    }

    .table tbody tr {
        transition: background-color 0.25s ease, transform 0.15s ease;
    }

    .table tbody tr:hover {
        background-color: #F1F8EC;
        transform: scale(1.01);
    }

    .empty-state {
        text-align: center;
        padding: 2rem 0;
        color: #70856E;
        animation: fadeIn 1s ease;
    }

    .empty-state i {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.5rem;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ====== TOMBOL BAYAR (btn-warning) HIJAU MATCHA SOFT ====== */
.btn-warning {
    background-color: #D9F2C7 !important; /* hijau matcha soft */
    border: none !important;
    color: var(--text-dark) !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background-color: #C9E8B4 !important; /* versi hover */
    transform: scale(1.03);
}

/* ====== MODAL MATCHA SOFT ====== */
.modal-header.bg-success {
    background-color: #D9F2C7 !important; /* header hijau soft */
    color: var(--text-dark) !important;
}

.modal-header .close span {
    color: var(--text-dark) !important;
}

.modal-content {
    background-color: #F9FFF5 !important; /* background modal matcha card */
    border-radius: 12px;
}

/* ====== TOMBOL KONFIRMASI BAYAR (btn-success) ====== */
.btn-success {
    background-color: #A8C686 !important; /* matcha green */
    border: none !important;
    color: #2E3B2F !important;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-success:hover {
    background-color: #6E8C60 !important; /* gelap */
    color: #fff !important;
    transform: translateY(-2px);
}

/* ====== TOMBOL BATAL (btn-secondary) MATCHA SOFT ====== */
.btn-secondary {
    background-color: #DDE7D4 !important; /* soft green grey */
    border: none !important;
    color: #2E3B2F !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background-color: #C8D7BE !important;
    transform: scale(1.03);
}

/* Header judul menyatu dengan tabel */
.table-title-header {
    background-color: #e5f1d8;  /* matcha soft */
    padding: 22px 30px;
    border-radius: 15px 15px 0 0;
    border-bottom: 2px solid #d6e8c7;
}

/* Judul */
.table-title-header h4 {
    font-size: 1.6rem;
    color: #2e3d28;
    margin: 0;
    font-weight: 700;
}

.table-title-header p {
    margin: 0;
    color: #5c6f56;
}

/* Wrapper tabel */
.table-card {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    background-color: #f7fdf2;
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid #e3eedc;
}

/* Biar tabelnya panjang */
.table-wrapper {
    padding: 20px 25px;
}




</style>
<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                   <div class="table-card">

    <div class="table-title-header d-flex justify-content-between align-items-center">
        <div>
            <h4>Detail Penjualan : {{ $id_penjualan }}</h4>
        </div>

        <a href="{{ route('detailpenjualan.create', $id_penjualan) }}"
           class="btn btn-success soft-add-btn">
            Tambah Produk
        </a>
    </div>

    <div class="table-wrapper">
            <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card table-card p-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>Nama Minuman</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach ($detailpenjualan as $dp)
                                    <tr>
                                        <td>{{ $dp->minuman->namaminuman }}</td>
                                        <td>{{ $dp->jml }}</td>
                                        <td>Rp {{ number_format($dp->jml * $dp->minuman->harga, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('detailpenjualan.edit', [$id_penjualan, $dp->id_minuman]) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="{{ route('detailpenjualan.destroy', [$id_penjualan, $dp->id_minuman]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus semua item ini dari penjualan?')">Delete</a>
                                        </td>
                                    </tr>
                                    @php $grandTotal += $dp->minuman->harga * $dp->jml; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th colspan="3" class="text-end">Total</th>
                                    <th>Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-3">
                        <button type="button"
                            class="btn btn-warning{{ $penjualan->status == 1 ? 'disabled' : '' }}"
                            data-toggle="modal"
                            data-target="{{ $penjualan->status == 1 ? '' : '#exampleModal' . $id_penjualan }}"
                            @if ($penjualan->status == 1) aria-disabled="true"
                            title="Transaksi sudah selesai, tidak dapat melakukan pembayaran" @endif>
                            Bayar
                        </button>
                        <a class="btn btn-secondary" href="{{ route('penjualan.index') }}">
                            Kembali ke Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div class="modal fade" id="exampleModal{{ $id_penjualan }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="exampleModalLabel">Pembayaran</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('penjualan.bayar', $id_penjualan) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">ID Penjualan</label>
                        <input type="text" class="form-control" name="id_penjualan"
                            value="{{ $id_penjualan }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Total Bayar</label>
                        <input type="number" class="form-control" name="total"
                            id="total{{ $id_penjualan }}" value="{{ $grandTotal }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Diskon (%)</label>
                        <input type="number" class="form-control" name="diskon"
                            id="diskon{{ $id_penjualan }}" value="1" min="1" max="99" required>
                        <small class="text-muted">Masukkan antara 1 - 99%</small>
                    </div>
                    <div class="mb-3">
                        <label>Total Setelah Diskon</label>
                        <input type="number" class="form-control" name="total_diskon"
                            id="total_diskon{{ $id_penjualan }}" value="{{ $grandTotal }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Bayar</label>
                        <input type="number" class="form-control" name="bayar"
                            id="bayar{{ $id_penjualan }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Kembalian</label>
                        <input type="number" class="form-control" name="kembali"
                            id="kembali{{ $id_penjualan }}" readonly>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Konfirmasi Bayar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script Hitung Otomatis -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const total = document.getElementById('total{{ $id_penjualan }}');
        const diskon = document.getElementById('diskon{{ $id_penjualan }}');
        const totalSetelahDiskon = document.getElementById('total_diskon{{ $id_penjualan }}');
        const bayar = document.getElementById('bayar{{ $id_penjualan }}');
        const kembali = document.getElementById('kembali{{ $id_penjualan }}');

        function hitungTotal() {
            let totalVal = parseFloat(total.value) || 0;
            let diskonVal = parseFloat(diskon.value) || 0;
            if (diskonVal < 1) diskon.value = 1;
            if (diskonVal > 99) diskon.value = 99;
            let totalDiskon = totalVal - (totalVal * diskonVal / 100);
            totalSetelahDiskon.value = totalDiskon.toFixed(0);
            hitungKembalian();
        }

        function hitungKembalian() {
            let totalVal = parseFloat(totalSetelahDiskon.value) || 0;
            let bayarVal = parseFloat(bayar.value) || 0;
            kembali.value = bayarVal - totalVal >= 0 ? bayarVal - totalVal : 0;
        }

        if (total && bayar && kembali && diskon) {
            diskon.addEventListener('input', hitungTotal);
            bayar.addEventListener('input', hitungKembalian);
        }
    });
</script>
@endsection
