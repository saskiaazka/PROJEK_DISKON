@extends('layouts.master')
@section('content')

<style>
    :root {
        --matcha-bg: #E9F4E1;
        --matcha-card: #FFFFFF;
        --matcha-green: #A8C686;
        --matcha-dark: #6E8C60;
        --text-dark: #2E3B2F;
        --accent-light: #DDEDD1;
    }

    body {
        background-color: var(--matcha-bg);
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
    }

    /* ===== Card Style (sama seperti Detail Penjualan) ===== */
    .card {
        background-color: var(--matcha-card);
        border: 1px solid #E2EEDC;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(150, 170, 130, 0.15);
        animation: fadeInUp 0.7s ease;
    }

    .card-body {
        padding: 2rem;
    }

    /* ===== Title Header (sama seperti Detail Penjualan) ===== */
    .table-title-header {
        background-color: var(--accent-light);
        padding: 22px 30px;
        border-radius: 15px 15px 0 0;
        border-bottom: 2px solid #d6e8c7;
    }

    .table-title-header h4 {
        font-size: 1.6rem;
        color: var(--matcha-dark);
        margin: 0;
        font-weight: 700;
    }

    .table-title-header p {
        margin: 0;
        color: #5c6f56;
        font-weight: 400;
    }

    /* ===== Form & Input ===== */
    .form-label {
        color: var(--matcha-dark);
        font-weight: 600;
    }

    .form-select,
    .form-control {
        border-radius: 10px;
        border: 1px solid #d6e8c7;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: var(--matcha-green);
        box-shadow: 0 0 6px rgba(168, 198, 134, 0.4);
    }

    /* ===== Buttons ===== */
    .btn {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: var(--matcha-green);
        border: none;
        color: var(--text-dark);
        box-shadow: 0 3px 6px rgba(168, 198, 134, 0.4);
    }

    .btn-primary:hover {
        background-color: var(--matcha-dark);
        color: #fff;
        transform: translateY(-2px);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="table-title-header">
                <h4>🧾 Tambah Penjualan</h4>
                <p>Lengkapi data berikut untuk menambahkan penjualan baru</p>
            </div>
            <div class="card-body">
                <form action="/penjualan/simpan" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Pilih Admin</label>
                        <select class="form-select form-select-lg form-control" name="id_admin" id="" required>
                            <option value="">Pilih Admin</option>
                            @foreach($admin as $adm)
                                <option value="{{ $adm->id_admin }}">{{ $adm->namaadmin }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-save2 me-1"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
