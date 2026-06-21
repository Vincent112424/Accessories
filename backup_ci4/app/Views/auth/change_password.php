<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:20px;max-width:520px;margin:40px auto}
    .form-group{margin-bottom:12px}
    .form-label{display:block;margin-bottom:6px;font-weight:600}
    .form-control{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:6px}
    .btn{padding:8px 12px;border-radius:6px;border:1px solid #e5e7eb;background:#fff;cursor:pointer}
    .btn-primary{background:rgb(113, 36, 36);color:#fff;border-color:rgb(113, 36, 36)}
    .alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}
    .alert-success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
    .alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
    </style>
  </head>
  <body>
    <?= view('customer/header') ?>
    <div class="card">
      <h2 style="margin-bottom:12px"><i class="fas fa-key"></i> Change Password</h2>
      <?php if(session()->has('success')): ?>
        <div class="alert alert-success"><?= session('success') ?></div>
      <?php endif; ?>
      <?php if(session()->has('error')): ?>
        <div class="alert alert-danger"><?= session('error') ?></div>
      <?php endif; ?>
      <form action="/auth/update-password" method="post">
        <div class="form-group">
          <label class="form-label" for="current_password">Current Password</label>
          <input type="password" id="current_password" name="current_password" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="new_password">New Password</label>
          <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
        </div>
        <div class="form-group">
          <label class="form-label" for="confirm_password">Confirm New Password</label>
          <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
        </div>
        <div style="display:flex;gap:8px">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Password</button>
          <a href="/kesey" class="btn"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
      </form>
    </div>
  </body>
  </html>