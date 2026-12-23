<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clients</title>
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
    <h1>Clients</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a class="btn" href="/clients/create">Add Client</a>

    <table>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Source</th>
        </tr>
        @forelse ($clients as $client)
            <tr>
                <td>{{ $client->last_name }}, {{ $client->first_name }}</td>
                <td>{{ $client->phone ?? 'N/A' }}</td>
                <td>{{ $client->email ?? 'N/A' }}</td>
                <td>{{ $client->source }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No clients yet.</td></tr>
        @endforelse
    </table>
</body>
</html>