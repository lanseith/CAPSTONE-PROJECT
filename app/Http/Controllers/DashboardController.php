<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        $stats = [
            'total' => $employees->count(),
            'expiring' => $employees->where('accreditation_status', 'expiring')->count(),
            'expired' => $employees->where('accreditation_status', 'expired')->count(),
        ];

        $alerts = $employees->filter(
            fn ($e) => in_array($e->accreditation_status, ['expiring', 'expired'])
        );

        return view('dashboard', compact('stats', 'alerts'));
    }
}