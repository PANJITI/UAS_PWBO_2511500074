@extends('layouts.app')

@section('title', 'Edit Barang - Inventaris Lab')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Data Barang</h5>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('barang.update', $barang) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kategori_id" class="form-label">Kategori</label>
                <select name="kategori_id"
                        id="kategori_id"
                        class="form-select @error('kategori_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kode_barang" class="form-label">Kode Barang</label>
                <input type="text"
                       name="kode_barang"
                       id="kode_barang"
                       value="{{ old('kode_barang', $barang->kode_barang) }}"
                       class="form-control @error('kode_barang') is-invalid @enderror">
                @error('kode_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text"
                       name="nama_barang"
                       id="nama_barang"
                       value="{{ old('nama_barang', $barang->nama_barang) }}"
                       class="form-control @error('nama_barang') is-invalid @enderror">
                @error('nama_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tahun_pengadaan" class="form-label">Tahun Pengadaan</label>
                    <input type="number"
                           name="tahun_pengadaan"
                           id="tahun_pengadaan"
                           value="{{ old('tahun_pengadaan', $barang->tahun_pengadaan) }}"
                           class="form-control @error('tahun_pengadaan') is-invalid @enderror">
                    @error('tahun_pengadaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number"
                           name="jumlah"
                           id="jumlah"
                           value="{{ old('jumlah', $barang->jumlah) }}"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           min="0">
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi (Opsional)</label>
                <textarea name="lokasi"
                          id="lokasi"
                          rows="3"
                          class="form-control @error('lokasi') is-invalid @enderror">{{ old('lokasi', $barang->lokasi) }}</textarea>
                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection