<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UCMUldMovement extends Model
{
    use HasFactory;

    protected $table = 'ucm_uld_movements';

    protected $fillable = ['ucm_id', 'uld_number', 'destination', 'position','airline_code','uld_serial','uld_type'];

    public function ucmMessage()
    {
        return $this->belongsTo(UCMMessage::class, 'ucm_id');
    }
}
