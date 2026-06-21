<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Staff Dashboard<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root {
    --primary-color: #4a6bdf;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --success-color: rgb(113, 36, 36);
    --warning-color: #f39c12;
    --danger-color: #e74c3c;
    --light-color: #f8f9fa;
    --dark-color: #343a40;
    --sidebar-width: 260px;
    --header-height: 70px;
  }
  body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

  /* Welcome Section */
  .welcome-card { background: rgb(113, 36, 36); color: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
  .welcome-content h1 { font-size: 32px; margin-bottom: 10px; }
  .welcome-content p { opacity: 0.9; font-size: 16px; }
  .welcome-time { text-align: right; }
  .current-time { font-size: 28px; font-weight: 600; margin-bottom: 5px; }
  .current-date { opacity: 0.9; }

  /* Quick Actions */
  .quick-actions { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 30px; }
  .action-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; text-decoration: none; color: #111827; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform .2s, box-shadow .2s; }
  .action-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(0,0,0,0.08); }
  .action-icon { width: 48px; height: 48px; border-radius: 12px; display:flex; align-items:center; justify-content:center; color:#fff; margin-bottom: 10px; }
  .action-icon.view-orders { background: #4a6bdf; }
  .action-icon.manage-stock { background: #f59e0b; }
  .action-icon.add-product { background: #10b981; }
  .action-icon.reports { background: #8b5cf6; }
  .action-icon.payment { background: #06b6d4; }
  .action-title { font-weight: 600; margin-bottom: 4px; }
  .action-desc { color: #6b7280; font-size: 14px; }

  /* Dashboard Stats */
  .dashboard-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
  .stat-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
  .stat-header { display:flex; align-items:center; justify-content:space-between; }
  .stat-value { font-size: 28px; font-weight: 700; }
  .stat-label { color: #6b7280; }
  .stat-icon { width: 48px; height: 48px; border-radius: 12px; display:flex; align-items:center; justify-content:center; color:#fff; }
  .stat-icon.blue { background: #3b82f6; }
  .stat-icon.orange { background: #f59e0b; }
  .stat-icon.green { background: #10b981; }
  .stat-icon.purple { background: #8b5cf6; }

  /* Tasks */
  .task-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.05); }
  .task-header { padding: 16px; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; }
  .task-title { font-size: 18px; font-weight: 600; }
  .task-list { list-style:none; margin:0; padding:0; }
  .task-item { display:flex; align-items:flex-start; gap:12px; padding:14px 16px; border-top:1px solid #f3f4f6; }
  .task-checkbox { width:20px; height:20px; border-radius:4px; border:2px solid #9ca3af; cursor:pointer; position:relative; top:2px; }
  .task-checkbox.checked { background:#10b981; border-color:#10b981; }
  .task-content { flex:1; }
  .task-text { font-weight:500; }
  .task-meta { color:#6b7280; font-size: 14px; display:flex; gap:12px; }
  .task-priority { padding:2px 8px; border-radius:9999px; font-size:12px; }
  .priority-high { background:#fee2e2; color:#991b1b; }
  .priority-medium { background:#fff7ed; color:#9a3412; }
  .priority-low { background:#ecfeff; color:#155e75; }

  /* Schedule */
  .schedule-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.05); }
  .schedule-item { display:flex; gap:12px; padding:14px 16px; border-top:1px solid #f3f4f6; }
  .schedule-time { width:90px; font-weight:600; color:#374151; }
  .schedule-details { flex:1; }
  .schedule-title { font-weight:600; }
  .schedule-location { color:#6b7280; font-size: 14px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="welcome-card">
    <div class="welcome-content">
      <h1>Welcome back, <?= session()->get('user_name') ?? 'Staff Member' ?>! 👋</h1>
      <p>Here's what's happening with your tasks today.</p>
    </div>
    <div class="welcome-time">
      <div class="current-time" id="currentTime">10:30 AM</div>
      <div class="current-date" id="currentDate">Monday, October 14, 2024</div>
    </div>
  </div>

  <div class="quick-actions">
    <a href="/staff/orders" class="action-card">
      <div class="action-icon view-orders"><i class="fas fa-shopping-cart"></i></div>
      <div class="action-title">View Orders</div>
      <div class="action-desc">Manage customer orders</div>
    </a>
    <a href="/staff/payments" class="action-card">
      <div class="action-icon payment"><i class="fas fa-credit-card"></i></div>
      <div class="action-title">Payment</div>
      <div class="action-desc">View payment details</div>
    </a>
    <a href="/staff/inventory" class="action-card">
      <div class="action-icon manage-stock"><i class="fas fa-boxes"></i></div>
      <div class="action-title">Manage Stock</div>
      <div class="action-desc">View inventory levels</div>
    </a>
    <a href="/staff/products" class="action-card">
      <div class="action-icon add-product"><i class="fas fa-plus-circle"></i></div>
      <div class="action-title">manage Product</div>
      <div class="action-desc">View Product List</div>
    </a>
    <a href="/staff/reports" class="action-card">
      <div class="action-icon reports"><i class="fas fa-chart-bar"></i></div>
      <div class="action-title">View Reports</div>
      <div class="action-desc">Sales & Transaction</div>
    </a>
  </div>

  
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div class="task-card">
      <div class="task-header">
        <h3 class="task-title">Today's Tasks</h3>
        <a href="/staff/tasks" style="color: var(--primary-color); text-decoration: none;">View All</a>
      </div>
      <ul class="task-list">
        <li class="task-item">
          <div class="task-checkbox" onclick="toggleTask(this)"></div>
          <div class="task-content">
            <div class="task-text">Process order #T001 - Kesey D</div>
            <div class="task-meta">
              <span><i class="fas fa-clock"></i> Due in 2 hours</span>
              <span class="task-priority priority-high">High Priority</span>
            </div>
          </div>
        </li>
        </li>
        <li class="task-item">
          <div class="task-checkbox checked" onclick="toggleTask(this)"></div>
          <div class="task-content">
            <div class="task-text" style="text-decoration: line-through; opacity: 0.6;">Check inventory levels</div>
            <div class="task-meta">
              <span><i class="fas fa-check"></i> Completed</span>
            </div>
          </div>
        </li>
          </div>
        </li>
      </ul>
    </div>

   
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  function updateTime() {
    const now = new Date();
    const timeOptions = { hour: '2-digit', minute: '2-digit' };
    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', timeOptions);
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', dateOptions);
  }
  updateTime();
  setInterval(updateTime, 60000);

  function toggleTask(checkbox) {
    checkbox.classList.toggle('checked');
    const taskText = checkbox.parentElement.querySelector('.task-text');
    if (checkbox.classList.contains('checked')) {
      taskText.style.textDecoration = 'line-through';
      taskText.style.opacity = '0.6';
    } else {
      taskText.style.textDecoration = 'none';
      taskText.style.opacity = '1';
    }
  }
<?= $this->endSection() ?>