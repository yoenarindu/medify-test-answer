@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Form Kategori</h3>
    <div class="card p-4 col-md-6">
        <form action="{{ route('master_items.categories.save', ($category->id ?? 0)) }}" method="POST">
            @csrf
            
            <div class="form-group mb-3">
                <label>Kode Kategori</label>
                <input type="text" name="kode" class="form-control" required value="{{ $category->kode ?? '' }}">
            </div>

            <div class="form-group mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama" class="form-control" required value="{{ $category->nama ?? '' }}">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ url('/categories') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection