@extends('layouts.app')

@section('title', 'Detail Barang - Inventaris Lab')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Barang</h5>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr>
                <th width="220">Kode Barang</th>
                <td>{{ $barang->kode_barang }}</td>
            </tr>
            <tr>
                <th>Nama Barang</th>
                <td>{{ $barang->nama_barang }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $barang->kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <th>Tahun Pengadaan</th>
                <td>{{ $barang->tahun_pengadaan }}</td>
            </tr>
            <tr>
                <th>Jumlah</th>
                <td>{{ $barang->jumlah }}</td>
            </tr>
            <tr>
                <th>Lokasi / Catatan</th>
                <td>{{ $barang->lokasi ?? '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer d-flex gap-2">
        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('barang.destroy', $barang) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus barang {{ addslashes($barang->nama_barang) }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection