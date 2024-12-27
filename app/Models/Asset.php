<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_type', 
        'asset_id', 
        'asset_name', 
        'brand', 
        'model', 
        'serial_number', 
        'details', 
        'purchase_date', 
        'warranty_expiry_date',
        'purchase_cost', 
        'condition', 
        'current_location', 
        'authorised_by', 
        'order_by',
        'receive_by',
        'asset_status'
    ];
    public function assignment()
    {
        return $this->hasOne(AssetAssignment::class, 'asset_id');
    }
    public function assignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function returns()
    {
        return $this->hasMany(AssetReturn::class);
    }
}
