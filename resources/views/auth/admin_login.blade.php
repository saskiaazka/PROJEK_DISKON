@extends('layouts.auth')

@section('content')
<style>
    .auth-wrapper { display:flex; align-items:center; justify-content:center; min-height:70vh; padding:40px 20px; }
    .auth-card { width:100%; max-width:520px; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(32,50,30,0.08); background: linear-gradient(180deg,#fbfff8,#f3f9f0); }
    .auth-brand { display:flex; align-items:center; gap:14px; padding:28px 28px 0 28px; }
    .brand-logo { width:68px; height:68px; border-radius:50%; background: radial-gradient(circle at 30% 30%, #DFF3D9 0%, #A8C686 45%, #6E8C60 100%); display:flex; align-items:center; justify-content:center; font-weight:700; color:#fff; font-size:30px; box-shadow:0 6px 18px rgba(110,140,96,0.18); }
    .brand-title { font-family: 'Poppins', sans-serif; }
    .brand-title h1 { margin:0; font-size:1.35rem; color:#234227; letter-spacing:0.6px; }
    .brand-title p { margin:0; color:#57745f; font-size:0.95rem; }
    .auth-body { padding:22px 28px 32px 28px; }
    .auth-body h4 { margin:0 0 6px 0; color:#2e3b2f; }
    .auth-body p.lead { margin:0 0 14px 0; color:#586f58; }
    .form-control { border-radius:8px; border:1px solid #dae9cf; background:#fbfff8; }
    .btn-matcha { background:#A8C686; color:#123017; border:none; padding:8px 16px; border-radius:8px; font-weight:600; }
    .btn-matcha:hover { background:#8fb06a; color:#fff; }
    .btn-soft { background:#ffd166; color:#3b2f17; border:none; padding:8px 14px; border-radius:8px; font-weight:600; }
    .auth-footer { padding:0 28px 22px 28px; text-align:center; color:#5a6d5a; font-size:0.9rem; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-logo" aria-hidden="true">
                <!-- Inline SVG matcha cup icon -->
                <svg viewBox="0 0 64 64" width="56" height="56" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Matcha cup">
                    <defs>
                        <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                            <stop offset="0%" stop-color="#EAF7E8" />
                            <stop offset="100%" stop-color="#A8C686" />
                        </linearGradient>
                        <filter id="f1" x="-20%" y="-20%" width="140%" height="140%">
                            <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#6E8C60" flood-opacity="0.12" />
                        </filter>
                    </defs>

                    <!-- Saucer -->
                    <ellipse cx="32" cy="46" rx="22" ry="6" fill="#eef6ec" />

                    <!-- Cup body -->
                    <g filter="url(#f1)">
                        <path d="M16 34c0 9 6 12 16 12s16-3 16-12c0-7-6-12-16-12S16 27 16 34z" fill="url(#g1)" />
                    </g>

                    <!-- Liquid -->
                    <path d="M18 34c0 4 8 7 14 7s14-3 14-7" fill="#7fb661" opacity="0.95" />

                    <!-- Steam / leaf accent -->
                    <path d="M38 18c3-3 6-2 6 1 0 3-6 6-6 6" fill="none" stroke="#e9f8e9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" opacity="0.9" />
                    <path d="M28 16c-2-2-5-1-5 1 0 3 5 5 5 5" fill="none" stroke="#eaf7e8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" opacity="0.9" />
                </svg>
            </div>
            <div class="brand-title">
                <h1>Matcha Monogatari</h1>
                <p>Admin Panel — Selamat datang</p>
            </div>
        </div>

        <div class="auth-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h4>Admin Login</h4>
            <p class="lead">Masuk dengan akun admin untuk mengakses dashboard</p>

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div style="margin-top:12px;">
                    <button class="btn btn-matcha" type="submit">Login</button>
                </div>
            </form>
        </div>

        <div class="auth-footer">Matcha Monogatari &middot; Admin Portal</div>
    </div>
</div>

@endsection
