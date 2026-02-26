<?php
  
namespace App\Models;
  
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
  
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
  
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guard = "frontend";
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_phone',
        'device_id',
        'user_city',
        'user_area',
        'reg_date',
        'prefix_code',
        'country_code',
        'building_villa',
        'street',
        'landmark',
        'referral_code',
        'email_otp',
        'society'
    ];
  
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
  
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function wallet() {
        return $this->hasOne('App\Models\UserWallet');
    }
    public function city() {
        return $this->belongsTo('App\Models\City', 'user_city', 'city_id');
    }
    public function area() {
        return $this->belongsTo('App\Models\Area', 'user_area', 'society_id');
    }
}