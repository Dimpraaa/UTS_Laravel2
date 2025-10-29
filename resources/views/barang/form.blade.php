@extends('layouts.app')
@section('title', $barang->exists ? 'Edit Barang' : 'Tambah Barang')
@section('page_title', $barang->exists ? 'Edit Barang' : 'Tambah Barang')

@section('content')
<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <form action="{{ $barang->exists ? route('barang.update',$barang->id) : route('barang.store') }}" method="POST">
      @csrf
      @if($barang->exists) @method('PUT') @endif

      <div class="mb-3">
        <label>Kode</label>
        <input type="text" name="kode" class="form-control" value="{{ old('kode',$barang->kode) }}" required>
        @error('kode')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama',$barang->nama) }}" required>
        @error('nama')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      @php
          $kategoriList = [
              'Elektronik',
              'Alat Tulis Kantor (ATK)',
              'Perlengkapan Rumah Tangga',
              'Makanan & Minuman',
              'Lainnya',
          ];
          $selectedValue = old('kategori', $barang->kategori);
      @endphp
      <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
          <option value="">-- Pilih Kategori --</option>
          @foreach($kategoriList as $kategori)
              <option value="{{ $kategori }}" {{ $selectedValue == $kategori ? 'selected' : '' }}>
                  {{ $kategori }}
              </option>
          @endforeach
        </select>
        @error('kategori')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ old('stok',$barang->stok ?? 0) }}" required>
        @error('stok')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="harga" class="form-control" value="{{ old('harga',$barang->harga ?? 0) }}" required>
        @error('harga')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mt-4">
        <button class="btn btn-primary">{{ $barang->exists ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection