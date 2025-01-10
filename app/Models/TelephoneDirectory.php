<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Airline;
use App\Models\Department;
use App\Models\Admin\Airport;
class TelephoneDirectory extends Model
{
    use HasFactory;

    protected $table = 'telephone_directory';

    protected $fillable = [
        'airline_id',
        'department_id',
        // 'airport_id',
        // 'employee_id',
        // 'supplier',
        'phone_number',
        'email',
        'location',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }
    public function department(){
        return $this->belongsTo(Department::class);
    }

    // public function airport()
    // {
    //     return $this->belongsTo(Airport::class); // Added relationship for airport
    // }
}
