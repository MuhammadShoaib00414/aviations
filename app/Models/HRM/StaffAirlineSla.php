<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Airline;
use App\Models\Admin\Service;
class StaffAirlineSla extends Model
{
    use HasFactory;
    protected $table = 'staff_airline_slas';

    protected $fillable = ['staff_id', 'service_id', 'airline_id', 'airport_id'];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }
    
    public function airlineSla()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
