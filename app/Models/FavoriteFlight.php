<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteFlight extends Model
{
    protected $table = 'favorite_flights'; 

    protected $fillable = ['user_id', 'flight_id'];

    public function user(){
        return $this->belongsTo(\App\Models\User::class);
    }
}
