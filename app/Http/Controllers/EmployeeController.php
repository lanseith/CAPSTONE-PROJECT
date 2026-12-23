<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\AuditLog;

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

        $employee = Employee::create($data);
        AuditLog::record('created', 'Employee', $employee->id, 'Added ' . $employee->first_name . ' ' . $employee->last_name);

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
    AuditLog::record('updated', 'Employee', $employee->id, 'Edited ' . $employee->first_name . ' ' . $employee->last_name);
    return redirect('/employees')->with('success', 'Employee updated.');
    }

public function destroy(Employee $employee)
{
    AuditLog::record('deleted', 'Employee', $employee->id, 'Deleted ' . $employee->first_name . ' ' . $employee->last_name);
    $employee->delete();

    return redirect('/employees')->with('success', 'Employee deleted.');
}

}