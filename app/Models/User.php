<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Rappasoft\LaravelAuthenticationLog\Traits\AuthenticationLoggable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role as ModelsRole;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, AuthenticationLoggable;
    use HasRoles;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'name',
        'email',
        'gender',
        'user_type',
        'dob',
        'doj',
        'airport_id',
        'location_id',
        'work_type',
        'designated_approver',
        'contractor',
        'department',
        'position',
        'phone',
        'mobile_personal',
        'mobile_company',
        'tax_code',
        'passport_no',
        'passport_doi',
        'passport_dex',
        'staff_no',
        'id_card_no',
        'cost_center',
        'nationality',
        'place_of_birth',
        'address',
        'city',
        'date_of_termination',
        'reason_of_termination',
        'min_hours',
        'max_hours',
        'salary_h',
        'email_verified_at',
        'password',
        'avatar',
        'last_login_at',
        'last_login_ip',
        'profile_photo_path',
        'name',
        'company_name',
        'email',
        'password',
        'type',
        'avatar',
        'lang',
        'plan',
        'storage_limit',
        'trial_expire_date',
        'is_trial_done',
        'is_login_enable',
        'created_by',
        'email_verified_at',
        'max_hours',
        'min_hours',
        'airport_id',
        'two_factor_code',
        'two_factor_expires_at',
        'fcm_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];
    
    public function notificationSound()
    {
        return $this->belongsTo(NotificationSound::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function favoriteFlights()
    {
        return $this->belongsToMany(\App\Models\Flight::class, 'favorite_flights')->withTimestamps();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id', 'id');
    }
    public function role()
    {
        return $this->hasOne(Role::class, 'name', 'type');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id', 'id');
    }

    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }

        return $this->profile_photo_path;
    }

    public function creatorId()
    {

        if ($this->type == 'company' || $this->type == 'super admin') {
            return $this->id;
        } else {
            return $this->created_by;
        }
    }
    public static function employeeIdFormat($number)
    {
        $settings = Utility::settings();

        return $settings["employee_prefix"] . sprintf("%05d", $number);
    }
    public function countEmployees()
    {
        return Employee::where('created_by', '=', $this->creatorId())->count();
    }
    public function airport()
    {
        return $this->hasOne('App\Models\HRM\Airport', 'id', 'airport_id');
    }
    public function staffAirlineServices()
    {
        return $this->hasMany('App\Models\HRM\StaffAirlineSla', 'staff_id');
    }

    public function priceFormat($price)
    {
        $settings = Utility::settings();

        return (($settings['site_currency_symbol_position'] == "pre") ? $settings['site_currency_symbol'] : '') . number_format($price, 2) . (($settings['site_currency_symbol_position'] == "post") ? $settings['site_currency_symbol'] : '');
    }

    public function dateFormat($date)
    {
        $settings = Utility::settings();

        return date($settings['site_date_format'], strtotime($date));
    }
}
