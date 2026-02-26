<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;
    protected $primaryKey = 'reward_id';
    protected $fillable = [
        'reward_name',
        'total_genarte_count',
        'image',
        'expiry_time',
        'expiry_date',
        'reward_description'
    ];

    public function user() {
    return $this->belongsTo('App\Users', 'user_id', 'id');
    }


}
