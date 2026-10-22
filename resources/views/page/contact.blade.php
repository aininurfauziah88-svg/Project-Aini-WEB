
@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<style>
    .contact-page {
        min-height: calc(100vh - 130px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 25px 15px;
        background: linear-gradient(135deg, #fff2f7, #ffe0ed, #f9e8fa);
    }

    .contact-card {
        width: 100%;
        max-width: 650px;
        padding: 35px;
        background: rgba(255, 255, 255, .94);
        border: 1px solid #f5cddd;
        border-radius: 28px;
        box-shadow: 0 15px 40px rgba(190, 70, 125, .12);
    }

    .contact-title {
        color: #bd477d;
        font-weight: 800;
        font-size: 32px;
    }

    .contact-text {
        color: #987087;
        font-size: 14px;
        line-height: 1.7;
    }

    .contact-card .form-label {
        color: #8c5470;
        font-size: 14px;
        font-weight: 600;
    }

    .contact-card .form-control {
        border: 1px solid #f2ccdc;
        border-radius: 13px;
        padding: 11px 14px;
        background: #fffafd;
    }

    .contact-card .form-control:focus {
        border-color: #df5d96;
        box-shadow: 0 0 0 .2rem #df5d9620;
    }

    @media (max-width: 576px) {
        .contact-card {
            padding: 24px 20px;
        }

        .contact-title {
            font-size: 27px;
        }
    }
</style>

<section class="contact-page">
    <div class="contact-card">

        <div class="text-center mb-4">
            <div style="font-size:42px;">💌 🎀 💗</div>

            <h1 class="contact-title mt-2">
                Hubungi Kami
            </h1>

            <p class="contact-text mb-0">
                Aini Art Studio · Galeri Lukisan Digital
                <br>
                Ada pertanyaan? Kirim pesan untuk kami ♡
            </p>
        </div>

        <form id="contactForm">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" class="form-control"
                       placeholder="Masukkan nama kamu" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" class="form-control"
                       placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea id="pesan" class="form-control" rows="3"
                          placeholder="Tulis pesan kamu di sini..."
                          required></textarea>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-pink">
                    Kirim Pesan ♡ →
                </button>
            </div>

            <div id="contactSuccess"
                 class="text-center mt-3"
                 style="display:none;color:#bd477d;font-size:14px;">
                💗 Formulir demo berhasil dicoba!
            </div>

            <p class="contact-text text-center mt-3 mb-0"
               style="font-size:12px;">
                Formulir demo · Pesan belum dikirim ke server.
            </p>
        </form>

    </div>
</section>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(event) {
        event.preventDefault();
        document.getElementById('contactSuccess').style.display = 'block';
        this.reset();
    });
</script>
@endsection
