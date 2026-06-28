<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Catatan Mahasiswa')</title>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f4f8;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: linear-gradient(180deg, #1a2a6c 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 25px 20px;
            border-right: 1px solid rgba(255,255,255,0.08);
            position: sticky;
            top: 0;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
        }

        /* ===== LOGO DI SIDEBAR ===== */
        .sidebar .logo-wrapper {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255,255,255,0.08);
        }

        .sidebar .logo-wrapper svg {
            width: 50px;
            height: 50px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .sidebar .logo-wrapper .brand {
            font-weight: 700;
            font-size: 18px;
            color: #ffffff;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .sidebar .logo-wrapper .brand i {
            color: #7eb8ff;
        }

        /* ===== MENU SIDEBAR ===== */
        .sidebar .menu a {
            display: block;
            padding: 12px 16px;
            margin-bottom: 6px;
            border-radius: 12px;
            text-decoration: none;
            color: rgba(255,255,255,0.75);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar .menu a:hover {
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            transform: translateX(6px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .sidebar .menu a.active {
            background: rgba(255,255,255,0.18);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .sidebar .menu a i {
            margin-right: 12px;
            width: 24px;
            text-align: center;
            font-size: 18px;
            color: #7eb8ff;
        }

        .sidebar .menu a.active i {
            color: #ffffff;
        }

        .sidebar .logout-btn {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            padding: 12px;
            border-radius: 12px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .sidebar .logout-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .sidebar .logout-btn i {
            margin-right: 10px;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.08);
            margin: 20px 0;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            padding: 30px 35px;
            min-height: 100vh;
            background: #f0f4f8;
        }

        /* ===== CARD ===== */
        .card-soft {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }

        .card-soft:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .card-header-soft {
            background: transparent;
            border-bottom: 2px solid rgba(26, 42, 108, 0.06);
            padding: 18px 24px;
            font-weight: 600;
            color: #1a2a6c;
        }

        /* ===== TOMBOL ===== */
        .btn-primary-soft {
            background: #2a5298;
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-soft:hover {
            background: #1a2a6c;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(42, 82, 152, 0.3);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: relative;
                padding: 15px;
            }
            .main-content {
                padding: 15px;
            }
            .sidebar .logo-wrapper .brand {
                font-size: 16px;
            }
            .sidebar .menu a {
                padding: 10px 14px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- ===== SIDEBAR ===== -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="logo-wrapper">
                <!-- Logo SVG Buku + Topi Wisuda -->
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="35" width="60" height="45" rx="4" fill="white" stroke="white" stroke-width="3"/>
                    <line x1="35" y1="45" x2="65" y2="45" stroke="#1a2a6c" stroke-width="2.5"/>
                    <line x1="35" y1="52" x2="65" y2="52" stroke="#1a2a6c" stroke-width="2.5"/>
                    <line x1="35" y1="59" x2="55" y2="59" stroke="#1a2a6c" stroke-width="2.5"/>
                    <path d="M50 18 L18 35 L50 52 L82 35 L50 18Z" fill="white" stroke="white" stroke-width="3"/>
                    <rect x="44" y="50" width="12" height="8" fill="#1a2a6c" rx="2"/>
                    <circle cx="50" cy="58" r="4" fill="white"/>
                    <rect x="38" y="64" width="24" height="6" rx="2" fill="white"/>
                    <rect x="42" y="70" width="16" height="8" rx="2" fill="white"/>
                </svg>
                <div class="brand">
                    <i class="bi bi-mortarboard-fill"></i> Catatan Mahasiswa
                </div>
            </div>

            <div class="menu">
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="/profile" class="{{ request()->is('profile') ? 'active' : '' }}">
                    <i class="bi bi-person"></i> Profil
                </a>
                <a href="/matakuliah" class="{{ request()->is('matakuliah*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Mata Kuliah
                </a>
                <a href="/tugas" class="{{ request()->is('tugas*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Tugas
                </a>
                <a href="/materi" class="{{ request()->is('materi*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i> Modul Materi
                </a>
                <a href="/catatan" class="{{ request()->is('catatan*') ? 'active' : '' }}">
                    <i class="bi bi-journal"></i> Catatan Pribadi
                </a>
            </div>

            <div class="sidebar-divider"></div>

            <form method="POST" action="/logout">
                @csrf
                <button class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="col-md-9 col-lg-10 main-content">
            @yield('content')
        </main>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>