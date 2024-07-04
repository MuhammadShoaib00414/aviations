<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Asset extends Model
{
    protected $table = 'hrm_assets';

    protected $fillable = [
        'name',
        'employee_id',
        'purchase_date',
        'supported_date',
        'amount',
        'description',
        'created_by',
        'asset_id',
        'category',
        'location',
        'warranty',
        'vendor',
    ];

    public function users($users)
    {
        $userArr = explode(',', $users);
        $emp = Employee::whereIn('id', $userArr);
        $employees = $emp->get()->pluck('id');
        $users  = [];
        foreach($employees as $user)
        {
            $emp=Employee::find($user);
            $users[] = User::where('id',$emp->user_id)->first();
        }

        return $users;
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'employee_id', 'id');
    }

    // Mutator for purchase_date
    public function setPurchaseDateAttribute($value)
    {
        $this->attributes['purchase_date'] = Carbon::parse($value)->format('Y-m-d');
    }

    // Mutator for supported_date
    public function setSupportedDateAttribute($value)
    {
        $this->attributes['supported_date'] = Carbon::parse($value)->format('Y-m-d');
    }
}
