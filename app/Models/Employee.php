<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'user_id', 'employee_no', 'first_name', 'last_name', 'position',
    'employment_type', 'phone', 'date_hired', 'prc_license_no',
    'accreditation_expiry', 'status',
    ];

    public function getAccreditationStatusAttribute(): string
    {
        if (! $this->accreditation_expiry) {
        return 'none';
        }

    $expiry = \Carbon\Carbon::parse($this->accreditation_expiry)->startOfDay();
    $today = now()->startOfDay();

        if ($expiry->lt($today)) {
        return 'expired';
        }

        if ($expiry->lte($today->copy()->addDays(30))) {
        return 'expiring';
        }

    return 'valid';
    }
}
