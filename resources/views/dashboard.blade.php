<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        .cards { display: flex; gap: 20px; margin: 20px 0 40px; }
        .card { flex: 1; background: #fff; border: 1px solid #000; border-radius: 16px; padding: 30px; }
        .card .num { font-size: 40px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .red { color: #c00; }
        .orange { color: #d97706; }
        a { color: #000; margin-right: 15px; }
    </style>
</head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>

    <a href="/employees">Employees</a>
    <form method="POST" action="/logout" style="display:inline">
        @csrf
        <button type="submit">Log out</button>
    </form>

    <div class="cards">
        <div class="card"><div class="num">{{ $stats['total'] }}</div>Total employees</div>
        <div class="card"><div class="num orange">{{ $stats['expiring'] }}</div>Expiring soon</div>
        <div class="card"><div class="num red">{{ $stats['expired'] }}</div>Expired</div>
    </div>

    <h2>Accreditation alerts</h2>
    <table>
        <tr><th>Name</th><th>Expiry</th><th>Status</th></tr>
        @forelse ($alerts as $e)
            <tr>
                <td>{{ $e->last_name }}, {{ $e->first_name }}</td>
                <td>{{ $e->accreditation_expiry }}</td>
                <td class="{{ $e->accreditation_status === 'expired' ? 'red' : 'orange' }}">
                    {{ ucfirst($e->accreditation_status) }}
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No alerts. All accreditations are fine.</td></tr>
        @endforelse
    </table>
</body>
</html>