<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoasterServiceClient extends Model
{
    use HasFactory;
    protected $fillable = [
        'roaster_id',
        'roaster_service_id',
        'employee_id',
        'created_at',
        'updated_at'
    ];

    public function roasterService()
    {
        return $this->belongsTo(RoasterService::class);
    }

    public function roaster()
    {
        return $this->belongsTo(Roaster::class);
    }
}
