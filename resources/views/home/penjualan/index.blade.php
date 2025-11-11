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
        transform: translateY(-2px);
    }

    .btn-info {
        background-color: #6EC6B8 !important;
        border: none;
        color: #fff;
        font-weight: 500;
    }

    .btn-info:hover {
        background-color: #57B3A4 !important;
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

    .table tbody tr:hover {
        background-color: #F1F8EC;
        transform: scale(1.01);
    }

    .table-title-header {
        background-color: #e5f1d8;
        padding: 22px 30px;
        border-radius: 15px 15px 0 0;
        border-bottom: 2px solid #d6e8c7;
    }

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

    .table-card {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        background-color: #f7fdf2;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #e3eedc;
    }

    .table-wrapper {
        padding: 20px 25px;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="table-card">

            <div class="table-title-header d-flex justify-content-between align-items-center">
                <div>
                    <h4>Data Penjualan Matcha Monogatari</h4>
                    <p>Hari Ini</p>
                </div>
                <a href="{{ route('penjualan.create') }}" class="btn btn-success">
                    Tambah Penjualan
                </a>
            </div>

            <div class="table-wrapper">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($penjualan->isNotEmpty())
                <div class="table-responsive mt-3">
                    <table class="table align-middle text-center" id="dataTable">
                        <thead>
                            <tr>
                                <th>Nota</th>
                                <th>Tanggal</th>
                                <th>Total Harga</th>
                                <th>Diskon</th>
                                <th>Total Setelah Diskon</th>
                                <th>Bayar</th>
                                <th>Kembalian</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penjualan as $p)
                            <tr>
                                <td>{{ $p->no_nota }}</td>
                                <td>{{ $p->tgl }}</td>
                                <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>{{ $p->diskon }}%</td>
                                <td>Rp {{ number_format($p->total_diskon, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->bayar, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->kembali, 0, ',', '.') }}</td>
                                <td>
                                    @if ($p->status == 1)
                                        <span class="btn btn-success btn-sm">Berhasil</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('detailpenjualan.index', $p->id) }}" class="btn btn-info btn-sm">Detail Penjualan</a>
                                    @if ($p->status == 1)
                                        <a href="{{ route('penjualan.cetak', $p->id) }}" class="btn btn-primary btn-sm">Print</a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="alert alert-warning text-center mt-3">Belum ada data penjualan.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tambahan DataTables -->
@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable({
            language: {
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(disaring dari _MAX_ total data)",
                search: "Cari:",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'desc']]
        });
        }
    });
</script>

<style>
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    .dataTables_wrapper .dataTables_length select {
        border-radius: 6px;
        border: 1px solid #c8dabf;
        background-color: #f8fff4;
        padding: 4px 8px;
        color: var(--text-dark);
    }

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 6px;
        border: 1px solid #c8dabf;
        background-color: #f8fff4;
        padding: 4px 10px;
        color: var(--text-dark);
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        background-color: #f5fbef !important;
        border: 1px solid #d7e6cb !important;
        color: var(--text-dark) !important;
        border-radius: 6px;
        margin: 0 2px;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: var(--matcha-green) !important;
        color: #fff !important;
    }

    .dataTables_info {
        color: var(--text-dark);
        font-size: 0.9rem;
        margin-top: 10px;
    }
</style>
@endpush
@endsection
