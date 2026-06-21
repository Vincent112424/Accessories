<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Dashboard</title>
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
            --dark-color: #0f172a;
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
            background-color: #0f172a;
            color: #e5e7eb;
        }
        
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
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* User dropdown styles */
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
            min-width: 200px;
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
        }
        .user-menu .dropdown a:hover { background: #f9fafb; }
        .user-menu.open .dropdown { display: block; }
        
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
        
        .nav-section {
            padding: 20px 0;
        }
        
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
        
        nav a i {
            width: 20px;
            text-align: center;
        }
        
        .content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
            background-color: #0f172a;
        }

        /* Additional common styles */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-icon.blue {
            background: rgba(74, 107, 223, 0.1);
            color: var(--primary-color);
        }
        
        .stat-icon.green {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }
        
        .stat-icon.orange {
            background: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }
        
        .stat-icon.red {
            background: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
        }
        
        .stat-change {
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .stat-change.positive {
            color: var(--success-color);
        }
        
        .stat-change.negative {
            color: var(--danger-color);
        }

        /* Table styles */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 25px;
            text-align: left;
            border-bottom: 1px solid #f1f3f4;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 14px;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #8b2a2a;
        }
        
        .btn-success {
            background: var(--success-color);
            color: white;
        }
        
        .btn-success:hover {
            background: #27ae60;
        }
        
        .btn-warning {
            background: var(--warning-color);
            color: white;
        }
        
        .btn-warning:hover {
            background: #e67e22;
        }
        
        .btn-danger {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-secondary {
            background: #8395a7;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #6c7a89;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 14px;
        }

        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid transparent;
        }
        
        .status-available {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .status-low {
            background-color: #fff3cd;
            color: #856404;
            border-color: #ffeaa7;
        }
        
        .status-out {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #f9fafb;
            margin: 0;
        }
        
        /* Card Styles */
        .card {
            background: #1e293b;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #334155;
        }
        
        .card-header {
            padding: 20px 25px;
            background: #0f172a;
            border-bottom: 1px solid #334155;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #f9fafb;
            margin: 0;
        }
        
        .card-body {
            padding: 30px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #e5e7eb;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #475569;
            border-radius: 8px;
            font-size: 14px;
            background: #0f172a;
            color: #f9fafb;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.1);
        }
        
        .form-control::placeholder {
            color: #64748b;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23e5e7eb' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 10-1.414-1.414z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
            padding-right: 40px;
        }
        
        select.form-control option {
            background: #1e293b;
            color: #f9fafb;
            padding: 10px;
        }
        
        input[type="file"].form-control {
            padding: 10px;
            cursor: pointer;
        }
        
        input[type="file"].form-control::file-selector-button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
            font-weight: 500;
        }
        
        input[type="file"].form-control::file-selector-button:hover {
            background: #9333ea;
        }
        
        .form-text {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #94a3b8;
        }
        
        .text-muted {
            color: #94a3b8;
        }
        
        /* Grid System */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
            padding: 0 10px;
        }
        
        .col-md-4 {
            flex: 0 0 33.333%;
            max-width: 33.333%;
            padding: 0 10px;
        }
        
        .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
            padding: 0 10px;
        }
        
        @media (max-width: 768px) {
            .col-md-6, .col-md-4, .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
        
        /* Form Actions */
        .form-actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #334155;
            display: flex;
            gap: 10px;
        }
        
        .form-actions .btn {
            padding: 12px 24px;
            font-size: 15px;
        }
        
        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .alert li {
            margin: 5px 0;
        }
        
        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        
        .alert-warning {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }
        
        .alert-info {
            background-color: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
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
                        $avatarUrl = session('profile_picture_url');
                        if (!$avatarUrl && Auth::check()) {
                            $avatarUrl = Auth::user()->profile_picture_url ?? null;
                        }
                        $displayName = session('user_name') ?? (Auth::check() ? (Auth::user()->name ?? Auth::user()->email) : 'Admin');
                    @endphp
                    <div class="user-avatar" style="overflow:hidden">
                        @if (!empty($avatarUrl))
                            <img src="{{ $avatarUrl }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span>{{ $displayName }}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="/admin/profile" class="admin-profile-link">
                        <i class="fas fa-id-card"></i>
                        My Profile
                    </a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Navigation -->
    <nav>
        <div class="nav-section">
            <div class="nav-title">MAIN</div>
            <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">MANAGEMENT</div>
            <a href="/admin/staff" class="{{ request()->is('admin/staff*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                Manage Staff
            </a>
            <a href="/admin/payments" class="{{ request()->is('admin/payments*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i>
                Payment
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">INVENTORY</div>
            <a href="/admin/products" class="{{ (request()->is('admin/products*') && !request()->is('admin/add-stock')) ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i>
                Manage Products
            </a>
            <a href="/admin/add-stock" class="{{ request()->is('admin/add-stock') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i>
                Inventory
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">REPORT</div>
            <a href="/admin/transactions" class="{{ request()->is('admin/transactions*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                Transaction
            </a>
            <a href="/admin/sales" class="{{ request()->is('admin/sales*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                Sales Report
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <style>
      .ap-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000;display:none}
      .ap-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(17,24,39,0.55)}
      .ap-modal-dialog{position:relative;background:#fff;border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,0.25);width:94%;max-width:800px;margin:40px auto;overflow:hidden;transform:translateY(10px);opacity:0;transition:opacity .2s ease, transform .2s ease}
      .ap-modal[style*="display: block"] .ap-modal-dialog{transform:translateY(0);opacity:1}
      .ap-modal-header{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #e5e7eb}
      .ap-modal-title{font-weight:700;color:#111827;font-size:16px}
      .ap-close-btn{background:transparent;border:none;color:#374151;cursor:pointer;font-size:18px;line-height:1}
      .ap-close-btn:hover{color:#111827}
      .ap-modal-body{padding:18px;background:#ffffff;max-height:70vh;overflow:auto}
      .ap-modal-body .profile-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:18px;margin:0}
      .ap-modal-body .profile-header{display:flex;align-items:center;gap:14px;margin-bottom:14px}
      .ap-modal-body .avatar{width:64px;height:64px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
      .ap-modal-body .avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
      .ap-modal-body .page-actions{display:flex;gap:8px}
      .ap-modal-body .form-group{margin-bottom:12px}
      .ap-modal-body .form-label{display:block;margin-bottom:6px;font-weight:600;color:#374151}
      .ap-modal-body .form-control{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
      .ap-modal-body .btn{padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb;background:#fff;cursor:pointer}
      .ap-modal-body .btn-primary{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
      .ap-modal-body .alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}
      .ap-modal-body .alert-success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
      .ap-modal-body .alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
      @media (max-width: 640px){ .ap-modal-dialog{margin:24px auto;width:95%} .ap-modal-body{padding:14px} }
    </style>

    <div id="adminProfileModal" class="ap-modal">
      <div class="ap-modal-backdrop"></div>
      <div class="ap-modal-dialog">
        <div class="ap-modal-header">
          <div class="ap-modal-title">My Profile</div>
          <button id="adminProfileClose" class="ap-close-btn" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>
        <div class="ap-modal-body"></div>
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
          var apModal = document.getElementById('adminProfileModal');
          var apBody = apModal ? apModal.querySelector('.ap-modal-body') : null;
          var apTitle = apModal ? apModal.querySelector('.ap-modal-title') : null;
          function openAP(){ if(apModal){ apModal.style.display='block'; } }
          function closeAP(){ if(apModal){ apModal.style.display='none'; if(apBody){ apBody.innerHTML=''; } } }
          var apCloseBtn = document.getElementById('adminProfileClose');
          if(apCloseBtn){ apCloseBtn.addEventListener('click', closeAP); }
          // Disable backdrop click-to-close; only X closes
          // Intentionally no handler on backdrop

          document.addEventListener('click', function(e){
            var link = e.target.closest('.admin-profile-link');
            if(!link){ return; }
            e.preventDefault();
            fetch('/admin/profile?v=' + Date.now(), { 
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                } 
            })
              .then(function(r){ return r.text(); })
              .then(function(html){
                if(!apBody || !apTitle){ return; }
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var card = tmp.querySelector('.profile-card');
                var titleEl = tmp.querySelector('h1, h2, .page-title');
                apTitle.textContent = titleEl ? titleEl.textContent : 'My Profile';
                apBody.innerHTML = card ? card.outerHTML : html;
                var modalAvatarImg = apBody.querySelector('.profile-header .avatar img');
                if(modalAvatarImg){
                  modalAvatarImg.src = modalAvatarImg.src + (modalAvatarImg.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                }
                wireAdminProfileForm();
                openAP();
              })
              .catch(function(){ alert('Failed to load profile form'); });
          });

          function wireAdminProfileForm(){
            var form = apBody ? apBody.querySelector('form') : null;
            if(!form){ return; }
            var submitBtn = form.querySelector('button[type="submit"]');
            form.addEventListener('submit', function(ev){
              ev.preventDefault();
              var fd = new FormData(form);
              if(submitBtn){ submitBtn.disabled = true; }
              var postUrl = (form.getAttribute('action') || '/admin/profile');
              fetch(postUrl, {
                method: 'POST',
                body: fd,
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
              })
              .then(function(r){ return r.text(); })
              .then(function(html){
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var card = tmp.querySelector('.profile-card');
                var titleEl = tmp.querySelector('h1, h2, .page-title');
                apTitle.textContent = titleEl ? titleEl.textContent : 'My Profile';
                apBody.innerHTML = card ? card.outerHTML : html;
                // Immediately refetch to ensure freshest avatar (server may cache view)
                fetch('/admin/profile?v=' + Date.now(), { 
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    } 
                })
                  .then(function(rr){ return rr.text(); })
                  .then(function(newHtml){
                    var t2 = document.createElement('div');
                    t2.innerHTML = newHtml;
                    var c2 = t2.querySelector('.profile-card');
                    if(c2){ apBody.innerHTML = c2.outerHTML; }
                    var modalAvatarImg2 = apBody.querySelector('.profile-header .avatar img');
                    if(modalAvatarImg2){
                      modalAvatarImg2.src = modalAvatarImg2.src + (modalAvatarImg2.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                    }
                    wireAdminProfileForm();
                  })
                  .catch(function(){ /* ignore, keep current content */ });
                var modalAvatarImg = apBody.querySelector('.profile-header .avatar img');
                if(modalAvatarImg){
                  modalAvatarImg.src = modalAvatarImg.src + (modalAvatarImg.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                }
                wireAdminProfileForm();
                var newAvatar = tmp.querySelector('.profile-header .avatar img');
                var headerAvatarImg = document.querySelector('.user-trigger .user-avatar img');
                if(newAvatar){
                  if(headerAvatarImg){
                    headerAvatarImg.src = newAvatar.src + (newAvatar.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now()));
                  } else {
                    var container = document.querySelector('.user-trigger .user-avatar');
                    if(container){ container.innerHTML = '<img src="'+ newAvatar.src + (newAvatar.src.indexOf('?')===-1 ? ('?v=' + Date.now()) : ('&v=' + Date.now())) +'" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">'; }
                  }
                }
              })
              .catch(function(){ alert('Failed to save changes'); })
              .finally(function(){ if(submitBtn){ submitBtn.disabled = false; } });
            });
          }
        })();
    </script>
    @yield('scripts')
</body>
</html>
