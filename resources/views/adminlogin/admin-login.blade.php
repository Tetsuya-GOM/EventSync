<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | EventSync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-card {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="login-card bg-white">
        <h3 class="text-center mb-4 fw-bold text-primary">Admin Login</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Show password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
    <script>
      const pwd = document.getElementById('password');
      const btn = document.getElementById('togglePassword');
      const icon = btn ? btn.querySelector('i') : null;
      if (pwd && btn) {
        btn.addEventListener('click', () => {
          const isPwd = pwd.getAttribute('type') === 'password';
          pwd.setAttribute('type', isPwd ? 'text' : 'password');
          if (icon) {
            icon.classList.toggle('bi-eye', !isPwd);
            icon.classList.toggle('bi-eye-slash', isPwd);
          }
          btn.setAttribute('aria-label', isPwd ? 'Hide password' : 'Show password');
        });
      }
    </script>
</body>
</html>

