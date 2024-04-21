<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlaService extends Model
{
    use HasFactory;

    protected $table = 'sla_services';

    protected $fillable = [
        'sla_id',
        'service_id',
    ];

    public function sla()
    {
        return $this->belongsTo(Sla::class, 'sla_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
