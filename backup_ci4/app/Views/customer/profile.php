<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .profile-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:20px;max-width:720px;margin:20px auto}
    .profile-header{display:flex;align-items:center;gap:16px;margin-bottom:16px}
    .avatar{width:72px;height:72px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
    .avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
    .page-actions{display:flex;gap:8px}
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

    <div class="content">
        <div class="profile-card">
            <?php if(session()->has('success')): ?>
                <div class="alert alert-success"><?= session('success') ?></div>
            <?php endif; ?>
            <?php if(session()->has('error')): ?>
                <div class="alert alert-danger"><?= session('error') ?></div>
            <?php endif; ?>

            <div class="profile-header">
                <div class="avatar">
                    <?php if(!empty($avatarUrl)): ?>
                        <img src="<?= esc($avatarUrl) ?>" alt="Profile picture">
                    <?php else: ?>
                        <i class="fas fa-user" style="font-size:28px;color:#6b7280"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <div style="font-weight:600"><?= esc(($fullname ?: $email)) ?></div>
                    <div style="color:#6b7280;font-size:14px"><?= esc($email) ?></div>
                </div>
            </div>

            <form action="/customer/profile" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label" for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" value="<?= esc($fullname) ?>" placeholder="Enter your full name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="profile_picture">Profile Picture</label>
                    <input type="file" id="profile_picture" name="profile_picture" class="form-control" accept="image/*">
                    <div style="color:#6b7280;font-size:12px;margin-top:6px">Accepted: JPG, PNG, GIF, WEBP</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label class="form-label" for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password" minlength="6">
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" minlength="6">
                </div>

                <div class="page-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>

                </div>
            </form>
        </div>
    </div>
</body>
</html>