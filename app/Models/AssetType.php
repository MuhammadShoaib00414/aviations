<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetType extends Model
{
    use HasFactory;
    protected $table = 'asset_types';

    protected $fillable = [
        'name',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date'
]; // Adjust fields as necessary
}
