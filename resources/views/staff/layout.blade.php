<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Staff Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #a855f7;
            --secondary-color: #0b1120;
            --accent-color: #22d3ee;
            --success-color: #22c55e;
            --warning-color: #fbbf24;
            --danger-color: #f97373;
            --light-color: #f9fafb;
            --dark-color: #020617;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #020617;
            color: #e5e7eb;
        }

        /* Header (match admin style) */
        header {
            background: linear-gradient(90deg, #0b1120, #4c1d95, #22d3ee);
            color: #f9fafb;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 600;
        }

        .logo i {
            font-size: 28px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-menu { position: relative; }
        .user-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 8px;
            padding: 8px 10px;
            color: #fff;
            cursor: pointer;
        }
        .user-trigger .user-avatar {
            display: inline-flex;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            align-items: center;
            justify-content: center;
        }
        .user-trigger i.fa-chevron-down { color: #f3f4f6; }
        .user-menu .dropdown {
            position: absolute;
            right: 0;
            top: 110%;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(0,0,0,.08);
            min-width: 180px;
            display: none;
            overflow: hidden;
            z-index: 1001;
        }
        .user-menu .dropdown a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            color: #374151;
            text-decoration: none;
            border-bottom: 1px solid #f1f3f5;
        }
        .user-menu .dropdown a:hover { background: #f9fafb; }
        .user-menu.open .dropdown { display: block; }

        /* Sidebar (match admin style) */
        nav {
            background: var(--secondary-color);
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: var(--header-height);
            left: 0;
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 999;
        }

        .nav-section { padding: 20px 0; }
        .nav-title {
            padding: 0 20px;
            margin-bottom: 10px;
            font-size: 12px;
            text-transform: uppercase;
            color: #8395a7;
            font-weight: 600;
            letter-spacing: 1px;
        }
        nav a {
            color: #dfe6e9;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        nav a:hover, nav a.active {
            background: rgba(255,255,255,0.1);
            border-left-color: var(--primary-color);
            color: white;
        }
        nav a i { width: 20px; text-align: center; }

        /* Content */
        .content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
        }

        @yield('styles')
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            CompuTech
        </div>
        <div class="header-actions">
            <div class="user-menu">
                <button class="user-trigger" onclick="toggleUserMenu()">
                    @php
                        $staffDisplayName = session('user_name') ?? (Auth::check() ? (Auth::user()->email) : 'Staff');
                    @endphp
                    <div class="user-avatar">
                        @if (session('profile_picture_url'))
                            <img src="{{ session('profile_picture_url') }}" alt="Avatar" style="width:28px;height:28px;border-radius:50%;object-fit:cover;" />
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span>{{ $staffDisplayName }}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="{{ route('staff.profile') }}" class="staff-profile-link"><i class="fas fa-user-cog"></i> My Profile</a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background:none;border:none;width:100%;text-align:left;cursor:pointer;display:flex;align-items:center;gap:8px;padding:10px 12px;color:#374151;font-size:16px;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Navigation -->
    <nav>
        <div class="nav-section">
            <div class="nav-title">MAIN</div>
            <a href="{{ route('staff') }}" class="{{ request()->routeIs('staff') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">TASKS</div>
            <a href="{{ route('staff.orders') }}" class="{{ request()->routeIs('staff.orders') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i>
                Manage Orders
            </a>
            <a href="{{ route('staff.walkin') }}" class="{{ request()->routeIs('staff.walkin') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i>
                Walk-in Sales
            </a>
            <a href="{{ route('staff.payments') }}" class="{{ request()->routeIs('staff.payments') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i>
                Payment
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">INVENTORY</div>
            <a href="{{ route('staff.products') }}" class="{{ (request()->routeIs('staff.products') && !request()->routeIs('staff.products.view')) ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                Products
            </a>
            <a href="{{ route('staff.inventory') }}" class="{{ request()->routeIs('staff.inventory') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i>
                Manage Stocks
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">MANAGEMENT</div>
            <a href="{{ route('staff.reports') }}" class="{{ request()->routeIs('staff.reports') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                Report
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <style>
      .sp-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000;display:none}
      .sp-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(17,24,39,0.55)}
      .sp-modal-dialog{position:relative;background:#fff;border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,0.25);width:94%;max-width:800px;margin:40px auto;overflow:hidden;transform:translateY(10px);opacity:0;transition:opacity .2s ease, transform .2s ease}
      .sp-modal[style*="display: block"] .sp-modal-dialog{transform:translateY(0);opacity:1}
      .sp-modal-header{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #e5e7eb}
      .sp-modal-title{font-weight:700;color:#111827;font-size:16px}
      .sp-close-btn{background:transparent;border:none;color:#374151;cursor:pointer;font-size:18px;line-height:1}
      .sp-close-btn:hover{color:#111827}
      .sp-modal-body{padding:18px;background:#ffffff;max-height:70vh;overflow:auto}
      .sp-modal-body .profile-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:18px;margin:0}
      .sp-modal-body .profile-header{display:flex;align-items:center;gap:14px;margin-bottom:14px}
      .sp-modal-body .avatar{width:64px;height:64px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
      .sp-modal-body .avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
      .sp-modal-body .page-actions{display:flex;gap:8px}
      .sp-modal-body .form-group{margin-bottom:12px}
      .sp-modal-body .form-label{display:block;margin-bottom:6px;font-weight:600;color:#374151}
      .sp-modal-body .form-control{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
      .sp-modal-body .btn{padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb;background:#fff;cursor:pointer}
      .sp-modal-body .btn-primary{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
      .sp-modal-body .alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}
      .sp-modal-body .alert-success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
      .sp-modal-body .alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
      @media (max-width: 640px){ .sp-modal-dialog{margin:24px auto;width:95%} .sp-modal-body{padding:14px} }
    </style>

    <div id="staffProfileModal" class="sp-modal">
      <div class="sp-modal-backdrop"></div>
      <div class="sp-modal-dialog">
        <div class="sp-modal-header">
          <div class="sp-modal-title">My Profile</div>
          <button id="staffProfileClose" class="sp-close-btn" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>
        <div class="sp-modal-body"></div>
      </div>
    </div>

    <script>
        function toggleUserMenu() {
            const userMenu = document.querySelector('.user-menu');
            userMenu.classList.toggle('open');
        }

        // Close user menu when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(event.target)) {
                userMenu.classList.remove('open');
            }
        });

        (function(){
          var spModal = document.getElementById('staffProfileModal');
          var spBody = spModal ? spModal.querySelector('.sp-modal-body') : null;
          var spTitle = spModal ? spModal.querySelector('.sp-modal-title') : null;
          function openSP(){ if(spModal){ spModal.style.display='block'; } }
          function closeSP(){ if(spModal){ spModal.style.display='none'; if(spBody){ spBody.innerHTML=''; } } }
          var spCloseBtn = document.getElementById('staffProfileClose');
          if(spCloseBtn){ spCloseBtn.addEventListener('click', closeSP); }

          document.addEventListener('click', function(e){
            var link = e.target.closest('.staff-profile-link');
            if(!link){ return; }
            e.preventDefault();
            fetch('{{ route("staff.profile") }}?v=' + Date.now(), { 
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                } 
            })
              .then(function(r){ if(!r.ok){ throw new Error('bad'); } return r.text(); })
              .then(function(html){
                if(!spBody || !spTitle){ return; }
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var card = tmp.querySelector('.profile-card');
                var titleEl = tmp.querySelector('h1, h2, .page-title');
                spTitle.textContent = titleEl ? titleEl.textContent : 'My Profile';
                spBody.innerHTML = card ? card.outerHTML : html;
                var modalAvatarImg = spBody.querySelector('.profile-header .avatar img');
                if(modalAvatarImg){
                  modalAvatarImg.src = modalAvatarImg.src + (modalAvatarImg.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                }
                wireStaffProfileForm();
                openSP();
              })
              .catch(function(){ window.location.href = link.href; });
          });

          function wireStaffProfileForm(){
            var form = spBody ? spBody.querySelector('form') : null;
            if(!form){ return; }
            var submitBtn = form.querySelector('button[type="submit"]');
            form.addEventListener('submit', function(ev){
              ev.preventDefault();
              var fd = new FormData(form);
              if(submitBtn){ submitBtn.disabled = true; }
              var postUrl = (form.getAttribute('action') || '{{ route("staff.profile") }}');
              fetch(postUrl, {
                method: 'POST',
                body: fd,
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
              })
              .then(function(r){ if(!r.ok){ throw new Error('bad'); } return r.text(); })
              .then(function(html){
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var card = tmp.querySelector('.profile-card');
                spBody.innerHTML = card ? card.outerHTML : html;
                var modalAvatarImg = spBody.querySelector('.profile-header .avatar img');
                var headerAvatarContainer = document.querySelector('.user-avatar');
                if (headerAvatarContainer && modalAvatarImg) {
                  var newSrc = modalAvatarImg.src;
                  var existingImg = headerAvatarContainer.querySelector('img');
                  var bust = (newSrc.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                  if (!existingImg) {
                    headerAvatarContainer.innerHTML = '<img src="' + newSrc + bust + '" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">';
                  } else {
                    existingImg.src = newSrc + bust;
                  }
                }
                wireStaffProfileForm();
                if(submitBtn){ submitBtn.disabled = false; }
              })
              .catch(function(){
                if(submitBtn){ submitBtn.disabled = false; }
                window.location.href = postUrl;
              });
            });
          }
        })();
    </script>
    @yield('scripts')
</body>
</html>
