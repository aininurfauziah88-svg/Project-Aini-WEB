<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa</title>

    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a href="#" class="navbar-brand fw-bold">UNPAM - Profile Mahasiswa</a>
        </div>
    </nav>

    <div class="container flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white text-center py-4">
                        <img src="{{ asset('eri.jpg') }}" alt="Foto Profile"
                            class="rounded-circle img-thumbnail shadow-sm"
                            style="width: 120px; height: 120px; object-fit: cover;">

                        <h5 class="card-title mt-3 mb-2">Profile Mahasiswa</h5>
                        <span class="badge bg-success">{{ $mahasiswa['status'] ?? 'Aktif' }}</span>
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

    <footer class="bg-white text-dark border-top text-center py-3 mt-auto">
        <p>&copy; {{ date('Y') }} UNPAM. All rights reserved.</p>
    </footer>

</body>
</html>