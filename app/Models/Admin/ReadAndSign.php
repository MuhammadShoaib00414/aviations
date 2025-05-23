<?php

namespace App\Models\Admin;

use App\Models\User;
use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReadAndSign extends Model
{
    use HasFactory;

    protected $table = 'read_and_sign';

    protected $fillable = [
        'library_id',
        'user_id',
        'time_limit',
        'viewed_at',
        'signed_at',
        'assigned_by',
        'department_id',
        'employee_id',
        'position_id'
    ];
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];
    public function Libraries()
    {
        return $this->hasMany(Library::class, 'library_id');
    }
    public function Users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function readAndsign()
    {
        return $this->belongsto(ReadAndSign::class);
    }
    // public function library()
    // {
    //     return $this->belongsTo(Library::class, 'library_id');
    // }
    public function library()
    {
        return $this->belongsTo(Library::class, 'library_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Assuming you have a User model
    }
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }
    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }
}
