<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('{{asset('img/prs.png')}}');
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", sans-serif;
    }

    .login-box {
      background: rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(12px);
      border-radius: 18px;
      padding: 2.5rem;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      color: #fff;
      animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-box h2 {
      text-align: center;
      font-weight: 800;
      font-size: 1.9rem;
      margin-bottom: 2rem;
      letter-spacing: 1px;
      background: linear-gradient(270deg, #007bff, #00d4ff, #ffffff);
      background-size: 400% 400%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: gradientMove 6s ease infinite, fadeIn 2s ease-in-out;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    label {
      font-weight: 600;
      margin-bottom: 0.3rem;
      display: block;
      color: #00cfff;
      opacity: 0;
      animation: slideFade 1s ease forwards;
    }

    label[for="username"] { animation-delay: 0.6s; }
    label[for="password"] { animation-delay: 0.9s; }

    @keyframes slideFade {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .form-control {
      background: rgba(255, 255, 255, 0.15);
      border: none;
      border-radius: 12px;
      color: #fff;
      box-shadow: none;
      transition: all 0.3s ease;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.8);
    }

    .form-control:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.02);
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.25);
      border: none;
      outline: none;
      box-shadow: 0 0 8px rgba(0, 200, 255, 0.8);
      color: #fff;
    }

    .btn-login {
      margin-top: 1.2rem;
      background: linear-gradient(to right, #007bff, #00cfff);
      border: none;
      border-radius: 25px;
      font-weight: 600;
      color: white;
      padding: 0.7rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 200, 255, 0.4);
    }

    .btn-login:hover {
      background: linear-gradient(to right, #006ae0, #00aadd);
      transform: scale(1.08);
      box-shadow: 0 6px 15px rgba(0, 200, 255, 0.6);
    }

    .text-small {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #f0f8ff;
      opacity: 0;
      animation: fadeIn 2s ease-in-out forwards;
      animation-delay: 1.5s;
    }

    .text-small a {
      color: #00e0ff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .text-small a:hover {
      text-decoration: underline;
      color: #ffffff;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login Admin</h2>
    @if (session('error'))
  <div class="alert alert-danger text-center">
    {{ session('error') }}
  </div>
@endif

   <form action="{{ route('login.process') }}" method="post">

      @csrf
      <div class="mb-3">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username Anda">
      </div>
      <div class="mb-3">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password Anda">
      </div>
      <button type="submit" class="btn btn-login w-100">Login</button>
    </form>
  </div>
</body>
</html>
