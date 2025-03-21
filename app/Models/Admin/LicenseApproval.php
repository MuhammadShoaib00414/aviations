<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Position;
use App\Models\Admin\Service;

class LicenseApproval extends Model
{
    use HasFactory;
    protected $table = 'license_approvals';
    protected $casts = [
        'airport_ids' => 'array',
    ];
    protected $fillable = [
        'name',
        'abbr',
        'type',
        'airport_ids',
        'position_id',
        'service_id',
        'notification',
        'created_by',
        'updated_by',
        'deleted_by',
    ];


    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

}
