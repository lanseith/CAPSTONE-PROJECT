<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafbfc; margin: 0; padding: 40px; }
        .card { background: #fff; border: 1px solid #000; border-radius: 16px; padding: 30px; max-width: 600px; margin-top: 20px; }
        .row { margin: 8px 0; }
        .red { color: #c00; }
        .orange { color: #d97706; }
    </style>
</head>
<body>
    @include('partials.nav')
    <h1>Welcome, {{ $user->name }}</h1>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Log out</button>
    </form>

    <div class="card">
        @if ($employee)
            <h2>My Record</h2>
            <div class="row"><strong>Employee No.:</strong> {{ $employee->employee_no }}</div>
            <div class="row"><strong>Position:</strong> {{ $employee->position }}</div>
            <div class="row"><strong>Type:</strong> {{ $employee->employment_type }}</div>
            <div class="row"><strong>PRC License:</strong> {{ $employee->prc_license_no ?? 'N/A' }}</div>
            <div class="row">
                <strong>Accreditation Expiry:</strong> {{ $employee->accreditation_expiry ?? 'N/A' }}
                @if ($employee->accreditation_status === 'expired')
                    <span class="red">(Expired)</span>
                @elseif ($employee->accreditation_status === 'expiring')
                    <span class="orange">(Expiring soon)</span>
                @endif
            </div>
        @else
            <p>Your account is not linked to an employee record yet. Please contact the HROD head.</p>
        @endif
    </div>
</body>
</html>