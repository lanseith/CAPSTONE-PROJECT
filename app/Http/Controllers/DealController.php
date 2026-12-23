<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deal;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class DealController extends Controller
{
    public function index()
    {
        $deals = Deal::with(['client', 'employee'])->latest()->get();
        return view('deals.index', compact('deals'));
    }

    public function create()
    {
        return view('deals.create', [
            'clients' => Client::orderBy('last_name')->get(),
            'employees' => Employee::orderBy('last_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'property_description' => ['required'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'stage' => ['required', 'in:' . implode(',', array_keys(Deal::STAGES))],
        ]);

        $deal = Deal::create($data);
        foreach (array_keys(\App\Models\DocTask::TYPES) as $type) {
        $deal->docTasks()->create(['type' => $type]);
        }
        
        AuditLog::record('created', 'Deal', $deal->id, 'Added deal: ' . $deal->property_description);
    
        return redirect('/deals')->with('success', 'Deal added.');
    }

    public function updateStage(Request $request, Deal $deal)
    {
        $data = $request->validate([
            'stage' => ['required', 'in:' . implode(',', array_keys(Deal::STAGES))],
        ]);

        $deal->update([
            'stage' => $data['stage'],
            'closed_at' => $data['stage'] === 'closed' ? now()->toDateString() : null,
        ]);
        
        AuditLog::record('stage changed', 'Deal', $deal->id, 'Stage set to ' . $deal->stage);

        return back()->with('success', 'Stage updated.');
    }
}