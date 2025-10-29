@extends('layouts.app')
@section('title', 'Login - Inventory (UTS)')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #FFA500 0%, #FF0000 100%);
        min-height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 400px;
        padding: 2rem;
        position: relative;
        left: -200px;
        animation: fadeIn 0.6s ease-in-out;
    }

    .login-header {
        text-align: center;
        font-weight: 700;
        font-size: 1.6rem;
        color: #fd650dff;
        letter-spacing: 0.5px;
        margin-bottom: 1.2rem;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 12px;
    }

    .btn-login {
        border-radius: 10px;
        width: 100%;
        font-weight: 600;
        letter-spacing: 0.3px;
        background: linear-gradient(135deg, #FF0000, #FFA500);
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .login-footer {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.85rem;
        color: #555;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="login-card">
    <h2 class="login-header">Inventory (UTS)</h2>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li style="font-size: 0.9rem;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="Masukkan email kamu">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                required
                placeholder="Masukkan password">
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login">Masuk</button>
    </form>

    <div class="login-footer">
        © {{ date('Y') }} <strong>Inventory (UTS)</strong> Bagas & Bakti
    </div>
</div>
@endsection
