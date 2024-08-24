<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubDepartment extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'subdepartments';
    protected $fillable = [
        'name', 'department_id','position'
   ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
