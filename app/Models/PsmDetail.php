<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Psm;

class PsmDetail extends Model
{
    use HasFactory;

    protected $table = 'psm_details';
    protected $fillable = [
        'psm_id', 'name', 'seat', 'special_request', 'flight','class','remarks'
    ];

    public function pms()
    {
        return $this->belongsTo(Psm::class);
    }
}
