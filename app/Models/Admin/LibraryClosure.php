<?php

namespace App\Models\Admin;

use App\Http\Controllers\AirlineController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryClosure extends Model
{
    use HasFactory;

    protected $table = 'libraries_folders';
    protected $fillable = [
        'name',
        'parent_id',
        'description',
        'airline_id',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function parent()
    {
        return $this->belongsTo(LibraryClosure::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(LibraryClosure::class, 'parent_id');
    }
    public function subfolders()
    {
        return $this->hasMany(LibraryClosure::class, 'parent_id', 'id');
    }
}
