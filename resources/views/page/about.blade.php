
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<style>
    .about-page {
        min-height: calc(100vh - 130px);
        background: #fff8fb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 25px 15px;
    }

    .about-box {
        width: 100%;
        max-width: 650px;
        background: #fff;
        border: 1px solid #f4d4e1;
        border-radius: 18px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 6px 20px rgba(190, 70, 125, .07);
    }

    .about-icon {
        font-size: 38px;
        margin-bottom: 10px;
    }

    .about-title {
        color: #bd477d;
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .about-description {
        color: #896779;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .about-info {
        background: #fff4f8;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .about-info h3 {
        color: #bd477d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .about-info p {
        color: #896779;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .about-tags {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .about-tag {
        background: #ffedf4;
        color: #bd477d;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 600;
    }

    .about-button {
        display: inline-block;
        background: #df5d96;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .about-button:hover {
        background: #bd477d;
        color: #fff;
    }

    @media (max-width: 576px) {
        .about-box {
            padding: 22px 17px;
        }

        .about-title {
            font-size: 23px;
        }
    }
</style>

<section class="about-page">
    <div class="about-box">

        <div class="about-icon">🎀 🌷 🎨</div>

        <h1 class="about-title">
            Tentang Aini Art Studio
        </h1>

        <p class="about-description">
            Ruang kecil untuk karya indah, warna lembut,
            dan imajinasi tanpa batas.
        </p>

        <div class="about-info">
            <h3>♡ Siapa Kami?</h3>

            <p>
                Aini Art Studio adalah galeri lukisan digital
                yang menghadirkan karya bertema pemandangan,
                bunga, laut, abstrak, dan galaksi.
                Setiap karya memiliki keindahan dan cerita tersendiri.
            </p>
        </div>

        <div class="about-info">
            <h3>✿ Visi & Misi</h3>

            <p>
                Menjadi galeri seni digital yang kreatif,
                menarik, dan mudah dinikmati serta mengajak
                semua orang untuk mengapresiasi keindahan seni.
            </p>
        </div>

        <div class="about-tags">
            <span class="about-tag">♡ Kreativitas</span>
            <span class="about-tag">✿ Keindahan</span>
            <span class="about-tag">🎨 Imajinasi</span>
        </div>

        <a href="{{ route('gallery.index') }}"
           class="about-button">
            Lihat Koleksi Lukisan ♡ →
        </a>

    </div>
</section>
@endsection
```