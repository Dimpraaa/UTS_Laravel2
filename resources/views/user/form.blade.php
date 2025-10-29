@extends('layouts.app')
@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Staff')
@section('page_title', $user->exists ? 'Edit Staff' : 'Tambah Staff Baru')

@section('content')
    {{-- Form di dalam Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ $user->exists ? route('user.update', $user->id) : route('user.store') }}">
                @csrf
                @if($user->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class_alias="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class_alias="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class_alias="form-label">Password</label>
                    <input type="password" name="password" class="form-control" 
                           {{ !$user->exists ? 'required' : '' }} 
                           placeholder="{{ $user->exists ? '(Kosongkan jika tidak ingin diubah)' : '' }}">
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">{{ $user->exists ? 'Update Data' : 'Simpan Staff' }}</button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection