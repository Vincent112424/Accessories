<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | CompuTech</title>

  <!-- Embedded CSS -->
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      margin: 0;
      height: 100vh;
      background: linear-gradient(135deg, #f5f5f5, #e8e8e8);
      display: flex;
      justify-content: center;
      align-items: center;
      color: #333;
    }

    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 380px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: rgb(113, 36, 36);
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      background: #fff;
      color: #333;
      font-size: 15px;
    }
    
    .login-container input:focus {
      outline: none;
      border-color: rgb(113, 36, 36);
      box-shadow: 0 0 4px rgba(113, 36, 36, 0.3);
    }

    .login-container input::placeholder {
      color: #999;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: rgb(113, 36, 36);
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-container button:hover {
      background-color: #8c2d2d;
    }

    .login-container a {
      color: rgb(113, 36, 36);
      text-decoration: none;
      display: inline-block;
      margin-top: 15px;
    }

    .error-msg {
      background: rgba(255, 0, 0, 0.2);
      color: #ff6666;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <h2>Login</h2>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="error-msg">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/login') ?>" method="post">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>

    <a href="<?= base_url('auth/signup') ?>">Create an account</a>
  </div>
</body>
</html>
