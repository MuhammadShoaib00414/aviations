<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory;
    protected $table = 'modules';
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'subname',
        'permission_name',
        'icon',
        'hidden_menu',
        'new_tab',
        'quick_links'
    ];
    protected $dates = ['deleted_at'];

    /**
     * Define a relationship to the parent module.
     */
    public function parent()
    {
        return $this->belongsTo(Module::class, 'parent_id');
    }

    /**
     * Define a relationship to the child modules.
     */
    public function children()
    {
        return $this->hasMany(Module::class, 'parent_id');
    }
}
