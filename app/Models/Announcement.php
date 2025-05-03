<?php

namespace App\Models;

use App\Models\AnnouncementAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    use HasFactory;
    protected $table='announcements';
    protected $fillable=[
        'title',
        'announcement',
        'station_id',
        'position_id',
        'departments_id',
        'end_date',
        'status',
        'thumbnail',
        'banner_img',
        'announcement_date',
        'updated_by',
        'updated_by_time'
    ];

    public function attachments(){
        return $this->hasMany(AnnouncementAttachment::class);
    }
}
