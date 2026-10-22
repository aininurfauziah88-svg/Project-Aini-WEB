@extends('layouts.app')

@section('title', 'Koleksi')

@section('content')
<style>
    .collection-page {
        min-height: calc(100vh - 130px);
        padding: 20px 0;
        background: #fff8fb;
    }

    .collection-title {
        text-align: center;
        color: #bd477d;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .collection-subtitle {
        text-align: center;
        color: #987087;
        font-size: 13px;
        margin-bottom: 22px;
    }

    /* MEMBUAT 3 KARTU SEJAJAR */
    .collection-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 14px;
        width: 100%;
    }

    .art-card {
        width: 100%;
        height: 100%;
        background: #fff;
        border: 1px solid #f4d4e1;
        border-radius: 12px;
        overflow: hidden;
        transition: .2s;
    }

    .art-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 12px #df5d9620;
    }

    .art-image {
        display: block;
        width: 100%;
        height: 140px;
        object-fit: contain;
        padding: 6px;
        background: #fff0f6;
    }

    .art-info {
        padding: 10px;
    }

    .art-name {
        color: #994269;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .art-artist {
        color: #a47c90;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .art-price {
        color: #df5d96;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
        overflow-wrap: anywhere;
    }

    .art-button {
        display: block;
        text-align: center;
        background: #df5d96;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        padding: 8px 4px;
        font-size: 11px;
        font-weight: 600;
    }

    .art-button:hover {
        color: white;
        background: #bd477d;
    }

    .collection-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 25px;
        color: #987087;
    }

    @media (max-width: 480px) {
        .collection-grid {
            gap: 8px;
        }

        .art-image {
            height: 100px;
        }

        .art-info {
            padding: 7px;
        }

        .art-name {
            font-size: 12px;
        }

        .art-price {
            font-size: 12px;
        }
    }
</style>

<div class="collection-page">
    <div class="container">

        <h1 class="collection-title">Koleksi Lukisan ♡</h1>

        <p class="collection-subtitle">
            Temukan lukisan digital favoritmu 🎀
        </p>

        <div class="collection-grid">
            @forelse ($arts as $art)
                <div class="art-card">

                    <img
                        src="{{ asset('assets/images/' . $art->image) }}"
                        alt="{{ $art->title }}"
                        class="art-image"
                    >

                    <div class="art-info">
                        <div class="art-name">
                            {{ $art->title }}
                        </div>

                        <div class="art-artist">
                            {{ $art->artist }}
                        </div>

                        <div class="art-price">
                            Rp {{ number_format($art->price, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('gallery.show', $art->id) }}"
                           class="art-button">
                            Lihat Detail →
                        </a>
                    </div>

                </div>
            @empty
                <div class="collection-empty">
                    Belum ada lukisan.
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
```