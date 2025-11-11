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

    /* ===== Container Layout ===== */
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

    .table-header {
        background-color: #e5f1d8;
        padding: 22px 30px;
        border-bottom: 2px solid #d6e8c7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .table-header h4 {
        font-size: 1.6rem;
        color: #2e3d28;
        margin: 0;
        font-weight: 700;
    }

    .table-header p {
        margin: 0;
        color: #5c6f56;
    }

    .table-content {
        padding: 25px 30px;
    }

    /* ===== Buttons ===== */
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

    /* ===== Alerts ===== */
    .alert-success {
        background-color: #D8F0D1;
        color: var(--text-dark);
        border: 1px solid var(--matcha-green);
        border-radius: 8px;
        animation: fadeIn 0.7s ease;
    }

    /* ===== Table ===== */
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

    /* ===== Animations ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="table-card">
    <div class="table-header">
        <div>
            <h4>👩‍💼 Admin Matcha Monogatari</h4>
            <p>Data admin hari ini</p>
        </div>
        <a class="btn btn-primary d-flex align-items-center gap-2" href="{{ route('admin.create') }}">
            <i class="bi bi-plus-circle"></i> Tambah Admin</a>
    </div>

    <div class="table-content">
        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($admin->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Admin</th>
                            <th>Username</th>
                            <th>No Telepon</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admin as $adm)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-medium">{{ $adm->namaadmin }}</td>
                                <td>{{ $adm->username }}</td>
                                <td>{{ $adm->notelp }}</td>
                                <td>
                                    <a class="btn btn-warning btn-sm me-1"
                                       href="{{ route('admin.edit', $adm->id) }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin mau hapus admin ini?')"
                                       href="{{ route('admin.destroy', $adm->id) }}">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                <p>Tidak ada data admin.</p>
            </div>
        @endif
    </div>
</div>
@endsection
