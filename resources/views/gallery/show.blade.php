@extends('layouts.app')

@section('title', $art->title . ' | ArtSpace')

@section('content')

<a href="{{ route('gallery.index') }}"
   class="btn btn-outline-dark mb-4">
    &larr; Kembali ke Galeri
</a>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-6">
            <img
                src="{{ asset('assets/images/' . $art->image) }}"
                alt="{{ $art->title }}"
                class="w-100 h-100"
                style="object-fit: cover; min-height: 400px;"
            >
        </div>

        <div class="col-lg-6">
            <div class="p-4 p-lg-5">
                <p class="text-secondary text-uppercase small">
                    Digital Artwork
                </p>

                <h1 class="fw-bold">{{ $art->title }}</h1>

                <p class="lead">
                    Karya oleh {{ $art->artist }}
                </p>

                <hr>

                <h3 class="fw-bold mb-4">
                    Rp {{ number_format($art->price, 0, ',', '.') }}
                </h3>

                <div class="mb-3">
                    <strong>Artis</strong>
                    <p>{{ $art->artist }}</p>
                </div>

                <div class="mb-3">
                    <strong>Resolusi</strong>
                    <p>{{ $art->resolution }}</p>
                </div>

                <div class="mb-4">
                    <strong>Software yang digunakan</strong>
                    <p>{{ $art->software_used }}</p>
                </div>

                <p class="text-secondary">
                    Karya seni digital pilihan yang menampilkan
                    kreativitas dan karakter visual unik.
                </p>

                <a href="{{ route('gallery.index') }}"
                   class="btn btn-art">
                    Jelajahi Karya Lain
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
