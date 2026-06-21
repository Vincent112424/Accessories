@extends('admin.layout')

@section('title', 'Manage Staff')

@section('styles')
<style>
:root {
  --primary-color: #a855f7;
  --accent-color: #0ea5e9;
  --card-bg: #0f172a;
  --surface-1: #0b1120;
  --surface-2: #111827;
  --surface-border: #1f2937;
  --text-primary: #f8fafc;
  --text-muted: #94a3b8;
  --shadow: 0 10px 24px rgba(2,6,23,0.45);
}

.content { padding: 24px; }
.page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
.page-title { font-size: 20px; font-weight: 600; color: var(--text-primary); }
.page-actions { display: flex; gap: 8px; }
.table-card { background: var(--card-bg); border: 1px solid var(--surface-border); border-radius: 12px; box-shadow: var(--shadow); }
.table-container { overflow: auto; background: var(--card-bg); border-radius: 12px; box-shadow: none; }
.table { width: 100%; border-collapse: collapse; background: var(--surface-1); color: var(--text-primary); }
.table th, .table td { padding: 12px 16px; border: 1px solid rgba(148, 163, 184, 0.35); }
.table thead th { background: var(--surface-2); text-align: left; color: #ffffff; }
.actions { display: flex; gap: 8px; }
.btn-primary { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
.btn-danger { background: #ef4444; color: #fff; border-color: #ef4444; }
.btn-warning { background: #f59e0b; color: #0b1120; border-color: #f59e0b; }
.input { padding: 8px 12px; border: 1px solid var(--surface-border); border-radius: 6px; background: var(--surface-1); color: var(--text-primary); }
.table tbody tr:hover { background: rgba(148, 163, 184, 0.08); }
/* Status badges */
.badge { display: inline-block; padding: 6px 10px; border-radius: 12px; font-weight: 600; font-size: .85rem; border: 1px solid transparent; }
.badge-active { background: rgba(34, 197, 94, 0.15); color: #4ade80; border-color: rgba(34, 197, 94, 0.35); }
.badge-inactive { background: rgba(148, 163, 184, 0.15); color: #cbd5e1; border-color: rgba(148, 163, 184, 0.35); }
/* Modal styles */
.modal-backdrop { position: fixed; inset: 0; background: rgba(2, 6, 23, .78); display: none; align-items: center; justify-content: center; z-index: 1000; backdrop-filter: blur(1px); }
.modal { background: linear-gradient(160deg, #0f172a, #1e293b); border: 1px solid rgba(168, 85, 247, .35); border-radius: 12px; box-shadow: 0 18px 40px rgba(2, 6, 23, .6); width: 100%; max-width: 600px; color: #e5e7eb; }
.modal-header { padding: 16px 20px; border-bottom: 1px solid rgba(148, 163, 184, .25); display: flex; align-items: center; justify-content: space-between; }
.modal-title { font-size: 22px; font-weight: 700; color: #f8fafc; }
.modal-body { padding: 20px; }
.form-group { margin-bottom: 12px; }
.form-label { display: block; margin-bottom: 6px; font-weight: 600; color: #cbd5e1; }
.form-control { width: 100%; padding: 10px; border: 1px solid rgba(148, 163, 184, .35); border-radius: 8px; background: #0b1328; color: #f8fafc; }
.form-control::placeholder { color: #94a3b8; }
.form-control:focus { border-color: #a855f7; box-shadow: 0 0 0 2px rgba(168, 85, 247, .2); outline: none; }
.form-control:-webkit-autofill,
.form-control:-webkit-autofill:hover,
.form-control:-webkit-autofill:focus,
.form-control:-webkit-autofill:active {
  -webkit-text-fill-color: #f8fafc;
  -webkit-box-shadow: 0 0 0 1000px #0b1328 inset;
  transition: background-color 5000s ease-in-out 0s;
}
.modal-footer { padding: 16px 20px; border-top: 1px solid rgba(148, 163, 184, .25); display: flex; gap: 8px; justify-content: flex-end; }
.btn-secondary { background: #6b7280; color: #fff; border-color: #6b7280; }
.modal-header .btn { background: rgba(148, 163, 184, .2); color: #e5e7eb; border: 1px solid rgba(148, 163, 184, .35); }
.modal-header .btn:hover { background: rgba(148, 163, 184, .3); }
</style>
@endsection

@section('content')
<div class="page-header">
  <h1 class="page-title"><i class="fas fa-user-cog"></i> Manage Staff</h1>
  <div class="page-actions">
    <button class="btn btn-primary" onclick="openAddStaffModal()"><i class="fas fa-user-plus"></i> Add Staff</button>
  </div>
</div>

<div class="table-card">
  <div class="table-container">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @if (!empty($staff) && count($staff) > 0)
          @foreach ($staff as $user)
            <tr>
              <td>{{ $user->id }}</td>
              <td>{{ $user->fullname }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->role ?? 'staff' }}</td>
              <td>
                @php
                // Status strictly follows database `is_active`
                $active = (int)($user->is_active ?? 0) === 1;
                @endphp
                <span class="badge {{ $active ? 'badge-active' : 'badge-inactive' }}">
                  {{ $active ? 'Active' : 'Disabled' }}
                </span>
              </td>
              <td>
                <div class="actions">
                  @if ($active)
                    <form method="post" action="{{ route('admin.staff.disable', $user->id) }}" style="display: inline;">
                      @csrf
                      <button type="submit" class="btn btn-danger" style="width: 100px;">Disable</button>
                    </form>
                  @else
                    <form method="post" action="{{ route('admin.staff.activate', $user->id) }}" style="display: inline;">
                      @csrf
                      <button type="submit" class="btn btn-warning" style="width: 100px;">Enable</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        @else
          <tr><td colspan="6">No staff records found.</td></tr>
        @endif
      </tbody>
    </table>
  </div>
</div>

<!-- Add Staff Modal -->
<div class="modal-backdrop" id="addStaffBackdrop">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="addStaffTitle">
    <div class="modal-header">
      <div class="modal-title" id="addStaffTitle">Add Staff Account</div>
      <button class="btn" onclick="closeAddStaffModal()" aria-label="Close">✕</button>
    </div>
    <form action="{{ route('admin.staff.add') }}" method="post">
      @csrf
      <div class="modal-body">
        @if(session('error'))
          <div style="color:#dc3545;margin-bottom:8px;">
            {{ session('error') }}
          </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="form-group">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" id="fullname" name="fullname" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required minlength="6">
        </div>
        <div class="form-group">
          <label for="confirm_password" class="form-label">Verify Password</label>
          <input type="password" id="confirm_password" name="password_confirmation" class="form-control" required minlength="6">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeAddStaffModal()">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Staff</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
function openAddStaffModal(){
  var bd = document.getElementById('addStaffBackdrop');
  if(bd){ bd.style.display='flex'; }
}
function closeAddStaffModal(){
  var bd = document.getElementById('addStaffBackdrop');
  if(bd){ bd.style.display='none'; }
}

// SweetAlert confirmation for disabling staff accounts (with graceful fallback)
(function(){
  // Load SweetAlert2 dynamically if not already present
  if (typeof window.Swal === 'undefined') {
    var sw = document.createElement('script');
    sw.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    sw.defer = true;
    document.head.appendChild(sw);
  }

  document.addEventListener('DOMContentLoaded', function(){
    var disableForms = document.querySelectorAll('form[action*="admin/staff/disable"]');
    disableForms.forEach(function(form){
      form.addEventListener('submit', function(e){
        // Use SweetAlert if available; otherwise fall back to native confirm
        if (typeof window.Swal !== 'undefined') {
          e.preventDefault();
          Swal.fire({
            title: 'Disable staff account?',
            text: 'Are you sure you want to disable this staff account?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Disable',
            cancelButtonText: 'Cancel',
            focusCancel: true
          }).then(function(result){
            if (result.isConfirmed) {
              form.submit();
            }
          });
        } else {
          // Fallback: native confirm, preserving original behavior
          if (!confirm('Are you sure you want to disable this staff account?')) {
            e.preventDefault();
          }
        }
      });
    });

    // Enable confirmation
    var enableForms = document.querySelectorAll('form[action*="admin/staff/activate"]');
    enableForms.forEach(function(form){
      form.addEventListener('submit', function(e){
        if (typeof window.Swal !== 'undefined') {
          e.preventDefault();
          Swal.fire({
            title: 'Enable staff account?',
            text: 'Are you sure you want to enable this staff account?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: 'rgba(245, 176, 37, 1)',
            confirmButtonText: 'Enable',
            cancelButtonText: 'Cancel',
            focusCancel: true
          }).then(function(result){
            if (result.isConfirmed) {
              form.submit();
            }
          });
        } else {
          if (!confirm('Are you sure you want to enable this staff account?')) {
            e.preventDefault();
          }
        }
      });
    });
  });
})();
</script>
@endsection
