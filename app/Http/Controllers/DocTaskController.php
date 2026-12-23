<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Deal;
use App\Models\DocTask;
use Illuminate\Http\Request;

class DocTaskController extends Controller
{
    public function index()
    {
        $deals = Deal::with(['client', 'docTasks'])->latest()->get();
        return view('doc-tasks.index', compact('deals'));
    }

    public function update(Request $request, DocTask $docTask)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(DocTask::STATUSES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $docTask->update($data);

        AuditLog::record(
            'updated',
            'DocTask',
            $docTask->id,
            DocTask::TYPES[$docTask->type] . ' set to ' . DocTask::STATUSES[$docTask->status]
        );

        return back()->with('success', 'Status updated.');
    }
}