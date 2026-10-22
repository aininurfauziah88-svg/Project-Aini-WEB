@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container flex-grow-1 py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-header bg-white text-center py-4">
                    <img
                        src="{{ asset('images/tes.JPG') }}"
                        alt="Foto Profil Aini"
                        class="rounded-circle img-thumbnail shadow-sm"
                        style="width: 140px; height: 140px; object-fit: cover;"
                    >

                    <h5 class="card-title mt-3 mb-2">
                        Profile Mahasiswa
                    </h5>

                    <span class="badge bg-success">
                        {{ $mahasiswa['status'] ?? 'Aktif' }}
                    </span>
                </div>

                <div class="card-body text-center py-4">
                    <p>
                        <strong>Nama:</strong>
                        {{ $mahasiswa['nama'] }}
                    </p>

                    <p>
                        <strong>NIM:</strong>
                        {{ $mahasiswa['nim'] }}
                    </p>

                    <p>
                        <strong>Program Studi:</strong>
                        {{ $mahasiswa['prodi'] }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ $mahasiswa['email'] }}
                    </p>

                    <p class="mb-0">
                        <strong>Kampus:</strong>
                        {{ $mahasiswa['kampus'] }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
