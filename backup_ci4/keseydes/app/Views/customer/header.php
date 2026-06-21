<?php $session = session(); ?>
<div class="navbar">
    <div class="logo">
        <span>CompuTech</span>
        <img src="<?= base_url('') ?>" alt="CompuTech Logo">
    </div>
    <div class="nav-links" style="margin-right: 250px;">
        <a href="<?= base_url('kesey') ?>">HOME</a>
        <a href="<?= base_url('shop') ?>">SHOP</a>
        <a href="<?= base_url('cart') ?>">CART</a>
        <a href="<?= base_url('transaction') ?>">TRANSACTION</a>
        <a href="<?= base_url('history') ?>">PURCHASE HISTORY</a>
    </div>
    <div class="header-user-menu">
        <button id="customerUserMenuBtn" class="header-user-trigger" type="button" aria-expanded="false">
            <span class="avatar"><i class="fas fa-user"></i></span>
            <span><?= esc($session->get('email') ?? ($session->get('user_name') ?? 'Customer')) ?></span>
            <i class="fas fa-chevron-down"></i>
        </button>
        <div id="customerUserDropdown" class="header-user-dropdown" aria-hidden="true">
            <a href="<?= base_url('auth/change-password') ?>"><i class="fas fa-key"></i> Change Password</a>
            <form id="logoutFormCustomer" action="<?= base_url('logout') ?>" method="post" style="display:none;"></form>
            <a href="#" id="logoutLinkCustomer" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<style>
    /* User dropdown styles - matching admin/staff styling */
    .header-user-menu { position: absolute; right: 20px; top: 13px; z-index: 100; }
    .header-user-trigger { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); border: none; border-radius: 8px; padding: 8px 10px; color: #fff; cursor: pointer; }
    .header-user-trigger .avatar { width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,0.2); display: inline-flex; align-items: center; justify-content: center; }
    .header-user-trigger .label { font-size: 0.9rem; font-weight: 600; }
    .header-user-trigger .chevron { font-size: 0.9rem; color: #f3f4f6; }
    .header-user-dropdown { position: absolute; right: 0; top: calc(100% + 8px); background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; min-width: 200px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); display: none; overflow: hidden; z-index: 1001; }
    .header-user-dropdown a { display: flex; align-items: center; gap: 8px; padding: 10px 12px; color: #374151; text-decoration: none; }
    .header-user-dropdown a:hover { background: #f9fafb; }
    .header-user-dropdown a.logout { color: #d9534f; font-weight: 600; }
</style>

<script>
(function(){
  const btn = document.getElementById('customerUserMenuBtn');
  const dropdown = document.getElementById('customerUserDropdown');
  const logoutLink = document.getElementById('logoutLinkCustomer');
  const logoutForm = document.getElementById('logoutFormCustomer');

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
})();
</script>

