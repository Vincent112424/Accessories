<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #020617;
      background-image: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: #e5e7eb;
    }

    .signup-container {
      background: linear-gradient(145deg, #0f172a, #1e293b);
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 20px 60px rgba(168, 85, 247, 0.3), 
                  0 0 40px rgba(34, 211, 238, 0.2);
      border: 1px solid rgba(168, 85, 247, 0.3);
      width: 100%;
      max-width: 400px;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }

    .signup-container::before {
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

    .signup-container:hover::before {
      left: 100%;
    }

    .signup-container:hover {
      box-shadow: 0 30px 80px rgba(168, 85, 247, 0.5),
                  0 0 60px rgba(34, 211, 238, 0.4),
                  inset 0 1px 0 rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(168, 85, 247, 0.6);
      background: linear-gradient(145deg, #1e293b, #334155);
    }

    .signup-container > * {
      position: relative;
      z-index: 1;
    }

    h2 {
      color: #a855f7;
      margin-bottom: 25px;
      font-size: 28px;
      text-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
      transition: all 0.3s ease;
    }

    h2:hover {
      color: #c084fc;
      text-shadow: 0 0 30px rgba(168, 85, 247, 0.8);
      transform: scale(1.05);
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 2px solid rgba(168, 85, 247, 0.3);
      font-size: 15px;
      background: rgba(30, 41, 59, 0.8);
      color: #e5e7eb;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    input::placeholder {
      color: #94a3b8;
    }

    input:hover {
      border-color: rgba(168, 85, 247, 0.5);
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(168, 85, 247, 0.25);
    }

    input:focus {
      outline: none;
      border-color: #a855f7;
      box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
      background: rgba(30, 41, 59, 1);
      transform: translateY(-2px);
    }

    button {
      width: 100%;
      background: linear-gradient(135deg, #a855f7, #ec4899);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.4s ease;
      box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);
      position: relative;
      overflow: hidden;
    }

    button::before {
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

    button:hover::before {
      width: 300px;
      height: 300px;
    }

    button:hover {
      background: linear-gradient(135deg, #c084fc, #f472b6);
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(168, 85, 247, 0.6);
    }

    a {
      display: block;
      margin-top: 15px;
      color: #22d3ee;
      text-decoration: none;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    a:hover {
      color: #06b6d4;
      text-shadow: 0 0 10px rgba(34, 211, 238, 0.5);
      transform: scale(1.05);
    }

    .message {
      margin-bottom: 15px;
      font-size: 14px;
      padding: 10px;
      border-radius: 6px;
    }

    .error {
      background: rgba(239, 68, 68, 0.2);
      color: #fca5a5;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .success {
      background: rgba(34, 197, 94, 0.2);
      color: #86efac;
      border: 1px solid rgba(34, 197, 94, 0.3);
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Create an Account</h2>

    @if(session('error'))
      <p class="message error">{{ session('error') }}</p>
    @endif

    @if(session('success'))
      <p class="message success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
      <div class="message error">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form action="{{ route('register') }}" method="post">
      @csrf
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="text" name="address" placeholder="Address" required>
      <input type="tel" name="number" placeholder="Number" required>
      <input type="password" name="password" placeholder="Password" required minlength="6">
      <input type="password" name="password_confirmation" placeholder="Verify Password" required minlength="6">
      <button type="submit">Sign Up</button>
    </form>

    <a href="{{ route('landing') }}">Back to Login</a>
  </div>
</body>
</html>
