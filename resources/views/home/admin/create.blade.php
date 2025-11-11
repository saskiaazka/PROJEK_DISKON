@extends('layouts.master')

@section('content')

<!-- Matcha Theme Style -->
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
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: #a7c957;
        box-shadow: 0 0 6px rgba(167, 201, 87, 0.5);
    }

    .btn-primary {
        background-color: #6a994e;
        border-color: #6a994e;
        border-radius: 10px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #52734d;
        border-color: #52734d;
    }

    .btn-warning {
        background-color: #ffb703;
        border-radius: 10px;
        color: #fff;
        font-weight: 500;
    }

    .btn-warning:hover {
        background-color: #e09e00;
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
</style>

<!-- Bread crumb -->

<!-- Form Card -->

<style>
    body {
        background-color: #f3f7f0;
        font-family: 'Poppins', sans-serif;
    }
    /* style lain tetap sama seperti punyamu */
</style>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block">
                <h4 class="card-title">Tambah Data Admin Matcha Monogatari</h4>
                <h6 class="card-subtitle">Hari Ini <code>.table</code></h6>

                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Admin</label>
                        <input type="text" class="form-control" name="namaadmin"
                            value="{{ old('namaadmin') }}" />
                        @error('namaadmin')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username"
                            value="{{ old('username') }}" />
                        @error('username')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input type="tel" class="form-control" name="notelp"
                            value="{{ old('notelp') }}" />
                        @error('notelp')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" />
                        @error('password')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a class="btn btn-warning" href="{{ route('admin.index') }}">Kembali</a>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
