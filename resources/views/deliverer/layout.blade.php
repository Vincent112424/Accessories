<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') - Deliverer</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap">
  <style>
    :root {
      --ink-900: #020617;
      --ink-800: #0b1120;
      --ink-700: #0f172a;
      --ink-600: #1e293b;
      --slate-300: #e2e8f0;
      --slate-200: #f1f5f9;
      --brand-500: #a855f7;
      --brand-400: #c084fc;
      --teal-500: #22d3ee;
      --green-500: #22c55e;
      --amber-500: #f59e0b;
      --red-500: #ef4444;
      --header-height: 72px;
      --sidebar-width: 250px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
      color: #e5e7eb;
      min-height: 100vh;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: var(--header-height);
      background: linear-gradient(90deg, #0b1120, #4c1d95, #0ea5e9);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.2);
      z-index: 1000;
      backdrop-filter: blur(6px);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
      font-family: 'Space Grotesk', sans-serif;
      font-weight: 700;
      letter-spacing: 0.5px;
      font-size: 18px;
      text-transform: uppercase;
    }

    .logo i { color: var(--brand-500); font-size: 20px; }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .notif {
      position: relative;
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: rgba(255,255,255,0.2);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.25);
    }

    .notif span {
      position: absolute;
      top: -6px;
      right: -6px;
      background: var(--red-500);
      color: #fff;
      font-size: 11px;
      width: 18px;
      height: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      border: 2px solid var(--ink-800);
    }

    .user-menu { position: relative; }

    .user-trigger {
      background: rgba(255,255,255,0.2);
      border: 1px solid rgba(255,255,255,0.25);
      color: #fff;
      padding: 8px 14px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      font-weight: 500;
    }

    .user-trigger .avatar {
      width: 28px;
      height: 28px;
      border-radius: 10px;
      background: rgba(255,255,255,0.2);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .user-menu .dropdown {
      position: absolute;
      right: 0;
      top: 110%;
      min-width: 180px;
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      display: none;
      box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    }

    .user-menu.open .dropdown { display: block; }

    .user-menu .dropdown a,
    .user-menu .dropdown button {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 12px;
      color: #374151;
      background: transparent;
      border: none;
      text-decoration: none;
      cursor: pointer;
      font-size: 14px;
    }

    .user-menu .dropdown a:hover,
    .user-menu .dropdown button:hover { background: #f9fafb; }

    nav {
      position: fixed;
      top: var(--header-height);
      left: 0;
      width: var(--sidebar-width);
      height: calc(100vh - var(--header-height));
      background: linear-gradient(180deg, #0b1120, #0f172a);
      border-right: 1px solid rgba(148, 163, 184, 0.2);
      padding: 22px 0;
      overflow-y: auto;
    }

    .nav-section { padding: 0 18px; margin-bottom: 16px; }
    .nav-title {
      font-size: 12px;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: rgba(148, 163, 184, 0.7);
      margin-bottom: 12px;
      font-weight: 600;
    }

    nav a {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #e2e8f0;
      text-decoration: none;
      padding: 12px 12px;
      border-radius: 12px;
      font-weight: 500;
      transition: all 0.2s ease;
      margin-bottom: 6px;
    }

    nav a:hover,
    nav a.active {
      background: rgba(148, 163, 253, 0.3);
      color: #fff;
      transform: translateX(4px);
    }

    .content {
      margin-left: var(--sidebar-width);
      padding: 28px 32px 40px;
      margin-top: var(--header-height);
      min-height: calc(100vh - var(--header-height));
    }

    .fade-up {
      animation: fadeUp 0.6s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 960px) {
      nav { position: static; width: 100%; height: auto; }
      .content { margin-left: 0; }
      header { position: sticky; }
      .sidebar-mobile { display: none; }
    }

    @yield('styles')
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <i class="fas fa-soap"></i>
      CompuTech
    </div>
    <div class="header-actions">
      <div class="notif"><i class="fas fa-bell"></i><span>2</span></div>
      <div class="user-menu">
        <button class="user-trigger" onclick="toggleUserMenu()">
          @php
            $delivererDisplayName = session('user_name')
              ?? (Auth::check() ? (Auth::user()->fullname ?? Auth::user()->name ?? Auth::user()->email) : 'Deliverer');
          @endphp
          <span class="avatar"><i class="fas fa-user"></i></span>
          <span>{{ $delivererDisplayName }}</span>
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="dropdown">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <nav>
    <div class="nav-section">
      <div class="nav-title">Delivery</div>
      <a href="{{ route('deliverer.dashboard') }}" class="{{ request()->routeIs('deliverer.dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i>
        Dashboard
      </a>
      <a href="{{ route('deliverer.deliveries') }}" class="{{ request()->routeIs('deliverer.deliveries') ? 'active' : '' }}">
        <i class="fas fa-truck"></i>
        My Deliveries
      </a>
      <a href="{{ route('deliverer.history') }}" class="{{ request()->routeIs('deliverer.history') ? 'active' : '' }}">
        <i class="fas fa-clock"></i>
        Delivery History
      </a>
    </div>
  </nav>

  <div class="content">
    @yield('content')
  </div>

  <script>
    function toggleUserMenu() {
      var userMenu = document.querySelector('.user-menu');
      if (userMenu) {
        userMenu.classList.toggle('open');
      }
    }

    document.addEventListener('click', function(event) {
      var userMenu = document.querySelector('.user-menu');
      if (userMenu && !userMenu.contains(event.target)) {
        userMenu.classList.remove('open');
      }
    });
  </script>
  @yield('scripts')
</body>
</html>
