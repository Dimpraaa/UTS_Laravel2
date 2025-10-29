@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 p-4">
        <h5>Welcome </h5>
        <p class="text-muted">
            Halo <strong>{{ auth()->user()->name }}</strong>, kamu login sebagai 
            <strong>{{ strtoupper(auth()->user()->role) }}</strong>.
        </p>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('barang.index') }}" class="btn btn-success me-2"> Kelola Barang</a>
            <a href="{{ route('user.index') }}" class="btn btn-outline-warning"> Kelola Staff</a>
        @else
            <a href="{{ route('barang.index') }}" class="btn btn-warning"> Barang Saya</a>
        @endif
    </div>
</div>
@endsection