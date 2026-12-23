<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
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
    <h1>Edit Employee</h1>

    <form method="POST" action="/employees/{{ $employee->id }}">
        @csrf
        @method('PUT')

        <label>Employee No.</label>
        <input type="text" name="employee_no" value="{{ old('employee_no', $employee->employee_no) }}">
        @error('employee_no') <div class="error">{{ $message }}</div> @enderror

        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}">
        @error('first_name') <div class="error">{{ $message }}</div> @enderror

        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}">
        @error('last_name') <div class="error">{{ $message }}</div> @enderror

        <label>Position</label>
        <input type="text" name="position" value="{{ old('position', $employee->position) }}">
        @error('position') <div class="error">{{ $message }}</div> @enderror

        <label>Employment Type</label>
        <select name="employment_type">
            <option value="in_house" @selected(old('employment_type', $employee->employment_type) == 'in_house')>In-house</option>
            <option value="part_time" @selected(old('employment_type', $employee->employment_type) == 'part_time')>Part-time</option>
            <option value="freelance" @selected(old('employment_type', $employee->employment_type) == 'freelance')>Freelance</option>
        </select>

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}">

        <label>Date Hired</label>
        <input type="date" name="date_hired" value="{{ old('date_hired', $employee->date_hired) }}">

        <label>PRC License No.</label>
        <input type="text" name="prc_license_no" value="{{ old('prc_license_no', $employee->prc_license_no) }}">

        <label>Accreditation Expiry</label>
        <input type="date" name="accreditation_expiry" value="{{ old('accreditation_expiry', $employee->accreditation_expiry) }}">

        <label>Status</label>
        <select name="status">
            <option value="active" @selected(old('status', $employee->status) == 'active')>Active</option>
            <option value="inactive" @selected(old('status', $employee->status) == 'inactive')>Inactive</option>
        </select>

        <button type="submit">Update Employee</button>
    </form>
</body>
</html>