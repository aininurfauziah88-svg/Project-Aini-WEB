@extends ('layouts.app')

@section('title', 'Home')

@section('content')
 
 @section('content')
 <div class="container flex-grow-1">
         <div class="row justify-content-center">
             <div class="col-md-6">
                <div class="card shadow-sm">
                   <h1> Selamat datang</h1>
                   <p class="fs-4 text-muted"> ini adalah halaman utama project laravel web profile </p>
                   <a class="btn btn-success" href=" {{url('profile') }}                ">lihat  profile mahasiswa</a>
 </div>
 
                 </div>
                 @endsection