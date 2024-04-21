<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class General extends Model
{
    use HasFactory;
    public $table = "generals";
    protected $fillable = [
        'id',
        'airline_id',
        'country_id',
        'founded',
        'commenced',
        'hubs',
        'frequent_flyer',
        'fleet_size',
        'destinations',
        'slogans',
        'parent_company',
        'key_people',
        'headquarters',
        'employees',
        'websites',
        'operation_base',
        'phone_no',
        'email',
        'sita',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',        
    ];
    public function airports()
    {
        return $this->belongsToMany(Airport::class,'airport_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_id');
    }
    public function airline()
{
    return $this->belongsToMany(Airline::class, 'airline_id');
}



}
 