@extends('layout')

@section('title', 'Beranda')

@section('content')
<style>
    .hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 50%, #ec4899 100%);
        color: #fff;
        border-radius: 24px;
        padding: 80px 32px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(124, 58, 237, .35);
        position: relative;
        overflow: hidden;
    }
    .hero::before, .hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }
    .hero::before { width: 320px; height: 320px; top: -120px; left: -80px; }
    .hero::after { width: 240px; height: 240px; bottom: -100px; right: -60px; }
    .hero > * { position: relative; z-index: 1; }
    .badge-pill {
        display: inline-block;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .35);
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 14px;
        margin-bottom: 20px;
    }
    .hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin: 0 0 12px;
        line-height: 1.15;
    }
    .hero p.lead {
        font-size: 1.15rem;
        opacity: .92;
        max-width: 640px;
        margin: 0 auto 28px;
    }
    .counter {
        display: inline-block;
        background: #fff;
        color: #4c1d95;
        border-radius: 20px;
        padding: 14px 32px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .2);
    }
    .counter strong { font-size: 2.6rem; display: block; line-height: 1; }
    .counter span { font-size: .9rem; color: #6b7280; }
    .btn-cta {
        display: inline-block;
        background: #fff;
        color: #7c3aed;
        font-weight: 700;
        padding: 14px 36px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 1.05rem;
        transition: transform .2s, box-shadow .2s;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .25);
    }
    .btn-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(0, 0, 0, .3);
        color: #5b21b6;
    }
    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 32px;
    }
    .feature {
        background: #fff;
        border-radius: 18px;
        padding: 28px 24px;
        text-align: center;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .07);
        transition: transform .2s;
    }
    .feature:hover { transform: translateY(-6px); }
    .feature .icon { font-size: 2.4rem; margin-bottom: 10px; }
    .feature h3 { font-size: 1.1rem; font-weight: 700; margin: 0 0 6px; color: #1f2937; }
    .feature p { font-size: .92rem; color: #6b7280; margin: 0; }
    @media (max-width: 600px) {
        .hero { padding: 56px 20px; }
        .hero h1 { font-size: 2.1rem; }
    }
</style>

<div class="hero">
    <span class="badge-pill">☁️ Praktikum Cloud Computing</span>
    <h1>Aplikasi Data Menteri Indonesia</h1>
    <p class="lead">
        Kelola data menteri kabinet dengan mudah. Dibangun dengan Laravel dan
        berjalan di AWS EC2 bersama Nginx, PHP-FPM, dan MySQL.
    </p>

    <div class="counter">
        <strong>{{ $total }}</strong>
        <span>menteri tercatat</span>
    </div>
    <br>
    <a href="{{ route('menteri.index') }}" class="btn-cta">Lihat Data Menteri →</a>
</div>

<div class="features">
    <div class="feature">
        <div class="icon">📝</div>
        <h3>CRUD Lengkap</h3>
        <p>Tambah, lihat, ubah, dan hapus data menteri.</p>
    </div>
    <div class="feature">
        <div class="icon">☁️</div>
        <h3>Di Cloud AWS</h3>
        <p>Berjalan di server EC2 dan bisa diakses lewat IP publik.</p>
    </div>
    <div class="feature">
        <div class="icon">🔄</div>
        <h3>Deploy via Git</h3>
        <p>Pembaruan cukup push ke GitHub lalu pull di server.</p>
    </div>
</div>
@endsection