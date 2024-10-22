<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permissions extends Model
{
    use HasFactory;

    protected $table="permissions";

    protected $fillable = ['name','guard_name'];  // Make name fillable

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
    

}
