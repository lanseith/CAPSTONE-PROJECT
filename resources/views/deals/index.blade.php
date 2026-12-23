<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deals</title>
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
    <h1>Deal Pipeline</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a class="btn" href="/deals/create">Add Deal</a>

    <table>
        <tr>
            <th>Client</th>
            <th>Property</th>
            <th>Agent</th>
            <th>Price</th>
            <th>Stage</th>
            <th>Closed</th>
        </tr>
        @forelse ($deals as $deal)
            <tr>
                <td>{{ $deal->client->last_name }}, {{ $deal->client->first_name }}</td>
                <td>{{ $deal->property_description }}</td>
                <td>{{ $deal->employee ? $deal->employee->last_name . ', ' . $deal->employee->first_name : 'Unassigned' }}</td>
                <td>{{ $deal->sale_price ? number_format($deal->sale_price, 2) : 'N/A' }}</td>
                <td>
                    <form method="POST" action="/deals/{{ $deal->id }}/stage">
                        @csrf
                        @method('PATCH')
                        <select name="stage" onchange="this.form.submit()">
                            @foreach (\App\Models\Deal::STAGES as $value => $label)
                                <option value="{{ $value }}" @selected($deal->stage === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td>{{ $deal->closed_at ?? '' }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No deals yet.</td></tr>
        @endforelse
    </table>
</body>
</html>