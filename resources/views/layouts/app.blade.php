<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Lab Laptop') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1f2933, #111827);
            min-height: 100vh;
        }

        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 25px 45px rgba(0,0,0,.4);
        }

        /* ===== AdminLTE-like Sidebar ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            padding: 16px 0;
            border-radius: 0;
        }

        /* Header */
        .sidebar-header {
            padding: 0 20px 16px;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-header h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .sidebar-header small {
            font-size: 12px;
            color: #9ca3af;
        }

        /* Menu */
        .sidebar .nav {
            gap: 2px;
        }

        .sidebar .nav-link {
            padding: 12px 20px;
            border-radius: 0;
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
        }

        /* Active menu ala AdminLTE */
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            border-left: 4px solid #3b82f6;
            padding-left: 16px;
            font-weight: 600;
        }

        /* Logout */
        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-footer button {
            font-size: 14px;
        }


        .nav-link {
            color: #e5e7eb;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
        }

        .hero-wrapper {
            background: linear-gradient(
                rgba(18, 21, 47, 0.85),
                rgba(18, 21, 47, 0.85)
            ),
            url('/images/hero-lab.jpg') center / cover no-repeat;
        }
            /* ===== Glass Table Hover ===== */
        .table tbody tr {
            transition: all 0.25s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15);
        }

    </style>
</head>
<body>

{{-- ================= GUEST (NO SIDEBAR) ================= --}}
@guest
    @yield('content')
@endguest

{{-- ================= AUTH (WITH SIDEBAR) ================= --}}
@auth
<div class="d-flex">

    <aside class="sidebar glass text-white d-flex flex-column">

        {{-- HEADER --}}
        <div class="sidebar-header">
            <h4>LABORATORIUM RPL</h4>
            <small>Inventory</small>
        </div>
    
        {{-- MENU --}}
        <ul class="nav flex-column flex-grow-1">
    
            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="/admin"
                       class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
    
                <li class="nav-item">
                    <a href="/admin/laptop"
                       class="nav-link {{ request()->is('admin/laptop*') ? 'active' : '' }}">
                        Data Laptop
                    </a>
                </li>
    
                <li class="nav-item">
                    <a href="/admin/peminjaman"
                       class="nav-link {{ request()->is('admin/peminjaman*') ? 'active' : '' }}">
                        Peminjaman
                    </a>
                </li>
            @endif
    
            @if(auth()->user()->role === 'siswa')
            <li class="nav-item">
                <a href="/siswa"
                   class="nav-link {{ request()->is('siswa') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
                <li class="nav-item">
                    <a href="/siswa/pinjam"
                       class="nav-link {{ request()->is('siswa/pinjam*') ? 'active' : '' }}">
                        Pinjam Laptop
                    </a>
                </li>
            @endif
    
        </ul>
    
        {{-- FOOTER / LOGOUT --}}
        <div class="sidebar-footer mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>
        </div>
    
    </aside>
    
    

    <!-- Content -->
    <main class="flex-fill p-4">
        @yield('content')
    </main>

</div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
