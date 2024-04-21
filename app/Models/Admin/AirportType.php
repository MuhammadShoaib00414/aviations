<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirportType extends Model
{
    use HasFactory;

    protected $fillable = [
        'airport_type_name',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip',
    ];

    public function airports()
    {
        return $this->hasMany(Airport::class, 'airport_type_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
