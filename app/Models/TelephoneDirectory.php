<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
class TelephoneDirectory extends Model
{
    use HasFactory;

    protected $table = 'telephone_directory';

    protected $fillable = [
        'phone_number', // Corrected to match the migration
        'email',
        'department_id',
        'type',
        'airline_id',
        'airport_id',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }
    public function department(){
        return $this->hasOne('App\Models\Department','id','department_id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class); // Added relationship for airport
    }
}
