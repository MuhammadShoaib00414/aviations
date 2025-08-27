<?php

namespace App\Models;

use App\Models\Admin\Airline;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAuthorizedAirline extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'airline_id', 'created_at', 'updated_at'];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id', 'id');
    }
}
