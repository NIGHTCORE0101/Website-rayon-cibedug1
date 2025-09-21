@extends('layouts.app')

@section('title', 'Alumni')

@section('content')
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Alumni Rayon Cibedug 1</h2>

            <div class="mb-4">
                <h5>Filter Berdasarkan Tahun:</h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn active" data-filter="all">Semua</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2020">2020</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2021">2021</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2022">2022</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2023">2023</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2024">2024</button>
                    <button type="button" class="btn btn-outline-primary alumni-filter-btn" data-filter="2025">2025</button>
                </div>
            </div>

            <div class="alumni-grid" id="alumniGrid">
                @foreach ($alumni as $alumnus)
                <div class="alumni-item" data-year="{{ $alumnus->graduation_year }}">
                    @if($alumnus->photo)
                        <img src="{{ asset('storage/' . $alumnus->photo) }}" alt="Alumni">
                    @else
                        <img src="https://picsum.photos/seed/alumni{{ $alumnus->id }}/300/180.jpg" alt="Alumni">
                    @endif
                    <div class="alumni-item-body">
                        <h5 class="alumni-item-name">{{ $alumnus->name }}</h5>
                        <p class="alumni-item-info">Alumni {{ $alumnus->graduation_year }} - {{ $alumnus->major }} {{ $alumnus->university }}</p>
                        <p class="alumni-item-description">{{ $alumnus->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <h3 class="mt-5 mb-4">Kegiatan Alumni</h3>
            <div class="row mb-5">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Penggalangan Dana</h5>
                            <p>Alumni Rayon Cibedug 1 secara rutin mengadakan penggalangan dana untuk membantu siswa yang kurang mampu dan untuk pengembangan fasilitas rayon. Kegiatan ini dilakukan melalui berbagai cara seperti donasi online, bazar amal, dan konser amal.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Usaha Bersama</h5>
                            <p>Alumni membentuk komunitas wirausaha yang saling mendukung. Beberapa usaha yang telah dikembangkan antara lain kafe, toko online, jasa konsultasi pendidikan, dan studio kreatif. Keuntungan dari usaha ini sebagian dialokasikan untuk beasiswa siswa.</p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mb-4">Testimoni Alumni</h3>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <img src="https://picsum.photos/seed/alumni1/100/100.jpg" alt="Alumni" class="rounded-circle me-3" width="60" height="60">
                                <div>
                                    <h5 class="mb-0">Andi Pratama</h5>
                                    <small class="text-muted">Alumni 2024 - Mahasiswa ITB</small>
                                </div>
                            </div>
                            <p>"Rayon Cibedug 1 telah membekali saya dengan pengetahuan dan karakter yang kuat. Bimbingan dari para guru dan dukungan teman-teman membuat saya siap menghadapi tantangan di perguruan tinggi."</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <img src="https://picsum.photos/seed/alumni2/100/100.jpg" alt="Alumni" class="rounded-circle me-3" width="60" height="60">
                                <div>
                                    <h5 class="mb-0">Rina Susanti</h5>
                                    <small class="text-muted">Alumni 2024 - Wirausaha</small>
                                </div>
                            </div>
                            <p>"Pengalaman di Rayon Cibedug 1 mengajarkan saya tentang kemandirian dan kreativitas. Saya belajar bagaimana mengembangkan ide menjadi usaha yang sukses berkat program kewirausahaan yang ada."</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <img src="https://picsum.photos/seed/alumni3/100/100.jpg" alt="Alumni" class="rounded-circle me-3" width="60" height="60">
                                <div>
                                    <h5 class="mb-0">Budi Santoso</h5>
                                    <small class="text-muted">Alumni 2025 - Mahasiswa UI</small>
                                </div>
                            </div>
                            <p>"Saya bangga menjadi bagian dari Rayon Cibedug 1. Selain pendidikan akademik yang berkualitas, saya juga mendapatkan pembinaan karakter yang membuat saya menjadi pribadi yang lebih baik."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alumniFilterButtons = document.querySelectorAll('.alumni-filter-btn');
        const alumniItems = document.querySelectorAll('.alumni-item');

        alumniFilterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                alumniFilterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                // Show/hide items based on filter
                alumniItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-year') === filter) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
