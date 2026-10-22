
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<style>
    .hero-pink {
        min-height: 78vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 60px 20px;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 15% 20%, #ffd3e5 0, transparent 30%),
            radial-gradient(circle at 85% 75%, #f7c6ed 0, transparent 32%),
            linear-gradient(135deg, #fff1f7, #ffe0ed, #fce7f5);
    }

    .hero-pink::before {
        content: "♡";
        position: absolute;
        top: 35px;
        left: 8%;
        font-size: 85px;
        color: #f4a6c8;
        opacity: .55;
        transform: rotate(-15deg);
    }

    .hero-pink::after {
        content: "🎀";
        position: absolute;
        right: 9%;
        top: 45px;
        font-size: 65px;
        transform: rotate(12deg);
    }

    .hero-content {
        max-width: 900px;
        width: 100%;
        position: relative;
        z-index: 1;
        padding: 50px 35px;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 35px;
        background: rgba(255,255,255,.68);
        box-shadow: 0 18px 55px rgba(197,77,133,.13);
        backdrop-filter: blur(8px);
    }

    .hero-label {
        display: inline-block;
        background: #ffe0ec;
        color: #bd477d;
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .hero-title {
        font-size: clamp(35px, 5vw, 62px);
        line-height: 1.15;
        font-weight: 800;
        color: #c0447c;
        margin-bottom: 22px;
    }

    .hero-description {
        max-width: 680px;
        margin: 0 auto 30px;
        color: #98627a;
        font-size: 18px;
        line-height: 1.8;
    }

    .hero-decoration {
        color: #df6b9e;
        margin-top: 25px;
        letter-spacing: 3px;
    }

    .hero-image {
        width: 100%;
        max-width: 390px;
        height: 250px;
        object-fit: contain;
        background: #fff6fa;
        border: 7px solid white;
        border-radius: 25px;
        box-shadow: 0 10px 30px #d96b9a25;
        margin: 0 auto 28px;
        display: block;
    }

    @media (max-width: 600px) {
        .hero-content {
            padding: 35px 20px;
        }

        .hero-pink::before {
            font-size: 55px;
            left: 3%;
        }

        .hero-pink::after {
            font-size: 40px;
            right: 4%;
        }
    }
</style>

<section class="hero-pink">
    <div class="hero-content">

        <div class="hero-label">
            🎀 Welcome to Aini Art Studio 🎀
        </div>

        @if($arts->isNotEmpty())
            <img
                src="{{ asset('assets/images/' . $arts->first()->image) }}"
                alt="{{ $arts->first()->title }}"
                class="hero-image"
            >
        @endif

        <h1 class="hero-title">
            Dunia Seni yang Cantik dan Penuh Cerita ♡
        </h1>

        <p class="hero-description">
            Temukan keindahan lukisan digital dengan warna lembut,
            suasana yang indah, dan sentuhan imajinasi.
            Setiap karya punya cerita tersendiri.
        </p>

        <a href="{{ route('gallery.index') }}" class="btn-pink">
            Jelajahi Koleksi ♡ →
        </a>

        <a href="{{ route('about') }}"
           class="btn btn-outline-secondary rounded-pill px-4 py-2 ms-2">
            Tentang Kami
        </a>

        <div class="hero-decoration">
            ✿ PASTEL ART · ♡ DIGITAL PAINTING · ✿ MADE WITH LOVE
        </div>

    </div>
</section>
@endsection
