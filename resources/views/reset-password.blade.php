<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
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
    </style>
</head>
<body>
<div class="wrap">
    <h1>Reset Password</h1>

    <form class="card" method="POST" action="/reset-password">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit">Reset Password</button>
    </form>
</div>
</body>
</html>