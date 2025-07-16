<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class DelayCodeGroup extends Model
{
    protected $table = 'delay_code_groups';

    protected $fillable = [
        'id',
        'group_name',
        'group_local',
    ];

    public function delayCodes()
    {
        return $this->hasMany(DelayCode::class, 'delay_code_group_id');
    }
}
