<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use App\Models\Admin\LicenseApproval;

class AttachLicenseHistory extends Model
{
    use HasFactory;
    protected $table = 'history_attach_license';

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'created_by', 'id');
    }





}
