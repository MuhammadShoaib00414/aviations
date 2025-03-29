<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Models\Role as ModelsRole;
class SettingsTemplate extends Model
{
    protected $fillable = [
        'template_name', 
        'role_id', 
        'template_sections',
        'logout_time'
    ];

    protected $casts = [
        'template_sections' => 'array'
    ];

    public function role()
    {
        return $this->belongsTo(ModelsRole::class, 'role_id');
    }
}