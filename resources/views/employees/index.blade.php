<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .btn { display: inline-block; background: #000; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; margin-bottom: 20px; }
        .success { background: #e6f4ea; padding: 10px; margin-bottom: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    @include('partials.nav')
    <h1>Employees</h1>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a class="btn" href="/employees/create">Add Employee</a>

    <table>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Position</th>
            <th>Type</th>
            <th>Accreditation Expiry</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        @forelse ($employees as $employee)
            <tr>
                <td>{{ $employee->employee_no }}</td>
                <td>{{ $employee->last_name }}, {{ $employee->first_name }}</td>
                <td>{{ $employee->position }}</td>
                <td>{{ $employee->employment_type }}</td>
                <td>
                    {{ $employee->accreditation_expiry ?? 'N/A' }}
                    @if ($employee->accreditation_status === 'expired')
                    <strong style="color:#c00;">(Expired)</strong>
                    @elseif ($employee->accreditation_status === 'expiring')
                    <strong style="color:#d97706;">(Expiring soon)</strong>
                    @endif
                </td>
                <td>{{ $employee->status }}</td>
                <td>
                    <a href="/employees/{{ $employee->id }}/edit">Edit</a>

                    <form method="POST" action="/employees/{{ $employee->id }}" style="display:inline" onsubmit="return confirm('Delete this employee?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No employees yet.</td></tr>
        @endforelse
    </table>
</body>
</html>