<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Document</title>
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
    @include('partials.nav')
    <h1>Upload Document</h1>

    <form method="POST" action="/documents" enctype="multipart/form-data">
        @csrf

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title') <div class="error">{{ $message }}</div> @enderror

        <label>Type</label>
        <select name="type">
            <option value="land_title">Land Title</option>
            <option value="id">Identification</option>
            <option value="contract">Notarized Contract</option>
            <option value="tax_clearance">Tax Clearance</option>
        </select>
        @error('type') <div class="error">{{ $message }}</div> @enderror

        <label>File (PDF, JPG or PNG, up to 5 MB)</label>
        <input type="file" name="file">
        @error('file') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Upload</button>
    </form>
</body>
</html>