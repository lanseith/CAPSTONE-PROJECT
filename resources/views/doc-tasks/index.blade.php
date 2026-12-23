<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Documentation Tracking</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        .deal { background: #fff; border: 1px solid #000; border-radius: 16px; padding: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .success { background: #e6f4ea; padding: 10px; margin-bottom: 20px; border-radius: 8px; }
        input[type=text] { width: 100%; padding: 6px; box-sizing: border-box; }
    </style>
</head>
<body>
    @include('partials.nav')
    <h1>Documentation Tracking</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @forelse ($deals as $deal)
        <div class="deal">
            <strong>{{ $deal->client->last_name }}, {{ $deal->client->first_name }}</strong>
            <div>{{ $deal->property_description }}</div>

            <table>
                <tr><th>Track</th><th>Status</th><th>Notes</th><th></th></tr>
                @foreach ($deal->docTasks as $task)
                    <tr>
                        <form method="POST" action="/doc-tasks/{{ $task->id }}">
                            @csrf
                            @method('PATCH')
                            <td>{{ \App\Models\DocTask::TYPES[$task->type] }}</td>
                            <td>
                                <select name="status">
                                    @foreach (\App\Models\DocTask::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" name="notes" value="{{ $task->notes }}"></td>
                            <td><button type="submit">Save</button></td>
                        </form>
                    </tr>
                @endforeach
            </table>
        </div>
    @empty
        <p>No deals yet.</p>
    @endforelse
</body>
</html>