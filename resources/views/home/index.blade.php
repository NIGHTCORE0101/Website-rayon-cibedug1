@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Selamat Datang di Rayon Cibedug 1</h1>
            <p class="lead">Membangun Generasi Unggul melalui Pendidikan Berkualitas</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title">Tentang Rayon Cibedug 1</h2>
                    <p>Rayon Cibedug 1 adalah salah satu rayon pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas kepada siswa-siswi di wilayah Cibedug dan sekitarnya. Dengan didukung oleh tenaga pendidik yang profesional dan berdedikasi, kami terus berupaya untuk mencetak generasi yang cerdas, berkarakter, dan siap menghadapi tantangan global.</p>
                    <p>Rayon Cibedug 1 mencakup beberapa desa di wilayah Cibedug dengan total siswa yang terus berkembang setiap tahunnya. Kami memiliki berbagai program unggulan yang dirancang untuk mengembangkan potensi siswa baik dalam akademik maupun non-akademik.</p>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="https://picsum.photos/seed/rayon-logo/500/300.jpg" alt="Logo Rayon Cibedug 1" class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <i class="bi bi-people-fill"></i>
                        <h3>320</h3>
                        <p>Total Siswa</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <i class="bi bi-geo-alt-fill"></i>
                        <h3>12</h3>
                        <p>Desa Asal</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <i class="bi bi-person-workspace"></i>
                        <h3>25</h3>
                        <p>Tenaga Pendidik</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <i class="bi bi-building"></i>
                        <h3>5</h3>
                        <p>Sekolah Anggota</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
