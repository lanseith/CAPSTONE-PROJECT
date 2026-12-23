<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocTask extends Model
{
    protected $fillable = ['deal_id', 'type', 'status', 'notes'];

    public const TYPES = [
        'ecar' => 'BIR eCAR',
        'registry_of_deeds' => 'Registry of Deeds',
        'tax_clearance' => 'Tax Clearance',
        'loan_approval' => 'Loan Approval',
    ];

    public const STATUSES = [
        'not_started' => 'Not started',
        'in_progress' => 'In progress',
        'submitted' => 'Submitted',
        'completed' => 'Completed',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
}
