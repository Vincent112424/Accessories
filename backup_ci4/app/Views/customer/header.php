<?php $session = session(); ?>
<div class="navbar">
    <div class="logo">
        <span>CompuTech</span>
        <img src="<?= base_url('logo.png') ?>" alt="CompuTech Logo">
    </div>
    <div class="nav-links" style="margin-right: 280px;">
        <a href="<?= base_url('kesey') ?>">HOME</a>
        <a href="<?= base_url('shop') ?>">SHOP</a>
        <a href="<?= base_url('cart') ?>">CART</a>
        <a href="<?= base_url('transaction') ?>">TRANSACTION</a>
        <a href="<?= base_url('history') ?>">PURCHASE HISTORY</a>
    </div>
    <div class="header-user-menu">
        <button id="customerNotifBtn" class="header-notif-trigger" title="Notifications" type="button">
            <i class="fas fa-bell"></i>
            <span id="customerNotifBadge" class="notif-badge" style="display:none">0</span>
        </button>
        <div id="customerNotifDropdown" class="header-notif-dropdown" aria-hidden="true">
            <div id="customerNotifList" class="cn-modal-body"></div>
        </div>
        <button id="customerUserMenuBtn" class="header-user-trigger" type="button" aria-expanded="false">
            <span class="avatar">
                <?php $avatarUrl = $session->get('profile_picture_url'); if ($avatarUrl): ?>
                    <img src="<?= esc($avatarUrl) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </span>
            <span><?= esc($session->get('email') ?? ($session->get('user_name') ?? 'Customer')) ?></span>
            <i class="fas fa-chevron-down"></i>
        </button>
        <div id="customerUserDropdown" class="header-user-dropdown" aria-hidden="true">
            <a href="<?= base_url('customer/profile') ?>" class="customer-profile-link"><i class="fas fa-id-card"></i> My Profile</a>
            <form id="logoutFormCustomer" action="<?= base_url('logout') ?>" method="post" style="display:none;"></form>
            <a href="#" id="logoutLinkCustomer" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<style>
    .header-user-menu { position: absolute; right: 20px; top: 13px; z-index: 100; display:flex; align-items:center; gap:8px; }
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
    .cp-modal-body .btn-primary{background:rgb(113,36,36);color:#fff;border-color:rgb(113,36,36)}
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

<script>
(function(){
  const btn = document.getElementById('customerUserMenuBtn');
  const dropdown = document.getElementById('customerUserDropdown');
  const logoutLink = document.getElementById('logoutLinkCustomer');
  const logoutForm = document.getElementById('logoutFormCustomer');
  const notifBtn = document.getElementById('customerNotifBtn');
  const notifDropdown = document.getElementById('customerNotifDropdown');
  const notifBody = document.getElementById('customerNotifList');
  const notifBadge = document.getElementById('customerNotifBadge');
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
      return '<div class="notif-item">'
        + '<div class="notif-icon">'+ icon +'</div>'
        + '<div class="notif-content">'
          + '<div class="notif-title">'+ (n.title || '') +'</div>'
          + '<div class="notif-meta">Order #'+ (n.order_id || '') +' • '+ (n.time || '') +'</div>'
          + '<div>'+ (n.message || '') +'</div>'
        + '</div>'
      + '</div>';
    }).join('');
  }

  function fetchNotifications(){
    fetch('<?= base_url('customer/notifications') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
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
    fetch('<?= base_url('customer/notifications') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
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

  if(notifBtn){
    notifBtn.addEventListener('click', function(e){
      e.stopPropagation();
      fetchNotifications();
      toggleNotif();
    });
    window.addEventListener('click', function(e){
      if (notifDropdown && !notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
        notifDropdown.style.display = 'none';
      }
    });
  }

  updateNotifBadge();
  setInterval(updateNotifBadge, 30000);

  document.addEventListener('click', function(e){
    var link = e.target.closest('.customer-profile-link');
    if(!link){ return; }
    e.preventDefault();
    fetch('<?= base_url('customer/profile') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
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
      fetch(form.getAttribute('action') || '<?= base_url('customer/profile') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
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

