<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catering extends Model
{
    use HasFactory;

    protected $fillable = [

        'catering_f' , 
        'catering_c'  ,
        'catering_w'  ,
        'catering_y'  ,
        'catering_inf' ,
        'std_meal_f' , 
        'std_meal_c' , 
        'std_meal_w' , 
        'std_meal_y' , 
        'std_meal_inf' , 
        'spcl_meal_f' , 
        'spcl_meal_c' , 
        'spcl_meal_w' , 
        'spcl_meal_y' , 
        'spcl_meal_inf' , 

        'flight_id'
    ];


}
