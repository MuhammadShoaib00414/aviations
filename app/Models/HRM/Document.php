<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table = 'hrm_documents';

    protected $fillable = [
        'name',
        'is_required',
        'created_by',
    ];
}
