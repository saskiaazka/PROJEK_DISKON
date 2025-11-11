@extends('layouts.master')

@section('content')

<!-- 🌿 Matcha Modern Style -->
<style>
    body {
        background-color: #f3f7f0;
        font-family: 'Poppins', sans-serif;
    }

    .page-titles {
        background: linear-gradient(90deg, #a7c957, #cfe1b9);
        padding: 20px 25px;
        border-radius: 15px;
        color: #2f3e1e;
        box-shadow: 0 2px 10px rgba(163, 177, 138, 0.3);
    }

    .text-themecolor {
        color: #4c6b32 !important;
        font-weight: 600;
    }

    .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }

    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(163, 177, 138, 0.25);
        background-color: #fff;
        animation: fadeInUp 0.6s ease;
    }

    .card-title {
        color: #4c6b32;
        font-weight: 600;
    }

    .card-subtitle {
        color: #7a8b62;
        margin-bottom: 1.5rem;
    }

    .form-label {
        color: #4c6b32;
        font-weight: 500;
    }

    .form-control {
        border: 1px solid #d7e3b8;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #a7c957;
        box-shadow: 0 0 6px rgba(167, 201, 87, 0.4);
    }

    .btn {
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #6a994e;
        border-color: #6a994e;
        color: #fff;
        box-shadow: 0 3px 6px rgba(106, 153, 78, 0.3);
    }

    .btn-primary:hover {
        background-color: #52734d;
        border-color: #52734d;
        transform: translateY(-2px);
    }

    .btn-warning {
        background-color: #ffb703;
        color: #fff;
        box-shadow: 0 3px 6px rgba(255, 183, 3, 0.3);
    }

    .btn-warning:hover {
        background-color: #e09e00;
        transform: translateY(-2px);
    }

    .alert-danger {
        background-color: #ffe3e3;
        color: #a30000;
        border: none;
        border-radius: 8px;
    }

    .card-block {
        padding: 30px;
    }

    /* Animasi lembut */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


<!-- Form Card -->
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block">
                <h4 class="card-title">Edit Data Admin Matcha Monogatari</h4>
                <h6 class="card-subtitle">Hari Ini <code>.table</code></h6>
                <div class="table-responsive">
                    <table class="table" id="dataTable">
                        <form action="{{ route('admin.update', $admin->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Admin</label>
                                <input type="text" class="form-control" name="namaadmin"
                                       value="{{ $admin->namaadmin }}" />
                            </div>
                            @error('namaadmin')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mb-3">
                                <label class="form-label">No Telepon</label>
                                <input type="tel" class="form-control" name="notelp"
                                       value="{{ $admin->notelp }}" />
                            </div>
                            @error('notelp')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <button class="btn btn-primary" type="submit">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('admin.index') }}">Kembali</a>
                        </form>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
