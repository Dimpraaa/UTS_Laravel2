<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  {{-- Judul halaman akan dinamis --}}
  <title>@yield('title','Inventori') - Inventory (UTS)</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  {{-- CSS Terpusat untuk Layout --}}
  <style>
    body {
        background-color: #f8f9fa;
        min-height: 100vh;
    }
    .sidebar {
        height: 100vh;
        background: linear-gradient(135deg, #FFA500 0%, #FF0000 100%);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        width: 240px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .sidebar a {
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        display: block;
        border-radius: 6px;
        transition: background 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
        background: rgba(255, 255, 255, 0.2);
    }
    .sidebar .brand {
        font-weight: 700;
        font-size: 1.3rem;
        letter-spacing: 0.5px;
        padding: 20px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    .content {
        margin-left: 240px;
        padding: 2rem;
    }
    .navbar-top {
        background: white;
        border-bottom: 1px solid #ddd;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    }
    .user-info {
        font-weight: 600;
        color: #fd8d0dff;
    }
    .card-uniq { 
      border-radius:12px; 
      box-shadow: 0 6px 18px rgba(13,110,253,0.06); 
    }
    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }
        .content {
            margin-left: 0;
        }
    }
  </style>
</head>
<body class="bg-light">

    {{-- SIDEBAR (HEADER NAVIGASI) --}}
    <div class="sidebar">
        <div>
            <div class="brand">Inventory (UTS)</div>
            
            {{-- Link Navigasi Dinamis --}}
            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"> Dashboard</a>
            <a href="{{ route('barang.index') }}" class="{{ request()->is('barang*') ? 'active' : '' }}"> Barang</a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('user.index') }}" class="{{ request()->is('users*') ? 'active' : '' }}"> Kelola Staff</a>
            @endif
        </div>

        {{-- FOOTER SIDEBAR (Logout) --}}
        <div class="p-3 border-top border-light">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-light w-100 fw-bold text-danger">
                     < Logout
                </button>
            </form>
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="content">
        {{-- HEADER KONTEN (Top Bar) --}}
        <div class="navbar-top mb-4">
            {{-- Judul Halaman Dinamis --}}
            <h4 class="m-0">@yield('page_title', 'Dashboard')</h4>
            <span class="user-info">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
        </div>

        {{-- Alert Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Di sinilah konten unik setiap halaman akan dimuat --}}
        @yield('content')
    </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>