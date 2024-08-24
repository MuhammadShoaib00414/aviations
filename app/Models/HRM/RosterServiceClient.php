<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RosterServiceClient extends Model
{
    use HasFactory;
    protected $table = 'roster_service_employee';
    protected $fillable = [
        'roster_id',
        'roster_service_id',
        'employee_id',
        'created_at',
        'updated_at'
    ];

    public function roasterService()
    {
        return $this->belongsTo(RosterService::class);
    }

    public function roaster()
    {
        return $this->belongsTo(Roster::class);
    }
}
