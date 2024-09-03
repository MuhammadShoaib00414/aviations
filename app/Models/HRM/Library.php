<?php

namespace App\;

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
        'uploaded_by_user',
        'airline_id',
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


}
