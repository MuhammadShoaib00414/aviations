<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Library extends Model
{
    use HasFactory;

    protected $table = 'library';

    protected $fillable = [
        'name',
        'abbr',
        'details',
        'type',
        'issue_date',
        'effective_date',
        'edition_no',
        'folder_id',
        'created_by_user',
        'updated_by_user',
        'document_id',
        'airline_id',
        'uploaded_by_user',
        'uploaded_at',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'uploaded_at' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];
    public function folder()
    {
        return $this->belongsTo(Library::class, 'folder_id');
    }
    public function libraryLocations()
    {
        return $this->hasMany(LibraryLocation::class, 'library_id');
    }
    public function readAndSign()
    {
        return $this->hasMany(ReadAndSign::class, 'library_id');
    }

    public function subfolders()
    {
        return $this->hasMany(Library::class, 'folder_id');
    }

    public function sigleReadAndSign()
    {
        return $this->hasOne(ReadAndSign::class, 'library_id');
    }




}
