<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;
    protected $primaryKey = 'wallet_id';
    
    protected $fillable = [
        'wallet_name',
        'wallet_amount',
        'wallet_description',
    ];

    public function user() {
    return $this->belongsTo('App\Users', 'user_id', 'id');
    }
   
}
