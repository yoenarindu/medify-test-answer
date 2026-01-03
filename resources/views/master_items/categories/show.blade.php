@extends('layouts.app')

@section('content')
<div class="container mt-4">
    
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Kategori</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 fw-bold">Kode Kategori</div>
                <div class="col-md-10">: <span class="badge bg-secondary">{{ $category->kode }}</span></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-2 fw-bold">Nama Kategori</div>
                <div class="col-md-10">: {{ $category->nama }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Daftar Barang dalam Kategori Ini</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->items as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td class="text-end">Rp {{ number_format($item->harga_beli) }}</td>
                            <td class="text-end">Rp {{ number_format($item->harga_jual) }}</td>
                            <td class="text-center">
                                <a href="{{ url('/master-items/view', $item->kode) }}" class="btn btn-sm btn-info text-white">
                                    Lihat Barang
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i>Belum ada barang yang masuk ke kategori ini.</i>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('master_items.categories.index') }}" class="btn btn-secondary">
            &laquo; Kembali ke Daftar Kategori
        </a>

        <a href="{{ route('master_items.categories.print', $category->id) }}" class="btn btn-danger" target="_blank">
            Download PDF
        </a>
    </div>
</div>
@endsection