<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Deal</title>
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
    <h1>Add Deal</h1>

    <form method="POST" action="/deals">
        @csrf

        <label>Client</label>
        <select name="client_id">
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                    {{ $client->last_name }}, {{ $client->first_name }}
                </option>
            @endforeach
        </select>
        @error('client_id') <div class="error">{{ $message }}</div> @enderror

        <label>Assigned Agent</label>
        <select name="employee_id">
            <option value="">Unassigned</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                    {{ $employee->last_name }}, {{ $employee->first_name }}
                </option>
            @endforeach
        </select>

        <label>Property Description</label>
        <input type="text" name="property_description" value="{{ old('property_description') }}">
        @error('property_description') <div class="error">{{ $message }}</div> @enderror

        <label>Sale Price (optional)</label>
        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price') }}">
        @error('sale_price') <div class="error">{{ $message }}</div> @enderror

        <label>Stage</label>
        <select name="stage">
            @foreach (\App\Models\Deal::STAGES as $value => $label)
                <option value="{{ $value }}" @selected(old('stage') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit">Save Deal</button>
    </form>
</body>
</html>