@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Data Siswa</h2>

            <div class="mb-4">
                <h5>Filter Berdasarkan Tingkat:</h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary filter-btn active" data-filter="all">Semua</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="x">Kelas X</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="xi">Kelas XI</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="xii">Kelas XII</button>
                </div>
            </div>

            <div class="student-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Tanggal Lahir</th>
                            <th>Tempat Tinggal</th>
                            <th>Desa</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                        <tr class="student-row" data-class="{{ strtolower(substr($student->class, 0, 1)) }}">
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto Siswa" class="student-photo">
                                @else
                                    <img src="https://picsum.photos/seed/student{{ $index }}/100/100.jpg" alt="Foto Siswa" class="student-photo">
                                @endif
                            </td>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->birth_date->format('d F Y') }}</td>
                            <td>{{ $student->address }}</td>
                            <td>{{ $student->village }}</td>
                            <td>{{ $student->contact }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const studentRows = document.querySelectorAll('.student-row');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                // Show/hide rows based on filter
                studentRows.forEach(row => {
                    if (filter === 'all' || row.getAttribute('data-class') === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Data Siswa</h2>

            <div class="mb-4">
                <h5>Filter Berdasarkan Tingkat:</h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary filter-btn active" data-filter="all">Semua</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="x">Kelas X</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="xi">Kelas XI</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="xii">Kelas XII</button>
                </div>
            </div>

            <div class="student-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Tanggal Lahir</th>
                            <th>Tempat Tinggal</th>
                            <th>Desa</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                        <tr class="student-row" data-class="{{ strtolower(substr($student->class, 0, 1)) }}">
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto Siswa" class="student-photo">
                                @else
                                    <img src="https://picsum.photos/seed/student{{ $index }}/100/100.jpg" alt="Foto Siswa" class="student-photo">
                                @endif
                            </td>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->birth_date->format('d F Y') }}</td>
                            <td>{{ $student->address }}</td>
                            <td>{{ $student->village }}</td>
                            <td>{{ $student->contact }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const studentRows = document.querySelectorAll('.student-row');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                // Show/hide rows based on filter
                studentRows.forEach(row => {
                    if (filter === 'all' || row.getAttribute('data-class') === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
