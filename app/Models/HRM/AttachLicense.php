<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\LicenseApproval;

class AttachLicense extends Model
{
    use HasFactory;
    protected $table = 'hrm_attach_license';

    protected $fillable = [
        'license_id',
        'employee_id',
        'doi',
        'dex',
        'status',
        'document',
        'created_by',
        'updated_by',
    ];

    public function license()
    {
        return $this->belongsTo(LicenseApproval::class, 'license_id', 'id');
    }
}
