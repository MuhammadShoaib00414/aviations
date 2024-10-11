<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevicesDetails extends Model
{
    use HasFactory;
    protected $table="user_devices_details";
    protected $fillable = [
        'user_id',
        'two_factor_code',
        'ip_address',
        'type',
        'login_date',
        'browser',
        'macaddress',
        'os',
        'expire_at',
        'ip',
        'city',
        'region',
        'country',
        'country_name',
        'country_flag',
        'country_flag_emoji',
        'country_currency_code',
        'country_currency_symbol',
        'continent_code',
        'continent_name',
        'latitude',
        'longitude',
        'org',
        'postal',
        'timezone',
        'is_eu',
    ];
}
