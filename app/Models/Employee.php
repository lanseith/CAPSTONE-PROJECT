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
}
