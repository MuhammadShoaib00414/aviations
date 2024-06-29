<?php

namespace App\Models;

use App\Models\Library;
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
