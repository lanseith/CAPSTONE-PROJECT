<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Client</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        form { background: #fff; border: 1px solid #000; border-radius: 16px; padding: 30px; max-width: 600px; }
        label { display: block; font-weight: bold; margin-top: 15px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #000; border-radius: 8px; box-sizing: border-box; }
        button { margin-top: 25px; background: #000; color: #fff; padding: 10px 20px; border: 0; border-radius: 8px; cursor: pointer; }
        .error { color: #c00; font-size: 14px; }
    </style>
</head>
<body>
    <h1>Add Client</h1>

    <form method="POST" action="/clients">
        @csrf

        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">
        @error('first_name') <div class="error">{{ $message }}</div> @enderror

        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}">
        @error('last_name') <div class="error">{{ $message }}</div> @enderror

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>How did they find us?</label>
        <select name="source">
            <option value="walk_in">Walk-in</option>
            <option value="online">Online</option>
            <option value="home_service">Home service</option>
        </select>

        <button type="submit">Save Client</button>
    </form>
</body>
</html>