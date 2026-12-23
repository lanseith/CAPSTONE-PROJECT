<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\AuditLog;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required'],
            'type' => ['required', 'in:land_title,id,contract,tax_clearance'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('file');

        $document = Document::create([
            'title' => $data['title'],
            'type' => $data['type'],
            'file_path' => $file->store('documents', 'local'),
            'original_name' => $file->getClientOriginalName(),
            'uploaded_by' => auth()->id(),
        ]);

        AuditLog::record('uploaded', 'Document', $document->id, 'Uploaded ' . $document->title);

        return redirect('/documents')->with('success', 'Document uploaded.');
    }

    public function download(Document $document)
    {
        AuditLog::record('downloaded', 'Document', $document->id, 'Downloaded ' . $document->title);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document)
    {
        AuditLog::record('deleted', 'Document', $document->id, 'Deleted ' . $document->title);
        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return redirect('/documents')->with('success', 'Document deleted.');
    }
}