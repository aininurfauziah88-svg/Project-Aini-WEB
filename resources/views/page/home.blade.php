@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="container flex-grow-1">
    <div class="row">
        <div class="col-md-12">

            <h1 class="display-4 text-primary">Selamat Datang</h1>

            <p class="fs-4 text-muted">
                ini adalah halaman utama project web profile SI UNPAM
            </p>

            <a href="{{ url('/profile') }}" class="btn btn-success">
                lihat Detail
            </a>

        </div>
    </div>
</div>

@endsection