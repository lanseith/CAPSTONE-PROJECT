<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $fillable = ['client_id', 'employee_id', 'property_description', 'sale_price', 'stage', 'closed_at'];

    public const STAGES = [
        'inquiry' => 'Inquiry',
        'site_tripping' => 'Site Tripping',
        'reservation' => 'Reservation',
        'document_processing' => 'Document Processing',
        'closed' => 'Closed',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function docTasks()
    {
        return $this->hasMany(DocTask::class);
    }
    
}