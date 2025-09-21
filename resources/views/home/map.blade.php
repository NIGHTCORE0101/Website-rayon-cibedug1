@extends('layouts.app')

@section('title', 'Peta Siswa')

@section('content')
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Peta Tempat Tinggal Siswa</h2>
            <p class="lead mb-4">Berikut adalah peta sebaran tempat tinggal siswa Rayon Cibedug 1 berdasarkan desa asal mereka.</p>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/d/u/0/embed?mid=1Xb2D3e4f5g6h7i8j9k0l1m2n3o4p5q6r"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Sebaran Geografis Siswa</h5>
                            <p>Siswa Rayon Cibedug 1 berasal dari 12 desa yang tersebar di wilayah Cibedug dan sekitarnya. Sebaran ini mencerminkan keragaman latar belakang geografis siswa kami.</p>
                            <p>Desa dengan jumlah siswa terbanyak adalah Desa Cibedug dengan 85 siswa, diikuti oleh Desa Sukamaju dengan 65 siswa, dan Desa Mekarjaya dengan 50 siswa.</p>
                            <a href="https://www.google.com/maps/d/u/0/edit?mid=1Xb2D3e4f5g6h7i8j9k0l1m2n3o4p5q6r&usp=sharing" class="btn btn-primary" target="_blank">Buka Peta Interaktif</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
