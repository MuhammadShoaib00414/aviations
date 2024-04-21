<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSsr extends Model
{
    use HasFactory;

    protected $table="chat_ssr";
    protected $fillable=["flight_id","umnr","vip","maas","ssr_name"];

}
