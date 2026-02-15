<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Administrativo') - HerpesDetect</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            background: #f8fafc;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        /* Logo/Header del Sidebar */
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .sidebar-header .logo-icon {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: white;
        }

        .sidebar-header p {
            font-size: 0.85rem;
            margin-top: 5px;
            opacity: 0.9;
        }

        /* Navegación */
        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-section-title {
            padding: 15px 20px 10px 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            font-weight: 600;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(79, 172, 254, 0.1);
            color: #4facfe;
            padding-left: 24px;
        }

        .sidebar a:hover::before {
            transform: scaleY(1);
        }

        .sidebar a.active {
            background: rgba(79, 172, 254, 0.15);
            color: #4facfe;
            font-weight: 600;
        }

        .sidebar a.active::before {
            transform: scaleY(1);
        }

        .nav-icon {
            font-size: 1.3rem;
            min-width: 24px;
            text-align: center;
        }

        /* User Info Section */
        .sidebar-user {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin: 20px 0;
            background: rgba(0, 0, 0, 0.2);
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 10px;
        }

        .user-name {
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            margin-bottom: 4px;
        }

        .user-role {
            text-align: center;
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* Logout Form */
        .logout-section {
            padding: 20px;
        }

        .btn-logout {
            width: 100%;
            padding: 14px;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 2px solid rgba(239, 68, 68, 0.3);
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: #ef4444;
            transform: translateY(-2px);
        }

        .btn-logout::before {
            content: "🚪";
            font-size: 1.1rem;
        }

        /* Content Area */
        .content {
            margin-left: 280px;
            padding: 0;
            width: calc(100% - 280px);
            min-height: 100vh;
            background: #f8fafc;
        }

        /* Top Bar */
        .topbar {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left h1 {
            font-size: 1.8rem;
            color: #1e293b;
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-date {
            color: #64748b;
            font-size: 0.9rem;
        }

        .topbar-notifications {
            position: relative;
            cursor: pointer;
            font-size: 1.5rem;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* Content Wrapper */
        .content-wrapper {
            padding: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.mobile-open {
                width: 280px;
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                color: white;
                border: none;
                padding: 12px 16px;
                border-radius: 10px;
                font-size: 1.2rem;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
            }

            .topbar {
                padding-left: 70px;
            }
        }

        @media (min-width: 769px) {
            .mobile-menu-toggle {
                display: none;
            }
        }

        /* Scrollbar personalizado para el sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(79, 172, 254, 0.5);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(79, 172, 254, 0.7);
        }
    </style>
</head>
<body>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Header/Logo -->
        <div class="sidebar-header">
            <div class="logo-icon">🏥</div>
            <h2>HerpesDetect</h2>
            <p>Sistema Médico</p>
        </div>

        <!-- User Info -->
        <div class="sidebar-user">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Administrador</div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-section-title">Menú Principal</div>
            
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('doctores') }}" class="{{ request()->routeIs('doctores') ? 'active' : '' }}">
                <span class="nav-icon">👨‍⚕️</span>
                <span>Doctores</span>
            </a>
            
            <a href="{{ route('pacientes') }}" class="{{ request()->routeIs('pacientes') ? 'active' : '' }}">
                <span class="nav-icon">👥</span>
                <span>Pacientes</span>
            </a>
            
            <a href="{{ route('medicamentos') }}" class="{{ request()->routeIs('medicamentos') ? 'active' : '' }}">
                <span class="nav-icon">💊</span>
                <span>Medicamentos</span>
            </a>
            
            <a href="{{ route('tratamientos') }}" class="{{ request()->routeIs('tratamientos') ? 'active' : '' }}">
                <span class="nav-icon">📋</span>
                <span>Tratamientos</span>
            </a>
        </nav>

        <!-- Logout -->
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Cerrar Sesión</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-left">
                <h1>@yield('title', 'Panel Administrativo')</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    📅 {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                </div>
                <div class="topbar-notifications">
                    🔔
                    <span class="notification-badge">3</span>
                </div>
            </div>
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <script>
        // Toggle mobile menu
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) &&
                sidebar.classList.contains('mobile-open')) {
                sidebar.classList.remove('mobile-open');
            }
        });
    </script>

</body>
</html>