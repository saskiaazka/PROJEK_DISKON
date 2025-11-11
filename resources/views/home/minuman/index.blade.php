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

    .table-card {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        background-color: #f7fdf2;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #e3eedc;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 0.8s ease;
    }

    .table-title-header {
        background-color: #e5f1d8;
        padding: 22px 30px;
        border-bottom: 2px solid #d6e8c7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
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

    .table-wrapper {
        padding: 25px 30px;
    }

    .card {
        background-color: transparent;
        border: none;
        box-shadow: none;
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

    .btn-info {
        background-color: #6EC6B8;
        border: none;
        color: #fff;
        font-weight: 500;
    }

    .btn-info:hover {
        background-color: #57B3A4;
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

    .table td {
        color: var(--text-dark);
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: #F1F8EC;
        transform: scale(1.01);
    }

    .alert-info {
        background-color: #D8F0D1;
        color: var(--text-dark);
        border: 1px solid var(--matcha-green);
        border-radius: 8px;
        animation: fadeIn 0.7s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

<div class="table-card">
    <div class="table-title-header">
        <div>
            <h4>Menu Minuman Matcha Monogatari</h4>
            <p>Matcha Series Lovers</p>
        </div>
        <a class="btn btn-primary d-flex align-items-center" href="{{ route('minuman.create') }}">
            <i class="bi bi-plus-circle"></i> Tambah Menu Minuman
        </a>
    </div>

    <div class="table-wrapper">
        <div>
            @if (session('success'))
                <div class="alert alert-info">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        @if($minuman->isNotEmpty())
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Minuman</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($minuman as $m)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @empty($m->gambar)
                                    <img src="{{ url('images/icedmatchalatte.jpeg') }}" alt=""
                                        style="width: 100px; height: auto;">
                                @else
                                    <img src="{{ url('images') }}/{{ $m->gambar }}" alt=""
                                        style="width: 100px; height: auto;">
                                @endempty
                            </td>
                            <td>{{ $m->namaminuman }}</td>
                            <td>{{ $m->harga }}</td>
                            <td>{{ $m->stok }}</td>
                            <td>
                                <form action="{{ route('minuman.restock', $m->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="number" name="jumlah_restock" min="1"
                                        style="width:60px; height:28px; border-radius:6px; border:1px solid #a7c957; text-align:center;"
                                        required>
                                    <button type="submit" class="btn btn-info" style="padding:6px 8px;">Tambah</button>
                                </form>
                                <a class="btn btn-warning" href="{{ route('minuman.edit', $m->id) }}">Edit</a>
                                <a class="btn btn-danger"
                                    onclick="return confirm('Yakin mau hapus menu minuman ini?')"
                                    href="{{ route('minuman.destroy', $m->id) }}">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mt-3">Belum ada data minuman yang tersedia.</div>
        @endif
    </div>
</div>

@endsection
