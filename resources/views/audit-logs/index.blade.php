<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Audit Log</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    @include('partials.nav')
    <h1>Audit Log</h1>
    <p>Showing the latest 100 entries.</p>

    <table>
        <tr>
            <th>When</th>
            <th>User</th>
            <th>Action</th>
            <th>Record</th>
            <th>Details</th>
        </tr>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                <td>{{ $log->user->name ?? 'Unknown' }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->subject }}</td>
                <td>{{ $log->description }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No entries yet.</td></tr>
        @endforelse
    </table>
</body>
</html>