@php 
    $user = Auth::user();
    $avatarUrl = session('profile_picture_url') ?? ($user->profile_picture_url ?? null);
    $userName = session('email') ?? ($user->fullname ?? 'Customer');
@endphp
<div class="navbar">
    <div class="logo">
        <span>CompuTech</span>
        <img src="{{ asset('logo.png') }}" alt="CompuTech Logo">
    </div>
    <div class="nav-links">
      <a href="{{ route('kesey') }}">HOME</a>
      <a href="{{ route('shop') }}">SHOP</a>
      <div class="nav-item nav-dropdown">
        <button class="nav-link" type="button" aria-haspopup="true" aria-expanded="false">
          PC
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="nav-dropdown-menu pc-mega-menu" aria-label="PC categories">
          <div class="pc-mega-group">
            <h3>COMPUTER PARTS</h3>
            <div class="pc-mega-divider"></div>
            <a href="{{ route('shop', ['category' => 'System Unit / Processor']) }}">System Unit / Processor</a>
            <a href="{{ route('shop', ['category' => 'Motherboard']) }}">Motherboard</a>
            <a href="{{ route('shop', ['category' => 'Memory / RAM']) }}">Memory / RAM</a>
            <a href="{{ route('shop', ['category' => 'Graphics Card / GPU']) }}">Graphics Card / GPU</a>
            <a href="{{ route('shop', ['category' => 'PC Case / Chassis']) }}">PC Case / Chassis</a>
            <a href="{{ route('shop', ['category' => 'Cooling System']) }}">Cooling System</a>
            <a href="{{ route('shop', ['category' => 'Power Supply Unit (PSU)']) }}">Power Supply Unit (PSU)</a>
            <a href="{{ route('shop', ['category' => 'Storage / Hard Disk']) }}">Storage / Hard Disk</a>
          </div>
          <div class="pc-mega-group">
            <h3>COMPUTER UNITS</h3>
            <div class="pc-mega-divider"></div>
            <a href="{{ route('shop', ['category' => 'PC Build']) }}">PC Build</a>
            <a href="{{ route('shop', ['category' => 'Mini PC / NUC']) }}">Mini PC / NUC</a>
          </div>
          <div class="pc-mega-group">
            <h3>BUNDLE PARTS</h3>
            <div class="pc-mega-divider"></div>
            <a href="{{ route('shop', ['category' => 'Desktop PCs Bundle']) }}">Desktop PCs Bundle</a>
          </div>
          <div class="pc-mega-group">
            <h3>DATA STORAGE</h3>
            <div class="pc-mega-divider"></div>
            <a href="{{ route('shop', ['category' => 'External Storage']) }}">External Storage</a>
            <a href="{{ route('shop', ['category' => 'Memory Cards']) }}">Memory Cards</a>
          </div>
          <div class="pc-mega-group">
            <h3>ACCESSORIES</h3>
            <div class="pc-mega-divider"></div>
            <a href="{{ route('shop', ['category' => 'Mouse']) }}">Mouse</a>
            <a href="{{ route('shop', ['category' => 'Headset']) }}">Headset</a>
            <a href="{{ route('shop', ['category' => 'Keyboard']) }}">Keyboard</a>
            <a href="{{ route('shop', ['category' => 'Gaming Chair']) }}">Gaming Chair</a>
          </div>
        </div>
      </div>
      <a href="{{ route('history') }}">PURCHASE HISTORY</a>
    </div>
    <div class="header-user-menu">
        <a href="{{ route('cart') }}" class="header-cart-link" title="Cart" aria-label="Cart">
          <i class="fas fa-shopping-cart"></i>
        </a>
        <button id="customerNotifBtn" class="header-notif-trigger" title="Notifications" type="button">
            <i class="fas fa-bell"></i>
            <span id="customerNotifBadge" class="notif-badge" style="display:none">0</span>
        </button>
        <div id="customerNotifDropdown" class="header-notif-dropdown" aria-hidden="true">
            <div id="customerNotifList" class="cn-modal-body"></div>
        </div>
        <button id="customerUserMenuBtn" class="header-user-trigger" type="button" aria-expanded="false">
            <span class="avatar">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </span>
            <span>{{ $userName }}</span>
            <i class="fas fa-chevron-down"></i>
        </button>
        <div id="customerUserDropdown" class="header-user-dropdown" aria-hidden="true">
            <a href="{{ route('customer.profile') }}" class="customer-profile-link"><i class="fas fa-id-card"></i> My Profile</a>
            <form id="logoutFormCustomer" action="{{ route('logout') }}" method="post" style="display:none;">
                @csrf
            </form>
            <a href="#" id="logoutLinkCustomer" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<style>
    .header-user-menu { position: static; z-index: 100; display:flex; align-items:center; gap:8px; margin-left:12px; }
    .header-user-trigger { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); border: none; border-radius: 10px; padding: 8px 12px; color: #fff; cursor: pointer; backdrop-filter: saturate(1.2) blur(0.5px); }
    .header-user-trigger .avatar { width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,0.2); display: inline-flex; align-items: center; justify-content: center; }
    .header-user-trigger .chevron { font-size: 0.9rem; color: #f3f4f6; }
    .header-user-dropdown { position: absolute; right: 0; top: calc(100% + 8px); background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; min-width: 220px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); display: none; overflow: hidden; z-index: 1001; }
    .header-notif-dropdown { position: absolute; right: 0; top: calc(100% + 8px); background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; min-width: 280px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); display: none; overflow: hidden; z-index: 1001; }
    .header-user-dropdown a { display: flex; align-items: center; gap: 8px; padding: 10px 12px; color: #374151; text-decoration: none; }
    .header-user-dropdown a:hover { background: #f9fafb; }
    .header-user-dropdown a.logout { color: #d9534f; font-weight: 600; }

    .header-notif-trigger { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border:none; border-radius:10px; background: rgba(255,255,255,0.2); color:#fff; cursor:pointer; }
    .header-notif-trigger i { font-size: 16px; }
    .notif-badge { position:absolute; transform: translate(10px,-10px); background:#e74c3c; color:#fff; border-radius:12px; font-size:11px; padding:2px 6px; }

    .cn-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2100;display:none}
    .cn-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(17,24,39,0.35)}
    .cn-modal-dialog{position:relative;background:#fff;border-radius:12px;box-shadow:0 16px 36px rgba(0,0,0,0.18);width:92%;max-width:520px;margin:50px auto;overflow:hidden}
    .cn-modal-header{display:flex;justify-content:space-between;align-items:center;padding:12px 14px;border-bottom:1px solid #e5e7eb}
    .cn-modal-title{font-weight:700;color:#111827;font-size:15px}
    .cn-close-btn{background:transparent;border:none;color:#374151;cursor:pointer;font-size:18px;line-height:1}
    .cn-modal-body{padding:12px;max-height:70vh;overflow:auto}
    .notif-item{display:flex;align-items:flex-start;gap:10px;padding:10px;border-bottom:1px solid #f0f2f5}
    .notif-item:last-child{border-bottom:none}
    .notif-icon{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#f3f4f6;color:#111827}
    .notif-content{flex:1}
    .notif-title{font-weight:600;color:#111827}
    .notif-meta{font-size:12px;color:#6b7280}
    .notif-view-btn{margin-top:6px;padding:6px 10px;border-radius:8px;border:1px solid #1d4ed8;background:#2563eb;color:#fff;font-size:12px;cursor:pointer;}
    .notif-view-btn:hover{background:#1d4ed8}

    .nv-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2100;display:none}
    .nv-modal-backdrop{position:absolute;inset:0;background:rgba(17,24,39,0.45)}
    .nv-modal-dialog{position:relative;background:#0f172a;color:#e5e7eb;border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,0.35);width:92%;max-width:520px;margin:60px auto;overflow:hidden;border:1px solid rgba(148,163,184,0.25)}
    .nv-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid rgba(148,163,184,0.25)}
    .nv-modal-title{font-weight:700;font-size:16px}
    .nv-close-btn{background:transparent;border:none;color:#e5e7eb;font-size:18px;cursor:pointer}
    .nv-modal-body{padding:16px;display:grid;gap:8px;font-size:14px}
    .nv-pill{padding:8px 10px;border-radius:10px;background:#e6f7ff;border:1px solid #b3d8ff;color:#000}
    .nv-actions{display:flex;gap:10px;align-items:center;justify-content:flex-end;margin-top:6px}
    .nv-pickup-btn{padding:8px 14px;border-radius:8px;border:1px solid #16a34a;background:#22c55e;color:#fff;font-weight:600;cursor:pointer}
    .nv-pickup-btn:hover{background:#16a34a}

    .cp-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000;display:none}
    .cp-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(17,24,39,0.55)}
    .cp-modal-dialog{position:relative;background:#fff;border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,0.25);width:94%;max-width:800px;margin:40px auto;overflow:hidden;transform:translateY(10px);opacity:0;transition:opacity .2s ease, transform .2s ease}
    .cp-modal[style*="display: block"] .cp-modal-dialog{transform:translateY(0);opacity:1}
    .cp-modal-header{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #e5e7eb}
    .cp-modal-title{font-weight:700;color:#111827;font-size:16px}
    .cp-close-btn{background:transparent;border:none;color:#374151;cursor:pointer;font-size:18px;line-height:1}
    .cp-close-btn:hover{color:#111827}
    .cp-modal-body{padding:18px;background:#ffffff;max-height:70vh;overflow:auto}

    .cp-modal-body .profile-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:18px;margin:0}
    .cp-modal-body .profile-header{display:flex;align-items:center;gap:14px;margin-bottom:14px}
    .cp-modal-body .avatar{width:64px;height:64px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
    .cp-modal-body .avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
    .cp-modal-body .page-actions{display:flex;gap:8px}
    .cp-modal-body .form-group{margin-bottom:12px}
    .cp-modal-body .form-label{display:block;margin-bottom:6px;font-weight:600;color:#374151}
    .cp-modal-body .form-control{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
    .cp-modal-body .btn{padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb;background:#fff;cursor:pointer}
    .cp-modal-body .btn-primary{background:#a855f7;color:#fff;border-color:#a855f7}
    .cp-modal-body .alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}
    .cp-modal-body .alert-success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
    .cp-modal-body .alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}

    @media (max-width: 640px){
      .cp-modal-dialog{margin:24px auto;width:95%}
      .cp-modal-body{padding:14px}
      .header-user-dropdown{min-width: 180px}
    }
</style>

<div id="customerProfileModal" class="cp-modal">
  <div class="cp-modal-backdrop"></div>
  <div class="cp-modal-dialog">
    <div class="cp-modal-header">
      <div class="cp-modal-title">My Profile</div>
      <button id="customerProfileClose" class="cp-close-btn"><i class="fas fa-times"></i></button>
    </div>

    <div class="cp-modal-body"></div>
  </div>
  </div>

<div id="customerNotifViewModal" class="nv-modal">
  <div class="nv-modal-backdrop"></div>
  <div class="nv-modal-dialog">
    <div class="nv-modal-header">
      <div class="nv-modal-title">Order Details</div>
      <button id="customerNotifViewClose" class="nv-close-btn" aria-label="Close">&times;</button>
    </div>
    <div class="nv-modal-body">
      <div><strong>Order #</strong> <span id="nvOrderId"></span></div>
      <div><strong>Status</strong> <span id="nvStatus"></span></div>
      <div><strong>Item</strong> <span id="nvItem"></span></div>
      <div><strong>Quantity</strong> <span id="nvQty"></span></div>
      <div><strong>Total</strong> ₱<span id="nvTotal"></span></div>
      <div><strong>Payment</strong> <span id="nvPayment"></span></div>
      <div><strong>Courier</strong> <span id="nvCourier"></span></div>
      <div><strong>Courier number</strong> <span id="nvCourierNumber"></span></div>
      <div><strong>Address</strong> <span id="nvAddress"></span></div>
      <div class="nv-pill">
        <strong>Estimated delivery</strong><br>
        Standard: 2-5 business days after the courier (JNT/LBC) is assigned. We’ll notify you when it’s on the way.
      </div>
      <div class="nv-actions">
        <form id="nvPickupForm" method="post" action="" style="display:none;margin:0;">
          @csrf
          <input type="hidden" name="status" value="completed">
          <button type="submit" class="nv-pickup-btn">Pick Up</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  const btn = document.getElementById('customerUserMenuBtn');
  const dropdown = document.getElementById('customerUserDropdown');
  const pcDropdown = document.querySelector('.nav-dropdown');
  const pcTrigger = pcDropdown ? pcDropdown.querySelector('.nav-link') : null;
  const pcMenu = pcDropdown ? pcDropdown.querySelector('.nav-dropdown-menu') : null;
  const logoutLink = document.getElementById('logoutLinkCustomer');
  const logoutForm = document.getElementById('logoutFormCustomer');
  const notifBtn = document.getElementById('customerNotifBtn');
  const notifDropdown = document.getElementById('customerNotifDropdown');
  const notifBody = document.getElementById('customerNotifList');
  const notifBadge = document.getElementById('customerNotifBadge');
  const nvModal = document.getElementById('customerNotifViewModal');
  const nvClose = document.getElementById('customerNotifViewClose');
  const nvPickupForm = document.getElementById('nvPickupForm');
  const orderUpdateBaseUrl = '{{ url('/order/update-status') }}';
  var cpModal = document.getElementById('customerProfileModal');
  var cpBody = cpModal ? cpModal.querySelector('.cp-modal-body') : null;
  var cpTitle = cpModal ? cpModal.querySelector('.cp-modal-title') : null;
  function openCP(){ if(cpModal){ cpModal.style.display='block'; } }
  function closeCP(){ if(cpModal){ cpModal.style.display='none'; if(cpBody){ cpBody.innerHTML=''; } } }
  var cpCloseBtn = document.getElementById('customerProfileClose');
  if(cpCloseBtn){ cpCloseBtn.addEventListener('click', closeCP); }
  // Backdrop click no longer closes the modal; only the X button closes it

  if (btn && dropdown) {
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      const isOpen = dropdown.style.display === 'block';
      dropdown.style.display = isOpen ? 'none' : 'block';
      btn.setAttribute('aria-expanded', String(!isOpen));
    });

    window.addEventListener('click', function(e){
      if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
        dropdown.style.display = 'none';
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  if (pcDropdown && pcTrigger && pcMenu) {
    pcTrigger.addEventListener('click', function(e){
      e.stopPropagation();
      const isOpen = pcDropdown.classList.contains('is-open');
      pcDropdown.classList.toggle('is-open', !isOpen);
      pcTrigger.setAttribute('aria-expanded', String(!isOpen));
      pcMenu.style.display = isOpen ? 'none' : 'grid';
    });

    window.addEventListener('click', function(e){
      if (!pcDropdown.contains(e.target) && !pcTrigger.contains(e.target)) {
        pcDropdown.classList.remove('is-open');
        pcTrigger.setAttribute('aria-expanded', 'false');
        pcMenu.style.display = 'none';
      }
    });
  }

  if (logoutLink && logoutForm) {
    logoutLink.addEventListener('click', function(e){
      e.preventDefault();
      logoutForm.submit();
    });
  }

  function toggleNotif(){
    if(!notifDropdown) return;
    const isOpen = notifDropdown.style.display === 'block';
    notifDropdown.style.display = isOpen ? 'none' : 'block';
  }

  function renderNotifications(items){
    if(!Array.isArray(items) || !items.length){
      return '<div class="empty-state" style="padding:16px;text-align:center;color:#6b7280">No notifications</div>';
    }
    return items.map(function(n){
      var icon = '<i class="fas fa-info"></i>';
      if(n.type==='payment-approved') icon = '<i class="fas fa-check"></i>';
      else if(n.type==='payment-declined') icon = '<i class="fas fa-times"></i>';
      else if(n.type==='status-toShipped') icon = '<i class="fas fa-truck"></i>';
      else if(n.type==='status-toReceived') icon = '<i class="fas fa-box"></i>';
      else if(n.type==='status-delivered') icon = '<i class="fas fa-check-circle"></i>';
      var btn = '<button class="notif-view-btn"'
        + ' data-order-id="'+ (n.order_id || '') +'"'
        + ' data-status="'+ (n.status || '') +'"'
        + ' data-item="'+ (n.item || '') +'"'
        + ' data-qty="'+ (n.quantity || '') +'"'
        + ' data-total="'+ (n.total || '') +'"'
        + ' data-payment="'+ (n.payment || '') +'"'
        + ' data-courier="'+ (n.courier || '') +'"'
        + ' data-courier-number="'+ (n.courier_number || '') +'"'
        + ' data-address="'+ (n.address || '') +'"'
        + '>View</button>';
      return '<div class="notif-item">'
        + '<div class="notif-icon">'+ icon +'</div>'
        + '<div class="notif-content">'
          + '<div class="notif-title">'+ (n.title || '') +'</div>'
          + '<div class="notif-meta">Order #'+ (n.order_id || '') +' • '+ (n.time || '') +'</div>'
          + '<div>'+ (n.message || '') +'</div>'
          + btn
        + '</div>'
      + '</div>';
    }).join('');
  }

  function fetchNotifications(){
    fetch('{{ route('customer.notifications') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function(r){ return r.json(); })
      .then(function(data){
        var items = Array.isArray(data && data.items) ? data.items : [];
        if(notifBadge){
          if(items.length){ notifBadge.style.display='inline-block'; notifBadge.textContent = String(items.length); }
          else { notifBadge.style.display='none'; }
        }
        if(notifBody){ notifBody.innerHTML = renderNotifications(items); }
      })
      .catch(function(){ if(notifBody){ notifBody.innerHTML = '<div style="padding:16px">Failed to load notifications</div>'; } });
  }

  function updateNotifBadge(){
    fetch('{{ route('customer.notifications') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function(r){ return r.json(); })
      .then(function(data){
        var items = Array.isArray(data && data.items) ? data.items : [];
        if(notifBadge){
          if(items.length){ notifBadge.style.display='inline-block'; notifBadge.textContent = String(items.length); }
          else { notifBadge.style.display='none'; }
        }
      })
      .catch(function(){ });
  }

  function normalizeStatusKey(value){
    return String(value || '').trim().toLowerCase().replace(/\s+/g, '_');
  }

  function toTitleCaseWords(value){
    return String(value || '')
      .replace(/_/g, ' ')
      .replace(/\b\w/g, function(c){ return c.toUpperCase(); });
  }

  function prettyStatusLabel(status){
    var key = normalizeStatusKey(status);
    if (key === 'delivered') return 'Already Delivered';
    if (key === 'await_pickup' || key === 'waiting_for_customer_pickup_confirmation' || key === 'waiting_customer_pickup_confirmation') {
      return 'Waiting for Customer Pickup Confirmation';
    }
    return toTitleCaseWords(key || status);
  }

  if(notifBtn){
    notifBtn.addEventListener('click', function(e){
      e.stopPropagation();
      fetchNotifications();
      toggleNotif();
    });
    window.addEventListener('click', function(e){
      if (notifDropdown && !notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
        notifDropdown.style.display = 'none';
        notifBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  updateNotifBadge();
  setInterval(updateNotifBadge, 30000);

  function openNotifView(btn){
    if(!nvModal) return;
    var orderId = String(btn.getAttribute('data-order-id') || '').trim();
    var status = String(btn.getAttribute('data-status') || '').trim();
    var statusKey = normalizeStatusKey(status);
    var canConfirmPickup = (statusKey === 'await_pickup' || statusKey === 'waiting_for_customer_pickup_confirmation' || statusKey === 'waiting_customer_pickup_confirmation' || statusKey === 'delivered');

    document.getElementById('nvOrderId').textContent = '#' + orderId;
    document.getElementById('nvStatus').textContent = prettyStatusLabel(status);
    document.getElementById('nvItem').textContent = btn.getAttribute('data-item') || '';
    document.getElementById('nvQty').textContent = btn.getAttribute('data-qty') || '';
    document.getElementById('nvTotal').textContent = btn.getAttribute('data-total') || '';
    document.getElementById('nvPayment').textContent = btn.getAttribute('data-payment') || '';
    document.getElementById('nvCourier').textContent = btn.getAttribute('data-courier') || 'Not assigned';
    document.getElementById('nvCourierNumber').textContent = btn.getAttribute('data-courier-number') || 'Contact will be shared after dispatch';
    document.getElementById('nvAddress').textContent = btn.getAttribute('data-address') || '';

    if (nvPickupForm && orderId !== '' && canConfirmPickup) {
      nvPickupForm.action = orderUpdateBaseUrl + '/' + encodeURIComponent(orderId);
      nvPickupForm.style.display = 'inline-block';
    } else if (nvPickupForm) {
      nvPickupForm.action = '';
      nvPickupForm.style.display = 'none';
    }

    nvModal.style.display = 'block';
  }

  function closeNotifView(){ if(nvModal){ nvModal.style.display = 'none'; } }
  if(nvClose){ nvClose.addEventListener('click', closeNotifView); }
  if(nvModal){ nvModal.addEventListener('click', function(e){ if(e.target === nvModal || e.target.classList.contains('nv-modal-backdrop')) closeNotifView(); }); }
  if(notifBody){
    notifBody.addEventListener('click', function(e){
      var btn = e.target.closest('.notif-view-btn');
      if(btn){ e.preventDefault(); openNotifView(btn); }
    });
  }

  document.addEventListener('click', function(e){
    var link = e.target.closest('.customer-profile-link');
    if(!link){ return; }
    e.preventDefault();
    fetch('{{ route('customer.profile') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function(r){ return r.text(); })
      .then(function(html){
        if(!cpBody || !cpTitle){ return; }
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        var card = tmp.querySelector('.profile-card');
        var titleEl = tmp.querySelector('h1, h2, .page-title');
        cpTitle.textContent = titleEl ? titleEl.textContent : 'My Profile';
        cpBody.innerHTML = card ? card.outerHTML : html;
        wireCustomerProfileForm();
        openCP();
      })
      .catch(function(){ alert('Failed to load profile form'); });
  });

  function wireCustomerProfileForm(){
    var form = cpBody ? cpBody.querySelector('form') : null;
    if(!form){ return; }
    var submitBtn = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', function(ev){
      ev.preventDefault();
      var fd = new FormData(form);
      if(submitBtn){ submitBtn.disabled = true; }
      fetch(form.getAttribute('action') || '{{ route('customer.profile') }}', {
        method: 'POST',
        body: fd,
        headers: { 
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(function(r){ return r.text(); })
      .then(function(html){
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        var card = tmp.querySelector('.profile-card');
        var titleEl = tmp.querySelector('h1, h2, .page-title');
        cpTitle.textContent = titleEl ? titleEl.textContent : 'My Profile';
        cpBody.innerHTML = card ? card.outerHTML : html;
        wireCustomerProfileForm();
        var newAvatar = tmp.querySelector('.profile-header .avatar img');
        var headerAvatarImg = document.querySelector('.header-user-trigger .avatar img');
        if(newAvatar){
          if(headerAvatarImg){
            headerAvatarImg.src = newAvatar.src;
          } else {
            var container = document.querySelector('.header-user-trigger .avatar');
            if(container){
              container.innerHTML = '<img src="'+ newAvatar.src +'" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">';
            }
          }
        }
      })
      .catch(function(){ alert('Failed to save changes'); })
      .finally(function(){ if(submitBtn){ submitBtn.disabled = false; } });
    });
  }
})();
</script>
