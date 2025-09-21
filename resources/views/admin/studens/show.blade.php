@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Detail Data Siswa</h4>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto" class="img-fluid rounded-circle mb-3" width="200">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $student->name }}&background=1a73e8&color=fff&size=200" alt="Foto" class="img-fluid rounded-circle mb-3">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Nama Lengkap</th>
                                    <td>{{ $student->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $student->class }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>{{ $student->birth_date->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $student->address }}</td>
                                </tr>
                                <tr>
                                    <th>Desa</th>
                                    <td>{{ $student->village }}</td>
                                </tr>
                                <tr>
                                    <th>Kontak</th>
                                    <td>{{ $student->contact }}</td>
                                </tr>
                            </table>
                            <div class="mt-3">
                                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
