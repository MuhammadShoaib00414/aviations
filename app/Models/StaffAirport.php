<?php

namespace App\Models;

use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAirport extends Model
{
    use HasFactory;

    protected $table = 'staff_airport';

    protected $fillable = [
        'employee_id',
        'airport_id',
        'airline_id',
    ];

    public function staffAirlineSlas()
    {
        return $this->hasMany(\App\Models\HRM\StaffAirlineSla::class, 'staff_id', 'employee_id');
    }

    /**
     * Relationship with User (staff).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Relationship with Airport.
     */
    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
}
