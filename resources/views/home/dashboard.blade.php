@extends('layouts.master')
@section('content')

<style>
/* 🌿 Tema Matcha Monogatari Konsisten */
body {
    background-color: #E9F4E1;
    font-family: "Poppins", sans-serif;
    color: #2E3B2F;
}

/* 🌿 Card Utama */
.card {
    border: none;
    border-radius: 18px;
    background-color: #F9FFF5;
    box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    animation: fadeInUp 0.8s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0px 8px 24px rgba(163, 177, 138, 0.25);
}

/* 🌿 Header di dalam card */
.dashboard-header {
    margin-bottom: 25px;
}

.dashboard-header h4 {
    color: #2E3B2F;
    font-weight: 700;
    font-size: 1.6rem;
    margin-bottom: 4px;
}

.dashboard-header p {
    color: #70856E;
    font-size: 0.95rem;
    margin-bottom: 0;
}

/* 🌸 Card Statistik */
.stats-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 25px 28px;
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.08);
}

.stats-card h6 {
    color: #4c6b32;
    font-weight: 500;
    font-size: 0.95rem;
    margin-bottom: 6px;
}

.stats-card h3 {
    color: #2e3b2f;
    font-weight: 700;
    font-size: 1.6rem;
    margin: 0;
}

.stats-card .icon {
    font-size: 2.3rem;
    color: #6a994e;
    background: #e9f5d6;
    padding: 10px 14px;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(106, 153, 78, 0.15);
    transition: all 0.3s ease;
}

.stats-card .icon:hover {
    background: #d7edc0;
    transform: scale(1.08);
}

/* 🌿 Grafik Penjualan */
.card .card-block {
    padding: 30px 35px;
    background-color: #ffffff;
    border-radius: 15px;
}

.card-title {
    color: #4c6b32;
    font-weight: 600;
    margin-bottom: 18px;
}

/* ✨ Animasi */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<!-- Card Utama -->
<div class="row">
    <div class="col-lg-12">
        <div class="card p-4">
            <div class="dashboard-header">
                <h4>📊 Dashboard Matcha Monogatari</h4>
                <p>Statistik dan aktivitas terkini</p>
            </div>

            <!-- Statistik Cards -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stats-card">
                        <div>
                            <h6>Admin </h6>
                            <h3>{{ $admintotal ?? 0 }}</h3>
                        </div>
                        <div class="icon"><i class="fas fa-mug-hot"></i></div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stats-card">
                        <div>
                            <h6>Jumlah Menu</h6>
                            <h3>{{ $jumlahmenu ?? 0 }}</h3>
                        </div>
                        <div class="icon"><i class="fas fa-cash-register"></i></div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stats-card">
                        <div>
                            <h6>Stok</h6>
                            <h3>{{ $stok ?? 0 }}</h3>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stats-card">
                        <div>
                            <h6>Transaksi</h6>
                            <h3>{{ $transaksi ?? 0 }}</h3>
                        </div>
                        <div class="icon"><i class="fas fa-boxes"></i></div>
                    </div>
                </div>
            </div>
            

            <!-- Grafik Penjualan -->
            <div class="card-block">
                <h4 class="card-title">Grafik Penjualan 7 Hari Terakhir</h4>
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels ?? []) !!},
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: {!! json_encode($chartData ?? []) !!},
                borderColor: '#6a994e',
                backgroundColor: 'rgba(106,153,78,0.2)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

@endsection
