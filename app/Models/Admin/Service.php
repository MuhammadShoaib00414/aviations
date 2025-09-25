<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\HRM\RosterService;
class Service extends Model
{
    use HasFactory;
    protected $table = 'services';

    protected $fillable = [
        'id',
        'name',
        'abbr',
        'color',
        'department_id',
        'position',
        'enabled',
        'effective_from',
        'effective_to',
        'include_all_stations',
        'turnaround_service',
        'turn_staff_req',
        'turn_staff_min',
        'turn_report_time',
        'turn_report_type',
        'turn_release_time',
        'turn_release_type',
        'turn_report_time_check',
        'turn_release_time_check',
        'departure_service',
        'dep_staff_req',
        'dep_staff_min',
        'dep_report_time',
        'dep_report_type',
        'dep_release_time',
        'dep_release_type',
        'dep_report_time_check',
        'dep_release_time_check',
        'arrival_service',
        'arr_staff_req',
        'arr_staff_min',
        'arr_report_time',
        'arr_report_type',
        'arr_release_time',
        'arr_release_type',
        'arr_report_time_check',
        'arr_release_time_check',
        'deleted_at',
    ];
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function getServiceList()
    {
        return self::pluck('id', 'name', 'abbr', 'position')->get()->toArray();
    }

    public function servicesSlas()
    {
        return $this->hasMany(Sla::class, 'service_id');
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class);
    }

    public function airline()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
    public function slas()
    {
        return $this->belongsTo(Sla::class,'service_id');
    }
    protected function formatTimeAttribute($rawTime)
    {
        if ($rawTime === null) {
            return null;
        }

        $carbonTime = Carbon::parse($rawTime);
        return $carbonTime->format('H:i');
    }
    public function rosterServices()
    {
        return $this->hasMany(RosterService::class, 'service_id', 'id');
    }


    // public function getTurnReportTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['turn_report_time']);
    // }

    // public function getTurnReleaseTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['turn_release_time']);
    // }

    // public function getDepReportTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['dep_report_time']);
    // }

    // public function getDepReleaseTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['dep_release_time']);
    // }

    // public function getArrReportTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['arr_report_time']);
    // }

    // public function getArrReleaseTimeAttribute($value)
    // {
    //     return $this->formatTimeAttribute($this->attributes['arr_release_time']);
    // }




}
