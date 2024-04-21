<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactGeneral extends Model
{
    use HasFactory;

    
    
    protected $table = 'contact_airline';
    protected $fillable = [
        'id',
        'phone_no',
        'email',
        'sita',
        'airline_id',
    ];
   

}
