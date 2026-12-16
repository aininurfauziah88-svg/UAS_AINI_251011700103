
@extends('layouts.app')

@section('title', 'Beranda - Mobile Apps Gallery')

@section('content')

<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold display-5">Mobile Apps Gallery</h1>
        <p class="lead mt-3">
            Temukan berbagai aplikasi mobile menarik dan bermanfaat.
        </p>
        <a href="#koleksi" class="btn btn-light btn-lg mt-3">
            Lihat Koleksi
        </a>
    </div>
</section>

<section class="container py-5" id="koleksi">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Koleksi Aplikasi</h2>
        <p class="text-muted">
            Daftar aplikasi mobile pilihan kami
        </p>
    </div>

    <div class="row g-4">

        <!-- Aplikasi 1 -->
        <div class="col-md-4">
            <div class="card app-card h-100">
                <img src="https://placehold.co/600x400/6c63ff/ffffff?text=WhatsApp"
                     class="app-image" alt="WhatsApp">

                <div class="card-body">
                    <span class="badge bg-success mb-2">Komunikasi</span>
                    <h5 class="fw-bold">WhatsApp</h5>
                    <p class="text-muted">Developer: WhatsApp LLC</p>
                    <p>Versi: 2.26</p>
                    <p>Aplikasi pesan untuk berkomunikasi dan berbagi informasi.</p>
                </div>
            </div>
        </div>

        <!-- Aplikasi 2 -->
        <div class="col-md-4">
            <div class="card app-card h-100">
                <img src="https://placehold.co/600x400/ff6b6b/ffffff?text=Instagram"
                     class="app-image" alt="Instagram">

                <div class="card-body">
                    <span class="badge bg-danger mb-2">Sosial Media</span>
                    <h5 class="fw-bold">Instagram</h5>
                    <p class="text-muted">Developer: Instagram</p>
                    <p>Versi: 400.0</p>
                    <p>Aplikasi untuk berbagi foto, video, dan berinteraksi.</p>
                </div>
            </div>
        </div>

        <!-- Aplikasi 3 -->
        <div class="col-md-4">
            <div class="card app-card h-100">
                <img src="https://placehold.co/600x400/00a8cc/ffffff?text=Spotify"
                     class="app-image" alt="Spotify">

                <div class="card-body">
                    <span class="badge bg-primary mb-2">Hiburan</span>
                    <h5 class="fw-bold">Spotify</h5>
                    <p class="text-muted">Developer: Spotify AB</p>
                    <p>Versi: 9.0</p>
                    <p>Aplikasi untuk mendengarkan musik dan podcast.</p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
