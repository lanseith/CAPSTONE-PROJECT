<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('last_name')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_no' => ['required', 'unique:employees'],
            'first_name' => ['required'],
            'last_name' => ['required'],
            'position' => ['required'],
            'employment_type' => ['required', 'in:in_house,part_time,freelance'],
            'phone' => ['nullable'],
            'date_hired' => ['nullable', 'date'],
            'prc_license_no' => ['nullable'],
            'accreditation_expiry' => ['nullable', 'date'],
        ]);

        Employee::create($data);

        return redirect('/employees')->with('success', 'Employee added.');
    }

    public function edit(Employee $employee)
{
    return view('employees.edit', compact('employee'));
}

public function update(Request $request, Employee $employee)
{
    $data = $request->validate([
        'employee_no' => ['required', 'unique:employees,employee_no,' . $employee->id],
        'first_name' => ['required'],
        'last_name' => ['required'],
        'position' => ['required'],
        'employment_type' => ['required', 'in:in_house,part_time,freelance'],
        'phone' => ['nullable'],
        'date_hired' => ['nullable', 'date'],
        'prc_license_no' => ['nullable'],
        'accreditation_expiry' => ['nullable', 'date'],
        'status' => ['required', 'in:active,inactive'],
    ]);

    $employee->update($data);

    return redirect('/employees')->with('success', 'Employee updated.');
    }

public function destroy(Employee $employee)
{
    $employee->delete();

    return redirect('/employees')->with('success', 'Employee deleted.');
}

}