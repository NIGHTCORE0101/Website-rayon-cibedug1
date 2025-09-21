@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Kontak & Kolaborasi</h2>

            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-form">
                        <h3 class="mb-4">Hubungi Kami</h3>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subjek</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="mb-4">Informasi Kontak</h3>
                            <div class="mb-4">
                                <h5><i class="bi bi-envelope-fill text-primary me-2"></i> Email</h5>
                                <p>rayon.cibedug1@email.com</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="bi bi-telephone-fill text-primary me-2"></i> Telepon</h5>
                                <p>(021) 1234-5678</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="bi bi-geo-alt-fill text-primary me-2"></i> Alamat</h5>
                                <p>Jl. Pendidikan No. 123, Desa Cibedug, Kecamatan Cibedug, Kabupaten Bogor, Jawa Barat 16610</p>
                            </div>

                            <h4 class="mt-5 mb-3">Berkolaborasi dengan Kami</h4>
                            <p>Rayon Cibedug 1 membuka kesempatan untuk berkolaborasi dalam berbagai kegiatan pendidikan dan sosial. Kami mengundang perusahaan, komunitas, maupun individu untuk berpartisipasi dalam program-program kami.</p>
                            <p>Beberapa bentuk kolaborasi yang bisa dilakukan antara lain:</p>
                            <ul>
                                <li>Program magang untuk siswa</li>
                                <li>Penyediaan beasiswa pendidikan</li>
                                <li>Workshop dan pelatihan keterampilan</li>
                                <li>Pengembangan fasilitas pendidikan</li>
                                <li>Kegiatan sosial dan lingkungan</li>
                            </ul>
                            <p>Jika Anda tertarik untuk berkolaborasi, silakan hubungi kami melalui formulir kontak atau email yang tersedia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
