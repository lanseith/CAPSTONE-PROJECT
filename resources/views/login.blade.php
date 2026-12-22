<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafbfc;
            font-family: 'Inter', Arial, sans-serif;
        }
        .wrap { width: 650px; max-width: 92%; text-align: center; }
        h1 { font-size: 40px; margin: 0 0 50px; }
        .card {
            background: #fff;
            border: 1px solid #000;
            border-radius: 16px;
            padding: 50px;
            text-align: left;
        }
        label { display: block; font-size: 24px; font-weight: 500; margin-bottom: 5px; }
        .field { margin-bottom: 50px; position: relative; }
        input[type=email], input[type=password], input[type=text] {
            width: 100%;
            border: 1px solid #000;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 20px;
            font-weight: 500;
        }
        .toggle {
            position: absolute;
            right: 16px;
            bottom: 12px;
            background: none;
            border: 0;
            cursor: pointer;
            font-size: 14px;
        }
        button.login {
            width: 100%;
            background: #000;
            color: #fff;
            border: 1px solid #000;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
        }
        .error { color: #c00; margin: -35px 0 30px; font-size: 16px; }
        .forgot { display: block; margin-top: 30px; font-size: 20px; color: #000; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Welcome</h1>

    <form class="card" method="POST" action="/login">
        @csrf
        @if (session('status'))
            <div style="background:#e6f4ea;padding:10px;border-radius:8px;margin-bottom:20px;">{{ session('status') }}</div>
        @endif
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required>
        </div>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="button" class="toggle" onclick="togglePassword()">Show</button>
        </div>

        <button type="submit" class="login">Log In</button>
    </form>

    <a class="forgot" href="/forgot-password">Forgot Password?</a>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>