<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;
    protected $table = 'equipments'; // Specify the correct table name

    protected $fillable = [
        'equipment_type',
        'equipment_id',
        'manual_equipment_id',
        'equipment_name',
        'company_name',
        'model',
        'serial_number',
        'registration_number',
        'qr_code',
        'purchase_date',
        'warranty_date',
        'authorised_by',
        'order_by',
        'receive_by',
        'year_of_manufacture',
        'details',
        'fuel_type',
        'operational_use',
        'purchase_cost',
        'current_value',
        'asset_life_span',
        'equipment_status'
    ];
    // Relationship with EquipmentType
    public function equipmentType()
    {
        return $this->belongsTo(EquipmentType::class, 'equipment_type', 'id'); // Adjust column names as needed
    }

    public function EquipmentsAssign()
    {
        return $this->hasOne(EquipmentAssignment::class, 'equipment_id');
    }

    public function authorisedBy()
    {
        return $this->belongsTo(Employee::class, 'authorised_by');
    }
    
    public function orderBy()
    {
        return $this->belongsTo(Employee::class, 'order_by');
    }
    
    public function receiveBy()
    {
        return $this->belongsTo(Employee::class, 'receive_by');
    }
}
