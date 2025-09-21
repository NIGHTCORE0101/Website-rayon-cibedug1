@extends('layouts.app')

@section('title', 'Detail Alumni')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Detail Data Alumni</h4>
                    <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if($alumnus->photo)
                                <img src="{{ asset('storage/' . $alumnus->photo) }}" alt="Foto" class="img-fluid rounded-circle mb-3" width="200">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $alumnus->name }}&background=1a73e8&color=fff&size=200" alt="Foto" class="img-fluid rounded-circle mb-3">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Nama Lengkap</th>
                                    <td>{{ $alumnus->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tahun Lulus</th>
                                    <td>{{ $alumnus->graduation_year }}</td>
                                </tr>
                                <tr>
                                    <th>Universitas</th>
                                    <td>{{ $alumnus->university }}</td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td>{{ $alumnus->major }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $alumnus->description }}</td>
                                </tr>
                            </table>
                            <div class="mt-3">
                                <a href="{{ route('admin.alumni.edit', $alumnus->id) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form action="{{ route('admin.alumni.destroy', $alumnus->id) }}" method="POST" class="d-inline">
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
