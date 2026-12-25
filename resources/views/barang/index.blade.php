@extends('layouts.app')

@section('title', 'Daftar Barang - Inventaris Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Barang</h3>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('barang.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text"
               name="search"
               value="{{ $search }}"
               class="form-control"
               placeholder="Cari kode barang atau nama barang...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if ($search)
            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th width="120" class="text-center">Tahun</th>
                    <th width="100" class="text-center">Jumlah</th>
                    <th width="210" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td class="text-center">{{ $barangs->firstItem() + $loop->index }}</td>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->kategori->nama_kategori }}</td>
                        <td class="text-center">{{ $barang->tahun_pengadaan }}</td>
                        <td class="text-center">{{ $barang->jumlah }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('barang.show', $barang) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('barang.destroy', $barang) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang {{ addslashes($barang->nama_barang) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data barang yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $barangs->links('pagination::bootstrap-5') }}
</div>
@endsection