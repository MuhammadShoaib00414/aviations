<?php

namespace App\Models\HRM;

use App\Models\Admin\Airline;
use App\Models\Admin\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffAirlineSla extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_airline_slas';

    protected $fillable = ['staff_id', 'service_id', 'airline_id', 'airport_id','priority_level', 'deleted_at'];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }
    public function airlineSla()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'staff_id');
    }
}
