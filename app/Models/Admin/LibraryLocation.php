<?php

namespace App\Models\Admin;

use App\Models\Admin\Library;
use Illuminate\Database\Eloquent\Model;

class LibraryLocation extends Model
{
    protected $table = 'library_location';

    protected $fillable = [
        'library_id',
        'location_id',
    ];

    public function libraries()
    {
        return $this->belongsToMany(Library::class, 'library_location');
    }
}
