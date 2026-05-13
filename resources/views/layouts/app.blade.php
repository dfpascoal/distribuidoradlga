<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DistribuidoraDLGA')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #1a3a5c;
            --sidebar-hover: #2563eb;
            --topbar-height: 60px;
        }

        body { background-color: #f0f4f8; }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand span {
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }
        .sidebar-brand small {
            color: rgba(255,255,255,0.55);
            font-size: 0.7rem;
            display: block;
        }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .sidebar-label {
            color: rgba(255,255,255,0.4);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.75rem 1.5rem 0.25rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1.5rem;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        .sidebar-link:hover,
        .sidebar-link.active {
            color: #fff;
            background: var(--sidebar-hover);
        }
        .sidebar-link i { font-size: 1rem; width: 20px; }
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-footer .user-name { color: #fff; font-size: 0.85rem; font-weight: 600; }
        .sidebar-footer .user-email { color: rgba(255,255,255,0.5); font-size: 0.75rem; }

        /* ── MAIN CONTENT ── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #fff;
            height: var(--topbar-height);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .topbar-title { font-weight: 600; font-size: 1rem; color: #1a3a5c; }
        .page-content { padding: 1.5rem; flex: 1; }

        /* ── BOTTOM NAV (mobile) ── */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: var(--sidebar-bg);
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.15);
        }
        .bottom-nav a {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 0;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.65rem;
            gap: 2px;
        }
        .bottom-nav a i { font-size: 1.25rem; }
        .bottom-nav a.active,
        .bottom-nav a:hover { color: #fff; }

        /* ── RESPONSIVE ── */
        @media (max-width: 767.98px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; padding-bottom: 65px; }
            .bottom-nav { display: flex; }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- SIDEBAR --}}
    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-box-seam text-white fs-4 me-2"></i>
            <span>DistribuidoraDLGA</span>
            <small>Gestão de Produtos Escolares</small>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-label">Principal</div>
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-label mt-2">Cadastros</div>
            <a href="{{ Route::has('suppliers.index') ? route('suppliers.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Fornecedores
            </a>
            <a href="{{ Route::has('schools.index') ? route('schools.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('schools.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> Escolas
            </a>
            <a href="{{ Route::has('distributor.index') ? route('distributor.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('distributor.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i> Distribuidora
            </a>

            <div class="sidebar-label mt-2">Estoque</div>
            <a href="{{ Route::has('products.index') ? route('products.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produtos
            </a>
            <a href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <i class="bi bi-cart3"></i> Pedidos
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-circle text-white fs-4"></i>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-email">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Sair
                </button>
            </form>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="main-wrapper">
        <header class="topbar">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            <span class="text-muted small d-none d-md-inline">
                {{ Auth::user()->name }}
            </span>
        </header>

        <main class="page-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- BOTTOM NAV (mobile) --}}
    <nav class="bottom-nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a href="{{ Route::has('suppliers.index') ? route('suppliers.index') : '#' }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i><span>Fornecedores</span>
        </a>
        <a href="{{ Route::has('schools.index') ? route('schools.index') : '#' }}" class="{{ request()->routeIs('schools.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i><span>Escolas</span>
        </a>
        <a href="{{ Route::has('products.index') ? route('products.index') : '#' }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i><span>Produtos</span>
        </a>
        <a href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i><span>Pedidos</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
