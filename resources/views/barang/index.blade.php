@extends('layouts.app')
@section('title', 'Daftar Barang')
@section('page_title', 'Manage Barang')

@section('content')
    {{-- Search + Add --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex" style="gap: 10px;">
            <input type="text" name="q" class="form-control" placeholder=" Cari nama/kode" value="{{ request('q') }}" style="width: 250px;">
            
            <select name="kategori" class="form-select" style="width: 200px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-outline-secondary">Cari</button>
        </form>

        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
            <a href="{{ route('barang.create') }}" class="btn btn-success"> Tambah Barang</a>
        @endif
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $b)
                    <tr>
                        <td>{{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}</td>
                        <td>{{ $b->kode }}</td>
                        <td>{{ $b->nama }}</td>
                        <td>{{ $b->kategori }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td class="text-center">
                                <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm"> Edit</a>
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini?')"> Hapus</button>
                                </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $barangs->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection