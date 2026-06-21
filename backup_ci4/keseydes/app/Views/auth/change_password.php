<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fb; margin: 0; }
        .container { max-width: 520px; margin: 60px auto; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); padding: 24px; }
        .title { display:flex; align-items:center; gap:10px; font-size: 20px; font-weight: 600; color: #111827; margin-bottom: 16px; }
        .desc { color:#6b7280; font-size: 14px; margin-bottom: 18px; }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
        .alert.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .form-group { margin-bottom: 14px; }
        label { display:block; font-size: 13px; color:#374151; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; }
        input:focus { outline: none; border-color: #cbd5e1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15); }
        .actions { display:flex; justify-content: space-between; align-items:center; margin-top: 16px; }
        .btn { background: rgb(113, 36, 36); color:#fff; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; }
        .link { color: rgb(113, 36, 36); text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="title"><i class="fas fa-key"></i> Change Password</div>
        <div class="desc">Update your password for account <strong><?= esc($session->get('email') ?? 'your account') ?></strong>.</div>

        <?php if ($session->getFlashdata('error')): ?>
            <div class="alert error"><i class="fas fa-exclamation-circle"></i> <?= esc($session->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if ($session->getFlashdata('success')): ?>
            <div class="alert success"><i class="fas fa-check-circle"></i> <?= esc($session->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form method="post" action="/auth/change-password">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <div class="actions">
                <a class="link" href="/admin">← Back to Dashboard</a>
                <button class="btn" type="submit"><i class="fas fa-save"></i> Update Password</button>
            </div>
        </form>
    </div>
</body>
</html>