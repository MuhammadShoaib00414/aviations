<?php

namespace App\Models\Admin;

use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function headPosition()
    {
        return $this->hasOne(Position::class, 'department_id', 'id')->where('is_head', 1);
    }
}
