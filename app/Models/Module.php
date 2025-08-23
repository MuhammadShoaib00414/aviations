<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
// use Spatie\Permission\Contracts\Permission;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
        'quick_links',
        'is_subname'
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


    // public function permissions()
    // {
    //     return $this->hasMany(Permission::class, 'module_id');
    // }

    // public function permission()
    // {
    //     return $this->hasOne(Permission::class, 'module_id');
    // }

    public function permissions()
    {
        $query = $this->hasMany(Permission::class, 'module_id', 'id');
        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();

        if (!$isSystemAdmin) {
            $query->where('is_show', 1);
        }

        return $query;
    }

    public function permission()
    {
        $query = $this->hasOne(Permission::class, 'module_id', 'id');
        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();

        if (!$isSystemAdmin) {
            $query->where('is_show', 1);
        }

        return $query;
    }

    public function childModules()
    {
        return $this->hasMany(Module::class, 'parent_id')->with('childModules');
    }
}
