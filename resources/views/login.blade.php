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
      background: #020617;
      background-image: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      color: #e5e7eb;
    }

    .login-container {
      background: linear-gradient(145deg, #0f172a, #1e293b);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 20px 60px rgba(168, 85, 247, 0.3), 
                  0 0 40px rgba(236, 72, 153, 0.25);
      border: 1px solid rgba(168, 85, 247, 0.3);
      width: 100%;
      max-width: 380px;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }

    .login-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.15), transparent);
      transition: left 0.6s;
      z-index: 0;
    }

    .login-container:hover::before {
      left: 100%;
    }

    .login-container:hover {
      box-shadow: 0 30px 80px rgba(168, 85, 247, 0.5),
                  0 0 60px rgba(236, 72, 153, 0.4),
                  inset 0 1px 0 rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(168, 85, 247, 0.6);
      background: linear-gradient(145deg, #1e293b, #334155);
    }

    .login-container > * {
      position: relative;
      z-index: 1;
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #a855f7;
      text-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
      transition: all 0.3s ease;
    }

    .login-container h2:hover {
      color: #c084fc;
      text-shadow: 0 0 30px rgba(168, 85, 247, 0.8);
      transform: scale(1.05);
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid rgba(168, 85, 247, 0.3);
      border-radius: 8px;
      background: rgba(30, 41, 59, 0.8);
      color: #e5e7eb;
      font-size: 15px;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .login-container input:hover {
      border-color: rgba(168, 85, 247, 0.5);
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(168, 85, 247, 0.25);
    }

    .login-container input:focus {
      outline: none;
      border-color: #a855f7;
      box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
      background: rgba(30, 41, 59, 1);
      transform: translateY(-2px);
    }

    .login-container input::placeholder {
      color: #94a3b8;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #a855f7, #ec4899);
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.4s ease;
      box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);
      position: relative;
      overflow: hidden;
    }

    .login-container button::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .login-container button:hover::before {
      width: 300px;
      height: 300px;
    }

    .login-container button:hover {
      background: linear-gradient(135deg, #c084fc, #f472b6);
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(168, 85, 247, 0.6);
    }

    .login-container a {
      color: #a855f7;
      text-decoration: none;
      display: inline-block;
      margin-top: 15px;
      transition: all 0.3s ease;
    }

    .login-container a:hover {
      color: #ec4899;
      text-shadow: 0 0 10px rgba(236, 72, 153, 0.5);
      transform: scale(1.05);
    }

    .error-msg {
      background: rgba(239, 68, 68, 0.2);
      color: #fca5a5;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }
  </style>
</head>

<body>
  <div class="login-container">
    <h2>Login</h2>

    @if(session('error'))
      <div class="error-msg">
        {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('login') }}" method="post">
      @csrf
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>

    <a href="{{ route('signup') }}">Create an account</a>
  </div>
</body>
</html>
