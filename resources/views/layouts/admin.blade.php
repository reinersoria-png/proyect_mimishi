<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | MIMISHI</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            height: 100%;
            font-family: 'Segoe UI', Roboto, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f0f2f5 !important;
            color: #1e293b;
        }

        /* BARRA SUPERIOR GRIS OSCURO + AZUL */
        .admin-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 58px;
            background: #2b333d !important;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            z-index: 1000;
            border-bottom: 1px solid #1f252d;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
        }
        .topbar-brand img {
            height: 34px;
            width: auto;
            background: #ffffff;
            padding: 3px 8px;
            border-radius: 5px;
        }
        .topbar-admin-tag {
            font-size: 13px;
            font-weight: 700;
            color: #cbd5e1;
            letter-spacing: 0.4px;
        }
        .topbar-pill-badge {
            background: #2b87d3;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .topbar-pill-badge:hover {
            background: #226eab;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 14px;
            border-left: 1px solid #3f4a57;
        }
        .topbar-user-info {
            text-align: right;
            line-height: 1.25;
        }
        .topbar-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }
        .topbar-logout-btn {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 11.5px;
            cursor: pointer;
            padding: 0;
        }
        .topbar-logout-btn:hover {
            color: #60a5fa;
            text-decoration: underline;
        }
        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ffffff;
            color: #2b333d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        /* CONTENEDOR PRINCIPAL */
        .admin-shell {
            display: flex;
            padding-top: 58px;
            min-height: 100vh;
        }

        /* SIDEBAR IZQUIERDO GRIS PIZARRA */
        .admin-sidebar {
            width: 225px;
            background: #2f3843 !important;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #242b34;
        }
        .sidebar-store-header {
            background: #252c35;
            padding: 14px 16px;
            border-bottom: 1px solid #1f252d;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-store-header small {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
        }
        .sidebar-status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #2b87d3;
            box-shadow: 0 0 0 3px rgba(43, 135, 211, 0.25);
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            padding: 8px 0;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 18px;
            color: #cbd5e1 !important;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }
        .sidebar-nav a:hover {
            background: #384350 !important;
            color: #ffffff !important;
        }
        .sidebar-nav a.active {
            background: #2b87d3 !important;
            color: #ffffff !important;
            font-weight: 700;
            border-left-color: #93c5fd;
        }
        .sidebar-nav-icon {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        /* ÁREA CENTRAL */
        .admin-main-content {
            flex: 1;
            padding: 24px 28px 48px;
            background: #f0f2f5 !important;
            min-width: 0;
        }
        .admin-main-content h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 18px;
        }

        /* ALERTAS Y ERRORES */
        .notice {
            padding: 12px 16px;
            border-radius: 5px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 600;
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        .error {
            padding: 12px 16px;
            border-radius: 5px;
            margin-bottom: 18px;
            font-size: 13.5px;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .error ul {
            margin: 6px 0 0 18px;
        }

        /* COMPATIBILIDAD PARA OTRAS VISTAS DEL ADMIN */
        .admin-main-content .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 4px;
            background: #2b87d3 !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .admin-main-content .btn:hover {
            background: #226eab !important;
        }
        .admin-main-content .btn.secondary {
            background: #475569 !important;
            color: #ffffff !important;
        }
        .admin-main-content .btn.secondary:hover {
            background: #334155 !important;
        }
        .admin-main-content .tablewrap {
            background: #ffffff;
            border-radius: 5px;
            border: 1px solid #dce1e7;
            overflow-x: auto;
        }
        .admin-main-content .tablewrap table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }
        .admin-main-content .tablewrap th {
            background: #2f3843 !important;
            color: #ffffff !important;
            padding: 11px 16px;
            font-size: 12px;
            text-transform: uppercase;
            border-bottom: 2px solid #2b87d3;
        }
        .admin-main-content .tablewrap td {
            padding: 11px 16px;
            border-bottom: 1px solid #e5e9f0;
            color: #334155;
        }
        .admin-main-content input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .admin-main-content select,
        .admin-main-content textarea {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13.5px;
            color: #1e293b;
            background: #ffffff;
        }
        .admin-main-content input:focus,
        .admin-main-content select:focus,
        .admin-main-content textarea:focus {
            outline: none;
            border-color: #2b87d3;
        }


        .admin-main-content .card {
            background: #ffffff;
            border: 1px solid #dce1e7;
            border-radius: 10px;
            padding: 18px 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .admin-main-content .card h2 {
            font-size: 18px;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .admin-main-content .muted {
            color: #64748b;
            font-size: 13px;
        }
        .admin-main-content .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #075985;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .admin-main-content .formgrid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .admin-main-content .formgrid > div,
        .admin-main-content .formgrid > label {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .admin-main-content label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }
        .admin-main-content textarea {
            min-height: 100px;
            resize: vertical;
        }
        .admin-main-content .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 10px;
            margin-bottom: 16px;
        }
        .admin-main-content .toolbar label {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .admin-main-content .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        .admin-main-content .metric {
            display: block;
            margin-top: 8px;
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
        }
        .admin-main-content .link-btn {
            color: #2b87d3;
            font-weight: 600;
            text-decoration: none;
        }
        .admin-main-content .link-btn:hover {
            text-decoration: underline;
        }
        .admin-main-content .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }
        .admin-main-content .section-title h2 {
            margin: 0;
        }

        @media (max-width: 820px) {
            .admin-shell {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @php
        $menuItems = [
            'admin.dashboard'       => ['texto' => 'Panel', 'icono' => '📊'],
            'admin.productos.index' => ['texto' => 'Productos y stock', 'icono' => '📦'],
            'admin.categorias.index'=> ['texto' => 'Categorías', 'icono' => '🗂️'],
            'admin.clientes.index'  => ['texto' => 'Clientes', 'icono' => '👥'],
            'admin.pedidos.index'   => ['texto' => 'Pedidos', 'icono' => '🧾'],
            'admin.delivery.index'  => ['texto' => 'Delivery', 'icono' => '🚚'],
            'admin.promociones.index'=>['texto' => 'Promociones', 'icono' => '🏷️'],
            'admin.reclamos.index'  => ['texto' => 'Reclamos', 'icono' => '⚠️'],
            'admin.reportes.index'  => ['texto' => 'Reportes', 'icono' => '📈'],
        ];
    @endphp

    <header class="admin-topbar">
        <div class="topbar-left">
            <a href="{{ route('admin.dashboard') }}" class="topbar-brand">
                <img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI">
            </a>
            <span class="topbar-admin-tag">Administración</span>
        </div>

        <div class="topbar-right">
            <a href="{{ route('home') }}" class="topbar-pill-badge" target="_blank">Ver tienda</a>

            <div class="topbar-user-box">
                <div class="topbar-user-info">
                    <div class="topbar-user-name">{{ auth()->user()->name ?? 'Administrador' }}</div>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="topbar-logout-btn">Cerrar sesión</button>
                    </form>
                </div>
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </div>
    </header>

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="sidebar-store-header">
                <small>GESTIÓN DE TIENDA</small>
                <span class="sidebar-status-dot" title="Sistema activo"></span>
            </div>

            <nav class="sidebar-nav">
                @foreach($menuItems as $ruta => $item)
                    <a class="{{ request()->routeIs($ruta, str_replace('.index', '.*', $ruta)) ? 'active' : '' }}"
                       href="{{ route($ruta) }}">
                        <span class="sidebar-nav-icon">{{ $item['icono'] }}</span>
                        <span>{{ $item['texto'] }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="admin-main-content">
            <h1>@yield('title')</h1>

            @if(session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error" role="alert">
                    <strong>Revisa los datos:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>