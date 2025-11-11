@extends('layouts.master')
@section('content')

<style>
    /* 🌿 Tema Matcha Monogatari - Green Serenity */
    body {
        background-color: #f4f8f5;
        font-family: "Poppins", sans-serif;
    }

    .page-titles {
        background: linear-gradient(to right, #dcedc8, #c8e6c9);
        border-radius: 12px;
        padding: 20px 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .text-themecolor {
        color: #2e7d32 !important;
        font-weight: 700;
    }

    .breadcrumb {
        background-color: transparent;
    }

    .breadcrumb-item a {
        color: #66bb6a;
    }

    .breadcrumb-item.active {
        color: #33691e;
        font-weight: 500;
    }

    .card {
        border: none;
        border-radius: 18px;
        background-color: #ffffff;
        box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.07);
        transition: 0.3s ease;
    }

    .card:hover {
        transform: translateY(-4px);
    }

    .card-title {
        color: #388e3c;
        font-weight: 600;
    }

    .card-subtitle {
        color: #81c784;
        font-size: 0.9rem;
    }

    .form-label {
        color: #2e7d32;
        font-weight: 500;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1px solid #a5d6a7;
        background-color: #fcfcfc;
    }

    .form-control:focus,
    .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 187, 106, 0.3);
        border-color: #81c784;
    }

    .alert-danger {
        background-color: #f8d7da;
        border: none;
        color: #b71c1c;
        border-radius: 8px;
    }

    .btn-primary {
        background-color: #66bb6a;
        border-color: #66bb6a;
        font-weight: 500;
        border-radius: 10px;
    }

    .btn-primary:hover {
        background-color: #558b2f;
        border-color: #558b2f;
    }

    .btn-warning {
        background-color: #f9a825;
        color: #fff;
        border-radius: 10px;
        font-weight: 500;
        border: none;
    }

    .btn-warning:hover {
        background-color: #fbc02d;
    }

    .table {
        color: #2e7d32;
    }

    code {
        color: #81c784;
        font-weight: 600;
    }
</style>

<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- End Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->

<!-- ============================================================== -->
<!-- Start Page Content -->
<!-- ============================================================== -->
<div class="row">
    <!-- Column -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block p-4">
                <h4 class="card-title mb-3">Tambah Menu Minuman Matcha Monogatari</h4>
                <h6 class="card-subtitle mb-4">Hari Ini <code>.table</code></h6>
                <div class="table-responsive">
                    <table class="table">
                        <form action="{{ route('detailpenjualan.store', $penjualan->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">ID Penjualan</label>
                                <input type="text" class="form-control" name="id_penjualan"
                                    value="{{ $penjualan->id }}" readonly />
                            </div>

                            @error('jumlah')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mb-3">
                                <label class="form-label">Nama Minuman</label>
                                <select id="select-minuman" class="form-select form-control" name="id_minuman" required>
                                    <option value="">Pilih Minuman</option>
                                    @foreach ($minuman as $m)
                                        <option value="{{ $m->id }}" data-gambar="{{ $m->gambar }}" data-harga="{{ $m->harga }}" data-stok="{{ $m->stok }}">
                                            {{ $m->namaminuman }} - Stok: {{ $m->stok }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- preview gambar & stok -->
                                <div id="minuman-preview" style="margin-top:10px; display:none;">
                                    <img id="preview-img" src="" alt="Preview" style="width:120px; height:auto; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.08);" />
                                    <div id="preview-stok" style="margin-top:6px; color:#2e7d32; font-weight:600;"></div>
                                </div>
                            </div>

                            @error('id_minuman')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah"
                                    value="{{ old('jumlah') }}" min="1" />
                            </div>

                            @error('jumlah')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input id="input-harga" type="number" class="form-control" name="harga"
                                    value="{{ old('harga') }}" />
                            </div>

                            @error('harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <button class="btn btn-primary" type="submit">💾 Simpan</button>
                            <a class="btn btn-warning" href="{{ route('detailpenjualan.index', $penjualan->id) }}">↩
                                Kembali</a>
                        </form>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Column -->
</div>
<!-- ============================================================== -->
<!-- End Page Content -->
<!-- ============================================================== -->

@endsection

@push('scripts')
<script>
    (function(){
        const select = document.getElementById('select-minuman');
        const preview = document.getElementById('minuman-preview');
        const img = document.getElementById('preview-img');
        const stokEl = document.getElementById('preview-stok');
        const hargaInput = document.getElementById('input-harga');

        function handleSelectChange(e){
            const opt = select.options[select.selectedIndex];
            if(!opt || !opt.value){
                preview.style.display = 'none';
                img.src = '';
                stokEl.textContent = '';
                hargaInput.value = '';
                return;
            }

            const gambar = opt.dataset.gambar || '';
            const harga = opt.dataset.harga || '';
            const stok = opt.dataset.stok || '';

            if(gambar){
                // try primary folder 'image', fallback to 'images'
                const primary = '{{ url('image') }}/' + gambar;
                const fallback = '{{ url('images') }}/' + gambar;

                img.onerror = function(){
                    // if primary failed, try fallback
                    img.onerror = null;
                    img.src = fallback;
                };

                img.src = primary;
                img.alt = opt.text;
                preview.style.display = 'block';
            } else {
                img.src = '';
                preview.style.display = 'none';
            }

            stokEl.textContent = 'Stok: ' + stok;
            if(hargaInput && harga !== '') hargaInput.value = harga;
        }

        select.addEventListener('change', handleSelectChange);
        // also respond to click so price fills when user clicks an option (some browsers/flows)
        select.addEventListener('click', handleSelectChange);

        // initialize if old value exists
        document.addEventListener('DOMContentLoaded', function(){
            // if there's a preselected value (old input), trigger change
            if(select.value){
                const ev = new Event('change');
                select.dispatchEvent(ev);
            }
        });
    })();
</script>
@endpush
