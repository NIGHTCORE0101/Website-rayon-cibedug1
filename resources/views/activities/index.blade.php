@extends('layouts.app')

@section('title', 'Kegiatan')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Kegiatan Rayon</h2>

            <div class="row mb-5">
                <div class="col-lg-6">
                    <h3 class="mb-4">Kalender Kegiatan Rutin</h3>

                    <div class="calendar-event">
                        <h5>Piket Rayon</h5>
                        <p class="date">Setiap Senin, 07:00 - 13:00</p>
                        <p>Pembersihan lingkungan rayon dan pengecekan kehadiran siswa</p>
                    </div>

                    <div class="calendar-event">
                        <h5>Pembagian Raport</h5>
                        <p class="date">Akhir Semester, 08:00 - 12:00</p>
                        <p>Pembagian raport hasil belajar siswa dan evaluasi perkembangan</p>
                    </div>

                    <div class="calendar-event">
                        <h5>Pertemuan Rayon</h5>
                        <p class="date">Setiap bulan, Sabtu ke-3, 09:00 - 12:00</p>
                        <p>Pertemuan rutin untuk membahas program dan evaluasi kegiatan</p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h3 class="mb-4">Agenda Mendatang</h3>

                    <div class="calendar-event">
                        <h5>Hari Guru</h5>
                        <p class="date">25 November 2023</p>
                        <p>Perayaan Hari Guru dengan berbagai acara dan penghargaan</p>
                    </div>

                    <div class="calendar-event">
                        <h5>Launching Usaha Karya Siswa</h5>
                        <p class="date">10 Desember 2023</p>
                        <p>Peresmian usaha karya siswa hasil dari program kewirausahaan</p>
                    </div>

                    <div class="calendar-event">
                        <h5>Pekan Olahraga Rayon</h5>
                        <p class="date">15-17 Januari 2024</p>
                        <p>Kompetisi olahraga antar siswa rayon untuk memupuk semangat sportivitas</p>
                    </div>
                </div>
            </div>

            <h3 class="mb-4">Dokumentasi Kegiatan</h3>
            <div class="row">
                <div class="col-md-4">
                    <div class="activity-card">
                        <img src="https://picsum.photos/seed/home-visit/600/400.jpg" alt="Kunjungan ke Rumah Siswa">
                        <div class="activity-card-body">
                            <h5 class="activity-card-title">Kunjungan ke Rumah Siswa</h5>
                            <p>Kegiatan kunjungan ke rumah siswa untuk memahami kondisi lingkungan dan memberikan dukungan langsung kepada siswa dan orang tua.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="activity-card">
                        <img src="https://picsum.photos/seed/environmental-service/600/400.jpg" alt="Bhakti Lingkungan">
                        <div class="activity-card-body">
                            <h5 class="activity-card-title">Bhakti Lingkungan</h5>
                            <p>Kegiatan bersih-bersih lingkungan dan penanaman pohon sebagai bentuk kepedulian terhadap lingkungan sekitar rayon.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="activity-card">
                        <img src="https://picsum.photos/seed/alumni-event/600/400.jpg" alt="Acara Bersama Alumni">
                        <div class="activity-card-body">
                            <h5 class="activity-card-title">Acara Bersama Alumni</h5>
                            <p>Pertemuan antara siswa aktif dengan alumni untuk berbagi pengalaman dan menjalin silaturahmi antar generasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
