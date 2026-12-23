<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Documents</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .btn { display: inline-block; background: #000; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; margin-bottom: 20px; }
        .success { background: #e6f4ea; padding: 10px; margin-bottom: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    @include('partials.nav')
    <h1>Document Archive</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a class="btn" href="/documents/create">Upload Document</a>

    <table>
        <tr>
            <th>Title</th>
            <th>Type</th>
            <th>File</th>
            <th>Uploaded</th>
            <th>Actions</th>
        </tr>
        @forelse ($documents as $doc)
            <tr>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->type }}</td>
                <td>{{ $doc->original_name }}</td>
                <td>{{ $doc->created_at->format('M d, Y') }}</td>
                <td>
                    <a href="/documents/{{ $doc->id }}/download">Download</a>
                    <form method="POST" action="/documents/{{ $doc->id }}" style="display:inline" onsubmit="return confirm('Delete this document?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No documents yet.</td></tr>
        @endforelse
    </table>
</body>
</html>