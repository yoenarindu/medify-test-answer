@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kembali</h3>
        <a href="{{ url('master-items/') }}" class="btn btn-primary">Back</a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Kategori Items</h3>
        <a href="{{ url('categories/form') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>
    

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-3 mb-4 bg-light">
        <form action="{{ url('categories') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="q_kode" class="form-control" placeholder="Cari Kode..." value="{{ request('q_kode') }}">
                </div>
                <div class="col-md-4">
                    <input type="text" name="q_nama" class="form-control" placeholder="Cari Nama..." value="{{ request('q_nama') }}">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-dark">Filter</button>
                    <a href="{{ url('categories') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th style="width: 250px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>{{ $cat->kode }}</td>
                    <td>{{ $cat->nama }}</td>
                    <td>
                        <a href="{{ url('categories/show/'.$cat->id) }}" class="btn btn-sm btn-info text-white me-1">Detail</a>
                        <a href="{{ url('categories/form/'.$cat->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <a href="{{ url('categories/delete/'.$cat->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Data kategori tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection