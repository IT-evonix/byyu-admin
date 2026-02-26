<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;
class Address extends Model
{
    use HasFactory;
    protected $table = 'address';
    protected $fillable = [
        'address_id','type','user_id','receiver_name','receiver_phone','city','society','city_id','society_id','house_no','landmark','state','pincode','lat','lng','select_status','added_at','updated_at','emirates','building_villa','street','country_code','prefix_code'
    ];
    public function user() {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
}
