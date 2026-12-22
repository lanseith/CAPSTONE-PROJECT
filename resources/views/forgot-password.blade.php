<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #fafbfc; font-family: Arial, sans-serif; }
        .wrap { width: 650px; max-width: 92%; text-align: center; }
        h1 { font-size: 40px; margin: 0 0 30px; }
        .card { background: #fff; border: 1px solid #000; border-radius: 16px; padding: 50px; text-align: left; }
        label { display: block; font-size: 24px; font-weight: 500; margin-bottom: 5px; }
        input { width: 100%; border: 1px solid #000; border-radius: 8px; padding: 10px 20px; font-size: 20px; margin-bottom: 30px; }
        button { width: 100%; background: #000; color: #fff; border: 0; border-radius: 8px; padding: 10px 20px; font-size: 20px; cursor: pointer; }
        .error { color: #c00; margin: -20px 0 20px; }
        .status { background: #e6f4ea; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        a { display: block; margin-top: 30px; font-size: 20px; color: #000; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Forgot Password</h1>

    <form class="card" method="POST" action="/forgot-password">
        @csrf

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Send Reset Link</button>
    </form>

    <a href="/login">Back to Log In</a>
</div>
</body>
</html>