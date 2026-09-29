@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-center py-4">
                    <img src="{{ asset('eri.jpg') }}" alt="Foto Profile"
                        class="rounded-circle img-thumbnail shadow-sm"
                        style="width: 120px; height: 120px; object-fit: cover;">

                    <h5 class="card-title mt-3 mb-2">Profile Mahasiswa</h5>
                    <span class="badge bg-success">
                        {{ $mahasiswa['status'] ?? 'Aktif' }}
                    </span>
                </div>

                <div class="card-body text-center">
                    <p><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                    <p><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                    <p><strong>Program Studi:</strong> {{ $mahasiswa['prodi'] }}</p>
                    <p><strong>Email:</strong> {{ $mahasiswa['email'] }}</p>
                    <p class="mb-0"><strong>Kampus:</strong> {{ $mahasiswa['kampus'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection